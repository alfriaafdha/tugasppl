<?php

namespace Tests\Feature;

use App\Models\Kuis;
use App\Models\Pengguna;
use App\Models\SoalKuis;
use App\Models\SubBab;
use Database\Seeders\GuruSeeder;
use Database\Seeders\KuisSeeder;
use Database\Seeders\SiswaUjiSeeder;
use Database\Seeders\SoalEvaluasiSeeder;
use Database\Seeders\SubBabSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AljabarLearnFlowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([
            SubBabSeeder::class,
            KuisSeeder::class,
            SoalEvaluasiSeeder::class,
            GuruSeeder::class,
            SiswaUjiSeeder::class,
        ]);
    }

    public function test_halaman_masuk_dan_daftar_dapat_diakses(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertSee('AljabarLearn');
        $response->assertSee('Selamat Datang Kembali!');
        $this->get(route('daftar'))->assertOk()->assertSee('Buat Akun');
    }

    public function test_siswa_dapat_masuk_dengan_email(): void
    {
        $siswa = Pengguna::where('peran', 'siswa')->first();
        $response = $this->post(route('masuk.proses'), ['identitas' => $siswa->email, 'password' => 'password123']);
        $response->assertRedirect('/dashboard');
        $this->assertAuthenticatedAs($siswa);

        $dashResponse = $this->get('/dashboard');
        $dashResponse->assertStatus(200);
        $dashResponse->assertSee($siswa->nama);
    }

    public function test_registrasi_membuat_akun_siswa_dengan_tiga_hint(): void
    {
        $response = $this->post(route('daftar.proses'), [
            'nama' => 'Budi Santoso', 'username' => 'budi_santoso', 'email' => 'budi@lokal.test',
            'password' => 'belajar123', 'password_confirmation' => 'belajar123', 'terms' => '1', 'peran' => 'admin',
        ]);
        $response->assertRedirect('/dashboard');
        $this->assertDatabaseHas('pengguna', ['nama' => 'Budi Santoso', 'username' => 'budi_santoso', 'peran' => 'siswa']);
        $siswa = Pengguna::where('email', 'budi@lokal.test')->firstOrFail();
        $this->assertDatabaseHas('kredit_hint', ['pengguna_id' => $siswa->id, 'gratis_sisa' => 3]);

        $dashResponse = $this->get('/dashboard');
        $dashResponse->assertStatus(200);
        $dashResponse->assertSee('Budi Santoso');
    }

    public function test_siswa_bisa_membuka_subbab_a_dan_memulai_kuis(): void
    {
        $siswa = Pengguna::where('peran', 'siswa')->first();
        $this->actingAs($siswa);

        $subBabA = SubBab::where('urutan', 1)->first();
        $response = $this->get("/sub-bab/{$subBabA->id}");
        $response->assertStatus(200);
        $response->assertSee($subBabA->judul);

        // Mulai kuis
        $kuisResponse = $this->post("/sub-bab/{$subBabA->id}/kuis/mulai");
        $kuisResponse->assertRedirect();

        // Ikuti redirect ke soal 1
        $targetUrl = $kuisResponse->headers->get('Location');
        $soalResponse = $this->get($targetUrl);
        $soalResponse->assertStatus(200);
        $soalResponse->assertSee('Gunakan keyboard matematika');
    }

    public function test_guru_bisa_masuk_dengan_email_dan_melihat_dasbor(): void
    {
        $guru = Pengguna::where('peran', 'guru')->firstOrFail();
        $response = $this->post(route('masuk.proses'), ['identitas' => $guru->email, 'password' => 'guru1234']);
        $response->assertRedirect('/guru');

        $this->assertAuthenticatedAs($guru);

        $dasbor = $this->get('/guru');
        $dasbor->assertStatus(200);
        $dasbor->assertSee('Progres belajar siswa');

        $ringkasan = $this->get('/guru/ringkasan-materi');
        $ringkasan->assertStatus(200);
        $ringkasan->assertSee('Analisis Materi Sulit');

        $siswa = Pengguna::where('peran', 'siswa')->first();
        $detail = $this->get("/guru/siswa/{$siswa->id}");
        $detail->assertStatus(200);
        $detail->assertSee($siswa->nama);
    }
}
