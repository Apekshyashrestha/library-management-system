@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="mb-6">
        <h1 class="text-3xl font-bold text-gray-800">Circulation Activity Logs</h1>
        <p class="text-gray-600 mt-1">Track issue, return, fine blocks, and fine clearance history.</p>
    </div>

    <div class="bg-white rounded-lg shadow p-4 mb-6">
        <form method="GET" action="{{ route('circulation-logs.index') }}" class="grid grid-cols-1 md:grid-cols-4 gap-3">
            <input type="text" name="search" value="{{ request('search') }}"
                placeholder="Search student, roll no, book, barcode, admin"
                class="md:col-span-2 px-4 py-2 border border-gray-300 rounded-lg">

            <select name="action" class="px-4 py-2 border border-gray-300 rounded-lg">
                <option value="">All actions</option>
                @foreach ($actions as $action)
                    <option value="{{ $action }}" @selected(request('action') === $action)>
                        {{ ucwords(str_replace('_', ' ', $action)) }}
                    </option>
                @endforeach
            </select>

            <div class="flex gap-2">
                <button class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                    Filter
                </button>
                <a href="{{ route('circulation-logs.index') }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300">
                    Reset
                </a>
            </div>
        </form>
    </div>

    <div class="bg-white rounded-lg shadow overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200 whitespace-nowrap">
            <thead class="bg-gray-100">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-700 uppercase">Date</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-700 uppercase">Action</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-700 uppercase">Student</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-700 uppercase">Book</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-700 uppercase">Issue / Due / Return</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-700 uppercase">Fine</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-700 uppercase">Admin</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-700 uppercase">Remarks</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse ($logs as $log)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3 text-sm">
                            {{ $log->created_at->timezone('Asia/Kathmandu')->format('d M Y, h:i A') }}
                        </td>
                        <td class="px-4 py-3 text-sm">
                            <span class="px-2 py-1 rounded bg-blue-100 text-blue-700 text-xs font-semibold">
                                {{ ucwords(str_replace('_', ' ', $log->action)) }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-sm">
                            <span class="font-medium">{{ $log->student_name ?? 'N/A' }}</span>
                            <br>
                            <span class="text-xs text-gray-500">{{ $log->student_roll_no ?? 'N/A' }}</span>
                        </td>
                        <td class="px-4 py-3 text-sm">
                            <span class="font-medium">{{ $log->book_title ?? 'N/A' }}</span>
                            <br>
                            <span class="text-xs text-gray-500">Barcode: {{ $log->barcode ?? 'N/A' }}</span>
                        </td>
                        <td class="px-4 py-3 text-xs text-gray-600">
                            <div>Issued: {{ $log->issued_at ? \Carbon\Carbon::parse($log->issued_at)->format('d M Y') : '-' }}</div>
                            <div>Due: {{ $log->due_date ? \Carbon\Carbon::parse($log->due_date)->format('d M Y') : '-' }}</div>
                            <div>Returned: {{ $log->returned_at ? \Carbon\Carbon::parse($log->returned_at)->format('d M Y') : '-' }}</div>
                        </td>
                        <td class="px-4 py-3 text-sm">
                            @if ($log->fine_amount > 0)
                                <span class="text-red-600 font-semibold">Rs {{ $log->fine_amount }}</span>
                                <br>
                                <span class="text-xs text-gray-500">{{ $log->fine_days_late }} day(s) late</span>
                            @else
                                <span class="text-gray-400">-</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-sm">
                            {{ $log->admin_name ?? 'System' }}
                        </td>
                        <td class="px-4 py-3 text-sm text-gray-600 max-w-xs whitespace-normal">
                            {{ $log->remarks ?? '-' }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="px-4 py-6 text-center text-gray-500">
                            No circulation activity logs found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="px-4 py-3">
            {{ $logs->links() }}
        </div>
    </div>
</div>
@endsection
