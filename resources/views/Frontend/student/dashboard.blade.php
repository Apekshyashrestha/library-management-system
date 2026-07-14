@extends('Frontend.layouts.app')

@section('content')
@php
    $student = \App\Models\Student::with('department', 'patronCategory')->find(session('student_id'));
    $initials = collect(explode(' ', $student?->name ?? 'S'))->map(fn($w) => strtoupper($w[0] ?? ''))->take(2)->join('');
@endphp

<div class="space-y-6 pb-8">

    {{-- ═══════════════ HERO HEADER ═══════════════ --}}
    <div class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-indigo-300 via-indigo-600 to-violet-400 p-6 sm:p-8 shadow-lg">
        {{-- Decorative orbs --}}
        <div class="pointer-events-none absolute -top-10 -right-10 h-52 w-52 rounded-full bg-white/5"></div>
        <div class="pointer-events-none absolute -bottom-8 -left-8 h-40 w-40 rounded-full bg-white/5"></div>

        <div class="relative flex flex-col sm:flex-row sm:items-center gap-5">
            {{-- Avatar --}}
            <div class="w-16 h-16 rounded-2xl bg-white/15 border border-white/25 flex items-center justify-center shrink-0 shadow-inner">
                <span class="text-2xl font-black text-white">{{ $initials }}</span>
            </div>

            {{-- Info --}}
            <div class="flex-1 min-w-0">
                <p class="text-indigo-200 text-xs font-bold uppercase tracking-widest mb-1">Student Portal</p>
                <h1 class="text-2xl sm:text-3xl font-black text-white truncate leading-tight">
                    {{ $student?->name ?? 'Student' }}
                </h1>
                <div class="mt-2 flex flex-wrap gap-2">
                    @if($student?->roll_no)
                        <span class="inline-flex items-center gap-1.5 bg-white/10 border border-white/15
                                     text-white/80 text-xs font-semibold px-3 py-1 rounded-full">
                            <i class="fa-solid fa-id-badge text-indigo-300"></i>
                            {{ $student->roll_no }}
                        </span>
                    @endif
                    @if($student?->department)
                        <span class="inline-flex items-center gap-1.5 bg-white/10 border border-white/15
                                     text-white/80 text-xs font-semibold px-3 py-1 rounded-full">
                            <i class="fa-solid fa-building-columns text-indigo-300"></i>
                            {{ $student->department->name }}
                        </span>
                    @endif
                    @if($student?->patronCategory)
                        <span class="inline-flex items-center gap-1.5 bg-white/10 border border-white/15
                                     text-white/80 text-xs font-semibold px-3 py-1 rounded-full">
                            <i class="fa-solid fa-tag text-indigo-300"></i>
                            {{ $student->patronCategory->name }}
                        </span>
                    @endif
                </div>
            </div>

            {{-- Date --}}
            <div class="text-right hidden sm:block shrink-0">
                <p class="text-indigo-200 text-xs">Today</p>
                <p class="text-white font-bold text-sm">{{ now()->format('d M Y') }}</p>
            </div>
        </div>
    </div>

    {{-- ═══════════════ ALERT BANNERS ═══════════════ --}}
    @if($unpaidFineTotal > 0)
        <div class="flex items-start gap-4 bg-red-50 border border-red-200 rounded-2xl px-5 py-4 shadow-sm">
            <div class="w-10 h-10 rounded-xl bg-red-100 flex items-center justify-center shrink-0">
                <i class="fa-solid fa-triangle-exclamation text-red-500 text-lg"></i>
            </div>
            <div>
                <p class="font-bold text-red-700 text-sm">Outstanding Fine: Rs {{ number_format($unpaidFineTotal) }}</p>
                <p class="text-red-600 text-xs mt-0.5 leading-relaxed">Please clear your fine at the library counter before borrowing more books or returning overdue items.</p>
            </div>
        </div>
    @endif

    @if($dueSoon->isNotEmpty())
        <div class="bg-amber-50 border border-amber-200 rounded-2xl px-5 py-4 shadow-sm">
            <div class="flex items-center gap-3 mb-3">
                <div class="w-9 h-9 rounded-xl bg-amber-100 flex items-center justify-center shrink-0">
                    <i class="fa-solid fa-clock text-amber-500"></i>
                </div>
                <p class="font-bold text-amber-700 text-sm">{{ $dueSoon->count() }} book{{ $dueSoon->count() > 1 ? 's' : '' }} due soon</p>
            </div>
            <div class="grid sm:grid-cols-2 gap-2">
                @foreach($dueSoon as $issue)
                    @php $daysLeft = now()->diffInDays(\Carbon\Carbon::parse($issue->due_date), false); @endphp
                    <div class="flex items-center justify-between bg-white border border-amber-100 rounded-xl px-4 py-3">
                        <div class="min-w-0">
                            <p class="text-sm font-semibold text-slate-800 truncate">{{ $issue->book->book->title ?? 'N/A' }}</p>
                            <p class="text-xs text-slate-500 mt-0.5">Due {{ \Carbon\Carbon::parse($issue->due_date)->format('d M Y') }}</p>
                        </div>
                        <span class="ml-3 shrink-0 text-xs font-bold px-2.5 py-1 rounded-full
                            {{ $daysLeft <= 1 ? 'bg-red-100 text-red-700' : 'bg-amber-100 text-amber-700' }}">
                            {{ $daysLeft <= 0 ? 'Today' : $daysLeft . 'd left' }}
                        </span>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    {{-- ═══════════════ STAT CARDS ═══════════════ --}}
    <div class="grid grid-cols-2 xl:grid-cols-5 gap-4">
        @php
            $stats = [
                ['label' => 'Borrowed',    'value' => $borrowed,          'icon' => 'fa-book-open',    'bg' => 'bg-blue-50',   'ring' => 'border-blue-100',   'num' => 'text-blue-600',   'ico' => 'text-blue-400'],
                ['label' => 'Overdue',     'value' => $overdue,           'icon' => 'fa-calendar-xmark','bg' => 'bg-rose-50',   'ring' => 'border-rose-100',   'num' => 'text-rose-600',   'ico' => 'text-rose-400'],
                ['label' => 'Due Soon',    'value' => $dueSoon->count(),  'icon' => 'fa-hourglass-half','bg' => 'bg-amber-50',  'ring' => 'border-amber-100',  'num' => 'text-amber-600',  'ico' => 'text-amber-400'],
                ['label' => 'Returned',    'value' => $pastIssues->count(),'icon' => 'fa-rotate-left',  'bg' => 'bg-emerald-50','ring' => 'border-emerald-100','num' => 'text-emerald-600','ico' => 'text-emerald-400'],
                ['label' => 'Unpaid Fine', 'value' => 'Rs '.$unpaidFineTotal,'icon' => 'fa-indian-rupee-sign','bg' => 'bg-red-50','ring' => 'border-red-100','num' => 'text-red-600','ico' => 'text-red-400'],
            ];
        @endphp
        @foreach($stats as $s)
            <div class="bg-white border {{ $s['ring'] }} rounded-2xl p-5 shadow-sm hover:shadow-md transition-shadow">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-xs font-bold text-slate-500 uppercase tracking-wide">{{ $s['label'] }}</span>
                    <div class="{{ $s['bg'] }} w-8 h-8 rounded-lg flex items-center justify-center">
                        <i class="fa-solid {{ $s['icon'] }} {{ $s['ico'] }} text-sm"></i>
                    </div>
                </div>
                <p class="text-2xl sm:text-3xl font-black {{ $s['num'] }}">{{ $s['value'] }}</p>
            </div>
        @endforeach
    </div>

    {{-- ═══════════════ CURRENT ALLOCATIONS ═══════════════ --}}
    <div class="bg-white border border-slate-100 rounded-2xl shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl bg-blue-50 flex items-center justify-center">
                    <i class="fa-solid fa-book text-blue-500"></i>
                </div>
                <div>
                    <h2 class="font-bold text-slate-800 text-base">Current Allocations</h2>
                    <p class="text-xs text-slate-400">Books you currently have</p>
                </div>
            </div>
            <span class="text-xs font-bold bg-blue-50 text-blue-600 border border-blue-100
                         px-3 py-1 rounded-full">
                {{ $activeIssues->count() }} active
            </span>
        </div>

        @if($activeIssues->isEmpty())
            <div class="flex flex-col items-center justify-center py-14 text-slate-400">
                <div class="w-16 h-16 rounded-2xl bg-slate-50 flex items-center justify-center text-3xl mb-3">📭</div>
                <p class="font-semibold text-slate-500 text-sm">No active allocations</p>
                <p class="text-xs mt-1">You have no books currently issued</p>
            </div>
        @else
            <div class="p-4 grid sm:grid-cols-2 xl:grid-cols-3 gap-3">
                @foreach($activeIssues as $issue)
                    @php
                        $isOverdue = \Carbon\Carbon::parse($issue->due_date)->isPast();
                        $isDueSoon = $dueSoon->contains('id', $issue->id);
                        $fine = $fineDetails->firstWhere('issue.id', $issue->id);
                        $daysLeft = now()->diffInDays(\Carbon\Carbon::parse($issue->due_date), false);

                        $statusBg    = $isOverdue  ? 'bg-red-50 border-red-200'    : ($isDueSoon ? 'bg-amber-50 border-amber-200' : 'bg-green-50 border-green-200');
                        $statusBadge = $isOverdue  ? 'bg-red-100 text-red-700'     : ($isDueSoon ? 'bg-amber-100 text-amber-700' : 'bg-green-100 text-green-700');
                        $statusLabel = $isOverdue  ? '⚠ Overdue'                   : ($isDueSoon ? '⏰ Due Soon' : '✅ Active');
                    @endphp
                    <div class="rounded-xl border {{ $statusBg }} p-4 space-y-3">
                        <div class="flex items-start justify-between gap-2">
                            <div class="min-w-0">
                                <p class="font-bold text-slate-800 text-sm leading-snug truncate">
                                    {{ $issue->book->book->title ?? 'N/A' }}
                                </p>
                                <p class="text-xs text-slate-500 mt-0.5 font-mono">
                                    Acc: {{ $issue->book->barcode ?? '—' }}
                                </p>
                            </div>
                            <span class="shrink-0 text-xs font-bold px-2.5 py-1 rounded-full {{ $statusBadge }}">
                                {{ $statusLabel }}
                            </span>
                        </div>

                        <div class="grid grid-cols-2 gap-2 text-xs">
                            <div class="bg-white/70 rounded-lg px-3 py-2">
                                <p class="text-slate-400 font-medium">Issued</p>
                                <p class="font-bold text-slate-700 mt-0.5">
                                    {{ \Carbon\Carbon::parse($issue->issued_at)->format('d M Y') }}
                                </p>
                            </div>
                            <div class="bg-white/70 rounded-lg px-3 py-2">
                                <p class="text-slate-400 font-medium">Due Date</p>
                                <p class="font-bold {{ $isOverdue ? 'text-red-600' : 'text-slate-700' }} mt-0.5">
                                    {{ \Carbon\Carbon::parse($issue->due_date)->format('d M Y') }}
                                </p>
                            </div>
                        </div>

                        @if($fine && $fine['amount'] > 0)
                            <div class="flex items-center justify-between bg-red-50 border border-red-100 rounded-lg px-3 py-2">
                                <span class="text-xs font-bold text-red-600">Fine due</span>
                                <span class="text-sm font-black text-red-700">Rs {{ $fine['amount'] }}</span>
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    {{-- ═══════════════ FINE DETAILS ═══════════════ --}}
    @if($fineDetails->isNotEmpty())
        <div class="bg-white border border-slate-100 rounded-2xl shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-100 flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl bg-red-50 flex items-center justify-center">
                    <i class="fa-solid fa-nepali-rupee-sign text-red-500">Rs.</i>
                </div>
                <div>
                    <h2 class="font-bold text-slate-800 text-base">Fine Summary</h2>
                    <p class="text-xs text-slate-400">Your outstanding and paid fines</p>
                </div>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-100">
                            <th class="px-5 py-3 text-left text-xs font-bold text-slate-500 uppercase tracking-wide">Book</th>
                            <th class="px-5 py-3 text-center text-xs font-bold text-slate-500 uppercase tracking-wide">Days Late</th>
                            <th class="px-5 py-3 text-center text-xs font-bold text-slate-500 uppercase tracking-wide">Amount</th>
                            <th class="px-5 py-3 text-center text-xs font-bold text-slate-500 uppercase tracking-wide">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        @foreach($fineDetails as $fine)
                            <tr class="hover:bg-slate-50/50 transition-colors">
                                <td class="px-5 py-3.5 text-sm font-medium text-slate-800">
                                    {{ $fine['issue']->book->book->title ?? 'N/A' }}
                                </td>
                                <td class="px-5 py-3.5 text-center">
                                    <span class="text-sm font-bold text-slate-600">{{ $fine['days_late'] }} days</span>
                                </td>
                                <td class="px-5 py-3.5 text-center">
                                    <span class="font-bold {{ $fine['paid'] ? 'text-emerald-600' : 'text-red-600' }}">
                                        Rs {{ $fine['paid'] ? $fine['issue']->fine : $fine['amount'] }}
                                    </span>
                                </td>
                                <td class="px-5 py-3.5 text-center">
                                    @if($fine['paid'])
                                        <span class="inline-flex items-center gap-1 bg-emerald-50 text-emerald-700 border border-emerald-100 text-xs font-bold px-3 py-1 rounded-full">
                                            <i class="fa-solid fa-check text-[10px]"></i> Paid
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1 bg-red-50 text-red-700 border border-red-100 text-xs font-bold px-3 py-1 rounded-full">
                                            <i class="fa-solid fa-xmark text-[10px]"></i> Unpaid
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    {{-- ═══════════════ RECOMMENDATIONS ═══════════════ --}}
    @if(isset($recommendations) && count($recommendations))
        <div class="bg-white border border-slate-100 rounded-2xl shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between flex-wrap gap-3">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-xl bg-violet-50 flex items-center justify-center">
                        <i class="fa-solid fa-wand-magic-sparkles text-violet-500"></i>
                    </div>
                    <div>
                        <h2 class="font-bold text-slate-800 text-base">Recommended for You</h2>
                        <p class="text-xs text-slate-400">Based on your reading history</p>
                    </div>
                </div>
                <span class="text-xs font-bold bg-violet-50 text-violet-600 border border-violet-100 px-3 py-1 rounded-full">
                    AI Powered
                </span>
            </div>
            <div class="p-4 grid sm:grid-cols-2 xl:grid-cols-3 gap-3">
                @foreach($recommendations as $book)
                    <a href="{{ route('student.books.show', $book->id) }}"
                       class="group flex flex-col gap-3 rounded-xl border border-slate-100 bg-slate-50/60
                              hover:bg-white hover:border-indigo-200 hover:shadow-md p-4 transition-all">
                        <div class="flex items-start justify-between gap-2">
                            <div class="min-w-0">
                                <p class="font-bold text-slate-800 text-sm leading-snug group-hover:text-indigo-700 transition-colors truncate">
                                    {{ $book->title }}
                                </p>
                                <p class="text-xs text-slate-500 mt-0.5">{{ $book->author ?: 'Unknown author' }}</p>
                            </div>
                            <span class="shrink-0 text-xs font-bold px-2.5 py-1 rounded-full
                                {{ $book->available_copies > 0 ? 'bg-emerald-50 text-emerald-700 border border-emerald-100' : 'bg-slate-100 text-slate-500' }}">
                                {{ $book->available_copies > 0 ? $book->available_copies.' left' : 'Unavail.' }}
                            </span>
                        </div>
                        <p class="text-xs text-slate-400 leading-relaxed">{{ $book->recommendation_reason }}</p>
                        <div class="flex items-center justify-between">
                            <span class="text-[10px] font-bold text-slate-300 uppercase tracking-wide">
                                Score {{ number_format($book->recommendation_score, 3) }}
                            </span>
                            <span class="text-xs font-bold text-indigo-500 group-hover:text-indigo-700">
                                View →
                            </span>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    @endif

    {{-- ═══════════════ PAST HISTORY ═══════════════ --}}
    <div class="bg-white border border-slate-100 rounded-2xl shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl bg-emerald-50 flex items-center justify-center">
                    <i class="fa-solid fa-clock-rotate-left text-emerald-500"></i>
                </div>
                <div>
                    <h2 class="font-bold text-slate-800 text-base">Past History</h2>
                    <p class="text-xs text-slate-400">Your previous borrowings</p>
                </div>
            </div>
            <span class="text-xs font-bold bg-emerald-50 text-emerald-600 border border-emerald-100 px-3 py-1 rounded-full">
                {{ $pastIssues->count() }} returned
            </span>
        </div>

        @if($pastIssues->isEmpty())
            <div class="flex flex-col items-center justify-center py-14 text-slate-400">
                <div class="w-16 h-16 rounded-2xl bg-slate-50 flex items-center justify-center text-3xl mb-3">📂</div>
                <p class="font-semibold text-slate-500 text-sm">No history yet</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-100">
                            <th class="px-5 py-3 text-left text-xs font-bold text-slate-500 uppercase tracking-wide">Book</th>
                            <th class="px-5 py-3 text-center text-xs font-bold text-slate-500 uppercase tracking-wide hidden sm:table-cell">Issued</th>
                            <th class="px-5 py-3 text-center text-xs font-bold text-slate-500 uppercase tracking-wide">Returned</th>
                            <th class="px-5 py-3 text-center text-xs font-bold text-slate-500 uppercase tracking-wide">Fine</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        @foreach($pastIssues->take(10) as $issue)
                            <tr class="hover:bg-slate-50/50 transition-colors">
                                <td class="px-5 py-3.5">
                                    <p class="text-sm font-semibold text-slate-800">{{ $issue->book->book->title ?? 'N/A' }}</p>
                                    <p class="text-xs text-slate-400 mt-0.5 sm:hidden">
                                        {{ \Carbon\Carbon::parse($issue->issued_at)->format('d M Y') }}
                                    </p>
                                </td>
                                <td class="px-5 py-3.5 text-center text-sm text-slate-600 hidden sm:table-cell">
                                    {{ \Carbon\Carbon::parse($issue->issued_at)->format('d M Y') }}
                                </td>
                                <td class="px-5 py-3.5 text-center text-sm text-slate-600">
                                    {{ $issue->returned_at ? \Carbon\Carbon::parse($issue->returned_at)->format('d M Y') : '—' }}
                                </td>
                                <td class="px-5 py-3.5 text-center">
                                    @if($issue->fine > 0)
                                        <span class="text-sm font-bold text-red-600">Rs {{ $issue->fine }}</span>
                                    @else
                                        <span class="text-slate-300 text-sm">—</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @if($pastIssues->count() > 10)
                <div class="px-5 py-3 border-t border-slate-50 text-center">
                    <a href="{{ route('student.my-books') }}"
                       class="text-xs font-bold text-indigo-500 hover:text-indigo-700 transition-colors">
                        View all {{ $pastIssues->count() }} records →
                    </a>
                </div>
            @endif
        @endif
    </div>

</div>
@endsection
