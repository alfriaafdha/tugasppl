@extends('layouts.admin')

@section('title', 'Kelola Pengguna - AljabarLearn')

@section('isi_admin')
<div style="max-width:1150px;margin:0 auto;">
    <div style="margin-bottom:1rem;"><h2 style="margin:0;">Kelola Pengguna</h2><p style="margin:.35rem 0;color:var(--teks-pudar);">Lihat akun dan saldo Hint. Kredit hanya berubah melalui penggunaan atau approval transaksi.</p></div>
    <section class="kartu" style="margin-bottom:1rem;">
        <form method="GET" style="display:flex;gap:.65rem;flex-wrap:wrap;">
            <input name="cari" value="{{ request('cari') }}" placeholder="Cari nama atau email" style="flex:1;min-width:220px;padding:.65rem;border:1px solid var(--abu-border);border-radius:9px;">
            <select name="peran" style="padding:.65rem;border:1px solid var(--abu-border);border-radius:9px;">
                <option value="">Semua peran</option>
                @foreach(['siswa' => 'Siswa', 'guru' => 'Guru', 'admin' => 'Admin'] as $value => $label)<option value="{{ $value }}" @selected(request('peran') === $value)>{{ $label }}</option>@endforeach
            </select>
            <button type="submit" class="btn btn-primary">Cari</button>
        </form>
    </section>
    <section class="kartu" style="padding:0;overflow-x:auto;">
        <table class="tabel-data" style="min-width:850px;">
            <thead><tr><th>Nama</th><th>Email</th><th>Peran</th><th>Hint gratis tersisa</th><th>Kredit Hint berbayar</th><th>Bergabung</th></tr></thead>
            <tbody>
                @forelse($pengguna as $akun)
                    <tr><td>{{ $akun->nama }}</td><td>{{ $akun->email }}</td><td><span class="badge badge-biru">{{ ucfirst($akun->peran) }}</span></td><td>{{ $akun->kreditHint?->gratis_sisa ?? '—' }}</td><td>{{ $akun->kreditHint?->berbayar_sisa ?? '—' }}</td><td>{{ $akun->created_at?->format('d M Y') }}</td></tr>
                @empty<tr><td colspan="6" style="text-align:center;padding:1.5rem;">Pengguna tidak ditemukan.</td></tr>@endforelse
            </tbody>
        </table>
        <div style="padding:1rem;">{{ $pengguna->links() }}</div>
    </section>
</div>
@endsection
