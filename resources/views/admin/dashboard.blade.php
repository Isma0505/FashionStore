@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
    <!-- Stats Grid -->
    <div
        style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 1.5rem; margin-bottom: 2rem;">
        <div class="card stat-card">
            <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                <div>
                    <p style="color: var(--text-muted); font-size: 0.875rem; margin-bottom: 0.5rem;">Total UMKM</p>
                    <div class="stat-value">{{ $stats['total_umkm'] }}</div>
                </div>
                <div
                    style="width: 48px; height: 48px; background: rgba(220, 38, 38, 0.2); border-radius: 0.75rem; display: flex; align-items: center; justify-content: center;">
                    <svg style="width: 24px; height: 24px; color: var(--primary-red);" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4">
                        </path>
                    </svg>
                </div>
            </div>
        </div>

        <div class="card stat-card">
            <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                <div>
                    <p style="color: var(--text-muted); font-size: 0.875rem; margin-bottom: 0.5rem;">Total Produk</p>
                    <div class="stat-value">{{ $stats['total_products'] }}</div>
                </div>
                <div
                    style="width: 48px; height: 48px; background: rgba(34, 197, 94, 0.2); border-radius: 0.75rem; display: flex; align-items: center; justify-content: center;">
                    <svg style="width: 24px; height: 24px; color: #22C55E;" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                    </svg>
                </div>
            </div>
        </div>

        <div class="card stat-card">
            <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                <div>
                    <p style="color: var(--text-muted); font-size: 0.875rem; margin-bottom: 0.5rem;">Total Kategori</p>
                    <div class="stat-value">{{ $stats['total_categories'] }}</div>
                </div>
                <div
                    style="width: 48px; height: 48px; background: rgba(139, 92, 246, 0.2); border-radius: 0.75rem; display: flex; align-items: center; justify-content: center;">
                    <svg style="width: 24px; height: 24px; color: #8B5CF6;" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z">
                        </path>
                    </svg>
                </div>
            </div>
        </div>

        <div class="card stat-card">
            <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                <div>
                    <p style="color: var(--text-muted); font-size: 0.875rem; margin-bottom: 0.5rem;">Pemilik UMKM</p>
                    <div class="stat-value">{{ $stats['total_users'] }}</div>
                </div>
                <div
                    style="width: 48px; height: 48px; background: rgba(59, 130, 246, 0.2); border-radius: 0.75rem; display: flex; align-items: center; justify-content: center;">
                    <svg style="width: 24px; height: 24px; color: #3B82F6;" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z">
                        </path>
                    </svg>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Section -->
    <div
        style="display: grid; grid-template-columns: repeat(auto-fit, minmax(400px, 1fr)); gap: 1.5rem; margin-bottom: 2rem;">
        <div class="card">
            <h3 style="font-weight: 600; margin-bottom: 1.5rem;">Produk per Kategori</h3>
            <canvas id="categoryChart" height="200"></canvas>
        </div>

        <div class="card">
            <h3 style="font-weight: 600; margin-bottom: 1.5rem;">UMKM dengan Produk Terbanyak</h3>
            <canvas id="umkmChart" height="200"></canvas>
        </div>
    </div>

    <!-- Recent Data -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(400px, 1fr)); gap: 1.5rem;">
        <div class="card">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
                <h3 style="font-weight: 600;">Produk Terbaru</h3>
                <a href="{{ route('admin.products.index') }}" style="color: var(--primary-red); font-size: 0.875rem;">Lihat
                    Semua →</a>
            </div>
            <div style="display: flex; flex-direction: column; gap: 1rem;">
                @forelse($latestProducts as $product)
                    <div
                        style="display: flex; align-items: center; gap: 1rem; padding: 0.75rem; background: var(--dark-bg); border-radius: 0.5rem;">
                        @if($product->images->first())
                            <img src="{{ asset('storage/' . $product->images->first()->image_path) }}"
                                style="width: 48px; height: 48px; object-fit: cover; border-radius: 0.5rem;">
                        @else
                            <div
                                style="width: 48px; height: 48px; background: var(--dark-border); border-radius: 0.5rem; display: flex; align-items: center; justify-content: center;">
                                <svg style="width: 24px; height: 24px; color: var(--text-muted);" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z">
                                    </path>
                                </svg>
                            </div>
                        @endif
                        <div style="flex: 1;">
                            <p style="font-weight: 500; color: var(--text-primary);">{{ $product->nama }}</p>
                            <p style="font-size: 0.75rem; color: var(--text-muted);">{{ $product->umkm->nama_usaha }}</p>
                        </div>
                        <span class="badge badge-primary">{{ $product->formatted_harga }}</span>
                    </div>
                @empty
                    <p style="color: var(--text-muted); text-align: center; padding: 2rem;">Belum ada produk</p>
                @endforelse
            </div>
        </div>

        <div class="card">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
                <h3 style="font-weight: 600;">UMKM Terbaru</h3>
                <a href="{{ route('admin.umkm.index') }}" style="color: var(--primary-red); font-size: 0.875rem;">Lihat
                    Semua →</a>
            </div>
            <div style="display: flex; flex-direction: column; gap: 1rem;">
                @forelse($latestUmkm as $umkm)
                    <div
                        style="display: flex; align-items: center; gap: 1rem; padding: 0.75rem; background: var(--dark-bg); border-radius: 0.5rem;">
                        @if($umkm->logo)
                            <img src="{{ asset('storage/' . $umkm->logo) }}"
                                style="width: 48px; height: 48px; object-fit: cover; border-radius: 0.5rem;">
                        @else
                            <div
                                style="width: 48px; height: 48px; background: linear-gradient(135deg, var(--primary-red) 0%, var(--primary-red-dark) 100%); border-radius: 0.5rem; display: flex; align-items: center; justify-content: center; color: white; font-weight: 600;">
                                {{ substr($umkm->nama_usaha, 0, 1) }}
                            </div>
                        @endif
                        <div style="flex: 1;">
                            <p style="font-weight: 500; color: var(--text-primary);">{{ $umkm->nama_usaha }}</p>
                            <p style="font-size: 0.75rem; color: var(--text-muted);">{{ $umkm->user->name }}</p>
                        </div>
                        <span class="badge badge-success">{{ $umkm->products()->count() }} produk</span>
                    </div>
                @empty
                    <p style="color: var(--text-muted); text-align: center; padding: 2rem;">Belum ada UMKM</p>
                @endforelse
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        // Category Chart
        const categoryCtx = document.getElementById('categoryChart').getContext('2d');
        new Chart(categoryCtx, {
            type: 'doughnut',
            data: {
                labels: {!! json_encode($categoryData->pluck('nama')) !!},
                datasets: [{
                    data: {!! json_encode($categoryData->pluck('products_count')) !!},
                    backgroundColor: ['#DC2626', '#EF4444', '#F87171', '#FCA5A5', '#FECACA'],
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: { color: '#A3A3A3' }
                    }
                }
            }
        });

        // UMKM Chart
        const umkmCtx = document.getElementById('umkmChart').getContext('2d');
        new Chart(umkmCtx, {
            type: 'bar',
            data: {
                labels: {!! json_encode($umkmData->pluck('nama_usaha')) !!},
                datasets: [{
                    label: 'Jumlah Produk',
                    data: {!! json_encode($umkmData->pluck('products_count')) !!},
                    backgroundColor: 'rgba(220, 38, 38, 0.8)',
                    borderRadius: 8
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    x: {
                        ticks: { color: '#737373' },
                        grid: { display: false }
                    },
                    y: {
                        ticks: { color: '#737373' },
                        grid: { color: '#2D2D2D' }
                    }
                }
            }
        });
    </script>
@endpush