@extends('layouts.admin')

@section('title', 'Edit Produk')

@section('content')
    <div class="card" style="max-width: 800px;">
        <form method="POST" action="{{ route('admin.products.update', $product) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label class="form-label">UMKM *</label>
                <select name="umkm_id" class="form-input" required>
                    @foreach($umkms as $umkm)
                        <option value="{{ $umkm->id }}" {{ old('umkm_id', $product->umkm_id) == $umkm->id ? 'selected' : '' }}>
                            {{ $umkm->nama_usaha }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label class="form-label">Nama Produk *</label>
                <input type="text" name="nama" class="form-input" value="{{ old('nama', $product->nama) }}" required>
            </div>

            <div class="form-group">
                <label class="form-label">Deskripsi</label>
                <textarea name="deskripsi" class="form-input">{{ old('deskripsi', $product->deskripsi) }}</textarea>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                <div class="form-group">
                    <label class="form-label">Harga (Rp) *</label>
                    <input type="number" name="harga" class="form-input" value="{{ old('harga', $product->harga) }}" min="0"
                        step="0.01" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Stok *</label>
                    <input type="number" name="stok" class="form-input" value="{{ old('stok', $product->stok) }}" min="0"
                        required>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Kategori *</label>
                <div
                    style="display: flex; flex-wrap: wrap; gap: 1rem; padding: 1rem; background: var(--dark-bg); border-radius: 0.5rem;">
                    @foreach($categories as $category)
                        <label class="checkbox-wrapper">
                            <input type="checkbox" name="categories[]" value="{{ $category->id }}" {{ in_array($category->id, old('categories', $product->categories->pluck('id')->toArray())) ? 'checked' : '' }}>
                            <span>{{ $category->nama }}</span>
                        </label>
                    @endforeach
                </div>
            </div>

            @if($product->images->count() > 0)
                <div class="form-group">
                    <label class="form-label">Foto Saat Ini</label>
                    <div style="display: flex; flex-wrap: wrap; gap: 1rem;">
                        @foreach($product->images as $image)
                            <div style="position: relative;">
                                <img src="{{ asset('storage/' . $image->image_path) }}" class="image-preview">
                                <label
                                    style="display: flex; align-items: center; gap: 0.25rem; margin-top: 0.5rem; font-size: 0.75rem;">
                                    <input type="radio" name="primary_image" value="{{ $image->id }}" {{ $image->is_primary ? 'checked' : '' }}>
                                    Utama
                                </label>
                                <label
                                    style="display: flex; align-items: center; gap: 0.25rem; font-size: 0.75rem; color: var(--primary-red);">
                                    <input type="checkbox" name="delete_images[]" value="{{ $image->id }}">
                                    Hapus
                                </label>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <div class="form-group">
                <label class="form-label">Tambah Foto Baru</label>
                <input type="file" name="images[]" class="form-input" accept="image/*" multiple>
                <p style="color: var(--text-muted); font-size: 0.75rem; margin-top: 0.25rem;">Maks. 2MB per foto</p>
            </div>

            <div style="display: flex; gap: 1rem; margin-top: 2rem;">
                <button type="submit" class="btn btn-primary">Update Produk</button>
                <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
@endsection