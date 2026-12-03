<?php

namespace Tests\Feature;

use App\Models\Pengguna;
use Database\Seeders\GuruSeeder;
use Database\Seeders\SiswaUjiSeeder;
use Database\Seeders\SubBabSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AutentikasiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([SubBabSeeder::class, SiswaUjiSeeder::class, GuruSeeder::class]);
    }

    public function test_username_duplikat_ditolak_dan_role_form_tidak_dipercaya(): void
    {
        Pengguna::where('email', 'siswa-1@lokal.test')->firstOrFail()
            ->forceFill(['username' => 'siswa_1'])->save();
        $this->post(route('daftar.proses'), $this->dataDaftar(['username' => 'siswa_1']))
            ->assertSessionHasErrors('username');

        $this->post(route('daftar.proses'), $this->dataDaftar(['peran' => 'admin']))
            ->assertRedirect(route('dashboard'));
        $this->assertDatabaseHas('pengguna', ['email' => 'baru@lokal.test', 'peran' => 'siswa']);
    }

    public function test_email_duplikat_ditolak(): void
    {
        $this->post(route('daftar.proses'), $this->dataDaftar(['email' => 'siswa-1@lokal.test']))
            ->assertSessionHasErrors('email');
    }

    public function test_password_konfirmasi_yang_tidak_cocok_ditolak(): void
    {
        $this->post(route('daftar.proses'), $this->dataDaftar(['password_confirmation' => 'berbeda123']))
            ->assertSessionHasErrors('password');
    }

    public function test_login_memakai_username_dan_password_salah_ditolak(): void
    {
        $siswa = Pengguna::where('email', 'siswa-1@lokal.test')->firstOrFail();
        $siswa->forceFill(['username' => 'arief_rahman'])->save();

        $this->from(route('login'))->post(route('masuk.proses'), [
            'identitas' => 'ARIEF_RAHMAN', 'password' => 'password123',
        ])->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($siswa);

        auth()->logout();
        $this->from(route('login'))->post(route('masuk.proses'), [
            'identitas' => 'arief_rahman', 'password' => 'salah123',
        ])->assertRedirect(route('login'))->assertSessionHasErrors('identitas');
        $this->assertGuest();
    }

    public function test_logout_mengakhiri_sesi(): void
    {
        $this->actingAs(Pengguna::where('peran', 'siswa')->firstOrFail())
            ->post(route('keluar'))->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_admin_diarahkan_ke_dasbor_dan_siswa_ditolak_dari_area_admin(): void
    {
        $admin = Pengguna::create([
            'nama' => 'Admin Uji', 'email' => 'admin@lokal.test',
            'kata_sandi' => Hash::make('adminpassword123'), 'peran' => 'admin',
        ]);
        $this->post(route('masuk.proses'), ['identitas' => $admin->email, 'password' => 'adminpassword123'])
            ->assertRedirect(route('admin.dashboard'));
        $this->get(route('admin.dashboard'))->assertOk();

        auth()->logout();
        $this->actingAs(Pengguna::where('peran', 'siswa')->firstOrFail())
            ->get(route('admin.dashboard'))->assertForbidden();
    }

    public function test_akun_pak_hendra_tetap_ada_dengan_password_yang_ditetapkan_seeder(): void
    {
        $guru = Pengguna::where('email', 'guru@aljabarlearn.test')->firstOrFail();
        $this->assertSame('guru', $guru->peran);
        $this->assertTrue(Hash::check('guru1234', $guru->kata_sandi));
    }

    private function dataDaftar(array $ubah = []): array
    {
        return array_merge([
            'nama' => 'Pengguna Baru', 'username' => 'pengguna_baru', 'email' => 'baru@lokal.test',
            'password' => 'belajar123', 'password_confirmation' => 'belajar123', 'terms' => '1',
        ], $ubah);
    }
}
