<?php

namespace App\Http\Controllers;

use App\Models\Product;

class ProductDetailController extends Controller
{
    public function show(Product $product)
    {
        $product->load(['umkm', 'categories', 'images']);

        // Get related products from same UMKM or category
        $relatedProducts = Product::with(['images', 'categories'])
            ->where('id', '!=', $product->id)
            ->where(function ($query) use ($product) {
                $query->where('umkm_id', $product->umkm_id)
                    ->orWhereHas('categories', function ($q) use ($product) {
                        $q->whereIn('categories.id', $product->categories->pluck('id'));
                    });
            })
            ->take(4)
            ->get();

        return view('products.show', compact('product', 'relatedProducts'));
    }
}
