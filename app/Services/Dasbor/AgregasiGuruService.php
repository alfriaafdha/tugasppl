<?php

namespace App\Services\Dasbor;

use App\Models\Kuis;
use App\Models\LangkahKuis;
use App\Models\Pengguna;
use App\Models\SesiKuis;
use App\Models\SoalKuis;
use App\Models\SubBab;
use App\Services\Progres\ProgresService;

class AgregasiGuruService
{
    public function __construct(protected ProgresService $progresService)
    {
    }

    /**
     * Mengambil daftar semua siswa beserta persentase progres dan sub-bab terakhir
     */
    public function daftarSiswa(): array
    {
        $siswaList = Pengguna::where('peran', 'siswa')
            ->with(['progresSiswa.subBab', 'sesiKuis.kuis.subBab', 'evaluasiAkhir'])
            ->orderBy('nama')
            ->get();

        $hasil = [];

        foreach ($siswaList as $siswa) {
            $persen = $this->progresService->persenProgres($siswa);

            // Sub-bab terakhir yang tuntas atau sedang dikerjakan
            $subBabTerakhir = $siswa->progresSiswa
                ->where('status_tuntas', true)
                ->sortByDesc(fn ($p) => $p->subBab->urutan ?? 0)
                ->first()?->subBab?->judul ?? 'Belum memulai';

            $totalSesi = $siswa->sesiKuis->count();
            $evaluasiTerbaik = $siswa->evaluasiAkhir->max('nilai');
            $lulusEvaluasi = $siswa->evaluasiAkhir->where('lulus_kkm', true)->isNotEmpty();

            $hasil[] = [
                'id' => $siswa->id,
                'nama' => $siswa->nama,
                'email' => $siswa->email,
                'progres' => $persen,
                'sub_bab_terakhir' => $subBabTerakhir,
                'total_sesi' => $totalSesi,
                'nilai_evaluasi' => $evaluasiTerbaik,
                'lulus_evaluasi' => $lulusEvaluasi,
            ];
        }

        return $hasil;
    }

    /**
     * Mengambil ringkasan statistik agregat kelas
     */
    public function statistikKelas(): array
    {
        $siswaList = Pengguna::where('peran', 'siswa')->with(['evaluasiAkhir', 'progresSiswa'])->get();
        $totalSiswa = $siswaList->count();
        if ($totalSiswa === 0) {
            return [
                'total_siswa' => 0,
                'avg_progres' => 0,
                'siswa_tuntas' => 0,
                'siswa_lulus_evaluasi' => 0,
                'avg_nilai_evaluasi' => 0,
            ];
        }

        $totalProgres = 0;
        $siswaTuntas = 0;
        $siswaLulus = 0;
        $nilaiList = [];

        foreach ($siswaList as $siswa) {
            $p = $this->progresService->persenProgres($siswa);
            $totalProgres += $p;
            if ($p === 100) {
                $siswaTuntas++;
            }
            if ($siswa->evaluasiAkhir->where('lulus_kkm', true)->isNotEmpty()) {
                $siswaLulus++;
            }
            $maxNilai = $siswa->evaluasiAkhir->max('nilai');
            if ($maxNilai !== null) {
                $nilaiList[] = $maxNilai;
            }
        }

        return [
            'total_siswa' => $totalSiswa,
            'avg_progres' => (int) round($totalProgres / $totalSiswa),
            'siswa_tuntas' => $siswaTuntas,
            'siswa_lulus_evaluasi' => $siswaLulus,
            'avg_nilai_evaluasi' => count($nilaiList) > 0 ? (int) round(array_sum($nilaiList) / count($nilaiList)) : 0,
        ];
    }

    /**
     * Mengambil ringkasan materi sulit per sub-bab, per subtopik, dan per soal
     */
    public function ringkasanMateriSulit(): array
    {
        $subBabs = SubBab::with(['kuis.soalKuis'])->orderBy('urutan')->get();

        $ringkasan = [];

        foreach ($subBabs as $subBab) {
            $kuis = $subBab->kuis;
            if (! $kuis) {
                continue;
            }

            $sesiList = SesiKuis::where('kuis_id', $kuis->id)->get();
            $sesiSelesai = $sesiList->where('status', 'selesai');
            $avgDurasi = $sesiSelesai->avg('durasi_detik') ?? 0;
            $avgPercobaan = SesiKuis::where('kuis_id', $kuis->id)->groupBy('pengguna_id')->selectRaw('count(*) as count')->pluck('count')->avg() ?? 1;
            $avgHint = $sesiSelesai->avg('jumlah_hint_ai') ?? 0;

            // Analitik mencakup sesi yang masih berlangsung. Baris jawaban akhir bukan percobaan langkah.
            $langkahSemua = LangkahKuis::whereIn('sesi_kuis_id', $sesiList->pluck('id'))
                ->where('dikumpulkan', false)
                ->get();
            $totalLangkah = $langkahSemua->count();
            $salahLangkah = $langkahSemua->where('status_benar', false)->count();
            $persenSalah = $totalLangkah > 0 ? round(($salahLangkah / $totalLangkah) * 100, 1) : 0;

            // Rincian per soal
            $detailSoal = [];
            foreach ($kuis->soalKuis as $soal) {
                $langkahSoal = LangkahKuis::where('soal_kuis_id', $soal->id)
                    ->whereIn('sesi_kuis_id', $sesiList->pluck('id'))
                    ->where('dikumpulkan', false)
                    ->get();
                $tot = $langkahSoal->count();
                $sal = $langkahSoal->where('status_benar', false)->count();
                $pctSalah = $tot > 0 ? round(($sal / $tot) * 100, 1) : 0;

                $detailSoal[] = [
                    'nomor' => $soal->nomor,
                    'subtopik' => $soal->subtopik,
                    'tipe' => $soal->tipe,
                    'teks_soal' => $soal->teks_soal,
                    'total_langkah' => $tot,
                    'persen_salah' => $pctSalah,
                ];
            }

            $ringkasan[] = [
                'sub_bab_id' => $subBab->id,
                'judul' => $subBab->judul,
                'urutan' => $subBab->urutan,
                'avg_durasi_detik' => (int) round($avgDurasi),
                'avg_percobaan' => round($avgPercobaan, 1),
                'avg_hint' => round($avgHint, 1),
                'persen_salah' => $persenSalah,
                'soal' => $detailSoal,
            ];
        }

        return $ringkasan;
    }

