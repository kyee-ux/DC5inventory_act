<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ProductController extends Controller
{
    public function index()
    {
        return Inertia::render('Products/Index', [
            'products' => Product::with('supplier', 'inventory')->get()
        ]);
    }

    public function create()
    {
        return Inertia::render('Products/Create', [
            'suppliers' => Supplier::all()
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string',
            'price' => 'required|numeric|min:0',
            'supplier_id' => 'required|exists:suppliers,id',
            'stock' => 'nullable|integer|min:0'
        ]);

        $stock = (int)($validated['stock'] ?? 0);
        unset($validated['stock']);

        $product = Product::create($validated);
        
        // Use updateOrCreate to avoid duplicate key errors
        $product->inventory()->updateOrCreate(
            ['product_id' => $product->id],
            [
                'quantity' => $stock,
                'location' => 'Warehouse'
            ]
        );

        return redirect()->route('products.index');
    }

    public function edit(Product $product)
    {
        return Inertia::render('Products/Edit', [
            'product' => $product->load(['supplier', 'inventory']),
            'suppliers' => Supplier::all()
        ]);
    }

    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'name' => 'required|string',
            'price' => 'required|numeric|min:0',
            'supplier_id' => 'required|exists:suppliers,id',
            'stock' => 'nullable|integer|min:0'
        ]);

        $stock = (int)($validated['stock'] ?? 0);
        unset($validated['stock']);

        // Keep the location if inventory exists
        $currentLocation = $product->inventory?->location ?? 'Warehouse';

        $product->update($validated);

        // Update or create inventory
        $product->inventory()->updateOrCreate(
            ['product_id' => $product->id],
            [
                'quantity' => $stock,
                'location' => $currentLocation
            ]
        );

        return redirect()->route('products.index');
    }

    public function destroy(Product $product)
    {
        $product->delete();
        return back();
    }
}