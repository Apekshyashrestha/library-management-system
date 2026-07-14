@extends('Frontend.layouts.app')

@section('content')
<div class="max-w-5xl mx-auto space-y-6">
    <div class="bg-white border rounded-lg shadow-sm p-6">
        <div class="flex flex-col lg:flex-row lg:items-start lg:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">{{ $book->title }}</h1>
                <p class="text-gray-600 mt-1">{{ $book->author }}</p>
                <div class="flex flex-wrap gap-2 mt-3 text-xs">
                    <span class="px-2 py-1 bg-gray-100 rounded">ISBN: {{ $book->isbn ?? 'N/A' }}</span>
                    <span class="px-2 py-1 bg-gray-100 rounded">Category: {{ $book->category->name ?? 'N/A' }}</span>
                    <span class="px-2 py-1 bg-gray-100 rounded">Department: {{ $book->faculty->name ?? 'N/A' }}</span>
                </div>
            </div>

            <div class="grid grid-cols-3 gap-2 text-center min-w-72">
                <div class="bg-blue-50 border border-blue-100 rounded p-3">
                    <p class="text-xs text-blue-700">Total</p>
                    <p class="text-2xl font-bold text-blue-700">{{ $totalItems }}</p>
                </div>
                <div class="bg-green-50 border border-green-100 rounded p-3">
                    <p class="text-xs text-green-700">Available</p>
                    <p class="text-2xl font-bold text-green-700">{{ $availableItems }}</p>
                </div>
                <div class="bg-red-50 border border-red-100 rounded p-3">
                    <p class="text-xs text-red-700">Issued</p>
                    <p class="text-2xl font-bold text-red-700">{{ $issuedItems }}</p>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-6 text-sm">
            <div>
                <p><span class="font-semibold">Publisher:</span> {{ $book->publisher ?? 'N/A' }}</p>
                <p><span class="font-semibold">Publication Year:</span> {{ $book->publication_year ?? 'N/A' }}</p>
                <p><span class="font-semibold">Edition:</span> {{ $book->edition ?? 'N/A' }}</p>
            </div>
            <div>
                <p><span class="font-semibold">Pages:</span> {{ $book->pages ?? 'N/A' }}</p>
                <p><span class="font-semibold">Source:</span> {{ $book->source ?? 'N/A' }}</p>
                <p><span class="font-semibold">Accession Range:</span> {{ $book->accnofrom ?? '-' }} - {{ $book->accnoto ?? '-' }}</p>
            </div>
        </div>

        @if($book->description)
            <div class="mt-6">
                <h2 class="font-semibold text-gray-800 mb-2">Description</h2>
                <p class="text-sm text-gray-600">{{ $book->description }}</p>
            </div>
        @endif
    </div>

    <div class="bg-white border rounded-lg shadow-sm overflow-hidden">
        <div class="px-4 py-3 border-b">
            <h2 class="font-semibold text-gray-800">Copy Availability</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Barcode</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Due Date</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($book->items as $item)
                        @php
                            $activeIssue = $item->issue && $item->issue->status === 'issued' ? $item->issue : null;
                        @endphp
                        <tr>
                            <td class="px-4 py-3 text-sm">{{ $item->barcode }}</td>
                            <td class="px-4 py-3">
                                @if($activeIssue)
                                    <span class="px-2 py-1 text-xs rounded bg-red-100 text-red-700">Issued</span>
                                @else
                                    <span class="px-2 py-1 text-xs rounded bg-green-100 text-green-700">Available</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-sm text-gray-600">
                                {{ $activeIssue ? \Carbon\Carbon::parse($activeIssue->due_date)->format('d M Y') : '-' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="px-4 py-6 text-center text-gray-500">No copies added.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
