@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row">
        <!-- Sidebar Filters -->
        <div class="col-lg-3 col-md-4 mb-4">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="fas fa-filter me-2"></i>Filters</h5>
                </div>
                <div class="card-body">
                    <form method="GET" action="{{ route('products') }}">
                        <!-- Search -->
                        <div class="mb-3">
                            <label class="form-label fw-bold">Search</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0">
                                    <i class="fas fa-search text-muted"></i>
                                </span>
                                <input type="text" name="search" class="form-control border-start-0" 
                                       value="{{ request('search') }}" placeholder="Search products...">
                            </div>
                        </div>

                        <!-- Game Filter -->
                        <div class="mb-3">
                            <label class="form-label fw-bold">Game</label>
                            <select name="game" class="form-select">
                                <option value="">All Games</option>
                                @foreach($games as $game)
                                    <option value="{{ $game->id }}" {{ request('game') == $game->id ? 'selected' : '' }}>
                                        {{ $game->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Category Filter -->
                        <div class="mb-3">
                            <label class="form-label fw-bold">Category</label>
                            <select name="category" class="form-select">
                                <option value="">All Categories</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <button type="submit" class="btn btn-primary w-100">
                            <i class="fas fa-check me-2"></i>Apply Filters
                        </button>
                        <a href="{{ route('products') }}" class="btn btn-outline-primary w-100 mt-2">
                            <i class="fas fa-refresh me-2"></i>Reset
                        </a>
                    </form>
                </div>
            </div>

            <!-- Quick Stats -->
            <div class="card mt-4">
                <div class="card-body text-center">
                    <h6 class="text-muted mb-3">Quick Stats</h6>
                    <div class="row">
                        <div class="col-6">
                            <div class="border-end">
                                <h4 class="text-primary mb-1">{{ $products->total() }}</h4>
                                <small class="text-muted">Products</small>
                            </div>
                        </div>
                        <div class="col-6">
                            <h4 class="text-primary mb-1">{{ $games->count() }}</h4>
                            <small class="text-muted">Games</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Products Grid -->
        <div class="col-lg-9 col-md-8">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h4 class="mb-1">Products</h4>
                    <p class="text-muted mb-0">Showing {{ $products->firstItem() }} - {{ $products->lastItem() }} of {{ $products->total() }} products</p>
                </div>
                <div class="dropdown">
                    <button class="btn btn-outline-primary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                        <i class="fas fa-sort me-2"></i>Sort By
                    </button>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="{{ request()->fullUrlWithQuery(['sort' => 'newest']) }}">Newest First</a></li>
                        <li><a class="dropdown-item" href="{{ request()->fullUrlWithQuery(['sort' => 'price_low']) }}">Price: Low to High</a></li>
                        <li><a class="dropdown-item" href="{{ request()->fullUrlWithQuery(['sort' => 'price_high']) }}">Price: High to Low</a></li>
                    </ul>
                </div>
            </div>

            <div class="row">
                @foreach($products as $product)
                <div class="col-xl-4 col-lg-6 mb-4">
                    <div class="product-card h-100">
                        <div class="position-relative">
                            <img src="{{ $product->image_url }}" 
                                 class="card-img-top" 
                                 alt="{{ $product->name }}" 
                                 style="height: 200px; object-fit: cover;">
                            <span class="position-absolute top-0 end-0 m-2 badge bg-primary">
                                {{ $product->game->name }}
                            </span>
                        </div>
                        <div class="card-body">
                            <h6 class="card-title">{{ $product->name }}</h6>
                            <p class="card-text text-muted small mb-2">{{ $product->category->name }}</p>
                            <p class="card-text small text-muted mb-3">{{ Str::limit($product->description, 80) }}</p>
                            
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <span class="fw-bold text-primary fs-5">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                                    @if($product->stock > 0)
                                        <small class="d-block text-success"><i class="fas fa-check-circle me-1"></i>In Stock</small>
                                    @else
                                        <small class="d-block text-danger"><i class="fas fa-times-circle me-1"></i>Out of Stock</small>
                                    @endif
                                </div>
                                <div class="btn-group">
                                    <a href="{{ route('product.detail', $product->id) }}" class="btn btn-outline-primary btn-sm">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    @if($product->stock > 0)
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
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            <!-- Pagination -->
            @if($products->hasPages())
            <div class="d-flex justify-content-center mt-5">
                <nav>
                    {{ $products->links('vendor.pagination.bootstrap-5') }}
                </nav>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection