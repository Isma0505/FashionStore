<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Umkm;

class HomeController extends Controller
{
    public function index()
    {
        $featuredProducts = Product::with(['umkm', 'categories', 'images'])
            ->latest()
            ->take(8)
            ->get();

        $categories = Category::withCount('products')
            ->orderBy('products_count', 'desc')
            ->take(6)
            ->get();

        $umkms = Umkm::withCount('products')
            ->orderBy('products_count', 'desc')
            ->take(4)
            ->get();

        $stats = [
            'total_umkm' => Umkm::count(),
            'total_products' => Product::count(),
            'total_categories' => Category::count(),
        ];

        return view('home', compact('featuredProducts', 'categories', 'umkms', 'stats'));
    }
}
