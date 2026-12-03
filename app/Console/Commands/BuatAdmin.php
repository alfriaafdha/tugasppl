<?php

namespace App\Console\Commands;

use App\Models\Pengguna;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class BuatAdmin extends Command
{
    protected $signature = 'admin:buat {nama?} {email?}';
    protected $description = 'Membuat akun Admin AljabarLearn tanpa kredensial bawaan';

    public function handle(): int
    {
        $nama = trim((string) ($this->argument('nama') ?: $this->ask('Nama Admin')));
        $email = strtolower(trim((string) ($this->argument('email') ?: $this->ask('Email Admin'))));
        $password = $this->secret('Kata sandi Admin');

        if ($nama === '' || ! filter_var($email, FILTER_VALIDATE_EMAIL) || ! is_string($password) || strlen($password) < 12) {
            $this->error('Nama dan email harus valid. Kata sandi wajib minimal 12 karakter.');
            return self::FAILURE;
        }

        if (Pengguna::where('email', $email)->exists()) {
            $this->error('Email tersebut sudah dipakai akun lain. Gunakan email berbeda.');
            return self::FAILURE;
        }

        Pengguna::create([
            'nama' => $nama,
            'email' => $email,
            'kata_sandi' => Hash::make($password),
            'peran' => 'admin',
        ]);

        $this->info("Akun Admin berhasil dibuat untuk {$email}.");

        return self::SUCCESS;
    }
}
