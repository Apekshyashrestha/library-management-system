@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-gray-800">Patron Type Fine Rules</h1>
    </div>

    @if (session('success'))
        <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded">
            <ul class="list-disc list-inside">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Create New Rule Form -->
    <div class="bg-white shadow rounded-lg p-6 mb-8">
        <h2 class="text-2xl font-semibold mb-4 text-gray-700">Create Patron Type Fine Rule</h2>
        <p class="text-gray-600 mb-4">Set different fine rates for different patron types (Students, Teachers, Staff)</p>
        
        <form action="{{ route('patron-fine-rules.store') }}" method="POST" class="space-y-4">
            @csrf

            <div>
                <label for="patron_type" class="block text-sm font-medium text-gray-700 mb-1">
                    Patron Type <span class="text-red-500">*</span>
                </label>
                <select id="patron_type" name="patron_type" required
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <option value="">-- Select Patron Category --</option>
                    @foreach ($patronCategories as $category)
                        <option value="{{ $category->name }}" @selected(old('patron_type') === $category->name)>
                            {{ $category->name }}{{ $category->code ? ' (' . $category->code . ')' : '' }}
                        </option>
                    @endforeach
                </select>
                @error('patron_type')
                    <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                @enderror
            </div>

            <div>
                <label for="fine_per_day" class="block text-sm font-medium text-gray-700 mb-1">
                    Fine Amount per Day (Rs) <span class="text-red-500">*</span>
                </label>
                <input type="number" id="fine_per_day" name="fine_per_day" min="1" required
                    placeholder="e.g., 5" value="{{ old('fine_per_day') }}"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                @error('fine_per_day')
                    <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                @enderror
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="issue_days" class="block text-sm font-medium text-gray-700 mb-1">
                        Issue Days Override
                    </label>
                    <input type="number" id="issue_days" name="issue_days" min="1"
                        placeholder="Optional" value="{{ old('issue_days') }}"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                </div>

                <div>
                    <label for="max_items" class="block text-sm font-medium text-gray-700 mb-1">
                        Max Items Override
                    </label>
                    <input type="number" id="max_items" name="max_items" min="1"
                        placeholder="Optional" value="{{ old('max_items') }}"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                </div>
            </div>

            <div>
                <label for="description" class="block text-sm font-medium text-gray-700 mb-1">
                    Description (Optional)
                </label>
                <textarea id="description" name="description" rows="3" 
                    placeholder="e.g., Fine rate for students: Rs 5 per day"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">{{ old('description') }}</textarea>
                @error('description')
                    <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                @enderror
            </div>

            <button type="submit" class="w-full bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition">
                Create Patron Fine Rule
            </button>
        </form>
    </div>

    <!-- Patron Fine Rules Table -->
    <div class="bg-white shadow rounded-lg overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-100">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">
                        Patron Type
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">
                        Fine Per Day (Rs)
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">
                        Issue Days
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">
                        Max Items
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">
                        Description
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">
                        Actions
                    </th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse ($rules as $rule)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                            <span class="px-3 py-1 bg-purple-100 text-purple-800 rounded-full">
                                {{ $rule->patron_type }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                            <span class="px-3 py-1 bg-green-100 text-green-800 rounded-full font-semibold">
                                Rs {{ $rule->fine_per_day }}/day
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                            {{ $rule->issue_days ? $rule->issue_days . ' days' : 'Default' }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                            {{ $rule->max_items ?? 'Default' }}
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-600">
                            {{ $rule->description ?? 'N/A' }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm space-x-2">
                            <!-- Edit Button -->
                            <button type="button" onclick="openEditModal({{ $rule->id }}, {{ $rule->fine_per_day }}, {{ $rule->issue_days ?? 'null' }}, {{ $rule->max_items ?? 'null' }}, '{{ addslashes($rule->description) }}')"
                                class="px-4 py-2 bg-yellow-500 text-white rounded hover:bg-yellow-600 transition">
                                Edit
                            </button>

                            <!-- Delete Button -->
                            <form action="{{ route('patron-fine-rules.destroy', $rule->id) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" onclick="return confirm('Are you sure?')"
                                    class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700 transition">
                                    Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-6 py-4 text-center text-gray-500">
                            No patron fine rules created yet. Create default rules for STUDENT, TEACHER, STAFF.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <!-- Pagination -->
        <div class="bg-white px-6 py-4">
            {{ $rules->links() }}
        </div>
    </div>
</div>

<!-- Edit Modal -->
<div id="editModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
    <div class="bg-white rounded-lg shadow-lg p-6 max-w-md w-full mx-4">
        <h3 class="text-xl font-semibold mb-4">Edit Patron Fine Rule</h3>
        
        <form id="editForm" method="POST" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label for="edit_fine_per_day" class="block text-sm font-medium text-gray-700 mb-1">
                    Fine Amount per Day (Rs)
                </label>
                <input type="number" id="edit_fine_per_day" name="fine_per_day" min="1" required
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="edit_issue_days" class="block text-sm font-medium text-gray-700 mb-1">
                        Issue Days Override
                    </label>
                    <input type="number" id="edit_issue_days" name="issue_days" min="1"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                </div>

                <div>
                    <label for="edit_max_items" class="block text-sm font-medium text-gray-700 mb-1">
                        Max Items Override
                    </label>
                    <input type="number" id="edit_max_items" name="max_items" min="1"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                </div>
            </div>

            <div>
                <label for="edit_description" class="block text-sm font-medium text-gray-700 mb-1">
                    Description (Optional)
                </label>
                <textarea id="edit_description" name="description" rows="3"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"></textarea>
            </div>

            <div class="flex gap-2 justify-end">
                <button type="button" onclick="closeEditModal()"
                    class="px-4 py-2 bg-gray-300 text-gray-800 rounded hover:bg-gray-400 transition">
                    Cancel
                </button>
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 transition">
                    Update
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function openEditModal(ruleId, finePerDay, issueDays, maxItems, description) {
    document.getElementById('editForm').action = `/patron-fine-rules/${ruleId}`;
    document.getElementById('edit_fine_per_day').value = finePerDay;
    document.getElementById('edit_issue_days').value = issueDays || '';
    document.getElementById('edit_max_items').value = maxItems || '';
    document.getElementById('edit_description').value = description;
    document.getElementById('editModal').classList.remove('hidden');
}

function closeEditModal() {
    document.getElementById('editModal').classList.add('hidden');
}
</script>
@endsection
