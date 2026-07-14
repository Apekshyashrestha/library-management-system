@extends('layouts.app')

@section('content')

<!-- Dashboard Header -->
<div class="mb-8">
    <h1 class="text-3xl font-bold text-gray-900">
        Admin Dashboard
    </h1>
    <p class="text-gray-600 mt-1">
        Welcome back, <span class="font-medium">{{ auth('admin')->user()->username }}</span>
    </p>
</div>

<!-- Quick Start Guide -->
<div class="bg-blue-50 border border-blue-200 rounded-3xl p-8 shadow-sm">

    <!-- Header -->
    <div class="mb-6">
        <div class="flex items-center gap-3">
            <div class="w-8 h-8 flex items-center justify-center rounded-full bg-blue-600 text-white font-bold">
                ✓
            </div>
            <h2 class="text-xl font-semibold text-gray-900">Quick Start Guide</h2>
        </div>

        <p class="text-gray-600 mt-2">
            Welcome to the library management system! Follow these steps to get started:
        </p>
    </div>

    <!-- Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

        <!-- Step 1 -->
        <div class="bg-white rounded-2xl border p-6 hover:shadow-md transition">
            <div class="flex items-start gap-4">
                <div class="w-10 h-10 flex items-center justify-center rounded-full bg-blue-100 text-blue-600 font-bold">1</div>
                <div class="flex-1">
                    <h3 class="text-lg font-semibold text-gray-900">
                        Add Members
                    </h3>
                    <p class="text-gray-600 mt-1">
                        Start by adding students, faculty, and staff members to the system.
                    </p>

                    <a href="{{ route('student.index') }}"
                       class="inline-block mt-4 px-4 py-2 border rounded-lg text-sm font-medium hover:bg-gray-50 transition">
                        Go to Members
                    </a>
                </div>
            </div>
        </div>

        <!-- Step 2 -->
        <div class="bg-white rounded-2xl border p-6 hover:shadow-md transition">
            <div class="flex items-start gap-4">
                <div class="w-10 h-10 flex items-center justify-center rounded-full bg-blue-100 text-blue-600 font-bold">2</div>
                <div class="flex-1">
                    <h3 class="text-lg font-semibold text-gray-900">
                        Add Books
                    </h3>
                    <p class="text-gray-600 mt-1">
                        Add your library's book collection with ISBN, author, and category details.
                    </p>

                    <a href="{{ route('books.index') }}"
                       class="inline-block mt-4 px-4 py-2 border rounded-lg text-sm font-medium hover:bg-gray-50 transition">
                        Go to Books
                    </a>
                </div>
            </div>
        </div>

        <!-- Step 3 -->
        <div class="bg-white rounded-2xl border p-6 hover:shadow-md transition">
            <div class="flex items-start gap-4">
                <div class="w-10 h-10 flex items-center justify-center rounded-full bg-blue-100 text-blue-600 font-bold">3</div>
                <div class="flex-1">
                    <h3 class="text-lg font-semibold text-gray-900">
                        Issue Books
                    </h3>
                    <p class="text-gray-600 mt-1">
                        Issue books to members and track due dates automatically.
                    </p>

                    <a href="{{ route('issue.index') }}"
                       class="inline-block mt-4 px-4 py-2 border rounded-lg text-sm font-medium hover:bg-gray-50 transition">
                        Issue Books
                    </a>
                </div>
            </div>
        </div>

        <!-- Step 4 -->
        <div class="bg-white rounded-2xl border p-6 hover:shadow-md transition">
            <div class="flex items-start gap-4">
                <div class="w-10 h-10 flex items-center justify-center rounded-full bg-blue-100 text-blue-600 font-bold">4</div>
                <div class="flex-1">
                    <h3 class="text-lg font-semibold text-gray-900">
                        Manage Circulation Rules
                    </h3>
                    <p class="text-gray-600 mt-1">
                        Set max items, allowed days, and daily fines by department, patron, and catalog category.
                    </p>

                    <a href="{{ route('circulation-rules.index') }}"
                       class="inline-block mt-4 px-4 py-2 border rounded-lg text-sm font-medium hover:bg-gray-50 transition">
                        Circulation Rules
                    </a>
                </div>
            </div>
        </div>

        <!-- Step 5 -->
        <div class="bg-white rounded-2xl border p-6 hover:shadow-md transition">
            <div class="flex items-start gap-4">
                <div class="w-10 h-10 flex items-center justify-center rounded-full bg-blue-100 text-blue-600 font-bold">5</div>
                <div class="flex-1">
                    <h3 class="text-lg font-semibold text-gray-900">
                        View Reports
                    </h3>
                    <p class="text-gray-600 mt-1">
                        Monitor library activity, popular books, and overdue items.
                    </p>

                    <a href="{{ url('/test') }}"
   class="inline-block mt-4 px-4 py-2 border rounded-lg text-sm font-medium hover:bg-gray-50 transition">
    View Reports
</a>

                    </a>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection
