<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('paket_hint', function (Blueprint $table) {
            $table->id();
            $table->string('nama')->unique();
            $table->unsignedInteger('harga_rupiah');
            $table->unsignedInteger('jumlah_hint');
            $table->boolean('aktif')->default(true);
            $table->unsignedInteger('urutan')->default(0);
            $table->timestamps();
        });

        $sekarang = now();
        DB::table('paket_hint')->insertOrIgnore([
            ['nama' => 'Hemat', 'harga_rupiah' => 5000, 'jumlah_hint' => 5, 'aktif' => true, 'urutan' => 1, 'created_at' => $sekarang, 'updated_at' => $sekarang],
            ['nama' => 'Pelajar', 'harga_rupiah' => 10000, 'jumlah_hint' => 12, 'aktif' => true, 'urutan' => 2, 'created_at' => $sekarang, 'updated_at' => $sekarang],
            ['nama' => 'Premium', 'harga_rupiah' => 20000, 'jumlah_hint' => 30, 'aktif' => true, 'urutan' => 3, 'created_at' => $sekarang, 'updated_at' => $sekarang],
        ]);

        Schema::create('pengaturan_qris', function (Blueprint $table) {
            $table->unsignedTinyInteger('id')->primary();
            $table->string('nama_pemilik')->nullable();
            $table->string('gambar_path')->nullable();
            $table->text('instruksi')->nullable();
            $table->timestamps();
        });
        DB::table('pengaturan_qris')->insert([
            'id' => 1,
            'nama_pemilik' => null,
            'gambar_path' => null,
            'instruksi' => null,
            'created_at' => $sekarang,
            'updated_at' => $sekarang,
        ]);

        Schema::create('transaksi_hint', function (Blueprint $table) {
            $table->id();
            $table->string('kode_transaksi', 40)->unique();
            $table->foreignId('pengguna_id')->constrained('pengguna')->cascadeOnDelete();
            $table->foreignId('paket_hint_id')->nullable()->constrained('paket_hint')->nullOnDelete();
            $table->string('nama_paket');
            $table->unsignedInteger('nominal_rupiah');
            $table->unsignedInteger('jumlah_hint');
            $table->string('status', 24)->default('menunggu_bukti'); // menunggu_bukti | pending | approved | rejected
            $table->string('bukti_path')->nullable();
            $table->text('alasan_penolakan')->nullable();
            $table->timestamp('waktu_persetujuan')->nullable();
            $table->foreignId('disetujui_oleh')->nullable()->constrained('pengguna')->nullOnDelete();
            $table->timestamps();

            $table->index(['status', 'created_at']);
            $table->index(['pengguna_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transaksi_hint');
        Schema::dropIfExists('pengaturan_qris');
        Schema::dropIfExists('paket_hint');
    }
};
