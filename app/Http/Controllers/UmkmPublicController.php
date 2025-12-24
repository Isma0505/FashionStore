<?php

namespace App\Http\Controllers;

use App\Models\Umkm;

class UmkmPublicController extends Controller
{
    public function show(Umkm $umkm)
    {
        $umkm->load('user');

        $products = $umkm->products()
            ->with(['images', 'categories'])
            ->latest()
            ->paginate(12);

        $stats = [
            'total_products' => $umkm->products()->count(),
            'total_categories' => $umkm->products()->with('categories')->get()->pluck('categories')->flatten()->unique('id')->count(),
        ];

        return view('umkm.public-profile', compact('umkm', 'products', 'stats'));
    }
}
