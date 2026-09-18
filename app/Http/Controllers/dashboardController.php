<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Company;
use App\Models\Product;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function dashboard(Request $request)
    {
        // Fetch non-hidden products where company is null OR company is active
        $query = Product::where('is_hidden', false)
            ->where(function ($q) {
                $q->whereNull('company_id')
                  ->orWhereHas('company', function ($companyQuery) {
                      $companyQuery->where('is_active', true);
                  });
            })
            ->with(['category', 'company']);

        // Category Filter
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        // Company Filter
        if ($request->filled('company_id')) {
            if ($request->company_id === 'none') {
                $query->whereNull('company_id');
            } else {
                $query->where('company_id', $request->company_id);
            }
        }

        $products = $query->orderBy('name_en')->get();
        $categories = Category::orderBy('name')->get();
        $companies = Company::active()->orderBy('name')->get();

        return view('dashboard', compact('products', 'categories', 'companies'));
    }
}