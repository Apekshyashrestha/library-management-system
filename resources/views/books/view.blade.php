@extends('layouts.app')

@section('content')

    <div class="max-w-7xl mx-auto px-4 md:px-6 py-8 space-y-6">

        {{-- HEADER --}}
        <div class="flex justify-between items-center">

            <div>
                <h2 class="text-3xl font-bold text-gray-800">📚 Book Details</h2>
                <p class="text-gray-500 text-sm">Manage your library collection</p>
            </div>
            <a href="{{ route('books.create') }}" class="bg-black text-white px-5 py-2 rounded-lg hover:bg-gray-800">
                + Add New Book
            </a>
        </div>

        {{-- BOOK INFORMATION --}}
        <div class="bg-white shadow-sm rounded-xl border px-5 py-4 flex flex-wrap items-center gap-6 text-sm">
            <div class="font-semibold text-gray-800">📖 {{ $book->title }}</div>
            <div class="text-gray-600">🔢 <span class="font-medium">{{ $book->isbn }}</span></div>
            <div class="text-gray-600">📚 {{ $book->category->name }}</div>
            <div class="text-gray-600">🏫 {{ $book->faculty->name ?? '-' }}</div>
            <div class="text-gray-600">✍️ {{ $book->author }}</div>
            <div class="text-gray-600">📅 {{ $book->publication_year }}</div>
        </div>

        {{-- COPY STATS --}}
        <div class="grid grid-cols-3 gap-4">
            <div class="bg-white rounded-xl border shadow-sm px-5 py-4 text-center">
                <p class="text-2xl font-bold text-gray-800">{{ $totalCopies }}</p>
                <p class="text-xs text-gray-500 mt-1">Total Copies</p>
            </div>
            <div class="bg-green-50 rounded-xl border border-green-200 shadow-sm px-5 py-4 text-center">
                <p class="text-2xl font-bold text-green-700">{{ $availableCopies }}</p>
                <p class="text-xs text-green-600 mt-1">Available</p>
            </div>
            <div class="bg-red-50 rounded-xl border border-red-200 shadow-sm px-5 py-4 text-center">
                <p class="text-2xl font-bold text-red-600">{{ $issuedCopies }}</p>
                <p class="text-xs text-red-500 mt-1">Issued</p>
            </div>1
            
        </div>

        {{-- FLASH MESSAGES --}}
        @if (session('success'))
            <div class="rounded-lg bg-green-100 px-4 py-3 text-green-700">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="rounded-lg bg-red-100 px-4 py-3 text-red-700">{{ session('error') }}</div>
        @endif
        @if ($errors->any())
            <div class="rounded-lg bg-red-100 px-4 py-3 text-red-700">
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                </ul>
            </div>
        @endif

        <!-- ================= ADD COPIES ================= -->
        <div class="bg-white shadow-md rounded-2xl p-6">

            {{-- Toggle button --}}
            <div class="flex items-center justify-between">
                <h3 class="font-semibold text-gray-700">Book Copies</h3>
                <button type="button" id="toggleAddForm"
                    onclick="toggleForm()"
                    class="bg-black text-white text-sm px-4 py-2 rounded-lg hover:bg-gray-800">
                    + Add Copies
                </button>
            </div>

            {{-- Collapsible form --}}
            <div id="addCopiesForm" class="hidden mt-6 border-t pt-6">
                <form id="addCopiesActualForm" action="{{ route('item.store', $book->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div>
                            <label class="text-sm font-semibold">Total Copies to Add</label>
                            <input type="hidden" name="book_id" value="{{ $book->id }}">
                            <input type="number" name="total_copies" id="total_copies"
                                value="{{ old('total_copies') }}" min="1"
                                placeholder="Enter number of copies"
                                class="mt-2 w-full p-3 rounded-xl border bg-gray-50">
                        </div>
                        <div>
                            <label class="text-sm font-semibold">Accession No From</label>
                            <input type="number" name="acc_no_start" id="acc_no_start"
                                value="{{ $next_acc_no }}" readonly
                                class="mt-2 w-full p-3 rounded-xl bg-gray-100">
                        </div>
                        <div>
                            <label class="text-sm font-semibold">Accession No To</label>
                            <input type="number" name="acc_no_end" id="acc_no_end" readonly
                                class="mt-2 w-full p-3 rounded-xl bg-gray-100">
                        </div>
                    </div>

                    <div class="flex justify-end gap-3 mt-6">
                        <button type="button" onclick="toggleForm()"
                            class="px-5 py-2 border rounded-lg hover:bg-gray-100">
                            Cancel
                        </button>
                        <button type="button" onclick="showAddConfirm()"
                            class="px-6 py-2 bg-black text-white rounded-lg hover:bg-gray-800">
                            Confirm &amp; Add
                        </button>
                    </div>
                </form>
            </div>
        </div>


  {{-- PRINT CONTROLS --}}
