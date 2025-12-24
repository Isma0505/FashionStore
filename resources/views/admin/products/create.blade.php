@extends('layouts.admin')

@section('title', 'Tambah Produk')

@section('content')
    <div class="card" style="max-width: 800px;">
        <form method="POST" action="{{ route('admin.products.store') }}" enctype="multipart/form-data">
            @csrf

            <div class="form-group">
                <label class="form-label">UMKM *</label>
                <select name="umkm_id" class="form-input" required>
                    <option value="">Pilih UMKM</option>
                    @foreach($umkms as $umkm)
                        <option value="{{ $umkm->id }}" {{ old('umkm_id') == $umkm->id ? 'selected' : '' }}>
                            {{ $umkm->nama_usaha }}</option>
                    @endforeach
                </select>
                @error('umkm_id')<p style="color: var(--primary-red); font-size: 0.75rem; margin-top: 0.25rem;">
                {{ $message }}</p>@enderror
            </div>

            <div class="form-group">
                <label class="form-label">Nama Produk *</label>
                <input type="text" name="nama" class="form-input" value="{{ old('nama') }}" required>
                @error('nama')<p style="color: var(--primary-red); font-size: 0.75rem; margin-top: 0.25rem;">{{ $message }}
                </p>@enderror
            </div>

            <div class="form-group">
                <label class="form-label">Deskripsi</label>
                <textarea name="deskripsi" class="form-input">{{ old('deskripsi') }}</textarea>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                <div class="form-group">
                    <label class="form-label">Harga (Rp) *</label>
                    <input type="number" name="harga" class="form-input" value="{{ old('harga') }}" min="0" step="0.01"
                        required>
                    @error('harga')<p style="color: var(--primary-red); font-size: 0.75rem; margin-top: 0.25rem;">
                    {{ $message }}</p>@enderror
                </div>
                <div class="form-group">
                    <label class="form-label">Stok *</label>
                    <input type="number" name="stok" class="form-input" value="{{ old('stok', 0) }}" min="0" required>
                    @error('stok')<p style="color: var(--primary-red); font-size: 0.75rem; margin-top: 0.25rem;">
                    {{ $message }}</p>@enderror
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Kategori *</label>
                <div
                    style="display: flex; flex-wrap: wrap; gap: 1rem; padding: 1rem; background: var(--dark-bg); border-radius: 0.5rem;">
                    @foreach($categories as $category)
                        <label class="checkbox-wrapper">
                            <input type="checkbox" name="categories[]" value="{{ $category->id }}" {{ in_array($category->id, old('categories', [])) ? 'checked' : '' }}>
                            <span>{{ $category->nama }}</span>
                        </label>
                    @endforeach
                </div>
                @error('categories')<p style="color: var(--primary-red); font-size: 0.75rem; margin-top: 0.25rem;">
                {{ $message }}</p>@enderror
            </div>

            <div class="form-group">
                <label class="form-label">Foto Produk * (Min. 1 foto)</label>
                <input type="file" name="images[]" class="form-input" accept="image/*" multiple required>
                <p style="color: var(--text-muted); font-size: 0.75rem; margin-top: 0.25rem;">Maks. 2MB per foto. Format:
                    JPG, PNG, GIF, WebP. Foto pertama akan dijadikan foto utama.</p>
                @error('images')<p style="color: var(--primary-red); font-size: 0.75rem; margin-top: 0.25rem;">
                {{ $message }}</p>@enderror
                @error('images.*')<p style="color: var(--primary-red); font-size: 0.75rem; margin-top: 0.25rem;">
                {{ $message }}</p>@enderror
            </div>

            <div style="display: flex; gap: 1rem; margin-top: 2rem;">
                <button type="submit" class="btn btn-primary">Simpan Produk</button>
                <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
@endsection