@extends('layouts.admin')

@section('title', 'Control Page')

@section('content')
<div class="w-full space-y-5">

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

    <div class="w-full grid grid-cols-1 xl:grid-cols-2 gap-6 items-start">

        <!-- LEFT COLUMN: LEADERBOARD (DARI TABEL users) -->
        <div class="w-full min-w-0 bg-white border border-gray-200 rounded-3xl shadow-[0_8px_25px_rgba(0,0,0,0.08)] p-5 sm:p-6 flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between gap-2 mb-5">
                    <h2 class="font-heading text-base font-extrabold tracking-wide">
                        <span class="text-[#1F1210]">L</span><span class="text-[#7A1E24]">EADERBOARD</span>
                    </h2>
                    <span class="px-3 py-1 bg-[#FAF7F2] border border-[#E2D5C8] text-[#7A1E24] text-[10px] font-bold rounded-full shrink-0">
                        Periode Bulanan
                    </span>
                </div>

                <div class="space-y-3" id="leaderboardList">
                    @forelse ($leaderboard as $index => $player)
                    @php
                        $rank = ($leaderboard->currentPage() - 1) * $leaderboard->perPage() + $index + 1;
                    @endphp
                    <div class="bg-white border border-gray-200 rounded-xl shadow-[0_3px_12px_rgba(0,0,0,0.06)] px-4 py-3 flex items-center justify-between gap-3">
                        <div class="flex items-center gap-3.5 min-w-0">
                            <span class="font-heading font-extrabold text-sm text-[#1F1210] w-5 text-center shrink-0">{{ $rank }}</span>
                            <div class="w-8 h-8 rounded-full bg-[#1F0B0C] text-white flex items-center justify-center text-xs font-bold shrink-0">
                                {{ strtoupper(substr($player->nama_lengkap ?? 'U', 0, 1)) }}
                            </div>
                            <span class="text-xs font-bold text-[#1F1210] truncate">{{ $player->nama_lengkap }}</span>
                        </div>

                        <span class="px-3.5 py-1 bg-[#1F0B0C] text-white text-[11px] font-bold rounded-md xp-badge shrink-0">
                            {{ $player->xp_point ?? 0 }}
                        </span>
                    </div>
                    @empty
                    <div class="bg-gray-50 border border-dashed border-gray-300 rounded-xl p-6 text-center text-xs text-gray-500">
                        Belum ada data pemain aktif pada tabel <code class="font-bold text-[#7A1E24]">users</code>.
                    </div>
                    @endforelse
                </div>
            </div>

            <!-- Bottom Info Auto-Reset 1 Bulan & Pagination Database -->
            <div class="flex items-center justify-between gap-2 mt-6 pt-3 border-t border-gray-100">
                <div class="inline-flex items-center gap-2 text-[11px] font-medium text-gray-500">
                    <svg class="w-4 h-4 text-[#7A1E24] shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    <span>Auto-reset otomatis setiap <strong class="text-[#1F1210]">1 bulan</strong></span>
                </div>

                <div class="flex items-center gap-2 shrink-0">
                    @if ($leaderboard->onFirstPage())
                        <span class="w-8 h-8 rounded-full border border-gray-200 bg-gray-50 flex items-center justify-center text-gray-300 cursor-not-allowed">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
                            </svg>
                        </span>
                    @else
                        <a href="{{ $leaderboard->previousPageUrl() }}"
                           class="w-8 h-8 rounded-full border border-gray-300 bg-white flex items-center justify-center text-gray-600 hover:bg-gray-50 shadow-sm">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
                            </svg>
                        </a>
                    @endif

                    @if ($leaderboard->hasMorePages())
                        <a href="{{ $leaderboard->nextPageUrl() }}"
                           class="w-8 h-8 rounded-full border border-gray-300 bg-white flex items-center justify-center text-gray-600 hover:bg-gray-50 shadow-sm">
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

        <!-- RIGHT COLUMN: DAILY CHALLENGES (DARI TABEL daily_challenges & user_daily_progress) -->
        <div class="w-full min-w-0 bg-white border border-gray-200 rounded-3xl shadow-[0_8px_25px_rgba(0,0,0,0.08)] p-5 sm:p-6 flex flex-col justify-between">
            <div>
                <div class="flex flex-wrap items-center justify-between gap-2 mb-5">
                    <h2 class="font-heading text-base font-extrabold tracking-wide">
                        <span class="text-[#1F1210]">D</span><span class="text-[#7A1E24]">AILY CHALLENGES</span>
                    </h2>

                    @if (in_array(Auth::user()->role, ['Superadmin', 'Admin']))
                    <button type="button" onclick="openCreateQuestModal()"
                            class="px-4 py-2 bg-[#7A1E24] hover:bg-[#61161B] text-white text-xs font-bold rounded-full shadow-md transition cursor-pointer shrink-0">
                        + Tambah Quest
                    </button>
                    @endif
                </div>

                <div class="space-y-3">
                    @forelse ($challenges as $quest)
                    @php
                        // Hitung tier peti langsung dari nominal reward_amount
                        $rewardAmt = (int) ($quest->reward_amount ?? 0);

                        if ($rewardAmt >= 100) {
                            $chestImage = asset('images/KotakEmas.png');
                            $chestLabel = 'Chest Emas';
                        } elseif ($rewardAmt >= 50) {
                            $chestImage = asset('images/KotakPerak.png');
                            $chestLabel = 'Chest Perak / Silver';
                        } else {
                            $chestImage = asset('images/KotakPerunggu.png');
                            $chestLabel = 'Chest Perunggu';
                        }

                        // Toggle hijau menyala untuk 3 quest yang terpilih otomatis hari ini
                        $isTodayQuest = isset($quest->is_today_selected)
                            ? (bool) $quest->is_today_selected
                            : (bool) $quest->is_active;
                    @endphp
                    <div class="bg-white border border-gray-200 rounded-xl shadow-[0_3px_12px_rgba(0,0,0,0.06)] px-3.5 py-3 flex flex-wrap sm:flex-nowrap items-center justify-between gap-2.5">
                        <!-- Kiri: Ikon + Judul + Bar Progres -->
                        <div class="flex items-center gap-2.5 flex-1 min-w-0 w-full sm:w-auto">
                            <div class="w-8 h-8 rounded-lg bg-[#FAF7F2] border border-[#E2D5C8] flex items-center justify-center text-[#7A1E24] shrink-0">
                                @if (($quest->icon_type ?? 'clock') === 'spok')
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M11 4a2 2 0 114 0v1a1 1 0 001 1h3a1 1 0 011 1v3a1 1 0 01-1 1h-1a2 2 0 100 4h1a1 1 0 011 1v3a1 1 0 01-1 1h-3a1 1 0 01-1-1v-1a2 2 0 10-4 0v1a1 1 0 01-1 1H7a1 1 0 01-1-1v-3a1 1 0 00-1-1H4a2 2 0 110-4h1a1 1 0 001-1V7a1 1 0 011-1h3a1 1 0 001-1V4z"/>
                                    </svg>
                                @elseif (($quest->icon_type ?? 'clock') === 'reading')
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                                    </svg>
                                @elseif (($quest->icon_type ?? 'clock') === 'essay')
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/>
                                    </svg>
                                @elseif (($quest->icon_type ?? 'clock') === 'streak')
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 18.657A8 8 0 016.343 7.343S7 9 9 10c0-2 .5-5 2.986-7C14 5 16.09 5.777 17.656 7.343A7.975 7.975 0 0120 13a7.975 7.975 0 01-2.343 5.657z"/>
                                    </svg>
                                @else
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                @endif
                            </div>

                            <div class="flex-1 min-w-0">
                                <p class="text-xs font-bold text-[#1F1210] truncate" title="{{ $quest->title }}">{{ $quest->title }}</p>
                                <div class="w-full h-3 bg-gray-200 rounded-full mt-1.5 overflow-hidden relative">
                                    <div class="h-full bg-[#7A1E24] rounded-full" style="width: {{ $quest->display_percent }}%;"></div>
                                    <span class="absolute inset-0 flex items-center justify-center text-[8px] font-bold {{ $quest->display_percent > 45 ? 'text-white drop-shadow' : 'text-[#1F1210]' }}">
                                        {{ $quest->display_current }}/{{ $quest->target_value }}
                                    </span>
                                </div>
                            </div>
                        </div>

                        <!-- Kanan: Reward Info + Gambar Chest + Toggle Sistem + Edit/Delete -->
                        <div class="flex items-center justify-end gap-1.5 shrink-0 ml-auto">
                            <span class="text-[10px] font-bold text-gray-500 whitespace-nowrap">
                                +{{ $rewardAmt }} {{ strtoupper($quest->reward_type ?? 'XP') }}
                            </span>

                            <img src="{{ $chestImage }}"
                                 alt="{{ $chestLabel }}"
                                 title="{{ $chestLabel }} (+{{ $rewardAmt }} {{ strtoupper($quest->reward_type ?? 'XP') }})"
                                 class="w-6 h-6 object-contain shrink-0">

                            <label class="relative inline-flex items-center cursor-not-allowed opacity-85 shrink-0" title="{{ $isTodayQuest ? 'Aktif terpilih di aplikasi hari ini (3 quest/hari)' : 'Kandidat rotasi harian otomatis' }}">
                                <input type="checkbox" class="sr-only peer" {{ $isTodayQuest ? 'checked' : '' }} disabled>
                                <div class="w-8 h-4 bg-gray-300 rounded-full peer peer-checked:bg-emerald-500 after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-3 after:w-3 after:transition-all peer-checked:after:translate-x-4"></div>
                            </label>

                            @if (in_array(Auth::user()->role, ['Superadmin', 'Admin']))
                            <button type="button"
                                    onclick='openEditQuestModal(@json($quest), "{{ route('admin.control.challenges.update', $quest->id) }}")'
                                    title="Edit Quest"
                                    class="p-1.5 bg-[#1F0B0C] hover:bg-black text-white rounded-md transition cursor-pointer shrink-0">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                </svg>
                            </button>

                            <form action="{{ route('admin.control.challenges.destroy', $quest->id) }}" method="POST" class="inline shrink-0" onsubmit="return confirm('Hapus Daily Quest ini dari daftar?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        title="Hapus Quest"
                                        class="p-1.5 bg-[#7A1E24] hover:bg-[#61161B] text-white rounded-md transition cursor-pointer">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                    </svg>
                                </button>
                            </form>
                            @endif
                        </div>
                    </div>
                    @empty
                    <div class="bg-gray-50 border border-dashed border-gray-300 rounded-xl p-6 text-center text-xs text-gray-500">
                        Belum ada daftar misi di tabel <code class="font-bold text-[#7A1E24]">daily_challenges</code>.
                        @if (in_array(Auth::user()->role, ['Superadmin', 'Admin']))
                            Klik <strong>+ TAMBAH QUEST</strong> untuk membuat misi baru.
                        @endif
                    </div>
                    @endforelse
                </div>
            </div>

            <div class="mt-6 pt-3 border-t border-gray-100 text-[11px] font-medium text-gray-500">
                Sistem otomatis memilih <strong class="text-[#1F1210]">3 quest acak setiap hari</strong> untuk ditampilkan di aplikasi siswa.
            </div>
        </div>

    </div>
</div>

@if (in_array(Auth::user()->role, ['Superadmin', 'Admin']))
<!-- Modal Tambah / Edit Daily Quest -->
<div id="modalQuest" class="hidden fixed inset-0 bg-black/40 z-[60] flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl border border-gray-200">
        <h3 id="modalQuestTitle" class="font-heading text-base font-extrabold text-[#7A1E24] mb-4">Tambah Daily Quest</h3>

        <form id="formQuest" action="{{ route('admin.control.challenges.store') }}" method="POST" class="space-y-3 text-xs">
            @csrf
            <input type="hidden" name="_method" id="formQuestMethod" value="POST">

            <div>
                <label class="block font-semibold text-gray-700 mb-1">Judul Misi (Title) <span class="text-red-500">*</span></label>
                <input type="text" name="title" id="questTitle" required placeholder="Contoh: Selesaikan 5 Soal Susun SPOK"
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-[#7A1E24]">
            </div>

            <div>
                <label class="block font-semibold text-gray-700 mb-1">Logo / Kategori Misi</label>
                <select name="icon_type" id="questIconType"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-[#7A1E24]">
                    <option value="clock">Jam / Durasi Main</option>
                    <option value="spok">Puzzle / Susun SPOK</option>
                    <option value="reading">Buku / Membaca & Kuis</option>
                    <option value="essay">Pena / Menulis Esai</option>
                    <option value="streak">Api / Streak Harian</option>
                </select>
            </div>

            <div class="grid grid-cols-3 gap-2.5">
                <div>
                    <label class="block font-semibold text-gray-700 mb-1">Target Value <span class="text-red-500">*</span></label>
                    <input type="number" name="target_value" id="questTarget" min="1" value="10" required
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-[#7A1E24]">
                </div>

                <div>
                    <label class="block font-semibold text-gray-700 mb-1">Reward Type</label>
                    <select name="reward_type" id="questRewardType"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-[#7A1E24]">
                        <option value="xp">XP</option>
                        <option value="coin">Coin</option>
                        <option value="badge">Badge</option>
                    </select>
                </div>

                <div>
                    <label class="block font-semibold text-gray-700 mb-1">Reward Amount <span class="text-red-500">*</span></label>
                    <input type="number" name="reward_amount" id="questRewardAmount" min="1" value="50" required
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-[#7A1E24]">
                </div>
            </div>

            <p class="text-[10px] text-gray-500 bg-[#FAF7F2] border border-[#E2D5C8] rounded-lg px-3 py-2">
                Peti hadiah otomatis: <strong>&lt; 50</strong> = Perunggu, <strong>50–99</strong> = Perak, <strong>&ge; 100</strong> = Emas.
            </p>

            <div class="flex items-center gap-2 pt-1">
                <input type="checkbox" name="is_active" id="questIsActive" value="1" checked class="rounded text-[#7A1E24] focus:ring-[#7A1E24]">
                <label for="questIsActive" class="font-semibold text-gray-700 cursor-pointer">Jadikan kandidat rotasi harian</label>
            </div>

            <div class="flex justify-end gap-2 pt-3">
                <button type="button" onclick="closeModal('modalQuest')" class="px-4 py-2 border border-gray-300 rounded-lg font-semibold cursor-pointer">Batal</button>
                <button type="submit" class="px-5 py-2 bg-[#7A1E24] text-white rounded-lg font-semibold cursor-pointer">Simpan Quest</button>
            </div>
        </form>
    </div>
</div>
@endif
@endsection

@push('scripts')
<script>
    function openModal(id) { document.getElementById(id).classList.remove('hidden'); }
    function closeModal(id) { document.getElementById(id).classList.add('hidden'); }

    function openCreateQuestModal() {
        document.getElementById('modalQuestTitle').innerText = 'Tambah Daily Quest';
        document.getElementById('formQuest').action = "{{ route('admin.control.challenges.store') }}";
        document.getElementById('formQuestMethod').value = 'POST';
        document.getElementById('questTitle').value = '';
        document.getElementById('questIconType').value = 'clock';
        document.getElementById('questTarget').value = 10;
        document.getElementById('questRewardType').value = 'xp';
        document.getElementById('questRewardAmount').value = 50;
        document.getElementById('questIsActive').checked = true;
        openModal('modalQuest');
    }

    function openEditQuestModal(data, updateUrl) {
        document.getElementById('modalQuestTitle').innerText = 'Edit Daily Quest';
        document.getElementById('formQuest').action = updateUrl;
        document.getElementById('formQuestMethod').value = 'PUT';
        document.getElementById('questTitle').value = data.title || '';
        document.getElementById('questIconType').value = data.icon_type || 'clock';
        document.getElementById('questTarget').value = data.target_value || 10;
        document.getElementById('questRewardType').value = data.reward_type || 'xp';
        document.getElementById('questRewardAmount').value = data.reward_amount || 50;
        document.getElementById('questIsActive').checked = Boolean(data.is_active);
        openModal('modalQuest');
    }
</script>
@endpush