<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>ShanHua Fashion</title>
    <meta name="description"
        content="Temukan produk fashion lokal terbaik dari UMKM Indonesia. Dukung produk lokal, dukung ekonomi bangsa.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap"
        rel="stylesheet">
    <style>
        :root {
            --primary-red: #DC2626;
            --primary-red-dark: #B91C1C;
            --dark-bg: #0A0A0A;
            --dark-card: #141414;
            --dark-border: #262626;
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
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 1.5rem;
        }

        /* Navbar */
        .navbar {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 100;
            background: rgba(10, 10, 10, 0.8);
            backdrop-filter: blur(20px);
            border-bottom: 1px solid var(--dark-border);
            padding: 1rem 0;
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

        .nav-links {
            display: flex;
            gap: 2rem;
            align-items: center;
        }

        .nav-links a {
            color: var(--text-secondary);
            text-decoration: none;
            font-weight: 500;
            transition: color 0.2s;
        }

        .nav-links a:hover {
            color: var(--text-primary);
        }

        .btn {
            display: inline-flex;
            align-items: center;
            padding: 0.75rem 1.5rem;
            border-radius: 0.5rem;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.2s;
            border: none;
            cursor: pointer;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary-red) 0%, var(--primary-red-dark) 100%);
            color: white;
            box-shadow: 0 4px 15px rgba(220, 38, 38, 0.3);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(220, 38, 38, 0.4);
        }

        .btn-outline {
            background: transparent;
            border: 1px solid var(--dark-border);
            color: var(--text-primary);
        }

        /* Hero */
        .hero {
            min-height: 100vh;
            display: flex;
            align-items: center;
            background: radial-gradient(ellipse at top right, rgba(220, 38, 38, 0.15) 0%, transparent 50%),
                radial-gradient(ellipse at bottom left, rgba(220, 38, 38, 0.1) 0%, transparent 50%);
            padding-top: 80px;
        }

        .hero-content {
            max-width: 700px;
        }

        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.5rem 1rem;
            background: rgba(220, 38, 38, 0.1);
            border: 1px solid rgba(220, 38, 38, 0.3);
            border-radius: 999px;
            color: var(--primary-red);
            font-size: 0.875rem;
            font-weight: 500;
            margin-bottom: 1.5rem;
        }

        .hero h1 {
            font-size: 4rem;
            font-weight: 900;
            line-height: 1.1;
            margin-bottom: 1.5rem;
        }

        .hero h1 span {
            background: linear-gradient(135deg, var(--primary-red) 0%, #FF6B6B 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .hero p {
            font-size: 1.25rem;
            color: var(--text-secondary);
            line-height: 1.7;
            margin-bottom: 2rem;
        }

        .hero-actions {
            display: flex;
            gap: 1rem;
        }

        .hero-stats {
            display: flex;
            gap: 3rem;
            margin-top: 4rem;
        }

        .stat-item h3 {
            font-size: 2.5rem;
            font-weight: 800;
            background: linear-gradient(135deg, var(--text-primary) 0%, var(--text-secondary) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .stat-item p {
            color: var(--text-secondary);
            font-size: 0.875rem;
            margin-top: 0.25rem;
        }

        /* Section */
        .section {
            padding: 6rem 0;
        }

        .section-header {
            text-align: center;
            margin-bottom: 3rem;
        }

        .section-header h2 {
            font-size: 2.5rem;
            font-weight: 800;
            margin-bottom: 1rem;
        }

        .section-header p {
            color: var(--text-secondary);
            font-size: 1.125rem;
            max-width: 600px;
            margin: 0 auto;
        }

        /* Product Card */
        .products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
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
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
        }

        .product-image {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }

        .product-image-placeholder {
            width: 100%;
            height: 200px;
            background: var(--dark-border);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--text-secondary);
        }

        .product-body {
            padding: 1.5rem;
        }

        .product-category {
            font-size: 0.75rem;
            color: var(--primary-red);
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            margin-bottom: 0.5rem;
        }

        .product-title {
            font-size: 1.125rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }

        .product-umkm {
            font-size: 0.875rem;
            color: var(--text-secondary);
            margin-bottom: 1rem;
        }

        .product-price {
            font-size: 1.25rem;
            font-weight: 800;
            color: var(--primary-red);
        }

        /* Categories */
        .categories-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
            gap: 1rem;
        }

        .category-card {
            background: var(--dark-card);
            border: 1px solid var(--dark-border);
            border-radius: 1rem;
            padding: 2rem 1.5rem;
            text-align: center;
            transition: all 0.3s;
            text-decoration: none;
            color: inherit;
        }

        .category-card:hover {
            border-color: var(--primary-red);
            background: linear-gradient(135deg, rgba(220, 38, 38, 0.1) 0%, transparent 100%);
        }

        .category-icon {
            width: 48px;
            height: 48px;
            background: linear-gradient(135deg, var(--primary-red) 0%, var(--primary-red-dark) 100%);
            border-radius: 0.75rem;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1rem;
        }

        .category-name {
            font-weight: 600;
            margin-bottom: 0.25rem;
        }

        .category-count {
            font-size: 0.875rem;
            color: var(--text-secondary);
        }

        /* UMKM Section */
        .umkm-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 1.5rem;
        }

        .umkm-card {
            background: var(--dark-card);
            border: 1px solid var(--dark-border);
            border-radius: 1rem;
            padding: 2rem;
            transition: all 0.3s;
        }

        .umkm-card:hover {
            border-color: var(--primary-red);
        }

        .umkm-logo {
            width: 64px;
            height: 64px;
            background: linear-gradient(135deg, var(--primary-red) 0%, var(--primary-red-dark) 100%);
            border-radius: 1rem;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.5rem;
            font-weight: 700;
            margin-bottom: 1rem;
        }

        .umkm-logo img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 1rem;
        }

        .umkm-name {
            font-size: 1.25rem;
            font-weight: 700;
            margin-bottom: 0.25rem;
        }

        .umkm-products {
            font-size: 0.875rem;
            color: var(--primary-red);
            font-weight: 500;
        }

        /* Footer */
        .footer {
            background: var(--dark-card);
            border-top: 1px solid var(--dark-border);
            padding: 4rem 0 2rem;
        }

        .footer-content {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr;
            gap: 3rem;
            margin-bottom: 3rem;
        }

        .footer-brand h3 {
            font-size: 1.5rem;
            font-weight: 800;
            margin-bottom: 1rem;
            background: linear-gradient(135deg, var(--primary-red) 0%, #FF6B6B 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .footer-brand p {
            color: var(--text-secondary);
            line-height: 1.7;
        }

        .footer-links h4 {
            font-weight: 600;
            margin-bottom: 1rem;
        }

        .footer-links a {
            display: block;
            color: var(--text-secondary);
            text-decoration: none;
            margin-bottom: 0.5rem;
            transition: color 0.2s;
        }

        .footer-links a:hover {
            color: var(--primary-red);
        }

        .footer-bottom {
            text-align: center;
            padding-top: 2rem;
            border-top: 1px solid var(--dark-border);
            color: var(--text-secondary);
            font-size: 0.875rem;
        }

        @media (max-width: 768px) {
            .hero h1 {
                font-size: 2.5rem;
            }

            .hero-stats {
                flex-wrap: wrap;
                gap: 2rem;
            }

            .footer-content {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>
    <!-- Navbar -->
    <nav class="navbar">
        <div class="container">
            <a href="{{ route('home') }}" class="logo">🔥 ShanHua Fashion</a>
            <div class="nav-links">
                <a href="{{ route('search') }}">Cari Produk</a>
                @auth
                    <a href="{{ route('dashboard') }}" class="btn btn-primary">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-outline">Masuk</a>
                    <a href="{{ route('register') }}" class="btn btn-primary">Daftar</a>
                @endauth
            </div>
        </div>
    </nav>

    <!-- Hero -->
    <section class="hero">
        <div class="container">
            <div class="hero-content">
                <span class="hero-badge">🇮🇩 Produk Lokal Indonesia</span>
                <h1>Temukan <span>Fashion</span> Lokal Terbaik</h1>
                <p>Platform pendataan dan promosi UMKM Fashion Indonesia. Dukung produk lokal, dukung ekonomi bangsa.
                    Temukan ribuan produk fashion berkualitas dari UMKM seluruh Indonesia.</p>
                <div class="hero-actions">
                    <a href="{{ route('search') }}" class="btn btn-primary">Jelajahi Produk</a>
                    <a href="{{ route('register') }}" class="btn btn-outline">Daftarkan UMKM</a>
                </div>
                <div class="hero-stats">
                    <div class="stat-item">
                        <h3>{{ $stats['total_umkm'] }}</h3>
                        <p>UMKM Terdaftar</p>
                    </div>
                    <div class="stat-item">
                        <h3>{{ $stats['total_products'] }}</h3>
                        <p>Produk Fashion</p>
                    </div>
                    <div class="stat-item">
                        <h3>{{ $stats['total_categories'] }}</h3>
                        <p>Kategori</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Categories -->
    <section class="section" style="background: var(--dark-card);">
        <div class="container">
            <div class="section-header">
                <h2>Kategori Produk</h2>
                <p>Jelajahi berbagai kategori fashion lokal Indonesia</p>
            </div>
            <div class="categories-grid">
                @foreach($categories as $category)
                    <a href="{{ route('search', ['category' => $category->id]) }}" class="category-card">
                        <div class="category-icon">
                            <svg style="width: 24px; height: 24px; color: white;" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z">
                                </path>
                            </svg>
                        </div>
                        <h3 class="category-name">{{ $category->nama }}</h3>
                        <p class="category-count">{{ $category->products_count }} produk</p>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Featured Products -->
    <section class="section">
        <div class="container">
            <div class="section-header">
                <h2>Produk Terbaru</h2>
                <p>Koleksi fashion terbaru dari UMKM Indonesia</p>
            </div>
            <div class="products-grid">
                @forelse($featuredProducts as $product)
                        <a href="{{ route('products.show', $product) }}" class="product-card"
                            style="text-decoration: none; color: inherit;">
                            @if($product->images->first())
                                <img src="{{ asset('storage/' . $product->images->first()->image_path) }}"
                                    alt="{{ $product->nama }}" class="product-image">
                            @else
                                <div class="product-image-placeholder">No Image</div>
                            @endif
                            <div class="product-body">
                                <p class="product-category">{{ $product->categories->first()->nama ?? 'Uncategorized' }}</p>
                                <h3 class="product-title">{{ $product->nama }}</h3>
                                <p class="product-umkm">{{ $product->umkm->nama_usaha }}</p>
                                <p class="product-price">{{ $product->formatted_harga }}</p>
                            </div>
                        </a>
                @empty
                <p style="grid-column: 1 / -1; text-align: center; color: var(--text-secondary); padding: 4rem;">Belum
                    ada produk. <a href="{{ route('register') }}" style="color: var(--primary-red);">Daftarkan UMKM Anda
                        →</a></p>
            @endforelse
        </div>
        @if($featuredProducts->count() > 0)
            <div style="text-align: center; margin-top: 3rem;">
                <a href="{{ route('search') }}" class="btn btn-primary">Lihat Semua Produk</a>
            </div>
        @endif
        </div>
    </section>

    <!-- UMKM Section -->
    <section class="section" style="background: var(--dark-card);">
        <div class="container">
            <div class="section-header">
                <h2>UMKM Unggulan</h2>
                <p>UMKM Fashion dengan produk terbanyak</p>
            </div>
            <div class="umkm-grid">
                @foreach($umkms as $umkm)
                    <div class="umkm-card">
                        <div class="umkm-logo">
                            @if($umkm->logo)
                                <img src="{{ asset('storage/' . $umkm->logo) }}" alt="{{ $umkm->nama_usaha }}">
                            @else
                                {{ substr($umkm->nama_usaha, 0, 1) }}
                            @endif
                        </div>
                        <h3 class="umkm-name">{{ $umkm->nama_usaha }}</h3>
                        <p class="umkm-products">{{ $umkm->products_count }} produk</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- CTA -->
    <section class="section" style="background: linear-gradient(135deg, rgba(220, 38, 38, 0.1) 0%, transparent 100%);">
        <div class="container" style="text-align: center;">
            <h2 style="font-size: 2.5rem; font-weight: 800; margin-bottom: 1rem;">Punya UMKM Fashion?</h2>
            <p
                style="color: var(--text-secondary); font-size: 1.125rem; margin-bottom: 2rem; max-width: 600px; margin-left: auto; margin-right: auto;">
                Daftarkan UMKM Anda sekarang dan mulai promosikan produk fashion lokal ke seluruh Indonesia</p>
            <a href="{{ route('register') }}" class="btn btn-primary">Daftarkan UMKM Gratis</a>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-brand">
                    <h3>🔥 ShanHua Fashion</h3>
                    <p>Platform pendataan dan promosi UMKM Fashion Indonesia. Mendukung produk lokal, mendukung ekonomi
                        bangsa.</p>
                </div>
                <div class="footer-links">
                    <h4>Navigasi</h4>
                    <a href="{{ route('home') }}">Beranda</a>
                    <a href="{{ route('search') }}">Cari Produk</a>
                    <a href="{{ route('login') }}">Masuk</a>
                    <a href="{{ route('register') }}">Daftar</a>
                </div>
                <div class="footer-links">
                    <h4>Info</h4>
                    <a href="#">Tentang Kami</a>
                    <a href="#">Kontak</a>
                    <a href="#">Bantuan</a>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; {{ date('Y') }} UMKM Fashion. Seluruh hak cipta dilindungi.</p>
            </div>
        </div>
    </footer>
</body>

</html>