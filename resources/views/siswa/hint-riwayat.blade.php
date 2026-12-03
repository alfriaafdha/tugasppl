@extends('layouts.siswa')

@section('judul', 'Riwayat Transaksi Hint')

@section('isi_siswa')
<div style="max-width:1100px;margin:0 auto;">
    <div style="margin-bottom:1rem;">
        <h2 style="margin:0;color:var(--teks-utama);">Riwayat Transaksi Hint</h2>
        <p style="color:var(--teks-pudar);margin:.35rem 0 0;">Status transaksi yang kamu buat.</p>
    </div>

    @if(session('success'))
        <div role="status" style="padding:.85rem 1rem;margin-bottom:1rem;border:1px solid var(--hijau-border);border-radius:12px;background:var(--hijau-bg);color:var(--hijau-benar);">{{ session('success') }}</div>
    @endif

    <section class="kartu" style="overflow-x:auto;">
        @if($transaksiList->isEmpty())
            <p style="color:var(--teks-pudar);">Belum ada transaksi Hint.</p>
        @else
            <table style="width:100%;min-width:720px;border-collapse:collapse;text-align:left;font-size:.88rem;">
                <thead><tr style="background:var(--abu-latar);color:var(--teks-pudar);">
                    <th style="padding:.8rem;">ID transaksi</th><th style="padding:.8rem;">Paket</th><th style="padding:.8rem;">Nominal</th><th style="padding:.8rem;">Hint</th><th style="padding:.8rem;">Tanggal</th><th style="padding:.8rem;">Status</th><th style="padding:.8rem;"></th>
                </tr></thead>
                <tbody>
                    @foreach($transaksiList as $transaksi)
                        <tr style="border-top:1px solid var(--abu-border);">
                            <td style="padding:.8rem;font-family:monospace;">{{ $transaksi->kode_transaksi }}</td>
                            <td style="padding:.8rem;">{{ $transaksi->nama_paket }}</td>
                            <td style="padding:.8rem;">Rp{{ number_format($transaksi->nominal_rupiah, 0, ',', '.') }}</td>
                            <td style="padding:.8rem;">{{ $transaksi->jumlah_hint }}</td>
                            <td style="padding:.8rem;">{{ $transaksi->created_at->format('d M Y, H:i') }}</td>
                            <td style="padding:.8rem;"><span class="badge {{ $transaksi->status === 'approved' ? 'badge-hijau' : ($transaksi->status === 'rejected' ? 'badge-merah' : ($transaksi->status === 'kedaluwarsa' ? 'badge-biru' : 'badge-kuning')) }}">{{ $transaksi->status === 'menunggu_bukti' ? 'Menunggu bukti' : ($transaksi->status === 'kedaluwarsa' ? 'Kedaluwarsa' : ucfirst($transaksi->status)) }}</span></td>
                            <td style="padding:.8rem;"><a href="{{ route('siswa.hint.pembayaran', $transaksi) }}">Detail</a></td>
                        </tr>
                        @if($transaksi->alasan_penolakan)
                            <tr><td colspan="7" style="padding:0 .8rem .8rem;color:var(--merah-salah);"><strong>Alasan penolakan:</strong> {{ $transaksi->alasan_penolakan }}</td></tr>
                        @endif
                    @endforeach
                </tbody>
            </table>
            <div style="margin-top:1rem;">{{ $transaksiList->links() }}</div>
        @endif
    </section>
</div>
@endsection