<div class="bg-white border rounded-xl p-4 flex flex-wrap gap-3 items-center">
    <span class="text-sm font-semibold text-gray-700">Print Barcodes:</span>

    <input type="number" id="fromBarcode" placeholder="From" class="px-3 py-2 border rounded-md text-sm w-32">
    <input type="number" id="toBarcode" placeholder="To" class="px-3 py-2 border rounded-md text-sm w-32">

    {{-- LAYOUT SWITCHER --}}
    <div class="flex items-center gap-2 border rounded-lg overflow-hidden text-sm">
        <button id="layout1Btn"
            onclick="setLayout(1)"
            class="px-4 py-2 font-medium bg-gray-900 text-white transition">
            1-up
        </button>
        <button id="layout3Btn"
            onclick="setLayout(3)"
            class="px-4 py-2 font-medium bg-white text-gray-600 hover:bg-gray-100 transition">
            3-up
        </button>
    </div>

    <span id="layoutInfo" class="text-xs text-gray-400">50mm × 25mm · 1 per row</span>

    <button onclick="printRange()" class="px-4 py-2 bg-indigo-600 text-white rounded-md text-sm">
        Print Range
    </button>
    <button onclick="printSelected()" class="px-4 py-2 bg-green-600 text-white rounded-md text-sm">
        Print Selected
    </button>
</div>
        {{-- TABLE --}}
        <div class="bg-white shadow-md rounded-2xl overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-gray-900 text-white">
                        <tr>
                            <th class="px-4 py-3 text-center">
                                <input type="checkbox" id="selectAll"> Check Box
                            </th>
                            <th class="px-4 py-3">S.N.</th>
                            <th class="px-4 py-3">Barcode / Last Printed</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3">Label</th>

                            <th class="px-4 py-3 text-center">Print</th>
                            <th class="px-4 py-3 text-center">Action</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y bg-gray-50">
                        @foreach ($items as $item)
                            <tr class="hover:bg-gray-100">
                                <td class="text-center">
                                    <input type="checkbox" class="barcode-checkbox" value="{{ $item->barcode }}">
                                </td>

                                <td class="px-4 py-3">{{ $loop->iteration }}</td>

                                <td class="px-4 py-3">
                                    <div class="font-semibold text-gray-900">{{ $item->barcode }}</div>
                                    <div id="printed-at-{{ $item->barcode }}" class="mt-1 text-xs">
                                        @if($item->last_printed_at)
                                            <span class="inline-flex items-center gap-1 rounded-full bg-slate-100 px-2 py-0.5 font-medium text-slate-600">
                                                Printed: {{ $item->last_printed_at->timezone('Asia/Kathmandu')->format('d M Y, h:i A') }}
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1 rounded-full bg-emerald-50 px-2 py-0.5 font-semibold text-emerald-700">
                                                New / Not printed
                                            </span>
                                        @endif
                                    </div>
                                </td>

                                <td class="px-4 py-3 w-[218px]">
                                    @php
                                        $issue = $item->issue;
                                        $student = optional($issue)->student;
                                    @endphp

                                    @if ($issue && $issue->status === 'issued')
                                        <div class="text-xs leading-tight">
                                            <span class="text-red-600 font-semibold">🔴 Issued</span><br>

                                            <span class="text-gray-700 truncate block">
                                                {{ $student->name ?? '-' }}, Roll: {{ $student->roll_no ?? '-' }}
                                            </span>




                                        </div>
                                    @else
                                        <span
                                            class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-700 font-semibold">
                                            ✅ Available
                                        </span>
                                    @endif
                                </td>
                                <td class="text-center py-3">
                                    {!! DNS1D::getBarcodeHTML($item->barcode, 'C93') !!}
                                </td>



                                <td class="text-center">
                                    <button type="button" onclick="printSingle('{{ $item->barcode }}')"
                                        class="text-blue-600 hover:text-blue-800 text-lg">
                                        🖨
                                    </button>
                                </td>
                                <td class="text-center">
                                    <form action="{{ route('items.destroy', $item->id) }}" method="POST"
                                        onsubmit="return confirmDelete(
        '{{ optional($item->issue)->status }}',
        '{{ optional(optional($item->issue)->student)->name }}',
