<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register Page - Syntax Rush</title>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@600;700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Tailwind CSS via Vite -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #FAF7F2;
        }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-4">

    <div class="w-full max-w-[540px] bg-white rounded-[24px] shadow-[0_12px_40px_rgba(0,0,0,0.06)] px-8 py-10 sm:px-12 sm:py-11">
        
        <!-- Logo -->
        <div class="flex justify-center mb-6">
            <img src="{{ asset('images/LogoSyntaxRush.png') }}" alt="Syntax Rush" class="h-14 object-contain"
                 onerror="this.style.display='none'; this.nextElementSibling.style.display='block';">
            <div class="hidden text-center leading-none" style="font-family: 'Fredoka', sans-serif;">
                <span class="block text-2xl font-bold tracking-wider text-[#7A1E24]">SYNTAX</span>
                <span class="block text-2xl font-bold tracking-wider text-[#2B1B17]">RUSH</span>
            </div>
        </div>

        <!-- Info Khusus Pengelola / Guru & Arahkan Siswa ke Mobile -->
        <div class="mb-5 px-4 py-3 bg-[#FAF7F2] border border-[#E2C6C8] text-[#7A1E24] text-xs rounded-xl leading-relaxed">
            <p class="font-bold">Registrasi Portal Web (Khusus Guru & Admin)</p>
            <p class="text-[11px] text-[#5C3A3D] mt-0.5">
                Akun yang didaftarkan melalui web memerlukan persetujuan (ACC) terlebih dahulu. Untuk akun <strong>Siswa</strong>, silakan mendaftar langsung melalui aplikasi mobile <strong>Syntax Rush</strong>.
            </p>
        </div>

        <!-- Notifikasi Error Validasi -->
        @if ($errors->any())
        <div class="mb-4 px-4 py-3 bg-red-50 border border-red-300 text-red-700 text-xs font-semibold rounded-lg">
            {{ $errors->first() }}
        </div>
        @endif

        <!-- Form Register Terhubung ke AuthController -->
        <form action="{{ route('register.post') }}" method="POST" class="space-y-4">
            @csrf

            <!-- Pilihan Role Pengelola -->
            <div>
                <label for="role" class="block text-xs font-semibold text-[#7A1E24] mb-1.5">Daftar Sebagai</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-[#7A1E24]">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                        </svg>
                    </span>
                    <select id="role" name="role" required
                            class="w-full pl-10 pr-4 py-2.5 text-sm text-gray-800 border border-[#9E5A5E] rounded-lg focus:outline-none focus:ring-2 focus:ring-[#7A1E24]/20 focus:border-[#7A1E24] bg-white transition">
                        <option value="Guru" {{ old('role') == 'Guru' ? 'selected' : '' }}>Guru (Menunggu ACC Admin / Superadmin)</option>
                        <option value="Admin" {{ old('role') == 'Admin' ? 'selected' : '' }}>Admin Pengelola (Menunggu ACC Superadmin / Admin)</option>
                    </select>
                </div>
            </div>

            <!-- Nama Lengkap -->
            <div>
                <label for="nama_lengkap" class="block text-xs font-semibold text-[#7A1E24] mb-1.5">Nama Lengkap & Gelar</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-[#7A1E24]">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804M15 10a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                    </span>
                    <input type="text" id="nama_lengkap" name="nama_lengkap" value="{{ old('nama_lengkap') }}" required autofocus
                           placeholder="Contoh: Siti Rahmawati, S.Pd."
                           class="w-full pl-10 pr-4 py-2.5 text-sm text-gray-800 placeholder-[#C49A9D] border border-[#9E5A5E] rounded-lg focus:outline-none focus:ring-2 focus:ring-[#7A1E24]/20 focus:border-[#7A1E24] transition">
                </div>
            </div>

            {{-- <!-- Username -->
            <div>
                <label for="username" class="block text-xs font-semibold text-[#7A1E24] mb-1.5">Username</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-[#7A1E24]">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                    </span>
                    <input type="text" id="username" name="username" value="{{ old('username') }}" required
                           placeholder="Enter Username"
                           class="w-full pl-10 pr-4 py-2.5 text-sm text-gray-800 placeholder-[#C49A9D] border border-[#9E5A5E] rounded-lg focus:outline-none focus:ring-2 focus:ring-[#7A1E24]/20 focus:border-[#7A1E24] transition">
                </div>
            </div> --}}

            <!-- NIP (Opsional) -->
            <div>
                <label for="nisn_nip" class="block text-xs font-semibold text-[#7A1E24] mb-1.5">NIP <span class="text-[#C49A9D] font-normal">(Opsional)</span></label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-[#7A1E24]">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0"/>
                        </svg>
                    </span>
                    <input type="text" id="nisn_nip" name="nisn_nip" value="{{ old('nisn_nip') }}"
                           placeholder="Masukkan NIP"
                           class="w-full pl-10 pr-4 py-2.5 text-sm text-gray-800 placeholder-[#C49A9D] border border-[#9E5A5E] rounded-lg focus:outline-none focus:ring-2 focus:ring-[#7A1E24]/20 focus:border-[#7A1E24] transition">
                </div>
            </div>

            <!-- Email Address -->
            <div>
                <label for="email" class="block text-xs font-semibold text-[#7A1E24] mb-1.5">Email Address</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-[#7A1E24]">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                    </span>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required
                           placeholder="Enter Email Address"
                           class="w-full pl-10 pr-4 py-2.5 text-sm text-gray-800 placeholder-[#C49A9D] border border-[#9E5A5E] rounded-lg focus:outline-none focus:ring-2 focus:ring-[#7A1E24]/20 focus:border-[#7A1E24] transition">
                </div>
            </div>

            <!-- Password -->
            <div>
                <label for="password" class="block text-xs font-semibold text-[#7A1E24] mb-1.5">Password</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-[#7A1E24]">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                        </svg>
                    </span>
                    <input type="password" id="password" name="password" required
                           placeholder="Enter Password (min. 6 characters)"
                           class="w-full pl-10 pr-10 py-2.5 text-sm text-gray-800 placeholder-[#C49A9D] border border-[#9E5A5E] rounded-lg focus:outline-none focus:ring-2 focus:ring-[#7A1E24]/20 focus:border-[#7A1E24] transition">
                    <button type="button" onclick="toggleRegisterPassword()" class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-[#9E5A5E] hover:text-[#7A1E24] cursor-pointer">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Submit Button -->
            <div class="pt-3">
                <button type="submit"
                        class="w-full py-2.5 bg-[#7A1E24] hover:bg-[#61161B] text-white font-semibold text-sm rounded-lg shadow-sm transition cursor-pointer">
                    Register
                </button>
            </div>
        </form>

        <!-- Divider -->
        <div class="relative flex py-5 items-center">
            <div class="flex-grow border-t border-[#E2C6C8]"></div>
            <span class="flex-shrink mx-4 text-xs text-[#7A1E24]">or sign up with</span>
            <div class="flex-grow border-t border-[#E2C6C8]"></div>
        </div>

        <!-- Social Sign Up Buttons -->
        <div class="flex justify-center gap-3">
            <!-- Facebook -->
            <button type="button" class="w-12 h-10 flex items-center justify-center border border-[#C49A9D] rounded-lg hover:bg-gray-50 transition cursor-pointer">
                <svg class="w-5 h-5 text-[#1877F2]" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M22 12c0-5.52-4.48-10-10-10S2 6.48 2 12c0 4.84 3.44 8.87 8 9.8V15H8v-3h2V9.5C10 7.57 11.57 6 13.5 6H16v3h-2c-.55 0-1 .45-1 1v2h3v3h-3v6.95c5.05-.5 9-4.76 9-9.95z"/>
                </svg>
            </button>
            <!-- Google -->
            <button type="button" class="w-12 h-10 flex items-center justify-center border border-[#C49A9D] rounded-lg hover:bg-gray-50 transition cursor-pointer">
                <svg class="w-4 h-4" viewBox="0 0 24 24">
                    <path fill="#EA4335" d="M12 5c1.6 0 3 .6 4.1 1.6l3.1-3.1C17.3 1.7 14.8 1 12 1 7.4 1 3.5 3.6 1.6 7.4l3.7 2.8C6.2 7.2 8.9 5 12 5z"/>
                    <path fill="#4285F4" d="M23.5 12.3c0-.8-.1-1.6-.2-2.3H12v4.5h6.5c-.3 1.5-1.1 2.8-2.4 3.6l3.7 2.9c2.2-2 3.7-5 3.7-8.7z"/>
                    <path fill="#FBBC05" d="M5.3 14.8c-.2-.7-.4-1.5-.4-2.3s.2-1.6.4-2.3L1.6 7.4C.6 9.4 0 11.6 0 14s.6 4.6 1.6 6.6l3.7-2.8z"/>
                    <path fill="#34A853" d="M12 23c3.2 0 6-1.1 8-3l-3.7-2.9c-1.1.7-2.5 1.2-4.3 1.2-3.1 0-5.8-2.1-6.7-5l-3.7 2.8C3.5 19.9 7.4 23 12 23z"/>
                </svg>
            </button>
            <!-- Apple -->
            <button type="button" class="w-12 h-10 flex items-center justify-center border border-[#C49A9D] rounded-lg hover:bg-gray-50 transition cursor-pointer">
                <svg class="w-4 h-4 text-black" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M17.05 20.28c-.98.95-2.05.8-3.08.35-1.09-.46-2.09-.48-3.24 0-1.44.62-2.2.44-3.06-.35C2.79 15.25 3.51 7.59 9.05 7.31c1.35.07 2.29.74 3.08.8 1.18-.24 2.31-.93 3.57-.84 1.51.12 2.65.72 3.4 1.8-3.12 1.87-2.38 5.98.48 7.13-.57 1.5-1.31 2.99-2.53 4.08zM12.03 7.25c-.15-2.23 1.66-4.07 3.74-4.25.29 2.58-2.34 4.5-3.74 4.25z"/>
                </svg>
            </button>
        </div>

        <p class="text-center text-xs text-[#7A1E24] mt-6">
            Have account? <a href="{{ route('login') }}" class="font-semibold underline hover:text-[#581418]">Login</a>
        </p>

        <!-- Back Button -->
        <div class="mt-6">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-1 text-xs font-semibold text-[#7A1E24] hover:underline">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
                </svg>
                back
            </a>
        </div>

    </div>

    <script>
        function toggleRegisterPassword() {
            const input = document.getElementById('password');
            input.type = input.type === 'password' ? 'text' : 'password';
        }
    </script>

</body>
</html>