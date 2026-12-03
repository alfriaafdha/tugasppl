@extends('layouts.admin')

@section('title', 'Detail Transaksi - AljabarLearn')

@section('isi_admin')
<div style="max-width:1000px;margin:0 auto;">
    <div style="margin-bottom:1rem;"><a href="{{ route('admin.transaksi.index') }}" class="btn btn-secondary" style="text-decoration:none;"><i class="fas fa-arrow-left"></i> Kembali ke transaksi</a></div>
    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(min(100%,320px),1fr));gap:1rem;">
        <section class="kartu">
            <h2 style="margin-top:0;">Detail Transaksi</h2>
            <dl style="display:grid;grid-template-columns:130px 1fr;gap:.75rem .5rem;margin:0;">
                <dt>ID transaksi</dt><dd style="margin:0;font-family:monospace;">{{ $transaksi->kode_transaksi }}</dd>
                <dt>Pengguna</dt><dd style="margin:0;">{{ $transaksi->pengguna->nama }}<br>{{ $transaksi->pengguna->email }}</dd>
                <dt>Paket</dt><dd style="margin:0;">{{ $transaksi->nama_paket }}</dd>
                <dt>Nominal</dt><dd style="margin:0;">Rp{{ number_format($transaksi->nominal_rupiah, 0, ',', '.') }}</dd>
                <dt>Hint</dt><dd style="margin:0;">{{ $transaksi->jumlah_hint }}</dd>
                <dt>Tanggal</dt><dd style="margin:0;">{{ $transaksi->created_at->format('d M Y, H:i') }}</dd>
                <dt>Status</dt><dd style="margin:0;"><span class="badge {{ $transaksi->status === 'approved' ? 'badge-hijau' : ($transaksi->status === 'rejected' ? 'badge-merah' : ($transaksi->status === 'kedaluwarsa' ? 'badge-biru' : 'badge-kuning')) }}">{{ $transaksi->status === 'menunggu_bukti' ? 'Menunggu bukti' : ($transaksi->status === 'kedaluwarsa' ? 'Kedaluwarsa' : ucfirst($transaksi->status)) }}</span></dd>
                @if($transaksi->waktu_persetujuan)<dt>Disetujui</dt><dd style="margin:0;">{{ $transaksi->waktu_persetujuan->format('d M Y, H:i') }} oleh {{ $transaksi->adminPenyetuju?->nama ?? 'Admin' }}</dd>@endif
                @if($transaksi->alasan_penolakan)<dt>Alasan</dt><dd style="margin:0;color:var(--merah-salah);">{{ $transaksi->alasan_penolakan }}</dd>@endif
            </dl>
        </section>
        <section class="kartu">
            <h3 style="margin-top:0;">Bukti Pembayaran</h3>
            @if($transaksi->bukti_path)
                <a href="{{ route('admin.transaksi.bukti', $transaksi) }}" target="_blank" rel="noopener"><img src="{{ route('admin.transaksi.bukti', $transaksi) }}" alt="Bukti pembayaran {{ $transaksi->kode_transaksi }}" style="display:block;width:100%;max-height:520px;object-fit:contain;border:1px solid var(--abu-border);border-radius:12px;"></a>
            @else
                <div style="padding:2rem;text-align:center;background:var(--abu-latar);border-radius:12px;color:var(--teks-pudar);">Pengguna belum mengirim bukti pembayaran.</div>
            @endif
        </section>
    </div>

    @if($transaksi->status === 'pending')
        <section class="kartu" style="margin-top:1rem;display:grid;grid-template-columns:1fr 1fr;gap:1rem;">
            <form method="POST" action="{{ route('admin.transaksi.setujui', $transaksi) }}" onsubmit="return confirm('Setujui pembayaran dan tambahkan {{ $transaksi->jumlah_hint }} Hint ke akun ini?')">
                @csrf
                <button class="btn btn-success" type="submit" style="width:100%;justify-content:center;">Setujui & Tambahkan Hint</button>
            </form>
            <form method="POST" action="{{ route('admin.transaksi.tolak', $transaksi) }}">
                @csrf
                <label for="alasan_penolakan" style="display:block;font-weight:700;margin-bottom:.4rem;">Alasan penolakan</label>
                <textarea id="alasan_penolakan" name="alasan_penolakan" required minlength="5" maxlength="1000" rows="3" style="width:100%;padding:.7rem;border:1px solid var(--abu-border);border-radius:9px;" placeholder="Contoh: nominal pada bukti tidak sesuai."></textarea>
                <button class="btn" type="submit" style="margin-top:.55rem;background:var(--merah-bg);color:var(--merah-salah);">Tolak transaksi</button>
            </form>
        </section>
    @endif
</div>
@endsection