'{{ optional(optional($item->issue)->student)->roll_no ?? '-' }}',
        '{{ optional($item->issue)->issued_at }}',
        '{{ optional($item->issue)->due_date }}'
    )">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="text-red-600 hover:text-red-800 text-lg"
                                            title="Delete">
                                            🗑
                                        </button>
                                    </form>
                                </td>

                            </tr>
                        @endforeach
                    </tbody>

                </table>
            </div>

            <div class="px-6 py-4 border-t bg-white">
                {{ $items->links() }}
            </div>
        </div>

    </div>

{{-- ===== ADD COPIES CONFIRM MODAL ===== --}}
<div id="addConfirmModal"
     class="fixed inset-0 z-50 hidden items-center justify-center"
     onclick="if(event.target===this) closeAddConfirm()">

    {{-- Backdrop --}}
    <div class="absolute inset-0 bg-black/40 backdrop-blur-sm"></div>

    {{-- Card --}}
    <div class="relative bg-white rounded-2xl shadow-2xl w-full max-w-sm mx-4 overflow-hidden
                transform transition-all duration-200 scale-95 opacity-0" id="addConfirmCard">

        {{-- Top accent bar --}}
        <div class="h-1.5 bg-linear-to-r from-gray-700 to-black"></div>

        <div class="px-7 py-6">

            {{-- Icon --}}
            <div class="flex justify-center mb-4">
                <div class="w-14 h-14 rounded-full bg-gray-100 flex items-center justify-center text-2xl">
                    📚
                </div>
            </div>

            {{-- Title --}}
            <h3 class="text-center text-lg font-bold text-gray-800 mb-1">Add Book Copies</h3>
            <p class="text-center text-sm text-gray-500 mb-5">Please review the details before confirming.</p>

            {{-- Summary rows --}}
            <div class="bg-gray-50 rounded-xl divide-y text-sm mb-6">
                <div class="flex justify-between px-4 py-2.5">
                    <span class="text-gray-500">Book</span>
                    <span class="font-medium text-gray-800 text-right max-w-[60%] truncate">{{ $book->title }}</span>
                </div>
                <div class="flex justify-between px-4 py-2.5">
                    <span class="text-gray-500">Copies to Add</span>
                    <span class="font-semibold text-gray-900" id="modalCopies">—</span>
                </div>
                <div class="flex justify-between px-4 py-2.5">
                    <span class="text-gray-500">Accession Range</span>
                    <span class="font-medium text-gray-800" id="modalRange">—</span>
                </div>
            </div>

            {{-- Buttons --}}
            <div class="flex gap-3">
                <button type="button" onclick="closeAddConfirm()"
                    class="flex-1 px-4 py-2.5 border border-gray-300 rounded-xl text-sm font-medium
                           text-gray-700 hover:bg-gray-50 transition">
                    Cancel
                </button>
                <button type="button" onclick="submitAddCopies()"
                    class="flex-1 px-4 py-2.5 bg-black text-white rounded-xl text-sm font-semibold
                           hover:bg-gray-800 transition">
                    Yes, Add Copies
                </button>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.6/dist/JsBarcode.all.min.js"></script>

