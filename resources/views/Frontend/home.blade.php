<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sushma Godawari College Library</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">
    <style>
        .popup-backdrop {
            position: fixed;
            inset: 0;
            z-index: 80;
            background: rgba(15, 23, 42, .65);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1rem;
        }
    </style>
</head>
<body class="bg-slate-50 text-slate-900">
@if($banner)
    <div id="popup-backdrop" class="popup-backdrop" onclick="if(event.target===this)closeBanner()">
        <div class="w-full max-w-lg rounded-2xl bg-white shadow-2xl border border-slate-200 overflow-hidden">
            @php
                $bannerClass = match($banner->type) {
                    'urgent' => 'bg-red-600',
                    'warning' => 'bg-amber-500',
                    default => 'bg-indigo-600',
                };
            @endphp
            <div class="h-1.5 {{ $bannerClass }}"></div>
            <div class="p-6">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-wide text-slate-500">{{ ucfirst($banner->type) }} Notice</p>
                        <h2 class="text-xl font-black text-slate-950 mt-1">{{ $banner->title }}</h2>
                    </div>
                    <button type="button" onclick="closeBanner()" class="w-9 h-9 rounded-lg bg-slate-100 text-slate-500 hover:bg-slate-200">
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                </div>
                <p class="text-sm leading-6 text-slate-600 mt-4">{{ $banner->message }}</p>

                @if($banner->file_path)
                    @php $ext = strtolower(pathinfo($banner->file_path, PATHINFO_EXTENSION)); @endphp
                    @if(in_array($ext, ['jpg', 'jpeg', 'png', 'gif']))
                        <img src="{{ asset($banner->file_path) }}" class="mt-5 w-full max-h-64 object-cover rounded-xl border border-slate-200" alt="Notice">
                    @else
                        <a href="{{ asset($banner->file_path) }}" target="_blank" class="mt-5 inline-flex items-center gap-2 text-sm font-bold text-indigo-600 hover:text-indigo-800">
                            <i class="fa-solid fa-paperclip"></i>
                            View Attachment
                        </a>
                    @endif
                @endif

                <div class="mt-6 flex flex-col sm:flex-row gap-3">
                    <a href="{{ route('student.login') }}" class="flex-1 rounded-xl bg-slate-900 px-4 py-3 text-center text-sm font-bold text-white hover:bg-slate-800">Student Login</a>
                    <button type="button" onclick="closeBanner()" class="flex-1 rounded-xl border border-slate-200 px-4 py-3 text-sm font-bold text-slate-700 hover:bg-slate-50">Close</button>
                </div>
            </div>
        </div>
    </div>
@endif

<header class="sticky top-0 z-50 bg-white/95 backdrop-blur border-b border-slate-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
        <a href="{{ route('home') }}" class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-indigo-50 border border-indigo-100 flex items-center justify-center">
                <img src="{{ asset('images/sushmalogo.png') }}" class="w-8 h-8 object-contain" alt="Logo">
            </div>
            <div>
                <p class="font-black text-slate-950 leading-tight">Godawari Library</p>
                <p class="text-xs text-slate-500">Sushma Godawari College</p>
            </div>
        </a>

        <nav class="hidden md:flex items-center gap-6 text-sm font-bold text-slate-600">
            <a href="{{ route('home') }}" class="hover:text-indigo-600">Home</a>
            <a href="#books" class="hover:text-indigo-600">Books</a>
            <a href="#notices" class="hover:text-indigo-600">Notices</a>
            <a href="{{ route('contact') }}" class="hover:text-indigo-600">Contact</a>
        </nav>

        <div class="hidden md:flex items-center gap-3">
            <a href="{{ route('student.login') }}" class="rounded-xl bg-indigo-600 px-4 py-2 text-sm font-bold text-white hover:bg-indigo-700">Student Login</a>
        </div>

        <button type="button" onclick="openMenu()" class="md:hidden w-10 h-10 rounded-xl border border-slate-200 text-slate-700">
            <i class="fa-solid fa-bars"></i>
        </button>
    </div>
</header>

