<?php

namespace App\Http\Controllers;

use App\Models\DepartmentPolicy;
use App\Models\Department;
use Illuminate\Http\Request;

class DepartmentPolicyController extends Controller
{
    /**
     * Display all department policies
     */
    public function index()
    {
        $policies = DepartmentPolicy::with('department')->paginate(10);
        $departments = Department::all();
        
        return view('departmentpolicy.index', compact('policies', 'departments'));
    }

    /**
     * Store a new department policy
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'department_id' => 'required|exists:departments,id|unique:department_policies',
            'issue_days' => 'required|integer|min:1',
            'max_items' => 'nullable|integer|min:1',
            'description' => 'nullable|string|max:255',
        ]);

        DepartmentPolicy::create($validated);

        return back()->with('success', 'Department policy created successfully!');
    }

    /**
     * Update a department policy
     */
    public function update(Request $request, DepartmentPolicy $departmentPolicy)
    {
        $validated = $request->validate([
            'issue_days' => 'required|integer|min:1',
            'max_items' => 'nullable|integer|min:1',
            'description' => 'nullable|string|max:255',
        ]);

        $departmentPolicy->update($validated);

        return back()->with('success', 'Department policy updated successfully!');
    }

    /**
     * Delete a department policy
     */
    public function destroy(DepartmentPolicy $departmentPolicy)
    {
        $departmentPolicy->delete();

        return back()->with('success', 'Department policy deleted successfully!');
    }
}
