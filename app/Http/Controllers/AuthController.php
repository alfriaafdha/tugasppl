<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\StudentProgress;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    /**
     * Tampilkan formulir login
     */
    public function showLoginForm()
    {
        if (Auth::check()) {
            return Auth::user()->isAdmin() 
                ? redirect()->route('admin.dashboard') 
                : redirect()->route('dashboard');
        }

        return view('login');
    }

    /**
     * Proses login pengguna (Siswa & Admin)
     * Pengguna memasukkan: nama, email, dan password
     */
    public function login(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'email' => 'required|string',
            'password' => 'required|string',
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $name = trim($request->name);
        $email = trim($request->email);
        $password = $request->password;

        // 1. Pengecekan Khusus Akun Admin
        // Sesuai permintaan: nama 'admin' dan password 'admin123'
        if (strtolower($name) === 'admin' && $password === 'admin123') {
            $adminUser = User::where('role', 'admin')->first();
            if (!$adminUser) {
                $adminUser = User::create([
                    'name' => 'admin',
                    'email' => $email ?: 'admin@aljabarlearn.com',
                    'password' => Hash::make('admin123'),
                    'role' => 'admin',
                    'kelas' => 'Guru / Administrator',
                ]);
            }
            Auth::login($adminUser, $request->boolean('remember'));
            $request->session()->regenerate();
            return redirect()->route('admin.dashboard')->with('success', 'Selamat datang kembali, Administrator!');
        }

        // 2. Pengecekan Akun Siswa / Pengguna Biasa
        // Cek apakah akun dengan email tersebut sudah terdaftar
        $user = User::where('email', $email)->first();

        if (!$user) {
            return back()->withInput()->withErrors([
                'email' => 'Akun dengan email ini belum terdaftar. Silakan buat akun baru terlebih dahulu.',
            ])->with('not_registered', true);
        }

        // Cek kecocokan nama
        if (strcasecmp(trim($user->name), $name) !== 0) {
            return back()->withInput()->withErrors([
                'name' => 'Nama tidak cocok dengan akun terdaftar untuk email ini.',
            ]);
        }

        // Cek password
        if (!Hash::check($password, $user->password)) {
            return back()->withInput()->withErrors([
                'password' => 'Password yang Anda masukkan salah.',
            ]);
        }

        // Berhasil login
        Auth::login($user, $request->boolean('remember'));
        $request->session()->regenerate();

        // Pastikan record student progress ada
        if ($user->isSiswa() && !$user->progress) {
            StudentProgress::create([
                'user_id' => $user->id,
                'status' => 'Sedang Belajar',
                'last_activity_at' => now(),
            ]);
        }

        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard')->with('success', 'Login berhasil sebagai Admin.');
        }

        return redirect()->intended(route('dashboard'))->with('success', 'Selamat datang kembali, ' . $user->name . '!');
    }

    /**
     * Tampilkan formulir registrasi
     */
    public function showRegisterForm()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }

        return view('register');
    }

    /**
     * Proses pendaftaran akun baru
     */
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
            'kelas' => 'nullable|string|max:50',
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email ini sudah terdaftar. Silakan login atau gunakan email lain.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal terdiri dari 6 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        $user = User::create([
            'name' => trim($request->name),
            'email' => strtolower(trim($request->email)),
            'password' => Hash::make($request->password),
            'role' => 'siswa',
            'kelas' => $request->kelas ?: 'Kelas VII',
        ]);

        // Buat record progress awal
        StudentProgress::create([
            'user_id' => $user->id,
            'subbab_1_completed' => false,
            'subbab_2_completed' => false,
            'subbab_3_completed' => false,
            'subbab_4_completed' => false,
            'total_progress' => 0,
            'status' => 'Baru Mendaftar',
            'last_activity_at' => now(),
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('dashboard')->with('success', 'Akun berhasil dibuat! Selamat datang di AljabarLearn, ' . $user->name . '.');
    }

    /**
     * Proses keluar (logout)
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')->with('success', 'Anda telah berhasil keluar.');
    }
}
