@extends('layouts.admin')

@section('title', 'Dashboard Admin')

@section('content')
<div class="w-full space-y-6">

    <!-- Welcome Banner Card -->
    @php
        $currentUser = Auth::user();
        $userName = $currentUser->nama_lengkap ?? 'Admin Syntax Rush';
        $userInitial = strtoupper(substr($userName, 0, 1));
        $userRole = strtoupper($currentUser->role ?? 'ADMIN');
        $weeklyActivityTotal = array_sum($activityCounts ?? []);
        $totalMaterialQuestions = ($spokCount ?? 0) + ($readingCount ?? 0) + ($essayCount ?? 0);
    @endphp

    <div class="w-full bg-white border border-gray-200 rounded-2xl shadow-[0_4px_20px_rgba(0,0,0,0.05)] px-6 py-4 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
        <div class="flex items-center gap-4">
            <!-- Lingkaran Inisial -->
            <div class="w-11 h-11 rounded-full bg-[#F7ECEC] border-2 border-[#7A1E24] text-[#7A1E24] flex items-center justify-center font-heading font-extrabold text-base shrink-0">
                {{ $userInitial }}
            </div>

            <!-- Teks Sapaan & Badge Role -->
            <div class="flex flex-wrap items-center gap-2.5">
                <h2 class="font-heading text-base font-extrabold text-[#1F1210]">
                    Halo, {{ $userName }}!
                </h2>
                <span class="px-3 py-0.5 bg-[#7A1E24] text-white text-[10px] font-extrabold uppercase tracking-wider rounded-full">
                    {{ $userRole }}
                </span>
            </div>
        </div>

        <!-- Indikator Status Server -->
        <div class="px-4 py-1.5 bg-[#FAF7F2] border border-[#E8DDD0] rounded-lg text-[11px] font-semibold text-gray-500 flex items-center gap-1.5 shrink-0">
            <span>Status Server:</span>
            <span class="inline-flex items-center gap-1 font-bold text-emerald-600">
                <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                Online
            </span>
        </div>
    </div>

    <!-- 3 Kartu Statistik Utama dari Database -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
        <!-- Kartu USER -->
        <div class="bg-white border border-gray-200 rounded-2xl shadow-[0_8px_25px_rgba(0,0,0,0.08)] p-6 flex items-center justify-between">
            <div>
                <p class="text-[11px] font-bold text-gray-400 uppercase tracking-wider">TOTAL USER / PEMAIN</p>
                <h2 class="font-heading text-3xl font-extrabold text-[#1F1210] mt-1">{{ number_format($totalPlayers) }}</h2>
                <p class="text-[11px] text-emerald-600 font-semibold mt-1">Siswa terdaftar</p>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-[#FAF7F2] border border-[#E2D5C8] flex items-center justify-center text-[#7A1E24]">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
            </div>
        </div>

        <!-- Kartu SOAL -->
        <div class="bg-white border border-gray-200 rounded-2xl shadow-[0_8px_25px_rgba(0,0,0,0.08)] p-6 flex items-center justify-between">
            <div>
                <p class="text-[11px] font-bold text-gray-400 uppercase tracking-wider">BANK SOAL AKTIF</p>
                <h2 class="font-heading text-3xl font-extrabold text-[#1F1210] mt-1">{{ number_format($totalQuestions) }}</h2>
                <p class="text-[11px] text-[#7A1E24] font-semibold mt-1">SPOK, Membaca & Esai</p>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-[#FAF7F2] border border-[#E2D5C8] flex items-center justify-center text-[#7A1E24]">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
            </div>
        </div>

        <!-- Kartu MAIN -->
        <div class="bg-white border border-gray-200 rounded-2xl shadow-[0_8px_25px_rgba(0,0,0,0.08)] p-6 flex items-center justify-between">
            <div>
                <p class="text-[11px] font-bold text-gray-400 uppercase tracking-wider">TOTAL SESI BERMAIN</p>
                <h2 class="font-heading text-3xl font-extrabold text-[#1F1210] mt-1">{{ number_format($totalSessions) }}</h2>
                <p class="text-[11px] text-blue-600 font-semibold mt-1">Riwayat Sesi Game</p>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-[#FAF7F2] border border-[#E2D5C8] flex items-center justify-center text-[#7A1E24]">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
        </div>
    </div>

    <!-- 2 Grafik Chart.js -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Grafik Batang: Aktivitas Pemain 7 Hari Terakhir -->
        <div class="lg:col-span-2 bg-white border border-gray-200 rounded-2xl shadow-[0_8px_25px_rgba(0,0,0,0.08)] p-6">
            <div class="flex items-center justify-between gap-2 mb-4">
                <div>
                    <h3 class="font-heading text-sm font-extrabold text-[#1F1210]">Aktivitas Pemain (7 Hari Terakhir)</h3>
                    <p class="text-[11px] text-gray-400 mt-0.5">Total aktivitas 7 hari: <span class="font-bold text-[#7A1E24]">{{ number_format($weeklyActivityTotal) }} sesi</span></p>
                </div>
                <span class="px-3 py-1 bg-[#FAF7F2] text-[#7A1E24] text-[10px] font-bold rounded-full shrink-0">Sesi Permainan</span>
            </div>
            <div class="h-64">
                <canvas id="activityChart"></canvas>
            </div>
        </div>

        <!-- Grafik Donat: Distribusi Materi Soal -->
        <div class="bg-white border border-gray-200 rounded-2xl shadow-[0_8px_25px_rgba(0,0,0,0.08)] p-6">
            <div class="flex items-center justify-between gap-2 mb-4">
                <div>
                    <h3 class="font-heading text-sm font-extrabold text-[#1F1210]">Distribusi Materi Soal</h3>
                    <p class="text-[11px] text-gray-400 mt-0.5">Total materi terpetakan: <span class="font-bold text-[#1F1210]">{{ number_format($totalMaterialQuestions) }}</span></p>
                </div>
                <span class="px-3 py-1 bg-gray-100 text-gray-600 text-[10px] font-bold rounded-full shrink-0">Kategori</span>
            </div>
            <div class="h-64 flex items-center justify-center">
                <canvas id="questionDistChart"></canvas>
            </div>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const dayMapId = {
        'Mon': 'Sen',
        'Tue': 'Sel',
        'Wed': 'Rab',
        'Thu': 'Kam',
        'Fri': 'Jum',
        'Sat': 'Sab',
        'Sun': 'Min'
    };

    const rawActivityLabels = @json($activityLabels);
    const activityLabels = rawActivityLabels.map(lbl => dayMapId[lbl] || lbl);
    const activityCounts = @json($activityCounts).map(n => Number(n) || 0);
    const questionCounts = [
        Number({{ $spokCount ?? 0 }}),
        Number({{ $readingCount ?? 0 }}),
        Number({{ $essayCount ?? 0 }})
    ];
    const maxActivityVal = Math.max(...activityCounts, 0);

    // 1. Bar Chart Aktivitas Pemain
    new Chart(document.getElementById('activityChart'), {
        type: 'bar',
        data: {
            labels: activityLabels,
            datasets: [{
                label: 'Jumlah Sesi Main',
                data: activityCounts,
                backgroundColor: '#7A1E24',
                hoverBackgroundColor: '#5B1419',
                borderRadius: 8,
                barThickness: 28
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    callbacks: {
                        label: ctx => ` ${ctx.parsed.y} sesi bermain`
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    suggestedMax: maxActivityVal === 0 ? 5 : maxActivityVal + 1,
                    ticks: {
                        stepSize: maxActivityVal <= 5 ? 1 : undefined,
                        precision: 0
                    }
                },
                x: {
                    grid: { display: false }
                }
            }
        }
    });

    // 2. Doughnut Chart Distribusi Soal
    new Chart(document.getElementById('questionDistChart'), {
        type: 'doughnut',
        data: {
            labels: ['Susun SPOK', 'Membaca & Kuis', 'Menulis Esai'],
            datasets: [{
                data: questionCounts,
                backgroundColor: ['#7A1E24', '#1F0B0C', '#D97706'],
                borderWidth: 2,
                borderColor: '#FFFFFF'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '65%',
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: { boxWidth: 12, font: { size: 11 } }
                },
                tooltip: {
                    callbacks: {
                        label: ctx => {
                            const sum = ctx.dataset.data.reduce((a, b) => a + b, 0);
                            const pct = sum > 0 ? Math.round((ctx.parsed / sum) * 100) : 0;
                            return ` ${ctx.label}: ${ctx.parsed} soal (${pct}%)`;
                        }
                    }
                }
            }
        }
    });
</script>
@endpush