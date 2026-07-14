@extends('layouts.app')

@section('content')

<div class="max-w-2xl mx-auto mt-10 bg-white p-6 rounded-xl shadow">

    <h2 class="text-2xl font-bold mb-6">Add Catalog Category</h2>

    <form action="{{ route('item.category.store') }}" method="POST">
        @csrf

        <div class="mb-4">
            <label class="block text-sm font-semibold">Catalog Category Code</label>
            <input type="text" name="code"
                   value="{{ old('code') }}"
                   class="mt-1 w-full p-3 rounded-lg bg-gray-100 focus:outline-none focus:ring-1 focus:ring-gray-400"
                   placeholder="Enter Catalog Category code name"
                   required>

            @error('name')
                <div class="text-red-600 text-sm mt-1">{{ $message }}</div>
            @enderror
        </div>
        
        <div class="mb-4">
            <label class="block text-sm font-semibold">Catalog Category Name</label>
            <input type="text" name="name"
                   value="{{ old('name') }}"
                   class="mt-1 w-full p-3 rounded-lg bg-gray-100 focus:outline-none focus:ring-1 focus:ring-gray-400"
                   placeholder="Enter Category name"
                   required>

            @error('name')
                <div class="text-red-600 text-sm mt-1">{{ $message }}</div>
            @enderror
        </div>


        <div class="flex justify-end gap-3">
            <a href="{{ route('item.category.index') }}"
               class="px-4 py-2 border rounded-lg text-gray-600 hover:bg-gray-100">
                Cancel
            </a>

            <button type="submit"
                    class="px-5 py-2 bg-black text-white rounded-lg hover:bg-gray-800">
                Save Item Category
            </button>
        </div>

    </form>

</div>

@endsection
