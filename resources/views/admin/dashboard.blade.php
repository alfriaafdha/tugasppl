<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Admin & Pemantauan Progres Siswa - AljabarLearn</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .font-math {
            font-family: "Cambria Math", Cambria, Georgia, "Times New Roman", serif;
            font-style: italic;
        }
    </style>
</head>
<body class="bg-gray-50 flex min-h-screen font-sans text-gray-800 antialiased">

    <!-- Sidebar Admin -->
    <aside class="fixed top-0 left-0 bottom-0 w-64 h-screen bg-slate-900 border-r border-slate-800 flex flex-col justify-between shrink-0 z-40 text-white overflow-y-auto">
        <div class="p-6">
            <!-- Brand Logo -->
            <div class="flex items-center gap-3 mb-6 pb-6 border-b border-slate-800">
                <div class="w-10 h-10 bg-blue-600 rounded-xl flex items-center justify-center text-white shadow-md">
                    <i class="fas fa-chalkboard-user text-lg"></i>
                </div>
                <div>
                    <h1 class="text-base font-bold text-white leading-tight">AljabarLearn</h1>
                    <span class="text-[10px] text-blue-400 font-bold uppercase tracking-wider block">Panel Admin / Guru</span>
                </div>
            </div>

            <!-- Profil Admin -->
            <div class="flex items-center gap-3 mb-6 pb-6 border-b border-slate-800">
                <div class="w-10 h-10 bg-indigo-600 rounded-full flex items-center justify-center text-white font-bold text-sm shadow-sm ring-2 ring-indigo-400">
                    AD
                </div>
                <div class="overflow-hidden">
                    <h2 class="text-sm font-bold truncate text-white">{{ Auth::user()->name }}</h2>
                    <span class="text-[10px] bg-indigo-500/30 text-indigo-300 px-2 py-0.5 rounded-md font-semibold mt-0.5 inline-block border border-indigo-400/30">Administrator</span>
                </div>
            </div>

            <!-- Menu Navigasi Admin -->
            <div class="space-y-1">
                <span class="text-[10px] font-bold text-slate-400 tracking-wider uppercase block px-3 mb-2">Navigasi Utama</span>
                
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl bg-blue-600 text-white font-bold text-xs shadow-sm transition">
                    <i class="fas fa-users-viewfinder text-sm"></i>
                    <span>Pemantauan Siswa</span>
                </a>

                <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-slate-300 hover:bg-slate-800 hover:text-white font-semibold text-xs transition">
                    <i class="fas fa-laptop-code text-sm"></i>
                    <span>Tampilan Dasbor Siswa</span>
                </a>

                <a href="{{ route('materi') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-slate-300 hover:bg-slate-800 hover:text-white font-semibold text-xs transition">
                    <i class="fas fa-book-open-reader text-sm"></i>
                    <span>Tampilan Modul Materi</span>
                </a>
            </div>
        </div>

        <!-- Tombol Logout di Bawah Sidebar -->
        <div class="p-6 border-t border-slate-800 space-y-2">
            <a href="/" class="flex items-center gap-2 text-slate-400 hover:text-white text-xs font-medium transition py-1">
                <i class="fas fa-home text-xs"></i>
                <span>Kembali ke Landing Page</span>
            </a>
            <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" class="flex items-center gap-2 text-rose-400 hover:text-rose-300 text-xs font-bold transition py-1">
                <i class="fas fa-sign-out-alt text-xs"></i>
                <span>Keluar Akun (Logout)</span>
            </a>
            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">
                @csrf
            </form>
        </div>
    </aside>

    <!-- Konten Utama Admin -->
    <main class="flex-1 ml-64 p-6 sm:p-8 min-h-screen">
        <div class="max-w-6xl mx-auto space-y-8">

            <!-- Header Top Bar -->
            <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 bg-white p-6 rounded-3xl border border-gray-100 shadow-sm">
                <div>
                    <div class="flex items-center gap-2 mb-1">
                        <span class="text-xs font-bold text-blue-700 bg-blue-50 px-2.5 py-1 rounded-md border border-blue-100">
                            Monitoring Kelas VII
                        </span>
                        <span class="text-xs text-gray-500">Bab 4: Bentuk Aljabar</span>
                    </div>
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-gray-900">Panel Pemantauan Progres Siswa</h2>
                    <p class="text-xs sm:text-sm text-gray-500 mt-0.5">
                        Pantau ketuntasan 4 sub-bab latihan, status pengerjaan, dan skor evaluasi akhir seluruh siswa.
                    </p>
                </div>

                <div class="flex items-center gap-2 shrink-0">
                    <a href="{{ route('admin.dashboard') }}" class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-xl text-xs font-bold transition flex items-center gap-1.5 shadow-sm">
                        <i class="fas fa-rotate"></i>
                        <span>Segarkan Data</span>
                    </a>
                </div>
            </div>

            <!-- Notifikasi Flash Message -->
            @if(session('success'))
                <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <i class="fas fa-check-circle text-emerald-600 text-base"></i>
                        <span class="font-semibold">{{ session('success') }}</span>
                    </div>
                    <button onclick="this.parentElement.remove()" class="text-emerald-600 hover:text-emerald-800 font-bold">×</button>
                </div>
            @endif

            <!-- 4 Statistik Kartu Ringkasan -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <!-- Card 1 -->
                <div class="bg-white rounded-2xl p-5 border border-gray-100 shadow-sm space-y-2">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold text-gray-500 uppercase">Total Siswa</span>
                        <div class="w-8 h-8 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center text-sm">
                            <i class="fas fa-user-graduate"></i>
                        </div>
                    </div>
                    <div class="text-3xl font-black text-gray-900 font-mono">{{ $totalStudents }}</div>
                    <div class="text-[11px] text-gray-400 font-medium">Akun siswa terdaftar</div>
                </div>

                <!-- Card 2 -->
                <div class="bg-white rounded-2xl p-5 border border-gray-100 shadow-sm space-y-2">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold text-gray-500 uppercase">Tuntas Evaluasi</span>
                        <div class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center text-sm">
                            <i class="fas fa-clipboard-check"></i>
                        </div>
                    </div>
                    <div class="text-3xl font-black text-emerald-600 font-mono">{{ $completedEval }}</div>
                    <div class="text-[11px] text-gray-400 font-medium">
                        {{ $totalStudents > 0 ? round(($completedEval / $totalStudents) * 100) : 0 }}% tingkat ketuntasan
                    </div>
                </div>

                <!-- Card 3 -->
                <div class="bg-white rounded-2xl p-5 border border-gray-100 shadow-sm space-y-2">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold text-gray-500 uppercase">Sedang Belajar</span>
                        <div class="w-8 h-8 rounded-lg bg-amber-50 text-amber-600 flex items-center justify-center text-sm">
                            <i class="fas fa-spinner"></i>
                        </div>
                    </div>
                    <div class="text-3xl font-black text-amber-600 font-mono">{{ $activeLearning }}</div>
                    <div class="text-[11px] text-gray-400 font-medium">Progres di antara 1–99%</div>
                </div>

                <!-- Card 4 -->
                <div class="bg-white rounded-2xl p-5 border border-gray-100 shadow-sm space-y-2">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold text-gray-500 uppercase">Rata-rata Evaluasi</span>
                        <div class="w-8 h-8 rounded-lg bg-purple-50 text-purple-600 flex items-center justify-center text-sm">
                            <i class="fas fa-chart-line"></i>
                        </div>
                    </div>
                    <div class="text-3xl font-black text-purple-600 font-mono">
                        {{ $avgScore !== null ? round($avgScore, 1) : '-' }}
                    </div>
                    <div class="text-[11px] text-gray-400 font-medium">Dari skala 100 poin</div>
                </div>
            </div>

            <!-- Filter & Search Toolbar -->
            <div class="bg-white p-5 rounded-3xl border border-gray-100 shadow-sm space-y-4">
                <form action="{{ route('admin.dashboard') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-12 gap-3">
                    <!-- Search Input -->
                    <div class="sm:col-span-6 relative">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 pointer-events-none text-gray-400 text-xs">
                            <i class="fas fa-search"></i>
                        </span>
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama siswa, email, atau kelas..." class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-gray-300 text-xs sm:text-sm font-medium focus:border-blue-600 focus:ring-2 focus:ring-blue-100 outline-none transition bg-white">
                    </div>

                    <!-- Status Filter Dropdown -->
                    <div class="sm:col-span-4">
                        <select name="status" class="w-full px-3.5 py-2.5 rounded-xl border border-gray-300 text-xs sm:text-sm font-medium focus:border-blue-600 focus:ring-2 focus:ring-blue-100 outline-none transition bg-white">
                            <option value="">Semua Status Belajar</option>
                            <option value="Tuntas Evaluasi" {{ request('status') == 'Tuntas Evaluasi' ? 'selected' : '' }}>Tuntas Evaluasi</option>
                            <option value="Sedang Belajar" {{ request('status') == 'Sedang Belajar' ? 'selected' : '' }}>Sedang Belajar</option>
                            <option value="Baru Mendaftar" {{ request('status') == 'Baru Mendaftar' ? 'selected' : '' }}>Baru Mendaftar</option>
                        </select>
                    </div>

                    <!-- Tombol Cari -->
                    <div class="sm:col-span-2 flex items-center gap-2">
                        <button type="submit" class="w-full py-2.5 px-4 bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs rounded-xl shadow-sm transition flex items-center justify-center gap-1.5">
                            <i class="fas fa-filter"></i>
                            <span>Terapkan</span>
                        </button>
                        @if(request('search') || request('status'))
                            <a href="{{ route('admin.dashboard') }}" class="p-2.5 bg-gray-100 hover:bg-gray-200 text-gray-600 rounded-xl text-xs font-bold transition" title="Reset filter">
                                <i class="fas fa-times"></i>
                            </a>
                        @endif
                    </div>
                </form>
            </div>

            <!-- Tabel Data Siswa & Progres -->
            <div class="bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden">
                <div class="p-5 border-b border-gray-100 flex items-center justify-between">
                    <div>
                        <h3 class="font-bold text-gray-800 text-base">Daftar Siswa & Rincian Progres Belajar</h3>
                        <p class="text-xs text-gray-400 mt-0.5">Memantau penyelesaian 4 Sub-Bab latihan dan Evaluasi Akhir</p>
                    </div>
                    <span class="text-xs font-semibold text-gray-500 bg-gray-100 px-3 py-1 rounded-full">
                        {{ $students->total() }} Siswa Ditemukan
                    </span>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-xs text-left border-collapse">
                        <thead class="bg-gray-50/80 text-gray-600 font-bold uppercase text-[10px] border-b border-gray-200">
                            <tr>
                                <th class="p-4 w-12 text-center">No</th>
                                <th class="p-4">Identitas Siswa</th>
                                <th class="p-4 text-center">Sub-Bab 1<br><span class="text-[9px] font-normal text-gray-400">Variabel & Suku</span></th>
                                <th class="p-4 text-center">Sub-Bab 2<br><span class="text-[9px] font-normal text-gray-400">Suku Sejenis</span></th>
                                <th class="p-4 text-center">Sub-Bab 3<br><span class="text-[9px] font-normal text-gray-400">Distributif</span></th>
                                <th class="p-4 text-center">Sub-Bab 4<br><span class="text-[9px] font-normal text-gray-400">Pemodelan</span></th>
                                <th class="p-4 text-center">Evaluasi Akhir<br><span class="text-[9px] font-normal text-gray-400">Skor (7 Soal)</span></th>
                                <th class="p-4 text-center">Total Progres</th>
                                <th class="p-4 text-center">Status</th>
                                <th class="p-4 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse($students as $idx => $s)
                                @php
                                    $p = $s->progress;
                                    $sub1 = $p && $p->subbab_1_completed;
                                    $sub2 = $p && $p->subbab_2_completed;
                                    $sub3 = $p && $p->subbab_3_completed;
                                    $sub4 = $p && $p->subbab_4_completed;
                                    $evalDone = $p && $p->evaluasi_completed;
                                    $evalScore = $p ? $p->evaluasi_score : null;
                                    $totalPct = $p ? $p->total_progress : 0;
                                @endphp
                                <tr class="hover:bg-blue-50/30 transition">
                                    <!-- No -->
                                    <td class="p-4 text-center font-mono font-bold text-gray-400">
                                        {{ $students->firstItem() + $idx }}
                                    </td>

                                    <!-- Identitas Siswa -->
                                    <td class="p-4">
                                        <div class="flex items-center gap-3">
                                            <div class="w-9 h-9 rounded-xl bg-blue-100 text-blue-700 flex items-center justify-center font-bold text-xs shrink-0 shadow-sm">
                                                {{ $s->initials }}
                                            </div>
                                            <div>
                                                <div class="font-bold text-gray-900 text-xs sm:text-sm">{{ $s->name }}</div>
                                                <div class="text-gray-400 text-[11px] font-mono">{{ $s->email }}</div>
                                                <span class="inline-block mt-0.5 text-[10px] bg-gray-100 text-gray-600 px-1.5 py-0.2 rounded font-medium">
                                                    {{ $s->kelas }}
                                                </span>
                                            </div>
                                        </div>
                                    </td>

                                    <!-- Sub-Bab 1 -->
                                    <td class="p-4 text-center">
                                        @if($sub1)
                                            <span class="inline-flex items-center gap-1 text-[11px] font-bold text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded-md border border-emerald-200">
                                                <i class="fas fa-check-circle text-[10px]"></i> Tuntas
                                            </span>
                                        @else
                                            <span class="text-[11px] text-gray-400 font-medium bg-gray-50 px-2 py-0.5 rounded">
                                                Belum
                                            </span>
                                        @endif
                                    </td>

                                    <!-- Sub-Bab 2 -->
                                    <td class="p-4 text-center">
                                        @if($sub2)
                                            <span class="inline-flex items-center gap-1 text-[11px] font-bold text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded-md border border-emerald-200">
                                                <i class="fas fa-check-circle text-[10px]"></i> Tuntas
                                            </span>
                                        @else
                                            <span class="text-[11px] text-gray-400 font-medium bg-gray-50 px-2 py-0.5 rounded">
                                                Belum
                                            </span>
                                        @endif
                                    </td>

                                    <!-- Sub-Bab 3 -->
                                    <td class="p-4 text-center">
                                        @if($sub3)
                                            <span class="inline-flex items-center gap-1 text-[11px] font-bold text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded-md border border-emerald-200">
                                                <i class="fas fa-check-circle text-[10px]"></i> Tuntas
                                            </span>
                                        @else
                                            <span class="text-[11px] text-gray-400 font-medium bg-gray-50 px-2 py-0.5 rounded">
                                                Belum
                                            </span>
                                        @endif
                                    </td>

                                    <!-- Sub-Bab 4 -->
                                    <td class="p-4 text-center">
                                        @if($sub4)
                                            <span class="inline-flex items-center gap-1 text-[11px] font-bold text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded-md border border-emerald-200">
                                                <i class="fas fa-check-circle text-[10px]"></i> Tuntas
                                            </span>
                                        @else
                                            <span class="text-[11px] text-gray-400 font-medium bg-gray-50 px-2 py-0.5 rounded">
                                                Belum
                                            </span>
                                        @endif
                                    </td>

                                    <!-- Evaluasi Akhir -->
                                    <td class="p-4 text-center">
                                        @if($evalDone && $evalScore !== null)
                                            <div class="font-mono font-bold text-xs sm:text-sm {{ $evalScore >= 80 ? 'text-emerald-700' : ($evalScore >= 60 ? 'text-blue-700' : 'text-rose-700') }}">
                                                {{ $evalScore }} / 100
                                            </div>
                                            <span class="text-[10px] text-gray-400 block font-mono">
                                                ({{ $p->evaluasi_benar }} dari 7 benar)
                                            </span>
                                        @else
                                            <span class="text-[11px] text-gray-400 bg-gray-50 px-2 py-0.5 rounded">
                                                Belum Ujian
                                            </span>
                                        @endif
                                    </td>

                                    <!-- Total Progres -->
                                    <td class="p-4 text-center">
                                        <div class="w-24 mx-auto space-y-1">
                                            <div class="flex items-center justify-between text-[11px] font-bold font-mono">
                                                <span class="text-blue-700">{{ $totalPct }}%</span>
                                            </div>
                                            <div class="w-full bg-gray-200 rounded-full h-1.5 overflow-hidden">
                                                <div class="bg-blue-600 h-1.5 rounded-full" style="width: {{ $totalPct }}%;"></div>
                                            </div>
                                        </div>
                                    </td>

                                    <!-- Status -->
                                    <td class="p-4 text-center">
                                        @if($p && $p->status === 'Tuntas Evaluasi')
                                            <span class="inline-block px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800">
                                                Tuntas Belajar
                                            </span>
                                        @elseif($p && $p->status === 'Sedang Belajar')
                                            <span class="inline-block px-2.5 py-1 rounded-full text-[10px] font-bold bg-blue-100 text-blue-800">
                                                Sedang Belajar
                                            </span>
                                        @else
                                            <span class="inline-block px-2.5 py-1 rounded-full text-[10px] font-bold bg-gray-100 text-gray-600">
                                                Baru Mendaftar
                                            </span>
                                        @endif
                                    </td>

                                    <!-- Aksi -->
                                    <td class="p-4 text-center">
                                        <div class="flex items-center justify-center gap-1.5">
                                            <!-- Detail Button -->
                                            <button type="button" onclick="openStudentModal({{ $s->id }})" class="p-1.5 bg-blue-50 hover:bg-blue-100 text-blue-700 rounded-lg text-xs font-semibold transition" title="Lihat Rincian Siswa">
                                                <i class="fas fa-eye"></i>
                                            </button>

                                            <!-- Reset Button -->
                                            <form action="{{ route('admin.siswa.reset', $s->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin me-reset seluruh progres belajar siswa {{ $s->name }}?');" class="inline">
                                                @csrf
                                                <button type="submit" class="p-1.5 bg-rose-50 hover:bg-rose-100 text-rose-600 rounded-lg text-xs font-semibold transition" title="Reset Progres Belajar">
                                                    <i class="fas fa-rotate-left"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="10" class="p-8 text-center text-gray-400">
                                        <div class="w-12 h-12 rounded-full bg-gray-100 flex items-center justify-center mx-auto mb-2 text-xl text-gray-400">
                                            <i class="fas fa-user-slash"></i>
                                        </div>
                                        <p class="font-bold text-gray-600">Tidak ada data siswa yang cocok.</p>
                                        <p class="text-xs text-gray-400 mt-0.5">Coba gunakan kata kunci pencarian lain atau hilangkan filter status.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                @if($students->hasPages())
                    <div class="p-4 border-t border-gray-100 flex items-center justify-between">
                        {{ $students->links() }}
                    </div>
                @endif
            </div>

        </div>
    </main>

    <!-- Modal Detail Siswa -->
    <div id="studentModal" class="hidden fixed inset-0 bg-black/40 backdrop-blur-sm z-50 flex items-center justify-center p-4">
        <div class="bg-white rounded-3xl p-6 sm:p-8 max-w-lg w-full shadow-2xl border border-gray-100 space-y-5 animate-scaleUp">
            <div class="flex items-center justify-between border-b border-gray-100 pb-3">
                <div class="flex items-center gap-3">
                    <div id="mAvatar" class="w-10 h-10 rounded-xl bg-blue-600 text-white flex items-center justify-center font-bold text-sm shadow">
                        MA
                    </div>
                    <div>
                        <h4 id="mName" class="font-bold text-gray-900 text-base leading-tight">Nama Siswa</h4>
                        <p id="mEmail" class="text-xs text-gray-400 font-mono">email@example.com</p>
                    </div>
                </div>
                <button onclick="closeStudentModal()" class="w-8 h-8 rounded-lg hover:bg-gray-100 text-gray-400 hover:text-gray-600 flex items-center justify-center text-sm transition">
                    <i class="fas fa-times"></i>
                </button>
            </div>

            <!-- Detail Sub-Bab Card -->
            <div class="space-y-3 text-xs">
                <span class="font-bold text-gray-500 uppercase tracking-wider block">Status 4 Sub-Bab:</span>
                <div class="grid grid-cols-2 gap-2" id="mSubbabs">
                    <!-- Injected by JS -->
                </div>

                <div class="p-4 rounded-2xl bg-gray-50 border border-gray-200 space-y-1.5 mt-2">
                    <div class="flex items-center justify-between font-bold">
                        <span>Hasil Evaluasi Akhir:</span>
                        <span id="mEvalScore" class="font-mono text-sm text-blue-700">100 / 100</span>
                    </div>
                    <div class="flex items-center justify-between text-gray-500">
                        <span>Status Belajar:</span>
                        <span id="mStatusBadge" class="font-bold text-emerald-700">Tuntas Evaluasi</span>
                    </div>
                    <div class="flex items-center justify-between text-gray-500">
                        <span>Aktivitas Terakhir:</span>
                        <span id="mLastActive" class="font-mono text-[11px]">-</span>
                    </div>
                </div>
            </div>

            <div class="flex items-center justify-end pt-2">
                <button onclick="closeStudentModal()" class="px-5 py-2.5 rounded-xl bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold text-xs transition">
                    Tutup Rincian
                </button>
            </div>
        </div>
    </div>

    <!-- Script Modal Detail Siswa -->
    <script>
        function openStudentModal(studentId) {
            fetch(`/admin/siswa/${studentId}`)
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        const s = data.student;
                        const p = s.progress || {};

                        document.getElementById('mName').textContent = s.name;
                        document.getElementById('mEmail').textContent = `${s.email} • ${s.kelas || 'Kelas VII'}`;
                        document.getElementById('mAvatar').textContent = s.name.substring(0, 2).toUpperCase();

                        const subBox = document.getElementById('mSubbabs');
                        subBox.innerHTML = `
                            <div class="p-3 rounded-xl border ${p.subbab_1_completed ? 'bg-emerald-50 border-emerald-200 text-emerald-800' : 'bg-gray-50 border-gray-200 text-gray-500'}">
                                <div class="font-bold">Sub-Bab 1: Variabel</div>
                                <div class="text-[10px] mt-0.5">${p.subbab_1_completed ? '✓ Tuntas (4/4)' : '○ Belum Tuntas'}</div>
                            </div>
                            <div class="p-3 rounded-xl border ${p.subbab_2_completed ? 'bg-emerald-50 border-emerald-200 text-emerald-800' : 'bg-gray-50 border-gray-200 text-gray-500'}">
                                <div class="font-bold">Sub-Bab 2: Suku Sejenis</div>
                                <div class="text-[10px] mt-0.5">${p.subbab_2_completed ? '✓ Tuntas (4/4)' : '○ Belum Tuntas'}</div>
                            </div>
                            <div class="p-3 rounded-xl border ${p.subbab_3_completed ? 'bg-emerald-50 border-emerald-200 text-emerald-800' : 'bg-gray-50 border-gray-200 text-gray-500'}">
                                <div class="font-bold">Sub-Bab 3: Distributif</div>
                                <div class="text-[10px] mt-0.5">${p.subbab_3_completed ? '✓ Tuntas (4/4)' : '○ Belum Tuntas'}</div>
                            </div>
                            <div class="p-3 rounded-xl border ${p.subbab_4_completed ? 'bg-emerald-50 border-emerald-200 text-emerald-800' : 'bg-gray-50 border-gray-200 text-gray-500'}">
                                <div class="font-bold">Sub-Bab 4: Pemodelan</div>
                                <div class="text-[10px] mt-0.5">${p.subbab_4_completed ? '✓ Tuntas (4/4)' : '○ Belum Tuntas'}</div>
                            </div>
                        `;

                        document.getElementById('mEvalScore').textContent = p.evaluasi_completed 
                            ? `${p.evaluasi_score} / 100 (${p.evaluasi_benar || 0} dari 7 Benar)` 
                            : 'Belum Mengerjakan';

                        document.getElementById('mStatusBadge').textContent = p.status || 'Baru Mendaftar';
                        document.getElementById('mLastActive').textContent = p.last_activity_at 
                            ? new Date(p.last_activity_at).toLocaleString('id-ID') 
                            : 'Belum ada aktivitas';

                        document.getElementById('studentModal').classList.remove('hidden');
                    }
                })
                .catch(err => {
                    alert('Gagal mengambil data siswa.');
                });
        }

        function closeStudentModal() {
            document.getElementById('studentModal').classList.add('hidden');
        }
    </script>
</body>
</html>
