@extends('layouts.siswa')

@section('isi_siswa')
<div style="max-width: 900px; margin: 0 auto;">

    <!-- Header Soal & Indikator Soal -->
    <div style="margin-bottom: 1.25rem;">
        <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 0.75rem;">
            <div style="display: flex; align-items: center; gap: 0.5rem; font-size: 0.85rem; color: var(--teks-pudar);">
                <a href="{{ route('siswa.subbab.show', $subBab->id) }}" style="color: var(--teks-pudar); text-decoration: none;">
                    Sub-bab {{ chr(64 + $subBab->urutan) }}
                </a>
                <i class="fas fa-chevron-right" style="font-size: 0.7rem;"></i>
                <span style="color: var(--biru-utama); font-weight: 600;">Kuis (Percobaan ke-{{ $sesi->percobaan_ke }})</span>
            </div>

        </div>

        <!-- Indikator 5 Soal Kuis -->
        <div style="display: flex; align-items: center; justify-content: space-between; background: var(--putih); border: 1px solid var(--abu-border); padding: 0.75rem 1rem; border-radius: var(--radius-md);">
            <div style="display: flex; gap: 0.5rem; align-items: center;">
                @for($n = 1; $n <= 5; $n++)
                    @php
                        $isCurrent = ($n === $soal->nomor);
                        // Cek apakah soal ini sudah dikumpulkan di sesi ini
                        $soalN = \App\Models\SoalKuis::where('kuis_id', $sesi->kuis_id)->where('nomor', $n)->first();
                        $sudahDone = $soalN ? \App\Models\LangkahKuis::where('sesi_kuis_id', $sesi->id)->where('soal_kuis_id', $soalN->id)->where('dikumpulkan', true)->where('cocok_jawaban_akhir', true)->exists() : false;
                        $bisaAkses = $n <= $nomorAktif;
                    @endphp
                    @if($sudahDone || $bisaAkses)
                        <a href="{{ route('siswa.kuis.soal', ['sesi' => $sesi->id, 'nomor' => $n]) }}" 
                           style="width: 34px; height: 34px; border-radius: var(--radius-sm); display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 0.85rem; text-decoration: none; {{ $isCurrent ? 'background: var(--biru-utama); color: var(--putih);' : ($sudahDone ? 'background: var(--hijau-bg); color: var(--hijau-benar); border: 1px solid var(--hijau-border);' : 'background: var(--putih); color: var(--biru-utama); border: 1px solid var(--biru-utama);') }}">
                            {{ $n }}
                        </a>
                    @else
                        <div style="width: 34px; height: 34px; border-radius: var(--radius-sm); display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 0.85rem; background: var(--abu-latar); color: var(--abu-garis); border: 1px dashed var(--abu-garis);">
                            <i class="fas fa-lock" style="font-size: 0.7rem;"></i>
                        </div>
                    @endif
                @endfor
            </div>

            <div style="font-size: 0.8rem; font-weight: 700; color: var(--teks-pudar);">
                Soal {{ $soal->nomor }} dari 5
            </div>
        </div>
    </div>

    <!-- Lembar Kerja Container -->
    <div class="lembar-kerja-container">

        <!-- Header Pertanyaan -->
        <div class="soal-header-box">
            <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 0.5rem;">
                <span class="soal-posisi-badge">Soal Nomor {{ $soal->nomor }}</span>
                <div style="display: flex; align-items: center; gap: 0.5rem;">
                    <span class="badge {{ $soal->mode === 'langkah' ? 'badge-biru' : '' }}" @if($soal->mode !== 'langkah') style="background: var(--abu-latar); color: var(--teks-pudar);" @endif>
                        {{ $soal->mode === 'langkah' ? 'Mode langkah' : 'Jawaban langsung' }}
                    </span>
                    @if($sudahDikumpulkan)
                    <span class="badge badge-hijau"><i class="fas fa-check-circle"></i> Sudah Dikumpulkan</span>
                    @endif
                </div>
            </div>

            <div class="soal-teks-pertanyaan">
                {{ $soal->teks_soal }}
            </div>
            <p class="petunjuk-mode-soal">
                @if($soal->mode === 'langkah')
                    Tulis langkah sesuai pembahasan ({{ $soal->jumlah_langkah }} langkah), lalu pilih <strong>Cek Step</strong>. Setelah langkah terakhir benar, kumpulkan jawaban akhir.
                @else
                    Tulis jawaban akhir pada kolom di bawah, lalu pilih <strong>Kumpulkan Jawaban</strong>.
                @endif
            </p>
        </div>

        <!-- Daftar Baris Langkah yang Sudah Divalidasi -->
        <div id="daftar-baris-langkah" class="daftar-baris-langkah" @if($soal->mode !== 'langkah') style="display: none;" @endif>
            @php
                $jumlahLangkahTerkunci = 0;
                $langkahTampil = $langkahList->where('status_benar', true);
            @endphp
            @forelse($langkahTampil as $lk)
                @php
                    $langkahTerkunci = $lk->apakah_ekuivalen && ! $lk->dikumpulkan;
                    if ($langkahTerkunci) $jumlahLangkahTerkunci++;
                @endphp
                <div class="baris-langkah-item benar {{ $lk->dikumpulkan ? 'dikumpulkan' : '' }}">
                    <span class="baris-nomor">{{ $lk->dikumpulkan ? '↵' : ($langkahTerkunci ? $jumlahLangkahTerkunci : '↻') }}</span>
                    <span class="baris-ekspresi font-math">{{ $lk->ekspresi_siswa }}</span>
                    <span class="baris-status-icon">
                        <i class="fas fa-check-circle text-green-600" style="color: var(--hijau-benar);"></i>
                    </span>
                </div>
            @empty
                <!-- Belum ada langkah -->
            @endforelse
        </div>

        <!-- Umpan Balik Instan Box (Hidden by default, shown by JS) -->
        <div id="umpan-balik-box" class="umpan-balik-box" style="display: none; align-items: center; gap: 0.65rem;">
            <i class="fas fa-info-circle"></i>
            <span id="umpan-balik-teks"></span>
        </div>

        <div id="hasil-kumpulan" class="umpan-balik-box" style="display: none; align-items: center; gap: 0.65rem;" role="status" aria-live="polite"></div>

        <!-- Gelembung Bimbingan Hint AI (Hidden by default) -->
        <div id="gelembung-ai" class="gelembung-ai-container" style="display: none;">
            <div class="avatar-ai">
                <i class="fas fa-comment-dots"></i>
            </div>
            <div class="ai-bubble-content">
                <div class="ai-bubble-title">Petunjuk Sokratik</div>
                <div id="teks-ai" class="ai-bubble-text">
                    Sedang memuat petunjuk...
                </div>
            </div>
        </div>

        <!-- Kotak Pembahasan (Jika sudah dikumpulkan) -->
        <div id="box-pembahasan" class="pembahasan-box" style="{{ $sudahDikumpulkan ? 'display: block;' : 'display: none;' }}">
            <div class="pembahasan-title">
                <i class="fas fa-book-open"></i> Pembahasan Jawaban
            </div>
            <div id="isi-pembahasan" class="pembahasan-isi">
                {{ $soal->pembahasan ?? 'Pembahasan telah dicatat.' }}
            </div>
        </div>

        @if(! $isReadOnly)
            <!-- Area Input Langkah Baru -->
            <div style="margin-top: 1.5rem;">
                <label style="display: block; font-size: 0.85rem; font-weight: 700; color: var(--teks-utama); margin-bottom: 0.4rem;">
                    @if($soal->mode === 'langkah')
                        @if($semuaLangkahSelesai)
                            <span id="label-input-langkah" data-langkah-berikutnya="{{ $soal->jumlah_langkah }}">Langkah {{ $soal->jumlah_langkah }} dari {{ $soal->jumlah_langkah }} selesai. Kumpulkan jawaban akhir.</span>
                        @else
                            <span id="label-input-langkah" data-langkah-berikutnya="{{ $jumlahLangkahBenar + 1 }}">Ketik langkah {{ $jumlahLangkahBenar + 1 }} dari {{ $soal->jumlah_langkah }}:</span>
                        @endif
                    @else
                        Ketik jawaban:
                    @endif
                </label>
                <div class="baris-input-aktif">
                <math-field id="input-ekspresi" class="input-ekspresi-field font-math" data-last-correct="{{ $ekspresiBenarTerakhir }}" value="{{ $ekspresiDraf }}" virtual-keyboard-mode="onfocus" smart-mode aria-label="Tulis langkah atau jawaban akhir"></math-field>
                </div>
                <p class="keyboard-petunjuk">Gunakan keyboard matematika yang muncul saat kolom jawaban dipilih.</p>

                <!-- Tombol Aksi Utama -->
                <div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 0.75rem; margin-top: 0.75rem;">
                    <div style="display: flex; gap: 0.5rem;">
                        @if($soal->mode === 'langkah')
                        <button type="button" id="btn-cek-step" class="btn btn-primary" data-jumlah-langkah="{{ $soal->jumlah_langkah }}" data-langkah-selesai="{{ $semuaLangkahSelesai ? 'true' : 'false' }}" @disabled($semuaLangkahSelesai) style="background-color: var(--biru-utama);">
                            <span>{{ $semuaLangkahSelesai ? 'Semua langkah diperiksa' : '↵ Cek Step' }}</span>
                        </button>
                        @endif
                        <button type="button" id="btn-hint" class="btn btn-secondary" data-sudah-dipakai="{{ $hintSudahDipakai ? 'true' : 'false' }}" @disabled($hintSudahDipakai)>
                            <span><i class="fas fa-circle-question" style="margin-right: 0.35rem;"></i> {{ $hintSudahDipakai ? 'Hint digunakan' : 'Petunjuk' }}</span>
                        </button>
                    </div>

                    <span id="ringkasan-kredit-hint" style="font-size: .8rem; color: var(--teks-pudar);">
                        Sisa Hint: {{ $kreditHint->gratis_sisa + $kreditHint->berbayar_sisa }}
                    </span>

                    <button type="button" id="btn-kumpul" class="btn btn-success">
                        <i class="fas fa-check-circle"></i> Kumpulkan Jawaban
                    </button>
                </div>
            </div>

        @endif

        <!-- Navigasi selanjutnya berada tepat di bawah area jawaban. -->
        <div id="navigasi-selanjutnya" style="{{ ($sudahDikumpulkan && $soal->nomor < 5) ? 'display: flex;' : 'display: none;' }} justify-content: flex-end; margin-top: 1.25rem;">
            <a href="{{ route('siswa.kuis.soal', ['sesi' => $sesi->id, 'nomor' => $soal->nomor + 1]) }}" class="btn btn-primary" style="text-decoration: none;">
                Lanjut ke Soal {{ $soal->nomor + 1 }} <i class="fas fa-arrow-right"></i>
            </a>
        </div>

    </div>

