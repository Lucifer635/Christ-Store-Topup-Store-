@extends('layouts.app')

@section('content')
<div class="container py-5">
    <h2 class="mb-4">Shopping Cart</h2>

    @if($cart && $cart->items->count() > 0)
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-body">
                    @foreach($cart->items as $item)
                    <div class="row align-items-center mb-4 pb-4 border-bottom">
                        <div class="col-md-2">
                            <!-- Gambar Product di Cart -->
                            <img src="{{ $item->product->image_url }}" 
                                class="img-fluid rounded" 
                                alt="{{ $item->product->name }}"
                                style="height: 80px; object-fit: cover;"
                                onerror="this.src='https://via.placeholder.com/100/007bff/ffffff?text={{ urlencode($item->product->name) }}'">
                        </div>
                        <div class="col-md-4">
                            <h6>{{ $item->product->name }}</h6>
                            <small class="text-muted">{{ $item->product->game->name }}</small>
                        </div>
                        <div class="col-md-2">
                            <span class="fw-bold">Rp {{ number_format($item->product->price, 0, ',', '.') }}</span>
                        </div>
                        <div class="col-md-2">
                            <form action="{{ route('cart.update', $item->id) }}" method="POST" class="d-flex align-items-center">
                                @csrf
                                <input type="number" name="quantity" value="{{ $item->quantity }}" min="1" class="form-control form-control-sm" style="width: 70px;">
                                <button type="submit" class="btn btn-sm btn-outline-primary ms-2">Update</button>
                            </form>
                        </div>
                        <div class="col-md-2">
                            <form action="{{ route('cart.remove', $item->id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">Remove</button>
                            </form>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Order Summary</h5>
                </div>
                <div class="card-body">
                    @php
                        $subtotal = $cart->subtotal;
                    @endphp

                    <div class="d-flex justify-content-between mb-2">
                        <span>Subtotal:</span>
                        <span>Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                    </div>

                    <!-- Promo Code -->
                    @if(session('applied_promo_code'))
                        <div class="alert alert-success">
                            Promo code applied: {{ session('applied_promo_code') }}
                            <form action="{{ route('cart.remove-promo') }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-outline-danger ms-2">Remove</button>
                            </form>
                        </div>
                    @else
                        <form action="{{ route('cart.apply-promo') }}" method="POST" class="mb-3">
                            @csrf
                            <div class="input-group">
                                <input type="text" name="promo_code" class="form-control" placeholder="Promo code">
                                <button type="submit" class="btn btn-outline-primary">Apply</button>
                            </div>
                        </form>
                    @endif

                    <div class="d-flex justify-content-between mb-3">
                        <strong>Total:</strong>
                        <strong>Rp {{ number_format($subtotal, 0, ',', '.') }}</strong>
                    </div>

                    <a href="{{ route('checkout') }}" class="btn btn-primary w-100">Proceed to Checkout</a>
                </div>
            </div>
        </div>
    </div>
    @else
    <div class="text-center py-5">
        <i class="fas fa-shopping-cart fa-4x text-muted mb-3"></i>
        <h4>Your cart is empty</h4>
        <p class="text-muted">Add some products to your cart to continue shopping.</p>
        <a href="{{ route('products') }}" class="btn btn-primary">Continue Shopping</a>
    </div>
    @endif
</div>
@endsection