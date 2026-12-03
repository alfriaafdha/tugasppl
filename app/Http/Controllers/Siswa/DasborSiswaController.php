<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\SubBab;
use App\Services\Progres\ProgresService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\View\View;

class DasborSiswaController extends Controller
{
    public function __construct(protected ProgresService $progresService)
    {
    }

    public function index(): View
    {
        $siswa = Auth::user();

        // Pastikan materi ter-seed jika tabel masih kosong
        if (SubBab::count() === 0) {
            try {
                (new \Database\Seeders\SubBabSeeder())->run();
                (new \Database\Seeders\KuisSeeder())->run();
                (new \Database\Seeders\SoalEvaluasiSeeder())->run();
            } catch (\Throwable $e) {
                // Abaikan kesalahan
            }
        }

        $persen = $this->progresService->persenProgres($siswa);
        $evaluasiTerbuka = $this->progresService->evaluasiTerbuka($siswa);
        $jumlahMateriTersisa = $this->progresService->jumlahMateriTersisa($siswa);

        $subBabs = SubBab::with(['kuis', 'progresSiswa' => function ($q) use ($siswa) {
            $q->where('pengguna_id', $siswa->id);
        }])->orderBy('urutan')->get();

        $daftarSubBab = $subBabs->map(function ($sb) use ($siswa, $subBabs) {
            $ringkasan = $this->progresService->ringkasanSubBab($siswa, $sb);
            $materiSebelumnya = $subBabs->where('urutan', '<', $sb->urutan)->sortByDesc('urutan')->first();
            return [
                'model' => $sb,
                'id' => $sb->id,
                'urutan' => $sb->urutan,
                'judul' => $sb->judul,
                'deskripsi' => Str::limit(trim(strip_tags(Str::markdown($sb->teks_materi ?? ''))), 150),
                'status_tuntas' => $ringkasan['tuntas'],
                'status_terbuka' => $ringkasan['terbuka'],
                'status' => $ringkasan['status'],
                'persen' => $ringkasan['persen'],
                'materi_sebelumnya' => $materiSebelumnya?->judul ?? 'materi sebelumnya',
                'kuis_id' => $sb->kuis?->id,
            ];
        });

        $riwayatEvaluasi = $siswa->evaluasiAkhir()->orderByDesc('id')->get();
        $kamusIstilah = require database_path('seeders/data/kamus-istilah.php');

        $totalSesi = $siswa->sesiKuis()->count();
        $sesiSelesai = $siswa->sesiKuis()->where('status', 'selesai')->count();
        $evaluasiTerbaik = $siswa->evaluasiAkhir()->max('nilai');
        $lulusEvaluasi = $siswa->evaluasiAkhir()->where('lulus_kkm', true)->exists();

        return view('siswa.dasbor', compact(
            'siswa',
            'persen',
            'daftarSubBab',
            'evaluasiTerbuka',
            'jumlahMateriTersisa',
            'riwayatEvaluasi',
            'kamusIstilah',
            'totalSesi',
            'sesiSelesai',
            'evaluasiTerbaik',
            'lulusEvaluasi'
        ));
    }
}