<div id="mobile-menu" class="fixed inset-0 z-[70] hidden bg-white">
    <div class="h-16 px-4 flex items-center justify-between border-b border-slate-200">
        <div class="flex items-center gap-3">
            <img src="{{ asset('images/sushmalogo.png') }}" class="w-9 h-9 object-contain" alt="Logo">
            <span class="font-black text-slate-950">Library Menu</span>
        </div>
        <button type="button" onclick="closeMenu()" class="w-10 h-10 rounded-xl bg-slate-100 text-slate-600">
            <i class="fa-solid fa-xmark"></i>
        </button>
    </div>
    <nav class="p-5 space-y-3">
        <a onclick="closeMenu()" href="{{ route('home') }}" class="flex items-center justify-between rounded-xl border border-slate-200 px-4 py-4 font-bold text-slate-800">
            Home <i class="fa-solid fa-arrow-right text-xs text-slate-400"></i>
        </a>
        <a onclick="closeMenu()" href="#books" class="flex items-center justify-between rounded-xl border border-slate-200 px-4 py-4 font-bold text-slate-800">
            Books <i class="fa-solid fa-arrow-right text-xs text-slate-400"></i>
        </a>
        <a onclick="closeMenu()" href="#notices" class="flex items-center justify-between rounded-xl border border-slate-200 px-4 py-4 font-bold text-slate-800">
            Notices <i class="fa-solid fa-arrow-right text-xs text-slate-400"></i>
        </a>
        <a href="{{ route('contact') }}" class="flex items-center justify-between rounded-xl border border-slate-200 px-4 py-4 font-bold text-slate-800">
            Contact <i class="fa-solid fa-arrow-right text-xs text-slate-400"></i>
        </a>
        <a href="{{ route('student.login') }}" class="block rounded-xl bg-indigo-600 px-4 py-4 text-center font-bold text-white">Student Login</a>
    </nav>
</div>

