<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login · Library</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">
</head>
<body class="min-h-screen bg-slate-50 text-slate-900">
    <main class="min-h-screen grid lg:grid-cols-2">
        <section class="hidden lg:flex bg-teal-50 border-r border-teal-100 p-12 flex-col justify-between">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-3">
                <div class="w-12 h-12 rounded-xl bg-white border border-teal-100 shadow-sm flex items-center justify-center">
                    <img src="{{ asset('images/sushmalogo.png') }}" class="w-9 h-9 object-contain" alt="Logo">
                </div>
                <div>
                    <p class="text-base font-bold text-slate-900">Sushma Godawari College</p>
                    <p class="text-sm text-teal-700">Library Administration</p>
                </div>
            </a>

            <div class="max-w-lg">
                <span class="inline-flex items-center gap-2 rounded-full bg-white px-4 py-2 text-sm font-semibold text-teal-700 border border-teal-100 shadow-sm">
                    <i class="fa-solid fa-shield-halved"></i>
                    Secure Admin Area
                </span>
                <h1 class="mt-6 text-5xl font-black leading-tight text-slate-950">Control the complete library system.</h1>
                <p class="mt-5 text-lg leading-8 text-slate-600">Manage students, books, issue returns, circulation rules, fines, reports, and public notices.</p>

                <div class="mt-8 grid grid-cols-2 gap-4">
                    <div class="rounded-xl bg-white border border-teal-100 p-4 shadow-sm">
                        <i class="fa-solid fa-book text-teal-600"></i>
                        <p class="mt-3 text-sm font-bold text-slate-800">Catalog</p>
                        <p class="text-xs text-slate-500 mt-1">Books and items</p>
                    </div>
                    <div class="rounded-xl bg-white border border-teal-100 p-4 shadow-sm">
                        <i class="fa-solid fa-bullhorn text-indigo-600"></i>
                        <p class="mt-3 text-sm font-bold text-slate-800">Notices</p>
                        <p class="text-xs text-slate-500 mt-1">Send updates</p>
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
                    <p class="text-sm text-slate-500">Library Administration</p>
                </div>

                <div class="rounded-2xl bg-white border border-slate-200 shadow-xl shadow-slate-200/70 p-7 sm:p-8">
                    <div class="mb-7">
                        <div class="w-12 h-12 rounded-xl bg-teal-50 text-teal-600 flex items-center justify-center mb-4">
                            <i class="fa-solid fa-user-shield text-xl"></i>
                        </div>
                        <h2 class="text-2xl font-black text-slate-950">Admin Login</h2>
                        <p class="text-sm text-slate-500 mt-1">Sign in to manage the library system.</p>
                    </div>

                    @if ($errors->has('login_error'))
                        <div class="mb-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm font-medium text-red-700">
                            <i class="fa-solid fa-circle-exclamation mr-2"></i>
                            {{ $errors->first('login_error') }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('admin.login') }}" class="space-y-5">
                        @csrf

                        <div>
                            <label for="username" class="block text-sm font-bold text-slate-700 mb-2">Email Address</label>
                            <div class="relative">
                                <i class="fa-regular fa-envelope absolute left-4 top-1/2 -translate-y-1/2 text-slate-400"></i>
                                <input id="username" type="email" name="username" required autocomplete="email"
                                       placeholder="admin@godawari.edu.np"
                                       class="w-full rounded-xl border-slate-300 bg-slate-50 py-3 pl-11 pr-4 text-slate-900 placeholder:text-slate-400 focus:border-teal-500 focus:bg-white focus:ring-teal-500">
                            </div>
                        </div>

                        <div>
                            <label for="password" class="block text-sm font-bold text-slate-700 mb-2">Password</label>
                            <div class="relative">
                                <i class="fa-solid fa-lock absolute left-4 top-1/2 -translate-y-1/2 text-slate-400"></i>
                                <input id="password" type="password" name="password" required autocomplete="current-password"
                                       placeholder="Enter password"
                                       class="w-full rounded-xl border-slate-300 bg-slate-50 py-3 pl-11 pr-12 text-slate-900 placeholder:text-slate-400 focus:border-teal-500 focus:bg-white focus:ring-teal-500">
                                <button type="button" onclick="togglePassword()" class="absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 hover:text-teal-600">
                                    <i id="eye-icon" class="fa-regular fa-eye"></i>
                                </button>
                            </div>
                        </div>

                        <button class="w-full rounded-xl bg-teal-600 py-3 text-sm font-bold text-white shadow-lg shadow-teal-200 hover:bg-teal-700">
                            Login to Admin Dashboard
                        </button>
                    </form>

                    <div class="mt-6 flex items-center justify-between text-sm">
                        <a href="{{ route('home') }}" class="font-semibold text-slate-600 hover:text-teal-600">
                            <i class="fa-solid fa-arrow-left mr-1"></i>
                            Home
                        </a>
                        <a href="{{ route('student.login') }}" class="font-semibold text-teal-600 hover:text-teal-800">Student Login</a>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <script>
    function togglePassword() {
        const input = document.getElementById('password');
        const icon = document.getElementById('eye-icon');
        input.type = input.type === 'password' ? 'text' : 'password';
        icon.classList.toggle('fa-eye');
        icon.classList.toggle('fa-eye-slash');
    }
    </script>
</body>
</html>
