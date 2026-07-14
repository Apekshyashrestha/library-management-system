@extends('layouts.app')

@section('content')

@php
// SAFE highlight function (no error)
if (!function_exists('highlight')) {
    function highlight($text, $search){
        if(!$search) return $text;

        return preg_replace(
            '/(' . preg_quote($search, '/') . ')/i',
            '<span class="bg-yellow-200 px-1 rounded">$1</span>',
            $text
        );
    }
}
@endphp


{{-- SUCCESS MESSAGE --}}
@if (session('success'))
<div class="w-full">
    <div id="successMessage"
         class="bg-green-100 text-green-700 p-3 rounded-xl mb-4 transition-opacity duration-500">
        {{ session('success') }}
    </div>
</div>

<script>
setTimeout(function () {
    let msg = document.getElementById('successMessage');
    if (msg) {
        msg.style.opacity = '0';
        setTimeout(() => msg.remove(), 500);
    }
}, 5000);
</script>
@endif

{{-- ERROR MESSAGE --}}
@if (session('error'))
<div class="w-full">
    <div class="bg-red-50 border border-red-200 text-red-700 text-sm p-3 rounded-xl">
        ⚠️ {{ session('error') }}
    </div>
</div>
@endif

@if (session('import_summary'))
@php
    $importSummary = session('import_summary');
