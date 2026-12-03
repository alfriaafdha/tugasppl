<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun Siswa - AljabarLearn</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .font-math {
            font-family: "Cambria Math", Cambria, Georgia, "Times New Roman", serif;
            font-style: italic;
        }
    </style>
</head>
<body class="bg-gradient-to-br from-blue-50 via-white to-indigo-50 min-h-screen flex flex-col justify-between font-sans text-gray-800 antialiased">

    <!-- Header Mini -->
    <header class="p-4 sm:p-6">
        <div class="max-w-6xl mx-auto flex items-center justify-between">
            <a href="/" class="flex items-center gap-3">
                <div class="w-10 h-10 bg-blue-600 rounded-xl flex items-center justify-center text-white shadow-sm">
                    <i class="fas fa-shapes text-lg"></i>
                </div>
                <div>
                    <h1 class="text-lg font-bold text-blue-900 leading-tight">AljabarLearn</h1>
                    <p class="text-[11px] text-gray-500 font-medium">Matematika SMP Kelas VII</p>
                </div>
            </a>

            <a href="{{ route('login') }}" class="text-xs font-semibold text-gray-600 hover:text-blue-600 transition flex items-center gap-1.5 bg-white px-3 py-2 rounded-xl border border-gray-200 shadow-sm">
                <span>Sudah Punya Akun?</span>
                <strong class="text-blue-600">Masuk</strong>
            </a>
        </div>
    </header>

    <!-- Main Register Card -->
    <main class="flex-1 flex items-center justify-center p-4 sm:p-6 my-4">
        <div class="bg-white rounded-3xl p-6 sm:p-10 shadow-xl border border-gray-100 max-w-md w-full space-y-6 relative overflow-hidden">
            <!-- Decorative Accent -->
            <div class="absolute top-0 left-0 right-0 h-2 bg-gradient-to-r from-blue-500 via-indigo-500 to-blue-600"></div>

            <!-- Header Form -->
            <div class="text-center space-y-2 pt-2">
                <div class="w-12 h-12 bg-blue-50 text-blue-600 rounded-2xl flex items-center justify-center mx-auto text-xl shadow-inner">
                    <i class="fas fa-user-plus"></i>
                </div>
                <h2 class="text-2xl font-extrabold text-gray-900">Pendaftaran Akun Baru</h2>
                <p class="text-xs text-gray-500">
                    Lengkapi data di bawah ini untuk memulai pembelajaran Aljabar SMP.
                </p>
            </div>

            <!-- Form Register -->
            <form action="{{ route('register') }}" method="POST" class="space-y-4">
                @csrf

                <!-- Input Nama Lengkap -->
                <div class="space-y-1.5">
                    <label for="name" class="text-xs font-bold text-gray-700">Nama Lengkap Siswa</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 pointer-events-none text-gray-400 text-xs">
                            <i class="fas fa-user"></i>
                        </span>
                        <input type="text" name="name" id="name" value="{{ old('name') }}" required placeholder="Contoh: Muhammad Alfria Afdha" class="w-full pl-10 pr-4 py-2.5 rounded-xl border @error('name') border-rose-400 bg-rose-50/30 @else border-gray-300 @enderror text-xs sm:text-sm font-medium focus:border-blue-600 focus:ring-2 focus:ring-blue-100 outline-none transition bg-white">
                    </div>
                    @error('name')
                        <p class="text-[11px] text-rose-600 flex items-center gap-1 mt-1">
                            <i class="fas fa-circle-exclamation text-[10px]"></i>
                            <span>{{ $message }}</span>
                        </p>
                    @enderror
                </div>

                <!-- Input Email -->
                <div class="space-y-1.5">
                    <label for="email" class="text-xs font-bold text-gray-700">Alamat Email</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 pointer-events-none text-gray-400 text-xs">
                            <i class="fas fa-envelope"></i>
                        </span>
                        <input type="email" name="email" id="email" value="{{ old('email') }}" required placeholder="nama@email.com" class="w-full pl-10 pr-4 py-2.5 rounded-xl border @error('email') border-rose-400 bg-rose-50/30 @else border-gray-300 @enderror text-xs sm:text-sm font-medium focus:border-blue-600 focus:ring-2 focus:ring-blue-100 outline-none transition bg-white">
                    </div>
                    @error('email')
                        <p class="text-[11px] text-rose-600 flex items-center gap-1 mt-1">
                            <i class="fas fa-circle-exclamation text-[10px]"></i>
                            <span>{{ $message }}</span>
                        </p>
                    @enderror
                </div>

                <!-- Input Kelas (Optional) -->
                <div class="space-y-1.5">
                    <label for="kelas" class="text-xs font-bold text-gray-700">Tingkat Kelas</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 pointer-events-none text-gray-400 text-xs">
                            <i class="fas fa-graduation-cap"></i>
                        </span>
                        <select name="kelas" id="kelas" class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-gray-300 text-xs sm:text-sm font-medium focus:border-blue-600 focus:ring-2 focus:ring-blue-100 outline-none transition bg-white">
                            <option value="Kelas VII-A" {{ old('kelas') == 'Kelas VII-A' ? 'selected' : '' }}>Kelas VII-A</option>
                            <option value="Kelas VII-B" {{ old('kelas') == 'Kelas VII-B' ? 'selected' : '' }}>Kelas VII-B</option>
                            <option value="Kelas VII-C" {{ old('kelas') == 'Kelas VII-C' ? 'selected' : '' }}>Kelas VII-C</option>
                            <option value="Kelas VII" {{ old('kelas') == 'Kelas VII' || !old('kelas') ? 'selected' : '' }}>Kelas VII (Umum)</option>
                        </select>
                    </div>
                </div>

                <!-- Input Kata Sandi -->
                <div class="space-y-1.5">
                    <label for="password" class="text-xs font-bold text-gray-700">Kata Sandi (Minimal 6 Karakter)</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 pointer-events-none text-gray-400 text-xs">
                            <i class="fas fa-lock"></i>
                        </span>
                        <input type="password" name="password" id="password" required placeholder="Buat kata sandi aman..." class="w-full pl-10 pr-4 py-2.5 rounded-xl border @error('password') border-rose-400 bg-rose-50/30 @else border-gray-300 @enderror text-xs sm:text-sm font-medium focus:border-blue-600 focus:ring-2 focus:ring-blue-100 outline-none transition bg-white">
                    </div>
                    @error('password')
                        <p class="text-[11px] text-rose-600 flex items-center gap-1 mt-1">
                            <i class="fas fa-circle-exclamation text-[10px]"></i>
                            <span>{{ $message }}</span>
                        </p>
                    @enderror
                </div>

                <!-- Konfirmasi Kata Sandi -->
                <div class="space-y-1.5">
                    <label for="password_confirmation" class="text-xs font-bold text-gray-700">Ulangi Kata Sandi</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 pointer-events-none text-gray-400 text-xs">
                            <i class="fas fa-shield-alt"></i>
                        </span>
                        <input type="password" name="password_confirmation" id="password_confirmation" required placeholder="Ketik ulang kata sandi..." class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-gray-300 text-xs sm:text-sm font-medium focus:border-blue-600 focus:ring-2 focus:ring-blue-100 outline-none transition bg-white">
                    </div>
                </div>

                <!-- Tombol Submit -->
                <button type="submit" class="w-full py-3 px-4 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-sm shadow-md hover:shadow-lg transition flex items-center justify-center gap-2">
                    <i class="fas fa-check-circle"></i>
                    <span>Daftar Akun Sekarang</span>
                </button>
            </form>

            <!-- Arahan Sudah Punya Akun -->
            <div class="pt-4 border-t border-gray-100 text-center space-y-2">
                <p class="text-xs text-gray-600">
                    Sudah memiliki akun terdaftar?
                </p>
                <a href="{{ route('login') }}" class="w-full inline-flex items-center justify-center gap-2 py-2.5 px-4 rounded-xl bg-gray-50 hover:bg-blue-50 text-blue-700 hover:text-blue-800 border border-blue-200 font-bold text-xs transition">
                    <i class="fas fa-sign-in-alt"></i>
                    <span>Masuk ke Halaman Login</span>
                </a>
            </div>

        </div>
    </main>

    <!-- Footer -->
    <footer class="p-4 text-center text-xs text-gray-400">
        AljabarLearn • Media Pembelajaran Aljabar SMP Kelas VII (Kurikulum Merdeka 2022)
    </footer>

</body>
</html>
