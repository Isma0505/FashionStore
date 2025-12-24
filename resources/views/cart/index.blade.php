<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Keranjang Belanja - ShanHua Fashion</title>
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

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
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
        }

        .btn-secondary {
            background: var(--dark-card);
            border: 1px solid var(--dark-border);
            color: var(--text-primary);
        }

        .btn-danger {
            background: rgba(239, 68, 68, 0.2);
            border: 1px solid #EF4444;
            color: #EF4444;
        }

        .page-header {
            padding: 2rem 0;
        }

        .page-title {
            font-size: 2rem;
            font-weight: 800;
        }

        .cart-grid {
            display: grid;
            grid-template-columns: 1fr 350px;
            gap: 2rem;
            padding-bottom: 4rem;
        }

        .cart-items {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        .umkm-group {
            background: var(--dark-card);
            border: 1px solid var(--dark-border);
            border-radius: 1rem;
            overflow: hidden;
        }

        .umkm-header {
            padding: 1rem 1.5rem;
            border-bottom: 1px solid var(--dark-border);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .umkm-name {
            font-weight: 600;
        }

        .cart-item {
            display: flex;
            gap: 1rem;
            padding: 1rem 1.5rem;
            border-bottom: 1px solid var(--dark-border);
        }

        .cart-item:last-child {
            border-bottom: none;
        }

        .item-image {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 0.5rem;
            background: var(--dark-border);
            flex-shrink: 0;
        }

        .item-info {
            flex: 1;
        }

        .item-name {
            font-weight: 600;
            margin-bottom: 0.25rem;
        }

        .item-price {
            color: var(--primary-red);
            font-weight: 600;
        }

        .item-actions {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .qty-control {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .qty-input {
            width: 60px;
            padding: 0.5rem;
            background: var(--dark-bg);
            border: 1px solid var(--dark-border);
            border-radius: 0.5rem;
            color: var(--text-primary);
            text-align: center;
        }

        .cart-summary {
            background: var(--dark-card);
            border: 1px solid var(--dark-border);
            border-radius: 1rem;
            padding: 1.5rem;
            height: fit-content;
            position: sticky;
            top: 100px;
        }

        .summary-title {
            font-size: 1.25rem;
            font-weight: 700;
            margin-bottom: 1.5rem;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            padding: 0.75rem 0;
            border-bottom: 1px solid var(--dark-border);
        }

        .summary-total {
            font-size: 1.5rem;
            font-weight: 800;
            color: var(--primary-red);
            border-bottom: none;
            margin-top: 1rem;
        }

        .empty-cart {
            text-align: center;
            padding: 4rem;
            color: var(--text-secondary);
        }

        .alert {
            padding: 1rem;
            border-radius: 0.5rem;
            margin-bottom: 1rem;
        }

        .alert-success {
            background: rgba(34, 197, 94, 0.1);
            border: 1px solid #22C55E;
            color: #22C55E;
        }

        .alert-error {
            background: rgba(239, 68, 68, 0.1);
            border: 1px solid #EF4444;
            color: #EF4444;
        }

        @media (max-width: 768px) {
            .cart-grid {
                grid-template-columns: 1fr;
            }

            .cart-summary {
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
                <a href="{{ route('search') }}">Cari Produk</a>
                <a href="{{ route('cart.index') }}">🛒 Keranjang</a>
                <a href="{{ route('dashboard') }}" class="btn btn-primary">Dashboard</a>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="page-header">
            <h1 class="page-title">🛒 Keranjang Belanja</h1>
        </div>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-error">{{ session('error') }}</div>
        @endif

        @if($cart->items->isEmpty())
            <div class="empty-cart">
                <h3 style="font-size: 1.5rem; margin-bottom: 1rem;">Keranjang Anda kosong</h3>
                <p style="margin-bottom: 2rem;">Yuk mulai belanja produk fashion lokal!</p>
                <a href="{{ route('search') }}" class="btn btn-primary">Jelajahi Produk</a>
            </div>
        @else
            <div class="cart-grid">
                <div class="cart-items">
                    @foreach($itemsByUmkm as $umkmId => $items)
                        @php $umkm = $items->first()->product->umkm; @endphp
                        <div class="umkm-group">
                            <div class="umkm-header">
                                <span class="umkm-name">🏪 {{ $umkm->nama_usaha }}</span>
                                <a href="{{ route('checkout.index', ['umkm' => $umkmId]) }}" class="btn btn-primary"
                                    style="padding: 0.5rem 1rem; font-size: 0.875rem;">Checkout Toko Ini</a>
                            </div>
                            @foreach($items as $item)
                                <div class="cart-item">
                                    @if($item->product->images->first())
                                        <img src="{{ asset('storage/' . $item->product->images->first()->image_path) }}"
                                            alt="{{ $item->product->nama }}" class="item-image">
                                    @else
                                        <div class="item-image"></div>
                                    @endif
                                    <div class="item-info">
                                        <h4 class="item-name">{{ $item->product->nama }}</h4>
                                        <p class="item-price">{{ $item->product->formatted_harga }}</p>
                                        <p style="font-size: 0.875rem; color: var(--text-secondary);">Subtotal:
                                            {{ $item->formatted_subtotal }}</p>
                                    </div>
                                    <div class="item-actions">
                                        <form method="POST" action="{{ route('cart.update', $item) }}" class="qty-control">
                                            @csrf
                                            @method('PATCH')
                                            <input type="number" name="quantity" value="{{ $item->quantity }}" min="1" max="100"
                                                class="qty-input" onchange="this.form.submit()">
                                        </form>
                                        <form method="POST" action="{{ route('cart.remove', $item) }}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger" style="padding: 0.5rem;">🗑️</button>
                                        </form>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endforeach
                </div>

                <div class="cart-summary">
                    <h3 class="summary-title">Ringkasan Belanja</h3>
                    <div class="summary-row">
                        <span>Total Item</span>
                        <span>{{ $cart->item_count }} produk</span>
                    </div>
                    <div class="summary-row">
                        <span>Jumlah Toko</span>
                        <span>{{ $itemsByUmkm->count() }} toko</span>
                    </div>
                    <div class="summary-row summary-total">
                        <span>Total</span>
                        <span>{{ $cart->formatted_total }}</span>
                    </div>
                    <p style="font-size: 0.75rem; color: var(--text-secondary); margin-top: 1rem;">* Checkout dilakukan per
                        toko. Klik tombol "Checkout Toko Ini" pada masing-masing toko.</p>
                </div>
            </div>
        @endif
    </div>
</body>

</html>