@endphp
<div class="w-full">
    <div class="mb-4 rounded-xl border border-amber-200 bg-amber-50 p-4">
        <div class="flex items-start justify-between gap-4">
            <div>
                <h3 class="text-base font-semibold text-amber-900">Student import details</h3>
                <p class="mt-1 text-sm text-amber-800">
                    Imported: {{ $importSummary['inserted'] ?? 0 }} |
                    Skipped: {{ $importSummary['skipped'] ?? 0 }}
                </p>
            </div>
            <a href="{{ route('student.import.page') }}"
               class="rounded-lg bg-amber-600 px-4 py-2 text-sm font-medium text-white hover:bg-amber-700">
                Import Again
            </a>
        </div>

        @if (!empty($importSummary['skipped_rows']))
        <div class="mt-4 overflow-x-auto rounded-lg border border-amber-200 bg-white">
            <table class="min-w-full text-sm">
                <thead class="bg-amber-100 text-amber-900">
                    <tr>
                        <th class="px-4 py-3 text-left">Row</th>
                        <th class="px-4 py-3 text-left">Name</th>
                        <th class="px-4 py-3 text-left">Roll No</th>
                        <th class="px-4 py-3 text-left">Email</th>
                        <th class="px-4 py-3 text-left">Contact</th>
                        <th class="px-4 py-3 text-left">Address</th>
                        <th class="px-4 py-3 text-left">Reason</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-amber-100">
                    @foreach ($importSummary['skipped_rows'] as $skippedRow)
                    <tr class="align-top">
                        <td class="px-4 py-3 font-medium text-slate-700">{{ $skippedRow['row'] }}</td>
                        <td class="px-4 py-3 text-slate-700">{{ $skippedRow['name'] }}</td>
                        <td class="px-4 py-3 text-slate-700">{{ $skippedRow['roll_no'] }}</td>
                        <td class="px-4 py-3 text-slate-700">{{ $skippedRow['email'] }}</td>
                        <td class="px-4 py-3 text-slate-700">{{ $skippedRow['contact_number'] ?? '-' }}</td>
                        <td class="px-4 py-3 text-slate-700">{{ $skippedRow['address'] ?? '-' }}</td>
                        <td class="px-4 py-3 text-red-700">{{ $skippedRow['reason'] }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @endif
    </div>
</div>
@endif


<div class="w-full space-y-4">

    {{-- HEADER --}}
    <div class="flex flex-col xl:flex-row xl:items-center xl:justify-between gap-3">

        <div>
            <h2 class="text-xl font-bold text-slate-800">Students</h2>
            <p class="text-slate-500 text-sm">Manage student records</p>
        </div>

        <div class="flex flex-col sm:flex-row gap-2">
            <a href="{{ route('student.create') }}"
               class="inline-flex items-center justify-center px-4 py-2 rounded-lg bg-indigo-600 text-white text-sm font-semibold hover:bg-indigo-700">
                + Add Student
            </a>

            <a href="{{ route('student.import.page') }}"
               class="inline-flex items-center justify-center px-4 py-2 rounded-lg bg-blue-600 text-white text-sm font-semibold hover:bg-blue-700">
                Import Students
            </a>
        </div>

    </div>


    {{-- SEARCH --}}
    <div class="bg-white border border-slate-200 rounded-xl p-3 shadow-sm">
        <div class="flex flex-col xl:flex-row gap-3">
            <input
                type="text"
                id="student-search"
                placeholder="Search students (name, roll, email, contact, address)..."
                class="w-full px-4 py-2 border border-slate-300 rounded-lg text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">

            <form id="bulkStatusForm" method="POST" action="{{ route('student.bulk-status') }}" class="flex flex-col sm:flex-row gap-2 xl:w-auto">
                @csrf
                <input type="hidden" name="status" id="bulkStatusValue">
                <div id="bulkSelectedInputs"></div>
                <button type="button" onclick="submitBulkStatus('active')"
                    class="px-4 py-2 rounded-lg bg-green-600 text-white text-sm font-semibold hover:bg-green-700 whitespace-nowrap">
                    Mark Active
                </button>
                <button type="button" onclick="submitBulkStatus('inactive')"
                    class="px-4 py-2 rounded-lg bg-slate-700 text-white text-sm font-semibold hover:bg-slate-800 whitespace-nowrap">
                    Mark Inactive
                </button>
            </form>
        </div>
    </div>


    {{-- TABLE --}}
    <div class="overflow-x-auto rounded-xl border border-slate-200 bg-white shadow-sm">
        <div class="min-w-[980px]">

            <table class="min-w-full text-sm">
                <thead class="bg-slate-900 text-white">
                    <tr>
                        <th class="px-3 py-3 text-center">
                            <input type="checkbox" id="selectAllStudents" class="rounded border-slate-300">
                        </th>
                        <th class="px-3 py-3 text-left font-semibold">S.N</th>
                        <th class="px-3 py-3 text-left font-semibold">Name</th>
                        <th class="px-3 py-3 text-left font-semibold">Roll No</th>
                        <th class="px-3 py-3 text-left font-semibold hidden md:table-cell">Email</th>
                        <th class="px-3 py-3 text-left font-semibold hidden lg:table-cell">Contact</th>
                        <th class="px-3 py-3 text-left font-semibold hidden xl:table-cell">Address</th>
                        <th class="px-3 py-3 text-left font-semibold hidden sm:table-cell">Department</th>
                        <th class="px-3 py-3 text-center font-semibold">Status</th>
                        <th class="px-3 py-3 text-center font-semibold">Issued</th>
                        <th class="px-3 py-3 text-center font-semibold">Action</th>
                    </tr>
                </thead>

                {{-- IMPORTANT: ID FOR AJAX --}}
                <tbody id="student-table" class="divide-y divide-gray-200">

                    @php $i = ($students->currentPage() - 1) * $students->perPage() + 1; @endphp

                    @forelse ($students as $student)

                    <tr class="hover:bg-slate-50 transition-colors">

                        <td class="px-3 py-3 text-center">
                            <input type="checkbox" class="student-checkbox rounded border-slate-300" value="{{ $student->id }}">
                        </td>

                        <td class="px-3 py-3 text-gray-700 font-medium">{{ $i }}</td>

                        <td class="px-3 py-3 font-medium text-gray-900">
                            <div>{!! highlight($student->name, $query ?? '') !!}</div>
                            <div class="md:hidden text-xs text-slate-500 mt-1">{!! highlight($student->email, $query ?? '') !!}</div>
                        </td>

                        <td class="px-3 py-3 text-gray-600">
                            {!! highlight($student->roll_no, $query ?? '') !!}
                        </td>

                        <td class="px-3 py-3 text-gray-600 text-sm hidden md:table-cell">
                            {!! highlight($student->email, $query ?? '') !!}
                        </td>

                        <td class="px-3 py-3 text-gray-600 text-sm hidden lg:table-cell">
                            {!! highlight($student->contact_number ?: 'N/A', $query ?? '') !!}
                        </td>

                        <td class="px-3 py-3 text-gray-600 text-sm hidden xl:table-cell max-w-[220px] truncate">
                            {!! highlight($student->address ?: 'N/A', $query ?? '') !!}
                        </td>

                        <td class="px-3 py-3 hidden sm:table-cell">
                            <span class="inline-block px-2.5 py-1 bg-green-100 text-green-800 rounded-full text-xs font-medium">
                                {{ $student->department->name ?? 'N/A' }}
                            </span>
                        </td>

                        <td class="px-3 py-3 text-center">
                            @if($student->is_active)
                                <span class="inline-flex px-2.5 py-1 rounded-full bg-green-100 text-green-700 text-xs font-bold">Active</span>
                            @else
                                <span class="inline-flex px-2.5 py-1 rounded-full bg-slate-200 text-slate-700 text-xs font-bold">Inactive</span>
                            @endif
                        </td>

                        {{-- Issued books count --}}
                        <td class="px-3 py-3 text-center">
                            @if(($student->active_issues_count ?? 0) > 0)
                                <span class="inline-flex items-center gap-1 bg-red-100 text-red-700 text-xs font-bold px-2.5 py-0.5 rounded-full">
                                    📖 {{ $student->active_issues_count }}
                                </span>
                            @else
                                <span class="text-slate-300 text-xs">—</span>
                            @endif
                        </td>

                        <td class="px-3 py-3">
                            <div class="flex gap-2 justify-center">

                                <a href="{{ route('student.edit',$student->id) }}"
                                   class="px-2.5 py-1.5 bg-yellow-100 text-yellow-800 rounded-lg hover:bg-yellow-500 hover:text-white transition-all font-medium"
                                   title="Edit">
                                    ✏️
                                </a>

                                @if(($student->active_issues_count ?? 0) > 0)
                                    <span class="px-2.5 py-1.5 bg-slate-100 text-slate-400 rounded-lg cursor-not-allowed font-medium text-sm"
                                          title="{{ $student->active_issues_count }} book(s) issued — cannot delete">
                                        🗑️
                                    </span>
                                @else
                                    <form action="{{ route('student.destroy',$student->id) }}" method="POST"
                                          onsubmit="return confirm('Delete student: {{ $student->name }}?')"
                                          class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button class="px-2.5 py-1.5 bg-red-100 text-red-800 rounded-lg hover:bg-red-500 hover:text-white transition-all font-medium"
                                                title="Delete">
                                            🗑️
                                        </button>
                                    </form>
                                @endif

                            </div>
                        </td>

                    </tr>

                    @php $i++; @endphp

                    @empty

                    <tr>
                        <td colspan="11" class="text-center py-8 text-gray-500">
                            <p class="text-lg font-medium">No students found</p>
                            <p class="text-sm text-gray-400 mt-1">Try adjusting your search criteria</p>
                        </td>
                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>
    </div>

    <!-- Pagination Info -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 text-sm text-gray-600">
        <div>
            Showing <span class="font-semibold text-gray-900">{{ $students->firstItem() ?? 0 }}</span> to 
            <span class="font-semibold text-gray-900">{{ $students->lastItem() ?? 0 }}</span> of 
            <span class="font-semibold text-gray-900">{{ $students->total() }}</span> students
        </div>
        <div class="text-gray-500">
            Page <span class="font-semibold text-gray-900">{{ $students->currentPage() }}</span> of 
            <span class="font-semibold text-gray-900">{{ $students->lastPage() }}</span>
        </div>
    </div>

    <!-- Pagination Links -->
    <div>
        {{ $students->links('pagination::tailwind') }}
    </div>


{{-- ═══════════════ BULK CONFIRM MODAL ═══════════════ --}}
<div id="bulkModal"
     class="fixed inset-0 z-50 hidden items-center justify-center p-4"
     onclick="if(event.target===this)closeBulkModal()">

    {{-- Backdrop --}}
    <div class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm"></div>

    {{-- Card --}}
    <div id="bulkModalCard"
         class="relative bg-white rounded-2xl shadow-2xl w-full max-w-md overflow-hidden
                transform transition-all duration-200 scale-95 opacity-0">

        {{-- Colour bar (swapped by JS) --}}
        <div id="bulkModalBar" class="h-1.5 bg-emerald-500"></div>

        <div class="px-7 py-6">

            {{-- Icon --}}
            <div class="flex justify-center mb-4">
                <div id="bulkModalIcon"
                     class="w-16 h-16 rounded-2xl bg-emerald-50 flex items-center justify-center text-3xl">
                    ✅
                </div>
            </div>

            {{-- Title --}}
            <h3 id="bulkModalTitle"
                class="text-center text-xl font-extrabold text-slate-800 mb-1">
                Mark Active
            </h3>
            <p id="bulkModalSub"
               class="text-center text-sm text-slate-400 mb-5">
                This will update the status of selected students.
            </p>

            {{-- Student count pill --}}
            <div class="flex items-center justify-center mb-5">
                <span id="bulkModalCount"
                      class="inline-flex items-center gap-2 bg-slate-100 text-slate-700
                             text-sm font-bold px-5 py-2.5 rounded-full">
                    <span class="w-5 h-5 bg-slate-300 rounded-full flex items-center justify-center text-xs text-white" id="bulkModalCountNum">0</span>
                    student(s) selected
                </span>
            </div>

            {{-- Summary box --}}
            <div id="bulkModalSummary"
                 class="rounded-xl border border-slate-100 bg-slate-50 px-5 py-3.5 text-sm mb-6 text-slate-600 leading-relaxed">
            </div>

            {{-- Buttons --}}
            <div class="flex gap-3">
                <button type="button" onclick="closeBulkModal()"
                        class="flex-1 px-4 py-2.5 rounded-xl border border-slate-200 text-slate-700
                               text-sm font-semibold hover:bg-slate-50 transition-colors">
                    Cancel
                </button>
                <button type="button" id="bulkModalConfirm"
                        class="flex-1 px-4 py-2.5 rounded-xl text-white text-sm font-bold
                               bg-emerald-600 hover:bg-emerald-700 transition-colors shadow-lg shadow-emerald-200">
                    Confirm
                </button>
            </div>

        </div>
    </div>
</div>

{{-- ================= JS ================= --}}
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
$(document).ready(function(){
    $('#student-search').focus();

    $(document).on('change', '#selectAllStudents', function(){
        $('.student-checkbox').prop('checked', this.checked);
    });

    let delayTimer;
    $('#student-search').on('keyup', function(){
        clearTimeout(delayTimer);
        const query = $(this).val();
        delayTimer = setTimeout(function(){
            $.ajax({
                url: "{{ route('student.index') }}",
                type: "GET",
                data: { search: query },
                success: function(response){
                    const html = $(response).find('#student-table').html();
                    $('#student-table').html(html);
                }
            });
        }, 300);
    });
});

function selectedStudentIds() {
    return Array.from(document.querySelectorAll('.student-checkbox:checked')).map(cb => cb.value);
}

// ── Open / close modal ─────────────────────────────────────────────────────
let _pendingStatus = null;

function submitBulkStatus(status) {
    const ids = selectedStudentIds();
    if (!ids.length) {
        showNoSelectionToast();
        return;
    }
    _pendingStatus = status;
    openBulkModal(status, ids);
}

function openBulkModal(status, ids) {
    const isActive = status === 'active';

    // Theme colours
    const bar     = document.getElementById('bulkModalBar');
    const icon    = document.getElementById('bulkModalIcon');
    const title   = document.getElementById('bulkModalTitle');
    const sub     = document.getElementById('bulkModalSub');
    const countEl = document.getElementById('bulkModalCountNum');
    const summary = document.getElementById('bulkModalSummary');
    const confirm = document.getElementById('bulkModalConfirm');
    const count   = document.getElementById('bulkModalCount');

    if (isActive) {
        bar.className      = 'h-1.5 bg-emerald-500';
        icon.className     = 'w-16 h-16 rounded-2xl bg-emerald-50 flex items-center justify-center text-3xl';
        icon.textContent   = '✅';
        title.textContent  = 'Mark as Active';
        sub.textContent    = 'Selected students will be set to Active status and can log in to the portal.';
        confirm.className  = 'flex-1 px-4 py-2.5 rounded-xl text-white text-sm font-bold bg-emerald-600 hover:bg-emerald-700 transition-colors shadow-lg shadow-emerald-200';
        confirm.textContent= 'Yes, Mark Active';
        countEl.className  = 'w-5 h-5 bg-emerald-500 rounded-full flex items-center justify-center text-xs text-white';
    } else {
        bar.className      = 'h-1.5 bg-slate-500';
        icon.className     = 'w-16 h-16 rounded-2xl bg-slate-100 flex items-center justify-center text-3xl';
        icon.textContent   = '🚫';
        title.textContent  = 'Mark as Inactive';
        sub.textContent    = 'Selected students will be deactivated and will not be able to log in.';
        confirm.className  = 'flex-1 px-4 py-2.5 rounded-xl text-white text-sm font-bold bg-slate-700 hover:bg-slate-800 transition-colors shadow-lg shadow-slate-200';
        confirm.textContent= 'Yes, Deactivate';
        countEl.className  = 'w-5 h-5 bg-slate-500 rounded-full flex items-center justify-center text-xs text-white';
    }

    countEl.textContent = ids.length;
    summary.innerHTML   = '<span class="font-bold text-slate-700">' + ids.length + ' student' + (ids.length !== 1 ? 's' : '') +
                          '</span> will be marked as <span class="font-bold ' + (isActive ? 'text-emerald-700' : 'text-slate-700') + '">' +
                          (isActive ? 'Active' : 'Inactive') + '</span>. This action takes effect immediately.';

    // Show backdrop + animate card in
    const modal = document.getElementById('bulkModal');
    const card  = document.getElementById('bulkModalCard');
    modal.classList.remove('hidden');
    modal.classList.add('flex');
    requestAnimationFrame(() => {
        card.classList.remove('scale-95', 'opacity-0');
        card.classList.add('scale-100', 'opacity-100');
    });

    // Wire confirm button
    confirm.onclick = confirmBulkAction;
}

function closeBulkModal() {
    const modal = document.getElementById('bulkModal');
    const card  = document.getElementById('bulkModalCard');
    card.classList.remove('scale-100', 'opacity-100');
    card.classList.add('scale-95', 'opacity-0');
    setTimeout(() => {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }, 180);
    _pendingStatus = null;
}

function confirmBulkAction() {
    if (!_pendingStatus) return;

    const ids    = selectedStudentIds();
    const holder = document.getElementById('bulkSelectedInputs');
    holder.innerHTML = '';
    ids.forEach(id => {
        const inp = document.createElement('input');
        inp.type  = 'hidden';
        inp.name  = 'student_ids[]';
        inp.value = id;
        holder.appendChild(inp);
    });

    document.getElementById('bulkStatusValue').value = _pendingStatus;
    closeBulkModal();
    setTimeout(() => document.getElementById('bulkStatusForm').submit(), 200);
}

// Escape key closes modal
document.addEventListener('keydown', e => { if (e.key === 'Escape') closeBulkModal(); });

// Toast if no selection
function showNoSelectionToast() {
    let t = document.getElementById('noSelectionToast');
    if (!t) {
        t = document.createElement('div');
        t.id = 'noSelectionToast';
        t.className = 'fixed bottom-6 left-1/2 -translate-x-1/2 z-50 bg-slate-800 text-white text-sm font-semibold px-5 py-3 rounded-xl shadow-xl transition-opacity';
        t.textContent = '⚠️  Select at least one student first';
        document.body.appendChild(t);
    }
    t.style.opacity = '1';
    clearTimeout(t._timer);
    t._timer = setTimeout(() => {
        t.style.opacity = '0';
        setTimeout(() => t.remove(), 400);
    }, 2500);
}
</script>

@endsection
