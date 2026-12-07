<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Syntax Rush - Aplikasi Media Pembelajaran Interaktif</title>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@600;700&family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    
    <!-- Tailwind CSS via Vite -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #FFFFFF;
            color: #2B1B17;
        }
        .font-heading {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
        .font-brand {
            font-family: 'Fredoka', sans-serif;
        }
    </style>
</head>
<body class="antialiased">

    <!-- 1. NAVBAR -->
    <header class="sticky top-0 z-50 bg-[#FAF7F2] border-b border-[#EFE6DD]">
        <div class="max-w-6xl mx-auto px-6 h-16 flex items-center justify-between">
            <!-- Brand Text -->
            <a href="{{ route('home') }}" class="font-brand text-xl font-bold tracking-wide">
                <span class="text-[#7A1E24]">SYN</span><span class="text-[#2B1B17]">TAX</span>
                <span class="text-[#7A1E24] ml-0.5">RU</span><span class="text-[#2B1B17]">SH</span>
            </a>

            <!-- Navigation Links -->
            <nav class="hidden md:flex items-center gap-8 text-xs font-semibold">
                <a href="#hero" class="text-[#7A1E24] border-b-2 border-[#7A1E24] pb-0.5">Home</a>
                <a href="#about" class="text-[#2B1B17] hover:text-[#7A1E24] transition">Tentang</a>
                <a href="#contact" class="text-[#2B1B17] hover:text-[#7A1E24] transition">Kontak</a>
            </nav>

            <!-- Auth Buttons -->
            <div class="flex items-center gap-2.5">
                @auth
                    <a href="{{ route('admin.dashboard') }}"
                       class="px-5 py-1.5 bg-[#7A1E24] hover:bg-[#61161B] text-white text-xs font-semibold rounded-md transition">
                        Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}"
                       class="px-5 py-1.5 bg-[#7A1E24] hover:bg-[#61161B] text-white text-xs font-semibold rounded-md transition">
                        Login
                    </a>
                    <a href="{{ route('register') }}"
                       class="px-5 py-1.5 bg-white hover:bg-[#FAF7F2] text-[#7A1E24] border border-[#7A1E24] text-xs font-semibold rounded-md transition">
                        Register
                    </a>
                @endauth
            </div>
        </div>
    </header>

    <!-- 2. HERO BANNER (CAROUSEL) -->
    <section id="hero" class="relative bg-[#7A1E24] text-white overflow-hidden">
        <div class="max-w-6xl mx-auto px-6 py-16 md:py-20 relative flex items-center justify-center">
            
            <!-- Left Arrow -->
            <button type="button" onclick="prevSlide()" aria-label="Previous"
                    class="absolute left-4 md:left-8 p-2 text-white/70 hover:text-white transition cursor-pointer">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
                </svg>
            </button>

            <!-- Slide 1 -->
            <div id="slide-1" class="flex flex-col md:flex-row items-center justify-center gap-8 md:gap-12 text-center md:text-left">
                <!-- Maskot Gurita Putih -->
                <div class="w-44 h-44 md:w-52 md:h-52 flex items-center justify-center">
                    <img src="{{ asset('images/LogoAbu.png') }}" alt="Maskot Syntax Rush"
                         class="w-full h-full object-contain brightness-0 invert">
                </div>

                <!-- Teks Utama -->
                <div class="font-brand text-4xl sm:text-5xl md:text-6xl font-bold tracking-wider">
                    <span class="text-white/90">SY</span><span class="text-[#1F1210]">N</span><span class="text-white/90">TAX</span>
                    <span class="ml-2 text-[#1F1210]">RU</span><span class="text-white/90">S</span><span class="text-[#1F1210]">H</span>
                </div>
            </div>

            <!-- Slide 2 (Opsional saat panah diklik) -->
            <div id="slide-2" class="hidden flex-col items-center text-center max-w-2xl py-6">
                <span class="px-3 py-1 rounded-full bg-white/15 text-xs font-semibold tracking-wide mb-3">GAMIFIKASI BAHASA INDONESIA</span>
                <h1 class="font-heading text-3xl md:text-4xl font-extrabold mb-3">Kuasai Struktur SPOK & Literasi dengan Seru!</h1>
                <p class="text-sm text-white/85">Raih XP, pertahankan Syntax Streak harianmu, dan naik ke puncak papan peringkat.</p>
            </div>

            <!-- Right Arrow -->
            <button type="button" onclick="nextSlide()" aria-label="Next"
                    class="absolute right-4 md:right-8 p-2 text-white/70 hover:text-white transition cursor-pointer">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                </svg>
            </button>
        </div>
    </section>

    <!-- 3. ABOUT & KEUNGGULAN KAMI -->
    <section id="about" class="max-w-5xl mx-auto px-6 py-16">
        
        <!-- Apa itu SYNTAX RUSH ? -->
        <div class="grid grid-cols-1 md:grid-cols-12 gap-8 items-center mb-14">
            <div class="md:col-span-7">
                <h2 class="font-heading text-xl md:text-2xl font-extrabold text-[#2B1B17] mb-3">
                    Apa itu <span class="text-[#7A1E24]">SYNTAX</span> RUSH ?
                </h2>
                <p class="text-xs md:text-[13px] leading-relaxed text-[#4A3B38] text-justify">
                    <strong class="text-[#7A1E24]">Syntax Rush</strong> adalah aplikasi media pembelajaran interaktif berbasis gamifikasi yang dirancang khusus untuk meningkatkan minat baca dan kemampuan literasi Bahasa Indonesia siswa maupun masyarakat secara menyenangkan dan efektif. Melalui pendekatan yang memadukan keterampilan membaca, menulis, memperkaya kosakata, hingga menyusun kalimat secara interaktif, pengguna dapat belajar dengan keterlibatan tinggi lewat tantangan ringkas dan kuis waktu. Pengalaman belajar makin memotivasi berkat adanya fitur streak harian, sistem poin, lencana prestasi, dan papan peringkat. Selain hadir dalam bentuk aplikasi mobile untuk siswa, platform ini dilengkapi panel web bagi guru untuk memantau perkembangan literasi siswa secara berkala.
                </p>
            </div>

            <!-- Kartu Logo Maskot di Kanan -->
            <div class="md:col-span-5">
                <div class="bg-white border border-gray-100 rounded-2xl shadow-[0_8px_30px_rgba(0,0,0,0.06)] p-8 flex items-center justify-center h-44">
                    <img src="{{ asset('images/LogoGurita.png') }}" alt="Logo Syntax Rush" class="h-56 object-contain">
                </div>
            </div>
        </div>

        <!-- Keunggulan Kami -->
        <div>
            <h3 class="font-heading text-lg md:text-xl font-extrabold text-[#2B1B17] mb-6">
                Keunggulan Kami
            </h3>

            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 md:gap-5">
                <!-- Card 1: Putih -->
                <div class="bg-white border border-gray-100 rounded-2xl shadow-[0_6px_24px_rgba(0,0,0,0.06)] p-6 flex flex-col items-center justify-center text-center hover:-translate-y-1 transition">
                    <div class="w-14 h-14 mb-4 flex items-center justify-center">
                        <!-- Icon Buku -->
                        <svg class="w-12 h-12 text-[#2B1B17]" viewBox="0 0 48 48" fill="none">
                            <path d="M6 10C12 10 18 12 24 15C30 12 36 10 42 10V36C36 36 30 38 24 41C18 38 12 36 6 36V10Z" fill="#FFF7ED" stroke="#2B1B17" stroke-width="2.5" stroke-linejoin="round"/>
                            <path d="M24 15V41" stroke="#2B1B17" stroke-width="2.5"/>
                            <path d="M11 18H19M11 24H19M11 30H17M29 18H37M29 24H37M29 30H35" stroke="#F59E0B" stroke-width="2.2" stroke-linecap="round"/>
                            <path d="M14 8V15L16.5 13L19 15V8" fill="#DC2626"/>
                        </svg>
                    </div>
                    <h4 class="font-heading text-sm font-bold text-[#2B1B17] leading-snug">
                        Meningkatkan<br>Literasi
                    </h4>
                </div>

                <!-- Card 2: Marun -->
                <div class="bg-[#7A1E24] rounded-2xl shadow-[0_6px_24px_rgba(122,30,36,0.25)] p-6 flex flex-col items-center justify-center text-center text-white hover:-translate-y-1 transition">
                    <div class="w-14 h-14 mb-4 flex items-center justify-center">
                        <!-- Icon Api Streak -->
                        <svg class="w-12 h-12" viewBox="0 0 48 48" fill="none">
                            <path d="M25 6C25 6 37 15 37 27C37 34.732 30.732 41 23 41C15.268 41 11 35.5 11 28.5C11 23 14.5 18.5 17 16.5C16.5 20 18.5 22 20.5 22C19.5 16.5 22 10.5 25 6Z" fill="#F97316"/>
                            <path d="M24 19C24 19 31 24 31 30.5C31 35.194 27.418 39 23 39C18.582 39 16 35.5 16 31.5C16 28.5 18 26 19.5 25C19.2 27 20.3 28 21.5 28C21 25 22.3 21.5 24 19Z" fill="#FACC15"/>
                        </svg>
                    </div>
                    <h4 class="font-heading text-sm font-bold leading-snug">
                        Syntax Streak
                    </h4>
                </div>

                <!-- Card 3: Putih -->
                <div class="bg-white border border-gray-100 rounded-2xl shadow-[0_6px_24px_rgba(0,0,0,0.06)] p-6 flex flex-col items-center justify-center text-center hover:-translate-y-1 transition">
                    <div class="w-14 h-14 mb-4 flex items-center justify-center">
                        <!-- Icon Puzzle SPOK -->
                        <svg class="w-12 h-12" viewBox="0 0 48 48" fill="none">
                            <rect x="8" y="8" width="14" height="14" rx="3" fill="#3B82F6" stroke="#1E293B" stroke-width="2"/>
                            <rect x="26" y="8" width="14" height="14" rx="3" fill="#22C55E" stroke="#1E293B" stroke-width="2"/>
                            <rect x="8" y="26" width="14" height="14" rx="3" fill="#FACC15" stroke="#1E293B" stroke-width="2"/>
                            <rect x="26" y="26" width="14" height="14" rx="3" fill="#EF4444" stroke="#1E293B" stroke-width="2"/>
                        </svg>
                    </div>
                    <h4 class="font-heading text-sm font-bold text-[#2B1B17] leading-snug">
                        Belajar SPOK
                    </h4>
                </div>

                <!-- Card 4: Marun -->
                <div class="bg-[#7A1E24] rounded-2xl shadow-[0_6px_24px_rgba(122,30,36,0.25)] p-6 flex flex-col items-center justify-center text-center text-white hover:-translate-y-1 transition">
                    <div class="w-14 h-14 mb-4 flex items-center justify-center">
                        <!-- Icon Medali Leaderboard -->
                        <svg class="w-12 h-12" viewBox="0 0 48 48" fill="none">
                            <path d="M17 28L13 42L24 37L35 42L31 28" fill="#F97316"/>
                            <circle cx="24" cy="20" r="12" fill="#FACC15" stroke="#FEF08A" stroke-width="2"/>
                            <path d="M24 13L26.2 17.5L31 18.2L27.5 21.6L28.3 26.4L24 24.1L19.7 26.4L20.5 21.6L17 18.2L21.8 17.5L24 13Z" fill="white"/>
                        </svg>
                    </div>
                    <h4 class="font-heading text-sm font-bold leading-snug">
                        Sistem<br>Leaderboard
                    </h4>
                </div>
            </div>
        </div>

    </section>

    <!-- 4. DOWNLOAD BANNER SECTION -->
    <section class="bg-[#7A1E24] pt-12 pb-0 px-4">
        <div class="max-w-4xl mx-auto text-center">
            <h2 class="font-heading text-2xl md:text-3xl font-extrabold text-white leading-snug mb-8">
                Ayo Download di<br>Play Store !!
            </h2>

            <!-- Kartu Putih Mockup Aplikasi -->
            <div class="bg-white rounded-t-3xl shadow-xl px-6 py-10 md:px-12 md:py-12 grid grid-cols-1 md:grid-cols-12 gap-8 items-center text-left">
                
                <!-- 2 Gambar Mockup HP Berbeda (Kiri & Kanan) -->
                <div class="md:col-span-6 flex justify-center items-center py-2">
                    <div class="relative flex items-center justify-center">
                        <!-- Gambar HP Kiri -->
                        <img src="{{ asset('images/mockup1.png') }}" alt="Tampilan Login Aplikasi"
                             class="w-36 sm:w-40 h-auto object-contain -rotate-6 z-10 drop-shadow-lg transition hover:scale-105">
                        
                        <!-- Gambar HP Kanan -->
                        <img src="{{ asset('images/mockup2.png') }}" alt="Tampilan Gameplay SPOK"
                             class="w-36 sm:w-40 h-auto object-contain rotate-6 -ml-6 mt-5 drop-shadow-lg transition hover:scale-105">
                    </div>
                </div>

                <!-- Teks Ajakan & Tombol Store -->
                <div class="md:col-span-6 space-y-4">
                    <h3 class="font-heading text-lg md:text-xl font-extrabold text-[#7A1E24]">
                        Mulai Belajar Sekarang!
                    </h3>
                    <p class="text-xs md:text-[13px] text-[#4A3B38] leading-relaxed">
                        Tersedia gratis untuk mendukung proses belajar mandiri siswa, maupun masyarakat umum yang ingin memantapkan kemampuan Bahasa Indonesia yang baik dan benar.
                    </p>

                    <!-- Store Badges -->
                    <div class="flex flex-col sm:flex-row md:flex-col items-start gap-2.5 pt-2">
                        <!-- Google Play -->
                        <a href="#" class="inline-flex items-center gap-3 bg-black hover:bg-gray-900 text-white px-4 py-2 rounded-lg w-44 transition">
                            <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24">
                                <path fill="#4285F4" d="M3.6 2.4c-.3.3-.6.8-.6 1.5v16.2c0 .7.3 1.2.6 1.5l.1.1 9.1-9.1v-.2L3.7 2.3l-.1.1z"/>
                                <path fill="#34A853" d="M15.8 15.5l-3-3v-.2l3-3 .1.1 3.6 2c1 .6 1 1.5 0 2.1l-3.6 2-.1 0z"/>
                                <path fill="#FBBC05" d="M15.9 15.4L12.8 12.3 3.6 21.5c.3.4.9.4 1.6 0l10.7-6.1z"/>
                                <path fill="#EA4335" d="M15.9 8.6L5.2 2.5c-.7-.4-1.3-.4-1.6 0l9.2 9.2 3.1-3.1z"/>
                            </svg>
                            <div class="leading-tight">
                                <span class="block text-[9px] uppercase tracking-wider text-gray-300">Get it on</span>
                                <span class="block text-sm font-semibold">Google Play</span>
                            </div>
                        </a>

                        <!-- App Store -->
                        <a href="#" class="inline-flex items-center gap-3 bg-black hover:bg-gray-900 text-white px-4 py-2 rounded-lg w-44 transition">
                            <svg class="w-5 h-5 shrink-0 fill-current" viewBox="0 0 24 24">
                                <path d="M17.05 20.28c-.98.95-2.05.8-3.08.35-1.09-.46-2.09-.48-3.24 0-1.44.62-2.2.44-3.06-.35C2.79 15.25 3.51 7.59 9.05 7.31c1.35.07 2.29.74 3.08.8 1.18-.24 2.31-.93 3.57-.84 1.51.12 2.65.72 3.4 1.8-3.12 1.87-2.38 5.98.48 7.13-.57 1.5-1.31 2.99-2.53 4.08zM12.03 7.25c-.15-2.23 1.66-4.07 3.74-4.25.29 2.58-2.34 4.5-3.74 4.25z"/>
                            </svg>
                            <div class="leading-tight">
                                <span class="block text-[9px] text-gray-300">Download on the</span>
                                <span class="block text-sm font-semibold">App Store</span>
                            </div>
                        </a>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- 5. KONTAK PENGEMBANG -->
    <section id="contact" class="py-16 px-4 bg-white">
        <div class="max-w-lg mx-auto">
            <h2 class="font-heading text-lg md:text-xl font-extrabold text-center text-[#7A1E24] mb-6">
                Kontak Pengembang
            </h2>

            <div class="bg-white border border-gray-200 rounded-2xl shadow-[0_6px_24px_rgba(0,0,0,0.04)] p-6 sm:p-8">
                <form onsubmit="event.preventDefault(); alert('Terima kasih! Masukan Anda telah terkirim.');" class="space-y-4">
                    
                    <!-- Nama Lengkap -->
                    <div>
                        <label for="nama" class="block text-[11px] font-semibold text-[#7A1E24] mb-1">Nama Lengkap</label>
                        <input type="text" id="nama" required
                               placeholder="Masukkan Nama Kamu"
                               class="w-full px-3.5 py-2 text-xs text-gray-800 placeholder-[#C49A9D] border border-[#C49A9D] rounded-lg focus:outline-none focus:border-[#7A1E24] transition">
                    </div>

                    <!-- Email -->
                    <div>
                        <label for="contact_email" class="block text-[11px] font-semibold text-[#7A1E24] mb-1">Email</label>
                        <input type="email" id="contact_email" required
                               placeholder="ariefnurcahyo@gmail.com"
                               class="w-full px-3.5 py-2 text-xs text-gray-800 placeholder-[#C49A9D] border border-[#C49A9D] rounded-lg focus:outline-none focus:border-[#7A1E24] transition">
                    </div>

                    <!-- Pesan atau Kritik -->
                    <div>
                        <label for="pesan" class="block text-[11px] font-semibold text-[#7A1E24] mb-1">Pesan atau Kritik</label>
                        <textarea id="pesan" rows="4" required
                                  placeholder="Kirimkan Pesan atau Kritik"
                                  class="w-full px-3.5 py-2 text-xs text-gray-800 placeholder-[#C49A9D] border border-[#C49A9D] rounded-lg focus:outline-none focus:border-[#7A1E24] transition resize-none"></textarea>
                    </div>

                    <!-- Tombol Kirim -->
                    <div class="pt-1">
                        <button type="submit"
                                class="w-full py-2.5 bg-[#7A1E24] hover:bg-[#61161B] text-white text-xs font-semibold rounded-lg transition cursor-pointer">
                            Kirim Masukkan
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </section>

    <!-- FOOTER GARIS TIPIS -->
    <footer class="border-t border-gray-200 py-5 text-center text-xs text-gray-500">
        &copy; {{ date('Y') }} Syntax Rush. All rights reserved.
    </footer>

    <!-- Script Sederhana untuk Carousel Hero -->
    <script>
        let currentSlide = 1;
        function showSlide(n) {
            const s1 = document.getElementById('slide-1');
            const s2 = document.getElementById('slide-2');
            if (n === 1) {
                s1.classList.remove('hidden');
                s1.classList.add('flex');
                s2.classList.add('hidden');
                s2.classList.remove('flex');
            } else {
                s1.classList.add('hidden');
                s1.classList.remove('flex');
                s2.classList.remove('hidden');
                s2.classList.add('flex');
            }
        }
        function nextSlide() {
            currentSlide = currentSlide === 1 ? 2 : 1;
            showSlide(currentSlide);
        }
        function prevSlide() {
            currentSlide = currentSlide === 1 ? 2 : 1;
            showSlide(currentSlide);
        }
    </script>

</body>
</html>