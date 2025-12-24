@extends('layouts.umkm')

@section('title', 'Dashboard')

@section('content')
    <!-- Stats -->
    <div
        style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1.5rem; margin-bottom: 2rem;">
        <div class="card stat-card">
            <p style="color: var(--text-muted); font-size: 0.875rem; margin-bottom: 0.5rem;">Total Produk</p>
            <div class="stat-value">{{ $stats['total_products'] }}</div>
        </div>
        <div class="card stat-card">
            <p style="color: var(--text-muted); font-size: 0.875rem; margin-bottom: 0.5rem;">Total Stok</p>
            <div class="stat-value">{{ $stats['total_stock'] }}</div>
        </div>
        <div class="card stat-card">
            <p style="color: var(--text-muted); font-size: 0.875rem; margin-bottom: 0.5rem;">Kategori</p>
            <div class="stat-value">{{ $stats['total_categories'] }}</div>
        </div>
    </div>

    <!-- UMKM Info -->
    <div class="card" style="margin-bottom: 2rem;">
        <div style="display: flex; align-items: center; gap: 1.5rem;">
            @if($umkm->logo)
                <img src="{{ asset('storage/' . $umkm->logo) }}"
                    style="width: 80px; height: 80px; object-fit: cover; border-radius: 1rem;">
            @else
                <div
                    style="width: 80px; height: 80px; background: linear-gradient(135deg, var(--primary-red) 0%, var(--primary-red-dark) 100%); border-radius: 1rem; display: flex; align-items: center; justify-content: center; color: white; font-size: 2rem; font-weight: 600;">
                    {{ substr($umkm->nama_usaha, 0, 1) }}
                </div>
            @endif
            <div>
                <h2 style="font-size: 1.5rem; font-weight: 700;">{{ $umkm->nama_usaha }}</h2>
                <p style="color: var(--text-muted);">{{ $umkm->alamat }}</p>
                <p style="color: var(--text-secondary);">{{ $umkm->kontak }}</p>
            </div>
            <a href="{{ route('umkm.profile.edit') }}" class="btn btn-secondary" style="margin-left: auto;">Edit Profil</a>
        </div>
    </div>

    <!-- Latest Products -->
    <div class="card">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
            <h3 style="font-weight: 600;">Produk Terbaru</h3>
            <a href="{{ route('umkm.products.create') }}" class="btn btn-primary">+ Tambah Produk</a>
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 1rem;">
            @forelse($latestProducts as $product)
                <div style="background: var(--dark-bg); border-radius: 0.75rem; overflow: hidden;">
                    @if($product->images->first())
                        <img src="{{ asset('storage/' . $product->images->first()->image_path) }}"
                            style="width: 100%; height: 150px; object-fit: cover;">
                    @else
                        <div style="width: 100%; height: 150px; background: var(--dark-border);"></div>
                    @endif
                    <div style="padding: 1rem;">
                        <h4 style="font-weight: 600; margin-bottom: 0.25rem;">{{ $product->nama }}</h4>
                        <p style="color: var(--primary-red); font-weight: 600;">{{ $product->formatted_harga }}</p>
                        <p style="font-size: 0.75rem; color: var(--text-muted);">Stok: {{ $product->stok }}</p>
                    </div>
                </div>
            @empty
                <p style="color: var(--text-muted); grid-column: 1 / -1; text-align: center; padding: 3rem;">Belum ada produk.
                    <a href="{{ route('umkm.products.create') }}" style="color: var(--primary-red);">Tambah produk sekarang
                        →</a></p>
            @endforelse
        </div>
    </div>
@endsection