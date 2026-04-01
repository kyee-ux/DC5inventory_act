<?php

namespace App\Http\Controllers;

use App\Models\Inventory;
use App\Models\Product;
use Illuminate\Http\Request;
use Inertia\Inertia;

class InventoryController extends Controller
{
    public function index()
    {
        return Inertia::render('Inventories/Index', [
            'inventories' => Inventory::with('product')->get()
        ]);
    }

    public function create()
    {
        return Inertia::render('Inventories/Create', [
            'products' => Product::all()
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:0',
            'location' => 'required|string'
        ]);

        // Use updateOrCreate to handle existing inventories
        Inventory::updateOrCreate(
            ['product_id' => $validated['product_id']],
            [
                'quantity' => $validated['quantity'],
                'location' => $validated['location']
            ]
        );

        return redirect()->route('inventories.index');
    }

    public function edit(Inventory $inventory)
    {
        return Inertia::render('Inventories/Edit', [
            'inventory' => $inventory,
            'products' => Product::all()
        ]);
    }

    public function update(Request $request, Inventory $inventory)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:0',
            'location' => 'required|string'
        ]);

        $inventory->update($validated);
        return redirect()->route('inventories.index');
    }

    public function destroy(Inventory $inventory)
    {
        $inventory->delete();
        return back();
    }
}
