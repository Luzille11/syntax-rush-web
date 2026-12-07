<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>@yield('title', 'Admin Panel') - Syntax Rush</title>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@600;700&family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    
    <!-- Tailwind CSS via Vite -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Alpine.js untuk Tab & Toggle Edit di Halaman Settings -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        html, body {
            font-family: 'Inter', sans-serif;
            background-color: #FAF9F6;
            color: #1F1210;
            margin: 0;
            padding: 0;
            overflow: hidden;
            touch-action: pan-x pan-y;
        }
        .font-heading {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
        .font-brand {
            font-family: 'Fredoka', sans-serif;
        }

        /* Kunci Sidebar & Topbar dengan ukuran lebih ramping */
        #fixed-topbar {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            height: 52px;
            z-index: 50;
        }
        #fixed-sidebar {
            position: fixed;
            top: 52px;
            left: 0;
            bottom: 0;
            width: 190px;
            z-index: 40;
            overflow-y: auto;
        }
        #main-workspace {
            position: fixed;
            top: 52px;
            left: 190px;
            right: 0;
            bottom: 0;
            overflow-y: auto;
            overflow-x: auto;
        }

        /* Menebalkan shadow & border semua card di dalam konten */
        #main-workspace .bg-white.rounded-2xl,
        #main-workspace .bg-white.rounded-3xl,
        #main-workspace .bg-white.rounded-xl {
            border: 1px solid #E5E7EB !important;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.10), 0 2px 6px rgba(0, 0, 0, 0.06) !important;
        }
    </style>
    @stack('styles')
