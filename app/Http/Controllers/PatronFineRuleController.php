<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\PatronFineRule;
use Illuminate\Http\Request;

class PatronFineRuleController extends Controller
{
    /**
     * Display all patron fine rules
     */
    public function index()
    {
        $rules = PatronFineRule::paginate(10);
        $patronCategories = Category::orderBy('name')->get();
        
        return view('patronfinerule.index', compact('rules', 'patronCategories'));
    }

    /**
     * Store a new patron fine rule
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'patron_type' => 'required|string|unique:patron_fine_rules|max:100',
            'fine_per_day' => 'required|integer|min:1',
            'issue_days' => 'nullable|integer|min:1',
            'max_items' => 'nullable|integer|min:1',
            'description' => 'nullable|string|max:255',
        ]);

        PatronFineRule::create($validated);

        return back()->with('success', 'Patron fine rule created successfully!');
    }

    /**
     * Update a patron fine rule
     */
    public function update(Request $request, PatronFineRule $patronFineRule)
    {
        $validated = $request->validate([
            'fine_per_day' => 'required|integer|min:1',
            'issue_days' => 'nullable|integer|min:1',
            'max_items' => 'nullable|integer|min:1',
            'description' => 'nullable|string|max:255',
        ]);

        $patronFineRule->update($validated);

        return back()->with('success', 'Patron fine rule updated successfully!');
    }

    /**
     * Delete a patron fine rule
     */
    public function destroy(PatronFineRule $patronFineRule)
    {
        $patronFineRule->delete();

        return back()->with('success', 'Patron fine rule deleted successfully!');
    }
}
