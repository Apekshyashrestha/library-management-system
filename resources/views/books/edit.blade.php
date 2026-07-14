@extends('layouts.app')

@section('content')

<div class="fixed inset-0 bg-black/60 backdrop-blur-sm flex items-center justify-center z-50 p-4">

    <div class="bg-white w-full max-w-3xl max-h-[92vh] overflow-y-auto rounded-xl shadow-xl border border-gray-200">

        <!-- Header -->
        <div class="sticky top-0 bg-indigo-600 px-5 py-4 flex justify-between items-center rounded-t-xl">
            <div>
                <h2 class="text-white font-semibold text-lg">Edit Book</h2>
                <p class="text-indigo-200 text-xs">Update book details</p>
            </div>
            <a href="{{ route('books.index') }}" class="text-white text-xl">&times;</a>
        </div>

        <!-- Errors -->
        @if ($errors->any())
            <div class="m-4 border border-red-300 bg-red-50 text-red-600 text-sm p-3 rounded-md">
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('books.update', $book->id) }}" method="POST" class="p-5 space-y-4">
            @csrf
            @method('PUT')

            <!-- SECTION 1 -->
            <div class="border border-gray-200 rounded-lg">
                <div class="px-4 py-2 bg-gray-50 border-b text-xs font-semibold text-gray-700 uppercase">
                    Book Information
                </div>

                <div class="p-4 grid grid-cols-1 md:grid-cols-2 gap-3">

                    <div>
                        <label class="block text-sm font-medium text-gray-800 mb-1">Title</label>
                        <input type="text" name="title"
                            value="{{ old('title', $book->title) }}"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md text-sm bg-white focus:ring-1 focus:ring-indigo-500 focus:border-indigo-500 outline-none">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-800 mb-1">Author</label>
                        <input type="text" name="author"
                            value="{{ old('author', $book->author) }}"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md text-sm">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-800 mb-1">ISBN</label>
                        <input type="text" name="isbn"
                            value="{{ old('isbn', $book->isbn) }}"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md text-sm">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-800 mb-1">Category</label>
                        <select name="category_id"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md text-sm bg-white">
                            @foreach($item_categories as $cat)
                                <option value="{{ $cat->id }}"
                                    {{ $book->category_id == $cat->id ? 'selected' : '' }}>
                                    {{ $cat->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-800 mb-1">Faculty</label>
                        <select name="faculty_id"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md text-sm bg-white">
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}"
                                    {{ $book->faculty_id == $cat->id ? 'selected' : '' }}>
                                    {{ $cat->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                </div>
            </div>

            <!-- SECTION 2 -->
            <div class="border border-gray-200 rounded-lg">
                <div class="px-4 py-2 bg-gray-50 border-b text-xs font-semibold text-gray-700 uppercase">
                    Publication Details
                </div>

                <div class="p-4 grid grid-cols-2 md:grid-cols-4 gap-3">

                    <div>
                        <label class="block text-sm font-medium text-gray-800 mb-1">Publisher</label>
                        <input type="text" name="publisher"
                            value="{{ old('publisher', $book->publisher) }}"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md text-sm">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-800 mb-1">Year</label>
                        <input type="number" name="publication_year"
                            value="{{ old('publication_year', $book->publication_year) }}"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md text-sm">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-800 mb-1">Edition</label>
                        <input type="text" name="edition"
                            value="{{ old('edition', $book->edition) }}"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md text-sm">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-800 mb-1">Condition</label>
                        <select name="condition"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md text-sm bg-white">
                            <option {{ $book->condition == 'New' ? 'selected' : '' }}>New</option>
                            <option {{ $book->condition == 'Good' ? 'selected' : '' }}>Good</option>
                            <option {{ $book->condition == 'Old' ? 'selected' : '' }}>Old</option>
                        </select>
                    </div>

                </div>
            </div>

            <!-- SECTION 3 -->
            <div class="border border-gray-200 rounded-lg">
                <div class="px-4 py-2 bg-gray-50 border-b text-xs font-semibold text-gray-700 uppercase">
                    Inventory
                </div>

                <div class="p-4 grid grid-cols-2 md:grid-cols-3 gap-3">

                    <div>
                        <label class="block text-sm font-medium text-gray-800 mb-1">Total Copies</label>
                        <input type="number" name="total_copies"
                            value="{{ old('total_copies', $book->total_copies) }}"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md text-sm">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-800 mb-1">Price</label>
                        <input type="number" name="price"
                            value="{{ old('price', $book->price) }}"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md text-sm">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-800 mb-1">Pages</label>
                        <input type="number" name="pages"
                            value="{{ old('pages', $book->pages) }}"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md text-sm">
                    </div>

                </div>
            </div>

            <!-- SECTION 4 -->
            <div class="border border-gray-200 rounded-lg p-4 space-y-3">

                <div>
                    <label class="block text-sm font-medium text-gray-800 mb-1">Source</label>
                    <input type="text" name="source"
                        value="{{ old('source', $book->source) }}"
                        class="w-full px-3 py-2 border border-gray-300 rounded-md text-sm">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-800 mb-1">Description</label>
                    <textarea name="description"
                        class="w-full px-3 py-2 border border-gray-300 rounded-md text-sm h-20">{{ old('description', $book->description) }}</textarea>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-800 mb-1">Remarks</label>
                    <textarea name="remarks"
                        class="w-full px-3 py-2 border border-gray-300 rounded-md text-sm h-20">{{ old('remarks', $book->remarks) }}</textarea>
                </div>

            </div>

            <!-- Actions -->
            <div class="flex justify-end gap-3 p-4 border-t">
                <a href="{{ route('books.index') }}"
                    class="px-4 py-2 border border-gray-300 rounded-md text-sm hover:bg-gray-100">
                    Cancel
                </a>

                <button type="submit"
                    class="px-5 py-2 bg-indigo-600 text-white rounded-md text-sm hover:bg-indigo-700">
                    Update Book
                </button>
            </div>

        </form>
    </div>
</div>

@endsection