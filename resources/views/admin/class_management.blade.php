@extends('layouts.admin')

@section('title', 'Class Management')

@section('content')
<div class="w-full" x-data="{ openCreateModal: false, activeStudentsModal: null }">

    <!-- Alert Notifikasi Sukses -->
    @if(session('success'))
        <div class="mb-4 px-4 py-3 rounded-xl bg-green-50 border border-green-300 text-green-800 text-xs font-semibold flex items-center justify-between">
            <span>{{ session('success') }}</span>
            <button type="button" onclick="this.parentElement.remove()" class="text-green-700 font-bold">&times;</button>
        </div>
    @endif

    <!-- TOP ACTION BAR (Lebar Penuh Sama Persis dengan Format Bank Soal) -->
    <div class="flex flex-col md:flex-row items-center gap-4 mb-5">
        <h1 class="font-heading text-lg font-extrabold text-[#7A1E24] whitespace-nowrap shrink-0">
            Class Management
        </h1>

        <!-- Search Input Pill -->
        <form action="{{ route('admin.classes.index') }}" method="GET" class="flex-1 w-full m-0">
            <div class="relative flex items-center w-full">
                <span class="absolute left-4 text-gray-400">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m0 0A7.5 7.5 0 103.5 10.5a7.5 7.5 0 0013.15 6.15z"/>
                    </svg>
                </span>
                <input type="text"
                       name="search"
                       value="{{ $search ?? '' }}"
                       placeholder="Cari nama kelas atau kode kelas (tekan Enter)..."
                       class="w-full pl-10 pr-4 py-2 text-xs bg-white border border-gray-300 rounded-full shadow-sm focus:outline-none focus:border-[#7A1E24] transition">
            </div>
        </form>

        <!-- Tombol Generate Class Code (G4) -->
        <button type="button"
                @click="openCreateModal = true"
                class="px-6 py-2.5 bg-[#7A1E24] hover:bg-[#5E141B] text-white font-heading text-xs font-extrabold uppercase tracking-wider rounded-full shadow transition cursor-pointer whitespace-nowrap shrink-0">
            GENERATE CODE
        </button>
    </div>

    <!-- MAIN TABLE CARD (Putih Rounded-2xl dengan Header Abu-Abu Muda) -->
    <div class="bg-white rounded-2xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full border-collapse text-center">
                <thead>
                    <tr class="bg-[#F8F9FA] border-b border-gray-200 text-[11px] font-heading font-extrabold uppercase tracking-wider text-gray-500">
                        <th class="py-3.5 px-4 w-16">NO</th>
                        <th class="py-3.5 px-4">KODE KELAS</th>
                        <th class="py-3.5 px-4">NAMA KELAS</th>
                        <th class="py-3.5 px-4">JUMLAH SISWA</th>
                        <th class="py-3.5 px-4">RATA-RATA SKOR</th>
                        <th class="py-3.5 px-4">DIBUAT</th>
                        <th class="py-3.5 px-4 w-56">ACTION</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 text-xs font-medium text-[#1F1210]">
                    @forelse($classes as $index => $cls)
                        @php
                            $classStudents = $studentsByClass[$cls->class_code] ?? collect();
                            $studentCount = $classStudents->count();
                            $avgScore = $studentCount > 0 ? round($classStudents->avg('xp_point')) : 0;
                        @endphp
                        <tr class="hover:bg-[#FAF7F2]/60 transition">
                            <!-- NO -->
                            <td class="py-3.5 px-4 font-bold">
                                {{ $classes->firstItem() + $index }}
                            </td>

                            <!-- KODE KELAS (Pill Outline Merah sama seperti Badge Level 1) -->
                            <td class="py-3.5 px-4">
                                <span class="inline-block px-3.5 py-1 rounded-full border border-[#7A1E24]/70 text-[#7A1E24] font-bold text-[11px] tracking-wide bg-white">
                                    {{ $cls->class_code }}
                                </span>
                            </td>

                            <!-- NAMA KELAS -->
                            <td class="py-3.5 px-4 font-semibold">
                                {{ $cls->class_name }}
                            </td>

                            <!-- JUMLAH SISWA -->
                            <td class="py-3.5 px-4">
                                {{ $studentCount }} Siswa
                            </td>

                            <!-- RATA-RATA SKOR -->
                            <td class="py-3.5 px-4 text-gray-600 font-semibold">
                                {{ $avgScore }} XP
                            </td>

                            <!-- TANGGAL DIBUAT -->
                            <td class="py-3.5 px-4 text-gray-500">
                                {{ \Carbon\Carbon::parse($cls->created_at)->format('d M Y') }}
                            </td>

                            <!-- ACTION (Tombol Hitam & Maroon sama persis seperti EDIT & DELETE) -->
                            <td class="py-3.5 px-4">
                                <div class="flex items-center justify-center gap-2">
                                    <!-- Tombol Lihat Daftar Siswa & Skor (G5) -->
                                    <button type="button"
                                            @click="activeStudentsModal = '{{ $cls->class_code }}'"
                                            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-[#1F1210] hover:bg-black text-white text-[10.5px] font-bold uppercase tracking-wide transition cursor-pointer">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        </svg>
                                        <span>SISWA</span>
                                    </button>

                                    <!-- Tombol Delete Kelas -->
                                    <form action="{{ route('admin.classes.destroy', $cls->id) }}" method="POST"
                                          onsubmit="return confirm('Hapus kelas {{ $cls->class_name }} ({{ $cls->class_code }})?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-[#7A1E24] hover:bg-[#5E141B] text-white text-[10.5px] font-bold uppercase tracking-wide transition cursor-pointer">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                            </svg>
                                            <span>DELETE</span>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-10 text-center text-gray-400 text-xs">
                                Belum ada kelas yang dibuat. Klik tombol <strong>GENERATE CODE</strong> di kanan atas untuk membuat kode kelas baru.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- FOOTER PAGINATION (Sama Persis dengan Bawah Tabel Bank Soal) -->
    <div class="mt-4 flex items-center justify-between text-xs text-gray-500">
        <div>
            Halaman {{ $classes->currentPage() }} dari {{ $classes->lastPage() }} (Total {{ $classes->total() }} kelas)
        </div>

        <div class="flex items-center gap-2">
            @if($classes->onFirstPage())
                <span class="w-7 h-7 rounded-full border border-gray-200 bg-white flex items-center justify-center text-gray-300">
                    &lsaquo;
                </span>
            @else
                <a href="{{ $classes->previousPageUrl() }}"
                   class="w-7 h-7 rounded-full border border-gray-300 bg-white hover:border-[#7A1E24] hover:text-[#7A1E24] flex items-center justify-center transition">
                    &lsaquo;
                </a>
            @endif

            @if($classes->hasMorePages())
                <a href="{{ $classes->nextPageUrl() }}"
                   class="w-7 h-7 rounded-full border border-gray-300 bg-white hover:border-[#7A1E24] hover:text-[#7A1E24] flex items-center justify-center transition">
                    &rsaquo;
                </a>
            @else
                <span class="w-7 h-7 rounded-full border border-gray-200 bg-white flex items-center justify-center text-gray-300">
                    &rsaquo;
                </span>
            @endif
        </div>
    </div>

    <!-- ===================================================================== -->
    <!-- MODAL 1: GENERATE CLASS CODE BARU (G4)                                -->
    <!-- ===================================================================== -->
    <div x-show="openCreateModal"
         style="display: none;"
         class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 p-4">
        <div @click.away="openCreateModal = false"
             class="w-full max-w-md bg-white rounded-2xl border border-gray-200 shadow-2xl p-6">
            <div class="flex items-center justify-between border-b border-gray-100 pb-3 mb-4">
                <h2 class="font-heading text-base font-extrabold text-[#7A1E24]">
                    Generate Class Code Baru
                </h2>
                <button type="button" @click="openCreateModal = false" class="text-gray-400 hover:text-gray-700 text-lg font-bold">&times;</button>
            </div>

            <form action="{{ route('admin.classes.generate') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1.5">Nama Kelas</label>
                    <input type="text"
                           name="class_name"
                           required
                           placeholder="Contoh: Kelas 6-A Bahasa Indonesia"
                           class="w-full px-4 py-2.5 text-xs border border-gray-300 rounded-xl focus:outline-none focus:border-[#7A1E24]">
                    <p class="text-[11px] text-gray-400 mt-1.5">
                        Sistem akan otomatis membuat kode kelas unik (contoh: <span class="font-bold text-[#7A1E24]">SR-8X4K</span>) untuk dibagikan kepada siswa.
                    </p>
                </div>

                <div class="flex justify-end gap-2 pt-2">
                    <button type="button"
                            @click="openCreateModal = false"
                            class="px-4 py-2 rounded-full border border-gray-300 text-xs font-bold text-gray-600 hover:bg-gray-50 cursor-pointer">
                        BATAL
                    </button>
                    <button type="submit"
                            class="px-5 py-2 rounded-full bg-[#7A1E24] hover:bg-[#5E141B] text-white text-xs font-extrabold uppercase tracking-wider shadow cursor-pointer">
                        GENERATE
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- ===================================================================== -->
    <!-- MODAL 2: PANTAU DAFTAR SISWA & PEROLEHAN POIN/SKOR KELAS (G5)         -->
    <!-- ===================================================================== -->
    @foreach($classes as $cls)
        @php
            $modalStudents = $studentsByClass[$cls->class_code] ?? collect();
        @endphp
        <div x-show="activeStudentsModal === '{{ $cls->class_code }}'"
             style="display: none;"
             class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 p-4">
            <div @click.away="activeStudentsModal = null"
                 class="w-full max-w-2xl bg-white rounded-2xl border border-gray-200 shadow-2xl overflow-hidden">
                <!-- Header Modal -->
                <div class="px-6 py-4 bg-[#FAF7F2] border-b border-gray-200 flex items-center justify-between">
                    <div>
                        <h3 class="font-heading text-base font-extrabold text-[#1F1210]">
                            Daftar Siswa — {{ $cls->class_name }}
                        </h3>
                        <p class="text-[11px] text-[#7A1E24] font-bold mt-0.5">
                            Kode Kelas: {{ $cls->class_code }} &bull; Total {{ $modalStudents->count() }} Siswa
                        </p>
                    </div>
                    <button type="button" @click="activeStudentsModal = null" class="text-gray-500 hover:text-[#7A1E24] text-xl font-bold">&times;</button>
                </div>

                <!-- Tabel Siswa & Skor -->
                <div class="max-h-96 overflow-y-auto">
                    <table class="w-full text-center border-collapse">
                        <thead>
                            <tr class="bg-[#F8F9FA] border-b border-gray-200 text-[10.5px] font-heading font-extrabold uppercase text-gray-500">
                                <th class="py-3 px-4 w-14">NO</th>
                                <th class="py-3 px-4 text-left">NAMA SISWA</th>
                                <th class="py-3 px-4">KELAS</th>
                                <th class="py-3 px-4">STREAK</th>
                                <th class="py-3 px-4">PEROLEHAN SKOR (XP)</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 text-xs">
                            @forelse($modalStudents as $sIndex => $st)
                                <tr class="hover:bg-gray-50">
                                    <td class="py-3 px-4 font-bold">{{ $sIndex + 1 }}</td>
                                    <td class="py-3 px-4 text-left font-semibold text-[#1F1210]">{{ $st->nama_lengkap }}</td>
                                    <td class="py-3 px-4 text-gray-500">{{ $st->kelas ?? '6 SD' }}</td>
                                    <td class="py-3 px-4 font-semibold text-orange-600">{{ $st->streak_days ?? 1 }} Hari</td>
                                    <td class="py-3 px-4">
                                        <span class="inline-block px-3 py-1 rounded-full bg-[#7A1E24] text-white text-[11px] font-bold">
                                            {{ $st->xp_point ?? 0 }} XP
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="py-8 text-center text-gray-400 text-xs">
                                        Belum ada siswa yang bergabung ke kelas <strong>{{ $cls->class_code }}</strong>.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="px-6 py-3 bg-[#F8F9FA] border-t border-gray-200 flex justify-end">
                    <button type="button"
                            @click="activeStudentsModal = null"
                            class="px-5 py-1.5 rounded-full bg-[#1F1210] text-white text-xs font-bold uppercase cursor-pointer">
                        TUTUP
                    </button>
                </div>
            </div>
        </div>
    @endforeach

</div>
@endsection