@extends('layouts.admin')

@section('title', 'Manajemen Admin / Pengelola')

@section('content')
<div class="w-full space-y-6">

    <!-- Notifikasi Sukses / Error -->
    @if (session('success'))
    <div class="px-4 py-3 bg-emerald-50 border border-emerald-300 text-emerald-800 text-xs font-semibold rounded-xl flex items-center justify-between">
        <span>{{ session('success') }}</span>
        <button type="button" onclick="this.parentElement.remove()" class="text-emerald-700 font-bold cursor-pointer">&times;</button>
    </div>
    @endif

    @if ($errors->any())
    <div class="px-4 py-3 bg-red-50 border border-red-300 text-red-800 text-xs font-semibold rounded-xl">
        {{ $errors->first() }}
    </div>
    @endif

    <!-- Header Judul & Search Bar -->
    <div class="flex flex-col sm:flex-row items-center gap-4">
        <div class="shrink-0">
            <h1 class="font-heading text-base font-extrabold text-[#7A1E24]">Manajemen Admin / Pengelola</h1>
        </div>

        <form action="{{ route('admin.users.admins') }}" method="GET" class="relative flex-1 w-full">
            <span class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-gray-400">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 11a6 6 0 11-12 0 6 6 0 0112 0z"/>
                </svg>
            </span>
            <input type="text" name="search" value="{{ $search ?? '' }}"
                   placeholder="Cari nama admin, guru, NIP, atau email (tekan Enter)..."
                   class="w-full pl-11 pr-4 py-2.5 text-xs bg-white border border-gray-300 rounded-full shadow-sm focus:outline-none focus:border-[#7A1E24]">
        </form>

        <!-- Tombol CREATE hanya untuk Superadmin -->
        @if (Auth::user()->role === 'Superadmin')
        <button type="button" onclick="openCreateAdminModal()"
                class="px-7 py-2.5 bg-[#7A1E24] hover:bg-[#61161B] text-white text-xs font-bold rounded-full shadow-md transition cursor-pointer shrink-0">
            CREATE
        </button>
        @endif
    </div>

    <!-- Table Card -->
    <div class="w-full bg-white border border-gray-200 rounded-2xl shadow-[0_8px_25px_rgba(0,0,0,0.08)] overflow-x-auto">
        <table id="adminTable" class="w-full text-center border-collapse">
            <thead>
                <tr class="border-b border-gray-200 text-[11px] font-bold text-gray-400 uppercase tracking-wider bg-gray-50/50">
                    <th class="py-4 px-3">NO</th>
                    <th class="py-4 px-3 text-left pl-6">NAMA PENGELOLA</th>
                    <th class="py-4 px-3">EMAIL</th>
                    <th class="py-4 px-3">PASSWORD</th>
                    <th class="py-4 px-3">NIP</th>
                    <th class="py-4 px-3">ROLE</th>
                    <th class="py-4 px-3">STATUS</th>
                    <th class="py-4 px-3">ACTION</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 text-xs font-medium text-[#1F1210]">
                @forelse ($admins as $index => $adm)
                @php
                    $no = ($admins->currentPage() - 1) * $admins->perPage() + $index + 1;
                    $isActive = $adm->account_status === 'Aktif';
                    $canManageTarget = Auth::user()->role === 'Superadmin'
                        || (Auth::user()->role === 'Admin' && in_array($adm->role, ['Admin', 'Guru']));
                @endphp
                <tr class="hover:bg-[#FAF7F2]/70 transition">
                    <td class="py-3.5 px-3 font-bold">{{ $no }}</td>
                    <td class="py-3.5 px-3">
                        <div class="flex items-center gap-3 pl-3">
                            <div class="w-8 h-8 rounded-full bg-[#7A1E24] text-white flex items-center justify-center text-xs font-bold shrink-0">
                                {{ strtoupper(substr($adm->nama_lengkap ?? 'A', 0, 1)) }}
                            </div>
                            <span class="font-bold text-left">{{ $adm->nama_lengkap }}</span>
                        </div>
                    </td>
                    <td class="py-3.5 px-3 text-gray-600">{{ $adm->email }}</td>
                    <td class="py-3.5 px-3">
                        <div class="inline-flex items-center gap-1.5 bg-gray-50 border border-gray-200 px-2.5 py-1 rounded-md">
                            <span class="font-mono text-[11px] text-gray-700 pass-text" data-password="Terenkripsi (Bcrypt)" data-visible="false">••••••••</span>
                            <button type="button" onclick="toggleRowPassword(this)" title="Info Password" class="text-gray-400 hover:text-[#7A1E24] cursor-pointer">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                            </button>
                        </div>
                    </td>
                    <td class="py-3.5 px-3 text-gray-600">{{ $adm->nisn_nip ?? '-' }}</td>
                    <td class="py-3.5 px-3">
                        @if ($adm->role === 'Superadmin')
                            <span class="px-3 py-1 bg-[#7A1E24] text-white text-[11px] font-bold rounded-full">
                                Superadmin
                            </span>
                        @elseif ($adm->role === 'Admin')
                            <span class="px-3 py-1 bg-[#1F0B0C] text-white text-[11px] font-bold rounded-full">
                                Admin
                            </span>
                        @else
                            <span class="px-3 py-1 bg-blue-100 text-blue-800 text-[11px] font-bold rounded-full">
                                Guru
                            </span>
                        @endif
                    </td>
                    <td class="py-3.5 px-3">
                        @if ($isActive)
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 bg-emerald-50 text-emerald-700 border border-emerald-200 text-[11px] font-bold rounded-full">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Aktif
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 bg-red-50 text-red-700 border border-red-200 text-[11px] font-bold rounded-full">
                                <span class="w-1.5 h-1.5 rounded-full bg-red-500"></span> Banned
                            </span>
                        @endif
                    </td>
                    <td class="py-3.5 px-3">
                        @if ($canManageTarget)
                            <div class="inline-flex items-center gap-2">
                                <!-- Tombol ACC cepat jika akun berstatus Banned / menunggu persetujuan -->
                                @if (!$isActive)
                                    <form action="{{ route('admin.users.admins.approve', $adm->id) }}" method="POST" class="inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit"
                                                title="Setujui (ACC) Akun Ini"
                                                class="inline-flex items-center gap-1 px-3 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white text-[11px] font-bold rounded-md transition cursor-pointer">
                                            ACC
                                        </button>
                                    </form>
                                @endif

                                <button type="button"
                                        onclick='openEditAdminModal(@json($adm), "{{ route('admin.users.admins.update', $adm->id) }}")'
                                        class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-[#1F0B0C] hover:bg-black text-white text-[11px] font-bold rounded-md transition cursor-pointer">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                    </svg>
                                    EDIT
                                </button>

                                @if (Auth::id() !== $adm->id)
                                    <form action="{{ route('admin.users.destroy', $adm->id) }}" method="POST" class="inline" onsubmit="return confirm('Hapus akun pengelola ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-[#7A1E24] hover:bg-[#61161B] text-white text-[11px] font-bold rounded-md transition cursor-pointer">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                            </svg>
                                            DELETE
                                        </button>
                                    </form>
                                @endif
                            </div>
                        @else
                            <span class="text-[11px] text-gray-400 italic">Dilindungi</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="py-8 text-center text-xs text-gray-500">
                        Belum ada data admin atau guru pengelola.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination Footer Database -->
    <div class="flex items-center justify-between text-xs text-gray-500 pt-1">
        <span>Halaman {{ $admins->currentPage() }} dari {{ max($admins->lastPage(), 1) }} (Total {{ $admins->total() }} pengelola)</span>

        <div class="flex items-center gap-2">
            @if ($admins->onFirstPage())
                <span class="w-8 h-8 rounded-full border border-gray-200 bg-gray-50 flex items-center justify-center text-gray-300 cursor-not-allowed">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
                    </svg>
                </span>
            @else
                <a href="{{ $admins->previousPageUrl() }}" class="w-8 h-8 rounded-full border border-gray-200 bg-white flex items-center justify-center text-gray-600 hover:bg-gray-50 shadow-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
                    </svg>
                </a>
            @endif

            @if ($admins->hasMorePages())
                <a href="{{ $admins->nextPageUrl() }}" class="w-8 h-8 rounded-full border border-gray-200 bg-white flex items-center justify-center text-gray-600 hover:bg-gray-50 shadow-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                    </svg>
                </a>
            @else
                <span class="w-8 h-8 rounded-full border border-gray-200 bg-gray-50 flex items-center justify-center text-gray-300 cursor-not-allowed">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                    </svg>
                </span>
            @endif
        </div>
    </div>

</div>

<!-- Modal Create / Edit Admin -->
<div id="modalAdmin" class="hidden fixed inset-0 bg-black/40 z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl border border-gray-200">
        <h3 id="modalAdminTitle" class="font-heading text-base font-extrabold text-[#7A1E24] mb-4">Tambah Akun Pengelola</h3>

        <form id="formAdmin" action="{{ route('admin.users.admins.store') }}" method="POST" class="space-y-3 text-xs">
            @csrf
            <input type="hidden" name="_method" id="formAdminMethod" value="POST">

            <div>
                <label class="block font-semibold text-gray-700 mb-1">Nama Lengkap & Gelar <span class="text-red-500">*</span></label>
                <input type="text" name="nama_lengkap" id="adminNama" required placeholder="Contoh: Siti Rahmawati, S.Pd." class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-[#7A1E24]">
            </div>
            <div>
                <label class="block font-semibold text-gray-700 mb-1">Email <span class="text-red-500">*</span></label>
                <input type="email" name="email" id="adminEmail" required placeholder="admin@syntaxrush.id" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-[#7A1E24]">
            </div>
            <div class="grid grid-cols-3 gap-2.5">
                <div>
                    <label class="block font-semibold text-gray-700 mb-1">NIP</label>
                    <input type="text" name="nisn_nip" id="adminNip" placeholder="19900101..." class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-[#7A1E24]">
                </div>
                <div>
                    <label class="block font-semibold text-gray-700 mb-1">Role Akses</label>
                    <select name="role" id="adminRole" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-[#7A1E24]">
                        @if (Auth::user()->role === 'Superadmin')
                            <option value="Superadmin">Superadmin</option>
                        @endif
                        <option value="Admin">Admin</option>
                        <option value="Guru">Guru</option>
                    </select>
                </div>
                <div>
                    <label class="block font-semibold text-gray-700 mb-1">Status Akun</label>
                    <select name="account_status" id="adminStatus" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-[#7A1E24]">
                        <option value="Aktif">Aktif</option>
                        <option value="Banned">Banned</option>
                    </select>
                </div>
            </div>
            <div>
                <label class="block font-semibold text-gray-700 mb-1">Password <span id="adminPassHint" class="text-gray-400 font-normal">(Minimal 6 karakter)</span></label>
                <div class="relative">
                    <input type="password" name="password" id="modalAdminPass" placeholder="Masukkan password" class="w-full px-3 py-2 pr-10 border border-gray-300 rounded-lg focus:outline-none focus:border-[#7A1E24]">
                    <button type="button" onclick="toggleInputPassword('modalAdminPass')" class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-[#7A1E24] cursor-pointer">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                        </svg>
                    </button>
                </div>
            </div>
            <div class="flex justify-end gap-2 pt-3">
                <button type="button" onclick="closeModal('modalAdmin')" class="px-4 py-2 border border-gray-300 rounded-lg font-semibold cursor-pointer">Batal</button>
                <button type="submit" class="px-5 py-2 bg-[#7A1E24] text-white rounded-lg font-semibold cursor-pointer">Simpan ke Database</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function openModal(id) { document.getElementById(id).classList.remove('hidden'); }
    function closeModal(id) { document.getElementById(id).classList.add('hidden'); }

    function openCreateAdminModal() {
        document.getElementById('modalAdminTitle').innerText = 'Tambah Akun Pengelola';
        document.getElementById('formAdmin').action = "{{ route('admin.users.admins.store') }}";
        document.getElementById('formAdminMethod').value = 'POST';
        document.getElementById('adminNama').value = '';
        document.getElementById('adminEmail').value = '';
        document.getElementById('adminNip').value = '';
        document.getElementById('adminRole').value = 'Admin';
        document.getElementById('adminStatus').value = 'Aktif';
        document.getElementById('modalAdminPass').value = '';
        document.getElementById('modalAdminPass').required = true;
        document.getElementById('adminPassHint').innerText = '(Minimal 6 karakter)';
        openModal('modalAdmin');
    }

    function openEditAdminModal(data, updateUrl) {
        document.getElementById('modalAdminTitle').innerText = 'Edit Akun Pengelola';
        document.getElementById('formAdmin').action = updateUrl;
        document.getElementById('formAdminMethod').value = 'PUT';
        document.getElementById('adminNama').value = data.nama_lengkap || '';
        document.getElementById('adminEmail').value = data.email || '';
        document.getElementById('adminNip').value = data.nisn_nip || '';
        document.getElementById('adminRole').value = data.role || 'Admin';
        document.getElementById('adminStatus').value = data.account_status || 'Aktif';
        document.getElementById('modalAdminPass').value = '';
        document.getElementById('modalAdminPass').required = false;
        document.getElementById('adminPassHint').innerText = '(Kosongkan jika tidak diubah)';
        openModal('modalAdmin');
    }

    function toggleRowPassword(btn) {
        const span = btn.previousElementSibling;
        const isVisible = span.getAttribute('data-visible') === 'true';
        if (isVisible) {
            span.innerText = '••••••••';
            span.setAttribute('data-visible', 'false');
        } else {
            span.innerText = span.getAttribute('data-password');
            span.setAttribute('data-visible', 'true');
        }
    }

    function toggleInputPassword(inputId) {
        const input = document.getElementById(inputId);
        input.type = input.type === 'password' ? 'text' : 'password';
    }
</script>
@endpush