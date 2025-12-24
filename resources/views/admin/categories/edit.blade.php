@extends('layouts.admin')

@section('title', 'Edit Kategori')

@section('content')
    <div class="card" style="max-width: 600px;">
        <form method="POST" action="{{ route('admin.categories.update', $category) }}">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label class="form-label">Nama Kategori *</label>
                <input type="text" name="nama" class="form-input" value="{{ old('nama', $category->nama) }}" required>
                @error('nama')<p style="color: var(--primary-red); font-size: 0.75rem; margin-top: 0.25rem;">{{ $message }}
                </p>@enderror
            </div>

            <div class="form-group">
                <label class="form-label">Deskripsi</label>
                <textarea name="deskripsi" class="form-input">{{ old('deskripsi', $category->deskripsi) }}</textarea>
            </div>

            <div style="display: flex; gap: 1rem; margin-top: 2rem;">
                <button type="submit" class="btn btn-primary">Update Kategori</button>
                <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
@endsection