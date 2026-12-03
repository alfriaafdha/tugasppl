@extends('layouts.admin')

@section('title', 'Pengaturan QRIS - AljabarLearn')

@section('isi_admin')
<div style="max-width:900px;margin:0 auto;">
    <div style="margin-bottom:1rem;"><h2 style="margin:0;">Pengaturan QRIS</h2><p style="margin:.35rem 0;color:var(--teks-pudar);">Satu QRIS statis dipakai untuk semua paket. Gunakan gambar QRIS resmi pengelola.</p></div>
    <section class="kartu" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(min(100%,280px),1fr));gap:1.5rem;">
        <div>
            <h3 style="margin-top:0;">Preview QRIS saat ini</h3>
            @if($pengaturan->gambar_path && \Illuminate\Support\Facades\Storage::disk('public')->exists($pengaturan->gambar_path))
                <img src="{{ route('hint.qris.gambar') }}" alt="QRIS resmi yang saat ini digunakan" style="display:block;width:min(100%,330px);border:1px solid var(--abu-border);border-radius:12px;padding:.5rem;background:white;">
            @else
                <div style="width:min(100%,330px);min-height:260px;display:grid;place-items:center;padding:1rem;border:1px dashed var(--abu-border);border-radius:12px;background:var(--abu-latar);color:var(--teks-pudar);text-align:center;">QRIS belum diunggah. Pembayaran belum tersedia bagi siswa.</div>
            @endif
        </div>
        <form method="POST" action="{{ route('admin.qris.simpan') }}" enctype="multipart/form-data" style="display:grid;align-content:start;gap:1rem;">
            @csrf @method('PUT')
            <label>Nama pemilik QRIS<input name="nama_pemilik" value="{{ old('nama_pemilik', $pengaturan->nama_pemilik) }}" maxlength="150" style="display:block;width:100%;margin-top:.35rem;padding:.7rem;border:1px solid var(--abu-border);border-radius:9px;"></label>
            <label>Informasi pembayaran<textarea name="instruksi" rows="5" maxlength="1500" style="display:block;width:100%;margin-top:.35rem;padding:.7rem;border:1px solid var(--abu-border);border-radius:9px;">{{ old('instruksi', $pengaturan->instruksi) }}</textarea></label>
            <label>Gambar QRIS resmi (JPG, PNG, WEBP; maks. 5 MB)<input name="gambar_qris" type="file" accept="image/jpeg,image/png,image/webp" style="display:block;width:100%;margin-top:.35rem;padding:.65rem;border:1px solid var(--abu-border);border-radius:9px;"></label>
            <button type="submit" class="btn btn-primary" style="justify-content:center;">Simpan Pengaturan QRIS</button>
        </form>
    </section>
</div>
@endsection
