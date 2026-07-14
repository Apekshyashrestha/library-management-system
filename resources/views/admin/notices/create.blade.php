@extends('layouts.app')

@section('content')
<div class="max-w-5xl mx-auto space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">Create Notice</h1>
            <p class="text-sm text-slate-500 mt-1">Publish a home page notice, popup banner, or student portal notification.</p>
        </div>
        <a href="{{ route('notices.index') }}" class="inline-flex items-center justify-center gap-2 px-4 py-2 rounded-lg border border-slate-200 bg-white text-sm font-semibold text-slate-700 hover:bg-slate-50">
            <i class="fa-solid fa-arrow-left"></i>
            Back
        </a>
    </div>

    @if($errors->any())
        <div class="bg-red-50 border border-red-200 text-red-700 rounded-lg p-4 text-sm">
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="{{ route('notices.store') }}" enctype="multipart/form-data" class="bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden">
        @csrf

        <div class="p-6 grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="lg:col-span-2 space-y-5">
                <div>
                    <label class="block bordertext-sm font-semibold text-slate-700 mb-1">Title</label>
                    <input name="title" value="{{ old('title') }}" required class="border p-2 w-full rounded-lg border-slate-600 focus:border-indigo-500 focus:ring-indigo-500" placeholder="Notice title">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Message</label>
                    <textarea name="message" rows="8" required class="border p-2 w-full rounded-lg border-slate-600 focus:border-indigo-500 focus:ring-indigo-500" placeholder="Write the notice message...">{{ old('message') }}</textarea>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Attachment</label>
                    <input type="file" name="file" accept=".jpg,.jpeg,.png,.gif,.pdf" class="border p-2 block w-full text-sm text-slate-600 file:mr-4 file:rounded-lg file:border-0 file:bg-indigo-50 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-indigo-700 hover:file:bg-indigo-100">
                    <p class="text-xs text-slate-400 mt-1">Images or PDF, up to 4 MB. Files are stored in <span class=" font-mono">public/notices</span>.</p>
                </div>
            </div>

            <div class="space-y-5">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Priority</label>
                    <select name="type" class="w-full rounded-lg border-slate-300 focus:border-indigo-500 focus:ring-indigo-500">
                        <option value="info" @selected(old('type') === 'info')>Info</option>
                        <option value="warning" @selected(old('type') === 'warning')>Warning</option>
                        <option value="urgent" @selected(old('type') === 'urgent')>Urgent</option>
                    </select>
                </div>

                <div class="rounded-lg border border-slate-200 p-4 space-y-3">
                    <label class="flex items-center gap-3 text-sm font-medium text-slate-700">
                        <input type="checkbox" name="is_active" value="1" checked class="rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                        Show on home page
                    </label>
                    <label class="flex items-center gap-3 text-sm font-medium text-slate-700">
                        <input type="checkbox" name="is_banner" value="1" class="rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                        Make popup banner
                    </label>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Send to student portal</label>
                    <select id="send_to" name="send_to" class="w-full rounded-lg border-slate-300 focus:border-indigo-500 focus:ring-indigo-500">
                        <option value="portal">Show on home page only</option>
                        <option value="all">Send to all students</option>
                        <option value="selected">Send to selected students</option>
                    </select>
                </div>

                <div id="student-picker" class="hidden">
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Select Students</label>
                    <select name="student_ids[]" multiple size="8" class="w-full rounded-lg border-slate-300 focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                        @foreach($students as $student)
                            <option value="{{ $student->id }}">{{ $student->name }}{{ $student->roll_no ? ' - ' . $student->roll_no : '' }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>

        <div class="px-6 py-4 bg-slate-50 border-t border-slate-200 flex justify-end">
            <button class="inline-flex items-center gap-2 px-5 py-2.5 rounded-lg bg-indigo-600 text-white text-sm font-semibold hover:bg-indigo-700">
                <i class="fa-solid fa-paper-plane"></i>
                Publish Notice
            </button>
        </div>
    </form>
</div>

<script>
document.getElementById('send_to').addEventListener('change', function () {
    document.getElementById('student-picker').classList.toggle('hidden', this.value !== 'selected');
});
</script>
@endsection
