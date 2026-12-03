<?php

use App\Http\Controllers\AutentikasiController;
use App\Http\Controllers\Admin\DasborAdminController;
use App\Http\Controllers\Admin\PaketHintAdminController;
use App\Http\Controllers\Admin\PengaturanQrisAdminController;
use App\Http\Controllers\Admin\PenggunaAdminController;
use App\Http\Controllers\Admin\TransaksiHintAdminController;
use App\Http\Controllers\Guru\DasborGuruController;
use App\Http\Controllers\Guru\DetailSiswaController;
use App\Http\Controllers\Guru\RingkasanMateriController;
use App\Http\Controllers\KeluarController;
use App\Http\Controllers\Siswa\DasborSiswaController;
use App\Http\Controllers\Siswa\EvaluasiController;
use App\Http\Controllers\Siswa\HintController;
use App\Http\Controllers\Siswa\KuisController;
use App\Http\Controllers\Siswa\PembelianHintController;
use App\Http\Controllers\Siswa\SubBabController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes - AljabarLearn
|--------------------------------------------------------------------------
*/

// Autentikasi tunggal untuk semua peran.
Route::get('/', [AutentikasiController::class, 'formMasuk'])->name('landing');
Route::get('/masuk', [AutentikasiController::class, 'formMasuk'])->name('login');
Route::post('/masuk', [AutentikasiController::class, 'masuk'])->middleware('throttle:10,1')->name('masuk.proses');
Route::get('/daftar', [AutentikasiController::class, 'formDaftar'])->name('daftar');
Route::post('/daftar', [AutentikasiController::class, 'daftar'])->middleware('throttle:5,1')->name('daftar.proses');
Route::post('/keluar', [KeluarController::class, 'keluar'])->name('keluar');

// URL lama tetap menuju form autentikasi bersama.
Route::get('/admin/masuk', fn () => redirect()->route('login'))->name('admin.login');
Route::middleware('auth')->get('/hint/qris/gambar', [PembelianHintController::class, 'gambarQris'])->name('hint.qris.gambar');

// Area Pembelajaran Siswa (Peran: Siswa)
Route::middleware(['auth', 'peran:siswa'])->group(function () {
    // Dasbor Siswa
    Route::get('/dashboard', [DasborSiswaController::class, 'index'])->name('dashboard');
    Route::get('/siswa/dasbor', [DasborSiswaController::class, 'index'])->name('siswa.dasbor');

    // Rute /materi langsung mengarahkan ke Sub-Bab pertama
    Route::get('/materi', function () {
        $subBab = \App\Models\SubBab::orderBy('urutan')->first();
        if ($subBab) {
            return redirect()->route('siswa.subbab.show', $subBab->id);
        }
        return redirect()->route('dashboard');
    })->name('materi');

    // Akses materi per sub-bab
    Route::get('/sub-bab/{subBab}', [SubBabController::class, 'show'])
        ->middleware('subbab.terbuka')
        ->name('siswa.subbab.show');

    // Kuis Latihan Sub-Bab
    Route::post('/sub-bab/{subBab}/kuis/mulai', [KuisController::class, 'mulai'])
        ->middleware('subbab.terbuka')
        ->name('siswa.kuis.mulai');

    Route::post('/sub-bab/{subBab}/kuis/ulang', [KuisController::class, 'ulang'])
        ->middleware('subbab.terbuka')
        ->name('siswa.kuis.ulang');

    Route::get('/sesi/{sesi}/soal/{nomor}', [KuisController::class, 'soal'])
        ->name('siswa.kuis.soal');

    Route::get('/sesi/{sesi}/hasil', [KuisController::class, 'hasil'])
        ->name('siswa.kuis.hasil');

    Route::post('/sesi/{sesi}/soal/{nomor}/cek-step', [KuisController::class, 'cekStep'])
        ->name('siswa.kuis.cek-step');

    Route::post('/sesi/{sesi}/soal/{nomor}/kumpul', [KuisController::class, 'kumpul'])
        ->name('siswa.kuis.kumpul');

    // Socratic AI Hint (Hanya untuk kuis latihan, tidak ada di Evaluasi)
    Route::post('/sesi/{sesi}/soal/{nomor}/hint', [HintController::class, 'mintaHint'])
        ->name('siswa.kuis.hint');

    // Pembelian Hint manual menggunakan QRIS statis.
    Route::get('/hint/riwayat', [PembelianHintController::class, 'riwayat'])->name('siswa.hint.riwayat');
    Route::post('/hint/pesanan', [PembelianHintController::class, 'buatPesanan'])->middleware('throttle:10,1')->name('siswa.hint.pesanan');
    Route::get('/hint/pesanan/{transaksi}', [PembelianHintController::class, 'pembayaran'])->name('siswa.hint.pembayaran');
    Route::post('/hint/pesanan/{transaksi}/bukti', [PembelianHintController::class, 'unggahBukti'])->middleware('throttle:10,1')->name('siswa.hint.bukti');

    // Evaluasi Akhir tersedia untuk siswa dan steril dari AI.
    Route::middleware('evaluasi.terbuka')->group(function () {
        Route::get('/evaluasi', [EvaluasiController::class, 'index'])->name('siswa.evaluasi.index');
        Route::post('/evaluasi/mulai', [EvaluasiController::class, 'mulai'])->name('siswa.evaluasi.mulai');
        Route::get('/evaluasi/{evaluasi}', [EvaluasiController::class, 'kerja'])->name('siswa.evaluasi.kerja');
        Route::put('/evaluasi/{evaluasi}/jawaban/{soal}', [EvaluasiController::class, 'simpanJawaban'])->name('siswa.evaluasi.jawaban');
        Route::post('/evaluasi/{evaluasi}/kumpul', [EvaluasiController::class, 'kumpul'])->name('siswa.evaluasi.kumpul');
        Route::get('/evaluasi/{evaluasi}/hasil', [EvaluasiController::class, 'hasil'])->name('siswa.evaluasi.hasil');
    });
});

