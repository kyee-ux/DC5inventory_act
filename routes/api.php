<?php

use Illuminate\Support\Facades\Route;
use App\Models\Product;

// Public API
Route::get('/products', function () {
    return Product::with(['supplier', 'inventory'])->get();
});

// Single product
Route::get('/products/{id}', function ($id) {
    return Product::with(['supplier', 'inventory'])->findOrFail($id);
});