<?php

namespace App\Providers;

use App\Models\Pengguna;
use App\Models\SubBab;
use App\Observers\PenggunaObserver;
use Database\Seeders\KuisSeeder;
use Database\Seeders\SoalEvaluasiSeeder;
use Database\Seeders\SubBabSeeder;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Pengguna::observe(PenggunaObserver::class);

        // Pagar Pengaman: Jangan biarkan mode masuk sementara aktif di production
        if (app()->environment('production') && config('aljabarlearn.masuk_sementara')) {
            throw new \RuntimeException('Mode MASUK_SEMENTARA tidak boleh aktif di lingkungan produksi!');
        }

        // Auto-seed: pastikan materi dan kuis selalu tersedia di database
        try {
            if (Schema::hasTable('sub_bab') && SubBab::count() === 0) {
                (new SubBabSeeder())->run();
                if (Schema::hasTable('kuis')) {
                    (new KuisSeeder())->run();
                }
                if (Schema::hasTable('soal_evaluasi')) {
                    (new SoalEvaluasiSeeder())->run();
                }
            }
        } catch (\Throwable $e) {
            // Tangkap jika database belum siap atau sedang migrasi
        }
    }
}
