<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Migrasi lama ini berasal dari skema `users`; aplikasi saat ini memakai
        // `pengguna`. Lewati bagian legacy pada instalasi baru tanpa tabel users.
        if (! Schema::hasTable('users')) {
            return;
        }

        Schema::table('users', function (Blueprint $table) {
            if (! Schema::hasColumn('users', 'role')) $table->string('role')->default('siswa');
            if (! Schema::hasColumn('users', 'kelas')) $table->string('kelas')->default('Kelas VII');
        });

        if (! Schema::hasTable('student_progress')) Schema::create('student_progress', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->boolean('subbab_1_completed')->default(false);
            $table->integer('subbab_1_score')->default(0);
            $table->boolean('subbab_2_completed')->default(false);
            $table->integer('subbab_2_score')->default(0);
            $table->boolean('subbab_3_completed')->default(false);
            $table->integer('subbab_3_score')->default(0);
            $table->boolean('subbab_4_completed')->default(false);
            $table->integer('subbab_4_score')->default(0);
            $table->boolean('evaluasi_completed')->default(false);
            $table->integer('evaluasi_score')->nullable();
            $table->integer('evaluasi_benar')->default(0);
            $table->integer('total_progress')->default(0);
            $table->string('status')->default('Baru Mendaftar');
            $table->timestamp('last_activity_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('student_progress');
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['role', 'kelas']);
        });
    }
};
