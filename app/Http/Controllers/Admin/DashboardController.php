<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\Umkm;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_umkm' => Umkm::count(),
            'total_products' => Product::count(),
            'total_categories' => Category::count(),
            'total_users' => User::where('role', 'umkm_owner')->count(),
        ];

        // Data untuk chart - Produk per Kategori
        $categoryData = Category::withCount('products')
            ->orderBy('products_count', 'desc')
            ->take(5)
            ->get();

        // Data untuk chart - UMKM dengan produk terbanyak
        $umkmData = Umkm::withCount('products')
            ->orderBy('products_count', 'desc')
            ->take(5)
            ->get();

        // Produk terbaru
        $latestProducts = Product::with(['umkm', 'images'])
            ->latest()
            ->take(5)
            ->get();

        // UMKM terbaru
        $latestUmkm = Umkm::with('user')
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'stats',
            'categoryData',
            'umkmData',
            'latestProducts',
            'latestUmkm'
        ));
    }
}
