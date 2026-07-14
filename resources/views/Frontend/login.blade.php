<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Login · Library</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">
</head>
<body class="min-h-screen bg-slate-50 text-slate-900">
    <main class="min-h-screen grid lg:grid-cols-2">
        <section class="hidden lg:flex bg-indigo-50 border-r border-indigo-100 p-12 flex-col justify-between">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-3">
                <div class="w-12 h-12 rounded-xl bg-white border border-indigo-100 shadow-sm flex items-center justify-center">
                    <img src="{{ asset('images/sushmalogo.png') }}" class="w-9 h-9 object-contain" alt="Logo">
                </div>
                <div>
                    <p class="text-base font-bold text-slate-900">Sushma Godawari College</p>
                    <p class="text-sm text-indigo-700">Library Student Portal</p>
                </div>
            </a>

            <div class="max-w-lg">
                <span class="inline-flex items-center gap-2 rounded-full bg-white px-4 py-2 text-sm font-semibold text-indigo-700 border border-indigo-100 shadow-sm">
                    <i class="fa-solid fa-book-open"></i>
                    Library Access
                </span>
                <h1 class="mt-6 text-5xl font-black leading-tight text-slate-950">Manage your library account easily.</h1>
                <p class="mt-5 text-lg leading-8 text-slate-600">Check issued books, due dates, fines, notices, and book requests from your student portal.</p>

                <div class="mt-8 grid grid-cols-2 gap-4">
                    <div class="rounded-xl bg-white border border-indigo-100 p-4 shadow-sm">
                        <i class="fa-solid fa-bell text-indigo-600"></i>
                        <p class="mt-3 text-sm font-bold text-slate-800">Notices</p>
                        <p class="text-xs text-slate-500 mt-1">Stay updated</p>
                    </div>
                    <div class="rounded-xl bg-white border border-indigo-100 p-4 shadow-sm">
                        <i class="fa-solid fa-clock text-teal-600"></i>
                        <p class="mt-3 text-sm font-bold text-slate-800">Due Dates</p>
                        <p class="text-xs text-slate-500 mt-1">Track returns</p>
                    </div>
                </div>
            </div>

            <p class="text-xs text-slate-500">© {{ date('Y') }} Sushma Godawari College Library</p>
        </section>

        <section class="flex items-center justify-center px-4 py-10 sm:px-6">
            <div class="w-full max-w-md">
                <div class="lg:hidden text-center mb-8">
                    <img src="{{ asset('images/sushmalogo.png') }}" class="w-14 h-14 object-contain mx-auto" alt="Logo">
                    <p class="mt-3 text-lg font-bold text-slate-900">Sushma Godawari College</p>
                    <p class="text-sm text-slate-500">Library Student Portal</p>
                </div>

                <div class="rounded-2xl bg-white border border-slate-200 shadow-xl shadow-slate-200/70 p-7 sm:p-8">
                    <div class="mb-7">
                        <div class="w-12 h-12 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center mb-4">
                            <i class="fa-solid fa-user-graduate text-xl"></i>
                        </div>
                        <h2 class="text-2xl font-black text-slate-950">Student Login</h2>
                        <p class="text-sm text-slate-500 mt-1">Use your email or roll number to continue.</p>
                    </div>

                    @if ($errors->any())
                        <div class="mb-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm font-medium text-red-700">
                            <i class="fa-solid fa-circle-exclamation mr-2"></i>
                            {{ $errors->first() }}
                        </div>
                    @endif

                    <form action="{{ route('login') }}" method="POST" class="space-y-5">
                        @csrf

                        <div>
                            <label for="login" class="block text-sm font-bold text-slate-700 mb-2">Email or Roll Number</label>
                            <div class="relative">
                                <i class="fa-regular fa-user absolute left-4 top-1/2 -translate-y-1/2 text-slate-400"></i>
                                <input id="login" name="login" type="text" required autocomplete="username" value="{{ old('login') }}"
                                       placeholder="Enter email or roll number"
                                       class="w-full rounded-xl border-slate-300 bg-slate-50 py-3 pl-11 pr-4 text-slate-900 placeholder:text-slate-400 focus:border-indigo-500 focus:bg-white focus:ring-indigo-500">
                            </div>
                        </div>

                        <div>
                            <label for="password" class="block text-sm font-bold text-slate-700 mb-2">Password</label>
                            <div class="relative">
                                <i class="fa-solid fa-lock absolute left-4 top-1/2 -translate-y-1/2 text-slate-400"></i>
                                <input id="password" name="password" type="password" required autocomplete="current-password"
                                       placeholder="Enter password"
                                       class="w-full rounded-xl border-slate-300 bg-slate-50 py-3 pl-11 pr-12 text-slate-900 placeholder:text-slate-400 focus:border-indigo-500 focus:bg-white focus:ring-indigo-500">
                                <button type="button" onclick="togglePw()" class="absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 hover:text-indigo-600">
                                    <i id="eye-icon" class="fa-regular fa-eye"></i>
                                </button>
                            </div>
                        </div>

                        <button class="w-full rounded-xl bg-indigo-600 py-3 text-sm font-bold text-white shadow-lg shadow-indigo-200 hover:bg-indigo-700">
                            Login to Student Portal
                        </button>
                    </form>

                    <div class="mt-6 flex items-center justify-between text-sm">
                        <a href="{{ route('home') }}" class="font-semibold text-slate-600 hover:text-indigo-600">
                            <i class="fa-solid fa-arrow-left mr-1"></i>
                            Home
                        </a>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <script>
    function togglePw() {
        const input = document.getElementById('password');
        const icon = document.getElementById('eye-icon');
        input.type = input.type === 'password' ? 'text' : 'password';
        icon.classList.toggle('fa-eye');
        icon.classList.toggle('fa-eye-slash');
    }
    </script>
</body>
</html>
