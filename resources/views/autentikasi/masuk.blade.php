@extends('layouts.autentikasi')
@section('title', 'Masuk')
@section('form_autentikasi')
<div class="form-heading"><span class="eyebrow form-eyebrow">Akun AljabarLearn</span><h2>Selamat Datang Kembali!</h2><p>Masuk ke akunmu dan lanjutkan perjalanan belajar.</p></div>
<form method="POST" action="{{ route('masuk.proses') }}" class="auth-form" data-loading-form>
    @csrf
    <div class="field"><label for="identitas">Email atau username</label><input id="identitas" name="identitas" type="text" value="{{ old('identitas') }}" autocomplete="username" placeholder="nama@email.com atau username" required autofocus></div>
    <div class="field"><label for="password">Kata sandi</label><div class="password-wrap"><input id="password" name="password" type="password" autocomplete="current-password" placeholder="Masukkan kata sandi" required><button class="password-toggle" type="button" data-password-toggle="password" aria-label="Tampilkan kata sandi" aria-pressed="false"><svg data-eye-open viewBox="0 0 24 24" aria-hidden="true"><path d="M2.5 12s3.4-6 9.5-6 9.5 6 9.5 6-3.4 6-9.5 6-9.5-6-9.5-6Z"/><circle cx="12" cy="12" r="2.7"/></svg><svg data-eye-closed viewBox="0 0 24 24" aria-hidden="true" hidden><path d="m3 3 18 18M10.6 6.2A10.9 10.9 0 0 1 12 6c6.1 0 9.5 6 9.5 6a16 16 0 0 1-3 3.6M6.2 6.3C3.8 8 2.5 12 2.5 12s3.4 6 9.5 6c1.4 0 2.7-.3 3.8-.8"/><path d="M9.9 9.9a3 3 0 0 0 4.2 4.2"/></svg></button></div></div>
    <label class="check-row"><input type="checkbox" name="remember" value="1" @checked(old('remember'))><span>Ingat Saya</span></label>
    <button class="submit-button" type="submit"><span data-button-label>Masuk</span><span class="spinner" aria-hidden="true"></span></button>
</form>
<p class="switch-auth">Belum punya akun? <a href="{{ route('daftar') }}">Daftar sekarang</a></p>
@endsection
