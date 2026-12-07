@extends('layouts.admin')

@section('title', 'Bank Soal SPOK')

@section('content')
<div class="w-full space-y-6">

    <!-- Notifikasi Sukses -->
    @if (session('success'))
    <div class="px-4 py-3 bg-emerald-50 border border-emerald-300 text-emerald-800 text-xs font-semibold rounded-xl flex items-center justify-between">
        <span>{{ session('success') }}</span>
        <button type="button" onclick="this.parentElement.remove()" class="text-emerald-700 font-bold cursor-pointer">&times;</button>
    </div>
    @endif

    <!-- Header Judul & Search Bar -->
    <div class="flex flex-col sm:flex-row items-center gap-4">
        <div class="shrink-0">
            <h1 class="font-heading text-base font-extrabold text-[#7A1E24]">Bank Soal: Susun SPOK</h1>
        </div>

        <form action="{{ route('admin.questions.spok') }}" method="GET" class="relative flex-1 w-full">
            <span class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-gray-400">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 11a6 6 0 11-12 0 6 6 0 0112 0z"/>
                </svg>
            </span>
            <input type="text" name="search" value="{{ $search ?? '' }}"
                   placeholder="Cari subjek, predikat, objek, atau level (tekan Enter)..."
                   class="w-full pl-11 pr-4 py-2.5 text-xs bg-white border border-gray-300 rounded-full shadow-sm focus:outline-none focus:border-[#7A1E24]">
        </form>

        <button type="button" onclick="openCreateSpok()"
                class="px-7 py-2.5 bg-[#7A1E24] hover:bg-[#61161B] text-white text-xs font-bold rounded-full shadow-md transition cursor-pointer shrink-0">
            CREATE
        </button>
    </div>

    <!-- Table Card -->
    <div class="w-full bg-white border border-gray-200 rounded-2xl shadow-[0_8px_25px_rgba(0,0,0,0.08)] overflow-x-auto">
        <table id="spokTable" class="w-full text-center border-collapse">
            <thead>
                <tr class="border-b border-gray-200 text-[11px] font-bold text-gray-400 uppercase tracking-wider bg-gray-50/50">
                    <th class="py-4 px-3">NO</th>
                    <th class="py-4 px-3">LEVEL</th>
                    <th class="py-4 px-3">SUBJEK</th>
                    <th class="py-4 px-3">PREDIKAT</th>
                    <th class="py-4 px-3">OBJEK</th>
                    <th class="py-4 px-3">KETERANGAN</th>
                    <th class="py-4 px-3">DIFFICULTY</th>
                    <th class="py-4 px-3">ACTION</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 text-xs font-medium text-[#1F1210]">
                @forelse ($questions as $index => $q)
                @php
                    $no = ($questions->currentPage() - 1) * $questions->perPage() + $index + 1;
                @endphp
                <tr class="hover:bg-[#FAF7F2]/70 transition">
                    <td class="py-3.5 px-3 font-bold">{{ $no }}</td>
                    <td class="py-3.5 px-3">
                        <span class="px-2.5 py-0.5 bg-[#FAF7F2] border border-[#9E5A5E] text-[#7A1E24] text-[11px] font-bold rounded-md">
                            Level {{ $q->level_number }}
                        </span>
                    </td>
                    <td class="py-3.5 px-3">{{ $q->subjek }}</td>
                    <td class="py-3.5 px-3">{{ $q->predikat }}</td>
                    <td class="py-3.5 px-3">{{ $q->objek ?? '-' }}</td>
                    <td class="py-3.5 px-3">{{ $q->keterangan ?? '-' }}</td>
                    <td class="py-3.5 px-3 text-gray-500">
                        {{ $q->difficulty ?? 'Mudah' }}
                    </td>
                    <td class="py-3.5 px-3">
                        <div class="inline-flex items-center gap-2">
                            <button type="button"
                                    onclick='openEditSpok(@json($q), "{{ route('admin.questions.spok.update', $q->id) }}")'
                                    class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-[#1F0B0C] hover:bg-black text-white text-[11px] font-bold rounded-md transition cursor-pointer">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                </svg>
                                EDIT
                            </button>

                            <form action="{{ route('admin.questions.destroy', $q->id) }}" method="POST" class="inline" onsubmit="return confirm('Hapus soal SPOK ini?')">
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
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="py-8 text-center text-xs text-gray-500">
                        Belum ada data Soal Susun SPOK. Klik tombol <strong>CREATE</strong> untuk menambahkan soal baru.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination Footer Database -->
    <div class="flex items-center justify-between text-xs text-gray-500 pt-1">
        <span>Halaman {{ $questions->currentPage() }} dari {{ max($questions->lastPage(), 1) }} (Total {{ $questions->total() }} soal)</span>

        <div class="flex items-center gap-2">
            @if ($questions->onFirstPage())
                <span class="w-8 h-8 rounded-full border border-gray-200 bg-gray-50 flex items-center justify-center text-gray-300 cursor-not-allowed">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
                    </svg>
                </span>
            @else
                <a href="{{ $questions->previousPageUrl() }}" class="w-8 h-8 rounded-full border border-gray-200 bg-white flex items-center justify-center text-gray-600 hover:bg-gray-50 shadow-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
                    </svg>
                </a>
            @endif

            @if ($questions->hasMorePages())
                <a href="{{ $questions->nextPageUrl() }}" class="w-8 h-8 rounded-full border border-gray-200 bg-white flex items-center justify-center text-gray-600 hover:bg-gray-50 shadow-sm">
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

<!-- Modal Create / Edit Soal SPOK -->
<div id="modalSpok" class="hidden fixed inset-0 bg-black/40 z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl border border-gray-200">
        <h3 id="modalSpokTitle" class="font-heading text-base font-extrabold text-[#7A1E24] mb-4">Tambah Soal Susun SPOK</h3>

        <form id="formSpok" action="{{ route('admin.questions.spok.store') }}" method="POST" class="space-y-3 text-xs">
            @csrf
            <input type="hidden" name="_method" id="formSpokMethod" value="POST">

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block font-semibold text-gray-700 mb-1">Level Number <span class="text-red-500">*</span></label>
                    <input type="number" name="level_number" id="spokLevel" min="1" value="1" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-[#7A1E24]">
                </div>
                <div>
                    <label class="block font-semibold text-gray-700 mb-1">Difficulty</label>
                    <select name="difficulty" id="spokDifficulty" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-[#7A1E24]">
                        <option value="Mudah">Mudah</option>
                        <option value="Sedang">Sedang</option>
                        <option value="Sulit">Sulit</option>
                    </select>
                </div>
            </div>
            <div>
                <label class="block font-semibold text-gray-700 mb-1">Subjek <span class="text-red-500">*</span></label>
                <input type="text" name="subjek" id="spokSubjek" required placeholder="Contoh: Saya" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-[#7A1E24]">
            </div>
            <div>
                <label class="block font-semibold text-gray-700 mb-1">Predikat <span class="text-red-500">*</span></label>
                <input type="text" name="predikat" id="spokPredikat" required placeholder="Contoh: Membaca" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-[#7A1E24]">
            </div>
            <div>
                <label class="block font-semibold text-gray-700 mb-1">Objek</label>
                <input type="text" name="objek" id="spokObjek" placeholder="Contoh: Buku" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-[#7A1E24]">
            </div>
            <div>
                <label class="block font-semibold text-gray-700 mb-1">Keterangan</label>
                <input type="text" name="keterangan" id="spokKeterangan" placeholder="Contoh: di Perpustakaan" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-[#7A1E24]">
            </div>
            <div class="flex justify-end gap-2 pt-3">
                <button type="button" onclick="closeModal('modalSpok')" class="px-4 py-2 border border-gray-300 rounded-lg font-semibold cursor-pointer">Batal</button>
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

    function openCreateSpok() {
        document.getElementById('modalSpokTitle').innerText = 'Tambah Soal Susun SPOK';
        document.getElementById('formSpok').action = "{{ route('admin.questions.spok.store') }}";
        document.getElementById('formSpokMethod').value = 'POST';
        document.getElementById('spokLevel').value = 1;
        document.getElementById('spokDifficulty').value = 'Mudah';
        document.getElementById('spokSubjek').value = '';
        document.getElementById('spokPredikat').value = '';
        document.getElementById('spokObjek').value = '';
        document.getElementById('spokKeterangan').value = '';
        openModal('modalSpok');
    }

    function openEditSpok(data, updateUrl) {
        document.getElementById('modalSpokTitle').innerText = 'Edit Soal Susun SPOK';
        document.getElementById('formSpok').action = updateUrl;
        document.getElementById('formSpokMethod').value = 'PUT';
        document.getElementById('spokLevel').value = data.level_number || 1;
        document.getElementById('spokDifficulty').value = data.difficulty || 'Mudah';
        document.getElementById('spokSubjek').value = data.subjek || '';
        document.getElementById('spokPredikat').value = data.predikat || '';
        document.getElementById('spokObjek').value = data.objek || '';
        document.getElementById('spokKeterangan').value = data.keterangan || '';
        openModal('modalSpok');
    }
</script>
@endpush