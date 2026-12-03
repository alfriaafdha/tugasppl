@extends('layouts.siswa')

@section('judul', 'Pembayaran Hint')

@section('isi_siswa')
<div style="max-width: 920px; margin: 0 auto;">
    <div style="margin-bottom:1rem;">
        <a href="{{ route('siswa.hint.riwayat') }}" class="btn btn-secondary" style="text-decoration:none;"><i class="fas fa-arrow-left"></i> Kembali</a>
    </div>

    <section class="kartu" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(min(100%,300px),1fr));gap:1.5rem;align-items:start;">
        <div>
            <span class="badge badge-biru">Pembayaran QRIS</span>
            <h2 style="margin:.8rem 0;color:var(--teks-utama);">{{ $transaksi->nama_paket }}</h2>
            <p style="color:var(--teks-pudar);margin:.3rem 0;">{{ number_format($transaksi->jumlah_hint, 0, ',', '.') }} Hint</p>
            <p style="font-size:1.65rem;font-weight:700;color:var(--biru-utama);margin:.5rem 0 1rem;">Rp{{ number_format($transaksi->nominal_rupiah, 0, ',', '.') }}</p>
            <div style="font-size:.88rem;color:var(--teks-pudar);line-height:1.6;">
                <div><strong>ID transaksi:</strong> {{ $transaksi->kode_transaksi }}</div>
                <div><strong>Pemilik QRIS:</strong> {{ $pengaturanQris->nama_pemilik ?: 'Belum diatur Admin' }}</div>
            </div>
            @if($transaksi->status === 'menunggu_bukti' && $transaksi->expires_at)
                <div id="hint-countdown" data-expires-at="{{ $transaksi->expires_at->toIso8601String() }}" role="timer" aria-live="polite" style="margin-top:.8rem;padding:.7rem .9rem;border-radius:10px;background:var(--kuning-bg);color:var(--teks-utama);font-weight:700;">
                    Selesaikan dalam <span id="hint-countdown-value">05:00</span>
                </div>
            @endif
            <p style="margin-top:1rem;color:var(--teks-utama);line-height:1.6;">
                {{ $instruksiPembayaran }}
            </p>
        </div>

        <div style="text-align:center;">
            @if($transaksi->status === 'menunggu_bukti' && $pengaturanQris->gambar_path && \Illuminate\Support\Facades\Storage::disk('public')->exists($pengaturanQris->gambar_path))
                <img src="{{ route('hint.qris.gambar') }}" alt="QRIS resmi AljabarLearn" style="display:block;width:min(100%,340px);margin:0 auto;border:1px solid var(--abu-border);border-radius:14px;background:white;padding:.5rem;">
            @elseif($transaksi->status === 'kedaluwarsa')
                <div style="width:min(100%,340px);min-height:280px;margin:0 auto;display:grid;place-items:center;padding:1.5rem;background:var(--abu-latar);border:1px dashed var(--abu-border);border-radius:14px;color:var(--teks-pudar);">
                    <div><i class="fas fa-hourglass-end" style="font-size:2.5rem;margin-bottom:.7rem;"></i><br><strong>Pesanan kedaluwarsa</strong><br>Buat pesanan baru untuk melanjutkan.</div>
                </div>
            @elseif($transaksi->status !== 'menunggu_bukti')
                <div style="width:min(100%,340px);min-height:180px;margin:0 auto;display:grid;place-items:center;padding:1.5rem;background:var(--abu-latar);border-radius:14px;color:var(--teks-pudar);">
                    <strong>Status transaksi: {{ $transaksi->status === 'pending' ? 'Menunggu verifikasi' : ($transaksi->status === 'approved' ? 'Disetujui' : 'Ditolak') }}</strong>
                </div>
            @else
                <div style="width:min(100%,340px);min-height:280px;margin:0 auto;display:grid;place-items:center;padding:1.5rem;background:var(--abu-latar);border:1px dashed var(--abu-border);border-radius:14px;color:var(--teks-pudar);">
                    <div><i class="fas fa-qrcode" style="font-size:3rem;margin-bottom:.7rem;"></i><br><strong>QRIS belum tersedia</strong><br>Pembayaran belum dapat dilakukan. Silakan kembali lagi nanti.</div>
                </div>
            @endif
        </div>

        @if($transaksi->status === 'menunggu_bukti')
            <form method="POST" action="{{ route('siswa.hint.bukti', $transaksi) }}" enctype="multipart/form-data" style="grid-column:1/-1;padding-top:1rem;border-top:1px solid var(--abu-border);">
                @csrf
                <label for="bukti" style="display:block;font-weight:700;margin-bottom:.45rem;">Unggah bukti pembayaran (JPG, PNG, WEBP; maks. 5 MB)</label>
                <input id="bukti" name="bukti" type="file" accept="image/jpeg,image/png,image/webp" required style="display:block;width:100%;padding:.75rem;border:1px solid var(--abu-border);border-radius:10px;background:white;">
                @error('bukti') <div style="color:var(--merah-salah);margin-top:.4rem;">{{ $message }}</div> @enderror
                @if(!$pengaturanQris->gambar_path || !\Illuminate\Support\Facades\Storage::disk('public')->exists($pengaturanQris->gambar_path))
                    <button type="button" class="btn btn-primary" disabled style="margin-top:.85rem;opacity:.55;">Pembayaran belum tersedia</button>
                @else
                    <button type="submit" class="btn btn-primary" style="margin-top:.85rem;" onclick="this.disabled=true;this.innerHTML='<i class=&quot;fas fa-spinner fa-spin&quot;></i> Mengirim bukti...';this.form.submit();"><i class="fas fa-upload"></i> Kirim Bukti Pembayaran</button>
                @endif
                <p style="margin:.7rem 0 0;color:var(--teks-pudar);font-size:.8rem;">Mengunggah bukti tidak langsung menyetujui pembayaran. Admin akan mengecek nominal dan bukti terlebih dahulu.</p>
            </form>
        @else
            <div style="grid-column:1/-1;padding-top:1rem;border-top:1px solid var(--abu-border);">
                <span class="badge {{ $transaksi->status === 'approved' ? 'badge-hijau' : ($transaksi->status === 'rejected' ? 'badge-merah' : ($transaksi->status === 'kedaluwarsa' ? 'badge-biru' : 'badge-kuning')) }}">{{ $transaksi->status === 'kedaluwarsa' ? 'Kedaluwarsa' : ucfirst($transaksi->status) }}</span>
                @if($transaksi->alasan_penolakan)
                    <p style="color:var(--merah-salah);margin:.7rem 0 0;"><strong>Alasan penolakan:</strong> {{ $transaksi->alasan_penolakan }}</p>
                @endif
            </div>
        @endif
    </section>
</div>
@endsection

@push('skrip')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const timer = document.getElementById('hint-countdown');
    const value = document.getElementById('hint-countdown-value');
    if (!timer || !value) return;
    const batasWaktu = new Date(timer.dataset.expiresAt).getTime();
    const perbarui = () => {
        const sisa = Math.max(0, Math.ceil((batasWaktu - Date.now()) / 1000));
        value.textContent = `${String(Math.floor(sisa / 60)).padStart(2, '0')}:${String(sisa % 60).padStart(2, '0')}`;
        if (sisa === 0) window.location.reload();
    };
    perbarui();
    window.setInterval(perbarui, 1000);
});
</script>
@endpush
