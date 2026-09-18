<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use App\Models\Company;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with(['category', 'company'])->orderBy('created_at', 'desc')->get();
        return view('admin.products.index', compact('products'));
    }

    public function create()
    {
        $product = new Product();
        $categories = Category::orderBy('name')->get();
        $companies = Company::active()->orderBy('name')->get();
        return view('admin.products.form', compact(['product', 'categories', 'companies']));
    }

    public function store(Request $request)
    {
        $data = $this->validateProduct($request);

        // Store image and attach path to $data
        if ($request->hasFile('image')) {
            $data['image_path'] = $request->file('image')->store('products', 'public');
        }

        $product = Product::create($data);

        return redirect()->route('products.show', $product->gtin)
                         ->with(['success' => 'Successfully created product.']);
    }

    public function show(string $gtin)
    {   
        $product = Product::where('gtin', $gtin)->with(['category', 'company', 'reviews.user'])->firstOrFail();
        return view('products.show', compact('product'));
    }

    public function edit(string $gtin)
    {
        $categories = Category::orderBy('name')->get();
        $companies = Company::active()->orderBy('name')->get();
        $product = Product::where('gtin', $gtin)->firstOrFail();
        return view('admin.products.form', compact('product', 'categories', 'companies'));
    }

    public function update(Request $request, string $gtin)
    {
        $product = Product::where('gtin', $gtin)->firstOrFail();
        $data = $this->validateProduct($request, $product->id);

        if ($request->hasFile('image')) {
            if ($product->image_path && Storage::disk('public')->exists($product->image_path)) {
                Storage::disk('public')->delete($product->image_path);
            }
            // Attach new image path to $data
            $data['image_path'] = $request->file('image')->store('products', 'public');
        }

        $product->update($data);

        return redirect()->route('products.show', $product->gtin)
                         ->with(['success' => 'Product updated successfully.']);
    }

    public function hide(string $gtin)
    {
        $product = Product::where('gtin', $gtin)->firstOrFail();
        $product->update(['is_hidden' => true]);

        return back()->with(['success' => 'Product is hidden']);
    }

    public function unhide(string $gtin)
    {
        $product = Product::where('gtin', $gtin)->firstOrFail();

        // FIXED: Replaced comma with '=>'
        $product->update(['is_hidden' => false]);

        return back()->with(['success' => 'Product is unhidden']);
    }

    public function destroy(string $gtin)
    {
        $product = Product::where('gtin', $gtin)->firstOrFail();

        if ($product->is_hidden == false) {
            return back()->withErrors(['error' => 'Only hidden products can be deleted.']);
        }

        // Delete physical image when product is deleted
        if ($product->image_path && Storage::disk('public')->exists($product->image_path)) {
            Storage::disk('public')->delete($product->image_path);
        }

        $product->delete();
        return redirect()->route('products.index')->with(['success' => 'Product has been deleted.']);
    }

    private function validateProduct(Request $request, ?int $excludeId = null): array
    {
        return $request->validate([
            'gtin' => ['required', 'min:13', 'max:14', Rule::unique('products', 'gtin')->ignore($excludeId)],
            'name_en' => 'required|string',
            'name_fr' => 'required|string',
            'description_en' => 'required|string',
            'description_fr' => 'required|string',
            'brand' => 'required|string',
            'country_of_origin' => 'required|string',
            'category_id' => 'required|exists:categories,id',
            'company_id' => 'nullable|exists:companies,id',
            'gross_weight' => 'required|numeric|min:0',
            'net_weight' => 'required|numeric|min:0',
            'weight_unit' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);
    }

    public function uploadImage(Request $request, string $gtin)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $product = Product::where('gtin', $gtin)->firstOrFail();

        if ($product->image_path && Storage::disk('public')->exists($product->image_path)) {
            Storage::disk('public')->delete($product->image_path);
        }

        $path = $request->file('image')->store('products', 'public');
        $product->update(['image_path' => $path]);

        return back()->with('success', 'Image uploaded successfully.');
    }

    public function destroyImage(string $gtin)
    {
        $product = Product::where('gtin', $gtin)->firstOrFail();

        if ($product->image_path && Storage::disk('public')->exists($product->image_path)) {
            Storage::disk('public')->delete($product->image_path);
        }

        $product->update(['image_path' => null]);

        return back()->with('success', 'Image deleted successfully.');
    }
}