<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Department;
use App\Models\Category;

class DepartmentController extends Controller
{
    /* =========================================================
       DEPARTMENT SECTION
    ========================================================= */

    public function index()
    {
        $departments = Department::withCount(['student', 'books'])->latest()->get();
        return view('departments.index', compact('departments'));
    }

    public function create()
    {
        return view('departments.create');
    }

    public function store(Request $request)
    {
       $request->validate([
    'code' => 'required|unique:departments,code',
    'name' => 'required|unique:departments,name'
]);


        Department::create([
            'code'=>$request->code,
            'name' => $request->name
        ]);

        return redirect()->route('departments.index')
            ->with('success', 'Department added successfully.');
    }

    public function edit(Department $department)
    {
        return view('departments.edit', compact('department'));
    }

    public function update(Request $request, Department $department)
    {
       $request->validate([
    'code' => 'required|unique:departments,code,' . $department->id,
    'name' => 'required|unique:departments,name,' . $department->id
]);


        $department->update([
            'code'=>$request->code,
            'name' => $request->name
        ]);

        return redirect()->route('departments.index')
            ->with('success', 'Department updated successfully.');
    }

    public function destroy(Department $department)
    {
        $department->loadCount(['student', 'books']);

        if ($department->student_count > 0) {
            return redirect()->back()->with('error',
                "Cannot delete \"{$department->name}\" — it has {$department->student_count} student(s) assigned.");
        }

        if ($department->books_count > 0) {
            return redirect()->back()->with('error',
                "Cannot delete \"{$department->name}\" — it has {$department->books_count} book(s) assigned.");
        }

        $department->delete();

        return redirect()->route('departments.index')
            ->with('success', 'Department deleted successfully.');
    }


    /* =========================================================
       CATEGORY SECTION
    ========================================================= */

    public function parton_category_index()
    {
        $categories = Category::latest()->get();
        return view('parton.index', compact('categories'));
    }

    public function category_create()
    {
        return view('parton.create');
    }

    public function category_store(Request $request)
    {
        $request->validate([
            'name' => 'required|unique:categories,name',
            'code' =>'required|unique:categories,code'
        ]);

        Category::create([
            'name' => $request->name,
            'code' =>$request->code
        ]);

        return redirect()->route('parton.category.index')
            ->with('success', 'Parton Category added successfully.');
    }

    public function category_edit($id)
    {
        $Item = Category::findOrFail($id);
        return view('parton.edit', compact('Item'));
    }

    public function category_update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|unique:categories,name,' . $id
        ]);

        $category = Category::findOrFail($id);

        $category->update([
            'name' => $request->name
        ]);

        return redirect()->route('parton.category.index')
            ->with('success', 'Category updated successfully.');
    }

    public function category_destroy($id)
    {
        $category = Category::findOrFail($id);
        $category->delete();

        return redirect()->route('parton.category.index')
            ->with('success', 'Category deleted successfully.');
    }
}
