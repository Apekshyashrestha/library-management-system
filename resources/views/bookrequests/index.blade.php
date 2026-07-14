@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="mb-6">
        <h1 class="text-3xl font-bold text-gray-800">Student Book Requests</h1>
        <p class="text-gray-600 mt-1">{{ $pendingCount }} pending request(s)</p>
    </div>

    @if(session('success'))
        <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded">
            <ul class="list-disc list-inside">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="bg-white rounded-lg shadow p-4 mb-6">
        <form method="GET" action="{{ route('book-requests.index') }}" class="grid grid-cols-1 md:grid-cols-4 gap-3">
            <input type="text" name="search" value="{{ request('search') }}"
                placeholder="Search book, ISBN, student, roll no"
                class="md:col-span-2 px-4 py-2 border border-gray-300 rounded-lg">

            <select name="status" class="px-4 py-2 border border-gray-300 rounded-lg">
                <option value="">All status</option>
                <option value="pending" @selected(request('status') === 'pending')>Pending</option>
                <option value="approved" @selected(request('status') === 'approved')>Approved</option>
                <option value="rejected" @selected(request('status') === 'rejected')>Rejected</option>
            </select>

            <div class="flex gap-2">
                <button class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">Filter</button>
                <a href="{{ route('book-requests.index') }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300">Reset</a>
            </div>
        </form>
    </div>

    <div class="bg-white rounded-lg shadow overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-100">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-700 uppercase">Requested Book</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-700 uppercase">Student</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-700 uppercase">Reason</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-700 uppercase">Status</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-700 uppercase">Requested</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-700 uppercase">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($requests as $requestItem)
                    <tr class="align-top">
                        <td class="px-4 py-3 text-sm">
                            <p class="font-semibold text-gray-800">{{ $requestItem->title }}</p>
                            <p class="text-xs text-gray-500">Author: {{ $requestItem->author ?? 'N/A' }}</p>
                            <p class="text-xs text-gray-500">ISBN: {{ $requestItem->isbn ?? 'N/A' }}</p>
                        </td>
                        <td class="px-4 py-3 text-sm">
                            <p class="font-semibold">{{ $requestItem->student->name ?? 'N/A' }}</p>
                            <p class="text-xs text-gray-500">{{ $requestItem->student->roll_no ?? 'N/A' }}</p>
                            <p class="text-xs text-gray-500">{{ $requestItem->student->department->name ?? 'N/A' }}</p>
                        </td>
                        <td class="px-4 py-3 text-sm text-gray-600 max-w-xs">
                            {{ $requestItem->reason ?? '-' }}
                            @if($requestItem->admin_note)
                                <p class="mt-2 text-xs text-gray-500"><span class="font-semibold">Admin note:</span> {{ $requestItem->admin_note }}</p>
                            @endif
                        </td>
                        <td class="px-4 py-3">
                            @if($requestItem->status === 'pending')
                                <span class="px-2 py-1 text-xs rounded bg-yellow-100 text-yellow-700">Pending</span>
                            @elseif($requestItem->status === 'approved')
                                <span class="px-2 py-1 text-xs rounded bg-green-100 text-green-700">Approved</span>
                            @else
                                <span class="px-2 py-1 text-xs rounded bg-red-100 text-red-700">Rejected</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-sm text-gray-600">
                            {{ $requestItem->created_at->format('d M Y, h:i A') }}
                        </td>
                        <td class="px-4 py-3 min-w-72">
                            @if($requestItem->status === 'pending')
                                <div class="space-y-2">
                                    <form action="{{ route('book-requests.update-status', $requestItem->id) }}" method="POST" class="flex gap-2">
                                        @csrf
                                        @method('PUT')
                                        <input type="hidden" name="status" value="approved">
                                        <input type="text" name="admin_note" placeholder="Optional note"
                                            class="flex-1 border border-gray-300 rounded px-2 py-1 text-sm">
                                        <button class="px-3 py-1 bg-green-600 text-white rounded text-sm">Approve</button>
                                    </form>
                                    <form action="{{ route('book-requests.update-status', $requestItem->id) }}" method="POST" class="flex gap-2">
                                        @csrf
                                        @method('PUT')
                                        <input type="hidden" name="status" value="rejected">
                                        <input type="text" name="admin_note" placeholder="Optional reason"
                                            class="flex-1 border border-gray-300 rounded px-2 py-1 text-sm">
                                        <button class="px-3 py-1 bg-red-600 text-white rounded text-sm">Reject</button>
                                    </form>
                                </div>
                            @else
                                <span class="text-xs text-gray-500">
                                    Reviewed by {{ $requestItem->reviewer->username ?? 'N/A' }}
                                    {{ $requestItem->reviewed_at ? 'on ' . $requestItem->reviewed_at->format('d M Y') : '' }}
                                </span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-6 text-center text-gray-500">No book requests found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        <div class="px-4 py-3">
            {{ $requests->links() }}
        </div>
    </div>
</div>
@endsection
