@extends('layouts.admin')

@section('title', 'Data Produk')

@section('content')
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
        <form method="GET" style="display: flex; gap: 1rem; flex-wrap: wrap;">
            <input type="text" name="search" class="form-input" placeholder="Cari produk..." value="{{ request('search') }}"
                style="width: 200px;">
            <select name="umkm_id" class="form-input" style="width: 180px;">
                <option value="">Semua UMKM</option>
                @foreach($umkms as $umkm)
                    <option value="{{ $umkm->id }}" {{ request('umkm_id') == $umkm->id ? 'selected' : '' }}>
                        {{ $umkm->nama_usaha }}</option>
                @endforeach
            </select>
            <select name="category_id" class="form-input" style="width: 180px;">
                <option value="">Semua Kategori</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                        {{ $category->nama }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn btn-secondary">Filter</button>
        </form>
        <a href="{{ route('admin.products.create') }}" class="btn btn-primary">
            <svg style="width: 20px; height: 20px; margin-right: 0.5rem;" fill="none" stroke="currentColor"
                viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
            </svg>
            Tambah Produk
        </a>
    </div>

    <div class="card">
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Produk</th>
                        <th>UMKM</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($products as $product)
                        <tr>
                            <td>
                                <div style="display: flex; align-items: center; gap: 1rem;">
                                    @if($product->images->first())
                                        <img src="{{ asset('storage/' . $product->images->first()->image_path) }}"
                                            style="width: 48px; height: 48px; object-fit: cover; border-radius: 0.5rem;">
                                    @else
                                        <div
                                            style="width: 48px; height: 48px; background: var(--dark-border); border-radius: 0.5rem;">
                                        </div>
                                    @endif
                                    <div>
                                        <p style="font-weight: 500; color: var(--text-primary);">{{ $product->nama }}</p>
                                        <p style="font-size: 0.75rem; color: var(--text-muted);">
                                            {{ Str::limit($product->deskripsi, 30) }}</p>
                                    </div>
                                </div>
                            </td>
                            <td>{{ $product->umkm->nama_usaha }}</td>
                            <td>
                                <div style="display: flex; gap: 0.25rem; flex-wrap: wrap;">
                                    @foreach($product->categories->take(2) as $cat)
                                        <span class="badge badge-primary">{{ $cat->nama }}</span>
                                    @endforeach
                                    @if($product->categories->count() > 2)
                                        <span class="badge badge-secondary">+{{ $product->categories->count() - 2 }}</span>
                                    @endif
                                </div>
                            </td>
                            <td style="color: var(--primary-red); font-weight: 600;">{{ $product->formatted_harga }}</td>
                            <td>{{ $product->stok }}</td>
                            <td>
                                <div style="display: flex; gap: 0.5rem;">
                                    <a href="{{ route('admin.products.show', $product) }}" class="btn btn-secondary"
                                        style="padding: 0.5rem;">
                                        <svg style="width: 16px; height: 16px;" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z">
                                            </path>
                                        </svg>
                                    </a>
                                    <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-secondary"
                                        style="padding: 0.5rem;">
                                        <svg style="width: 16px; height: 16px;" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z">
                                            </path>
                                        </svg>
                                    </a>
                                    <form method="POST" action="{{ route('admin.products.destroy', $product) }}"
                                        onsubmit="return confirm('Yakin ingin menghapus produk ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger" style="padding: 0.5rem;">
                                            <svg style="width: 16px; height: 16px;" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                                                </path>
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="text-align: center; padding: 3rem; color: var(--text-muted);">Belum ada
                                produk</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="pagination">{{ $products->appends(request()->query())->links() }}</div>
    </div>
@endsection