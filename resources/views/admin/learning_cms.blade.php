@extends('layouts.admin')

@section('title', 'Learning CMS Page')

@section('content')
<div class="w-full space-y-6">

    <!-- Notifikasi Sukses / Error Validasi -->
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

    <!-- Search & Create Bar -->
    <div class="flex flex-col sm:flex-row items-center gap-4">
        <div class="relative flex-1 w-full">
            <span class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-gray-400">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 11a6 6 0 11-12 0 6 6 0 0112 0z"/>
                </svg>
            </span>
            <input type="text" id="searchCms" onkeyup="filterCms()"
                   placeholder="Cari judul, subjudul, atau tingkat kesulitan materi..."
                   class="w-full pl-11 pr-4 py-2.5 text-xs bg-white border border-gray-300 rounded-full shadow-sm focus:outline-none focus:border-[#7A1E24]">
        </div>

        <button type="button" onclick="openCreateCmsModal()"
                class="px-7 py-2.5 bg-[#7A1E24] hover:bg-[#61161B] text-white text-xs font-bold rounded-full shadow-md transition cursor-pointer shrink-0">
            CREATE
        </button>
    </div>

    <!-- Grid Cards dari Database learning_modules -->
    <div id="cmsGrid" class="w-full grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse ($modules as $mod)
        @php
            $diffLabel = match ($mod->difficulty) {
                'Sulit', 'hard' => 'Sulit',
                'Sedang', 'medium' => 'Sedang',
                default => 'Mudah',
            };
            $diffBadgeClass = match ($diffLabel) {
                'Sulit' => 'bg-red-600 text-white',
                'Sedang' => 'bg-amber-500 text-white',
                default => 'bg-blue-600 text-white',
            };

            // Pilih fallback gambar sesuai kategori materi jika cover upload hilang setelah redeploy
            $titleLower = strtolower(($mod->title ?? '') . ' ' . ($mod->subtitle ?? ''));
            if (str_contains($titleLower, 'esai') || str_contains($titleLower, 'menulis')) {
                $fallbackCover = asset('images/LKPD_Menulis.png');
            } elseif (str_contains($titleLower, 'ide pokok') || str_contains($titleLower, 'membaca')) {
                $fallbackCover = asset('images/LKPD_Membaca.png');
            } else {
                $fallbackCover = asset('images/LKPD_SPOK.png');
            }

            $rawCover = trim((string) ($mod->cover_image ?? ''));
            if ($rawCover === '') {
                $coverUrl = $fallbackCover;
            } elseif (str_starts_with($rawCover, 'http://') || str_starts_with($rawCover, 'https://') || str_starts_with($rawCover, 'data:')) {
                $coverUrl = $rawCover;
            } elseif (str_starts_with($rawCover, 'images/')) {
                $coverUrl = asset($rawCover);
            } else {
                $coverUrl = url('media/' . ltrim($rawCover, '/'));
            }
        @endphp
        <div class="cms-card bg-white border border-gray-200 rounded-2xl shadow-[0_8px_25px_rgba(0,0,0,0.08)] p-4 flex flex-col">
            <!-- Thumbnail Poster LKPD + Badge Status & Difficulty -->
            <div class="relative w-full h-48 rounded-xl overflow-hidden bg-emerald-50 mb-3.5 border border-gray-200">
                <img src="{{ $coverUrl }}"
                     onerror="this.onerror=null;this.src='{{ asset('images/LKPD_SPOK.png') }}';"
                     alt="{{ $mod->title }}"
                     class="w-full h-full object-cover">

                <!-- Badge Difficulty (Kiri Atas) -->
                <span class="absolute top-2.5 left-2.5 px-2.5 py-1 rounded-full text-[10px] font-bold uppercase shadow-sm {{ $diffBadgeClass }}">
                    {{ $diffLabel }}
                </span>

                <!-- Badge Status Tampil di Aplikasi (Kanan Atas) -->
                <span class="absolute top-2.5 right-2.5 px-2.5 py-1 rounded-full text-[10px] font-bold shadow-sm flex items-center gap-1.5 {{ $mod->is_published ? 'bg-emerald-600 text-white' : 'bg-gray-800/80 text-white' }}">
                    <span class="w-1.5 h-1.5 rounded-full {{ $mod->is_published ? 'bg-white animate-pulse' : 'bg-gray-400' }}"></span>
                    <span>{{ $mod->is_published ? 'Tampil di App' : 'Belum Di-share' }}</span>
                </span>
            </div>

            <!-- Title, Subtitle & Ringkasan Description -->
            <div class="mb-3">
                <h3 class="font-heading text-xs font-extrabold text-[#1F1210]">{{ $mod->title }}</h3>
                @if ($mod->subtitle)
                    <p class="text-[11px] font-semibold text-[#7A1E24] mt-0.5">{{ $mod->subtitle }}</p>
                @endif
                @if ($mod->description)
                    <p class="text-[11px] text-gray-500 mt-1 line-clamp-2">{{ $mod->description }}</p>
                @endif
            </div>

            <!-- Card Footer: Link File Asli + Action Buttons (SHARE, EDIT, DELETE) -->
            <div class="flex items-center justify-between gap-1.5 mt-auto pt-2 border-t border-gray-100">
                <div>
                    @if ($mod->file_path)
                        <a href="{{ url('media/' . ltrim($mod->file_path, '/')) }}" target="_blank" download
                           class="inline-flex items-center gap-1 text-[10px] font-bold text-[#7A1E24] hover:underline">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                            </svg>
                            <span>File Asli</span>
                        </a>
                    @else
                        <span class="text-[10px] text-gray-400 italic">Tanpa file</span>
                    @endif
                </div>

                <div class="flex items-center gap-1.5">
                    <!-- Form Toggle SHARE ke Aplikasi -->
                    <form action="{{ route('admin.cms.toggle', $mod->id) }}" method="POST" class="inline">
                        @csrf
                        @method('PATCH')
                        <button type="submit"
                                title="Tampilkan / Sembunyikan di Aplikasi Mobile"
                                class="inline-flex items-center gap-1 px-2.5 py-1.5 {{ $mod->is_published ? 'bg-emerald-600 hover:bg-emerald-700' : 'bg-blue-600 hover:bg-blue-700' }} text-white text-[10px] font-bold rounded-md transition cursor-pointer">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z"/>
                            </svg>
                            <span>{{ $mod->is_published ? 'SHARED' : 'SHARE' }}</span>
                        </button>
                    </form>

                    <!-- Tombol EDIT -->
                    <button type="button"
                            onclick='openEditCmsModal(@json($mod), "{{ route('admin.cms.update', $mod->id) }}")'
                            class="inline-flex items-center gap-1 px-2.5 py-1.5 bg-[#1F0B0C] hover:bg-black text-white text-[10px] font-bold rounded-md transition cursor-pointer">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                        </svg>
                        EDIT
                    </button>

                    <!-- Form DELETE -->
                    <form action="{{ route('admin.cms.destroy', $mod->id) }}" method="POST" class="inline" onsubmit="return confirm('Hapus materi LKPD ini beserta file aslinya?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                class="inline-flex items-center gap-1 px-2.5 py-1.5 bg-[#7A1E24] hover:bg-[#61161B] text-white text-[10px] font-bold rounded-md transition cursor-pointer">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                            </svg>
                            DELETE
                        </button>
                    </form>
                </div>
            </div>
        </div>
        @empty
        <div class="col-span-full bg-white border border-gray-200 rounded-2xl p-10 text-center text-xs text-gray-500">
            Belum ada data modul pembelajaran di tabel <code class="font-bold text-[#7A1E24]">learning_modules</code>. Klik tombol <strong>CREATE</strong> untuk menambahkan materi pertama.
        </div>
        @endforelse
    </div>

</div>

<!-- Modal Create / Edit Materi -->
<div id="modalCms" class="hidden fixed inset-0 bg-black/40 z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl border border-gray-200 max-h-[90vh] overflow-y-auto">
        <h3 id="modalCmsTitle" class="font-heading text-base font-extrabold text-[#7A1E24] mb-4">Tambah Materi LKPD</h3>

        <form id="formCms" action="{{ route('admin.cms.store') }}" method="POST" enctype="multipart/form-data" class="space-y-3 text-xs">
            @csrf
            <input type="hidden" name="_method" id="formCmsMethod" value="POST">

            <div>
                <label class="block font-semibold text-gray-700 mb-1">Judul Materi (Title) <span class="text-red-500">*</span></label>
                <input type="text" name="title" id="cmsTitle" required placeholder="Contoh: LKPD Bahasa Indonesia"
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-[#7A1E24]">
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block font-semibold text-gray-700 mb-1">Subjudul / Kelas (Subtitle)</label>
                    <input type="text" name="subtitle" id="cmsSubtitle" placeholder="Contoh: Kelas III - S.P.O.K"
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-[#7A1E24]">
                </div>
                <div>
                    <label class="block font-semibold text-gray-700 mb-1">Tingkat Kesulitan (Difficulty)</label>
                    <select name="difficulty" id="cmsDifficulty" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-[#7A1E24]">
                        <option value="Mudah">Mudah</option>
                        <option value="Sedang">Sedang</option>
                        <option value="Sulit">Sulit</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="block font-semibold text-gray-700 mb-1">Deskripsi / Isi Ringkasan Materi (Description)</label>
                <textarea name="description" id="cmsDescription" rows="3" placeholder="Tuliskan deskripsi atau isi materi pembelajaran..."
                          class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-[#7A1E24] resize-none"></textarea>
            </div>

            <div>
                <label class="block font-semibold text-gray-700 mb-1">Cover Gambar (Cover Image)</label>
                <input type="file" name="cover_image" accept="image/*" class="w-full px-3 py-1.5 border border-gray-300 rounded-lg">
            </div>

            <div>
                <label class="block font-semibold text-gray-700 mb-1">File Materi Asli (PDF / DOCX / PPTX - Maks. 10MB)</label>
                <input type="file" name="file_path" accept=".pdf,.doc,.docx,.ppt,.pptx,.zip" class="w-full px-3 py-1.5 border border-gray-300 rounded-lg">
                <p id="cmsCurrentFile" class="hidden text-[10px] text-emerald-700 font-semibold mt-1"></p>
            </div>

            <div class="flex items-center gap-2 pt-1">
                <input type="checkbox" name="is_published" id="cmsIsPublished" value="1" checked class="rounded text-[#7A1E24] focus:ring-[#7A1E24]">
                <label for="cmsIsPublished" class="font-semibold text-gray-700 cursor-pointer">Langsung share & tampilkan di aplikasi mobile</label>
            </div>

            <div class="flex justify-end gap-2 pt-3">
                <button type="button" onclick="closeModal('modalCms')" class="px-4 py-2 border border-gray-300 rounded-lg font-semibold cursor-pointer">Batal</button>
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

    function openCreateCmsModal() {
        document.getElementById('modalCmsTitle').innerText = 'Tambah Materi LKPD';
        document.getElementById('formCms').action = "{{ route('admin.cms.store') }}";
        document.getElementById('formCmsMethod').value = 'POST';
        document.getElementById('cmsTitle').value = '';
        document.getElementById('cmsSubtitle').value = '';
        document.getElementById('cmsDescription').value = '';
        document.getElementById('cmsDifficulty').value = 'Mudah';
        document.getElementById('cmsIsPublished').checked = true;
        document.getElementById('cmsCurrentFile').classList.add('hidden');
        openModal('modalCms');
    }

    function openEditCmsModal(data, updateUrl) {
        document.getElementById('modalCmsTitle').innerText = 'Edit Materi LKPD';
        document.getElementById('formCms').action = updateUrl;
        document.getElementById('formCmsMethod').value = 'PUT';
        document.getElementById('cmsTitle').value = data.title || '';
        document.getElementById('cmsSubtitle').value = data.subtitle || '';
        document.getElementById('cmsDescription').value = data.description || '';

        const diffMap = { easy: 'Mudah', medium: 'Sedang', hard: 'Sulit' };
        document.getElementById('cmsDifficulty').value = diffMap[data.difficulty] || data.difficulty || 'Mudah';
        document.getElementById('cmsIsPublished').checked = Boolean(data.is_published);

        const fileHint = document.getElementById('cmsCurrentFile');
        if (data.file_path) {
            fileHint.innerText = 'File tersimpan saat ini: ' + data.file_path.split('/').pop();
            fileHint.classList.remove('hidden');
        } else {
            fileHint.classList.add('hidden');
        }

        openModal('modalCms');
    }

    function filterCms() {
        const q = document.getElementById('searchCms').value.toLowerCase();
        document.querySelectorAll('.cms-card').forEach(card => {
            card.style.display = card.innerText.toLowerCase().includes(q) ? '' : 'none';
        });
    }
</script>
@endpush