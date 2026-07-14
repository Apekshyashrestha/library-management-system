<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Library</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">
</head>
<body class="bg-slate-50 text-slate-800">
    <header class="bg-white border-b border-slate-200 sticky top-0 z-40">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            <a href="{{ route('home') }}" class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-lg bg-indigo-600 text-white flex items-center justify-center">
                    <i class="fa-solid fa-book-open"></i>
                </div>
                <div>
                    <p class="font-bold text-slate-800 leading-tight">Sushma Godawari College</p>
                    <p class="text-xs text-slate-500">Library</p>
                </div>
            </a>

            <nav class="flex items-center gap-4 text-sm font-semibold">
                <a href="{{ route('home') }}" class="text-slate-600 hover:text-indigo-600">Home</a>
                <a href="{{ route('student.login') }}" class="px-4 py-2 rounded-lg bg-indigo-600 text-white hover:bg-indigo-700">Student Login</a>
            </nav>
        </div>
    </header>

    <main>
        <section class="bg-slate-900 text-white border-b border-slate-800">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
                <p class="text-sm font-semibold text-teal-300 uppercase tracking-wide">Library Help Desk</p>
                <h1 class="text-3xl sm:text-4xl font-black mt-3">Contact the Library</h1>
                <p class="text-slate-300 max-w-2xl mt-3">Reach out for book availability, borrowing help, returns, fines, and student portal support.</p>
            </div>
        </section>

        <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <div class="rounded-2xl border border-slate-200 bg-white p-4 sm:p-6 shadow-sm">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
                <div class="bg-slate-50 border border-slate-200 rounded-xl p-5">
                    <div class="w-11 h-11 rounded-lg bg-indigo-50 text-indigo-600 flex items-center justify-center mb-4">
                        <i class="fa-solid fa-location-dot"></i>
                    </div>
                    <h2 class="font-bold text-lg text-slate-800">Visit Library</h2>
                    <p class="text-sm text-slate-500 mt-2 leading-relaxed">Sushma Godawari College library counter. Please bring your student ID for borrowing and return support.</p>
                </div>

                <div class="bg-slate-50 border border-slate-200 rounded-xl p-5">
                    <div class="w-11 h-11 rounded-lg bg-teal-50 text-teal-600 flex items-center justify-center mb-4">
                        <i class="fa-solid fa-clock"></i>
                    </div>
                    <h2 class="font-bold text-lg text-slate-800">Library Hours</h2>
                    <p class="text-sm text-slate-500 mt-2 leading-relaxed">Contact the administration for current opening hours, holiday schedules, and exam-time library notices.</p>
                </div>

                <div class="bg-slate-50 border border-slate-200 rounded-xl p-5">
                    <div class="w-11 h-11 rounded-lg bg-amber-50 text-amber-600 flex items-center justify-center mb-4">
                        <i class="fa-solid fa-circle-info"></i>
                    </div>
                    <h2 class="font-bold text-lg text-slate-800">Student Support</h2>
                    <p class="text-sm text-slate-500 mt-2 leading-relaxed">For password, book request, due date, and fine questions, log in to your student portal first.</p>
                </div>
            </div>

            <div class="mt-5 grid grid-cols-1 lg:grid-cols-5 gap-5">
                <div class="lg:col-span-3 bg-white border border-slate-200 rounded-xl p-5">
                    <h2 class="text-xl font-bold text-slate-800">Quick Message</h2>
                    <p class="text-sm text-slate-500 mt-1">This form is ready for display. Connect it to email later if needed.</p>

                    <div class="mt-5 grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <input class="border p-1 rounded-lg border-red-300 bg-slate-50 focus:bg-white focus:border-indigo-500 focus:ring-indigo-500" placeholder="Full name">
                        <input class="border p-1 rounded-lg border-red-300 bg-slate-50 focus:bg-white focus:border-indigo-500 focus:ring-indigo-500" placeholder="Roll number or email">
                        <input class="sm:col-span-2 border p-1 rounded-lg border-red-300 bg-slate-50 focus:bg-white focus:border-indigo-500 focus:ring-indigo-500" placeholder="Subject">
                        <textarea rows="4" class="sm:col-span-2 border p-1 rounded-lg border-red-300 bg-slate-50 focus:bg-white focus:border-indigo-500 focus:ring-indigo-500" placeholder="Message"></textarea>
                    </div>

                    <button type="button" class="mt-5 inline-flex items-center gap-2 px-5 py-2.5 rounded-lg bg-indigo-600 text-white text-sm font-semibold hover:bg-indigo-700">
                        <i class="fa-solid fa-paper-plane"></i>
                        Send Message
                    </button>
                </div>

                <div class="lg:col-span-2 bg-slate-900 text-white rounded-xl p-5">
                    <h2 class="text-xl font-bold">Useful Links</h2>
                    <div class="mt-5 space-y-3">
                        <a href="{{ route('student.login') }}" class="flex items-center justify-between rounded-lg bg-white/10 px-4 py-3 hover:bg-white/15">
                            <span class="text-sm font-semibold">Student Portal</span>
                            <i class="fa-solid fa-arrow-right text-xs"></i>
                        </a>
                        <a href="{{ route('home') }}#notices" class="flex items-center justify-between rounded-lg bg-white/10 px-4 py-3 hover:bg-white/15">
                            <span class="text-sm font-semibold">Latest Notices</span>
                            <i class="fa-solid fa-arrow-right text-xs"></i>
                        </a>
                        
                    </div>
                </div>
            </div>
            </div>
        </section>
    </main>

    <footer class="bg-white border-t border-slate-200 px-4 py-5 text-center">
        <p class="text-sm font-semibold text-slate-700">
            Made by Shreya Dahal and Apekshya Shrestha
        </p>
        <p class="mt-1 text-xs text-slate-500">
            B.Sc.CSIT 7th Semester Students · 2026
        </p>
    </footer>
</body>
</html>
