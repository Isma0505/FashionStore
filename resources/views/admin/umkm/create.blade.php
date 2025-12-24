@extends('layouts.admin')

@section('title', 'Tambah UMKM')

@section('content')
    <div class="card" style="max-width: 800px;">
        <form method="POST" action="{{ route('admin.umkm.store') }}" enctype="multipart/form-data">
            @csrf

            <h3
                style="font-weight: 600; margin-bottom: 1.5rem; padding-bottom: 1rem; border-bottom: 1px solid var(--dark-border);">
                Data Pemilik</h3>

            <div class="form-group">
                <label class="form-label">Nama Pemilik *</label>
                <input type="text" name="name" class="form-input" value="{{ old('name') }}" required>
                @error('name')<p style="color: var(--primary-red); font-size: 0.75rem; margin-top: 0.25rem;">{{ $message }}
                </p>@enderror
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                <div class="form-group">
                    <label class="form-label">Email Login *</label>
                    <input type="email" name="email" class="form-input" value="{{ old('email') }}" required>
                    @error('email')<p style="color: var(--primary-red); font-size: 0.75rem; margin-top: 0.25rem;">
                    {{ $message }}</p>@enderror
                </div>
                <div class="form-group">
                    <label class="form-label">Password *</label>
                    <input type="password" name="password" class="form-input" required>
                    @error('password')<p style="color: var(--primary-red); font-size: 0.75rem; margin-top: 0.25rem;">
                    {{ $message }}</p>@enderror
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Konfirmasi Password *</label>
                <input type="password" name="password_confirmation" class="form-input" required>
            </div>

            <h3
                style="font-weight: 600; margin: 2rem 0 1.5rem; padding-bottom: 1rem; border-bottom: 1px solid var(--dark-border);">
                Data UMKM</h3>

            <div class="form-group">
                <label class="form-label">Nama Usaha *</label>
                <input type="text" name="nama_usaha" class="form-input" value="{{ old('nama_usaha') }}" required>
                @error('nama_usaha')<p style="color: var(--primary-red); font-size: 0.75rem; margin-top: 0.25rem;">
                {{ $message }}</p>@enderror
            </div>

            <div class="form-group">
                <label class="form-label">Alamat *</label>
                <textarea name="alamat" class="form-input" required>{{ old('alamat') }}</textarea>
                @error('alamat')<p style="color: var(--primary-red); font-size: 0.75rem; margin-top: 0.25rem;">
                {{ $message }}</p>@enderror
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                <div class="form-group">
                    <label class="form-label">No. Kontak (Telepon/WA) *</label>
                    <input type="text" name="kontak" class="form-input" value="{{ old('kontak') }}" required>
                    @error('kontak')<p style="color: var(--primary-red); font-size: 0.75rem; margin-top: 0.25rem;">
                    {{ $message }}</p>@enderror
                </div>
                <div class="form-group">
                    <label class="form-label">Email Usaha</label>
                    <input type="email" name="email_usaha" class="form-input" value="{{ old('email_usaha') }}">
                    @error('email_usaha')<p style="color: var(--primary-red); font-size: 0.75rem; margin-top: 0.25rem;">
                    {{ $message }}</p>@enderror
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Deskripsi Usaha</label>
                <textarea name="deskripsi" class="form-input">{{ old('deskripsi') }}</textarea>
            </div>

            <div class="form-group">
                <label class="form-label">Logo UMKM</label>
                <input type="file" name="logo" class="form-input" accept="image/*">
                <p style="color: var(--text-muted); font-size: 0.75rem; margin-top: 0.25rem;">Maks. 2MB. Format: JPG, PNG,
                    GIF, WebP</p>
                @error('logo')<p style="color: var(--primary-red); font-size: 0.75rem; margin-top: 0.25rem;">{{ $message }}
                </p>@enderror
            </div>

            <div style="display: flex; gap: 1rem; margin-top: 2rem;">
                <button type="submit" class="btn btn-primary">Simpan UMKM</button>
                <a href="{{ route('admin.umkm.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
@endsection