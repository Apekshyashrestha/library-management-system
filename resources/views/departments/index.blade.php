@extends('layouts.app')

@section('content')

<div class="max-w-4xl mx-auto px-4 py-6 space-y-5">

    {{-- Header --}}
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-xl font-bold text-slate-800 flex items-center gap-2">
                <span class="w-8 h-8 bg-violet-600 rounded-lg flex items-center justify-center text-white text-sm shadow">🏫</span>
                Departments
            </h1>
            <p class="text-xs text-slate-500 mt-0.5 ml-10">Manage college departments</p>
        </div>
        <a href="{{ route('departments.create') }}"
           class="inline-flex items-center gap-1.5 bg-violet-600 hover:bg-violet-700 text-white
                  text-sm font-semibold px-4 py-2 rounded-lg shadow transition-all active:scale-95">
            + Add Department
        </a>
    </div>

    {{-- Flash messages --}}
    @if(session('success'))
        <div class="bg-green-50 border border-green-200 text-green-700 text-sm rounded-xl px-4 py-3">
            ✅ {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="bg-red-50 border border-red-200 text-red-700 text-sm rounded-xl px-4 py-3">
            ⚠️ {{ session('error') }}
        </div>
    @endif

    {{-- Table card --}}
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm border-collapse">
                <thead class="bg-slate-50 border-b border-slate-200">
                    <tr>
                        <th class="px-5 py-3 text-left text-xs font-bold text-slate-500 uppercase tracking-wide w-10">#</th>
                        <th class="px-5 py-3 text-left text-xs font-bold text-slate-500 uppercase tracking-wide">Department Name</th>
                        <th class="px-5 py-3 text-center text-xs font-bold text-slate-500 uppercase tracking-wide">Students</th>
                        <th class="px-5 py-3 text-center text-xs font-bold text-slate-500 uppercase tracking-wide">Books</th>
                        <th class="px-5 py-3 text-center text-xs font-bold text-slate-500 uppercase tracking-wide">Action</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">
                    @forelse($departments as $dept)
                        <tr class="hover:bg-violet-50/40 transition-colors">

                            <td class="px-5 py-3 text-slate-400 text-xs font-medium">
                                {{ $loop->iteration }}
                            </td>

                            <td class="px-5 py-3 font-semibold text-slate-800">
                                {{ $dept->name }}
                                @if($dept->code)
                                    <span class="ml-1 text-xs text-slate-400 font-normal">({{ $dept->code }})</span>
                                @endif
                            </td>

                            {{-- Students count --}}
                            <td class="px-5 py-3 text-center">
                                @if($dept->student_count > 0)
                                    <span class="inline-block bg-blue-100 text-blue-700 text-xs font-bold px-2.5 py-0.5 rounded-full">
                                        {{ $dept->student_count }}
                                    </span>
                                @else
                                    <span class="text-slate-300 text-xs">0</span>
                                @endif
                            </td>

                            {{-- Books count --}}
                            <td class="px-5 py-3 text-center">
                                @if($dept->books_count > 0)
                                    <span class="inline-block bg-indigo-100 text-indigo-700 text-xs font-bold px-2.5 py-0.5 rounded-full">
                                        {{ $dept->books_count }}
                                    </span>
                                @else
                                    <span class="text-slate-300 text-xs">0</span>
                                @endif
                            </td>

                            {{-- Actions --}}
                            <td class="px-5 py-3 text-center">
                                <div class="flex items-center justify-center gap-2">
                                    <a href="{{ route('departments.edit', $dept->id) }}"
                                       class="inline-flex items-center justify-center w-7 h-7 rounded-md
                                              bg-amber-50 text-amber-600 hover:bg-amber-500 hover:text-white
                                              transition-all text-xs" title="Edit">
                                        ✏️
                                    </a>

                                    @if($dept->student_count > 0 || $dept->books_count > 0)
                                        <span class="inline-flex items-center justify-center w-7 h-7 rounded-md
                                                     bg-slate-100 text-slate-400 cursor-not-allowed text-xs"
                                              title="{{ $dept->student_count > 0 ? $dept->student_count.' student(s)' : $dept->books_count.' book(s)' }} assigned — cannot delete">
                                            🗑
                                        </span>
                                    @else
                                        <form action="{{ route('departments.destroy', $dept->id) }}"
                                              method="POST" class="inline"
                                              onsubmit="return confirm('Delete department: {{ $dept->name }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="inline-flex items-center justify-center w-7 h-7 rounded-md
                                                           bg-red-50 text-red-500 hover:bg-red-500 hover:text-white
                                                           transition-all text-xs" title="Delete">
                                                🗑
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-14 text-center text-slate-400">
                                <div class="text-3xl mb-2">🏫</div>
                                No departments found
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($departments->count())
        <div class="px-5 py-2.5 border-t border-slate-100 bg-slate-50/60 text-xs text-slate-400">
            {{ $departments->count() }} department(s) total ·
            Departments with students or books <span class="text-slate-500 font-medium">cannot be deleted</span>
        </div>
        @endif
    </div>

</div>

@endsection
