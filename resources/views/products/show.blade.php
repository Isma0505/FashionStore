<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $product->nama }} - ShanHua Fashion</title>
    <meta name="description" content="{{ Str::limit($product->deskripsi, 160) }}">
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
            padding: 0.75rem 1.5rem;
            border-radius: 0.5rem;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.2s;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary-red) 0%, var(--primary-red-dark) 100%);
            color: white;
            box-shadow: 0 4px 15px rgba(220, 38, 38, 0.3);
        }

        .btn-outline {
            background: transparent;
            border: 1px solid var(--dark-border);
            color: var(--text-primary);
        }

        .breadcrumb {
            padding: 1.5rem 0;
            font-size: 0.875rem;
            color: var(--text-secondary);
        }

        .breadcrumb a {
            color: var(--text-secondary);
            text-decoration: none;
        }

        .breadcrumb a:hover {
            color: var(--primary-red);
        }

        .product-section {
            padding: 2rem 0 4rem;
        }

        .product-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 3rem;
        }

        /* Gallery */
        .gallery {
            position: sticky;
            top: 100px;
        }

        .main-image {
            width: 100%;
            aspect-ratio: 1;
            background: var(--dark-card);
            border-radius: 1rem;
            overflow: hidden;
            margin-bottom: 1rem;
        }

        .main-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .thumbnail-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 0.75rem;
        }

        .thumbnail {
            aspect-ratio: 1;
            background: var(--dark-card);
            border: 2px solid var(--dark-border);
            border-radius: 0.5rem;
            overflow: hidden;
            cursor: pointer;
            transition: all 0.2s;
        }

        .thumbnail:hover,
        .thumbnail.active {
            border-color: var(--primary-red);
        }

        .thumbnail img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        /* Product Info */
        .product-info {
            padding: 1rem 0;
        }

        .product-categories {
            display: flex;
            gap: 0.5rem;
            flex-wrap: wrap;
            margin-bottom: 1rem;
        }

        .badge {
            display: inline-flex;
            padding: 0.375rem 0.75rem;
            background: rgba(220, 38, 38, 0.15);
            color: var(--primary-red);
            border-radius: 999px;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .product-title {
            font-size: 2rem;
            font-weight: 800;
            margin-bottom: 0.5rem;
        }

        .product-umkm {
            color: var(--text-secondary);
            margin-bottom: 1.5rem;
        }

        .product-umkm a {
            color: var(--primary-red);
            text-decoration: none;
        }

        .product-umkm a:hover {
            text-decoration: underline;
        }

        .product-price {
            font-size: 2.5rem;
            font-weight: 800;
            color: var(--primary-red);
            margin-bottom: 1.5rem;
        }

        .info-card {
            background: var(--dark-card);
            border: 1px solid var(--dark-border);
            border-radius: 1rem;
            padding: 1.5rem;
            margin-bottom: 1.5rem;
        }

        .info-row {
            display: flex;
            justify-content: space-between;
            padding: 0.75rem 0;
            border-bottom: 1px solid var(--dark-border);
        }

        .info-row:last-child {
            border-bottom: none;
        }

        .info-label {
            color: var(--text-secondary);
        }

        .info-value {
            font-weight: 600;
        }

        .stock-available {
            color: #22C55E;
        }

        .stock-low {
            color: #EAB308;
        }

        .stock-empty {
            color: var(--primary-red);
        }

        .product-description {
            margin-top: 2rem;
        }

        .product-description h3 {
            font-size: 1.25rem;
            font-weight: 700;
            margin-bottom: 1rem;
        }

        .product-description p {
            color: var(--text-secondary);
            line-height: 1.8;
        }

        /* UMKM Card */
        .umkm-card {
            display: flex;
            align-items: center;
            gap: 1rem;
            background: var(--dark-card);
            border: 1px solid var(--dark-border);
            border-radius: 1rem;
            padding: 1.5rem;
            margin-top: 2rem;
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
            flex-shrink: 0;
        }

        .umkm-logo img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 1rem;
        }

        .umkm-info h4 {
            font-weight: 700;
            margin-bottom: 0.25rem;
        }

        .umkm-info p {
            font-size: 0.875rem;
            color: var(--text-secondary);
        }

        /* Related Products */
        .related-section {
            padding: 4rem 0;
            border-top: 1px solid var(--dark-border);
        }

        .section-title {
            font-size: 1.5rem;
            font-weight: 700;
            margin-bottom: 2rem;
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
            text-decoration: none;
            color: inherit;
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

        .product-body {
            padding: 1.25rem;
        }

        .product-card-title {
            font-weight: 600;
            margin-bottom: 0.5rem;
        }

        .product-card-price {
            color: var(--primary-red);
            font-weight: 700;
        }

        /* Lightbox */
        .lightbox {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.95);
            z-index: 1000;
            align-items: center;
            justify-content: center;
        }

        .lightbox.active {
            display: flex;
        }

        .lightbox-content {
            max-width: 90vw;
            max-height: 90vh;
        }

        .lightbox-content img {
            max-width: 100%;
            max-height: 90vh;
            object-fit: contain;
            border-radius: 0.5rem;
        }

        .lightbox-close {
            position: absolute;
            top: 2rem;
            right: 2rem;
            width: 48px;
            height: 48px;
            background: var(--dark-card);
            border: 1px solid var(--dark-border);
            border-radius: 50%;
            color: white;
            font-size: 1.5rem;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .lightbox-nav {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            width: 48px;
            height: 48px;
            background: var(--dark-card);
            border: 1px solid var(--dark-border);
            border-radius: 50%;
            color: white;
            font-size: 1.25rem;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .lightbox-prev {
            left: 2rem;
        }

        .lightbox-next {
            right: 2rem;
        }

        @media (max-width: 768px) {
            .product-grid {
                grid-template-columns: 1fr;
                gap: 2rem;
            }

            .gallery {
                position: static;
            }

            .product-title {
                font-size: 1.5rem;
            }

            .product-price {
                font-size: 2rem;
            }
        }
    </style>
</head>

<body>
    <nav class="navbar">
        <div class="container">
            <a href="{{ route('home') }}" class="logo">🔥 ShanHua Fashion</a>
            <div class="nav-links">
                <a href="{{ route('search') }}">Cari Produk</a>
                @auth
                    <a href="{{ route('dashboard') }}" class="btn btn-primary">Dashboard</a>
                @else
                    <a href="{{ route('login') }}">Masuk</a>
                    <a href="{{ route('register') }}" class="btn btn-primary">Daftar</a>
                @endauth
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="breadcrumb">
            <a href="{{ route('home') }}">Beranda</a> /
            <a href="{{ route('search') }}">Produk</a> /
            <span>{{ $product->nama }}</span>
        </div>
    </div>

    <section class="product-section">
        <div class="container">
            <div class="product-grid">
                <!-- Gallery -->
                <div class="gallery">
                    <div class="main-image" onclick="openLightbox(0)">
                        @if($product->images->count() > 0)
                            <img src="{{ asset('storage/' . $product->images->first()->image_path) }}"
                                alt="{{ $product->nama }}" id="mainImage">
                        @else
                            <div
                                style="width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; color: var(--text-secondary);">
                                <span>No Image</span>
                            </div>
                        @endif
                    </div>

                    @if($product->images->count() > 1)
                        <div class="thumbnail-grid">
                            @foreach($product->images as $index => $image)
                                <div class="thumbnail {{ $index === 0 ? 'active' : '' }}"
                                    onclick="changeImage('{{ asset('storage/' . $image->image_path) }}', this, {{ $index }})">
                                    <img src="{{ asset('storage/' . $image->image_path) }}" alt="{{ $product->nama }}">
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>

                <!-- Product Info -->
                <div class="product-info">
                    <div class="product-categories">
                        @foreach($product->categories as $category)
                            <a href="{{ route('search', ['category' => $category->id]) }}"
                                class="badge">{{ $category->nama }}</a>
                        @endforeach
                    </div>

                    <h1 class="product-title">{{ $product->nama }}</h1>
                    <p class="product-umkm">Oleh <a
                            href="{{ route('search', ['umkm' => $product->umkm->id]) }}">{{ $product->umkm->nama_usaha }}</a>
                    </p>

                    <div class="product-price">{{ $product->formatted_harga }}</div>

                    <div class="info-card">
                        <div class="info-row">
                            <span class="info-label">Stok</span>
                            <span
                                class="info-value {{ $product->stok > 10 ? 'stock-available' : ($product->stok > 0 ? 'stock-low' : 'stock-empty') }}">
                                @if($product->stok > 10)
                                    Tersedia ({{ $product->stok }})
                                @elseif($product->stok > 0)
                                    Stok Terbatas ({{ $product->stok }})
                                @else
                                    Habis
                                @endif
                            </span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Kategori</span>
                            <span class="info-value">{{ $product->categories->pluck('nama')->join(', ') }}</span>
                        </div>
                    </div>

                    <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $product->umkm->kontak) }}?text=Halo, saya tertarik dengan produk {{ $product->nama }}"
                        target="_blank" class="btn btn-primary"
                        style="width: 100%; justify-content: center; font-size: 1.125rem; padding: 1rem 1.5rem;">
                        <svg style="width: 24px; height: 24px; margin-right: 0.5rem;" fill="currentColor"
                            viewBox="0 0 24 24">
                            <path
                                d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z" />
                        </svg>
                        Hubungi via WhatsApp
                    </a>

                    @if($product->deskripsi)
                        <div class="product-description">
                            <h3>Deskripsi Produk</h3>
                            <p>{{ $product->deskripsi }}</p>
                        </div>
                    @endif

                    <div class="umkm-card">
                        <div class="umkm-logo">
                            @if($product->umkm->logo)
                                <img src="{{ asset('storage/' . $product->umkm->logo) }}"
                                    alt="{{ $product->umkm->nama_usaha }}">
                            @else
                                {{ substr($product->umkm->nama_usaha, 0, 1) }}
                            @endif
                        </div>
                        <div class="umkm-info">
                            <h4>{{ $product->umkm->nama_usaha }}</h4>
                            <p>{{ $product->umkm->alamat }}</p>
                            <p style="margin-top: 0.5rem;">📞 {{ $product->umkm->kontak }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    @if($relatedProducts->count() > 0)
        <section class="related-section">
            <div class="container">
                <h2 class="section-title">Produk Terkait</h2>
                <div class="products-grid">
                    @foreach($relatedProducts as $related)
                        <a href="{{ route('products.show', $related) }}" class="product-card">
                            @if($related->images->first())
                                <img src="{{ asset('storage/' . $related->images->first()->image_path) }}"
                                    alt="{{ $related->nama }}" class="product-image">
                            @else
                                <div class="product-image"
                                    style="background: var(--dark-border); display: flex; align-items: center; justify-content: center; color: var(--text-secondary);">
                                    No Image</div>
                            @endif
                            <div class="product-body">
                                <h3 class="product-card-title">{{ $related->nama }}</h3>
                                <p class="product-card-price">{{ $related->formatted_harga }}</p>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <!-- Lightbox -->
    <div class="lightbox" id="lightbox">
        <button class="lightbox-close" onclick="closeLightbox()">&times;</button>
        <button class="lightbox-nav lightbox-prev" onclick="prevImage()">❮</button>
        <div class="lightbox-content">
            <img src="" alt="" id="lightboxImage">
        </div>
        <button class="lightbox-nav lightbox-next" onclick="nextImage()">❯</button>
    </div>

    <script>
        const images = @json($product->images->pluck('image_path')->map(fn($path) => asset('storage/' . $path)));
        let currentIndex = 0;

        function changeImage(src, element, index) {
            document.getElementById('mainImage').src = src;
            document.querySelectorAll('.thumbnail').forEach(t => t.classList.remove('active'));
            element.classList.add('active');
            currentIndex = index;
        }

        function openLightbox(index) {
            if (images.length === 0) return;
            currentIndex = index;
            document.getElementById('lightboxImage').src = images[currentIndex];
            document.getElementById('lightbox').classList.add('active');
            document.body.style.overflow = 'hidden';
        }

        function closeLightbox() {
            document.getElementById('lightbox').classList.remove('active');
            document.body.style.overflow = '';
        }

        function nextImage() {
            currentIndex = (currentIndex + 1) % images.length;
            document.getElementById('lightboxImage').src = images[currentIndex];
        }

        function prevImage() {
            currentIndex = (currentIndex - 1 + images.length) % images.length;
            document.getElementById('lightboxImage').src = images[currentIndex];
        }

        document.getElementById('lightbox').addEventListener('click', function (e) {
            if (e.target === this) closeLightbox();
        });

        document.addEventListener('keydown', function (e) {
            if (!document.getElementById('lightbox').classList.contains('active')) return;
            if (e.key === 'Escape') closeLightbox();
            if (e.key === 'ArrowRight') nextImage();
            if (e.key === 'ArrowLeft') prevImage();
        });
    </script>
</body>

</html>