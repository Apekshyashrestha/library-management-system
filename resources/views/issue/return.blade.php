@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto bg-white rounded-xl shadow p-6">
    <h1 class="text-2xl font-bold mb-4">Return Book</h1>

    <div class="space-y-2 text-gray-700">
        <p><span class="font-semibold">Student:</span> {{ $issue->student->name }}</p>
        <p><span class="font-semibold">Book:</span> {{ $issue->book->book->title ?? 'N/A' }}</p>
        <p><span class="font-semibold">Barcode:</span> {{ $issue->book->barcode }}</p>
        <p><span class="font-semibold">Due Date:</span> {{ $issue->due_date }}</p>
    </div>

    @php
        $hasUnpaidFine = $fine['amount'] > 0 && (!$issue->fine_paid_at || $issue->fine < $fine['amount']);
    @endphp

    @if($hasUnpaidFine)
        <div class="mt-6 p-4 bg-red-50 border border-red-200 text-red-800 rounded-lg">
            Fine must be cleared before return. Late by {{ $fine['days_late'] }} day(s), Rs {{ $fine['amount'] }}.
        </div>

        <a href="{{ route('issue.fines', ['search' => $issue->student->roll_no]) }}"
           class="mt-4 inline-flex px-4 py-2 bg-amber-600 text-white rounded-lg hover:bg-amber-700">
            Open Fine Clearance
        </a>
    @else
        <form action="{{ route('issue.return') }}" method="GET" class="mt-6">
            <input type="hidden" name="barcode" value="{{ $issue->book->barcode }}">
            <button class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                Confirm Return
            </button>
        </form>
    @endif
</div>
@endsection
