<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class gtinController extends Controller
{
    public function index()
    {
        return view('gtin');
    }

    public function verify(Request $request)
    {
        $request->validate([
            'gtins' => 'required|string',
        ]);

        // Convert input textarea string into an array of trimmed GTINs
        $inputGtins = array_filter(
            array_map('trim', explode("\n", $request->input('gtins')))
        );

        // Fetch valid GTINs from database (exists and is_hidden is false)
        $validGtins = Product::whereIn('gtin', $inputGtins)
            ->where('is_hidden', false)
            ->pluck('gtin')
            ->toArray();

        $results = [];
        $allValid = true;

        foreach ($inputGtins as $gtin) {
            $isValid = in_array($gtin, $validGtins);
            $results[] = [
                'gtin' => $gtin,
                'is_valid' => $isValid,
            ];

            if (!$isValid) {
                $allValid = false;
            }
        }

        return view('gtin', [
            'results' => $results,
            'allValid' => $allValid && count($results) > 0,
            'previousInput' => $request->input('gtins'),
        ]);
    }
}