</head>
<body>

    <!-- TOP HEADER BAR (FIXED MUTLAK) -->
    <header id="fixed-topbar" class="bg-[#FAF7F2] border-b-2 border-[#7A1E24] flex items-center justify-between select-none">
        <!-- Brand Logo Area (Lebar tetap 190px sejajar sidebar) -->
        <div class="w-[190px] h-full flex items-center justify-center border-r-2 border-[#7A1E24] shrink-0 px-3">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center justify-center h-full">
                <img src="{{ asset('images/LogoSyntaxRush.png') }}" 
                     alt="Syntax Rush" 
                     class="h-9 w-auto object-contain"
                     onerror="this.style.display='none'; this.nextElementSibling.style.display='inline';">
                <span class="hidden font-brand text-xl font-bold tracking-wide">
                    <span class="text-[#7A1E24]">SYN</span><span class="text-[#1F1210]">TAX</span>
                    <span class="text-[#7A1E24] ml-0.5">RU</span><span class="text-[#1F1210]">SH</span>
                </span>
            </a>
        </div>
        
        <!-- Right Hamburger / Dropdown Menu -->
        <div class="flex-1 px-5 flex justify-end items-center">
            <div class="relative" id="adminHamburgerWrapper">
                <button type="button" onclick="toggleAdminMenu()" class="p-1.5 rounded-lg text-[#1F1210] hover:bg-[#EFE8DF] hover:text-[#7A1E24] transition focus:outline-none cursor-pointer">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>

                <!-- Dropdown Menu (Settings & Log Out) -->
                <div id="adminDropdown" class="hidden absolute right-0 top-10 w-48 bg-[#FAF7F2] border border-[#E6DDD2] rounded-xl shadow-[0_10px_28px_rgba(0,0,0,0.12)] py-2 z-50">
                    <!-- Menu Settings -->
                    <a href="{{ route('admin.settings') }}" class="flex items-center gap-3 px-4 py-2.5 text-xs font-semibold text-[#1F1210] hover:bg-[#EFE8DF] transition">
                        <svg class="w-4 h-4 text-[#1F1210]" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                        <span>Settings</span>
                    </a>

                    <!-- Menu Log Out (POST sesuai route('logout')) -->
                    <form action="{{ route('logout') }}" method="POST" class="m-0">
                        @csrf
                        <button type="submit" class="w-full flex items-center gap-3 px-4 py-2.5 text-xs font-semibold text-[#1F1210] hover:bg-[#EFE8DF] transition cursor-pointer text-left">
                            <svg class="w-4 h-4 text-[#1F1210]" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                            </svg>
                            <span>Log Out</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </header>

    <!-- LEFT SIDEBAR (FIXED MUTLAK) -->
    <aside id="fixed-sidebar" class="bg-[#FAF7F2] border-r-2 border-[#7A1E24] select-none">
        <nav class="flex flex-col text-center font-heading font-bold text-sm">
            <a href="{{ route('admin.dashboard') }}"
               class="py-3.5 transition {{ request()->routeIs('admin.dashboard') ? 'bg-[#B06C6F] text-[#1F1210]' : 'text-[#1F1210] hover:bg-[#EFE6DD]' }}">
                Dashboard
            </a>

            <!-- Menu Class Management (Fitur Guru & Pengelola) -->
            @if (Auth::check() && in_array(Auth::user()->role, ['Superadmin', 'Guru']))
            <a href="{{ route('admin.classes.index') }}"
               class="py-3.5 transition {{ request()->routeIs('admin.classes.*') ? 'bg-[#B06C6F] text-[#1F1210]' : 'text-[#1F1210] hover:bg-[#EFE6DD]' }}">
                Class Management
            </a>
            @endif

            <!-- Menu Question Bank dengan Submenu -->
            @php
                $isQuestionActive = request()->routeIs('admin.questions.*');
            @endphp
            <div>
                <button type="button" onclick="toggleSubmenu('qbSubmenu', 'qbArrow')"
                        class="w-full py-3.5 px-4 flex items-center justify-center gap-1.5 transition cursor-pointer {{ $isQuestionActive ? 'bg-[#B06C6F] text-[#1F1210]' : 'text-[#1F1210] hover:bg-[#EFE6DD]' }}">
                    <span>Question Bank</span>
                    <svg id="qbArrow" class="w-3.5 h-3.5 transition-transform {{ $isQuestionActive ? 'rotate-180' : '' }}" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                    </svg>
                </button>
                <!-- Submenu Pilihan Kategori Soal -->
                <div id="qbSubmenu" class="{{ $isQuestionActive ? 'flex' : 'hidden' }} flex-col bg-[#F3ECE4] border-y border-[#E2D5C8] text-xs font-semibold">
                    <a href="{{ route('admin.questions.spok') }}"
                       class="py-2.5 transition {{ request()->routeIs('admin.questions.spok') ? 'bg-[#7A1E24] text-white font-bold' : 'text-[#1F1210] hover:bg-[#E7DDD2]' }}">
                        Soal SPOK
                    </a>
                    <a href="{{ route('admin.questions.reading') }}"
                       class="py-2.5 transition {{ request()->routeIs('admin.questions.reading') ? 'bg-[#7A1E24] text-white font-bold' : 'text-[#1F1210] hover:bg-[#E7DDD2]' }}">
                        Soal Membaca
                    </a>
                    <a href="{{ route('admin.questions.essay') }}"
                       class="py-2.5 transition {{ request()->routeIs('admin.questions.essay') ? 'bg-[#7A1E24] text-white font-bold' : 'text-[#1F1210] hover:bg-[#E7DDD2]' }}">
                        Soal Menulis Essay
                    </a>
                </div>
            </div>

            <a href="{{ route('admin.control') }}"
               class="py-3.5 transition {{ request()->routeIs('admin.control') ? 'bg-[#B06C6F] text-[#1F1210]' : 'text-[#1F1210] hover:bg-[#EFE6DD]' }}">
                Control
            </a>
            <a href="{{ route('admin.cms') }}"
               class="py-3.5 transition {{ request()->routeIs('admin.cms') ? 'bg-[#B06C6F] text-[#1F1210]' : 'text-[#1F1210] hover:bg-[#EFE6DD]' }}">
                Learning CMS
            </a>

            <!-- Menu User Management dengan Submenu -->
            @php
                $isUserMgmtActive = request()->routeIs('admin.users.*');
            @endphp
            <div>
                <button type="button" onclick="toggleSubmenu('umSubmenu', 'umArrow')"
                        class="w-full py-3.5 px-4 flex items-center justify-center gap-1.5 transition cursor-pointer {{ $isUserMgmtActive ? 'bg-[#B06C6F] text-[#1F1210]' : 'text-[#1F1210] hover:bg-[#EFE6DD]' }}">
                    <span>User Management</span>
                    <svg id="umArrow" class="w-3.5 h-3.5 transition-transform {{ $isUserMgmtActive ? 'rotate-180' : '' }}" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                    </svg>
                </button>

                <!-- Submenu Pilihan Pengguna / Admin (Dibatasi sesuai Role) -->
                <div id="umSubmenu" class="{{ $isUserMgmtActive ? 'flex' : 'hidden' }} flex-col bg-[#F3ECE4] border-y border-[#E2D5C8] text-xs font-semibold">
                    <a href="{{ route('admin.users.players') }}"
                       class="py-2.5 transition {{ request()->routeIs('admin.users.players') ? 'bg-[#7A1E24] text-white font-bold' : 'text-[#1F1210] hover:bg-[#E7DDD2]' }}">
                        User / Pemain
                    </a>

                    @if (Auth::check() && in_array(Auth::user()->role, ['Superadmin', 'Admin']))
                    <a href="{{ route('admin.users.admins') }}"
                       class="py-2.5 transition {{ request()->routeIs('admin.users.admins') ? 'bg-[#7A1E24] text-white font-bold' : 'text-[#1F1210] hover:bg-[#E7DDD2]' }}">
                        Admin / Pengelola
                    </a>
                    @endif
                </div>
            </div>
        </nav>
    </aside>

    <!-- PAGE CONTENT -->
    <main id="main-workspace" class="p-5 md:p-6 bg-[#FAF9F6]">
        @yield('content')
    </main>

    <script>
        function toggleAdminMenu() {
            document.getElementById('adminDropdown').classList.toggle('hidden');
        }

        // Otomatis menutup dropdown hamburger jika mengklik area luar
        document.addEventListener('click', function (event) {
            const wrapper = document.getElementById('adminHamburgerWrapper');
            const dropdown = document.getElementById('adminDropdown');
            if (wrapper && dropdown && !wrapper.contains(event.target)) {
                dropdown.classList.add('hidden');
            }
        });

        // Mencegah zoom keyboard (Ctrl + / Ctrl - / Ctrl 0) & Ctrl + Scroll Mouse
        document.addEventListener('keydown', function (e) {
            if ((e.ctrlKey || e.metaKey) && (e.key === '+' || e.key === '-' || e.key === '=' || e.key === '0')) {
                e.preventDefault();
            }
        });
        document.addEventListener('wheel', function (e) {
            if (e.ctrlKey || e.metaKey) {
                e.preventDefault();
            }
        }, { passive: false });

        function toggleSubmenu(menuId, arrowId) {
            document.getElementById(menuId).classList.toggle('hidden');
            document.getElementById(menuId).classList.toggle('flex');
            document.getElementById(arrowId).classList.toggle('rotate-180');
        }

        // 1. Paksa reload jika Chrome mengambil halaman dari Back-Forward Cache (BFCache)
        window.addEventListener('pageshow', function (event) {
            if (event.persisted || (window.performance && window.performance.navigation.type === 2)) {
                window.location.reload();
            }
        });

        // 2. Kunci riwayat navigasi browser di halaman admin agar tombol Back tidak mundur ke login
        history.pushState(null, null, location.href);
        window.addEventListener('popstate', function () {
            history.go(1);
        });
    </script>
    @stack('scripts')
</body>
</html>