<script>
    // ===== LAYOUT STATE =====
    let currentLayout = 1; // 1 = single sticker, 3 = 3-up roll

    function setLayout(n) {
        currentLayout = n;

        const btn1 = document.getElementById('layout1Btn');
        const btn3 = document.getElementById('layout3Btn');
        const info = document.getElementById('layoutInfo');

        if (n === 1) {
            btn1.className = 'px-4 py-2 font-medium bg-gray-900 text-white transition';
            btn3.className = 'px-4 py-2 font-medium bg-white text-gray-600 hover:bg-gray-100 transition';
            info.textContent = '50mm × 25mm · 1 per row';
        } else {
            btn3.className = 'px-4 py-2 font-medium bg-gray-900 text-white transition';
            btn1.className = 'px-4 py-2 font-medium bg-white text-gray-600 hover:bg-gray-100 transition';
            info.textContent = '102 × 20mm · 3 per row';
        }
    }

    // ===== SELECT ALL =====
    document.getElementById('selectAll').addEventListener('change', function() {
        document.querySelectorAll('.barcode-checkbox').forEach(cb => cb.checked = this.checked);
    });

    // ===== ACCESSION AUTO-FILL =====
    document.addEventListener('DOMContentLoaded', function() {
        const copies = document.getElementById('total_copies');
        const start  = document.getElementById('acc_no_start');
        const end    = document.getElementById('acc_no_end');
        if (copies) {
            copies.addEventListener('input', function() {
                const n = parseInt(copies.value);
                end.value = n > 0 ? parseInt(start.value) + n - 1 : '';
            });
        }
    });

    // ===== PRINT SINGLE =====
    async function printSingle(barcode) {
        await markPrinted([barcode]);
        printMultiple([barcode]);
    }

    // ===== PRINT SELECTED =====
    async function printSelected() {
        const selected = [...document.querySelectorAll('.barcode-checkbox:checked')].map(cb => cb.value);
        if (!selected.length) { alert('Select at least one barcode'); return; }
        await markPrinted(selected);
        printMultiple(selected);
    }

    // ===== PRINT RANGE =====
    async function printRange() {
        const from = parseInt(document.getElementById('fromBarcode').value);
        const to   = parseInt(document.getElementById('toBarcode').value);
        if (!from || !to || from > to) { alert('Invalid range'); return; }
        const list = [];
        for (let i = from; i <= to; i++) list.push(i.toString());
        await markPrinted(list);
        printMultiple(list);
    }

    async function markPrinted(barcodes) {
        try {
            const response = await fetch("{{ route('items.mark-printed') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json',
                },
                body: JSON.stringify({ barcodes })
            });

            const data = await response.json();
            if (!data.success) return;

            barcodes.forEach(code => {
                const el = document.getElementById('printed-at-' + code);
                if (el) {
                    el.innerHTML = `<span class="inline-flex items-center gap-1 rounded-full bg-slate-100 px-2 py-0.5 font-medium text-slate-600">Printed: ${data.printed_at}</span>`;
                }
            });
        } catch (error) {
            console.error('Failed to mark barcode as printed', error);
        }
    }

    // ===== CORE PRINT ENGINE =====
    function printMultiple(barcodes) {
        const win = window.open('', '_blank');
        if (!win) { alert('Allow popups!'); return; }

        let pageSize, bodyStyle, content;

        if (currentLayout === 1) {
            // ── 1-UP: one sticker per page, 50mm × 25mm ──────────────────
            pageSize  = '50mm 25mm';
            bodyStyle = 'margin:0;';

            content = barcodes.map(code => `
                <div class="page">
                    <svg id="b-${code}"></svg>
                    <div class="num">${code}</div>
                </div>
            `).join('');

        } else {
            // ── 3-UP: 3 stickers per row, each 33mm × 18mm ───────────────
            pageSize  = '104 auto';
            bodyStyle = 'margin:1; width:104;';

            // Group into rows of 3
          const rows = [];
for (let i = 0; i < barcodes.length; i += 3) rows.push(barcodes.slice(i, i + 3));

const rowDivs = rows.map(row => {
    while (row.length < 3) row.push('');
    const cells = row.map(code => code
        ? `<div class="label"><svg id="b-${code}"></svg><div class="num">${code}</div></div>`
        : `<div class="label"></div>`
    ).join('');
    return `<div class="row">${cells}</div>`;
}).join('');

content = rowDivs;
        }

        // ── Shared styles split by layout ────────────────────────────────
        const css1 = `
            @page { size: ${pageSize}; margin: 0; }
            body  { ${bodyStyle} }
            .page {
                width: 100%; height: 100vh;
                display: flex; flex-direction: column;
                justify-content: center; align-items: center;
                page-break-after: always;
            }
            svg  { width: 100%; }
            .num { font-size: 11px; font-weight: bold; margin-top: 4px; }
        `;

   const css3 = `
    @page { size: 102mm 20mm; margin: 0; }
    * { box-sizing: border-box; margin: 0; padding: 0; }
    body { width: 100mm; }

    .row {
        width: 102mm;
        height: 20mm;
        display: flex;
        page-break-after: always;
        break-after: page;
    }

    .label {
        width: 34mm;
        height: 20mm;
        overflow: hidden;
        padding: 1mm;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
    }

    .label svg {
        display: block;
    }

    .num {
        font-size: 6pt;
        font-weight: bold;
        margin-top: 0.5mm;
        line-height: 1;
        text-align: center;
    }
`;

        // ── Barcode init JS ──────────────────────────────────────────────
  const barcodeJS = barcodes.map(code => `
    if (document.getElementById("b-${code}")) {
        JsBarcode("#b-${code}", "${code}", {
            format: "CODE128",
            width: ${currentLayout === 1 ? 2 : 1.5},
            height: ${currentLayout === 1 ? 50 : 32},
            displayValue: false,
            margin: 0
        });
    }
`).join('');

        win.document.write(`
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.6/dist/JsBarcode.all.min.js"><\/script>
<style>${currentLayout === 1 ? css1 : css3}<\/style>
</head>
<body>
${content}
<script>
window.onload = function() {
    ${barcodeJS}
    setTimeout(() => { window.print(); window.close(); }, 600);
};
<\/script>
</body>
</html>
        `);

        win.document.close();
    }

    // Auto-open form if there were validation errors
    @if ($errors->any() || old('total_copies'))
    document.getElementById('addCopiesForm').classList.remove('hidden');
    @endif

    // ===== TOGGLE ADD COPIES FORM =====
    function toggleForm() {
        const form = document.getElementById('addCopiesForm');
        form.classList.toggle('hidden');
    }

    // ===== SHOW ADD COPIES MODAL =====
    function showAddConfirm() {
        const copies = document.getElementById('total_copies').value;
        const from   = document.getElementById('acc_no_start').value;
        const to     = document.getElementById('acc_no_end').value;

        if (!copies || parseInt(copies) < 1) {
            document.getElementById('total_copies').focus();
            document.getElementById('total_copies').classList.add('border-red-500');
            return;
        }
        document.getElementById('total_copies').classList.remove('border-red-500');

        document.getElementById('modalCopies').textContent = copies + ' cop' + (parseInt(copies) === 1 ? 'y' : 'ies');
        document.getElementById('modalRange').textContent  = from + ' → ' + to;

        const modal = document.getElementById('addConfirmModal');
        const card  = document.getElementById('addConfirmCard');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        // animate in
        requestAnimationFrame(() => {
            card.classList.remove('scale-95', 'opacity-0');
            card.classList.add('scale-100', 'opacity-100');
        });
    }

    function closeAddConfirm() {
        const modal = document.getElementById('addConfirmModal');
        const card  = document.getElementById('addConfirmCard');
        card.classList.remove('scale-100', 'opacity-100');
        card.classList.add('scale-95', 'opacity-0');
        setTimeout(() => {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }, 150);
    }

    function submitAddCopies() {
        document.getElementById('addCopiesActualForm').submit();
    }

    // close modal on Escape
    document.addEventListener('keydown', e => { if (e.key === 'Escape') closeAddConfirm(); });

    // ===== DELETE CONFIRM =====
    function confirmDelete(status, student, phone, issued_at, due_date) {
        if (status === 'issued') {
            alert(
                "❌ Cannot delete this item!\n\n" +
                "Issued To: " + student + "\n" +
                "Roll No: " + phone + "\n" +
                "Issued At: " + issued_at + "\n" +
                "Due Date: " + due_date
            );
            return false;
        }
        return confirm("Are you sure you want to delete this item?");
    }
</script>

@endsection