// Dashboard Admin hanya dapat diakses akun dengan peran admin.
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [DasborAdminController::class, 'index'])->name('dashboard');
    Route::get('/transaksi', [TransaksiHintAdminController::class, 'index'])->name('transaksi.index');
    Route::get('/transaksi/{transaksi}', [TransaksiHintAdminController::class, 'show'])->name('transaksi.show');
    Route::get('/transaksi/{transaksi}/bukti', [TransaksiHintAdminController::class, 'bukti'])->name('transaksi.bukti');
    Route::post('/transaksi/{transaksi}/setujui', [TransaksiHintAdminController::class, 'setujui'])->name('transaksi.setujui');
    Route::post('/transaksi/{transaksi}/tolak', [TransaksiHintAdminController::class, 'tolak'])->name('transaksi.tolak');
    Route::get('/paket-hint', [PaketHintAdminController::class, 'index'])->name('paket.index');
    Route::post('/paket-hint', [PaketHintAdminController::class, 'simpan'])->name('paket.simpan');
    Route::put('/paket-hint/{paket}', [PaketHintAdminController::class, 'perbarui'])->name('paket.perbarui');
    Route::patch('/paket-hint/{paket}/status', [PaketHintAdminController::class, 'ubahStatus'])->name('paket.status');
    Route::get('/pengaturan-qris', [PengaturanQrisAdminController::class, 'index'])->name('qris.index');
    Route::put('/pengaturan-qris', [PengaturanQrisAdminController::class, 'simpan'])->name('qris.simpan');
    Route::get('/pengguna', [PenggunaAdminController::class, 'index'])->name('pengguna.index');
});

// Area Dasbor Guru (Peran: Guru, Baca-Saja)
Route::middleware(['auth', 'peran:guru'])->prefix('guru')->group(function () {
    Route::get('/', [DasborGuruController::class, 'index'])->name('guru.dasbor');
    Route::get('/siswa/{siswa}', [DetailSiswaController::class, 'show'])->name('guru.siswa.detail');
    Route::get('/ringkasan-materi', [RingkasanMateriController::class, 'index'])->name('guru.ringkasan');
});
