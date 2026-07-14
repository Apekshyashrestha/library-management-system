<!DOCTYPE html>
<html lang="en">
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta charset="UTF-8">
    <title>SGLMS · Library</title>
    @vite('resources/css/app.css')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">
    <style>
        .nav-link {
            display: flex; align-items: center; gap: 0.75rem;
            padding: 0.55rem 0.875rem; border-radius: 0.625rem;
            font-size: 0.82rem; font-weight: 500; color: #475569;
            transition: background 0.15s, color 0.15s;
            text-decoration: none; white-space: nowrap;
        }
        .nav-link:hover { background: #eff6ff; color: #3730a3; }
        .nav-link.active { background: #e0e7ff; color: #4338ca; font-weight: 600; }
        .nav-link .icon { width: 1.1rem; text-align: center; font-size: 0.8rem; flex-shrink: 0; }
        .nav-section { font-size: 0.62rem; font-weight: 700; letter-spacing: 0.1em;
                       text-transform: uppercase; color: #94a3b8; padding: 0.9rem 0.875rem 0.3rem; }
    </style>
</head>

<body class="bg-slate-100">

@php
    $r = request()->route()->getName() ?? '';
    function navActive(string $patterns): string {
        $r = request()->route()->getName() ?? '';
        foreach (explode(',', $patterns) as $p) {
            if (str_starts_with(trim($p), '*'))  {
                if (str_ends_with($r, ltrim(trim($p), '*'))) return 'active';
            } elseif (fnmatch(trim($p), $r)) return 'active';
        }
        return '';
    }
@endphp

{{-- ══════════════════════════════════════
     MOBILE TOP BAR
══════════════════════════════════════ --}}
<header class="md:hidden bg-white border-b border-slate-200 px-4 py-3 flex items-center justify-between sticky top-0 z-50 shadow-sm">
    <div class="flex items-center gap-2.5">
        <div class="w-8 h-8 bg-indigo-600 rounded-lg flex items-center justify-center">
            <i class="fa-solid fa-book-open text-white text-xs"></i>
        </div>
        <div class="leading-tight">
            <span class="block text-sm font-bold text-slate-800">SGLMS</span>
            <span class="block text-[10px] text-slate-400">Library System</span>
        </div>
    </div>
    <button onclick="toggleSidebar()" aria-label="Menu"
            class="w-9 h-9 flex items-center justify-center rounded-lg
                   bg-slate-100 text-slate-600 hover:bg-slate-200 transition active:scale-95">
        <i class="fa-solid fa-bars text-sm"></i>
    </button>
</header>

{{-- Mobile overlay --}}
<div id="sidebar-overlay"
     class="fixed inset-0 bg-black/50 z-30 hidden md:hidden"
     onclick="toggleSidebar()"></div>

{{-- ══════════════════════════════════════
     SIDEBAR
══════════════════════════════════════ --}}
<aside id="sidebar"
       class="fixed inset-y-0 left-0 w-60 z-40 flex flex-col
              bg-white border-r border-slate-200
              transform -translate-x-full md:translate-x-0
              transition-transform duration-300 ease-in-out">

    {{-- Logo --}}
    <div class="flex items-center gap-3 px-4 py-5 border-b border-slate-200 shrink-0">
        <div class="w-9 h-9 bg-indigo-600 rounded-xl flex items-center justify-center shadow-lg shadow-indigo-900/50">
            <i class="fa-solid fa-book-open text-white text-sm"></i>
        </div>
        <div>
            <p class="text-sm font-bold text-slate-800 leading-none">SGLMS</p>
            <p class="text-[10px] text-slate-400 mt-0.5">Library Management</p>
        </div>
    </div>

    {{-- Navigation --}}
    <nav class="flex-1 overflow-y-auto py-3 px-2 space-y-0.5">

        <p class="nav-section">Main</p>

        <a href="{{ route('admin.dashboard') }}"
           class="nav-link {{ navActive('admin.dashboard') }}">
            <span class="icon"><i class="fa-solid fa-gauge-high"></i></span>
            Dashboard
        </a>

        @if(auth('admin')->user()?->isSuperAdmin())
            <a href="{{ route('admin.manage-admins') }}"
               class="nav-link {{ navActive('admin.manage-admins*') }}">
                <span class="icon"><i class="fa-solid fa-user-shield"></i></span>
                Admin Users
            </a>
        @endif

        <p class="nav-section">Library</p>

        <a href="{{ route('departments.index') }}"
           class="nav-link {{ navActive('departments.*') }}">
            <span class="icon"><i class="fa-solid fa-building-columns"></i></span>
            Departments
        </a>

        <a href="{{ route('item.category.index') }}"
           class="nav-link {{ navActive('item.category.*') }}">
            <span class="icon"><i class="fa-solid fa-layer-group"></i></span>
            Catalog Category
        </a>

        <a href="{{ route('parton.category.index') }}"
           class="nav-link {{ navActive('parton.category.*') }}">
            <span class="icon"><i class="fa-solid fa-tags"></i></span>
            Patron Category
        </a>

        <a href="{{ route('books.index') }}"
           class="nav-link {{ navActive('books.*') }}">
            <span class="icon"><i class="fa-solid fa-book"></i></span>
            Books
        </a>

        <a href="{{ route('notices.index') }}"
           class="nav-link {{ navActive('notices.*') }}">
            <span class="icon"><i class="fa-solid fa-bullhorn"></i></span>
            Notices
        </a>

        <a href="{{ route('student.index') }}"
           class="nav-link {{ navActive('student.*') }}">
            <span class="icon"><i class="fa-solid fa-user-graduate"></i></span>
            Students
        </a>

        <p class="nav-section">Circulation</p>

        <a href="{{ route('issue.index') }}"
           class="nav-link {{ navActive('issue.index,issue.show,issue.store,issue.return,issue.return.page') }}">
            <span class="icon"><i class="fa-solid fa-right-left"></i></span>
            Issue &amp; Return
        </a>

        <a href="{{ route('issue.fines') }}"
           class="nav-link {{ navActive('issue.fines') }}">
            <span class="icon"><i class="fa-solid fa-coins"></i></span>
            Student Fines
        </a>

        @php $pendingBookRequests = \App\Models\StudentBookRequest::where('status', 'pending')->count(); @endphp
        <a href="{{ route('book-requests.index') }}"
           class="nav-link {{ navActive('book-requests.*') }}">
            <span class="icon"><i class="fa-solid fa-inbox"></i></span>
            <span class="flex-1">Book Requests</span>
            @if($pendingBookRequests > 0)
                <span class="text-[10px] font-bold bg-red-500 text-white px-1.5 py-0.5 rounded-full leading-none">
                    {{ $pendingBookRequests }}
                </span>
            @endif
        </a>

        <a href="{{ route('circulation-rules.index') }}"
           class="nav-link {{ navActive('circulation-rules.*') }}">
            <span class="icon"><i class="fa-solid fa-scale-balanced"></i></span>
            Circulation Rules
        </a>

        <p class="nav-section">Reports</p>

        <a href="{{ route('circulation-logs.index') }}"
           class="nav-link {{ navActive('circulation-logs.*') }}">
            <span class="icon"><i class="fa-solid fa-clock-rotate-left"></i></span>
            Activity Logs
        </a>

        <a href="{{ route('admin.dashboard.all') }}"
           class="nav-link {{ navActive('admin.dashboard.all') }}">
            <span class="icon"><i class="fa-solid fa-chart-bar"></i></span>
            Statistics
        </a>

    </nav>

    {{-- Sidebar footer --}}
    <div class="shrink-0 px-3 py-3 border-t border-slate-200">
        <form method="POST" action="{{ route('admin.logout') }}">
            @csrf
            <button type="submit"
                    class="nav-link w-full hover:text-red-600 hover:bg-red-50">
                <span class="icon"><i class="fa-solid fa-right-from-bracket"></i></span>
                Logout
            </button>
        </form>
    </div>

</aside>

{{-- ══════════════════════════════════════
     MAIN WRAPPER
══════════════════════════════════════ --}}
<div class="flex min-h-screen">
<div class="flex-1 flex flex-col md:ml-60 min-w-0">

    {{-- DESKTOP TOPBAR --}}
    <header class="hidden md:flex bg-white border-b border-slate-200 sticky top-0 z-50
                   px-6 py-0 items-center justify-between h-14 shadow-sm">

        {{-- Page breadcrumb / title --}}
        <div class="flex items-center gap-2 text-sm text-slate-500 shrink-0">
            <i class="fa-solid fa-book-open text-indigo-500 text-xs"></i>
            <span class="font-semibold text-slate-700">Sushma Godawari College Library</span>
            <span class="text-slate-300">/</span>
            <span class="text-slate-500">Management System</span>
        </div>

        {{-- Quick Issue / Return --}}
        <form id="quickCirculationForm" method="GET" action="{{ route('issue.show') }}"
              class="hidden xl:flex items-center gap-2 flex-1 max-w-xl mx-6">
            <div class="flex rounded-lg border border-slate-200 overflow-hidden bg-slate-50 shrink-0">
                <button type="button" id="quickIssueBtn" onclick="setQuickMode('issue')"
                    class="px-3 py-1.5 text-xs font-semibold bg-indigo-600 text-white">
                    Issue
                </button>
                <button type="button" id="quickReturnBtn" onclick="setQuickMode('return')"
                    class="px-3 py-1.5 text-xs font-semibold text-slate-600 hover:bg-white">
                    Return
                </button>
            </div>
            <input id="quickCirculationInput" name="student_id" type="text"
                   placeholder="Roll no or student name"
                   class="min-w-0 flex-1 rounded-lg border-slate-300 bg-slate-50 px-3 py-1.5 text-sm focus:border-indigo-500 focus:ring-indigo-500">
            <button class="rounded-lg bg-slate-900 px-3 py-1.5 text-xs font-semibold text-white hover:bg-slate-800">
                Search
            </button>
        </form>

        {{-- User menu --}}
        <div class="relative">
            <button onclick="toggleAdminMenu()"
                    class="flex items-center gap-2.5 px-3 py-1.5 rounded-lg
                           hover:bg-slate-50 border border-transparent hover:border-slate-200
                           transition duration-150 group">

                <div class="text-right hidden sm:block leading-tight">
                    <p class="text-xs font-semibold text-slate-700 group-hover:text-indigo-700 transition">
                        {{ auth('admin')->user()->username }}
                    </p>
                    <p class="text-[10px] text-slate-400">Administrator</p>
                </div>

                <div class="w-8 h-8 bg-indigo-600 text-white rounded-full
                            flex items-center justify-center text-xs font-bold shadow-sm">
                    {{ strtoupper(substr(auth('admin')->user()->username, 0, 2)) }}
                </div>

                <i class="fa-solid fa-chevron-down text-[10px] text-slate-400 transition
                          group-hover:text-indigo-500"></i>
            </button>

            {{-- Dropdown --}}
            <div id="adminMenu"
                 class="hidden absolute right-0 mt-1.5 w-52 bg-white rounded-xl shadow-xl
                        ring-1 ring-slate-200 py-1.5 z-50">

                <div class="px-4 py-2.5 border-b border-slate-100">
                    <p class="text-sm font-semibold text-slate-800">{{ auth('admin')->user()->username }}</p>
                    <p class="text-xs text-slate-400 mt-0.5">Administrator</p>
                </div>

                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button type="submit"
                            class="w-full flex items-center gap-2.5 px-4 py-2 text-sm
                                   text-slate-600 hover:bg-red-50 hover:text-red-600 transition">
                        <i class="fa-solid fa-right-from-bracket text-xs"></i>
                        Sign Out
                    </button>
                </form>
            </div>
        </div>
    </header>

    <main class="flex-1 p-4 md:p-6">

<script>
function toggleSidebar() {
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('sidebar-overlay');
    const open = sidebar.classList.toggle('-translate-x-full');
    overlay.classList.toggle('hidden', open);
}

function toggleAdminMenu() {
    document.getElementById('adminMenu').classList.toggle('hidden');
}

function setQuickMode(mode) {
    const form = document.getElementById('quickCirculationForm');
    const input = document.getElementById('quickCirculationInput');
    const issueBtn = document.getElementById('quickIssueBtn');
    const returnBtn = document.getElementById('quickReturnBtn');

    if (!form || !input) return;

    if (mode === 'return') {
        form.action = "{{ route('issue.return') }}";
        input.name = 'barcode';
        input.placeholder = 'Scan or enter barcode';
        issueBtn.className = 'px-3 py-1.5 text-xs font-semibold text-slate-600 hover:bg-white';
        returnBtn.className = 'px-3 py-1.5 text-xs font-semibold bg-indigo-600 text-white';
    } else {
        form.action = "{{ route('issue.show') }}";
        input.name = 'student_id';
        input.placeholder = 'Roll no or student name';
        returnBtn.className = 'px-3 py-1.5 text-xs font-semibold text-slate-600 hover:bg-white';
        issueBtn.className = 'px-3 py-1.5 text-xs font-semibold bg-indigo-600 text-white';
    }

    input.value = '';
    input.focus();
}

window.addEventListener('click', function(e) {
    const menu = document.getElementById('adminMenu');
    if (menu && !e.target.closest('.relative')) menu.classList.add('hidden');
});

// Mark active nav link
document.addEventListener('DOMContentLoaded', function() {
    // add a subtle left border to active item
    document.querySelectorAll('.nav-link.active').forEach(el => {
        el.style.boxShadow = 'inset 3px 0 0 #6366f1';
    });
});
</script>
