<?php

namespace App\Services\Hint;

use App\Models\KreditHint;
use App\Models\Pengguna;
use App\Models\PenggunaanHint;
use App\Models\SesiKuis;
use App\Models\SoalKuis;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;

class KreditHintService
{
    /** Potong tepat satu kredit dan catat pemakaian secara atomik. */
    public function gunakan(Pengguna $pengguna, SesiKuis $sesi, SoalKuis $soal): array
    {
        try {
            return DB::transaction(function () use ($pengguna, $sesi, $soal): array {
                if (PenggunaanHint::where('sesi_kuis_id', $sesi->id)->where('soal_kuis_id', $soal->id)->exists()) {
                    return ['status' => 'sudah_digunakan'];
                }

                KreditHint::firstOrCreate(
                    ['pengguna_id' => $pengguna->id],
                    ['gratis_sisa' => 3, 'berbayar_sisa' => 0]
                );
                $kredit = KreditHint::where('pengguna_id', $pengguna->id)->lockForUpdate()->firstOrFail();

                if ($kredit->gratis_sisa > 0) {
                    $sumber = 'gratis';
                    $kredit->gratis_sisa--;
                } elseif ($kredit->berbayar_sisa > 0) {
                    $sumber = 'berbayar';
                    $kredit->berbayar_sisa--;
                } else {
                    return [
                        'status' => 'habis',
                        'gratis_sisa' => 0,
                        'berbayar_sisa' => 0,
                    ];
                }

                $kredit->save();
                PenggunaanHint::create([
                    'pengguna_id' => $pengguna->id,
                    'sesi_kuis_id' => $sesi->id,
                    'soal_kuis_id' => $soal->id,
                    'sumber_kredit' => $sumber,
                    'digunakan_pada' => now(),
                ]);

                return [
                    'status' => 'berhasil',
                    'sumber_kredit' => $sumber,
                    'gratis_sisa' => $kredit->gratis_sisa,
                    'berbayar_sisa' => $kredit->berbayar_sisa,
                ];
            });
        } catch (QueryException $e) {
            // Indeks unik menjadi pagar terakhir jika dua request masuk bersamaan.
            if (PenggunaanHint::where('sesi_kuis_id', $sesi->id)->where('soal_kuis_id', $soal->id)->exists()) {
                return ['status' => 'sudah_digunakan'];
            }

            throw $e;
        }
    }
}
