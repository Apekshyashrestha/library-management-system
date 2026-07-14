<?php

namespace App\Http\Controllers;

use App\Models\FineRule;
use App\Models\ItemCategory;
use Illuminate\Http\Request;

class FineRuleController extends Controller
{
    /**
     * Display all fine rules
     */
    public function index()
    {
        $rules = FineRule::with('category')->paginate(10);
        $categories = ItemCategory::all();
        
        return view('finerule.index', compact('rules', 'categories'));
    }

    /**
     * Store a new fine rule
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:item_categories,id|unique:fine_rules',
            'fine_per_day' => 'required|integer|min:1',
            'issue_days' => 'nullable|integer|min:1',
            'max_items' => 'nullable|integer|min:1',
            'description' => 'nullable|string|max:255',
        ]);

        FineRule::create($validated);

        return back()->with('success', 'Fine rule created successfully!');
    }

    /**
     * Update a fine rule
     */
    public function update(Request $request, FineRule $fineRule)
    {
        $validated = $request->validate([
            'fine_per_day' => 'required|integer|min:1',
            'issue_days' => 'nullable|integer|min:1',
            'max_items' => 'nullable|integer|min:1',
            'description' => 'nullable|string|max:255',
        ]);

        $fineRule->update($validated);

        return back()->with('success', 'Fine rule updated successfully!');
    }

    /**
     * Delete a fine rule
     */
    public function destroy(FineRule $fineRule)
    {
        $fineRule->delete();

        return back()->with('success', 'Fine rule deleted successfully!');
    }
}