</div>

<div id="modal-hint-habis" class="hint-modal-overlay" aria-hidden="true">
    <section class="hint-modal" role="dialog" aria-modal="true" aria-labelledby="judul-modal-hint">
        <button type="button" class="hint-modal-close" data-tutup-modal-hint aria-label="Tutup">&times;</button>
        <div class="hint-modal-icon"><i class="fas fa-lightbulb"></i></div>
        <h2 id="judul-modal-hint">Kuota Hint Habis</h2>
        <p class="hint-modal-description">Kuota petunjuk gratis kamu sudah habis. Tambahkan Hint agar kamu bisa terus belajar dan menyelesaikan soal.</p>

        @if($paketHint->isEmpty())
            <div class="hint-modal-unavailable">Paket Hint belum tersedia. Silakan coba lagi nanti.</div>
        @else
            <form method="POST" action="{{ route('siswa.hint.pesanan') }}" id="form-pembelian-hint">
                @csrf
                <input type="hidden" name="paket_hint_id" id="paket-hint-dipilih" value="">
                <div class="hint-package-grid">
                    @foreach($paketHint as $paket)
                        <button type="button" class="hint-package-option" data-paket-hint="{{ $paket->id }}" data-nama-paket="{{ $paket->nama }}" data-harga-paket="Rp{{ number_format($paket->harga_rupiah, 0, ',', '.') }}" data-jumlah-hint="{{ $paket->jumlah_hint }}">
                            @if(strtolower($paket->nama) === 'pelajar')
                                <span class="hint-package-popular">Pilihan Populer</span>
                            @endif
                            <strong>{{ $paket->nama }}</strong>
                            <span>{{ number_format($paket->jumlah_hint, 0, ',', '.') }} Hint</span>
                            <b>Rp{{ number_format($paket->harga_rupiah, 0, ',', '.') }}</b>
                        </button>
                    @endforeach
                </div>
                <p class="hint-modal-selection" aria-live="polite">Pilih paket untuk melanjutkan.</p>
                <div class="hint-modal-actions">
                    <button type="button" class="btn btn-secondary" data-tutup-modal-hint>Nanti Saja</button>
                    <button type="submit" id="lanjut-pembelian-hint" class="btn btn-primary" disabled>Lanjutkan Pembelian</button>
                </div>
            </form>
        @endif
    </section>
