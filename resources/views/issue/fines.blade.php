@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto space-y-6">
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">Student Fines</h1>
            <p class="text-sm text-slate-500 mt-1">Clear paid overdue fines from one separate section.</p>
        </div>

        <div class="rounded-xl border border-red-200 bg-red-50 px-5 py-3">
            <p class="text-xs font-semibold uppercase tracking-wide text-red-500">Total unpaid fine</p>
            <p class="text-2xl font-black text-red-700">Rs {{ number_format($totalFine) }}</p>
        </div>
    </div>

    @if(session('success'))
        <div class="rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm font-medium text-green-700">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm font-medium text-red-700">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm font-medium text-red-700">
            {{ $errors->first() }}
        </div>
    @endif

    <div class="bg-white border border-slate-200 rounded-xl shadow-sm p-4">
        <form method="GET" action="{{ route('issue.fines') }}" class="flex flex-col sm:flex-row gap-3">
            <input type="text" name="search" value="{{ $search }}"
                placeholder="Search student, roll no, barcode or book title"
                class="flex-1 rounded-lg border-slate-300 focus:border-indigo-500 focus:ring-indigo-500">
            <button class="rounded-lg bg-indigo-600 px-5 py-2 text-sm font-semibold text-white hover:bg-indigo-700">
                Search
            </button>
            <a href="{{ route('issue.fines') }}" class="rounded-lg border border-slate-200 px-5 py-2 text-center text-sm font-semibold text-slate-700 hover:bg-slate-50">
                Reset
            </a>
        </form>
    </div>

    <div class="bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 whitespace-nowrap">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-slate-500">Student</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-slate-500">Book</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-slate-500">Due Date</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-slate-500">Late</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-slate-500">Fine</th>
                        <th class="px-4 py-3 text-center text-xs font-semibold uppercase text-slate-500">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($issues as $issue)
                        <tr>
                            <td class="px-4 py-3">
                                <p class="font-semibold text-slate-800">{{ $issue->student->name ?? 'N/A' }}</p>
                                <p class="text-xs text-slate-500">Roll: {{ $issue->student->roll_no ?? 'N/A' }}</p>
                            </td>
                            <td class="px-4 py-3">
                                <p class="font-semibold text-slate-800">{{ $issue->book->book->title ?? 'N/A' }}</p>
                                <p class="text-xs text-slate-500">Barcode: {{ $issue->book->barcode ?? 'N/A' }}</p>
                            </td>
                            <td class="px-4 py-3 text-sm text-slate-600">
                                {{ \Carbon\Carbon::parse($issue->due_date)->format('d M Y') }}
                            </td>
                            <td class="px-4 py-3 text-sm text-slate-600">
                                {{ $issue->live_days_late }} day(s)
                            </td>
                            <td class="px-4 py-3">
                                <p class="font-bold text-red-600">Rs {{ number_format($issue->live_fine_amount) }}</p>
                                <p class="text-xs text-slate-400">Rs {{ $issue->live_fine_per_day }}/day</p>
                            </td>
                            <td class="px-4 py-3 text-center">
                                <button type="button"
                                    onclick="openFineModal('{{ route('issue.pay-fine', $issue->id) }}', @js($issue->student->name ?? 'Student'), @js($issue->book->book->title ?? 'Book'), '{{ number_format($issue->live_fine_amount) }}')"
                                    class="rounded-lg bg-green-600 px-4 py-2 text-xs font-semibold text-white hover:bg-green-700">
                                    Clear Paid Fine
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-10 text-center text-slate-500">
                                No unpaid fines found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div id="fineModal" class="fixed inset-0 z-[100] hidden items-center justify-center p-4">
    <div class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm" onclick="closeFineModal()"></div>

    <form id="fineForm" method="POST" class="relative w-full max-w-lg overflow-hidden rounded-2xl bg-white shadow-2xl">
        @csrf
        <div class="h-1.5 bg-green-600"></div>

        <div class="p-6">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <p class="text-xs font-bold uppercase tracking-wide text-green-600">Fine Clearance</p>
                    <h2 class="mt-1 text-xl font-black text-slate-900">Confirm Paid Fine</h2>
                </div>
                <button type="button" onclick="closeFineModal()" class="h-9 w-9 rounded-lg bg-slate-100 text-slate-500 hover:bg-slate-200">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>

            <div class="mt-5 rounded-xl border border-slate-200 bg-slate-50 p-4 text-sm">
                <div class="flex justify-between gap-4">
                    <span class="text-slate-500">Student</span>
                    <span id="modalStudent" class="font-semibold text-slate-800 text-right"></span>
                </div>
                <div class="mt-2 flex justify-between gap-4">
                    <span class="text-slate-500">Book</span>
                    <span id="modalBook" class="font-semibold text-slate-800 text-right"></span>
                </div>
                <div class="mt-2 flex justify-between gap-4">
                    <span class="text-slate-500">Fine Amount</span>
                    <span id="modalFine" class="font-black text-red-600 text-right"></span>
                </div>
                <div class="mt-2 flex justify-between gap-4">
                    <span class="text-slate-500">Cleared By</span>
                    <span class="font-semibold text-slate-800 text-right">{{ auth('admin')->user()->username ?? 'Admin' }}</span>
                </div>
            </div>

            <div class="mt-5">
                <label for="fineRemarks" class="block text-sm font-bold text-slate-700 mb-2">
                    Remarks <span class="text-red-600">*</span>
                </label>
                <textarea id="fineRemarks" name="remarks" rows="4" required maxlength="1000"
                    class=" p-3 w-full rounded-xl border-slate-300 focus:border-green-500 focus:ring-green-500"
                    placeholder="Example: Student paid Rs 50 cash at library counter. Receipt no. 12"></textarea>
                <p class="mt-1 text-xs text-slate-500">Remarks are compulsory and will be saved in activity logs.</p>
            </div>

            <div class="mt-6 flex flex-col sm:flex-row justify-end gap-3">
                <button type="button" onclick="closeFineModal()"
                    class="rounded-xl border border-slate-200 px-5 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                    Cancel
                </button>
                <button class="rounded-xl bg-green-600 px-5 py-2.5 text-sm font-bold text-white hover:bg-green-700">
                    Confirm & Clear Fine
                </button>
            </div>
        </div>
    </form>
</div>

<script>
function openFineModal(action, student, book, fine) {
    document.getElementById('fineForm').action = action;
    document.getElementById('modalStudent').textContent = student;
    document.getElementById('modalBook').textContent = book;
    document.getElementById('modalFine').textContent = 'Rs ' + fine;
    document.getElementById('fineRemarks').value = '';

    const modal = document.getElementById('fineModal');
    modal.classList.remove('hidden');
    modal.classList.add('flex');
    setTimeout(() => document.getElementById('fineRemarks').focus(), 50);
}

function closeFineModal() {
    const modal = document.getElementById('fineModal');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
}

document.addEventListener('keydown', function (event) {
    if (event.key === 'Escape') closeFineModal();
});
</script>
@endsection
