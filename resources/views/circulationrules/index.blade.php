@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="mb-6">
        <h1 class="text-3xl font-bold text-gray-800">Circulation Rules</h1>
        <p class="text-gray-600 mt-1">Manage max allocation, allowed days, and overdue fine from one place.</p>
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

    <div class="bg-white shadow rounded-lg p-6 mb-8">
        <h2 class="text-xl font-semibold mb-4 text-gray-700">Create Rule</h2>

        <form action="{{ route('circulation-rules.store') }}" method="POST" class="space-y-4">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Department</label>
                    <select name="department_id" class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                        <option value="">All departments</option>
                        @foreach ($departments as $department)
                            <option value="{{ $department->id }}" @selected(old('department_id') == $department->id)>
                                {{ $department->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Patron Category</label>
                    <select name="patron_category_id" class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                        <option value="">All patron categories</option>
                        @foreach ($patronCategories as $category)
                            <option value="{{ $category->id }}" @selected(old('patron_category_id') == $category->id)>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Catalog Category</label>
                    <select name="item_category_id" class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                        <option value="">All catalog categories</option>
                        @foreach ($itemCategories as $category)
                            <option value="{{ $category->id }}" @selected(old('item_category_id') == $category->id)>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Max Items</label>
                    <input type="number" name="max_items" min="1" required value="{{ old('max_items', 3) }}"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Allowed Days</label>
                    <input type="number" name="issue_days" min="1" required value="{{ old('issue_days', 180) }}"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Fine Per Day (Rs)</label>
                    <input type="number" name="fine_per_day" min="0" required value="{{ old('fine_per_day', 5) }}"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                <textarea name="description" rows="2" class="w-full px-4 py-2 border border-gray-300 rounded-lg"
                    placeholder="Example: BSc students can borrow max 2 Study books for 30 days">{{ old('description') }}</textarea>
            </div>

            <button class="w-full bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700">
                Save Rule
            </button>
        </form>
    </div>

    <div class="bg-white shadow rounded-lg overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-100">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-700 uppercase">Department</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-700 uppercase">Patron</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-700 uppercase">Catalog</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-700 uppercase">Max</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-700 uppercase">Days</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-700 uppercase">Fine</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-700 uppercase">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse ($rules as $rule)
                    <tr>
                        <td class="px-4 py-3">{{ $rule->department->name ?? 'All' }}</td>
                        <td class="px-4 py-3">{{ $rule->patronCategory->name ?? 'All' }}</td>
                        <td class="px-4 py-3">{{ $rule->itemCategory->name ?? 'All' }}</td>
                        <td class="px-4 py-3">{{ $rule->max_items }}</td>
                        <td class="px-4 py-3">{{ $rule->issue_days }}</td>
                        <td class="px-4 py-3">Rs {{ $rule->fine_per_day }}/day</td>
                        <td class="px-4 py-3">
                            <div class="flex gap-2">
                                <button type="button"
                                    onclick="openEditModal({{ $rule->id }}, '{{ $rule->department_id }}', '{{ $rule->patron_category_id }}', '{{ $rule->item_category_id }}', {{ $rule->max_items }}, {{ $rule->issue_days }}, {{ $rule->fine_per_day }}, '{{ addslashes($rule->description) }}')"
                                    class="px-3 py-2 bg-yellow-500 text-white rounded text-sm">
                                    Edit
                                </button>
                                <form action="{{ route('circulation-rules.destroy', $rule->id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button onclick="return confirm('Delete this rule?')" class="px-3 py-2 bg-red-600 text-white rounded text-sm">
                                        Delete
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-4 py-6 text-center text-gray-500">No circulation rules created yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        <div class="px-4 py-3">
            {{ $rules->links() }}
        </div>
    </div>
</div>

<div id="editModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
    <div class="bg-white rounded-lg shadow-lg p-6 max-w-3xl w-full mx-4">
        <h3 class="text-xl font-semibold mb-4">Edit Rule</h3>
        <form id="editForm" method="POST" class="space-y-4">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <select id="edit_department_id" name="department_id" class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                    <option value="">All departments</option>
                    @foreach ($departments as $department)
                        <option value="{{ $department->id }}">{{ $department->name }}</option>
                    @endforeach
                </select>
                <select id="edit_patron_category_id" name="patron_category_id" class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                    <option value="">All patron categories</option>
                    @foreach ($patronCategories as $category)
                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                    @endforeach
                </select>
                <select id="edit_item_category_id" name="item_category_id" class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                    <option value="">All catalog categories</option>
                    @foreach ($itemCategories as $category)
                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <input id="edit_max_items" type="number" name="max_items" min="1" required class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                <input id="edit_issue_days" type="number" name="issue_days" min="1" required class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                <input id="edit_fine_per_day" type="number" name="fine_per_day" min="0" required class="w-full px-4 py-2 border border-gray-300 rounded-lg">
            </div>

            <textarea id="edit_description" name="description" rows="2" class="w-full px-4 py-2 border border-gray-300 rounded-lg"></textarea>

            <div class="flex gap-2 justify-end">
                <button type="button" onclick="closeEditModal()" class="px-4 py-2 bg-gray-300 text-gray-800 rounded">Cancel</button>
                <button class="px-4 py-2 bg-blue-600 text-white rounded">Update</button>
            </div>
        </form>
    </div>
</div>

<script>
function openEditModal(ruleId, departmentId, patronCategoryId, itemCategoryId, maxItems, issueDays, finePerDay, description) {
    document.getElementById('editForm').action = `/circulation-rules/${ruleId}`;
    document.getElementById('edit_department_id').value = departmentId || '';
    document.getElementById('edit_patron_category_id').value = patronCategoryId || '';
    document.getElementById('edit_item_category_id').value = itemCategoryId || '';
    document.getElementById('edit_max_items').value = maxItems;
    document.getElementById('edit_issue_days').value = issueDays;
    document.getElementById('edit_fine_per_day').value = finePerDay;
    document.getElementById('edit_description').value = description || '';
    document.getElementById('editModal').classList.remove('hidden');
}

function closeEditModal() {
    document.getElementById('editModal').classList.add('hidden');
}
</script>
@endsection
