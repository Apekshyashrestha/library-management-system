@extends('layouts.app')
@section('content')

    <!-- Backdrop -->
    <div class="fixed inset-0 bg-black/50 backdrop-blur-sm flex items-center justify-center z-50">

        <!-- Modal -->
        <div class="bg-white w-full max-w-2xl rounded-2xl shadow-xl p-6 relative">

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
                    <h2 class="text-xl font-semibold text-slate-900">Edit Student</h2>
                    <p class="text-sm text-slate-500 mt-1">
                        Update the student details.
                    </p>
                </div>

                <a href="{{ route('student.index') }}" class="text-slate-400 hover:text-black text-2xl leading-none">
                    &times;
                </a>
            </div>

            <!-- Form -->
            <form method="POST" action="{{ route('student.update', $student->id) }}" class="space-y-6">
                @csrf
                @method('PUT')

                <!-- Grid -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                    <!-- Student Name -->
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">
                            Student Name
                        </label>
                        <input type="text" name="name" class="w-full rounded-lg border border-slate-300 px-3 py-2.5"
                            value="{{ old('name', $student->name) }}" required>
                    </div>

                    <!-- Roll Number -->
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">
                            Roll Number
                        </label>
                        <input type="text" name="roll_no" class="w-full rounded-lg border border-slate-300 px-3 py-2.5"
                            value="{{ old('roll_no', $student->roll_no) }}" required>
                    </div>

                    <!-- Email -->
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">
                            Email
                        </label>
                        <input type="email" name="email" class="w-full rounded-lg border border-slate-300 px-3 py-2.5"
                            value="{{ old('email', $student->email) }}" required>
                    </div>

                    <!-- Password -->
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">
                            Password
                        </label>
                        <input type="password" name="password" class="w-full rounded-lg border border-slate-300 px-3 py-2.5"
                            placeholder="Leave blank to keep current password">
                    </div>

                    <!-- Contact Number -->
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">
                            Contact Number
                        </label>
                        <input type="text" name="contact_number" class="w-full rounded-lg border border-slate-300 px-3 py-2.5"
                            value="{{ old('contact_number', $student->contact_number) }}" placeholder="Enter contact number">
                    </div>

                    <!-- Address -->
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">
                            Address
                        </label>
                        <input type="text" name="address" class="w-full rounded-lg border border-slate-300 px-3 py-2.5"
                            value="{{ old('address', $student->address) }}" placeholder="Enter address">
                    </div>

                    <!-- Faculty -->
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">
                            Faculty
                        </label>
                        <select name="faculty" class="w-full rounded-lg border border-slate-300 px-3 py-2.5">
                            <option value="">Select Faculty</option>
                            @foreach ($faculties as $faculty)
                                <option value="{{ $faculty->id }}"
                                    {{ old('faculty', $student->faculty_id) == $faculty->id ? 'selected' : '' }}>
                                    {{ $faculty->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Category -->
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">
                            Category
                        </label>
                        <select name="category" class="w-full rounded-lg border border-slate-300 px-3 py-2.5">
                            <option value="">Select Category</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}"
                                    {{ old('category', $student->category_id) == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }} ({{ $category->code }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <!-- Actions -->
                <div class="flex justify-end gap-3 pt-4 border-t border-slate-200">
                    <a href="{{ route('student.index') }}"
                        class="px-4 py-2 rounded-lg border border-slate-300 text-slate-600 hover:bg-slate-100">
                        Cancel
                    </a>

                    <button type="submit" class="px-6 py-2 rounded-lg bg-black text-white hover:bg-slate-800">
                        Update Student
                    </button>
                </div>
            </form>

        </div>
    </div>

@endsection
