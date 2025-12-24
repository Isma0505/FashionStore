<?php

namespace App\Http\Controllers\Umkm;

use App\Http\Controllers\Controller;
use App\Models\Product;

class DashboardController extends Controller
{
    public function index()
    {
        $umkm = auth()->user()->umkm;

        if (!$umkm) {
            return redirect()->route('umkm.profile.create')
                ->with('warning', 'Silakan lengkapi profil UMKM Anda terlebih dahulu.');
        }

        $stats = [
            'total_products' => $umkm->products()->count(),
            'total_stock' => $umkm->products()->sum('stok'),
            'total_categories' => $umkm->products()
                ->with('categories')
                ->get()
                ->pluck('categories')
                ->flatten()
                ->unique('id')
                ->count(),
        ];

        $latestProducts = $umkm->products()
            ->with(['images', 'categories'])
            ->latest()
            ->take(5)
            ->get();

        return view('umkm.dashboard', compact('umkm', 'stats', 'latestProducts'));
    }
}
