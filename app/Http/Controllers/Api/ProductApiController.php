<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class ProductApiController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with(['category', 'company']);

        // Filter out hidden products if column exists
        if (Schema::hasColumn('products', 'is_hidden')) {
            $query->where('is_hidden', false);
        }

        // Apply keyword filter on name or description
        if ($request->filled('query')) {
            $keyword = $request->input('query');
            $query->where(function ($q) use ($keyword) {
                $q->where('name_en', 'LIKE', "%{$keyword}%")
                  ->orWhere('name_fr', 'LIKE', "%{$keyword}%")
                  ->orWhere('description_en', 'LIKE', "%{$keyword}%")
                  ->orWhere('description_fr', 'LIKE', "%{$keyword}%");
            });
        }

        // Paginate raw query results (15 per page)
        $paginator = $query->paginate(15);

        // Transform pagination items through model's toApiArray() method
        $paginator->getCollection()->transform(function ($product) {
            return $product->toApiArray();
        });

        return response()->json($paginator, 200);
    }

    /**
     * GET /products/{gtin}.json
     * Single product lookup by GTIN.
     */
    public function show($gtin)
    {
        $query = Product::with(['category', 'company'])->where('gtin', $gtin);

        // Filter out hidden products if column exists
        if (Schema::hasColumn('products', 'is_hidden')) {
            $query->where('is_hidden', false);
        }

        $product = $query->first();

        // Return 404 if product does not exist or is hidden
        if (!$product) {
            abort(404);
        }

        return response()->json($product->toApiArray(), 200);
    }
}
