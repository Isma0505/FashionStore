@extends('layouts.umkm')

@section('title', 'Buat Profil UMKM')

@section('content')
    <div class="card" style="max-width: 800px;">
        <h2 style="font-weight: 700; margin-bottom: 0.5rem;">Selamat Datang!</h2>
        <p style="color: var(--text-muted); margin-bottom: 2rem;">Lengkapi profil UMKM Anda untuk mulai menambahkan produk
        </p>

        <form method="POST" action="{{ route('umkm.profile.store') }}" enctype="multipart/form-data">
            @csrf

            <div class="form-group">
                <label class="form-label">Nama Usaha *</label>
                <input type="text" name="nama_usaha" class="form-input" value="{{ old('nama_usaha') }}" required>
                @error('nama_usaha')<p style="color: var(--primary-red); font-size: 0.75rem; margin-top: 0.25rem;">
                {{ $message }}</p>@enderror
            </div>

            <div class="form-group">
                <label class="form-label">Alamat *</label>
                <textarea name="alamat" class="form-input" required>{{ old('alamat') }}</textarea>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                <div class="form-group">
                    <label class="form-label">No. Kontak *</label>
                    <input type="text" name="kontak" class="form-input" value="{{ old('kontak') }}" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Email Usaha</label>
                    <input type="email" name="email" class="form-input" value="{{ old('email') }}">
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Deskripsi Usaha</label>
                <textarea name="deskripsi" class="form-input">{{ old('deskripsi') }}</textarea>
            </div>

            <div class="form-group">
                <label class="form-label">Logo UMKM</label>
                <input type="file" name="logo" class="form-input" accept="image/*">
            </div>

            <button type="submit" class="btn btn-primary" style="margin-top: 1rem;">Simpan & Lanjutkan</button>
        </form>
    </div>
@endsection