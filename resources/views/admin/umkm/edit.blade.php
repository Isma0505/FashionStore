@extends('layouts.admin')

@section('title', 'Edit UMKM')

@section('content')
    <div class="card" style="max-width: 800px;">
        <form method="POST" action="{{ route('admin.umkm.update', $umkm) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <h3
                style="font-weight: 600; margin-bottom: 1.5rem; padding-bottom: 1rem; border-bottom: 1px solid var(--dark-border);">
                Data Pemilik</h3>

            <div class="form-group">
                <label class="form-label">Nama Pemilik *</label>
                <input type="text" name="name" class="form-input" value="{{ old('name', $umkm->user->name) }}" required>
                @error('name')<p style="color: var(--primary-red); font-size: 0.75rem; margin-top: 0.25rem;">{{ $message }}
                </p>@enderror
            </div>

            <div class="form-group">
                <label class="form-label">Email Login *</label>
                <input type="email" name="email" class="form-input" value="{{ old('email', $umkm->user->email) }}" required>
                @error('email')<p style="color: var(--primary-red); font-size: 0.75rem; margin-top: 0.25rem;">{{ $message }}
                </p>@enderror
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                <div class="form-group">
                    <label class="form-label">Password Baru</label>
                    <input type="password" name="password" class="form-input">
                    <p style="color: var(--text-muted); font-size: 0.75rem; margin-top: 0.25rem;">Kosongkan jika tidak ingin
                        mengubah password</p>
                </div>
                <div class="form-group">
                    <label class="form-label">Konfirmasi Password</label>
                    <input type="password" name="password_confirmation" class="form-input">
                </div>
            </div>

            <h3
                style="font-weight: 600; margin: 2rem 0 1.5rem; padding-bottom: 1rem; border-bottom: 1px solid var(--dark-border);">
                Data UMKM</h3>

            <div class="form-group">
                <label class="form-label">Nama Usaha *</label>
                <input type="text" name="nama_usaha" class="form-input" value="{{ old('nama_usaha', $umkm->nama_usaha) }}"
                    required>
            </div>

            <div class="form-group">
                <label class="form-label">Alamat *</label>
                <textarea name="alamat" class="form-input" required>{{ old('alamat', $umkm->alamat) }}</textarea>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                <div class="form-group">
                    <label class="form-label">No. Kontak *</label>
                    <input type="text" name="kontak" class="form-input" value="{{ old('kontak', $umkm->kontak) }}" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Email Usaha</label>
                    <input type="email" name="email_usaha" class="form-input"
                        value="{{ old('email_usaha', $umkm->email) }}">
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Deskripsi Usaha</label>
                <textarea name="deskripsi" class="form-input">{{ old('deskripsi', $umkm->deskripsi) }}</textarea>
            </div>

            <div class="form-group">
                <label class="form-label">Logo UMKM</label>
                @if($umkm->logo)
                    <div style="margin-bottom: 1rem;">
                        <img src="{{ asset('storage/' . $umkm->logo) }}" class="image-preview">
                    </div>
                @endif
                <input type="file" name="logo" class="form-input" accept="image/*">
                <p style="color: var(--text-muted); font-size: 0.75rem; margin-top: 0.25rem;">Kosongkan jika tidak ingin
                    mengubah logo</p>
            </div>

            <div style="display: flex; gap: 1rem; margin-top: 2rem;">
                <button type="submit" class="btn btn-primary">Update UMKM</button>
                <a href="{{ route('admin.umkm.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
@endsection