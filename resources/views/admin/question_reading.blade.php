@extends('layouts.admin')

@section('title', 'Bank Soal Membaca')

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
            <h1 class="font-heading text-base font-extrabold text-[#7A1E24]">Bank Soal: Membaca & Kuis</h1>
        </div>

        <form action="{{ route('admin.questions.reading') }}" method="GET" class="relative flex-1 w-full">
            <span class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-gray-400">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 11a6 6 0 11-12 0 6 6 0 0112 0z"/>
                </svg>
            </span>
            <input type="text" name="search" value="{{ $search ?? '' }}"
                   placeholder="Cari teks bacaan, pertanyaan, atau kategori (tekan Enter)..."
                   class="w-full pl-11 pr-4 py-2.5 text-xs bg-white border border-gray-300 rounded-full shadow-sm focus:outline-none focus:border-[#7A1E24]">
        </form>

        <button type="button" onclick="openCreateReading()"
                class="px-7 py-2.5 bg-[#7A1E24] hover:bg-[#61161B] text-white text-xs font-bold rounded-full shadow-md transition cursor-pointer shrink-0">
            CREATE
        </button>
    </div>

    <!-- Table Card -->
    <div class="w-full bg-white border border-gray-200 rounded-2xl shadow-[0_8px_25px_rgba(0,0,0,0.08)] overflow-x-auto">
        <table id="readingTable" class="w-full text-center border-collapse">
            <thead>
                <tr class="border-b border-gray-200 text-[11px] font-bold text-gray-400 uppercase tracking-wider bg-gray-50/50">
                    <th class="py-4 px-3">NO</th>
                    <th class="py-4 px-3">LEVEL</th>
                    <th class="py-4 px-3">CATEGORY</th>
                    <th class="py-4 px-3 text-left">TEKS BACAAN (PASSAGE)</th>
                    <th class="py-4 px-3 text-left">PERTANYAAN</th>
                    <th class="py-4 px-3">JAWABAN BENAR</th>
                    <th class="py-4 px-3">DIFFICULTY</th>
                    <th class="py-4 px-3">ACTION</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 text-xs font-medium text-[#1F1210]">
                @forelse ($questions as $index =>$q)
                @php
                    $no = ($questions->currentPage() - 1) * $questions->perPage() +$index + 1;
                @endphp
                <tr class="hover:bg-[#FAF7F2]/70 transition">
                    <td class="py-3.5 px-3 font-bold">{{ $no }}</td>
                    <td class="py-3.5 px-3">
                        <span class="px-2.5 py-0.5 bg-[#FAF7F2] border border-[#9E5A5E] text-[#7A1E24] text-[11px] font-bold rounded-md">
                            Level {{ $q->level_number }}
                        </span>
                    </td>
                    <td class="py-3.5 px-3">
                        <span class="px-2.5 py-0.5 bg-blue-50 text-blue-700 text-[11px] font-bold rounded-full">
                            {{ $q->category }}
                        </span>
                    </td>
                    <td class="py-3.5 px-3 text-left max-w-[220px] truncate text-gray-600" title="{{ $q->reading_passage }}">
                        {{ $q->reading_passage }}
                    </td>
                    <td class="py-3.5 px-3 text-left max-w-[200px] truncate font-semibold" title="{{ $q->question_text }}">
                        {{ $q->question_text }}
                    </td>
                    <td class="py-3.5 px-3">
                        <span class="px-2.5 py-1 bg-emerald-50 text-emerald-700 border border-emerald-200 text-[11px] font-bold rounded-md">
                            {{ $q->correct_answer }}
                        </span>
                    </td>
                    <td class="py-3.5 px-3 text-gray-500">
                        {{ $q->difficulty ?? 'Mudah' }}
                    </td>
                    <td class="py-3.5 px-3">
                        <div class="inline-flex items-center gap-2">
                            <button type="button"
                                    onclick='openEditReading(@json($q), "{{ route('admin.questions.reading.update', $q->id) }}")'
                                    class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-[#1F0B0C] hover:bg-black text-white text-[11px] font-bold rounded-md transition cursor-pointer">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                </svg>
                                EDIT
                            </button>

                            <form action="{{ route('admin.questions.destroy', $q->id) }}" method="POST" class="inline" onsubmit="return confirm('Hapus soal membaca ini?')">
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
                        Belum ada data Soal Membaca. Klik tombol <strong>CREATE</strong> untuk menambahkan soal baru.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination Footer Database -->
    <div class="flex items-center justify-between text-xs text-gray-500 pt-1">
        <span>Halaman {{ $questions->currentPage() }} dari {{ max($questions->lastPage(), 1) }} (Total {{$questions->total() }} soal)</span>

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

<!-- Modal Create / Edit Soal Membaca -->
<div id="modalReading" class="hidden fixed inset-0 bg-black/40 z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-2xl border border-gray-200 max-h-[90vh] overflow-y-auto">
        <h3 id="modalReadingTitle" class="font-heading text-base font-extrabold text-[#7A1E24] mb-4">Tambah Soal Membaca & Pilihan Ganda</h3>

        <form id="formReading" action="{{ route('admin.questions.reading.store') }}" method="POST" class="space-y-3 text-xs">
            @csrf
            <input type="hidden" name="_method" id="formReadingMethod" value="POST">

            <div class="grid grid-cols-3 gap-3">
                <div>
                    <label class="block font-semibold text-gray-700 mb-1">Level Number <span class="text-red-500">*</span></label>
                    <input type="number" name="level_number" id="readLevel" min="1" value="1" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-[#7A1E24]">
                </div>
                <div>
                    <label class="block font-semibold text-gray-700 mb-1">Category</label>
                    <select name="category" id="readCategory" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-[#7A1E24]">
                        <option value="Literasi Bacaan">Literasi Bacaan</option>
                        <option value="Kosakata">Kosakata</option>
                        <option value="Tanda Baca">Tanda Baca</option>
                    </select>
                </div>
                <div>
                    <label class="block font-semibold text-gray-700 mb-1">Difficulty</label>
                    <select name="difficulty" id="readDifficulty" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-[#7A1E24]">
                        <option value="Mudah">Mudah</option>
                        <option value="Sedang">Sedang</option>
                        <option value="Sulit">Sulit</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="block font-semibold text-gray-700 mb-1">Teks Bacaan (Reading Passage) <span class="text-red-500">*</span></label>
                <textarea name="reading_passage" id="readPassage" rows="3" required placeholder="Masukkan paragraf bacaan singkat di sini..." class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-[#7A1E24] resize-none"></textarea>
            </div>

            <div>
                <label class="block font-semibold text-gray-700 mb-1">Pertanyaan (Question Text) <span class="text-red-500">*</span></label>
                <input type="text" name="question_text" id="readQuestion" required placeholder="Contoh: Apa gagasan utama paragraf di atas?" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-[#7A1E24]">
            </div>

            <!-- Opsi Pilihan Ganda (disimpan otomatis sebagai JSON ke option_json) -->
            <div class="grid grid-cols-2 gap-2.5 pt-1">
                <div>
                    <label class="block font-semibold text-gray-700 mb-1">Opsi A <span class="text-red-500">*</span></label>
                    <input type="text" name="option_a" id="readOptA" required placeholder="Pilihan A" class="w-full px-3 py-1.5 border border-gray-300 rounded-lg focus:outline-none focus:border-[#7A1E24]">
                </div>
                <div>
                    <label class="block font-semibold text-gray-700 mb-1">Opsi B <span class="text-red-500">*</span></label>
                    <input type="text" name="option_b" id="readOptB" required placeholder="Pilihan B" class="w-full px-3 py-1.5 border border-gray-300 rounded-lg focus:outline-none focus:border-[#7A1E24]">
                </div>
                <div>
                    <label class="block font-semibold text-gray-700 mb-1">Opsi C <span class="text-red-500">*</span></label>
                    <input type="text" name="option_c" id="readOptC" required placeholder="Pilihan C" class="w-full px-3 py-1.5 border border-gray-300 rounded-lg focus:outline-none focus:border-[#7A1E24]">
                </div>
                <div>
                    <label class="block font-semibold text-gray-700 mb-1">Opsi D <span class="text-red-500">*</span></label>
                    <input type="text" name="option_d" id="readOptD" required placeholder="Pilihan D" class="w-full px-3 py-1.5 border border-gray-300 rounded-lg focus:outline-none focus:border-[#7A1E24]">
                </div>
            </div>

            <div>
                <label class="block font-semibold text-gray-700 mb-1">Jawaban Benar (Correct Answer) <span class="text-red-500">*</span></label>
                <input type="text" name="correct_answer" id="readCorrect" required placeholder="Isi teks jawaban yang benar sesuai salah satu opsi" class="w-full px-3 py-2 border border-emerald-400 bg-emerald-50/40 rounded-lg focus:outline-none focus:border-[#7A1E24]">
            </div>

            <div class="flex justify-end gap-2 pt-3">
                <button type="button" onclick="closeModal('modalReading')" class="px-4 py-2 border border-gray-300 rounded-lg font-semibold cursor-pointer">Batal</button>
                <button type="submit" class="px-5 py-2 bg-[#7A1E24] text-white rounded-lg font-semibold cursor-pointer">Simpan ke Database</button>
            </div>
        </form>
    </div>
</div>
@endsection

@if ($errors->any())
    <div class="px-4 py-3 bg-red-50 border border-red-300 text-red-800 text-xs font-semibold rounded-xl">
        <ul class="list-disc pl-4 space-y-1">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

@push('scripts')
<script>
    function openModal(id) { document.getElementById(id).classList.remove('hidden'); }
    function closeModal(id) { document.getElementById(id).classList.add('hidden'); }

    function openCreateReading() {
        document.getElementById('modalReadingTitle').innerText = 'Tambah Soal Membaca & Pilihan Ganda';
        document.getElementById('formReading').action = "{{ route('admin.questions.reading.store') }}";
        document.getElementById('formReadingMethod').value = 'POST';
        document.getElementById('readLevel').value = 1;
        document.getElementById('readCategory').value = 'Literasi Bacaan';
        document.getElementById('readDifficulty').value = 'Mudah';
        document.getElementById('readPassage').value = '';
        document.getElementById('readQuestion').value = '';
        document.getElementById('readOptA').value = '';
        document.getElementById('readOptB').value = '';
        document.getElementById('readOptC').value = '';
        document.getElementById('readOptD').value = '';
        document.getElementById('readCorrect').value = '';
        openModal('modalReading');
    }

    function openEditReading(data, updateUrl) {
        document.getElementById('modalReadingTitle').innerText = 'Edit Soal Membaca & Pilihan Ganda';
        document.getElementById('formReading').action = updateUrl;
        document.getElementById('formReadingMethod').value = 'PUT';
        document.getElementById('readLevel').value = data.level_number || 1;
        document.getElementById('readCategory').value = data.category || 'Literasi Bacaan';
        document.getElementById('readDifficulty').value = data.difficulty || 'Mudah';
        document.getElementById('readPassage').value = data.reading_passage || '';
        document.getElementById('readQuestion').value = data.question_text || '';
        const opts = data.option_json || {};
        document.getElementById('readOptA').value = opts.A || '';
        document.getElementById('readOptB').value = opts.B || '';
        document.getElementById('readOptC').value = opts.C || '';
        document.getElementById('readOptD').value = opts.D || '';
        document.getElementById('readCorrect').value = data.correct_answer || '';
        openModal('modalReading');
    }
</script>
@endpush