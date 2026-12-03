<?php

namespace App\Http\Controllers;

use App\Models\Pengguna;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class AutentikasiController extends Controller
{
    public function formMasuk(): View|RedirectResponse
    {
        if (Auth::check()) return $this->arahkanSesuaiPeran(Auth::user());
        return view('autentikasi.masuk');
    }

    public function masuk(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'identitas' => ['required', 'string', 'max:255'],
            'password' => ['required', 'string'],
        ], [
            'identitas.required' => 'Email atau username wajib diisi.',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);

        $identitas = mb_strtolower(trim($data['identitas']));
        $kunci = 'login:'.sha1($identitas.'|'.$request->ip());
        if (RateLimiter::tooManyAttempts($kunci, 5)) {
            $sisa = RateLimiter::availableIn($kunci);
            return back()->withInput($request->only('identitas', 'remember'))
                ->withErrors(['identitas' => "Terlalu banyak percobaan. Coba lagi dalam {$sisa} detik."]);
        }

        $kolom = filter_var($identitas, FILTER_VALIDATE_EMAIL) ? 'email' : 'username';
        if (Auth::attempt([$kolom => $identitas, 'password' => $data['password']], $request->boolean('remember'))) {
            RateLimiter::clear($kunci);
            $request->session()->regenerate();
            $pengguna = Auth::user();
            return $this->arahkanSesuaiPeran($pengguna)->with('success', 'Selamat datang kembali, '.$pengguna->nama.'.');
        }

        RateLimiter::hit($kunci, 60);
        return back()->withInput($request->only('identitas', 'remember'))
            ->withErrors(['identitas' => 'Email/username atau kata sandi tidak cocok.']);
    }

    public function formDaftar(): View|RedirectResponse
    {
        if (Auth::check()) return $this->arahkanSesuaiPeran(Auth::user());
        return view('autentikasi.daftar');
    }

    public function daftar(Request $request): RedirectResponse
    {
        $request->merge([
            'nama' => trim((string) $request->input('nama')),
            'username' => mb_strtolower(trim((string) $request->input('username'))),
            'email' => mb_strtolower(trim((string) $request->input('email'))),
        ]);
        $data = $request->validate([
            'nama' => ['required', 'string', 'min:2', 'max:120'],
            'username' => ['required', 'string', 'min:3', 'max:30', 'alpha_dash', 'unique:pengguna,username'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:pengguna,email'],
            'password' => ['required', 'confirmed', Password::min(8)->letters()->numbers()],
            'terms' => ['accepted'],
        ], [
            'username.unique' => 'Username ini sudah dipakai.',
            'username.alpha_dash' => 'Username hanya boleh berisi huruf, angka, tanda hubung, dan garis bawah.',
            'email.unique' => 'Email ini sudah terdaftar.',
            'password.confirmed' => 'Konfirmasi kata sandi belum cocok.',
            'password.min' => 'Kata sandi minimal 8 karakter.',
            'terms.accepted' => 'Setujui syarat penggunaan untuk melanjutkan.',
        ]);

        $pengguna = Pengguna::create([
            'nama' => $data['nama'],
            'username' => $data['username'],
            'email' => $data['email'],
            'kata_sandi' => Hash::make($data['password']),
            // Role tidak pernah diambil dari data form.
            'peran' => 'siswa',
        ]);

        Auth::login($pengguna);
        $request->session()->regenerate();
        return redirect()->route('dashboard')->with('success', 'Akun berhasil dibuat. Kamu mendapat 3 Hint gratis.');
    }

    private function arahkanSesuaiPeran(Pengguna $pengguna): RedirectResponse
    {
        return match ($pengguna->peran) {
            'admin' => redirect()->route('admin.dashboard'),
            'guru' => redirect()->route('guru.dasbor'),
            'siswa' => redirect()->route('dashboard'),
            default => tap(redirect()->route('login'), fn () => Auth::logout()),
        };
    }
}
