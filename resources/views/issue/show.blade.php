@extends('layouts.app')

@section('content')
    <div class="max-w-7xl mx-auto px-4 py-8 space-y-8">

        @if (session('success'))
            <div class="bg-green-100 text-green-700 p-4 rounded-xl">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="bg-red-100 text-red-700 p-4 rounded-xl">
                {{ session('error') }}
            </div>
        @endif

        <!-- PROFILE -->
        <div class="bg-[#0F4F4F] rounded-3xl p-6 text-white shadow">
            <div class="flex flex-col lg:flex-row justify-between items-center gap-6">

                <div>
                    <h1 class="text-2xl font-bold">{{ $student->name }}</h1>
                    <p>Roll No: {{ $student->roll_no }}</p>
                </div>

                <!-- ISSUE FORM -->
                <form action="{{ route('issue.store') }}" method="get" class="flex gap-3">

                    <input type="hidden" name="student_id" value="{{ $student->id }}">

                    <input type="text" name="barcode" id="barcodeInput" placeholder="Scan barcode"
                        class="p-3 rounded-xl text-black bg-white" required>

                    <button class="bg-white text-indigo-600 px-4 py-2 rounded-xl font-semibold hover:bg-amber-200">
                        Issue
                    </button>
                </form>

            </div>

        </div>


        <!-- ISSUED TABLE -->
        <div class="bg-white rounded-3xl shadow p-6">

            <h2 class="text-lg font-semibold mb-6">Issued Books</h2>

            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">

                    <thead>
                        <tr class="border-b text-gray-500 uppercase text-xs">
                            <th class="py-3 text-left">Book</th>
                            <th>Issued</th>
                            <th>Due</th>
                            <th>Fine</th>
                            <th>Status</th>
                            <th>Action</th>

                        </tr>
                    </thead>

                    <tbody>

                        @forelse($student->issues as $issue)
                            <tr class="border-b">

                                <td class="py-4">
                                    {{ $issue->book->book->title ?? 'N/A' }}
                                    <br>
                                    <span class="text-xs text-gray-500">
                                        Barcode: {{ $issue->book->barcode }}
                                    </span>
                                </td>

                                <td>{{ $issue->issued_at }}</td>
                                <td>{{ $issue->due_date }}</td>

                                @php
                                    $fineAmount = $issue->calculateFine();
                                    $hasUnpaidFine = $fineAmount > 0 && (!$issue->fine_paid_at || $issue->fine < $fineAmount);
                                @endphp

                                <td>
                                    @if ($fineAmount > 0)
                                        <span class="{{ $hasUnpaidFine ? 'text-red-600' : 'text-green-600' }} font-semibold">
                                            Rs {{ $fineAmount }}
                                        </span>
                                        <br>
                                        <span class="text-xs text-gray-500">
                                            {{ $hasUnpaidFine ? 'Unpaid' : 'Paid' }}
                                        </span>
                                    @else
                                        <span class="text-gray-400">-</span>
                                    @endif
                                </td>

                                <td>
                                    @if ($issue->status == 'returned')
                                        <span class="text-green-600">Returned</span>
                                    @else
                                        <span class="text-yellow-600">Issued</span>
                                    @endif
                                </td>

                                <td>
                                    @if ($hasUnpaidFine)
                                        <a href="{{ route('issue.fines', ['search' => $student->roll_no]) }}"
                                           class="px-3 py-2 bg-amber-100 text-amber-800 rounded-lg text-xs font-semibold hover:bg-amber-200">
                                            Go to Fines
                                        </a>
                                    @else
                                        <span class="text-xs text-gray-400">No action</span>
                                    @endif
                                </td>



                            </tr>

                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-6 text-gray-400">
                                    No books issued
                                </td>
                            </tr>
                        @endforelse

                    </tbody>

                </table>
            </div>

        </div>

    </div>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const barcodeInput = document.getElementById("barcodeInput");
            if (barcodeInput) {
                barcodeInput.focus();
            }
        });
    </script>
@endsection
