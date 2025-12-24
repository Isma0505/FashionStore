@extends('layouts.umkm')

@section('title', 'Edit Profil UMKM')

@section('content')
    <div class="card" style="max-width: 800px;">
        <form method="POST" action="{{ route('umkm.profile.update') }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label class="form-label">Nama Usaha *</label>
                <input type="text" name="nama_usaha" class="form-input"
                    value="{{ old('nama_usaha', $umkm->nama_usaha ?? '') }}" required>
            </div>

            <div class="form-group">
                <label class="form-label">Alamat *</label>
                <textarea name="alamat" class="form-input" required>{{ old('alamat', $umkm->alamat ?? '') }}</textarea>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                <div class="form-group">
                    <label class="form-label">No. Kontak (Telepon/WA) *</label>
                    <input type="text" name="kontak" class="form-input" value="{{ old('kontak', $umkm->kontak ?? '') }}"
                        required>
                </div>
                <div class="form-group">
                    <label class="form-label">Email Usaha</label>
                    <input type="email" name="email" class="form-input" value="{{ old('email', $umkm->email ?? '') }}">
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Deskripsi Usaha</label>
                <textarea name="deskripsi" class="form-input">{{ old('deskripsi', $umkm->deskripsi ?? '') }}</textarea>
            </div>

            <div class="form-group">
                <label class="form-label">Logo UMKM</label>
                @if($umkm && $umkm->logo)
                    <div style="margin-bottom: 1rem;">
                        <img src="{{ asset('storage/' . $umkm->logo) }}" class="image-preview">
                    </div>
                @endif
                <input type="file" name="logo" class="form-input" accept="image/*">
                <p style="color: var(--text-muted); font-size: 0.75rem; margin-top: 0.25rem;">Maks. 2MB. Format: JPG, PNG,
                    GIF, WebP</p>
            </div>

            <button type="submit" class="btn btn-primary" style="margin-top: 1rem;">Update Profil</button>
        </form>
    </div>
@endsection