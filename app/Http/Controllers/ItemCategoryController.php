<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ItemCategory;

class ItemCategoryController extends Controller
{
    // Show All Categories
    public function category_index()
    {
        $categories = ItemCategory::withCount('books')->latest()->paginate(10);
        return view('items.index', compact('categories'));
    }

    // Show Create Form
    public function create()
    {
        return view('items.create');
    }

    // Store New Category
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|unique:item_categories,name'
        ]);

        ItemCategory::create([
            'code' => $request->code,
            'name' => $request->name
        ]);

        return redirect()->route('item.category.index')
            ->with('success', 'Category Added Successfully');
    }

    // Delete
    public function destroy($id)
    {
        $category = ItemCategory::withCount('books')->findOrFail($id);

        if ($category->books_count > 0) {
            return redirect()->back()
                ->with('error', "Cannot delete \"{$category->name}\" — it has {$category->books_count} item(s) assigned.");
        }

        $category->delete();

        return redirect()->back()
            ->with('success', 'Category Deleted');
    }
    public function edit($id)
    {
        $Item = ItemCategory::findOrFail($id);
        return view('items.edit', compact('Item'));
    }
   public function update(Request $request, $id)
{
    $item = ItemCategory::findOrFail($id);

    $request->validate([
        'name' => 'required|string|unique:item_categories,name,' . $id,
    ]);

    $item->update([
        'name' => $request->name
    ]);

    return redirect()->route('item.category.index')
        ->with('success', 'Category Updated Successfully');
}
}
