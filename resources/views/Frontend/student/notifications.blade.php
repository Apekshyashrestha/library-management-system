@extends('Frontend.layouts.app')

@section('content')
<div class="max-w-5xl mx-auto space-y-4">
    <div class="bg-white border border-slate-200 rounded-xl px-5 py-4 shadow-sm flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h1 class="text-xl font-bold text-slate-800">Notices</h1>
            <p class="text-sm text-slate-500 mt-1">Library messages and announcements sent to your portal.</p>
        </div>

        @if($notifications->isNotEmpty())
            <button onclick="markAllAsRead()"
                class="inline-flex items-center justify-center gap-2 px-4 py-2 rounded-lg bg-indigo-600 text-white text-sm font-semibold hover:bg-indigo-700">
                <i class="fa-solid fa-check-double"></i>
                Mark all as read
            </button>
        @endif
    </div>

    <div id="notificationList" class="bg-white border border-slate-200 rounded-xl shadow-sm divide-y divide-slate-100 overflow-hidden">
        @forelse($notifications as $notification)
            @php
                $typeClass = match($notification->type) {
                    'danger', 'error' => 'bg-red-50 text-red-700 border-red-200',
                    'warning' => 'bg-amber-50 text-amber-700 border-amber-200',
                    default => 'bg-indigo-50 text-indigo-700 border-indigo-200',
                };
                $iconClass = match($notification->type) {
                    'danger', 'error' => 'fa-triangle-exclamation',
                    'warning' => 'fa-circle-exclamation',
                    default => 'fa-bullhorn',
                };
            @endphp

            <div class="notification p-4 sm:p-5 {{ !$notification->is_read ? 'bg-slate-50' : 'bg-white' }}"
                data-id="{{ $notification->id }}"
                data-read="{{ $notification->is_read ? 'true':'false' }}">
                <div class="flex flex-col sm:flex-row sm:items-start gap-3">
                    <div class="w-10 h-10 rounded-xl border flex items-center justify-center shrink-0 {{ $typeClass }}">
                        <i class="fa-solid {{ $iconClass }}"></i>
                    </div>

                    <div class="min-w-0 flex-1">
                        <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-2">
                            <div>
                                <h2 class="font-bold text-slate-800 leading-snug">{{ $notification->title }}</h2>
                                <p class="text-sm text-slate-600 mt-1 leading-6">{{ $notification->message }}</p>
                            </div>
                            <span class="text-xs font-medium text-slate-400 whitespace-nowrap">
                                {{ $notification->created_at->diffForHumans() }}
                            </span>
                        </div>

                        @if(!$notification->is_read)
                            <button onclick="markAsRead(this)"
                                class="mt-3 inline-flex items-center gap-1.5 text-sm font-semibold text-indigo-600 hover:text-indigo-800">
                                <i class="fa-solid fa-check text-xs"></i>
                                Mark as read
                            </button>
                        @else
                            <span class="mt-3 inline-flex items-center gap-1.5 text-xs font-semibold text-green-700">
                                <i class="fa-solid fa-check"></i>
                                Read
                            </span>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <div class="p-10 text-center">
                <div class="w-12 h-12 rounded-xl bg-slate-100 text-slate-400 flex items-center justify-center mx-auto">
                    <i class="fa-regular fa-bell"></i>
                </div>
                <p class="mt-3 font-semibold text-slate-700">No notices yet</p>
                <p class="text-sm text-slate-500 mt-1">New library notices will appear here.</p>
            </div>
        @endforelse
    </div>
</div>

<script>
function updateNotificationCount() {
    const count = document.querySelectorAll('.notification[data-read="false"]').length;
    const badge = document.getElementById('notif-count');

    if (!badge) return;

    if (count > 0) {
        badge.textContent = count;
    } else {
        badge.remove();
    }
}

function markAsRead(button) {
    const notification = button.closest('.notification');
    const id = notification.dataset.id;

    fetch('/notification/read/' + id, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Content-Type': 'application/json'
        }
    }).then(() => {
        notification.dataset.read = 'true';
        notification.classList.remove('bg-slate-50');
        notification.classList.add('bg-white');
        button.outerHTML = '<span class="mt-3 inline-flex items-center gap-1.5 text-xs font-semibold text-green-700"><i class="fa-solid fa-check"></i> Read</span>';
        updateNotificationCount();
    });
}

function markAllAsRead() {
    fetch('/notification/read-all', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Content-Type': 'application/json'
        }
    }).then(() => {
        document.querySelectorAll('.notification').forEach(notification => {
            notification.dataset.read = 'true';
            notification.classList.remove('bg-slate-50');
            notification.classList.add('bg-white');

            const btn = notification.querySelector('button');
            if (btn) {
                btn.outerHTML = '<span class="mt-3 inline-flex items-center gap-1.5 text-xs font-semibold text-green-700"><i class="fa-solid fa-check"></i> Read</span>';
            }
        });

        updateNotificationCount();
    });
}
</script>
@endsection
