<?php

namespace App\Services\Progres;

use App\Models\LangkahKuis;
use App\Models\Pengguna;
use App\Models\ProgresSiswa;
use App\Models\SesiKuis;
use App\Models\SoalKuis;
use App\Models\SubBab;

class ProgresService
{
    /** Pastikan baris progress tersedia tanpa mengubah progress yang sudah tersimpan. */
    public function pastikanProgressSiswa(Pengguna $pengguna): void
    {
        if (! $pengguna->isSiswa()) {
            return;
        }

        foreach (SubBab::orderBy('urutan')->get(['id']) as $subBab) {
            ProgresSiswa::firstOrCreate(
                ['pengguna_id' => $pengguna->id, 'sub_bab_id' => $subBab->id],
                ['status_tuntas' => false, 'tanggal_tuntas' => null]
            );
        }
    }

    /** Persentase materi tuntas dari jumlah materi yang benar-benar ada di database. */
    public function persenProgres(Pengguna $pengguna): int
    {
        $subBabIds = SubBab::orderBy('urutan')->pluck('id');
        $total = $subBabIds->count();
        if ($total === 0) {
            return 0;
        }

        $this->pastikanProgressSiswa($pengguna);
        $tuntas = ProgresSiswa::where('pengguna_id', $pengguna->id)
            ->whereIn('sub_bab_id', $subBabIds)
            ->where('status_tuntas', true)
            ->count();

        return (int) round(($tuntas / $total) * 100);
    }

    /** Materi pertama dalam urutan database terbuka; materi lain menunggu materi sebelumnya. */
    public function subBabTerbuka(Pengguna $pengguna, SubBab $subBab): bool
    {
        $sebelumnya = SubBab::where('urutan', '<', $subBab->urutan)
            ->orderByDesc('urutan')
            ->first();

        if (! $sebelumnya) {
            return true;
        }

        return ProgresSiswa::where('pengguna_id', $pengguna->id)
            ->where('sub_bab_id', $sebelumnya->id)
            ->where('status_tuntas', true)
            ->exists();
    }

    /** Ringkasan satu materi untuk kartu dashboard dan laporan Admin. */
    public function ringkasanSubBab(Pengguna $pengguna, SubBab $subBab): array
    {
        $progres = ProgresSiswa::firstOrCreate(
            ['pengguna_id' => $pengguna->id, 'sub_bab_id' => $subBab->id],
            ['status_tuntas' => false, 'tanggal_tuntas' => null]
        );
        $tuntas = (bool) $progres->status_tuntas;
        $terbuka = $this->subBabTerbuka($pengguna, $subBab);
        $persen = $tuntas ? 100 : $this->persenKuis($pengguna, $subBab);

        return [
            'tuntas' => $tuntas,
            'terbuka' => $terbuka,
            'status' => $tuntas ? 'completed' : ($terbuka ? 'in_progress' : 'locked'),
            'persen' => $persen,
        ];
    }

    /** Progres kuis dari percobaan terbaru; jawaban salah tidak dihitung selesai. */
    public function persenKuis(Pengguna $pengguna, SubBab $subBab): int
    {
        $kuis = $subBab->kuis;
        if (! $kuis) {
            return 0;
        }

        $totalSoal = SoalKuis::where('kuis_id', $kuis->id)->count();
        if ($totalSoal === 0) {
            return 0;
        }

        $sesi = SesiKuis::where('pengguna_id', $pengguna->id)
            ->where('kuis_id', $kuis->id)
            ->latest('id')
            ->first();
        if (! $sesi) {
            return 0;
        }

        $soalBenar = LangkahKuis::where('sesi_kuis_id', $sesi->id)
            ->where('dikumpulkan', true)
            ->where('cocok_jawaban_akhir', true)
            ->distinct('soal_kuis_id')
            ->count('soal_kuis_id');

        return min(100, (int) round(($soalBenar / $totalSoal) * 100));
    }

    /** Tuntaskan otomatis hanya dari alur kuis yang telah memvalidasi semua jawaban. */
    public function tandaiTuntas(Pengguna $pengguna, SubBab $subBab): void
    {
        if (! $this->subBabTerbuka($pengguna, $subBab)) {
            throw new \DomainException('Materi masih terkunci sampai materi sebelumnya tuntas.');
        }

        $progres = ProgresSiswa::firstOrCreate(
            ['pengguna_id' => $pengguna->id, 'sub_bab_id' => $subBab->id],
            ['status_tuntas' => false, 'tanggal_tuntas' => null]
        );

        if (! $progres->status_tuntas) {
            $progres->update(['status_tuntas' => true, 'tanggal_tuntas' => now()]);
        }
    }

    /** Evaluasi terbuka hanya jika setidaknya ada satu materi dan semuanya tuntas. */
    public function evaluasiTerbuka(Pengguna $pengguna): bool
    {
        $total = SubBab::count();
        return $total > 0 && $this->persenProgres($pengguna) === 100;
    }

    public function jumlahMateriTersisa(Pengguna $pengguna): int
    {
        $total = SubBab::count();
        if ($total === 0) {
            return 0;
        }

        $this->pastikanProgressSiswa($pengguna);
        $tuntas = ProgresSiswa::where('pengguna_id', $pengguna->id)
            ->whereIn('sub_bab_id', SubBab::pluck('id'))
            ->where('status_tuntas', true)
            ->count();

        return max(0, $total - $tuntas);
    }
}
