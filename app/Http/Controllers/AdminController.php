<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\StudentProgress;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    /**
     * Halaman Dashboard Admin untuk Memantau Progress Siswa
     */
    public function index(Request $request)
    {
        $search = $request->input('search');
        $statusFilter = $request->input('status');

        $query = User::where('role', 'siswa')
            ->with('progress');

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('kelas', 'like', "%{$search}%");
            });
        }

        if ($statusFilter) {
            $query->whereHas('progress', function ($q) use ($statusFilter) {
                $q->where('status', $statusFilter);
            });
        }

        $students = $query->latest()->paginate(10)->withQueryString();

        // Statistik Ringkasan untuk Panel Guru/Admin
        $totalStudents = User::where('role', 'siswa')->count();
        $completedEval = StudentProgress::where('evaluasi_completed', true)->count();
        $avgScore = StudentProgress::where('evaluasi_completed', true)->avg('evaluasi_score');
        $activeLearning = StudentProgress::where('total_progress', '>', 0)
            ->where('total_progress', '<', 100)
            ->count();

        return view('admin.dashboard', compact(
            'students',
            'totalStudents',
            'completedEval',
            'avgScore',
            'activeLearning',
            'search',
            'statusFilter'
        ));
    }

    /**
     * Tampilkan detail progres siswa spesifik (modal / JSON)
     */
    public function showStudent($id)
    {
        $student = User::where('role', 'siswa')
            ->with('progress')
            ->findOrFail($id);

        return response()->json([
            'success' => true,
            'student' => $student,
        ]);
    }

    /**
     * Reset progres siswa jika guru mengizinkan mengulang dari awal
     */
    public function resetStudent($id)
    {
        $student = User::where('role', 'siswa')->findOrFail($id);
        
        if ($student->progress) {
            $student->progress->update([
                'subbab_1_completed' => false,
                'subbab_1_score' => 0,
                'subbab_2_completed' => false,
                'subbab_2_score' => 0,
                'subbab_3_completed' => false,
                'subbab_3_score' => 0,
                'subbab_4_completed' => false,
                'subbab_4_score' => 0,
                'evaluasi_completed' => false,
                'evaluasi_score' => null,
                'evaluasi_benar' => 0,
                'total_progress' => 0,
                'status' => 'Baru Mendaftar',
                'last_activity_at' => now(),
            ]);
        }

        return back()->with('success', "Progres siswa {$student->name} berhasil di-reset.");
    }
}
