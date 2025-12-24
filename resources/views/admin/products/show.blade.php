@extends('layouts.admin')

@section('title', 'Detail Produk')

@section('content')
    <div style="display: flex; gap: 1rem; margin-bottom: 1.5rem;">
        <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">← Kembali</a>
        <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-primary">Edit Produk</a>
    </div>

    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
        <div class="card">
            <h3 style="font-weight: 600; margin-bottom: 1.5rem;">Foto Produk</h3>
            <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(150px, 1fr)); gap: 1rem;">
                @forelse($product->images as $image)
                    <div style="position: relative;">
                        <img src="{{ asset('storage/' . $image->image_path) }}"
                            style="width: 100%; height: 150px; object-fit: cover; border-radius: 0.5rem;">
                        @if($image->is_primary)
                            <span class="badge badge-primary" style="position: absolute; top: 0.5rem; left: 0.5rem;">Utama</span>
                        @endif
                    </div>
                @empty
                    <p style="color: var(--text-muted);">Tidak ada foto</p>
                @endforelse
            </div>
        </div>

        <div class="card">
            <h3 style="font-weight: 600; margin-bottom: 1.5rem;">Informasi Produk</h3>

            <div style="margin-bottom: 1.5rem;">
                <h2 style="font-size: 1.5rem; font-weight: 700;">{{ $product->nama }}</h2>
                <p style="color: var(--primary-red); font-size: 1.5rem; font-weight: 700; margin-top: 0.5rem;">
                    {{ $product->formatted_harga }}</p>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1.5rem;">
                <div style="padding: 1rem; background: var(--dark-bg); border-radius: 0.5rem;">
                    <p style="color: var(--text-muted); font-size: 0.75rem;">Stok</p>
                    <p style="font-size: 1.25rem; font-weight: 600;">{{ $product->stok }}</p>
                </div>
                <div style="padding: 1rem; background: var(--dark-bg); border-radius: 0.5rem;">
                    <p style="color: var(--text-muted); font-size: 0.75rem;">UMKM</p>
                    <p style="font-weight: 500;">{{ $product->umkm->nama_usaha }}</p>
                </div>
            </div>

            <div style="margin-bottom: 1.5rem;">
                <p style="color: var(--text-muted); font-size: 0.75rem; margin-bottom: 0.5rem;">Kategori</p>
                <div style="display: flex; flex-wrap: wrap; gap: 0.5rem;">
                    @foreach($product->categories as $category)
                        <span class="badge badge-primary">{{ $category->nama }}</span>
                    @endforeach
                </div>
            </div>

            @if($product->deskripsi)
                <div>
                    <p style="color: var(--text-muted); font-size: 0.75rem; margin-bottom: 0.5rem;">Deskripsi</p>
                    <p>{{ $product->deskripsi }}</p>
                </div>
            @endif
        </div>
    </div>
@endsection