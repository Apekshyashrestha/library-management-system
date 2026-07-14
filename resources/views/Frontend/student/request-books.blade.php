@extends('Frontend.layouts.app')

@section('content')
<div class="space-y-6">
    <div class="bg-white border rounded-lg shadow-sm p-6">
        <div class="flex items-start gap-4 mb-6">
            <div class="w-12 h-12 rounded-lg bg-indigo-100 text-indigo-600 flex items-center justify-center text-xl">
                <i class="fa-solid fa-paper-plane"></i>
            </div>
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Request a Book</h1>
                <p class="text-sm text-gray-500">Send a request to the library admin for a book you want in the collection.</p>
            </div>
        </div>

        @if(session('success'))
            <div class="mb-4 p-3 bg-green-100 text-green-700 rounded">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="mb-4 p-3 bg-red-100 text-red-700 rounded">
                <ul class="list-disc list-inside">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('student.request.store') }}" method="POST" class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @csrf

            <div class="md:col-span-2">
                <label class="block mb-2 text-sm font-medium text-gray-700">Book Title</label>
                <input type="text" name="title" value="{{ old('title') }}" required
                    placeholder="Enter the book title"
                    class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
            </div>

            <div>
                <label class="block mb-2 text-sm font-medium text-gray-700">Author</label>
                <input type="text" name="author" value="{{ old('author') }}"
                    placeholder="Author name"
                    class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
            </div>

            <div>
                <label class="block mb-2 text-sm font-medium text-gray-700">ISBN</label>
                <input type="text" name="isbn" value="{{ old('isbn') }}"
                    placeholder="Optional ISBN"
                    class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
            </div>

            <div class="md:col-span-2">
                <label class="block mb-2 text-sm font-medium text-gray-700">Reason</label>
                <textarea name="reason" rows="4"
                    placeholder="Why do you need this book?"
                    class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">{{ old('reason') }}</textarea>
            </div>

            <div class="md:col-span-2 flex justify-end">
                <button type="submit" class="inline-flex items-center gap-2 bg-indigo-600 text-white px-5 py-3 rounded-lg hover:bg-indigo-700">
                    <i class="fa-solid fa-paper-plane"></i>
                    Submit Request
                </button>
            </div>
        </form>
    </div>

    <div class="bg-white border rounded-lg shadow-sm overflow-hidden">
        <div class="px-5 py-4 border-b flex items-center justify-between">
            <div>
                <h2 class="font-semibold text-gray-800">Past Requests</h2>
                <p class="text-sm text-gray-500">Track your submitted book requests.</p>
            </div>
            <span class="px-3 py-1 rounded-full bg-gray-100 text-gray-700 text-sm">{{ $requests->count() }}</span>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Book</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Reason</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Admin Note</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($requests as $requestItem)
                        <tr>
                            <td class="px-4 py-3">
                                <p class="font-medium text-gray-800">{{ $requestItem->title }}</p>
                                <p class="text-xs text-gray-500">
                                    {{ $requestItem->author ?? 'Unknown author' }}{{ $requestItem->isbn ? ' | ISBN: ' . $requestItem->isbn : '' }}
                                </p>
                            </td>
                            <td class="px-4 py-3 text-sm text-gray-600 max-w-xs">{{ $requestItem->reason ?? '-' }}</td>
                            <td class="px-4 py-3">
                                @if($requestItem->status === 'pending')
                                    <span class="px-2 py-1 text-xs rounded bg-yellow-100 text-yellow-700">Pending</span>
                                @elseif($requestItem->status === 'approved')
                                    <span class="px-2 py-1 text-xs rounded bg-green-100 text-green-700">Approved</span>
                                @else
                                    <span class="px-2 py-1 text-xs rounded bg-red-100 text-red-700">Rejected</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-sm text-gray-600 max-w-xs">{{ $requestItem->admin_note ?? '-' }}</td>
                            <td class="px-4 py-3 text-sm text-gray-600">{{ $requestItem->created_at->format('d M Y') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-6 text-center text-gray-500">No requests submitted yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
