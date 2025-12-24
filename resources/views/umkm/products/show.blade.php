@extends('layouts.umkm')

@section('title', 'Detail Produk')

@section('content')
    <a href="{{ route('umkm.products.index') }}" class="btn btn-secondary" style="margin-bottom: 1.5rem;">← Kembali</a>

    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
        <div class="card">
            <h3 style="font-weight: 600; margin-bottom: 1rem;">Foto Produk</h3>
            <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 1rem;">
                @foreach($product->images as $image)
                    <img src="{{ asset('storage/' . $image->image_path) }}"
                        style="width: 100%; height: 150px; object-fit: cover; border-radius: 0.5rem;">
                @endforeach
            </div>
        </div>
        <div class="card">
            <h2 style="font-size: 1.5rem; font-weight: 700;">{{ $product->nama }}</h2>
            <p style="color: var(--primary-red); font-size: 1.5rem; font-weight: 700; margin: 1rem 0;">
                {{ $product->formatted_harga }}</p>
            <p style="margin-bottom: 1rem;">Stok: {{ $product->stok }}</p>
            <div style="display: flex; flex-wrap: wrap; gap: 0.5rem; margin-bottom: 1rem;">
                @foreach($product->categories as $cat)
                    <span class="badge badge-primary">{{ $cat->nama }}</span>
                @endforeach
            </div>
            @if($product->deskripsi)
                <p>{{ $product->deskripsi }}</p>
            @endif
            <a href="{{ route('umkm.products.edit', $product) }}" class="btn btn-primary" style="margin-top: 1.5rem;">Edit
                Produk</a>
        </div>
    </div>
@endsection