    /**
     * Mengambil detail lengkap seorang siswa untuk pemantauan guru
     */
    public function detailSiswa(Pengguna $siswa): array
    {
        $sesiList = SesiKuis::with(['kuis.subBab', 'kuis.soalKuis', 'langkahKuis.soalKuis'])
            ->where('pengguna_id', $siswa->id)
            ->orderByDesc('id')
            ->get();

        $evaluasiList = $siswa->evaluasiAkhir()->orderByDesc('id')->get();

        return [
            'siswa' => $siswa,
            'progres' => $this->progresService->persenProgres($siswa),
            'sesi_kuis' => $sesiList,
            'evaluasi_akhir' => $evaluasiList,
            'ringkasan_penguasaan' => $this->ringkasanPenguasaan($sesiList),
            'ringkasan_subbab' => $this->ringkasanSubbab($sesiList),
        ];
    }

    /** Ringkasan berbasis hasil jawaban per subtopik untuk tiap percobaan kuis. */
    private function ringkasanPenguasaan($sesiList): array
    {
        $kkm = (int) config('aljabarlearn.kkm_evaluasi', 65);
        $hasil = [];
        foreach ($sesiList as $sesi) {
            $kelompok = [];
            foreach ($sesi->kuis?->soalKuis ?? [] as $soal) {
                $topik = trim((string) $soal->subtopik) ?: 'Materi umum';
                $baris = $sesi->langkahKuis->where('soal_kuis_id', $soal->id);
                $jawabanAkhir = $baris->where('dikumpulkan', true)->last();
                $data = $kelompok[$topik] ?? ['topik' => $topik, 'nomor_soal' => [], 'benar' => 0, 'total' => 0, 'jumlah_soal' => 0, 'langkah_salah' => 0];
                $data['nomor_soal'][] = $soal->nomor;
                $data['jumlah_soal']++;
                if ($jawabanAkhir) {
                    $data['total']++;
                    $data['benar'] += $jawabanAkhir->cocok_jawaban_akhir ? 1 : 0;
                }
                $data['langkah_salah'] += $baris->where('dikumpulkan', false)->where('status_benar', false)->count();
                $kelompok[$topik] = $data;
            }
            foreach ($kelompok as &$data) {
                $data['persen'] = $data['total'] ? (int) round($data['benar'] / $data['total'] * 100) : null;
                $lengkap = $data['total'] === $data['jumlah_soal'];
                $data['status'] = ! $lengkap ? 'Belum cukup data' : ($data['persen'] >= $kkm ? 'Menguasai' : ($data['persen'] >= 50 ? 'Perlu latihan' : 'Belum menguasai'));
                $data['nomor_soal'] = implode(', ', $data['nomor_soal']);
            }
            unset($data);
            $hasil[$sesi->id] = array_values($kelompok);
        }

        return $hasil;
    }

    /** Ringkasan manual per subbab; kesimpulan penguasaan hanya dibuat jika semua soal sudah dikumpulkan. */
    private function ringkasanSubbab($sesiList): array
    {
        $kkm = (int) config('aljabarlearn.kkm_evaluasi', 65);
        $hasil = [];
        foreach ($sesiList as $sesi) {
            $soalList = $sesi->kuis?->soalKuis ?? collect();
            $jumlahSoal = $soalList->count();
            $dijawab = 0;
            $benar = 0;

            foreach ($soalList as $soal) {
                $jawabanAkhir = $sesi->langkahKuis
                    ->where('soal_kuis_id', $soal->id)
                    ->where('dikumpulkan', true)
                    ->last();
                if ($jawabanAkhir) {
                    $dijawab++;
                    $benar += $jawabanAkhir->cocok_jawaban_akhir ? 1 : 0;
                }
            }

            $persen = $dijawab ? (int) round($benar / $dijawab * 100) : null;
            $lengkap = $jumlahSoal > 0 && $dijawab === $jumlahSoal;
            $hasil[$sesi->id] = [
                'judul' => $sesi->kuis?->subBab?->judul ?? 'Materi subbab',
                'jumlah_soal' => $jumlahSoal,
                'dijawab' => $dijawab,
                'benar' => $benar,
                'persen' => $persen,
                'status' => ! $lengkap ? 'Belum cukup data' : ($persen >= $kkm ? 'Menguasai' : ($persen >= 50 ? 'Perlu latihan' : 'Belum menguasai')),
            ];
        }

        return $hasil;
    }
}
