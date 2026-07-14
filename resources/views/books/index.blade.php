@extends('layouts.app')

@section('content')

@php
if (!function_exists('highlightBook')) {
    function highlightBook($text, $query) {
        if (!$query) return e($text);
        return preg_replace(
            '/(' . preg_quote($query, '/') . ')/i',
            '<mark class="bg-yellow-200 text-yellow-900 rounded px-0.5 not-italic">$1</mark>',
            e($text)
        );
    }
}
@endphp

<div class="w-full space-y-4">

    {{-- ── FLASH MESSAGES ── --}}
    @if(session('success'))
        <div id="success-toast"
             class="flex items-center gap-3 bg-emerald-50 border border-emerald-200 text-emerald-700
                    text-sm rounded-xl px-4 py-3 shadow-sm transition-opacity duration-500">
            <span class="text-base">✅</span>
            <span class="flex-1 font-medium">{{ session('success') }}</span>
            <button onclick="document.getElementById('success-toast').remove()"
                    class="text-emerald-400 hover:text-emerald-600 text-xl leading-none">&times;</button>
        </div>
        <script>
            setTimeout(function () {
                const t = document.getElementById('success-toast');
                if (t) { t.style.opacity = '0'; setTimeout(() => t.remove(), 500); }
            }, 4000);
        </script>
    @endif

    @if(session('error'))
        <div class="flex items-center gap-3 bg-red-50 border border-red-200 text-red-700
                    text-sm rounded-xl px-4 py-3">
            <span>⚠️</span>
            <span class="flex-1">{{ session('error') }}</span>
        </div>
    @endif

    {{-- ── HEADER ── --}}
    <div class="flex flex-col xl:flex-row xl:items-center xl:justify-between gap-3">
        <div>
            <h2 class="text-xl font-bold text-slate-800 flex items-center gap-2">
                <span class="w-8 h-8 bg-indigo-600 rounded-lg flex items-center justify-center text-white text-sm shadow">
                    <i class="fa-solid fa-book text-xs"></i>
                </span>
                Books Catalog
            </h2>
            <p class="text-slate-500 text-sm mt-0.5 ml-10">Manage your library collection</p>
        </div>
        <a href="{{ route('books.create') }}"
           class="inline-flex items-center justify-center gap-1.5 px-4 py-2 rounded-lg
                  bg-indigo-600 text-white text-sm font-semibold hover:bg-indigo-700
                  transition-all active:scale-95 shadow-sm">
            + Add New Book
        </a>
    </div>

    {{-- ── SEARCH + COUNT ── --}}
    <div class="bg-white border border-slate-200 rounded-xl p-3 shadow-sm">
        <div class="flex flex-col xl:flex-row gap-3">

            <div class="flex-1 relative">
                <span class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-sm pointer-events-none">
                    <i class="fa-solid fa-magnifying-glass"></i>
                </span>
                <input type="text" id="book-search"
                       value="{{ $search ?? '' }}"
                       placeholder="Search title, author, ISBN or barcode…"
                       class="w-full pl-9 pr-3 py-2 text-sm border border-slate-300 rounded-lg
                              bg-slate-50 focus:bg-white focus:border-indigo-500 focus:ring-2
                              focus:ring-indigo-100 outline-none transition">
            </div>

            <div class="flex items-center gap-2 shrink-0">
                <span id="book-count-badge"
                      class="font-semibold text-indigo-700 bg-indigo-50 border border-indigo-100
                             px-3 py-1.5 rounded-full text-xs">
                    {{ $search ? $books->count() : $books->total() }} books
                </span>
                <span id="search-badge"
                      class="{{ ($search ?? '') ? '' : 'hidden' }}
                             text-xs bg-amber-50 border border-amber-200 text-amber-700 px-3 py-1.5 rounded-full">
                    for: <strong>{{ $search ?? '' }}</strong>
                </span>
            </div>
        </div>
    </div>

    {{-- ── TABLE ── --}}
    <div class="overflow-x-auto rounded-xl border border-slate-200 bg-white shadow-sm">
        <div class="min-w-[900px]">
            <table class="min-w-full text-sm">

                <thead class="bg-slate-900 text-white">
                    <tr>
                        <th class="px-3 py-3 text-center font-semibold text-xs uppercase tracking-wide w-10">#</th>
                        <th class="px-3 py-3 text-left font-semibold text-xs uppercase tracking-wide">Title</th>
                        <th class="px-3 py-3 text-left font-semibold text-xs uppercase tracking-wide hidden md:table-cell">Author</th>
                        <th class="px-3 py-3 text-left font-semibold text-xs uppercase tracking-wide hidden lg:table-cell">ISBN</th>
                        <th class="px-3 py-3 text-left font-semibold text-xs uppercase tracking-wide hidden xl:table-cell">Publisher</th>
                        <th class="px-3 py-3 text-center font-semibold text-xs uppercase tracking-wide hidden sm:table-cell">Year</th>
                        <th class="px-3 py-3 text-center font-semibold text-xs uppercase tracking-wide">Total</th>
                        <th class="px-3 py-3 text-center font-semibold text-xs uppercase tracking-wide">Avail.</th>
                        <th class="px-3 py-3 text-center font-semibold text-xs uppercase tracking-wide">Status</th>
                        <th class="px-3 py-3 text-center font-semibold text-xs uppercase tracking-wide">Action</th>
                    </tr>
                </thead>

                <tbody id="book-table" class="divide-y divide-gray-200">
                @forelse ($books as $book)
                    <tr class="hover:bg-slate-50 transition-colors">

                        {{-- # --}}
                        <td class="px-3 py-3 text-center text-slate-400 font-medium text-xs">
                            {{ $loop->iteration }}
                        </td>

                        {{-- Title --}}
                        <td class="px-3 py-3 max-w-[260px]">
                            <div class="font-semibold text-slate-800 leading-snug truncate"
                                 title="{{ $book->title }}">
                                {!! highlightBook($book->title, $search ?? '') !!}
                            </div>
                            <div class="text-xs text-slate-400 truncate mt-0.5 md:hidden">
                                {!! highlightBook($book->author, $search ?? '') !!}
                            </div>
                        </td>

                        {{-- Author --}}
                        <td class="px-3 py-3 hidden md:table-cell max-w-[180px]">
                            <span class="truncate block text-slate-600" title="{{ $book->author }}">
                                {!! highlightBook($book->author, $search ?? '') !!}
                            </span>
                        </td>

                        {{-- ISBN --}}
                        <td class="px-3 py-3 hidden lg:table-cell">
                            <span class="font-mono text-xs text-slate-500 tracking-wide">
                                {!! highlightBook($book->isbn, $search ?? '') !!}
                            </span>
                        </td>

                        {{-- Publisher --}}
                        <td class="px-3 py-3 hidden xl:table-cell max-w-[180px]">
                            <span class="truncate block text-slate-500 text-xs" title="{{ $book->publisher }}">
                                {!! highlightBook($book->publisher, $search ?? '') !!}
                            </span>
                        </td>

                        {{-- Year --}}
                        <td class="px-3 py-3 text-center hidden sm:table-cell text-slate-500 text-xs">
                            {{ $book->publication_year }}
                        </td>

                        {{-- Total --}}
                        <td class="px-3 py-3 text-center">
                            <span class="font-semibold text-slate-700">{{ $book->items_count }}</span>
                        </td>

                        {{-- Available --}}
                        <td class="px-3 py-3 text-center">
                            <span class="font-semibold {{ $book->available_items_count == 0 ? 'text-red-500' : 'text-emerald-600' }}">
                                {{ $book->available_items_count }}
                            </span>
                        </td>

                        {{-- Status --}}
                        <td class="px-3 py-3 text-center">
                            @if ($book->available_items_count == 0)
                                <span class="inline-flex px-2.5 py-1 rounded-full bg-red-100 text-red-600 text-xs font-bold">Out of Stock</span>
                            @elseif ($book->available_items_count <= 2)
                                <span class="inline-flex px-2.5 py-1 rounded-full bg-amber-100 text-amber-700 text-xs font-bold">Low Stock</span>
                            @else
                                <span class="inline-flex px-2.5 py-1 rounded-full bg-emerald-100 text-emerald-700 text-xs font-bold">Available</span>
                            @endif
                        </td>

                        {{-- Actions --}}
                        <td class="px-3 py-3 text-center">
                            <div class="flex items-center justify-center gap-1.5">
                                <a href="{{ route('books.view', $book->id) }}"
                                   class="px-2.5 py-1.5 bg-blue-100 text-blue-700 rounded-lg hover:bg-blue-600 hover:text-white transition-all font-medium text-xs"
                                   title="View copies">
                                    <i class="fa-solid fa-eye"></i>
                                </a>
                                <a href="{{ route('books.edit', $book->id) }}"
                                   class="px-2.5 py-1.5 bg-yellow-100 text-yellow-700 rounded-lg hover:bg-yellow-500 hover:text-white transition-all font-medium text-xs"
                                   title="Edit">
                                    <i class="fa-solid fa-pen"></i>
                                </a>
                                <button type="button"
                                        onclick="openDeleteModal({{ $book->id }}, '{{ addslashes($book->title) }}')"
                                        class="px-2.5 py-1.5 bg-red-100 text-red-700 rounded-lg hover:bg-red-500 hover:text-white transition-all font-medium text-xs"
                                        title="Delete">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                                <form id="delete-form-{{ $book->id }}"
                                      action="{{ route('books.destroy', $book->id) }}"
                                      method="POST" class="hidden">
                                    @csrf
                                    @method('DELETE')
                                </form>
                            </div>
                        </td>
                    </tr>

                @empty
                    <tr>
                        <td colspan="10" class="py-16 text-center">
                            <div class="text-4xl mb-3">📭</div>
                            @if($search ?? '')
                                <p class="text-slate-600 font-medium">No books found for "<strong>{{ $search }}</strong>"</p>
                                <p class="text-slate-400 text-xs mt-1">Try a different search term</p>
                            @else
                                <p class="text-slate-500 font-medium">No books in the catalog yet</p>
                                <a href="{{ route('books.create') }}"
                                   class="inline-block mt-3 text-indigo-600 text-sm underline">
                                    Add your first book
                                </a>
                            @endif
                        </td>
                    </tr>
                @endforelse
                </tbody>

            </table>
        </div>

        {{-- ── TABLE FOOTER ── --}}
        @if($books->count())
        <div class="px-4 py-3 border-t border-slate-100 bg-slate-50/60 flex flex-wrap items-center
                    justify-between gap-3">

            <p class="text-xs text-slate-400">
                @if($search)
                    Showing {{ $books->count() }} result(s) for
                    "<strong class="text-slate-600">{{ $search }}</strong>"
                @else
                    Showing
                    <span class="font-semibold text-slate-600">{{ $books->firstItem() }}</span>–<span class="font-semibold text-slate-600">{{ $books->lastItem() }}</span>
                    of <span class="font-semibold text-slate-600">{{ $books->total() }}</span> books
                @endif
            </p>

            @if(!$search && $books->hasPages())
                <div class="flex items-center gap-1">
                    @if($books->onFirstPage())
                        <span class="px-3 py-1.5 text-xs rounded-lg border border-slate-200 text-slate-300 cursor-not-allowed">← Prev</span>
                    @else
                        <a href="{{ $books->previousPageUrl() }}"
                           class="px-3 py-1.5 text-xs rounded-lg border border-slate-200 text-slate-600
                                  hover:bg-indigo-50 hover:border-indigo-300 hover:text-indigo-700 transition">← Prev</a>
                    @endif

                    @foreach($books->getUrlRange(max(1,$books->currentPage()-2), min($books->lastPage(),$books->currentPage()+2)) as $page => $url)
                        @if($page == $books->currentPage())
                            <span class="px-3 py-1.5 text-xs rounded-lg bg-indigo-600 text-white font-semibold border border-indigo-600">{{ $page }}</span>
                        @else
                            <a href="{{ $url }}"
                               class="px-3 py-1.5 text-xs rounded-lg border border-slate-200 text-slate-600
                                      hover:bg-indigo-50 hover:border-indigo-300 hover:text-indigo-700 transition">{{ $page }}</a>
                        @endif
                    @endforeach

                    @if($books->hasMorePages())
                        <a href="{{ $books->nextPageUrl() }}"
                           class="px-3 py-1.5 text-xs rounded-lg border border-slate-200 text-slate-600
                                  hover:bg-indigo-50 hover:border-indigo-300 hover:text-indigo-700 transition">Next →</a>
                    @else
                        <span class="px-3 py-1.5 text-xs rounded-lg border border-slate-200 text-slate-300 cursor-not-allowed">Next →</span>
                    @endif
                </div>
            @endif
        </div>
        @endif
    </div>

</div>{{-- end w-full --}}

{{-- ═══════════════ DELETE CONFIRM MODAL ═══════════════ --}}
<div id="deleteModal"
     class="fixed inset-0 z-50 hidden items-center justify-center p-4"
     onclick="if(event.target===this)closeDeleteModal()">

    <div class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm"></div>

    <div id="deleteModalCard"
         class="relative bg-white rounded-2xl shadow-2xl w-full max-w-md overflow-hidden
                transform transition-all duration-200 scale-95 opacity-0">

        <div class="h-1.5 bg-red-500"></div>

        <div class="px-7 py-6">

            <div class="flex justify-center mb-4">
                <div class="w-16 h-16 rounded-2xl bg-red-50 flex items-center justify-center text-3xl">
                    🗑️
                </div>
            </div>

            <h3 class="text-center text-xl font-extrabold text-slate-800 mb-1">Delete Book?</h3>
            <p class="text-center text-sm text-slate-400 mb-5">This action cannot be undone.</p>

            <div class="rounded-xl border border-slate-100 bg-slate-50 px-5 py-3.5 mb-6">
                <p class="text-xs text-slate-400 font-medium mb-1">Book title</p>
                <p id="deleteModalTitle" class="font-bold text-slate-800 text-sm leading-snug"></p>
            </div>

            <div class="flex gap-3">
                <button type="button" onclick="closeDeleteModal()"
                        class="flex-1 px-4 py-2.5 rounded-xl border border-slate-200 text-slate-700
                               text-sm font-semibold hover:bg-slate-50 transition-colors">
                    Cancel
                </button>
                <button type="button" id="deleteModalConfirm"
                        class="flex-1 px-4 py-2.5 rounded-xl text-white text-sm font-bold
                               bg-red-600 hover:bg-red-700 transition-colors shadow-lg shadow-red-200">
                    Yes, Delete
                </button>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function () {
    $('#book-search').focus();

    let delayTimer;
    $('#book-search').on('keyup', function () {
        clearTimeout(delayTimer);
        const query = $(this).val();

        delayTimer = setTimeout(function () {
            $.ajax({
                url: "{{ route('books.index') }}",
                type: "GET",
                data: { search: query },
                success: function (response) {
                    const doc = new DOMParser().parseFromString(response, 'text/html');

                    const newTbody = doc.getElementById('book-table');
                    if (newTbody) document.getElementById('book-table').innerHTML = newTbody.innerHTML;

                    const countEl = doc.getElementById('book-count-badge');
                    if (countEl) document.getElementById('book-count-badge').textContent = countEl.textContent;

                    const badge = document.getElementById('search-badge');
                    if (query.trim()) {
                        badge.querySelector('strong').textContent = query;
                        badge.classList.remove('hidden');
                    } else {
                        badge.classList.add('hidden');
                    }
                }
            });
        }, 300);
    });
});

// ── Delete modal ────────────────────────────────────────────────────────────
let _deleteId = null;

function openDeleteModal(id, title) {
    _deleteId = id;
    document.getElementById('deleteModalTitle').textContent = title;

    const modal = document.getElementById('deleteModal');
    const card  = document.getElementById('deleteModalCard');
    modal.classList.remove('hidden');
    modal.classList.add('flex');
    requestAnimationFrame(() => {
        card.classList.remove('scale-95', 'opacity-0');
        card.classList.add('scale-100', 'opacity-100');
    });

    document.getElementById('deleteModalConfirm').onclick = function () {
        closeDeleteModal();
        setTimeout(() => {
            if (_deleteId) document.getElementById('delete-form-' + _deleteId).submit();
        }, 180);
    };
}

function closeDeleteModal() {
    const modal = document.getElementById('deleteModal');
    const card  = document.getElementById('deleteModalCard');
    card.classList.remove('scale-100', 'opacity-100');
    card.classList.add('scale-95', 'opacity-0');
    setTimeout(() => {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }, 180);
    _deleteId = null;
}

document.addEventListener('keydown', e => { if (e.key === 'Escape') closeDeleteModal(); });
</script>

@endsection
