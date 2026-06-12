<?php

namespace App\Http\Controllers;

use App\Models\Product;

class CategoryController extends Controller
{
    public function index()
{
    // Load products with their vendor store (store)
    $products = Product::with('store')->get();

    // Filter out products without a store, then group by store_type
    $grouped = $products->filter(fn($product) => $product->store !== null)
                        ->groupBy(fn($product) => $product->store->store_type);

    return view('categories', ['products' => $grouped]);
}

}
