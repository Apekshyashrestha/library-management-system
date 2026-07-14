@extends('Frontend.layouts.app')

@section('content')
<div class="space-y-6">
    <div class="bg-white border rounded-lg shadow-sm p-6 flex items-center gap-4">
        <div class="w-12 h-12 flex items-center justify-center bg-indigo-100 text-indigo-600 rounded-lg text-xl">
            <i class="fa-solid fa-book-open"></i>
        </div>
        <div>
            <h1 class="text-2xl font-bold text-gray-800">My Books</h1>
            <p class="text-sm text-gray-500">Current allocations and previous borrowing history.</p>
        </div>
    </div>

    <div class="bg-blue-50 border border-blue-200 rounded-lg shadow-sm overflow-hidden">
        <div class="px-5 py-4 border-b border-blue-200 flex items-center justify-between">
            <div>
                <h2 class="font-semibold text-blue-900">Current Allocation</h2>
                <p class="text-sm text-blue-700">Books currently issued to you.</p>
            </div>
            <span class="px-3 py-1 rounded-full bg-blue-600 text-white text-sm">{{ $currentIssues->count() }}</span>
        </div>

        <div class="overflow-x-auto bg-white">
            <table class="min-w-full divide-y divide-gray-200 whitespace-nowrap">
                <thead class="bg-blue-50 text-blue-900">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase">Book</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase">Barcode</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase">Issued</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase">Due</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase">Status</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase">Fine</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($currentIssues as $issue)
                        @php
                            $book = $issue->book->book;
                            $isOverdue = \Carbon\Carbon::parse($issue->due_date)->isPast();
                            $fine = $issue->calculateFine();
                            $hasUnpaidFine = $fine > 0 && (!$issue->fine_paid_at || $issue->fine < $fine);
                        @endphp
                        <tr class="hover:bg-blue-50/50">
                            <td class="px-4 py-3">
                                <p class="font-medium text-gray-800">{{ $book->title }}</p>
                                <p class="text-xs text-gray-500">{{ $book->author }}</p>
                            </td>
                            <td class="px-4 py-3 text-sm">{{ $issue->book->barcode ?? 'N/A' }}</td>
                            <td class="px-4 py-3 text-sm">{{ \Carbon\Carbon::parse($issue->issued_at)->format('d M Y') }}</td>
                            <td class="px-4 py-3 text-sm">{{ \Carbon\Carbon::parse($issue->due_date)->format('d M Y') }}</td>
                            <td class="px-4 py-3">
                                @if($isOverdue)
                                    <span class="px-2 py-1 text-xs rounded bg-red-100 text-red-700">Overdue</span>
                                @else
                                    <span class="px-2 py-1 text-xs rounded bg-blue-100 text-blue-700">Issued</span>
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                @if($fine > 0)
                                    <span class="{{ $hasUnpaidFine ? 'text-red-600' : 'text-green-600' }} font-medium">Rs {{ $fine }}</span>
                                    <span class="block text-xs {{ $hasUnpaidFine ? 'text-red-600' : 'text-green-600' }}">
                                        {{ $hasUnpaidFine ? 'Unpaid' : 'Paid' }}
                                    </span>
                                @else
                                    <span class="text-gray-400">-</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-6 text-center text-gray-500">No current allocations.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="bg-green-50 border border-green-200 rounded-lg shadow-sm overflow-hidden">
        <div class="px-5 py-4 border-b border-green-200 flex items-center justify-between">
            <div>
                <h2 class="font-semibold text-green-900">Previous History</h2>
                <p class="text-sm text-green-700">Books you have already returned.</p>
            </div>
            <span class="px-3 py-1 rounded-full bg-green-600 text-white text-sm">{{ $previousIssues->count() }}</span>
        </div>

        <div class="overflow-x-auto bg-white">
            <table class="min-w-full divide-y divide-gray-200 whitespace-nowrap">
                <thead class="bg-green-50 text-green-900">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase">Book</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase">Issued</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase">Due</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase">Returned</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase">Fine</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($previousIssues as $issue)
                        @php $book = $issue->book->book; @endphp
                        <tr class="hover:bg-green-50/50">
                            <td class="px-4 py-3">
                                <p class="font-medium text-gray-800">{{ $book->title }}</p>
                                <p class="text-xs text-gray-500">{{ $book->author }}</p>
                            </td>
                            <td class="px-4 py-3 text-sm">{{ \Carbon\Carbon::parse($issue->issued_at)->format('d M Y') }}</td>
                            <td class="px-4 py-3 text-sm">{{ \Carbon\Carbon::parse($issue->due_date)->format('d M Y') }}</td>
                            <td class="px-4 py-3 text-sm">{{ $issue->returned_at ? \Carbon\Carbon::parse($issue->returned_at)->format('d M Y') : '-' }}</td>
                            <td class="px-4 py-3 text-sm">{{ $issue->fine > 0 ? 'Rs ' . $issue->fine : '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-6 text-center text-gray-500">No previous history.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
