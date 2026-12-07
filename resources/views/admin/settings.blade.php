@extends('layouts.admin')

@section('content')
<div class="p-6 md:p-8" x-data="{ activeTab: 'profile', isEditing: false }">
    <!-- Judul SETTINGS -->
    <h1 class="text-2xl md:text-3xl font-black tracking-wide text-[#230C0D] mb-6">
        S<span class="text-[#7A1C24]">ETTINGS</span>
    </h1>

    @if(session('success'))
        <div class="mb-4 px-4 py-3 rounded-xl bg-green-50 border border-green-300 text-green-800 text-sm font-semibold">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="mb-4 px-4 py-3 rounded-xl bg-red-50 border border-red-300 text-red-800 text-sm font-semibold">
            {{ $errors->first() }}
        </div>
    @endif

    <!-- Container Utama Krem -->
    <div class="bg-[#FFF8F0] rounded-2xl border border-[#7A1C24]/15 shadow-md overflow-hidden flex flex-col md:flex-row min-h-[480px]">
        
        <!-- Sub-Sidebar Kiri (Profile, Password, General, Notifications) -->
        <div class="w-full md:w-56 bg-[#FFF8F0] border-b md:border-b-0 md:border-r border-[#7A1C24]/20 pt-6 md:pt-20 flex flex-row md:flex-col">
            <button type="button" @click="activeTab = 'profile'"
                :class="activeTab === 'profile' ? 'bg-[#B06B70] text-[#230C0D] font-bold' : 'text-gray-700 hover:bg-[#7A1C24]/10'"
                class="flex-1 md:flex-none text-center py-2.5 px-4 text-sm border-b border-[#7A1C24]/25 transition">
                Profile
            </button>
            <button type="button" @click="activeTab = 'password'"
                :class="activeTab === 'password' ? 'bg-[#B06B70] text-[#230C0D] font-bold' : 'text-gray-700 hover:bg-[#7A1C24]/10'"
                class="flex-1 md:flex-none text-center py-2.5 px-4 text-sm border-b border-[#7A1C24]/25 transition">
                Password
            </button>
            <button type="button" @click="activeTab = 'general'"
                :class="activeTab === 'general' ? 'bg-[#B06B70] text-[#230C0D] font-bold' : 'text-gray-700 hover:bg-[#7A1C24]/10'"
                class="flex-1 md:flex-none text-center py-2.5 px-4 text-sm border-b border-[#7A1C24]/25 transition">
                General
            </button>
            <button type="button" @click="activeTab = 'notifications'"
                :class="activeTab === 'notifications' ? 'bg-[#B06B70] text-[#230C0D] font-bold' : 'text-gray-700 hover:bg-[#7A1C24]/10'"
                class="flex-1 md:flex-none text-center py-2.5 px-4 text-sm border-b border-[#7A1C24]/25 transition">
                Notifications
            </button>
        </div>

        <!-- Konten Tab Profile (Sesuai Mockup) -->
        <div x-show="activeTab === 'profile'" class="flex-1 p-6 md:p-10 flex flex-col lg:flex-row items-center justify-center gap-8">
            
            <!-- Kartu Tengah: Avatar Inisial + Role + Tombol EDIT -->
            <div class="w-56 bg-[#FFF8F0] rounded-2xl border border-black/10 shadow-md p-6 flex flex-col items-center">
                <div class="w-28 h-28 rounded-full bg-[#2B2B2B] flex items-center justify-center text-white text-3xl font-bold shadow">
                    {{ strtoupper(substr($user->nama_lengkap ?? 'M', 0, 1)) }}
                </div>
                <span class="mt-3 text-xs font-semibold text-[#7A1C24]">
                    {{ $user->role ?? 'Guru' }}
                </span>
                <button type="button" @click="isEditing = true"
                    class="mt-2 px-7 py-1.5 rounded-full bg-[#7A1C24] hover:bg-[#5E141B] text-white text-xs font-extrabold tracking-wider shadow transition">
                    EDIT
                </button>
            </div>

            <!-- Kartu Kanan: Form Detail Profil -->
            <form action="{{ route('admin.settings.profile') }}" method="POST"
                class="w-full max-w-md bg-[#FFF8F0] rounded-2xl border border-black/10 shadow-md p-6 space-y-4">
                @csrf

                <!-- NAMA LENGKAP -->
                <div>
                    <label class="block text-xs font-extrabold tracking-wide text-[#230C0D] mb-1">
                        N<span class="text-[#7A1C24]">AMA</span> L<span class="text-[#7A1C24]">ENGKAP</span>
                    </label>
                    <input type="text" name="nama_lengkap" value="{{ old('nama_lengkap', $user->nama_lengkap) }}"
                        :readonly="!isEditing"
                        :class="isEditing ? 'bg-white border-[#7A1C24]' : 'bg-white/90 border-gray-300 text-gray-600'"
                        class="w-full px-4 py-2 text-xs font-semibold rounded-xl border shadow-sm focus:outline-none">
                </div>

                <!-- USERNAME & UMUR -->
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-extrabold tracking-wide text-[#230C0D] mb-1">
                            U<span class="text-[#7A1C24]">SERNAME</span>
                        </label>
                        <input type="text" name="username" value="{{ old('username', $user->username) }}"
                            :readonly="!isEditing"
                            :class="isEditing ? 'bg-white border-[#7A1C24]' : 'bg-white/90 border-gray-300 text-gray-600'"
                            class="w-full px-4 py-2 text-xs font-semibold rounded-xl border shadow-sm focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-extrabold tracking-wide text-[#230C0D] mb-1">
                            U<span class="text-[#7A1C24]">MUR</span>
                        </label>
                        <input type="number" name="umur" value="{{ old('umur', $user->umur ?? 22) }}"
                            :readonly="!isEditing"
                            :class="isEditing ? 'bg-white border-[#7A1C24]' : 'bg-white/90 border-gray-300 text-gray-600'"
                            class="w-full px-4 py-2 text-xs font-semibold rounded-xl border shadow-sm focus:outline-none">
                    </div>
                </div>

                <!-- NO TLP -->
                <div>
                    <label class="block text-xs font-extrabold tracking-wide text-[#230C0D] mb-1">
                        N<span class="text-[#7A1C24]">O TLP</span>
                    </label>
                    <input type="text" name="no_telepon" value="{{ old('no_telepon', $user->no_telepon) }}"
                        :readonly="!isEditing"
                        :class="isEditing ? 'bg-white border-[#7A1C24]' : 'bg-white/90 border-gray-300 text-gray-600'"
                        class="w-full px-4 py-2 text-xs font-semibold rounded-xl border shadow-sm focus:outline-none">
                </div>

                <!-- E-MAIL -->
                <div>
                    <label class="block text-xs font-extrabold tracking-wide text-[#230C0D] mb-1">
                        E<span class="text-[#7A1C24]">-MAIL</span>
                    </label>
                    <input type="email" name="email" value="{{ old('email', $user->email) }}"
                        :readonly="!isEditing"
                        :class="isEditing ? 'bg-white border-[#7A1C24]' : 'bg-white/90 border-gray-300 text-gray-600'"
                        class="w-full px-4 py-2 text-xs font-semibold rounded-xl border shadow-sm focus:outline-none">
                </div>

                <!-- Tombol CANCEL & SELESAI -->
                <div class="pt-2 flex items-center justify-end gap-3">
                    <button type="button" @click="isEditing = false"
                        class="px-5 py-1.5 rounded-lg bg-white border border-[#7A1C24] text-[#7A1C24] text-xs font-extrabold tracking-wide hover:bg-[#7A1C24]/5 transition">
                        CANCEL
                    </button>
                    <button type="submit"
                        class="px-6 py-1.5 rounded-lg bg-[#7A1C24] hover:bg-[#5E141B] text-white text-xs font-extrabold tracking-wide shadow transition">
                        SELESAI
                    </button>
                </div>
            </form>
        </div>

        <!-- Tab Password -->
        <div x-show="activeTab === 'password'" style="display: none;" class="flex-1 p-6 md:p-10 flex items-center justify-center">
            <form action="{{ route('admin.settings.password') }}" method="POST"
                class="w-full max-w-md bg-white rounded-2xl border border-black/10 shadow-md p-6 space-y-4">
                @csrf
                <h2 class="text-base font-extrabold text-[#7A1C24]">Ubah Kata Sandi</h2>
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Kata Sandi Lama</label>
                    <input type="password" name="current_password" required class="w-full px-4 py-2 text-xs rounded-xl border border-gray-300">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Kata Sandi Baru</label>
                    <input type="password" name="new_password" required class="w-full px-4 py-2 text-xs rounded-xl border border-gray-300">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Konfirmasi Kata Sandi Baru</label>
                    <input type="password" name="new_password_confirmation" required class="w-full px-4 py-2 text-xs rounded-xl border border-gray-300">
                </div>
                <div class="flex justify-end">
                    <button type="submit" class="px-6 py-2 rounded-lg bg-[#7A1C24] text-white text-xs font-extrabold">
                        SIMPAN SANDI
                    </button>
                </div>
            </form>
        </div>

        <!-- Tab General -->
        <div x-show="activeTab === 'general'" style="display: none;" class="flex-1 p-6 md:p-10">
            <div class="max-w-lg bg-white rounded-2xl border border-black/10 shadow-sm p-6 space-y-3">
                <h2 class="text-base font-extrabold text-[#7A1C24]">Pengaturan Umum</h2>
                <p class="text-xs text-gray-600">Nama Aplikasi: <strong>Syntax Rush — Media Pembelajaran Bahasa Indonesia SD</strong></p>
                <p class="text-xs text-gray-600">Tahun Ajaran Aktif: <strong>2026 / 2027</strong></p>
            </div>
        </div>

        <!-- Tab Notifications -->
        <div x-show="activeTab === 'notifications'" style="display: none;" class="flex-1 p-6 md:p-10">
            <div class="max-w-lg bg-white rounded-2xl border border-black/10 shadow-sm p-6 space-y-3">
                <h2 class="text-base font-extrabold text-[#7A1C24]">Preferensi Notifikasi</h2>
                <label class="flex items-center justify-between text-xs font-semibold text-gray-700">
                    <span>Notifikasi saat siswa baru bergabung ke kelas</span>
                    <input type="checkbox" checked class="accent-[#7A1C24] w-4 h-4">
                </label>
                <label class="flex items-center justify-between text-xs font-semibold text-gray-700">
                    <span>Notifikasi laporan kendala akun siswa</span>
                    <input type="checkbox" checked class="accent-[#7A1C24] w-4 h-4">
                </label>
            </div>
        </div>

    </div>
</div>
@endsection