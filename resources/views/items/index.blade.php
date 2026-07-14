@extends('layouts.app')

@section('content')

<div class="px-4 py-6 space-y-5">

    {{-- Header --}}
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-xl font-bold text-slate-800 flex items-center gap-2">
                <span class="w-8 h-8 bg-indigo-600 rounded-lg flex items-center justify-center text-white text-sm shadow">
                    <i class="fa-solid fa-layer-group text-xs"></i>
                </span>
                Catalog Categories
            </h1>
            <p class="text-xs text-slate-500 mt-0.5 ml-10">Manage catalog categories</p>
        </div>
        <a href="{{ route('item.category.create') }}"
           class="inline-flex items-center gap-1.5 bg-indigo-600 hover:bg-indigo-700 text-white
                  text-sm font-semibold px-4 py-2 rounded-lg shadow transition-all active:scale-95">
            + Add Catalog Category
        </a>
    </div>

    {{-- Flash messages --}}
    @if(session('success'))
        <div class="bg-green-50 border border-green-200 text-green-700 text-sm rounded-xl px-4 py-3">
            ✅ {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="bg-red-50 border border-red-200 text-red-700 text-sm rounded-xl px-4 py-3">
            ⚠️ {{ session('error') }}
        </div>
    @endif

    {{-- Table card --}}
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm border-collapse">
                <thead class="bg-slate-50 border-b border-slate-200">
                    <tr>
                        <th class="px-5 py-3 text-left text-xs font-bold text-slate-500 uppercase tracking-wide w-12">#</th>
                        <th class="px-5 py-3 text-left text-xs font-bold text-slate-500 uppercase tracking-wide">Category Name</th>
                        <th class="px-5 py-3 text-left text-xs font-bold text-slate-500 uppercase tracking-wide">Code</th>
                        <th class="px-5 py-3 text-center text-xs font-bold text-slate-500 uppercase tracking-wide">Books</th>
                        <th class="px-5 py-3 text-center text-xs font-bold text-slate-500 uppercase tracking-wide">Action</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">
                    @forelse($categories as $category)
                        <tr class="hover:bg-indigo-50/40 transition-colors">

                            <td class="px-5 py-3 text-slate-400 text-xs font-medium">
                                {{ $loop->iteration }}
                            </td>

                            <td class="px-5 py-3 font-semibold text-slate-800">
                                {{ $category->name }}
                            </td>

                            <td class="px-5 py-3">
                                <span class="font-mono text-xs bg-slate-100 text-slate-600 px-2 py-0.5 rounded">
                                    {{ $category->code }}
                                </span>
                            </td>

                            <td class="px-5 py-3 text-center">
                                @if($category->books_count > 0)
                                    <span class="inline-block bg-indigo-100 text-indigo-700 text-xs font-bold px-2.5 py-0.5 rounded-full">
                                        {{ $category->books_count }}
                                    </span>
                                @else
                                    <span class="text-slate-300 text-xs">0</span>
                                @endif
                            </td>

                            <td class="px-5 py-3 text-center">
                                <div class="flex items-center justify-center gap-2">
                                    <a href="{{ route('item.category.edit', $category->id) }}"
                                       class="inline-flex items-center justify-center w-7 h-7 rounded-md
                                              bg-amber-50 text-amber-600 hover:bg-amber-500 hover:text-white
                                              transition-all text-xs" title="Edit">
                                        ✏️
                                    </a>

                                    @if($category->books_count > 0)
                                        <span class="inline-flex items-center justify-center w-7 h-7 rounded-md
                                                     bg-slate-100 text-slate-400 cursor-not-allowed text-xs"
                                              title="Cannot delete — {{ $category->books_count }} book(s) assigned">
                                            🗑
                                        </span>
                                    @else
                                        <form action="{{ route('item.category.destroy', $category->id) }}"
                                              method="POST" class="inline"
                                              onsubmit="return confirm('Delete category: {{ $category->name }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="inline-flex items-center justify-center w-7 h-7 rounded-md
                                                           bg-red-50 text-red-500 hover:bg-red-500 hover:text-white
                                                           transition-all text-xs" title="Delete">
                                                🗑
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-14 text-center text-slate-400">
                                <div class="text-3xl mb-2">📂</div>
                                No categories found
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($categories->count())
        <div class="px-5 py-2.5 border-t border-slate-100 bg-slate-50/60 flex items-center
                    justify-between text-xs text-slate-400">
            <span>{{ $categories->count() }} {{ Str::plural('category', $categories->count()) }} total</span>
            <span>Categories with books <span class="text-slate-500 font-medium">cannot be deleted</span></span>
        </div>
        @endif

        {{-- Pagination --}}
        @if($categories->hasPages())
        <div class="px-5 py-3 border-t border-slate-100 flex items-center justify-center gap-1">
            {{ $categories->links('pagination::tailwind') }}
        </div>
        @endif
    </div>

</div>

@endsection
