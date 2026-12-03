<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk ke Akun - AljabarLearn</title>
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

            <a href="/" class="text-xs font-semibold text-gray-600 hover:text-blue-600 transition flex items-center gap-1.5 bg-white px-3 py-2 rounded-xl border border-gray-200 shadow-sm">
                <i class="fas fa-arrow-left text-[10px]"></i>
                <span>Kembali ke Beranda</span>
            </a>
        </div>
    </header>

    <!-- Main Login Card -->
    <main class="flex-1 flex items-center justify-center p-4 sm:p-6 my-4">
        <div class="bg-white rounded-3xl p-6 sm:p-10 shadow-xl border border-gray-100 max-w-md w-full space-y-6 relative overflow-hidden">
            <!-- Decorative Accent -->
            <div class="absolute top-0 left-0 right-0 h-2 bg-gradient-to-r from-blue-500 via-indigo-500 to-blue-600"></div>

            <!-- Header Form -->
            <div class="text-center space-y-2 pt-2">
                <div class="w-12 h-12 bg-blue-50 text-blue-600 rounded-2xl flex items-center justify-center mx-auto text-xl shadow-inner">
                    <i class="fas fa-user-lock"></i>
                </div>
                <h2 class="text-2xl font-extrabold text-gray-900">Masuk ke AljabarLearn</h2>
                <p class="text-xs text-gray-500">
                    Masukkan nama, email, dan kata sandi yang telah terdaftar.
                </p>
            </div>

            <!-- Flash Error / Success Notifications -->
            @if(session('success'))
                <div class="p-3.5 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs flex items-center gap-2">
                    <i class="fas fa-check-circle text-emerald-600 text-base shrink-0"></i>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if(session('error'))
                <div class="p-3.5 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-xs flex items-center gap-2">
                    <i class="fas fa-exclamation-circle text-rose-600 text-base shrink-0"></i>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            @if(session('not_registered') || $errors->has('email') && str_contains($errors->first('email'), 'belum terdaftar'))
                <div class="p-4 rounded-2xl bg-amber-50 border border-amber-200 text-amber-900 text-xs space-y-2">
                    <div class="font-bold flex items-center gap-1.5 text-amber-800">
                        <i class="fas fa-user-slash text-sm"></i>
                        <span>Akun Tidak Ditemukan</span>
                    </div>
                    <p class="text-amber-800 leading-relaxed">
                        Anda harus memiliki akun terlebih dahulu sebelum dapat masuk ke sistem pembelajaran.
                    </p>
                    <a href="{{ route('register') }}" class="inline-flex items-center gap-1.5 px-3.5 py-1.5 bg-amber-600 hover:bg-amber-700 text-white rounded-xl font-bold text-xs shadow-sm transition">
                        <span>Daftar Akun Baru Sekarang</span>
                        <i class="fas fa-arrow-right text-[10px]"></i>
                    </a>
                </div>
            @endif

            <!-- Form Login -->
            <form action="{{ route('login') }}" method="POST" class="space-y-4">
                @csrf

                <!-- Input Nama Lengkap -->
                <div class="space-y-1.5">
                    <label for="name" class="text-xs font-bold text-gray-700 flex items-center justify-between">
                        <span>Nama Lengkap / Username</span>
                        <span class="text-[10px] text-gray-400 font-normal">Sesuai saat pendaftaran</span>
                    </label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 pointer-events-none text-gray-400 text-xs">
                            <i class="fas fa-user"></i>
                        </span>
                        <input type="text" name="name" id="name" value="{{ old('name') }}" required placeholder="Contoh: Muhammad Alfria Afdha / admin" class="w-full pl-10 pr-4 py-2.5 rounded-xl border @error('name') border-rose-400 bg-rose-50/30 @else border-gray-300 @enderror text-xs sm:text-sm font-medium focus:border-blue-600 focus:ring-2 focus:ring-blue-100 outline-none transition bg-white">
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
                        <input type="email" name="email" id="email" value="{{ old('email') }}" required placeholder="nama@email.com / admin@aljabarlearn.com" class="w-full pl-10 pr-4 py-2.5 rounded-xl border @error('email') border-rose-400 bg-rose-50/30 @else border-gray-300 @enderror text-xs sm:text-sm font-medium focus:border-blue-600 focus:ring-2 focus:ring-blue-100 outline-none transition bg-white">
                    </div>
                    @error('email')
                        <p class="text-[11px] text-rose-600 flex items-center gap-1 mt-1">
                            <i class="fas fa-circle-exclamation text-[10px]"></i>
                            <span>{{ $message }}</span>
                        </p>
                    @enderror
                </div>

                <!-- Input Password -->
                <div class="space-y-1.5">
                    <label for="password" class="text-xs font-bold text-gray-700 flex items-center justify-between">
                        <span>Kata Sandi</span>
                    </label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 pointer-events-none text-gray-400 text-xs">
                            <i class="fas fa-lock"></i>
                        </span>
                        <input type="password" name="password" id="password" required placeholder="Masukkan kata sandi..." class="w-full pl-10 pr-10 py-2.5 rounded-xl border @error('password') border-rose-400 bg-rose-50/30 @else border-gray-300 @enderror text-xs sm:text-sm font-medium focus:border-blue-600 focus:ring-2 focus:ring-blue-100 outline-none transition bg-white">
                        <button type="button" onclick="togglePassVisibility()" class="absolute inset-y-0 right-0 flex items-center pr-3.5 text-gray-400 hover:text-gray-600 text-xs">
                            <i id="eyeIcon" class="fas fa-eye"></i>
                        </button>
                    </div>
                    @error('password')
                        <p class="text-[11px] text-rose-600 flex items-center gap-1 mt-1">
                            <i class="fas fa-circle-exclamation text-[10px]"></i>
                            <span>{{ $message }}</span>
                        </p>
                    @enderror
                </div>

                <!-- Remember Me -->
                <div class="flex items-center justify-between text-xs pt-1">
                    <label class="flex items-center gap-2 text-gray-600 cursor-pointer">
                        <input type="checkbox" name="remember" class="w-4 h-4 rounded text-blue-600 focus:ring-blue-500 border-gray-300">
                        <span>Ingat saya di perangkat ini</span>
                    </label>
                </div>

                <!-- Tombol Submit -->
                <button type="submit" class="w-full py-3 px-4 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-sm shadow-md hover:shadow-lg transition flex items-center justify-center gap-2">
                    <span>Masuk ke Pembelajaran</span>
                    <i class="fas fa-arrow-right text-xs"></i>
                </button>
            </form>

            <!-- Arahan Jika Belum Memiliki Akun -->
            <div class="pt-4 border-t border-gray-100 text-center space-y-3">
                <p class="text-xs text-gray-600">
                    Belum memiliki akun terdaftar?
                </p>
                <a href="{{ route('register') }}" class="w-full inline-flex items-center justify-center gap-2 py-2.5 px-4 rounded-xl bg-gray-50 hover:bg-blue-50 text-blue-700 hover:text-blue-800 border border-blue-200 font-bold text-xs transition">
                    <i class="fas fa-user-plus"></i>
                    <span>Buat Akun Baru Sekarang</span>
                </a>
            </div>

            <!-- Petunjuk Akun Guru / Admin -->
            <div class="bg-gray-50 p-3 rounded-xl border border-gray-200 text-[11px] text-gray-500 space-y-1">
                <div class="font-bold text-gray-700 flex items-center gap-1">
                    <i class="fas fa-info-circle text-blue-600"></i> Akun Khusus Guru / Administrator:
                </div>
                <div class="text-[10px] font-mono text-gray-600">
                    Nama: <strong>admin</strong> | Password: <strong>admin123</strong>
                </div>
            </div>

        </div>
    </main>

    <!-- Footer -->
    <footer class="p-4 text-center text-xs text-gray-400">
        AljabarLearn • Media Pembelajaran Aljabar SMP Kelas VII (Kurikulum Merdeka 2022)
    </footer>

    <script>
        function togglePassVisibility() {
            const passInput = document.getElementById('password');
            const eyeIcon = document.getElementById('eyeIcon');
            if (passInput.type === 'password') {
                passInput.type = 'text';
                eyeIcon.className = 'fas fa-eye-slash';
            } else {
                passInput.type = 'password';
                eyeIcon.className = 'fas fa-eye';
            }
        }
    </script>
</body>
</html>
