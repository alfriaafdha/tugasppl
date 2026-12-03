<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kredit_hint', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pengguna_id')->unique()->constrained('pengguna')->cascadeOnDelete();
            $table->unsignedInteger('gratis_sisa')->default(3);
            $table->unsignedInteger('berbayar_sisa')->default(0);
            $table->timestamps();
        });

        Schema::create('penggunaan_hint', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pengguna_id')->constrained('pengguna')->cascadeOnDelete();
            $table->foreignId('sesi_kuis_id')->constrained('sesi_kuis')->cascadeOnDelete();
            $table->foreignId('soal_kuis_id')->constrained('soal_kuis')->cascadeOnDelete();
            $table->string('sumber_kredit', 16); // gratis | berbayar
            $table->timestamp('digunakan_pada')->useCurrent();
            $table->timestamps();

            $table->unique(['sesi_kuis_id', 'soal_kuis_id']);
            $table->index(['pengguna_id', 'digunakan_pada']);
        });

        // Akun siswa yang sudah ada menerima kuota awal satu kali.
        DB::table('pengguna')
            ->where('peran', 'siswa')
            ->orderBy('id')
            ->chunkById(200, function ($siswaList) {
                $sekarang = now();
                $baris = $siswaList->map(fn ($siswa) => [
                    'pengguna_id' => $siswa->id,
                    'gratis_sisa' => 3,
                    'berbayar_sisa' => 0,
                    'created_at' => $sekarang,
                    'updated_at' => $sekarang,
                ])->all();

                if ($baris) {
                    DB::table('kredit_hint')->insertOrIgnore($baris);
                }
            });
    }

    public function down(): void
    {
        Schema::dropIfExists('penggunaan_hint');
        Schema::dropIfExists('kredit_hint');
    }
};
