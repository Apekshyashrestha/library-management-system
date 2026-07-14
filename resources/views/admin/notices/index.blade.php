@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">Notices</h1>
            <p class="text-sm text-slate-500 mt-1">Manage home page notices, popup banners, and student portal messages.</p>
        </div>
        <a href="{{ route('notices.create') }}" class="inline-flex items-center justify-center gap-2 px-4 py-2 rounded-lg bg-indigo-600 text-white text-sm font-semibold hover:bg-indigo-700">
            <i class="fa-solid fa-plus"></i>
            New Notice
        </a>
    </div>

    @if(session('success'))
        <div class="bg-green-50 border border-green-200 text-green-700 rounded-lg p-4 text-sm">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-slate-500 uppercase">Notice</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-slate-500 uppercase">Type</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-slate-500 uppercase">Status</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-slate-500 uppercase">Date</th>
                        <th class="px-4 py-3 text-right text-xs font-semibold text-slate-500 uppercase">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($notices as $notice)
                        @php
                            $typeClass = match($notice->type) {
                                'urgent' => 'bg-red-100 text-red-700',
                                'warning' => 'bg-amber-100 text-amber-700',
                                default => 'bg-blue-100 text-blue-700',
                            };
                        @endphp
                        <tr class="align-top">
                            <td class="px-4 py-4 min-w-[320px]">
                                <p class="font-semibold text-slate-800">{{ $notice->title }}</p>
                                <p class="text-sm text-slate-500 mt-1 line-clamp-2">{{ $notice->message }}</p>
                                @if($notice->file_path)
                                    <a href="{{ asset($notice->file_path) }}" target="_blank" class="inline-flex items-center gap-1 mt-2 text-xs font-semibold text-indigo-600 hover:text-indigo-800">
                                        <i class="fa-solid fa-paperclip"></i>
                                        Attachment
                                    </a>
                                @endif
                            </td>
                            <td class="px-4 py-4">
                                <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-semibold {{ $typeClass }}">{{ ucfirst($notice->type) }}</span>
                            </td>
                            <td class="px-4 py-4 space-y-2">
                                <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-semibold {{ $notice->is_active ? 'bg-green-100 text-green-700' : 'bg-slate-100 text-slate-600' }}">
                                    {{ $notice->is_active ? 'Active' : 'Hidden' }}
                                </span>
                                @if($notice->is_banner)
                                    <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-semibold bg-purple-100 text-purple-700">Popup banner</span>
                                @endif
                            </td>
                            <td class="px-4 py-4 text-sm text-slate-500 whitespace-nowrap">
                                {{ ($notice->published_at ?? $notice->created_at)->format('d M Y') }}
                            </td>
                            <td class="px-4 py-4">
                                <div class="flex flex-wrap justify-end gap-2">
                                    <form method="POST" action="{{ route('notices.toggle', $notice->id) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button class="px-3 py-1.5 rounded-lg border border-slate-200 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                                            {{ $notice->is_active ? 'Hide' : 'Show' }}
                                        </button>
                                    </form>
                                    <form method="POST" action="{{ route('notices.banner', $notice->id) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button class="px-3 py-1.5 rounded-lg border border-slate-200 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                                            {{ $notice->is_banner ? 'Remove Banner' : 'Make Banner' }}
                                        </button>
                                    </form>
                                    <button type="button" onclick="openSendModal({{ $notice->id }}, @js($notice->title))" class="px-3 py-1.5 rounded-lg bg-blue-50 text-blue-700 text-xs font-semibold hover:bg-blue-100">
                                        Send
                                    </button>
                                    <form method="POST" action="{{ route('notices.destroy', $notice->id) }}" onsubmit="return confirm('Delete this notice?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="px-3 py-1.5 rounded-lg bg-red-50 text-red-700 text-xs font-semibold hover:bg-red-100">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-12 text-center text-slate-500">No notices have been posted yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="px-4 py-3 border-t border-slate-200">
            {{ $notices->links() }}
        </div>
    </div>
</div>

<div id="send-modal" class="fixed inset-0 bg-black/50 z-[100] hidden items-center justify-center p-4">
    <form id="send-form" method="POST" class="bg-white rounded-xl shadow-xl max-w-lg w-full overflow-hidden">
        @csrf
        <div class="px-5 py-4 border-b border-slate-200 flex items-start justify-between gap-4">
            <div>
                <p class="text-sm font-semibold text-slate-500">Send Notice</p>
                <h2 id="send-title" class="text-lg font-bold text-slate-800"></h2>
            </div>
            <button type="button" onclick="closeSendModal()" class="w-8 h-8 rounded-lg hover:bg-slate-100 text-slate-500">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <div class="p-5 space-y-4">
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Recipients</label>
                <select id="modal_send_to" name="send_to" class="w-full rounded-lg border-slate-300 focus:border-indigo-500 focus:ring-indigo-500">
                    <option value="all">All students</option>
                    <option value="selected">Selected students</option>
                </select>
            </div>
            <div id="modal-student-picker" class="hidden">
                <label class="block text-sm font-semibold text-slate-700 mb-1">Select Students</label>
                <select name="student_ids[]" multiple size="8" class="w-full rounded-lg border-slate-300 focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                    @foreach($students as $student)
                        <option value="{{ $student->id }}">{{ $student->name }}{{ $student->roll_no ? ' - ' . $student->roll_no : '' }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="px-5 py-4 bg-slate-50 border-t border-slate-200 flex justify-end gap-2">
            <button type="button" onclick="closeSendModal()" class="px-4 py-2 rounded-lg border border-slate-200 text-sm font-semibold text-slate-700 hover:bg-white">Cancel</button>
            <button class="px-4 py-2 rounded-lg bg-indigo-600 text-sm font-semibold text-white hover:bg-indigo-700">Send</button>
        </div>
    </form>
</div>

<script>
function openSendModal(id, title) {
    document.getElementById('send-title').textContent = title;
    document.getElementById('send-form').action = "{{ url('/admin/notices') }}/" + id + "/send";
    document.getElementById('send-modal').classList.remove('hidden');
    document.getElementById('send-modal').classList.add('flex');
}

function closeSendModal() {
    document.getElementById('send-modal').classList.add('hidden');
    document.getElementById('send-modal').classList.remove('flex');
}

document.getElementById('modal_send_to').addEventListener('change', function () {
    document.getElementById('modal-student-picker').classList.toggle('hidden', this.value !== 'selected');
});
</script>
@endsection
