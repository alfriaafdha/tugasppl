<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\LangkahKuis;
use App\Models\SesiKuis;
use App\Models\SoalKuis;
use App\Services\Hint\HintService;
use App\Services\Hint\KreditHintService;
use App\Services\Progres\ProgresService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HintController extends Controller
{
    public function __construct(
        protected HintService $hintService,
        protected KreditHintService $kreditService,
        protected ProgresService $progresService
    )
    {
    }

    /**
     * Mengambil petunjuk Socratic AI untuk soal kuis latihan
     */
    public function mintaHint(Request $request, SesiKuis $sesi, int $nomor): JsonResponse
    {
        $siswa = Auth::user();

        // Validasi kepemilikan sesi
        if ($sesi->pengguna_id !== $siswa->id) {
            return response()->json(['error' => 'Akses ditolak.'], 403);
        }

        $subBab = $sesi->kuis?->subBab;
        if (! $subBab || ! $this->progresService->subBabTerbuka($siswa, $subBab)) {
            return response()->json(['error' => 'Materi kuis ini masih terkunci.'], 403);
        }

        $soal = SoalKuis::where('kuis_id', $sesi->kuis_id)
            ->where('nomor', $nomor)
            ->firstOrFail();

        if ($sesi->status !== 'berlangsung') {
            return response()->json(['pesan' => 'Sesi kuis ini sudah selesai.'], 409);
        }

        if (LangkahKuis::where('sesi_kuis_id', $sesi->id)
            ->where('soal_kuis_id', $soal->id)
            ->where('dikumpulkan', true)
            ->where('cocok_jawaban_akhir', true)
            ->exists()) {
            return response()->json(['pesan' => 'Soal ini sudah dijawab dengan benar.'], 409);
        }

        $pemakaian = $this->kreditService->gunakan($siswa, $sesi, $soal);
        if ($pemakaian['status'] === 'habis') {
            return response()->json([
                'pesan' => 'Kuota Hint kamu sudah habis.',
                'quota_habis' => true,
                'gratis_sisa' => 0,
                'berbayar_sisa' => 0,
            ], 402);
        }
        if ($pemakaian['status'] === 'sudah_digunakan') {
            return response()->json([
                'pesan' => 'Hint untuk soal ini sudah pernah digunakan pada percobaan ini.',
                'sudah_digunakan' => true,
            ], 409);
        }

        // Cari baris langkah terakhir yang dibuat siswa jika ada
        $langkahTerakhir = LangkahKuis::where('sesi_kuis_id', $sesi->id)
            ->where('soal_kuis_id', $soal->id)
            ->latest('nomor_baris')
            ->first()?->input_ekspresi;

        $hint = $this->hintService->mintaHint($sesi, $soal, $langkahTerakhir);

        return response()->json([
            'hint' => $hint,
            'jumlah_hint' => $sesi->jumlah_hint_ai,
            'sumber_kredit' => $pemakaian['sumber_kredit'],
            'gratis_sisa' => $pemakaian['gratis_sisa'],
            'berbayar_sisa' => $pemakaian['berbayar_sisa'],
        ]);
    }
}
