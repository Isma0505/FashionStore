<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Cari Produk - ShanHua Fashion</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">
    <style>
        :root {
            --primary-red: #DC2626;
            --primary-red-dark: #B91C1C;
            --dark-bg: #0A0A0A;
            --dark-card: #141414;
            --dark-border: #262626;
            --dark-hover: #1F1F1F;
            --text-primary: #FFFFFF;
            --text-secondary: #A3A3A3;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', sans-serif;
        }

        body {
            background: var(--dark-bg);
            color: var(--text-primary);
            min-height: 100vh;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 1.5rem;
        }

        .navbar {
            background: var(--dark-card);
            border-bottom: 1px solid var(--dark-border);
            padding: 1rem 0;
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .navbar .container {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            font-size: 1.5rem;
            font-weight: 800;
            background: linear-gradient(135deg, var(--primary-red) 0%, #FF6B6B 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            text-decoration: none;
        }

        .nav-links a {
            color: var(--text-secondary);
            text-decoration: none;
            margin-left: 1.5rem;
        }

        .nav-links a:hover {
            color: var(--text-primary);
        }

        .btn {
            display: inline-flex;
            align-items: center;
            padding: 0.5rem 1rem;
            border-radius: 0.5rem;
            font-weight: 500;
            text-decoration: none;
            transition: all 0.2s;
        }

        .btn-primary {
            background: var(--primary-red);
            color: white;
        }

        .search-header {
            padding: 2rem 0;
            background: linear-gradient(135deg, rgba(220, 38, 38, 0.05) 0%, transparent 100%);
        }

        .search-form {
            display: flex;
            gap: 1rem;
            max-width: 600px;
        }

        .search-input {
            flex: 1;
            padding: 1rem 1.5rem;
            background: var(--dark-card);
            border: 1px solid var(--dark-border);
            border-radius: 0.75rem;
            color: var(--text-primary);
            font-size: 1rem;
        }

        .search-input:focus {
            outline: none;
            border-color: var(--primary-red);
        }

        .search-btn {
            padding: 1rem 2rem;
            background: var(--primary-red);
            color: white;
            border: none;
            border-radius: 0.75rem;
            font-weight: 600;
            cursor: pointer;
        }

        .main-content {
            display: grid;
            grid-template-columns: 280px 1fr;
            gap: 2rem;
            padding: 2rem 0;
        }

        .filters {
            background: var(--dark-card);
            border: 1px solid var(--dark-border);
            border-radius: 1rem;
            padding: 1.5rem;
            height: fit-content;
            position: sticky;
            top: 100px;
        }

        .filter-section {
            margin-bottom: 2rem;
        }

        .filter-section:last-child {
            margin-bottom: 0;
        }

        .filter-title {
            font-weight: 600;
            margin-bottom: 1rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .filter-list {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }

        .filter-item {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.5rem;
            border-radius: 0.5rem;
            cursor: pointer;
            transition: background 0.2s;
        }

        .filter-item:hover {
            background: var(--dark-hover);
        }

        .filter-item input {
            accent-color: var(--primary-red);
        }

        .filter-item span {
            color: var(--text-secondary);
            font-size: 0.875rem;
        }

        .filter-item .count {
            margin-left: auto;
            font-size: 0.75rem;
            color: var(--text-secondary);
        }

        .form-input {
            width: 100%;
            padding: 0.75rem;
            background: var(--dark-bg);
            border: 1px solid var(--dark-border);
            border-radius: 0.5rem;
            color: var(--text-primary);
        }

        .results-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
        }

        .results-count {
            color: var(--text-secondary);
        }

        .sort-select {
            padding: 0.5rem 1rem;
            background: var(--dark-card);
            border: 1px solid var(--dark-border);
            border-radius: 0.5rem;
            color: var(--text-primary);
        }

        .products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 1.5rem;
        }

        .product-card {
            background: var(--dark-card);
            border: 1px solid var(--dark-border);
            border-radius: 1rem;
            overflow: hidden;
            transition: all 0.3s;
        }

        .product-card:hover {
            border-color: var(--primary-red);
            transform: translateY(-4px);
        }

        .product-image {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }

        .product-placeholder {
            width: 100%;
            height: 200px;
            background: var(--dark-border);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .product-body {
            padding: 1.25rem;
        }

        .product-category {
            font-size: 0.75rem;
            color: var(--primary-red);
            font-weight: 600;
            text-transform: uppercase;
            margin-bottom: 0.5rem;
        }

        .product-title {
            font-weight: 600;
            margin-bottom: 0.25rem;
        }

        .product-umkm {
            font-size: 0.875rem;
            color: var(--text-secondary);
            margin-bottom: 0.75rem;
        }

        .product-price {
            font-size: 1.125rem;
            font-weight: 700;
            color: var(--primary-red);
        }

        .pagination {
            display: flex;
            justify-content: center;
            gap: 0.5rem;
            margin-top: 2rem;
        }

        .pagination a,
        .pagination span {
            padding: 0.5rem 1rem;
            background: var(--dark-card);
            border: 1px solid var(--dark-border);
            border-radius: 0.5rem;
            color: var(--text-secondary);
            text-decoration: none;
        }

        .pagination a:hover {
            border-color: var(--primary-red);
        }

        .pagination .active span {
            background: var(--primary-red);
            border-color: var(--primary-red);
            color: white;
        }

        .no-results {
            text-align: center;
            padding: 4rem;
            color: var(--text-secondary);
        }

        @media (max-width: 768px) {
            .main-content {
                grid-template-columns: 1fr;
            }

            .filters {
                position: static;
            }
        }
    </style>
</head>

<body>
    <nav class="navbar">
        <div class="container">
            <a href="{{ route('home') }}" class="logo">🔥 ShanHua Fashion</a>
            <div class="nav-links">
                <a href="{{ route('home') }}">Beranda</a>
                @auth
                    <a href="{{ route('dashboard') }}" class="btn btn-primary">Dashboard</a>
                @else
                    <a href="{{ route('login') }}">Masuk</a>
                    <a href="{{ route('register') }}" class="btn btn-primary">Daftar</a>
                @endauth
            </div>
        </div>
    </nav>

    <div class="search-header">
        <div class="container">
            <form method="GET" action="{{ route('search') }}" class="search-form">
                <input type="text" name="q" class="search-input" placeholder="Cari produk fashion..."
                    value="{{ request('q') }}">
                <button type="submit" class="search-btn">Cari</button>
            </form>
        </div>
    </div>

    <div class="container">
        <div class="main-content">
            <!-- Filters Sidebar -->
            <aside class="filters">
                <form method="GET" action="{{ route('search') }}">
                    <input type="hidden" name="q" value="{{ request('q') }}">

                    <div class="filter-section">
                        <h3 class="filter-title">Kategori</h3>
                        <div class="filter-list">
                            @foreach($categories as $category)
                                <label class="filter-item">
                                    <input type="radio" name="category" value="{{ $category->id }}" {{ request('category') == $category->id ? 'checked' : '' }}
                                        onchange="this.form.submit()">
                                    <span>{{ $category->nama }}</span>
                                    <span class="count">{{ $category->products_count }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <div class="filter-section">
                        <h3 class="filter-title">UMKM</h3>
                        <select name="umkm" class="form-input" onchange="this.form.submit()">
                            <option value="">Semua UMKM</option>
                            @foreach($umkms as $umkm)
                                <option value="{{ $umkm->id }}" {{ request('umkm') == $umkm->id ? 'selected' : '' }}>
                                    {{ $umkm->nama_usaha }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="filter-section">
                        <h3 class="filter-title">Rentang Harga</h3>
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 0.5rem;">
                            <input type="number" name="min_price" class="form-input" placeholder="Min"
                                value="{{ request('min_price') }}">
                            <input type="number" name="max_price" class="form-input" placeholder="Max"
                                value="{{ request('max_price') }}">
                        </div>
                        <button type="submit" class="btn btn-primary"
                            style="width: 100%; margin-top: 0.75rem; justify-content: center;">Terapkan</button>
                    </div>

                    @if(request()->hasAny(['category', 'umkm', 'min_price', 'max_price', 'q']))
                        <a href="{{ route('search') }}"
                            style="display: block; text-align: center; color: var(--primary-red); font-size: 0.875rem; margin-top: 1rem;">Reset
                            Filter</a>
                    @endif
                </form>
            </aside>

            <!-- Results -->
            <main>
                <div class="results-header">
                    <p class="results-count">{{ $products->total() }} produk ditemukan</p>
                    <form method="GET" action="{{ route('search') }}" style="display: inline;">
                        @foreach(request()->except('sort') as $key => $value)
                            <input type="hidden" name="{{ $key }}" value="{{ $value }}">
                        @endforeach
                        <select name="sort" class="sort-select" onchange="this.form.submit()">
                            <option value="latest" {{ request('sort') == 'latest' ? 'selected' : '' }}>Terbaru</option>
                            <option value="price_low" {{ request('sort') == 'price_low' ? 'selected' : '' }}>Harga
                                Terendah</option>
                            <option value="price_high" {{ request('sort') == 'price_high' ? 'selected' : '' }}>Harga
                                Tertinggi</option>
                            <option value="name" {{ request('sort') == 'name' ? 'selected' : '' }}>Nama A-Z</option>
                        </select>
                    </form>
                </div>

                @if($products->count() > 0)
                    <div class="products-grid">
                        @foreach($products as $product)
                            <a href="{{ route('products.show', $product) }}" class="product-card"
                                style="text-decoration: none; color: inherit;">
                                @if($product->images->first())
                                    <img src="{{ asset('storage/' . $product->images->first()->image_path) }}"
                                        alt="{{ $product->nama }}" class="product-image">
                                @else
                                    <div class="product-placeholder">No Image</div>
                                @endif
                                <div class="product-body">
                                    <p class="product-category">{{ $product->categories->first()->nama ?? '' }}</p>
                                    <h3 class="product-title">{{ $product->nama }}</h3>
                                    <p class="product-umkm">{{ $product->umkm->nama_usaha }}</p>
                                    <p class="product-price">{{ $product->formatted_harga }}</p>
                                </div>
                            </a>
                        @endforeach
                    </div>

                    <div class="pagination">
                        {{ $products->appends(request()->query())->links() }}
                    </div>
                @else
                    <div class="no-results">
                        <svg style="width: 64px; height: 64px; margin-bottom: 1rem; color: var(--text-muted);" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z">
                            </path>
                        </svg>
                        <h3 style="font-size: 1.25rem; margin-bottom: 0.5rem;">Tidak ada produk ditemukan</h3>
                        <p>Coba ubah filter atau kata kunci pencarian Anda</p>
                    </div>
                @endif
            </main>
        </div>
    </div>
</body>

</html>