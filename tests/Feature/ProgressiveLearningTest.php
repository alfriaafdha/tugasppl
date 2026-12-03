<?php

namespace Tests\Feature;

use App\Models\Pengguna;
use App\Models\ProgresSiswa;
use App\Models\SesiKuis;
use App\Models\SubBab;
use App\Services\Kuis\KuisService;
use App\Services\Progres\ProgresService;
use Database\Seeders\KuisSeeder;
use Database\Seeders\SoalEvaluasiSeeder;
use Database\Seeders\SiswaUjiSeeder;
use Database\Seeders\SubBabSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProgressiveLearningTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([SubBabSeeder::class, KuisSeeder::class, SoalEvaluasiSeeder::class, SiswaUjiSeeder::class]);
    }

    public function test_siswa_baru_hanya_mendapat_akses_ke_materi_pertama_dan_evaluasi_terkunci(): void
    {
        $siswa = Pengguna::where('peran', 'siswa')->firstOrFail();
        $materi = SubBab::orderBy('urutan')->get();
        $this->actingAs($siswa);

        $dashboard = $this->get(route('dashboard'));
        $dashboard->assertOk()
            ->assertSee('Sedang dipelajari')
            ->assertSee('Terkunci')
            ->assertSee('Selesaikan seluruh materi pembelajaran terlebih dahulu');

        $this->get(route('siswa.subbab.show', $materi[1]))
            ->assertRedirect(route('dashboard'));
        $this->post(route('siswa.kuis.mulai', $materi[1]))
            ->assertRedirect(route('dashboard'));

        // Sesi lama yang sudah ada juga tidak boleh menjadi jalan pintas ke materi terkunci.
        $sesiTerkunci = SesiKuis::create([
            'pengguna_id' => $siswa->id,
            'kuis_id' => $materi[1]->kuis->id,
            'status' => 'berlangsung',
        ]);
        $this->get(route('siswa.kuis.soal', ['sesi' => $sesiTerkunci->id, 'nomor' => 1]))
            ->assertRedirect(route('dashboard'));
        $this->postJson(route('siswa.kuis.hint', ['sesi' => $sesiTerkunci->id, 'nomor' => 1]))
            ->assertForbidden();
        $this->get(route('siswa.evaluasi.index'))
            ->assertRedirect(route('dashboard'));
    }

    public function test_semua_soal_harus_benar_sebelum_materi_berikutnya_dan_evaluasi_terbuka(): void
    {
        $siswa = Pengguna::where('peran', 'siswa')->firstOrFail();
        $materi = SubBab::with('kuis.soalKuis')->orderBy('urutan')->get();
        $kuisService = app(KuisService::class);

        foreach ($materi as $index => $subBab) {
            $this->assertTrue(app(ProgresService::class)->subBabTerbuka($siswa, $subBab));
            $this->assertNotNull($subBab->kuis);
            $sesi = $kuisService->ambilAtauMulaiSesi($siswa, $subBab->kuis);

            foreach ($subBab->kuis->soalKuis as $soal) {
                $hasil = $kuisService->kumpulkanSoal($sesi, $soal, $soal->jawaban_akhir);
                $this->assertTrue($hasil['cocok'], "Jawaban kunci Soal {$soal->nomor} harus diterima.");
            }

            $this->assertSame('selesai', $sesi->fresh()->status);
            $this->assertDatabaseHas('progres_siswa', [
                'pengguna_id' => $siswa->id,
                'sub_bab_id' => $subBab->id,
                'status_tuntas' => true,
            ]);

            if (isset($materi[$index + 1])) {
                $this->assertTrue(app(ProgresService::class)->subBabTerbuka($siswa, $materi[$index + 1]));
                $this->actingAs($siswa)->get(route('siswa.subbab.show', $materi[$index + 1]))->assertOk();
            }
        }

        $this->actingAs($siswa)->get(route('dashboard'))->assertSee('100%');
        $this->assertTrue(app(ProgresService::class)->evaluasiTerbuka($siswa));
        $this->get(route('siswa.evaluasi.index'))->assertOk();

        $this->post(route('keluar'));
        $this->post(route('masuk.proses'), ['identitas' => $siswa->email, 'password' => 'password123'])->assertRedirect(route('dashboard'));
        $this->assertDatabaseHas('progres_siswa', [
            'pengguna_id' => $siswa->id,
            'sub_bab_id' => $materi->last()->id,
            'status_tuntas' => true,
        ]);
        $this->get(route('dashboard'))->assertSee('100%');
    }

    public function test_kuis_tidak_menuntaskan_materi_jika_jumlah_soal_belum_semuanya_dijawab(): void
    {
        $siswa = Pengguna::where('peran', 'siswa')->firstOrFail();
        $subBab = SubBab::with('kuis.soalKuis')->orderBy('urutan')->firstOrFail();
        $sesi = SesiKuis::create([
            'pengguna_id' => $siswa->id,
            'kuis_id' => $subBab->kuis->id,
            'status' => 'berlangsung',
        ]);

        foreach ($subBab->kuis->soalKuis->take(4) as $soal) {
            app(KuisService::class)->kumpulkanSoal($sesi, $soal, $soal->jawaban_akhir);
        }

        $this->assertSame('berlangsung', $sesi->fresh()->status);
        $this->assertDatabaseHas('progres_siswa', [
            'pengguna_id' => $siswa->id,
            'sub_bab_id' => $subBab->id,
            'status_tuntas' => false,
        ]);
    }

    public function test_dashboard_admin_menampilkan_materi_dan_progress_siswa_secara_baca_saja(): void
    {
        $admin = Pengguna::create([
            'nama' => 'Admin Progress',
            'email' => 'admin-progress@lokal.test',
            'kata_sandi' => bcrypt('password-administrasi'),
            'peran' => 'admin',
        ]);

        $this->actingAs($admin)->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Urutan Materi')
            ->assertSee('Progress Belajar Siswa')
            ->assertSee('Unsur-Unsur Bentuk Aljabar')
            ->assertSee('siswa-1@lokal.test')
            ->assertDontSee('Tandai Selesai');
    }
}
