@extends('layouts.umkm')

@section('title', 'Produk Saya')

@section('content')
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
        <form method="GET" style="display: flex; gap: 1rem;">
            <input type="text" name="search" class="form-input" placeholder="Cari produk..." value="{{ request('search') }}"
                style="width: 250px;">
            <select name="category_id" class="form-input" style="width: 180px;">
                <option value="">Semua Kategori</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                        {{ $category->nama }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn btn-secondary">Filter</button>
        </form>
        <a href="{{ route('umkm.products.create') }}" class="btn btn-primary">+ Tambah Produk</a>
    </div>

    <div class="card">
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Produk</th>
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
                                    <span style="font-weight: 500; color: var(--text-primary);">{{ $product->nama }}</span>
                                </div>
                            </td>
                            <td>
                                @foreach($product->categories->take(2) as $cat)
                                    <span class="badge badge-primary">{{ $cat->nama }}</span>
                                @endforeach
                            </td>
                            <td style="color: var(--primary-red); font-weight: 600;">{{ $product->formatted_harga }}</td>
                            <td>{{ $product->stok }}</td>
                            <td>
                                <div style="display: flex; gap: 0.5rem;">
                                    <a href="{{ route('umkm.products.edit', $product) }}" class="btn btn-secondary"
                                        style="padding: 0.5rem;">Edit</a>
                                    <form method="POST" action="{{ route('umkm.products.destroy', $product) }}"
                                        onsubmit="return confirm('Yakin ingin menghapus produk ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger" style="padding: 0.5rem;">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" style="text-align: center; padding: 3rem; color: var(--text-muted);">Belum ada
                                produk</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="pagination">{{ $products->appends(request()->query())->links() }}</div>
    </div>
@endsection