</div>

@endsection

@push('styles')
<style>
    .hint-modal-overlay{position:fixed;inset:0;z-index:10000;display:none;align-items:center;justify-content:center;padding:1rem;background:rgba(15,23,42,.52);backdrop-filter:blur(5px);-webkit-backdrop-filter:blur(5px)}
    .hint-modal-overlay.terbuka{display:flex;animation:hintFadeIn .18s ease-out both}
    .hint-modal{position:relative;width:min(100%,560px);max-height:min(90vh,760px);overflow:auto;padding:2rem;background:var(--putih);border:1px solid var(--abu-border);border-radius:24px;box-shadow:0 24px 80px rgba(15,23,42,.28);animation:hintScaleUp .22s cubic-bezier(.2,.8,.2,1) both}
    .hint-modal-close{position:absolute;right:1rem;top:.8rem;width:38px;height:38px;border:0;border-radius:50%;background:var(--abu-latar);color:var(--teks-pudar);font-size:1.6rem;line-height:1;cursor:pointer}
    .hint-modal-icon{width:48px;height:48px;display:grid;place-items:center;margin-bottom:.8rem;border-radius:15px;background:var(--biru-muda);color:var(--biru-utama);font-size:1.2rem}
    .hint-modal h2{margin:0;color:var(--teks-utama);font-size:1.45rem}
    .hint-modal-description{margin:.5rem 0 1.25rem;color:var(--teks-pudar);line-height:1.55}
    .hint-package-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:.7rem}
    .hint-package-option{position:relative;min-height:132px;display:flex;flex-direction:column;align-items:flex-start;justify-content:center;gap:.38rem;padding:1rem .8rem;border:1px solid var(--abu-border);border-radius:15px;background:var(--putih);color:var(--teks-utama);text-align:left;cursor:pointer;transition:border-color .16s,background .16s,transform .16s}
    .hint-package-option:hover{border-color:var(--biru-utama);transform:translateY(-2px)}
    .hint-package-option.terpilih{border:2px solid var(--biru-utama);background:var(--biru-muda)}
    .hint-package-option strong{font-size:.98rem}.hint-package-option span:not(.hint-package-popular){color:var(--teks-pudar);font-size:.84rem}.hint-package-option b{color:var(--biru-utama);font-size:.96rem}
    .hint-package-popular{position:absolute;top:-9px;right:7px;padding:.2rem .45rem;border-radius:999px;background:var(--biru-utama);color:white;font-size:.62rem;font-weight:700}
    .hint-modal-selection{min-height:1.2rem;margin:.7rem 0 0;color:var(--teks-pudar);font-size:.8rem}
    .hint-modal-actions{display:flex;justify-content:flex-end;gap:.6rem;margin-top:1rem}
    .hint-modal-actions button:disabled{opacity:.48;cursor:not-allowed}
    .hint-modal-unavailable{padding:.9rem;border-radius:12px;background:var(--abu-latar);color:var(--teks-pudar)}
    body.hint-modal-open{overflow:hidden}
    @keyframes hintFadeIn{from{opacity:0}to{opacity:1}}
    @keyframes hintScaleUp{from{opacity:0;transform:scale(.96) translateY(8px)}to{opacity:1;transform:scale(1) translateY(0)}}
    @media(max-width:560px){.hint-modal{padding:1.4rem}.hint-package-grid{grid-template-columns:1fr}.hint-package-option{min-height:98px}.hint-modal-actions{flex-direction:column-reverse}.hint-modal-actions .btn{width:100%;justify-content:center}}
</style>
@endpush
@push('skrip')
<script src="{{ asset('js/util-fetch.js') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/mathlive@0.111.1"></script>
<script src="{{ asset('js/kuis.js') }}"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        if (window.mathVirtualKeyboard) {
            window.mathVirtualKeyboard.layouts = ['numeric', 'symbols', 'alphabetic'];
            window.mathVirtualKeyboard.editToolbar = 'none';
            window.mathVirtualKeyboard.container = document.body;
        }

        if (typeof initKuisWorksheet === 'function') {
            initKuisWorksheet({
                sesiId: {{ $sesi->id }},
                nomorSoal: {{ $soal->nomor }},
                hasilUrl: @json(route('siswa.kuis.hasil', $sesi)),
                isReadOnly: {{ $isReadOnly ? 'true' : 'false' }}
            });
        }
    });
</script>
@endpush
