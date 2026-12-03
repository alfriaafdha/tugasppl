<?php

namespace App\Http\Controllers;

use App\Models\StudentProgress;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProgressController extends Controller
{
    /**
     * Simpan pembaruan progres belajar siswa via AJAX/Fetch
     */
    public function updateProgress(Request $request)
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);
        }

        $progress = $user->progress ?: StudentProgress::create([
            'user_id' => $user->id,
            'status' => 'Sedang Belajar',
            'last_activity_at' => now(),
        ]);

        // Update Sub-Bab jika ada
        if ($request->has('subbab')) {
            $sub = (int) $request->subbab;
            $completed = $request->boolean('completed');
            $score = (int) $request->input('score', 0);

            if ($sub === 1) {
                $progress->subbab_1_completed = $completed;
                $progress->subbab_1_score = max($progress->subbab_1_score, $score);
            } elseif ($sub === 2) {
                $progress->subbab_2_completed = $completed;
                $progress->subbab_2_score = max($progress->subbab_2_score, $score);
            } elseif ($sub === 3) {
                $progress->subbab_3_completed = $completed;
                $progress->subbab_3_score = max($progress->subbab_3_score, $score);
            } elseif ($sub === 4) {
                $progress->subbab_4_completed = $completed;
                $progress->subbab_4_score = max($progress->subbab_4_score, $score);
            }
        }

        // Update Evaluasi Akhir jika ada
        if ($request->has('evaluasi_completed')) {
            $progress->evaluasi_completed = true;
            $progress->evaluasi_score = (int) $request->input('evaluasi_score', 0);
            $progress->evaluasi_benar = (int) $request->input('evaluasi_benar', 0);
        }

        $progress->recalculateProgress();

        return response()->json([
            'success' => true,
            'total_progress' => $progress->total_progress,
            'status' => $progress->status,
            'subbab_1' => $progress->subbab_1_completed,
            'subbab_2' => $progress->subbab_2_completed,
            'subbab_3' => $progress->subbab_3_completed,
            'subbab_4' => $progress->subbab_4_completed,
            'evaluasi' => $progress->evaluasi_completed,
        ]);
    }

    /**
     * Ambil data progres siswa saat ini
     */
    public function getProgress()
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json(['success' => false], 401);
        }

        $progress = $user->progress ?: StudentProgress::create([
            'user_id' => $user->id,
            'status' => 'Baru Mendaftar',
            'last_activity_at' => now(),
        ]);

        return response()->json([
            'success' => true,
            'progress' => $progress,
        ]);
    }
}
