<?php

namespace App\Http\Controllers\Admin;

use App\Models\Category;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::orderBy('name')->get();
        return view('admin.categories.index', compact('categories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255|unique:categories,name'
        ]);
        Category::create($data);
        return back()->with(['success' => 'Category create successfully']);
    }

    public function update(Request $request, Category $category)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255|unique:categories,name'
        ]);
        $category->update($data);
        return back()->with(['success' => 'Category update successfully']);
    }
    
    public function destroy(Category $category)
    {
        if ($category->products()->exists()) {
            return back()->withErrors(['error' => 'Cannot delete a category that is assigned to products.']);
        }
        $category->delete();
        return back()->with(['success' => 'Category delete successfully']);
    }
}