<main>
    <section class="bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 lg:py-14">
            <div class="grid lg:grid-cols-[1.1fr_.9fr] gap-8 items-center">
                <div>
                    <p class="inline-flex rounded-full bg-indigo-50 px-3 py-1 text-xs font-black uppercase tracking-wide text-indigo-700 border border-indigo-100">Library Management System</p>
                    <h1 class="mt-5 text-4xl sm:text-5xl font-black tracking-tight text-slate-950">Find books, read notices, manage borrowing.</h1>
                    <p class="mt-4 max-w-2xl text-base leading-7 text-slate-600">A simple portal for students to check library books, issued items, due dates, and latest announcements.</p>
                    <div class="mt-6 flex flex-col sm:flex-row gap-3">
                        <a href="{{ route('student.login') }}" class="rounded-xl bg-indigo-600 px-5 py-3 text-center text-sm font-bold text-white hover:bg-indigo-700">Open Student Portal</a>
                        <a href="#notices" class="rounded-xl border border-slate-300 bg-white px-5 py-3 text-center text-sm font-bold text-slate-700 hover:bg-slate-50">View Notices</a>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    @foreach([
                        ['Books', $stats['books'], 'fa-book', 'text-indigo-600 bg-indigo-50'],
                        ['Students', $stats['students'], 'fa-user-graduate', 'text-teal-600 bg-teal-50'],
                        ['Issued', $stats['issued'], 'fa-right-left', 'text-amber-600 bg-amber-50'],
                        ['Notices', $stats['notices'], 'fa-bullhorn', 'text-rose-600 bg-rose-50'],
                    ] as [$label, $value, $icon, $classes])
                        <div class="rounded-2xl border border-slate-200 bg-slate-50 p-5">
                            <div class="w-10 h-10 rounded-xl {{ $classes }} flex items-center justify-center">
                                <i class="fa-solid {{ $icon }}"></i>
                            </div>
                            <p class="mt-4 text-3xl font-black text-slate-950">{{ number_format($value) }}</p>
                            <p class="text-sm font-bold text-slate-500">{{ $label }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <section id="books" class="py-10 border-y border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-end justify-between gap-4 mb-5">
                <div>
                    <h2 class="text-2xl font-black text-slate-950">Latest Books</h2>
                    <p class="text-sm text-slate-500 mt-1">Recently added library records.</p>
                </div>
                <a href="{{ route('student.login') }}" class="hidden sm:inline-flex text-sm font-bold text-indigo-600 hover:text-indigo-800">Search in portal</a>
            </div>

            <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4">
                @forelse($latestBooks as $book)
                    <div class="rounded-2xl bg-white border border-slate-200 p-5 shadow-sm">
                        <p class="font-black text-slate-950 leading-snug">{{ $book->title }}</p>
                        <p class="text-sm text-slate-500 mt-2">{{ $book->author ?: 'Unknown author' }}</p>
                        <div class="mt-4 flex items-center justify-between gap-3 text-xs">
                            <span class="rounded-full bg-slate-100 px-3 py-1 font-bold text-slate-600">{{ $book->category->name ?? 'General' }}</span>
                            <span class="font-bold text-teal-700">{{ $book->available_copies }} available</span>
                        </div>
                    </div>
                @empty
                    <div class="sm:col-span-2 lg:col-span-3 rounded-2xl border border-dashed border-slate-300 bg-white p-8 text-center text-slate-500">
                        No books added yet.
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <section id="notices" class="py-10 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-end justify-between gap-4 mb-5">
                <div>
                    <h2 class="text-2xl font-black text-slate-950">Notices</h2>
                    <p class="text-sm text-slate-500 mt-1">Latest library announcements.</p>
                </div>
            </div>

            <div class="grid lg:grid-cols-2 gap-4">
                @forelse($notices as $notice)
                    @php
                        $noticeClass = match($notice->type) {
                            'urgent' => 'border-red-200 bg-red-50 text-red-700',
                            'warning' => 'border-amber-200 bg-amber-50 text-amber-700',
                            default => 'border-indigo-200 bg-indigo-50 text-indigo-700',
                        };
                    @endphp
                    <article class="rounded-2xl border border-slate-200 bg-slate-50 p-5">
                        <div class="flex items-start justify-between gap-3">
                            <span class="rounded-full border px-3 py-1 text-xs font-black uppercase {{ $noticeClass }}">{{ $notice->type }}</span>
                            <time class="text-xs font-semibold text-slate-400">{{ ($notice->published_at ?? $notice->created_at)->format('d M Y') }}</time>
                        </div>
                        <h3 class="mt-3 font-black text-slate-950">{{ $notice->title }}</h3>
                        <p class="mt-2 text-sm leading-6 text-slate-600">{{ \Illuminate\Support\Str::limit($notice->message, 130) }}</p>
                        @if($notice->file_path)
                            <a href="{{ asset($notice->file_path) }}" target="_blank" class="mt-3 inline-flex items-center gap-2 text-sm font-bold text-indigo-600 hover:text-indigo-800">
                                <i class="fa-solid fa-paperclip"></i>
                                Attachment
                            </a>
                        @endif
                    </article>
                @empty
                    <div class="lg:col-span-2 rounded-2xl border border-dashed border-slate-300 bg-slate-50 p-8 text-center text-slate-500">
                        No notices posted yet.
                    </div>
                @endforelse
            </div>
        </div>
    </section>
</main>

<footer class="border-t border-slate-200 bg-slate-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 flex flex-col sm:flex-row items-center justify-between gap-4 text-center sm:text-left">
        <div>
            <p class="text-sm font-semibold text-slate-700">Made by Shreya Dahal and Apekshya Shrestha</p>
            <p class="mt-1 text-xs text-slate-500">B.Sc.CSIT 7th Semester Students · 2026</p>
        </div>
        <div class="flex items-center gap-5 text-sm font-bold text-slate-600">
            <a href="{{ route('contact') }}" class="hover:text-indigo-600">Contact</a>
            <a href="{{ route('student.login') }}" class="hover:text-indigo-600">Student</a>
        </div>
    </div>
</footer>

<script>
function openMenu() {
    document.getElementById('mobile-menu').classList.remove('hidden');
    document.body.classList.add('overflow-hidden');
}

function closeMenu() {
    document.getElementById('mobile-menu').classList.add('hidden');
    document.body.classList.remove('overflow-hidden');
}

function closeBanner() {
    const el = document.getElementById('popup-backdrop');
    if (el) el.remove();
    sessionStorage.setItem('banner_dismissed', '1');
}

if (sessionStorage.getItem('banner_dismissed') === '1') {
    const el = document.getElementById('popup-backdrop');
    if (el) el.remove();
}

document.addEventListener('keydown', function (event) {
    if (event.key === 'Escape') {
        closeMenu();
        closeBanner();
    }
});
</script>
</body>
</html>
