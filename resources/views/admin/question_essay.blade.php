@extends('layouts.admin')

@section('title', 'Bank Soal Menulis Esai')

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
            <h1 class="font-heading text-base font-extrabold text-[#7A1E24]">Bank Soal: Menulis Esai</h1>
        </div>

        <form action="{{ route('admin.questions.essay') }}" method="GET" class="relative flex-1 w-full">
            <span class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-gray-400">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 11a6 6 0 11-12 0 6 6 0 0112 0z"/>
                </svg>
            </span>
            <input type="text" name="search" value="{{ $search ?? '' }}"
                   placeholder="Cari topik esai, instruksi, atau kata kunci (tekan Enter)..."
                   class="w-full pl-11 pr-4 py-2.5 text-xs bg-white border border-gray-300 rounded-full shadow-sm focus:outline-none focus:border-[#7A1E24]">
        </form>

        <button type="button" onclick="openCreateEssay()"
                class="px-7 py-2.5 bg-[#7A1E24] hover:bg-[#61161B] text-white text-xs font-bold rounded-full shadow-md transition cursor-pointer shrink-0">
            CREATE
        </button>
    </div>

    <!-- Table Card -->
    <div class="w-full bg-white border border-gray-200 rounded-2xl shadow-[0_8px_25px_rgba(0,0,0,0.08)] overflow-x-auto">
        <table id="essayTable" class="w-full text-center border-collapse">
            <thead>
                <tr class="border-b border-gray-200 text-[11px] font-bold text-gray-400 uppercase tracking-wider bg-gray-50/50">
                    <th class="py-4 px-3">NO</th>
                    <th class="py-4 px-3">LEVEL</th>
                    <th class="py-4 px-3">TOPIK / CATEGORY</th>
                    <th class="py-4 px-3 text-left">INSTRUKSI MENULIS ESAI</th>
                    <th class="py-4 px-3 text-left">KATA KUNCI / RUBRIK</th>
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
                    <td class="py-3.5 px-3">
                        <span class="px-2.5 py-0.5 bg-purple-50 text-purple-700 text-[11px] font-bold rounded-full">
                            {{ $q->category }}
                        </span>
                    </td>
                    <td class="py-3.5 px-3 text-left max-w-[260px] truncate font-semibold" title="{{ $q->question_text }}">
                        {{ $q->question_text }}
                    </td>
                    <td class="py-3.5 px-3 text-left max-w-[200px] truncate text-gray-600" title="{{ $q->correct_answer }}">
                        {{ $q->correct_answer }}
                    </td>
                    <td class="py-3.5 px-3 text-gray-500">
                        {{ $q->difficulty ?? 'Mudah' }}
                    </td>
                    <td class="py-3.5 px-3">
                        <div class="inline-flex items-center gap-2">
                            <button type="button"
                                    onclick='openEditEssay(@json($q), "{{ route('admin.questions.essay.update', $q->id) }}")'
                                    class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-[#1F0B0C] hover:bg-black text-white text-[11px] font-bold rounded-md transition cursor-pointer">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                </svg>
                                EDIT
                            </button>

                            <form action="{{ route('admin.questions.destroy', $q->id) }}" method="POST" class="inline" onsubmit="return confirm('Hapus soal esai ini?')">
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
                    <td colspan="7" class="py-8 text-center text-xs text-gray-500">
                        Belum ada data Soal Menulis Esai. Klik tombol <strong>CREATE</strong> untuk menambahkan soal baru.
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

<!-- Modal Create / Edit Soal Menulis Esai -->
<div id="modalEssay" class="hidden fixed inset-0 bg-black/40 z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-2xl border border-gray-200 max-h-[90vh] overflow-y-auto">
        <h3 id="modalEssayTitle" class="font-heading text-base font-extrabold text-[#7A1E24] mb-4">Tambah Soal Menulis Esai</h3>

        <form id="formEssay" action="{{ route('admin.questions.essay.store') }}" method="POST" class="space-y-3 text-xs">
            @csrf
            <input type="hidden" name="_method" id="formEssayMethod" value="POST">

            <div class="grid grid-cols-3 gap-3">
                <div>
                    <label class="block font-semibold text-gray-700 mb-1">Level Number <span class="text-red-500">*</span></label>
                    <input type="number" name="level_number" id="essayLevel" min="1" value="1" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-[#7A1E24]">
                </div>
                <div>
                    <label class="block font-semibold text-gray-700 mb-1">Jenis Esai</label>
                    <select name="category" id="essayCategory" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-[#7A1E24]">
                        <option value="Paragraf Deskripsi">Paragraf Deskripsi</option>
                        <option value="Paragraf Narasi">Paragraf Narasi</option>
                        <option value="Paragraf Argumentasi">Paragraf Argumentasi</option>
                    </select>
                </div>
                <div>
                    <label class="block font-semibold text-gray-700 mb-1">Difficulty</label>
                    <select name="difficulty" id="essayDifficulty" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-[#7A1E24]">
                        <option value="Mudah">Mudah</option>
                        <option value="Sedang">Sedang</option>
                        <option value="Sulit">Sulit</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="block font-semibold text-gray-700 mb-1">Teks Stimulus / Ilustrasi Situasi (Opsional)</label>
                <textarea name="reading_passage" id="essayPassage" rows="2" placeholder="Masukkan pengantar situasi jika ada (disimpan ke reading_passage)..." class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-[#7A1E24] resize-none"></textarea>
            </div>

            <div>
                <label class="block font-semibold text-gray-700 mb-1">Instruksi / Soal Menulis Esai (Question Text) <span class="text-red-500">*</span></label>
                <textarea name="question_text" id="essayQuestion" rows="3" required placeholder="Contoh: Tuliskan satu paragraf pendek mengenai pengalaman liburan bersama keluarga dengan memperhatikan tanda baca yang benar!" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-[#7A1E24] resize-none"></textarea>
            </div>

            <div>
                <label class="block font-semibold text-gray-700 mb-1">Kata Kunci Penilaian / Contoh Jawaban (Correct Answer) <span class="text-red-500">*</span></label>
                <textarea name="correct_answer" id="essayCorrect" rows="2" required placeholder="Contoh kata kunci: liburan, keluarga, berangkat, senang (atau contoh paragraf referensi)" class="w-full px-3 py-2 border border-emerald-400 bg-emerald-50/40 rounded-lg focus:outline-none focus:border-[#7A1E24] resize-none"></textarea>
            </div>

            <div class="flex justify-end gap-2 pt-3">
                <button type="button" onclick="closeModal('modalEssay')" class="px-4 py-2 border border-gray-300 rounded-lg font-semibold cursor-pointer">Batal</button>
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

    function openCreateEssay() {
        document.getElementById('modalEssayTitle').innerText = 'Tambah Soal Menulis Esai';
        document.getElementById('formEssay').action = "{{ route('admin.questions.essay.store') }}";
        document.getElementById('formEssayMethod').value = 'POST';
        document.getElementById('essayLevel').value = 1;
        document.getElementById('essayCategory').value = 'Paragraf Deskripsi';
        document.getElementById('essayDifficulty').value = 'Mudah';
        document.getElementById('essayPassage').value = '';
        document.getElementById('essayQuestion').value = '';
        document.getElementById('essayCorrect').value = '';
        openModal('modalEssay');
    }

    function openEditEssay(data, updateUrl) {
        document.getElementById('modalEssayTitle').innerText = 'Edit Soal Menulis Esai';
        document.getElementById('formEssay').action = updateUrl;
        document.getElementById('formEssayMethod').value = 'PUT';
        document.getElementById('essayLevel').value = data.level_number || 1;
        document.getElementById('essayCategory').value = data.category || 'Paragraf Deskripsi';
        document.getElementById('essayDifficulty').value = data.difficulty || 'Mudah';
        document.getElementById('essayPassage').value = data.reading_passage || '';
        document.getElementById('essayQuestion').value = data.question_text || '';
        document.getElementById('essayCorrect').value = data.correct_answer || '';
        openModal('modalEssay');
    }
</script>
@endpush