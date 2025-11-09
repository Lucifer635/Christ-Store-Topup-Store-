@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-md-6">
            <!-- Gambar Product -->
            <div class="card">
                <img src="{{ $product->image_url }}" 
                     class="card-img-top" 
                     alt="{{ $product->name }}"
                     style="max-height: 400px; object-fit: cover;"
                     onerror="this.src='https://via.placeholder.com/500x400/007bff/ffffff?text={{ urlencode($product->name) }}'">
            </div>
        </div>
        
        <div class="col-md-6">
            <h2>{{ $product->name }}</h2>
            <p class="text-muted">{{ $product->game->name }} - {{ $product->category->name }}</p>
            
            <div class="mb-3">
                <h3 class="text-primary">{{ $product->formatted_price }}</h3>
            </div>
            
            <div class="mb-4">
                <h5>Description</h5>
                <p>{{ $product->description }}</p>
            </div>
            
            <div class="mb-4">
                <p><strong>Item Code:</strong> {{ $product->item_code }}</p>
                <p><strong>Stock:</strong> 
                    <span class="badge bg-{{ $product->stock > 0 ? 'success' : 'danger' }}">
                        {{ $product->stock > 0 ? 'Available' : 'Out of Stock' }}
                    </span>
                </p>
            </div>
            
            @if($product->stock > 0)
                @auth
                    <form action="{{ route('cart.add', $product->id) }}" method="POST" class="mb-3">
                        @csrf
                        <div class="row">
                            <div class="col-md-4">
                                <label for="quantity" class="form-label">Quantity</label>
                                <input type="number" name="quantity" id="quantity" value="1" min="1" max="{{ $product->stock }}" class="form-control">
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary btn-lg mt-3">
                            <i class="fas fa-shopping-cart"></i> Add to Cart
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn btn-primary btn-lg">
                        <i class="fas fa-shopping-cart"></i> Login to Purchase
                    </a>
                @endauth
            @else
                <button class="btn btn-secondary btn-lg" disabled>Out of Stock</button>
            @endif
        </div>
    </div>
    
    <!-- Related Products -->
    @if($relatedProducts->count() > 0)
    <div class="row mt-5">
        <div class="col-12">
            <h3>Related Products</h3>
            <div class="row">
                @foreach($relatedProducts as $relatedProduct)
                <div class="col-md-3 mb-4">
                    <div class="card product-card h-100">
                        <img src="{{ $relatedProduct->image_url }}" 
                             class="card-img-top" 
                             alt="{{ $relatedProduct->name }}"
                             style="height: 200px; object-fit: cover;"
                             onerror="this.src='https://via.placeholder.com/300x200/007bff/ffffff?text={{ urlencode($relatedProduct->name) }}'">
                        
                        <div class="card-body">
                            <h6 class="card-title">{{ $relatedProduct->name }}</h6>
                            <p class="card-text text-muted small">{{ $relatedProduct->game->name }}</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="fw-bold text-primary">{{ $relatedProduct->formatted_price }}</span>
                                <a href="{{ route('product.detail', $relatedProduct->id) }}" class="btn btn-sm btn-outline-primary">Detail</a>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
    @endif
</div>
@endsection