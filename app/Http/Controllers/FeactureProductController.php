<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Feature;   // ✔ Correct model name
use App\Models\Product;   // ✔ Import Product model

class FeactureProductController extends Controller
{
    public function index()
    {
        $features = Feature::with('products')->get();
        return view('backend.features.index', compact('features'));
    }

    public function add()
    {
        $products = Product::all();
        return view('backend.features.add', compact('products'));
    }
 public function edit()
    {
        $features = Feature::with('products')->get();
        return view('backend.features.edit', compact('features'));
    }

    
    public function store(Request $request)
    {
      
        $validated = $request->validate([
            'name' => 'required|string|unique:feactures,name',
            'products' => 'nullable|array',
            'products.*' => 'exists:products,id',
        ]);

        $feature = Feature::create(['name' => $validated['name']]);

        if (isset($validated['products'])) {
            $feature->products()->sync($validated['products']);
        }

        return redirect()->route('features.index')->with('success', 'Feature created.');
    }
    
    public function destroy(Feature $feature)
{
    $feature->delete();

    return redirect()->route('features.index')->with('success', 'Feature deleted.');
}

}
