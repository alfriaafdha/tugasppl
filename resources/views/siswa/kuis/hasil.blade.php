@extends('layouts.siswa')

@section('isi_siswa')
<div style="max-width: 900px; margin: 0 auto;">
    @php($tuntas = $nilai >= 70)

    <div class="kartu" style="padding: 2.25rem 1.5rem; text-align: center; margin-bottom: 1.5rem;">
        <div style="width: 68px; height: 68px; margin: 0 auto 1rem; border-radius: 50%; display: grid; place-items: center; color: {{ $tuntas ? 'var(--hijau-benar)' : 'var(--biru-utama)' }}; background: {{ $tuntas ? 'var(--hijau-bg)' : 'var(--abu-latar)' }}; font-size: 2rem;">
            <i class="fas {{ $tuntas ? 'fa-circle-check' : 'fa-flag-checkered' }}"></i>
        </div>
        <p style="margin: 0 0 .35rem; color: var(--teks-pudar); font-weight: 600;">Kuis Sub-bab {{ chr(64 + $subBab->urutan) }} selesai</p>
        <h1 style="font-size: 1.75rem; color: var(--teks-utama); margin: 0 0 .6rem;">{{ $tuntas ? 'Kerja bagus!' : 'Kuis berhasil diselesaikan' }}</h1>
        <p style="max-width: 560px; margin: 0 auto 1.25rem; color: var(--teks-pudar); line-height: 1.6;">
            {{ $tuntas ? 'Kamu sudah memahami banyak hal. Terus latih kemampuanmu dengan membaca pembahasan setiap soal.' : 'Terima kasih sudah menyelesaikan kuis. Pelajari kembali pembahasan soal untuk memperkuat pemahamanmu.' }}
        </p>
        <div style="display: inline-flex; align-items: center; gap: .65rem; padding: .75rem 1.2rem; border: 1px solid var(--abu-border); border-radius: var(--radius-md); background: var(--abu-latar);">
            <strong style="font-size: 1.7rem; color: {{ $tuntas ? 'var(--hijau-benar)' : 'var(--biru-utama)' }};">{{ $jumlahBenar }}/{{ $hasilSoal->count() }}</strong>
            <span style="text-align: left; color: var(--teks-pudar); font-size: .85rem;">jawaban benar<br><strong style="color: var(--teks-utama);">Nilai {{ $nilai }}</strong></span>
        </div>
        <div style="display: flex; justify-content: center; gap: .75rem; flex-wrap: wrap; margin-top: 1.5rem;">
            <a href="{{ route('siswa.subbab.show', $subBab->id) }}" class="btn btn-secondary" style="text-decoration: none;">Kembali ke Sub-bab</a>
            <a href="{{ route('dashboard') }}" class="btn btn-primary" style="text-decoration: none;">Ke Dasbor</a>
        </div>
    </div>

</div>
@endsection
