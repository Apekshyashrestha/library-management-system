@extends('layouts.app')
@section('content')

    <!-- Backdrop -->
    <div class="fixed inset-0 bg-black/50 backdrop-blur-sm flex items-center justify-center z-50">

        <!-- Modal -->
        <div class="bg-white w-full max-w-2xl rounded-2xl shadow-xl p-6 relative">

            {{-- Success Message --}}
            @if (session('success'))
                <div class="text-center text-green-600 p-2 mb-3 bg-green-100 rounded">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Validation Errors --}}
            @if ($errors->any())
                <div class="bg-red-100 text-red-700 p-3 rounded mb-3">
                    <ul class="list-disc list-inside text-sm">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Header -->
            <div class="flex justify-between items-start mb-4">
                <div>
                    <h2 class="text-xl font-semibold text-slate-900">Add New Student</h2>
                    <p class="text-sm text-slate-500 mt-1">
                        Enter the details of the new student.
                    </p>
                </div>

                <a href="{{ route('student.index') }}" class="text-slate-400 hover:text-black text-2xl leading-none">
                    &times;
                </a>
            </div>

            <!-- Form -->
            <form method="POST" action="{{ route('student.store') }}" class="space-y-6">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                    <!-- Student Name -->
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">
                            Student Name
                        </label>
                        <input type="text" name="name"
                            class="w-full rounded-lg border border-slate-300 px-3 py-2.5 focus:border-black focus:ring-black"
                            placeholder="Enter student name" value="{{ old('name') }}" required>
                    </div>

                    <!-- Roll Number -->
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">
                            Roll Number
                        </label>
                        <input type="text" name="roll_no"
                            class="w-full rounded-lg border border-slate-300 px-3 py-2.5 focus:border-black focus:ring-black"
                            placeholder="Enter roll number" value="{{ old('roll_no') }}" required>
                    </div>

                    <!-- Email -->
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">
                            Email
                        </label>
                        <input type="email" name="email"
                            class="w-full rounded-lg border border-slate-300 px-3 py-2.5 focus:border-black focus:ring-black"
                            placeholder="student@email.com" value="{{ old('email') }}" required>
                    </div>

                    <!-- Password -->
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">
                            Password
                        </label>
                        <input type="password" name="password"
                            class="w-full rounded-lg border border-slate-300 px-3 py-2.5 focus:border-black focus:ring-black"
                            placeholder="Minimum 6 characters">
                    </div>

                    <!-- Contact Number -->
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">
                            Contact Number
                        </label>
                        <input type="text" name="contact_number"
                            class="w-full rounded-lg border border-slate-300 px-3 py-2.5 focus:border-black focus:ring-black"
                            placeholder="Enter contact number" value="{{ old('contact_number') }}">
                    </div>

                    <!-- Address -->
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">
                            Address
                        </label>
                        <input type="text" name="address"
                            class="w-full rounded-lg border border-slate-300 px-3 py-2.5 focus:border-black focus:ring-black"
                            placeholder="Enter address" value="{{ old('address') }}">
                    </div>

                    <!-- Faculty -->
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-slate-700 mb-1">
                            Faculty
                        </label>
                        <select name="faculty"
                            class="w-full rounded-lg border border-slate-300 px-3 py-2.5 focus:border-black focus:ring-black"
                            required>

                            <option value="">Select Faculty</option>

                            @foreach ($faculties as $faculty)
                                <option value="{{ $faculty->id }}"
                                    {{ old('faculty_id') == $faculty->id ? 'selected' : '' }}>
                                    {{ $faculty->name }}
                                </option>
                            @endforeach

                        </select>
                    </div>

                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-slate-700 mb-1">
                            Category
                        </label>
                        <select name="category"
                            class="w-full rounded-lg border border-slate-300 px-3 py-2.5 focus:border-black focus:ring-black"
                            required>

                            <option value="">Select Category</option>

                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}"
                                    {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}({{$category->code}})
                                </option>
                            @endforeach

                        </select>
                    </div>



                </div>

                <!-- Actions -->
                <div class="flex justify-end gap-3 pt-4 border-t border-slate-200">
                    <a href="{{ route('student.index') }}"
                        class="px-4 py-2 rounded-lg border border-slate-300 text-slate-600 hover:bg-slate-100 transition">
                        Cancel
                    </a>

                    <button type="submit" class="px-6 py-2 rounded-lg bg-black text-white hover:bg-slate-800 transition">
                        Save Student
                    </button>
                </div>

            </form>

        </div>
    </div>

@endsection
