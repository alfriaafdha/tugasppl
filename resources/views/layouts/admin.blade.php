@extends('layouts.dasar')

@php($adminAktif = Auth::user())

@section('konten')
<div class="wadah-aplikasi">
    <aside class="sidebar-kiri">
        <div>
            <a href="{{ route('admin.dashboard') }}" class="brand-box" style="text-decoration:none;">
                <div class="brand-icon"><i class="fas fa-shield-halved"></i></div>
                <div><h1 class="brand-title">AljabarLearn</h1><p class="brand-subtitle">Dashboard Admin</p></div>
            </a>
            <div class="profil-box">
                <div class="profil-avatar"><i class="fas fa-user-shield"></i></div>
                <div class="profil-info"><div class="profil-nama">{{ $adminAktif->nama }}</div><span class="profil-peran">Administrator</span></div>
            </div>

            <div class="sidebar-section-title">Menu Admin</div>
            <ul class="nav-list">
                <li><a href="{{ route('admin.dashboard') }}" class="nav-item-link {{ request()->routeIs('admin.dashboard') ? 'aktif' : '' }}"><span><i class="fas fa-chart-pie" style="width:18px;"></i> Dashboard</span></a></li>
                <li><a href="{{ route('admin.transaksi.index', ['status' => 'pending']) }}" class="nav-item-link {{ request()->routeIs('admin.transaksi.*') ? 'aktif' : '' }}"><span><i class="fas fa-receipt" style="width:18px;"></i> Permintaan Top Up</span></a></li>
                <li><a href="{{ route('admin.paket.index') }}" class="nav-item-link {{ request()->routeIs('admin.paket.*') ? 'aktif' : '' }}"><span><i class="fas fa-box-open" style="width:18px;"></i> Kelola Paket Hint</span></a></li>
                <li><a href="{{ route('admin.qris.index') }}" class="nav-item-link {{ request()->routeIs('admin.qris.*') ? 'aktif' : '' }}"><span><i class="fas fa-qrcode" style="width:18px;"></i> Pengaturan QRIS</span></a></li>
                <li><a href="{{ route('admin.pengguna.index') }}" class="nav-item-link {{ request()->routeIs('admin.pengguna.*') ? 'aktif' : '' }}"><span><i class="fas fa-users" style="width:18px;"></i> Kelola Pengguna</span></a></li>
            </ul>
        </div>
        <div style="border-top:1px solid var(--abu-border);padding-top:1rem;margin-top:1rem;">
            <form action="{{ route('keluar') }}" method="POST">@csrf
                <button type="submit" class="btn" style="width:100%;background:var(--abu-latar);color:var(--teks-pudar);"><i class="fas fa-arrow-right-from-bracket"></i> Keluar</button>
            </form>
        </div>
    </aside>

    <main class="area-konten-utama">
        @if(session('success'))
            <div role="status" style="max-width:1200px;margin:0 auto 1rem;padding:.85rem 1rem;border:1px solid var(--hijau-border);border-radius:12px;background:var(--hijau-bg);color:var(--hijau-benar);">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div role="alert" style="max-width:1200px;margin:0 auto 1rem;padding:.85rem 1rem;border:1px solid var(--merah-border);border-radius:12px;background:var(--merah-bg);color:var(--merah-salah);">{{ session('error') }}</div>
        @endif
        @if($errors->any())
            <div role="alert" style="max-width:1200px;margin:0 auto 1rem;padding:.85rem 1rem;border:1px solid var(--merah-border);border-radius:12px;background:var(--merah-bg);color:var(--merah-salah);">
                <ul style="margin:0;padding-left:1.2rem;">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
            </div>
        @endif
        @yield('isi_admin')
    </main>
</div>
@endsection
