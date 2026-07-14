@extends('layouts.app')

@section('content')
    <div class="max-w-6xl mx-auto">

        <!-- Header -->
        <div class="flex justify-between items-center mb-6">
            <div>
                <h2 class="text-2xl font-bold text-gray-800">Parton</h2>
                <p class="text-sm text-gray-500">Manage college PARTON here</p>
            </div>

            <a href="{{ route('category.create') }}" class="bg-black text-white px-5 py-2 rounded-lg hover:bg-gray-800">
                + Add Parton Category
            </a>
        </div>

        <!-- Table -->
        <div class="bg-white rounded-xl shadow overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-gray-50 text-gray-600">
                        <tr>
                            <th class="px-4 py-3 text-left">#</th>
                            <th class="px-4 py-3 text-left">Category Name</th>
                            <th class="px-4 py-3 text-center">Action</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y">
                        @forelse($categories as $category)
                            <tr class="hover:bg-gray-50">
                                <td class="px-4 py-3">{{ $loop->iteration }}</td>

                                <td class="px-4 py-3 font-medium">
                                    {{ $category->name }}({{ $category->code }})({{ $category->student->count() }})
                                </td>


                                <td class="px-4 py-3 text-center">
                                    <div class="flex justify-center gap-4">

                                        <a href="{{ route('category.edit', $category->id) }}"
                                            class="text-blue-600 hover:underline text-xs">
                                            Edit
                                        </a>
                                        @if ($category->student->count())
                                            
                                            <button type="submit" class="text-red-600 hover:underline text-xs">
                                                Cannot Delete
                                            </button>
                                        @else
                                            <form action="{{ route('category.destroy', $category->id) }}" method="POST"
                                                onsubmit="return confirm('Delete this Category?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-600 hover:underline text-xs">
                                                    Delete
                                                </button>
                                            </form>
                                            
                                        @endif


                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-center py-6 text-gray-500">
                                    No Category found
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
@endsection

