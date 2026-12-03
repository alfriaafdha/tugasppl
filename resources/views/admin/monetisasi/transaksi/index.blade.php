@extends('layouts.admin')

@section('title', 'Permintaan Top Up - AljabarLearn')

@section('isi_admin')
<div style="max-width:1250px;margin:0 auto;">
    <div style="margin-bottom:1rem;"><h2 style="margin:0;">Permintaan Top Up & Riwayat Transaksi</h2><p style="margin:.35rem 0;color:var(--teks-pudar);">Periksa bukti sebelum menyetujui pembayaran.</p></div>
    <section class="kartu" style="margin-bottom:1rem;">
        <form method="GET" style="display:flex;gap:.65rem;flex-wrap:wrap;">
            <input name="cari" value="{{ request('cari') }}" placeholder="Cari ID, nama, atau email" style="flex:1;min-width:220px;padding:.65rem;border:1px solid var(--abu-border);border-radius:9px;">
            <select name="status" style="padding:.65rem;border:1px solid var(--abu-border);border-radius:9px;">
                <option value="">Semua status</option>
                @foreach(['menunggu_bukti' => 'Menunggu bukti', 'pending' => 'Pending', 'approved' => 'Approved', 'rejected' => 'Rejected', 'kedaluwarsa' => 'Kedaluwarsa'] as $value => $label)
                    <option value="{{ $value }}" @selected(request('status') === $value)>{{ $label }}</option>
                @endforeach
            </select>
            <button class="btn btn-primary" type="submit">Cari</button>
            <a class="btn btn-secondary" href="{{ route('admin.transaksi.index') }}" style="text-decoration:none;">Reset</a>
        </form>
    </section>
    <section class="kartu" style="overflow-x:auto;padding:0;">
        <table class="tabel-data" style="min-width:1050px;">
            <thead><tr><th>ID transaksi</th><th>Nama / Email</th><th>Paket</th><th>Nominal</th><th>Jumlah Hint</th><th>Tanggal</th><th>Status</th><th>Aksi</th></tr></thead>
            <tbody>
                @forelse($transaksi as $item)
                    <tr>
                        <td style="font-family:monospace;">{{ $item->kode_transaksi }}</td><td>{{ $item->pengguna->nama }}<br><small>{{ $item->pengguna->email }}</small></td>
                        <td>{{ $item->nama_paket }}</td><td>Rp{{ number_format($item->nominal_rupiah, 0, ',', '.') }}</td><td>{{ $item->jumlah_hint }}</td>
                        <td>{{ $item->created_at->format('d M Y, H:i') }}</td>
                        <td><span class="badge {{ $item->status === 'approved' ? 'badge-hijau' : ($item->status === 'rejected' ? 'badge-merah' : ($item->status === 'kedaluwarsa' ? 'badge-biru' : 'badge-kuning')) }}">{{ $item->status === 'menunggu_bukti' ? 'Menunggu bukti' : ($item->status === 'kedaluwarsa' ? 'Kedaluwarsa' : ucfirst($item->status)) }}</span></td>
                        <td><a class="btn btn-secondary" href="{{ route('admin.transaksi.show', $item) }}" style="text-decoration:none;padding:.45rem .7rem;">Detail</a></td>
                    </tr>
                @empty
                    <tr><td colspan="8" style="text-align:center;padding:1.5rem;color:var(--teks-pudar);">Tidak ada transaksi yang cocok.</td></tr>
                @endforelse
            </tbody>
        </table>
        <div style="padding:1rem;">{{ $transaksi->links() }}</div>
    </section>
</div>
@endsection
