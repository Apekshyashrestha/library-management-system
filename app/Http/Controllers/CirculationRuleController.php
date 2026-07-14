<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\CirculationRule;
use App\Models\Department;
use App\Models\ItemCategory;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class CirculationRuleController extends Controller
{
    public function index()
    {
        $rules = CirculationRule::with('department', 'patronCategory', 'itemCategory')
            ->latest()
            ->paginate(15);

        return view('circulationrules.index', [
            'rules' => $rules,
            'departments' => Department::orderBy('name')->get(),
            'patronCategories' => Category::orderBy('name')->get(),
            'itemCategories' => ItemCategory::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $this->validated($request);
        $this->guardDuplicate($validated);

        CirculationRule::create($validated);

        return back()->with('success', 'Circulation rule created successfully.');
    }

    public function update(Request $request, CirculationRule $circulationRule)
    {
        $validated = $this->validated($request);
        $this->guardDuplicate($validated, $circulationRule->id);

        $circulationRule->update($validated);

        return back()->with('success', 'Circulation rule updated successfully.');
    }

    public function destroy(CirculationRule $circulationRule)
    {
        $circulationRule->delete();

        return back()->with('success', 'Circulation rule deleted successfully.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'department_id' => 'nullable|exists:departments,id',
            'patron_category_id' => 'nullable|exists:categories,id',
            'item_category_id' => 'nullable|exists:item_categories,id',
            'max_items' => 'required|integer|min:1',
            'issue_days' => 'required|integer|min:1',
            'fine_per_day' => 'required|integer|min:0',
            'description' => 'nullable|string|max:255',
        ]);
    }

    private function guardDuplicate(array $data, ?int $ignoreId = null): void
    {
        $duplicate = CirculationRule::query()
            ->when($ignoreId, fn ($query) => $query->where('id', '!=', $ignoreId))
            ->where('department_id', $data['department_id'])
            ->where('patron_category_id', $data['patron_category_id'])
            ->where('item_category_id', $data['item_category_id'])
            ->exists();

        if ($duplicate) {
            throw ValidationException::withMessages([
                'rule' => 'A rule already exists for this department, patron category, and catalog category combination.',
            ]);
        }
    }
}
