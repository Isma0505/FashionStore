@extends('layouts.admin')

@section('title', 'Detail UMKM')

@section('content')
    <div style="display: flex; gap: 1rem; margin-bottom: 1.5rem;">
        <a href="{{ route('admin.umkm.index') }}" class="btn btn-secondary">← Kembali</a>
        <a href="{{ route('admin.umkm.edit', $umkm) }}" class="btn btn-primary">Edit UMKM</a>
    </div>

    <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 1.5rem;">
        <div class="card">
            <div style="text-align: center; margin-bottom: 1.5rem;">
                @if($umkm->logo)
                    <img src="{{ asset('storage/' . $umkm->logo) }}"
                        style="width: 120px; height: 120px; object-fit: cover; border-radius: 1rem; margin: 0 auto;">
                @else
                    <div
                        style="width: 120px; height: 120px; background: linear-gradient(135deg, var(--primary-red) 0%, var(--primary-red-dark) 100%); border-radius: 1rem; display: flex; align-items: center; justify-content: center; color: white; font-size: 3rem; font-weight: 600; margin: 0 auto;">
                        {{ substr($umkm->nama_usaha, 0, 1) }}
                    </div>
                @endif
            </div>

            <h2 style="text-align: center; font-weight: 700; margin-bottom: 0.5rem;">{{ $umkm->nama_usaha }}</h2>
            <p style="text-align: center; color: var(--text-muted); margin-bottom: 1.5rem;">{{ $umkm->products->count() }}
                Produk</p>

            <div style="border-top: 1px solid var(--dark-border); padding-top: 1.5rem;">
                <div style="margin-bottom: 1rem;">
                    <p style="color: var(--text-muted); font-size: 0.75rem; text-transform: uppercase;">Pemilik</p>
                    <p style="font-weight: 500;">{{ $umkm->user->name }}</p>
                </div>
                <div style="margin-bottom: 1rem;">
                    <p style="color: var(--text-muted); font-size: 0.75rem; text-transform: uppercase;">Email</p>
                    <p>{{ $umkm->user->email }}</p>
                </div>
                <div style="margin-bottom: 1rem;">
                    <p style="color: var(--text-muted); font-size: 0.75rem; text-transform: uppercase;">Kontak</p>
                    <p>{{ $umkm->kontak }}</p>
                </div>
                <div style="margin-bottom: 1rem;">
                    <p style="color: var(--text-muted); font-size: 0.75rem; text-transform: uppercase;">Alamat</p>
                    <p>{{ $umkm->alamat }}</p>
                </div>
                @if($umkm->deskripsi)
                    <div>
                        <p style="color: var(--text-muted); font-size: 0.75rem; text-transform: uppercase;">Deskripsi</p>
                        <p>{{ $umkm->deskripsi }}</p>
                    </div>
                @endif
            </div>
        </div>

        <div class="card">
            <h3 style="font-weight: 600; margin-bottom: 1.5rem;">Produk UMKM</h3>

            <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 1rem;">
                @forelse($umkm->products as $product)
                    <div style="background: var(--dark-bg); border-radius: 0.75rem; overflow: hidden;">
                        @if($product->images->first())
                            <img src="{{ asset('storage/' . $product->images->first()->image_path) }}"
                                style="width: 100%; height: 150px; object-fit: cover;">
                        @else
                            <div
                                style="width: 100%; height: 150px; background: var(--dark-border); display: flex; align-items: center; justify-content: center;">
                                <svg style="width: 48px; height: 48px; color: var(--text-muted);" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z">
                                    </path>
                                </svg>
                            </div>
                        @endif
                        <div style="padding: 1rem;">
                            <h4 style="font-weight: 600; margin-bottom: 0.25rem;">{{ $product->nama }}</h4>
                            <p style="color: var(--primary-red); font-weight: 600;">{{ $product->formatted_harga }}</p>
                            <div style="display: flex; gap: 0.25rem; flex-wrap: wrap; margin-top: 0.5rem;">
                                @foreach($product->categories as $category)
                                    <span class="badge badge-primary" style="font-size: 0.625rem;">{{ $category->nama }}</span>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @empty
                    <p style="color: var(--text-muted); grid-column: 1 / -1; text-align: center; padding: 3rem;">Belum ada
                        produk</p>
                @endforelse
            </div>
        </div>
    </div>
@endsection