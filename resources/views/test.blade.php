@extends('layouts.app')

@section('content')

<div class="px-4 py-6 space-y-6">

    {{-- ── PAGE HEADER ── --}}
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-xl font-bold text-slate-800 flex items-center gap-2">
                <span class="w-8 h-8 bg-indigo-600 rounded-lg flex items-center justify-center text-white shadow">
                    <i class="fa-solid fa-chart-bar text-xs"></i>
                </span>
                Statistics
            </h1>
            <p class="text-xs text-slate-500 mt-0.5 ml-10">Library overview · {{ now()->format('d F Y') }}</p>
        </div>
    </div>

    {{-- ── STAT CARDS ── --}}
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 xl:grid-cols-4 gap-4">

        @php
        $cards = [
            ['label'=>'Total Students',    'value'=>$totalStudents,   'icon'=>'fa-user-graduate',      'bg'=>'bg-indigo-50',  'ic'=>'bg-indigo-500',  'text'=>'text-indigo-700'],
            ['label'=>'Book Titles',        'value'=>$totalBooks,      'icon'=>'fa-book',               'bg'=>'bg-blue-50',    'ic'=>'bg-blue-500',    'text'=>'text-blue-700'],
            ['label'=>'Total Copies',       'value'=>$totalCopies,     'icon'=>'fa-copy',               'bg'=>'bg-cyan-50',    'ic'=>'bg-cyan-500',    'text'=>'text-cyan-700'],
            ['label'=>'Available Copies',   'value'=>$availableCopies, 'icon'=>'fa-circle-check',       'bg'=>'bg-emerald-50', 'ic'=>'bg-emerald-500', 'text'=>'text-emerald-700'],
            ['label'=>'Currently Issued',   'value'=>$issuedBooks,     'icon'=>'fa-right-left',         'bg'=>'bg-amber-50',   'ic'=>'bg-amber-500',   'text'=>'text-amber-700'],
            ['label'=>'Returned',           'value'=>$returnedBooks,   'icon'=>'fa-rotate-left',        'bg'=>'bg-green-50',   'ic'=>'bg-green-500',   'text'=>'text-green-700'],
            ['label'=>'Overdue',            'value'=>$overdueBooks,    'icon'=>'fa-triangle-exclamation','bg'=>'bg-red-50',    'ic'=>'bg-red-500',     'text'=>'text-red-700'],
            ['label'=>'Departments',        'value'=>$departments,     'icon'=>'fa-building-columns',   'bg'=>'bg-violet-50',  'ic'=>'bg-violet-500',  'text'=>'text-violet-700'],
        ];
        @endphp

        @foreach($cards as $card)
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm px-5 py-4 flex items-center gap-4
                    hover:shadow-md transition-shadow">
            <div class="w-10 h-10 {{ $card['ic'] }} rounded-xl flex items-center justify-center shadow-sm shrink-0">
                <i class="fa-solid {{ $card['icon'] }} text-white text-sm"></i>
            </div>
            <div>
                <p class="text-[11px] text-slate-500 font-medium leading-none mb-1">{{ $card['label'] }}</p>
                <p class="text-2xl font-bold {{ $card['text'] }} leading-none">{{ number_format($card['value']) }}</p>
            </div>
        </div>
        @endforeach

    </div>

    {{-- ── CHARTS ROW 1: Line + Donut ── --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">

        {{-- Monthly Trend (line) --}}
        <div class="lg:col-span-2 bg-white rounded-xl border border-slate-200 shadow-sm p-5">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <p class="text-sm font-semibold text-slate-800">Issue & Return Trend</p>
                    <p class="text-xs text-slate-400">Last 7 months</p>
                </div>
                <span class="text-xs bg-indigo-50 text-indigo-600 px-2 py-1 rounded-lg font-medium">Monthly</span>
            </div>
            <canvas id="trendChart" height="110"></canvas>
        </div>

        {{-- Donut: Copies status --}}
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-5 flex flex-col">
            <div class="mb-4">
                <p class="text-sm font-semibold text-slate-800">Copies Overview</p>
                <p class="text-xs text-slate-400">Current availability</p>
            </div>
            <div class="flex-1 flex items-center justify-center">
                <canvas id="donutChart" style="max-height:200px"></canvas>
            </div>
            <div class="mt-4 grid grid-cols-3 gap-2 text-center text-xs">
                <div>
                    <div class="w-3 h-3 rounded-full bg-emerald-500 mx-auto mb-1"></div>
                    <p class="text-slate-500">Available</p>
                    <p class="font-bold text-slate-700">{{ $availableCopies }}</p>
                </div>
                <div>
                    <div class="w-3 h-3 rounded-full bg-amber-400 mx-auto mb-1"></div>
                    <p class="text-slate-500">Issued</p>
                    <p class="font-bold text-slate-700">{{ $issuedBooks }}</p>
                </div>
                <div>
                    <div class="w-3 h-3 rounded-full bg-red-400 mx-auto mb-1"></div>
                    <p class="text-slate-500">Overdue</p>
                    <p class="font-bold text-slate-700">{{ $overdueBooks }}</p>
                </div>
            </div>
        </div>

    </div>

    {{-- ── CHARTS ROW 2: Category bar + Dept bar ── --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">

        {{-- Books by Catalog Category --}}
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-5">
            <div class="mb-4">
                <p class="text-sm font-semibold text-slate-800">Books by Catalog Category</p>
                <p class="text-xs text-slate-400">Top 8 categories</p>
            </div>
            <canvas id="categoryChart" height="180"></canvas>
        </div>

        {{-- Books by Department --}}
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-5">
            <div class="mb-4">
                <p class="text-sm font-semibold text-slate-800">Books by Department</p>
                <p class="text-xs text-slate-400">Top 6 departments</p>
            </div>
            <canvas id="deptChart" height="180"></canvas>
        </div>

    </div>

    {{-- ── BOTTOM ROW: Recent activity + Top books ── --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">

        {{-- Recent activity --}}
        <div class="lg:col-span-2 bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
                <p class="text-sm font-semibold text-slate-800">Recent Activity</p>
                <a href="{{ route('issue.index') }}"
                   class="text-xs text-indigo-600 hover:underline">View all →</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-xs">
                    <thead class="bg-slate-50 border-b border-slate-100">
                        <tr>
                            <th class="px-4 py-2.5 text-left font-semibold text-slate-500 uppercase tracking-wide">Student</th>
                            <th class="px-4 py-2.5 text-left font-semibold text-slate-500 uppercase tracking-wide">Book</th>
                            <th class="px-4 py-2.5 text-center font-semibold text-slate-500 uppercase tracking-wide">Status</th>
                            <th class="px-4 py-2.5 text-left font-semibold text-slate-500 uppercase tracking-wide">Date</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($recentIssues as $issue)
                        <tr class="hover:bg-slate-50 transition-colors">
                            <td class="px-4 py-2.5 font-medium text-slate-700">
                                {{ $issue->student->name ?? '—' }}
                            </td>
                            <td class="px-4 py-2.5 text-slate-500 max-w-45 truncate"
                                title="{{ $issue->book->book->title ?? '' }}">
                                {{ $issue->book->book->title ?? '—' }}
                            </td>
                            <td class="px-4 py-2.5 text-center">
                                @if($issue->status === 'issued')
                                    <span class="inline-block bg-amber-100 text-amber-700 px-2 py-0.5 rounded-full font-semibold">Issued</span>
                                @else
                                    <span class="inline-block bg-emerald-100 text-emerald-700 px-2 py-0.5 rounded-full font-semibold">Returned</span>
                                @endif
                            </td>
                            <td class="px-4 py-2.5 text-slate-400">
                                {{ \Carbon\Carbon::parse($issue->issued_at)->format('d M Y') }}
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="4" class="py-8 text-center text-slate-400">No recent activity</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Top borrowed books --}}
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-100">
                <p class="text-sm font-semibold text-slate-800">Most Borrowed</p>
                <p class="text-xs text-slate-400">All-time top books</p>
            </div>
            <div class="divide-y divide-slate-100">
                @forelse($topBooks as $i => $item)
                <div class="px-5 py-3 flex items-center gap-3">
                    <span class="w-6 h-6 rounded-full text-[10px] font-bold flex items-center justify-center shrink-0
                        {{ $i === 0 ? 'bg-amber-400 text-white' : ($i === 1 ? 'bg-slate-300 text-slate-700' : ($i === 2 ? 'bg-orange-300 text-white' : 'bg-slate-100 text-slate-500')) }}">
                        {{ $i + 1 }}
                    </span>
                    <div class="flex-1 min-w-0">
                        <p class="text-xs font-semibold text-slate-700 truncate">
                            {{ $item->book->title ?? '—' }}
                        </p>
                        <p class="text-[10px] text-slate-400">{{ $item->book->author ?? '' }}</p>
                    </div>
                    <span class="shrink-0 text-xs font-bold text-indigo-600 bg-indigo-50 px-2 py-0.5 rounded-full">
                        ×{{ $item->borrow_count }}
                    </span>
                </div>
                @empty
                <div class="px-5 py-8 text-center text-slate-400 text-xs">No data yet</div>
                @endforelse
            </div>
        </div>

    </div>

</div>

{{-- Chart.js --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
Chart.defaults.font.family = "'Inter', 'system-ui', sans-serif";
Chart.defaults.color = '#64748b';

// ── 1. Monthly trend line chart ──
new Chart(document.getElementById('trendChart'), {
    type: 'line',
    data: {
        labels: {!! json_encode($months) !!},
        datasets: [
            {
                label: 'Issued',
                data: {!! json_encode($issueCounts) !!},
                borderColor: '#6366f1',
                backgroundColor: 'rgba(99,102,241,0.08)',
                borderWidth: 2.5,
                pointBackgroundColor: '#6366f1',
                pointRadius: 4,
                tension: 0.4,
                fill: true,
            },
            {
                label: 'Returned',
                data: {!! json_encode($returnCounts) !!},
                borderColor: '#10b981',
                backgroundColor: 'rgba(16,185,129,0.06)',
                borderWidth: 2.5,
                pointBackgroundColor: '#10b981',
                pointRadius: 4,
                tension: 0.4,
                fill: true,
            }
        ]
    },
    options: {
        responsive: true,
        plugins: {
            legend: { position: 'top', labels: { boxWidth: 10, padding: 16, font: { size: 11 } } },
            tooltip: { mode: 'index', intersect: false }
        },
        scales: {
            x: { grid: { display: false }, ticks: { font: { size: 11 } } },
            y: { beginAtZero: true, grid: { color: '#f1f5f9' }, ticks: { stepSize: 1, font: { size: 11 } } }
        }
    }
});

// ── 2. Donut copies ──
new Chart(document.getElementById('donutChart'), {
    type: 'doughnut',
    data: {
        labels: ['Available', 'Issued', 'Overdue'],
        datasets: [{
            data: [
                Math.max(0, {{ $availableCopies - $overdueBooks }}),
                Math.max(0, {{ $issuedBooks - $overdueBooks }}),
                {{ $overdueBooks }}
            ],
            backgroundColor: ['#10b981', '#f59e0b', '#f87171'],
            borderWidth: 2,
            borderColor: '#fff',
            hoverOffset: 6,
        }]
    },
    options: {
        cutout: '68%',
        plugins: {
            legend: { display: false },
            tooltip: { callbacks: { label: ctx => ` ${ctx.label}: ${ctx.parsed}` } }
        }
    }
});

// ── 3. Books by category bar ──
new Chart(document.getElementById('categoryChart'), {
    type: 'bar',
    data: {
        labels: {!! json_encode($categoryStats->pluck('name')) !!},
        datasets: [{
            label: 'Books',
            data: {!! json_encode($categoryStats->pluck('books_count')) !!},
            backgroundColor: [
                'rgba(99,102,241,0.75)','rgba(139,92,246,0.75)','rgba(59,130,246,0.75)',
                'rgba(16,185,129,0.75)','rgba(245,158,11,0.75)','rgba(239,68,68,0.75)',
                'rgba(20,184,166,0.75)','rgba(249,115,22,0.75)',
            ],
            borderRadius: 6,
            borderSkipped: false,
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { display: false } },
        scales: {
            x: { grid: { display: false }, ticks: { font: { size: 10 }, maxRotation: 30 } },
            y: { beginAtZero: true, grid: { color: '#f1f5f9' }, ticks: { stepSize: 1, font: { size: 11 } } }
        }
    }
});

// ── 4. Books by department bar ──
new Chart(document.getElementById('deptChart'), {
    type: 'bar',
    data: {
        labels: {!! json_encode($deptStats->pluck('name')) !!},
        datasets: [{
            label: 'Books',
            data: {!! json_encode($deptStats->pluck('books_count')) !!},
            backgroundColor: 'rgba(16,185,129,0.75)',
            borderRadius: 6,
            borderSkipped: false,
        }]
    },
    options: {
        indexAxis: 'y',
        responsive: true,
        plugins: { legend: { display: false } },
        scales: {
            x: { beginAtZero: true, grid: { color: '#f1f5f9' }, ticks: { stepSize: 1, font: { size: 11 } } },
            y: { grid: { display: false }, ticks: { font: { size: 11 } } }
        }
    }
});
</script>

@endsection
