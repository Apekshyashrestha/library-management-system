@extends('layouts.app')

@section('content')

<style>
    .field-input {
        width: 100%;
        padding: 0.6rem 0.875rem;
        border: 1.5px solid #e2e8f0;
        border-radius: 0.625rem;
        font-size: 0.875rem;
        color: #1e293b;
        background: #f8fafc;
        transition: border-color 0.2s, box-shadow 0.2s, background 0.2s;
        outline: none;
    }
    .field-input:focus {
        border-color: #6366f1;
        background: #fff;
        box-shadow: 0 0 0 3px rgba(99,102,241,0.12);
    }
    .field-input.error {
        border-color: #f87171;
        background: #fff7f7;
    }
    .field-label {
        display: block;
        font-size: 0.78rem;
        font-weight: 600;
        color: #475569;
        margin-bottom: 0.35rem;
        letter-spacing: 0.02em;
        text-transform: uppercase;
    }
    .section-card {
        background: #fff;
        border-radius: 1rem;
        border: 1px solid #e8edf5;
        box-shadow: 0 1px 4px rgba(0,0,0,0.05);
        padding: 1.5rem;
    }
    .section-title {
        font-size: 0.8rem;
        font-weight: 700;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        color: #6366f1;
        margin-bottom: 1.1rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    .section-title::after {
        content: '';
        flex: 1;
        height: 1px;
        background: linear-gradient(to right, #e0e7ff, transparent);
    }
    .suggest-box { position: absolute; width: 100%; z-index: 50; }
    .suggest-list {
        background: white;
        border: 1px solid #e0e7ff;
        border-radius: 0.625rem;
        margin-top: 4px;
        box-shadow: 0 8px 24px rgba(99,102,241,0.12);
        animation: fadeIn 0.15s ease;
        overflow: hidden;
    }
    .suggest-item {
        padding: 0.55rem 0.875rem;
        font-size: 0.875rem;
        cursor: pointer;
        color: #334155;
        transition: background 0.15s;
    }
    .suggest-item:hover { background: #eef2ff; color: #4338ca; }
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(-4px); }
        to   { opacity: 1; transform: translateY(0); }
    }
    .acc-pill {
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        background: #f0fdf4;
        border: 1px solid #bbf7d0;
        color: #15803d;
        font-size: 0.8rem;
        font-weight: 600;
        padding: 0.25rem 0.75rem;
        border-radius: 999px;
    }
</style>

<div class="min-h-screen bg-linear-to-br from-slate-100 via-indigo-50 to-violet-50 py-8 px-4">
<div class="max-w-5xl mx-auto">

    {{-- ── PAGE HEADER ── --}}
    <div class="mb-7 flex items-center justify-between">
        <div>
            <div class="flex items-center gap-2 mb-1">
                <div class="w-9 h-9 rounded-xl bg-indigo-600 flex items-center justify-center text-white text-base shadow">
                    📚
                </div>
                <h1 class="text-2xl font-bold text-slate-800">Add New Book</h1>
            </div>
            <p class="text-sm text-slate-500 ml-11">Fill in the details below to register a new book in the library.</p>
        </div>
        <a href="{{ route('books.index') }}"
           class="flex items-center gap-1.5 text-sm text-slate-500 hover:text-indigo-600 border border-slate-200
                  bg-white px-4 py-2 rounded-lg shadow-sm hover:shadow transition-all">
            ← Back to Catalog
        </a>
    </div>

    {{-- ── ERROR BANNER ── --}}
    @if ($errors->any())
    <div class="mb-5 bg-red-50 border border-red-200 text-red-700 text-sm rounded-xl px-5 py-4 flex gap-3">
        <span class="text-lg leading-none mt-0.5">⚠️</span>
        <div>
            <p class="font-semibold mb-1">Please fix the following:</p>
            <ul class="list-disc pl-4 space-y-0.5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    </div>
    @endif

    <form action="{{ route('books.store') }}" method="POST" class="space-y-5">
    @csrf

    {{-- ── SECTION 1 · BOOK IDENTITY ── --}}
    <div class="section-card">
        <div class="section-title">📖 Book Identity</div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

            {{-- Title --}}
            <div class="relative">
                <label class="field-label">Title <span class="text-red-400">*</span></label>
                <input type="text" name="title" id="titleInput" value="{{ old('title') }}"
                       placeholder="e.g. Principles of Physics"
                       class="field-input {{ $errors->has('title') ? 'error' : '' }}">
                @error('title')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                <div id="titleSuggest" class="suggest-box"></div>
            </div>

            {{-- Author --}}
            <div class="relative">
                <label class="field-label">Author <span class="text-red-400">*</span></label>
                <input type="text" name="author" id="authorInput" value="{{ old('author') }}"
                       placeholder="e.g. Gopal Neupane"
                       class="field-input {{ $errors->has('author') ? 'error' : '' }}">
                @error('author')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                <div id="authorSuggest" class="suggest-box"></div>
            </div>

            {{-- ISBN --}}
            <div>
                <label class="field-label">ISBN <span class="text-red-400">*</span></label>
                <input type="text" name="isbn" value="{{ old('isbn') }}"
                       placeholder="e.g. 9789937600910"
                       class="field-input {{ $errors->has('isbn') ? 'error' : '' }}">
                @error('isbn')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>

            {{-- Edition --}}
            <div>
                <label class="field-label">Edition</label>
                <input type="text" name="edition" value="{{ old('edition') }}"
                       placeholder="e.g. 3rd"
                       class="field-input">
            </div>

        </div>
    </div>

    {{-- ── SECTION 2 · CLASSIFICATION ── --}}
    <div class="section-card">
        <div class="section-title">🗂 Classification</div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

            {{-- Category --}}
            <div>
                <label class="field-label">Catalog Category <span class="text-red-400">*</span></label>
                <select name="category_id"
                        class="field-input {{ $errors->has('category_id') ? 'error' : '' }}">
                    <option value="">— Select Category —</option>
                    @foreach ($item_categories as $cat)
                        <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>
                @error('category_id')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>

            {{-- Faculty/Department --}}
            <div>
                <label class="field-label">Faculty / Department <span class="text-red-400">*</span></label>
                <select name="faculty_id"
                        class="field-input {{ $errors->has('faculty_id') ? 'error' : '' }}">
                    <option value="">— Select Faculty —</option>
                    @foreach ($categories as $cat)
                        <option value="{{ $cat->id }}" {{ old('faculty_id') == $cat->id ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>
                @error('faculty_id')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>

        </div>
    </div>

    {{-- ── SECTION 3 · PUBLICATION ── --}}
    <div class="section-card">
        <div class="section-title">🏢 Publication Details</div>
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-5">

            {{-- Publisher --}}
            <div class="relative sm:col-span-2 md:col-span-1">
                <label class="field-label">Publisher</label>
                <input type="text" name="publisher" id="publisherInput" value="{{ old('publisher') }}"
                       placeholder="e.g. Dreamland Publication"
                       class="field-input">
                <div id="publisherSuggest" class="suggest-box"></div>
            </div>

            {{-- Year --}}
            <div>
                <label class="field-label">Publication Year</label>
                <input type="number" name="publication_year" value="{{ old('publication_year') }}"
                       placeholder="e.g. 2022"
                       class="field-input">
            </div>

            {{-- Condition --}}
            <div>
                <label class="field-label">Condition</label>
                <select name="condition" class="field-input">
                    <option value="">— Select —</option>
                    <option {{ old('condition') == 'New'  ? 'selected' : '' }}>New</option>
                    <option {{ old('condition') == 'Good' ? 'selected' : '' }}>Good</option>
                    <option {{ old('condition') == 'Old'  ? 'selected' : '' }}>Old</option>
                </select>
            </div>

        </div>
    </div>

    {{-- ── SECTION 4 · STOCK ── --}}
    <div class="section-card">
        <div class="section-title">📦 Stock &amp; Accession</div>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-5 items-end">

            {{-- Copies --}}
            <div>
                <label class="field-label">Total Copies <span class="text-red-400">*</span></label>
                <input type="number" name="total_copies" id="total_copies"
                       value="{{ old('total_copies') }}" min="1"
                       placeholder="e.g. 5"
                       class="field-input">
            </div>

            {{-- Acc From --}}
            <div>
                <label class="field-label">Acc. No From</label>
                <input type="number" name="acc_no_start" id="acc_no_start"
                       value="{{ old('acc_no_start', $next_acc_no) }}"
                       class="field-input bg-slate-100 cursor-not-allowed" readonly>
            </div>

            {{-- Acc To --}}
            <div>
                <label class="field-label">Acc. No To</label>
                <input type="number" name="acc_no_end" id="acc_no_end"
                       value="{{ old('acc_no_end') }}"
                       class="field-input bg-slate-100 cursor-not-allowed" readonly>
            </div>

            {{-- Price --}}
            <div>
                <label class="field-label">Price (Rs)</label>
                <input type="number" name="price" value="{{ old('price') }}"
                       placeholder="e.g. 450"
                       class="field-input">
            </div>

        </div>

        {{-- Live accession preview --}}
        <div id="accPreview" class="mt-4 hidden">
            <span class="acc-pill">
                ✅ Accession range: <span id="accRangeText">—</span>
            </span>
        </div>
    </div>

    {{-- ── SECTION 5 · ADDITIONAL INFO ── --}}
    <div class="section-card">
        <div class="section-title">📝 Additional Information</div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">

            <div>
                <label class="field-label">Source</label>
                <input type="text" name="source" value="{{ old('source') }}"
                       placeholder="e.g. Donation, Purchase"
                       class="field-input">
            </div>

            <div class="md:col-span-2">
                <label class="field-label">Description</label>
                <textarea name="description" rows="2"
                          placeholder="Short description of the book…"
                          class="field-input resize-none">{{ old('description') }}</textarea>
            </div>

            <div class="md:col-span-3">
                <label class="field-label">Remarks</label>
                <textarea name="remarks" rows="2"
                          placeholder="Any additional remarks…"
                          class="field-input resize-none">{{ old('remarks') }}</textarea>
            </div>

        </div>
    </div>

    {{-- ── ACTION BAR ── --}}
    <div class="flex items-center justify-between bg-white border border-slate-200 rounded-xl px-6 py-4 shadow-sm">
        <p class="text-xs text-slate-400">Fields marked <span class="text-red-400 font-bold">*</span> are required.</p>
        <div class="flex gap-3">
            <a href="{{ route('books.index') }}"
               class="px-5 py-2.5 rounded-lg border border-slate-300 text-sm font-medium text-slate-600
                      hover:bg-slate-50 transition">
                Cancel
            </a>
            <button type="submit"
                    class="px-6 py-2.5 rounded-lg bg-indigo-600 text-white text-sm font-semibold shadow
                           hover:bg-indigo-700 active:scale-95 transition-all">
                + Add Book
            </button>
        </div>
    </div>

    </form>
</div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    // ── Accession auto-fill ──
    const copies = document.getElementById('total_copies');
    const start  = document.getElementById('acc_no_start');
    const end    = document.getElementById('acc_no_end');
    const preview     = document.getElementById('accPreview');
    const rangeText   = document.getElementById('accRangeText');

    function updateAccession() {
        const c = parseInt(copies.value);
        const s = parseInt(start.value);
        if (!isNaN(c) && c > 0 && !isNaN(s)) {
            const to = s + c - 1;
            end.value = to;
            rangeText.textContent = s + ' → ' + to + '  (' + c + ' cop' + (c === 1 ? 'y' : 'ies') + ')';
            preview.classList.remove('hidden');
        } else {
            end.value = '';
            preview.classList.add('hidden');
        }
    }
    copies.addEventListener('input', updateAccession);
    // run once on load in case old() value is present
    if (copies.value) updateAccession();

    // ── Auto-suggest ──
    function setupSuggest(inputId, boxId, field) {
        const input = document.getElementById(inputId);
        const box   = document.getElementById(boxId);
        if (!input || !box) return;

        let timer;
        input.addEventListener('keyup', function () {
            clearTimeout(timer);
            const q = this.value.trim();
            if (q.length < 2) { box.innerHTML = ''; return; }

            box.innerHTML = '<div class="suggest-list px-3 py-2 text-slate-400 text-sm animate-pulse">Searching…</div>';

            timer = setTimeout(() => {
                fetch(`{{ url('/books/search/ajax') }}?query=${encodeURIComponent(q)}&field=${field}`)
                    .then(r => r.json())
                    .then(data => {
                        if (!data.length) {
                            box.innerHTML = '<div class="suggest-list px-3 py-2 text-slate-400 text-sm">No results</div>';
                            return;
                        }
                        box.innerHTML = '<div class="suggest-list">' +
                            data.map(v => `<div class="suggest-item" onclick="pickSuggest('${inputId}','${v.replace(/'/g,"\\'")}')">${v}</div>`).join('') +
                        '</div>';
                    })
                    .catch(() => { box.innerHTML = ''; });
            }, 250);
        });

        document.addEventListener('click', e => {
            if (!input.contains(e.target) && !box.contains(e.target)) box.innerHTML = '';
        });
    }

    setupSuggest('titleInput',     'titleSuggest',     'title');
    setupSuggest('authorInput',    'authorSuggest',    'author');
    setupSuggest('publisherInput', 'publisherSuggest', 'publisher');
});

function pickSuggest(inputId, value) {
    document.getElementById(inputId).value = value;
    ['titleSuggest','authorSuggest','publisherSuggest'].forEach(id => {
        document.getElementById(id).innerHTML = '';
    });
}
</script>

@endsection
