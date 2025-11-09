@extends('layouts.app')

@section('content')
    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container text-center position-relative">
            <h1 class="display-4 fw-bold">Top Up Game Murah & Aman</h1>
            <p class="lead">Tempat top up game favorit kamu dengan proses cepat dan aman. Dukungan 24/7 untuk semua game populer.</p>
            <a href="{{ route('products') }}" class="btn btn-primary btn-lg">
                <i class="fas fa-bolt me-2"></i>Beli Sekarang
            </a>
        </div>
    </section>

    <!-- Games Section -->
    <section class="py-5">
        <div class="container">
            <div class="section-header">
                <h2>Game Populer</h2>
                <p class="text-muted">Pilih game favorit Anda dan temukan produk top-up terbaik</p>
            </div>
            <div class="row">
                @foreach($games as $game)
                <div class="col-lg-2 col-md-4 col-6 mb-4">
                    <div class="game-card text-center h-100">
                        <img src="{{ $game->image_url }}" 
                             class="card-img-top" 
                             alt="{{ $game->name }}" 
                             style="height: 120px; object-fit: cover;">
                        <div class="card-body p-3">
                            <h6 class="card-title mb-2">{{ $game->name }}</h6>
                            <small class="card-text text-muted d-block mb-3">{{ $game->developer }}</small>
                            <a href="{{ route('products', ['game' => $game->id]) }}" class="btn btn-outline-primary btn-sm w-100">
                                Lihat Produk
                            </a>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Featured Products -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="section-header">
                <h2>Produk Terbaru</h2>
                <p class="text-muted">Produk top-up terbaru dengan harga terbaik</p>
            </div>
            <div class="row">
                @foreach($featuredProducts as $product)
                <div class="col-xl-3 col-lg-4 col-md-6 mb-4">
                    <div class="product-card h-100">
                        <img src="{{ $product->image_url }}" 
                             class="card-img-top" 
                             alt="{{ $product->name }}" 
                             style="height: 200px; object-fit: cover;">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <h6 class="card-title mb-0">{{ $product->name }}</h6>
                                <span class="badge bg-primary">{{ $product->game->name }}</span>
                            </div>
                            <p class="card-text text-muted small mb-3">{{ Str::limit($product->description, 60) }}</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="fw-bold text-primary fs-5">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                                <div>
                                    <a href="{{ route('product.detail', $product->id) }}" class="btn btn-outline-primary btn-sm me-1">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    @auth
                                        <form action="{{ route('cart.add', $product->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            <input type="hidden" name="quantity" value="1">
                                            <button type="submit" class="btn btn-primary btn-sm">
                                                <i class="fas fa-cart-plus"></i>
                                            </button>
                                        </form>
                                    @else
                                        <a href="{{ route('login') }}" class="btn btn-primary btn-sm">
                                            <i class="fas fa-cart-plus"></i>
                                        </a>
                                    @endauth
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            <div class="text-center mt-4">
                <a href="{{ route('products') }}" class="btn btn-primary btn-lg">
                    <i class="fas fa-grid me-2"></i>Lihat Semua Produk
                </a>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="py-5">
        <div class="container">
            <div class="section-header">
                <h2>Mengapa Memilih Christ Store?</h2>
                <p class="text-muted">Kami memberikan pengalaman terbaik untuk semua gamers</p>
            </div>
            <div class="row text-center">
                <div class="col-md-3 mb-4">
                    <div class="feature-item p-4">
                        <div class="feature-icon mb-3">
                            <i class="fas fa-bolt fa-3x text-primary"></i>
                        </div>
                        <h5>Proses Cepat</h5>
                        <p class="text-muted">Top-up diproses dalam hitungan menit, tidak perlu menunggu lama</p>
                    </div>
                </div>
                <div class="col-md-3 mb-4">
                    <div class="feature-item p-4">
                        <div class="feature-icon mb-3">
                            <i class="fas fa-shield-alt fa-3x text-primary"></i>
                        </div>
                        <h5>100% Aman</h5>
                        <p class="text-muted">Transaksi aman dengan sistem pembayaran terpercaya</p>
                    </div>
                </div>
                <div class="col-md-3 mb-4">
                    <div class="feature-item p-4">
                        <div class="feature-icon mb-3">
                            <i class="fas fa-headset fa-3x text-primary"></i>
                        </div>
                        <h5>Support 24/7</h5>
                        <p class="text-muted">Customer service siap membantu kapan saja</p>
                    </div>
                </div>
                <div class="col-md-3 mb-4">
                    <div class="feature-item p-4">
                        <div class="feature-icon mb-3">
                            <i class="fas fa-tags fa-3x text-primary"></i>
                        </div>
                        <h5>Harga Terbaik</h5>
                        <p class="text-muted">Harga kompetitif dengan promo menarik setiap hari</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection