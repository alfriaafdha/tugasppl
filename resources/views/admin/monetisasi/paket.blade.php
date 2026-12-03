@extends('layouts.admin')

@section('title', 'Kelola Paket Hint - AljabarLearn')

@section('isi_admin')
<div style="max-width:1150px;margin:0 auto;">
    <div style="margin-bottom:1rem;"><h2 style="margin:0;">Kelola Paket Hint</h2><p style="margin:.35rem 0;color:var(--teks-pudar);">Harga dan jumlah Hint diambil dari database. Transaksi lama tetap memakai data saat pembelian.</p></div>
    <section class="kartu" style="margin-bottom:1rem;">
        <h3 style="margin-top:0;">Tambah Paket</h3>
        <form method="POST" action="{{ route('admin.paket.simpan') }}" class="paket-form-tambah" data-paket-form style="display:grid;grid-template-columns:repeat(4,minmax(130px,1fr)) auto;gap:.7rem;align-items:end;">
            @csrf
            <label>Nama paket<input name="nama" required maxlength="80" style="display:block;width:100%;margin-top:.35rem;padding:.65rem;border:1px solid var(--abu-border);border-radius:9px;"></label>
            <label>Harga (Rupiah)<input name="harga_rupiah" type="number" min="1000" max="10000000" required style="display:block;width:100%;margin-top:.35rem;padding:.65rem;border:1px solid var(--abu-border);border-radius:9px;"></label>
            <label>Jumlah Hint<input name="jumlah_hint" type="number" min="1" max="10000" required style="display:block;width:100%;margin-top:.35rem;padding:.65rem;border:1px solid var(--abu-border);border-radius:9px;"></label>
            <label>Urutan<input name="urutan" type="number" min="0" value="{{ $paketList->max('urutan') + 1 }}" style="display:block;width:100%;margin-top:.35rem;padding:.65rem;border:1px solid var(--abu-border);border-radius:9px;"></label>
            <button class="btn btn-primary paket-tombol-aksi" type="submit"><i class="fas fa-plus"></i> Tambah Paket</button>
        </form>
    </section>
    <div style="display:grid;gap:1rem;">
        @foreach($paketList as $paket)
            <section class="kartu paket-kartu" style="display:grid;grid-template-columns:minmax(0,1fr) 150px;gap:1rem;align-items:end;">
                <form method="POST" action="{{ route('admin.paket.perbarui', $paket) }}" data-paket-form class="paket-form-edit" style="display:grid;grid-template-columns:repeat(4,minmax(120px,1fr)) auto;gap:.7rem;align-items:end;">
                    @csrf @method('PUT')
                    <label>Nama<input name="nama" value="{{ $paket->nama }}" required maxlength="80" style="display:block;width:100%;margin-top:.3rem;padding:.6rem;border:1px solid var(--abu-border);border-radius:8px;"></label>
                    <label>Harga<input name="harga_rupiah" type="number" value="{{ $paket->harga_rupiah }}" min="1000" max="10000000" required style="display:block;width:100%;margin-top:.3rem;padding:.6rem;border:1px solid var(--abu-border);border-radius:8px;"></label>
                    <label>Jumlah Hint<input name="jumlah_hint" type="number" value="{{ $paket->jumlah_hint }}" min="1" max="10000" required style="display:block;width:100%;margin-top:.3rem;padding:.6rem;border:1px solid var(--abu-border);border-radius:8px;"></label>
                    <label>Urutan<input name="urutan" type="number" value="{{ $paket->urutan }}" min="0" required style="display:block;width:100%;margin-top:.3rem;padding:.6rem;border:1px solid var(--abu-border);border-radius:8px;"></label>
                    <button class="btn btn-primary paket-tombol-aksi" type="submit"><i class="fas fa-floppy-disk"></i> Simpan</button>
                </form>
                <form method="POST" action="{{ route('admin.paket.status', $paket) }}" data-paket-form class="paket-form-status">@csrf @method('PATCH')
                    <button class="btn {{ $paket->aktif ? 'btn-secondary' : 'btn-success' }} paket-tombol-aksi" type="submit"><i class="fas {{ $paket->aktif ? 'fa-toggle-on' : 'fa-toggle-off' }}"></i> {{ $paket->aktif ? 'Nonaktifkan' : 'Aktifkan' }}</button>
                    <div style="margin-top:.5rem;text-align:center;"><span class="badge {{ $paket->aktif ? 'badge-hijau' : 'badge-merah' }}">{{ $paket->aktif ? 'Aktif' : 'Nonaktif' }}</span></div>
                </form>
            </section>
        @endforeach
    </div>
</div>
<style>
    .paket-kartu{grid-template-columns:minmax(0,1fr) 250px!important;align-items:center!important}
    .paket-tombol-aksi{min-height:42px;min-width:126px;padding:.6rem .8rem;white-space:nowrap}
    .paket-form-tambah .paket-tombol-aksi{width:150px;justify-self:end}
    .paket-form-edit .paket-tombol-aksi{width:126px}
    .paket-form-status{display:flex;flex-direction:row;align-items:center;justify-content:flex-end;gap:.65rem}
    .paket-form-status>div{margin:0!important}
    @media(max-width:1050px){.paket-kartu{grid-template-columns:1fr!important}.paket-form-tambah,.paket-form-edit{grid-template-columns:repeat(2,minmax(0,1fr))!important}.paket-form-tambah .paket-tombol-aksi{justify-self:start}}
    @media(max-width:560px){.paket-form-tambah,.paket-form-edit{grid-template-columns:1fr!important}.paket-tombol-aksi,.paket-form-tambah .paket-tombol-aksi{width:100%}.paket-form-status{justify-content:space-between}.paket-form-status .paket-tombol-aksi{width:auto;min-width:150px}}
</style>
<script>
    document.querySelectorAll('[data-paket-form]').forEach(form => form.addEventListener('submit', () => {
        const tombol = form.querySelector('button[type="submit"]');
        if (!tombol) return;
        tombol.disabled = true;
        tombol.dataset.labelSemula = tombol.textContent.trim();
        tombol.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Menyimpan...';
    }));
</script>
@endsection
