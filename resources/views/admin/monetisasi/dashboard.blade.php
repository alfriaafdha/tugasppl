@extends('layouts.admin')

@section('title', 'Dashboard Admin - AljabarLearn')

@section('isi_admin')
<div style="max-width:1200px;margin:0 auto;">
    <div style="margin-bottom:1.25rem;"><h2 style="margin:0;color:var(--teks-utama);">Dashboard Monetisasi Hint</h2><p style="margin:.35rem 0 0;color:var(--teks-pudar);">Ringkasan top up dan kredit Hint.</p></div>
    <div class="stats-grid" style="margin-bottom:1.25rem;">
        @foreach([
            ['Total pengguna', $statistik['total_pengguna'], 'fa-users'],
            ['Total transaksi', $statistik['total_transaksi'], 'fa-receipt'],
            ['Transaksi Pending', $statistik['pending'], 'fa-hourglass-half'],
            ['Transaksi Approved', $statistik['approved'], 'fa-circle-check'],
            ['Hint yang diberikan', number_format($statistik['total_hint'], 0, ',', '.'), 'fa-lightbulb'],
        ] as [$label, $value, $icon])
            <article class="stat-card"><p class="stat-label"><i class="fas {{ $icon }}" style="color:var(--biru-utama);margin-right:.4rem;"></i>{{ $label }}</p><p class="stat-value">{{ $value }}</p></article>
        @endforeach
    </div>
    <section class="kartu">
        <div style="display:flex;align-items:center;justify-content:space-between;gap:1rem;flex-wrap:wrap;margin-bottom:1rem;">
            <h3 style="margin:0;">Transaksi Terbaru</h3><a class="btn btn-secondary" href="{{ route('admin.transaksi.index') }}" style="text-decoration:none;">Lihat semua</a>
        </div>
        <div style="overflow-x:auto;">
            <table class="tabel-data" style="min-width:760px;">
                <thead><tr><th>ID transaksi</th><th>Pengguna</th><th>Paket</th><th>Nominal</th><th>Hint</th><th>Status</th><th></th></tr></thead>
                <tbody>
                    @forelse($transaksiTerbaru as $transaksi)
                        <tr>
                            <td>{{ $transaksi->kode_transaksi }}</td><td>{{ $transaksi->pengguna->nama }}<br><small>{{ $transaksi->pengguna->email }}</small></td>
                            <td>{{ $transaksi->nama_paket }}</td><td>Rp{{ number_format($transaksi->nominal_rupiah, 0, ',', '.') }}</td><td>{{ $transaksi->jumlah_hint }}</td>
                            <td><span class="badge {{ $transaksi->status === 'approved' ? 'badge-hijau' : ($transaksi->status === 'rejected' ? 'badge-merah' : 'badge-kuning') }}">{{ $transaksi->status === 'menunggu_bukti' ? 'Menunggu bukti' : ucfirst($transaksi->status) }}</span></td>
                            <td><a href="{{ route('admin.transaksi.show', $transaksi) }}">Detail</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="7" style="text-align:center;color:var(--teks-pudar);">Belum ada transaksi.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <section class="kartu" style="margin-top:1.25rem;">
        <div style="margin-bottom:1rem;">
            <h3 style="margin:0;">Urutan Materi</h3>
            <p style="margin:.35rem 0 0;color:var(--teks-pudar);">Materi yang tersedia di database, ditampilkan sesuai urutannya.</p>
        </div>
        @if($materiList->isEmpty())
            <p style="margin:0;color:var(--teks-pudar);">Belum ada materi di database.</p>
        @else
            <ol style="margin:0;padding-left:1.5rem;display:grid;gap:.65rem;">
                @foreach($materiList as $materi)
                    <li style="padding:.65rem .75rem;border-radius:10px;background:var(--abu-latar);">
                        <strong>{{ $materi->judul }}</strong>
                        <span style="color:var(--teks-pudar);">— {{ $materi->kuis ? $materi->kuis->soalKuis()->count() . ' soal kuis tersedia' : 'Kuis belum tersedia' }}</span>
                    </li>
                @endforeach
            </ol>
        @endif
    </section>

    <section class="kartu" style="margin-top:1.25rem;overflow-x:auto;">
        <div style="margin-bottom:1rem;">
            <h3 style="margin:0;">Progress Belajar Siswa</h3>
            <p style="margin:.35rem 0 0;color:var(--teks-pudar);">Informasi baca-saja berdasarkan penyelesaian materi dan riwayat evaluasi.</p>
        </div>
        <table class="tabel-data" style="min-width:850px;">
            <thead><tr><th>Siswa</th><th>Materi selesai</th><th>Progress</th><th>Akses evaluasi</th><th>Evaluasi dimulai</th></tr></thead>
            <tbody>
                @forelse($siswaProgress as $baris)
                    <tr>
                        <td><strong>{{ $baris['nama'] }}</strong><br><small>{{ $baris['email'] }}</small></td>
                        <td>{{ $baris['jumlah_tuntas'] }} / {{ $baris['total_materi'] }}</td>
                        <td style="min-width:150px;">
                            <div style="display:flex;justify-content:space-between;font-size:.78rem;margin-bottom:.3rem;"><span>Progress</span><strong>{{ $baris['progres'] }}%</strong></div>
                            <div style="height:7px;background:var(--abu-border);border-radius:99px;overflow:hidden;"><div style="height:100%;width:{{ $baris['progres'] }}%;background:var(--biru-utama);"></div></div>
                        </td>
                        <td><span class="badge {{ $baris['evaluasi_terbuka'] ? 'badge-hijau' : 'badge-kuning' }}">{{ $baris['evaluasi_terbuka'] ? 'Terbuka' : 'Terkunci' }}</span></td>
                        <td>{{ $baris['evaluasi_dimulai'] ? 'Sudah' : 'Belum' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" style="text-align:center;color:var(--teks-pudar);">Belum ada akun siswa.</td></tr>
                @endforelse
            </tbody>
        </table>
    </section>
</div>
@endsection
