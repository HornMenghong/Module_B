<?php

namespace App\Http\Controllers\Admin;

use App\Models\Category;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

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
        $validator = Validator::make($request->all(), [
            // The suffix tells Laravel to ignore this category's row when checking for duplicates
            'name' => 'required|string|max:255|unique:categories,name,' . $category->id
        ]);

        // 2. Catch the failure and attach the 'edit_id' to isolate the view UI
        if ($validator->fails()) {
            return back()
                ->withErrors($validator)
                ->withInput()
                ->with('edit_id', $category->id);
        }

        // 3. Update using the validated data array
        $category->update($validator->validated());
        
        return back()->with('success', 'Category updated successfully');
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
