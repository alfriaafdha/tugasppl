<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title') · AljabarLearn</title>
    <link rel="stylesheet" href="{{ asset('css/autentikasi.css') }}">
</head>
<body>
<main class="auth-shell">
    <aside class="brand-panel" aria-label="Tentang AljabarLearn">
        <a class="brand" href="{{ route('login') }}" aria-label="AljabarLearn">
            <span class="brand-icon" aria-hidden="true">x²</span><span>AljabarLearn</span>
        </a>
        <div class="brand-content">
            <span class="eyebrow">Belajar matematika, selangkah demi selangkah</span>
            <h1>Belajar Aljabar Jadi Lebih Mudah dan Menyenangkan.</h1>
            <p>Bangun pemahamanmu lewat materi, latihan bertahap, dan petunjuk saat kamu membutuhkannya.</p>
        </div>
        <div class="math-art" aria-hidden="true">
            <span class="formula formula-one">(a + b)²</span>
            <span class="formula formula-two">3x − 2 = 10</span>
            <span class="formula formula-three">y = mx + c</span>
            <span class="art-circle"></span><span class="art-square"></span>
            <svg class="graph" viewBox="0 0 300 180" fill="none"><path d="M24 150H278M48 164V18" stroke="currentColor" stroke-opacity=".3" stroke-width="2"/><path d="M50 139C91 133 99 112 127 103C157 93 163 66 191 60C217 54 234 39 264 24" stroke="currentColor" stroke-width="4" stroke-linecap="round"/><circle cx="127" cy="103" r="6" fill="currentColor"/><circle cx="191" cy="60" r="6" fill="currentColor"/></svg>
        </div>
        <div class="brand-foot"><span class="foot-dot"></span> Ruang belajar matematika untuk kelas VII</div>
    </aside>
    <section class="form-panel">
        <div class="form-wrap">
            <div class="mobile-brand"><span class="brand-icon">x²</span> AljabarLearn</div>
            @if(session('success'))<div class="alert alert-success" role="status">{{ session('success') }}</div>@endif
            @if($errors->any())<div class="alert alert-error" role="alert">{{ $errors->first() }}</div>@endif
            @yield('form_autentikasi')
            <p class="form-legal">Dengan melanjutkan, gunakan akunmu sendiri dan jaga kata sandimu tetap pribadi.</p>
        </div>
    </section>
</main>
<script src="{{ asset('js/autentikasi.js') }}" defer></script>
</body>
</html>
