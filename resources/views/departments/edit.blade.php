@extends('layouts.app')

@section('content')

<div class="max-w-2xl mx-auto mt-10 bg-white p-6 rounded-xl shadow">

    <h2 class="text-2xl font-bold mb-6">Edit Department</h2>

    <form action="{{ route('departments.update', $department->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-4">
            <label class="block text-sm font-semibold">Department Name</label>
            <div class="border-1">
                Code <span class="text-2xl text-black font-bold">{{$department->code}}</span>
                
                <span class="text-red-600">This is not Editable</span>
                
            </div>
            <input type="text" name="name"
                   value="{{ old('name', $department->name) }}"
                   class="mt-1 w-full p-3 rounded-lg bg-gray-100 focus:outline-none focus:ring-1 focus:ring-gray-400"
                   required>

            @error('name')
                <div class="text-red-600 text-sm mt-1">{{ $message }}</div>
            @enderror
        </div>

        <div class="flex justify-end gap-3">
            <a href="{{ route('departments.index') }}"
               class="px-4 py-2 border rounded-lg text-gray-600 hover:bg-gray-100">
                Cancel
            </a>

            <button type="submit"
                    class="px-5 py-2 bg-black text-white rounded-lg hover:bg-gray-800">
                Update Department
            </button>
        </div>

    </form>

</div>

@endsection
