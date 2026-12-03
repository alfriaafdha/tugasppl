<?php

namespace Tests\Feature;

use App\Models\PaketHint;
use App\Models\Pengguna;
use App\Models\SesiKuis;
use App\Models\TransaksiHint;
use App\Services\Hint\KreditHintService;
use Database\Seeders\KuisSeeder;
use Database\Seeders\SiswaUjiSeeder;
use Database\Seeders\SubBabSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class MonetisasiHintTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([SubBabSeeder::class, KuisSeeder::class, SiswaUjiSeeder::class]);
    }

    public function test_siswa_baru_mendapat_tiga_hint_gratis_dan_pemakaian_hanya_bisa_satu_kali_per_soal(): void
    {
        $siswa = Pengguna::create([
            'nama' => 'Siswa Baru', 'email' => 'baru@lokal.test',
            'kata_sandi' => 'hash', 'peran' => 'siswa',
        ]);
        $this->assertDatabaseHas('kredit_hint', ['pengguna_id' => $siswa->id, 'gratis_sisa' => 3, 'berbayar_sisa' => 0]);

        $kuis = \App\Models\Kuis::firstOrFail();
        $sesi = SesiKuis::create(['pengguna_id' => $siswa->id, 'kuis_id' => $kuis->id]);
        $soalList = $kuis->soalKuis()->orderBy('nomor')->take(4)->get();
        $layanan = app(KreditHintService::class);

        foreach ($soalList->take(3) as $soal) {
            $hasil = $layanan->gunakan($siswa, $sesi, $soal);
            $this->assertSame('gratis', $hasil['sumber_kredit']);
        }
        $this->assertSame('sudah_digunakan', $layanan->gunakan($siswa, $sesi, $soalList[0])['status']);

        $siswa->kreditHint()->update(['berbayar_sisa' => 2]);
        $hasilBerbayar = $layanan->gunakan($siswa, $sesi, $soalList[3]);
        $this->assertSame('berbayar', $hasilBerbayar['sumber_kredit']);
        $this->assertDatabaseHas('kredit_hint', ['pengguna_id' => $siswa->id, 'gratis_sisa' => 0, 'berbayar_sisa' => 1]);
    }

    public function test_bukti_pembayaran_diproses_admin_dan_approval_tidak_dapat_diulang(): void
    {
        Storage::fake('local');
        Storage::fake('public');
        Storage::disk('public')->put('qris/resmi.png', 'QRIS');

        $siswa = Pengguna::where('peran', 'siswa')->firstOrFail();
        \App\Models\PengaturanQris::tunggal()->update(['gambar_path' => 'qris/resmi.png', 'nama_pemilik' => 'Pengelola']);
        $paket = PaketHint::where('nama', 'Pelajar')->firstOrFail();
        $this->actingAs($siswa)->post(route('siswa.hint.pesanan'), ['paket_hint_id' => $paket->id])
            ->assertRedirect();
        $transaksi = TransaksiHint::latest('id')->firstOrFail();
        $pngMini = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+jxioAAAAASUVORK5CYII=');
        $this->post(route('siswa.hint.bukti', $transaksi), ['bukti' => UploadedFile::fake()->createWithContent('bukti.png', $pngMini)])
            ->assertRedirect(route('siswa.hint.riwayat'));
        $this->assertSame('pending', $transaksi->fresh()->status);
        Storage::disk('local')->assertExists($transaksi->fresh()->bukti_path);

        $admin = Pengguna::create([
            'nama' => 'Admin Uji', 'email' => 'admin-uji@lokal.test',
            'kata_sandi' => bcrypt('kata-sandi-panjang'), 'peran' => 'admin',
        ]);
        $this->actingAs($admin)->post(route('admin.transaksi.setujui', $transaksi))->assertRedirect();
        $this->assertSame(12, $siswa->kreditHint()->value('berbayar_sisa'));
        $this->post(route('admin.transaksi.setujui', $transaksi))->assertStatus(409);
        $this->assertSame(12, $siswa->kreditHint()->value('berbayar_sisa'));
    }

    public function test_siswa_tidak_dapat_membuka_transaksi_milik_pengguna_lain(): void
    {
        $siswa = Pengguna::where('peran', 'siswa')->firstOrFail();
        $transaksi = TransaksiHint::create([
            'kode_transaksi' => 'HINT-TEST-OWNERSHIP', 'pengguna_id' => Pengguna::where('id', '!=', $siswa->id)->where('peran', 'siswa')->value('id'),
            'nama_paket' => 'Pelajar', 'nominal_rupiah' => 10000, 'jumlah_hint' => 12, 'status' => 'pending',
        ]);

        $this->actingAs($siswa)->get(route('siswa.hint.pembayaran', $transaksi))->assertNotFound();
    }

    public function test_hint_mengembalikan_status_kuota_habis_agar_popup_dapat_dibuka(): void
    {
        $siswa = Pengguna::where('peran', 'siswa')->firstOrFail();
        $siswa->kreditHint()->update(['gratis_sisa' => 0, 'berbayar_sisa' => 0]);
        $kuis = \App\Models\Kuis::firstOrFail();
        $sesi = SesiKuis::create(['pengguna_id' => $siswa->id, 'kuis_id' => $kuis->id]);

        $this->actingAs($siswa)
            ->postJson(route('siswa.kuis.hint', ['sesi' => $sesi->id, 'nomor' => 1]))
            ->assertStatus(402)
            ->assertJsonPath('quota_habis', true);
    }

    public function test_transaksi_yang_ditolak_tidak_menambah_kredit(): void
    {
        $siswa = Pengguna::where('peran', 'siswa')->firstOrFail();
        $admin = Pengguna::create([
            'nama' => 'Admin Uji', 'email' => 'admin-tolak@lokal.test',
            'kata_sandi' => bcrypt('kata-sandi-panjang'), 'peran' => 'admin',
        ]);
        $transaksi = TransaksiHint::create([
            'kode_transaksi' => 'HINT-TEST-REJECT', 'pengguna_id' => $siswa->id,
            'nama_paket' => 'Pelajar', 'nominal_rupiah' => 10000, 'jumlah_hint' => 12, 'status' => 'pending',
        ]);

        $this->actingAs($admin)->post(route('admin.transaksi.tolak', $transaksi), [
            'alasan_penolakan' => 'Nominal pada bukti belum sesuai.',
        ])->assertRedirect();

        $this->assertSame('rejected', $transaksi->fresh()->status);
        $this->assertSame(0, $siswa->kreditHint()->value('berbayar_sisa'));
    }
}
