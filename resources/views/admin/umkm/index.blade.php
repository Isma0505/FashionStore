@extends('layouts.admin')

@section('title', 'Data UMKM')

@section('content')
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
        <form method="GET" style="display: flex; gap: 1rem;">
            <input type="text" name="search" class="form-input" placeholder="Cari UMKM..." value="{{ request('search') }}"
                style="width: 300px;">
            <button type="submit" class="btn btn-secondary">Cari</button>
        </form>
        <a href="{{ route('admin.umkm.create') }}" class="btn btn-primary">
            <svg style="width: 20px; height: 20px; margin-right: 0.5rem;" fill="none" stroke="currentColor"
                viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
            </svg>
            Tambah UMKM
        </a>
    </div>

    <div class="card">
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>UMKM</th>
                        <th>Pemilik</th>
                        <th>Kontak</th>
                        <th>Produk</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($umkms as $umkm)
                        <tr>
                            <td>
                                <div style="display: flex; align-items: center; gap: 1rem;">
                                    @if($umkm->logo)
                                        <img src="{{ asset('storage/' . $umkm->logo) }}" class="image-preview"
                                            style="width: 48px; height: 48px;">
                                    @else
                                        <div
                                            style="width: 48px; height: 48px; background: linear-gradient(135deg, var(--primary-red) 0%, var(--primary-red-dark) 100%); border-radius: 0.5rem; display: flex; align-items: center; justify-content: center; color: white; font-weight: 600;">
                                            {{ substr($umkm->nama_usaha, 0, 1) }}
                                        </div>
                                    @endif
                                    <div>
                                        <p style="font-weight: 500; color: var(--text-primary);">{{ $umkm->nama_usaha }}</p>
                                        <p style="font-size: 0.75rem; color: var(--text-muted);">
                                            {{ Str::limit($umkm->alamat, 40) }}</p>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <p style="color: var(--text-primary);">{{ $umkm->user->name }}</p>
                                <p style="font-size: 0.75rem; color: var(--text-muted);">{{ $umkm->user->email }}</p>
                            </td>
                            <td>{{ $umkm->kontak }}</td>
                            <td><span class="badge badge-primary">{{ $umkm->products_count }} produk</span></td>
                            <td>
                                <div style="display: flex; gap: 0.5rem;">
                                    <a href="{{ route('admin.umkm.show', $umkm) }}" class="btn btn-secondary"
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
                                    <a href="{{ route('admin.umkm.edit', $umkm) }}" class="btn btn-secondary"
                                        style="padding: 0.5rem;">
                                        <svg style="width: 16px; height: 16px;" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z">
                                            </path>
                                        </svg>
                                    </a>
                                    <form method="POST" action="{{ route('admin.umkm.destroy', $umkm) }}"
                                        onsubmit="return confirm('Yakin ingin menghapus UMKM ini?');">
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
                            <td colspan="5" style="text-align: center; padding: 3rem; color: var(--text-muted);">
                                Belum ada data UMKM
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination">
            {{ $umkms->links() }}
        </div>
    </div>
@endsection