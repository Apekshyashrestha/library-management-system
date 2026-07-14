@forelse($books as $book)
    <a href="{{ route('student.books.show', $book->id) }}" class="block p-3 border-b last:border-b-0 hover:bg-gray-50">
        <div class="flex items-start justify-between gap-3">
            <div>
                <p class="text-sm font-semibold text-gray-800">{{ $book->title }}</p>
                <p class="text-xs text-gray-500">{{ $book->author }}{{ $book->isbn ? ' | ISBN: ' . $book->isbn : '' }}</p>
                <p class="text-xs text-gray-500">{{ $book->category->name ?? 'Uncategorized' }}</p>
            </div>
            <div class="text-right">
                @if($book->available_count > 0)
                    <span class="inline-block px-2 py-1 text-xs rounded bg-green-100 text-green-700 font-semibold">
                        Available: {{ $book->available_count }}
                    </span>
                @else
                    <span class="inline-block px-2 py-1 text-xs rounded bg-red-100 text-red-700 font-semibold">
                        Not Available
                    </span>
                @endif
                <p class="text-xs text-gray-500 mt-1">
                    Total {{ $book->total_item_count }} | Issued {{ $book->issued_count }}
                </p>
            </div>
        </div>
    </a>
@empty
    <div class="p-3 text-sm text-gray-500">No matching books found.</div>
@endforelse
