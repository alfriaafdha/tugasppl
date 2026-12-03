<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengguna;
use App\Models\SubBab;
use App\Models\TransaksiHint;
use App\Services\Progres\ProgresService;
use Illuminate\View\View;

class DasborAdminController extends Controller
{
    public function index(): View
    {
        TransaksiHint::kedaluwarsakanMenungguBukti();
        $statistik = [
            'total_pengguna' => Pengguna::count(),
            'total_transaksi' => TransaksiHint::count(),
            'pending' => TransaksiHint::where('status', 'pending')->count(),
            'approved' => TransaksiHint::where('status', 'approved')->count(),
            'total_hint' => (3 * Pengguna::where('peran', 'siswa')->count())
                + (int) TransaksiHint::where('status', 'approved')->sum('jumlah_hint'),
        ];
        $transaksiTerbaru = TransaksiHint::with('pengguna')->latest()->limit(8)->get();
        $progresService = app(ProgresService::class);
        $materiList = SubBab::with('kuis')->orderBy('urutan')->get();
        $materiIds = $materiList->pluck('id');
        $siswaProgress = Pengguna::where('peran', 'siswa')
            ->with(['progresSiswa', 'evaluasiAkhir'])
            ->orderBy('nama')
            ->get()
            ->map(function (Pengguna $siswa) use ($progresService, $materiIds, $materiList): array {
                $progresService->pastikanProgressSiswa($siswa);
                $siswa->unsetRelation('progresSiswa');
                $siswa->load('progresSiswa');
                $jumlahTuntas = $siswa->progresSiswa
                    ->whereIn('sub_bab_id', $materiIds)
                    ->where('status_tuntas', true)
                    ->count();

                return [
                    'nama' => $siswa->nama,
                    'email' => $siswa->email,
                    'progres' => $progresService->persenProgres($siswa),
                    'jumlah_tuntas' => $jumlahTuntas,
                    'total_materi' => $materiList->count(),
                    'evaluasi_terbuka' => $progresService->evaluasiTerbuka($siswa),
                    'evaluasi_dimulai' => $siswa->evaluasiAkhir->isNotEmpty(),
                ];
            });

        return view('admin.monetisasi.dashboard', compact('statistik', 'transaksiTerbaru', 'materiList', 'siswaProgress'));
    }
}
