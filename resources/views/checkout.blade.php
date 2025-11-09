@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">Checkout</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('order.place') }}" method="POST" id="checkoutForm">
                        @csrf

                        <!-- Section 1: Game Account Information -->
                        <div class="mb-4">
                            <h5 class="border-bottom pb-2">
                                <i class="fas fa-gamepad me-2"></i>Informasi Akun Game
                            </h5>
                            
                            @php
                                $mainGame = $cart->items->first()->product->game ?? null;
                            @endphp
                            
                            @if($mainGame)
                            <div class="alert alert-info">
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-info-circle me-2"></i>
                                    <div>
                                        <strong>Game: {{ $mainGame->name }}</strong>
                                        <br>
                                        <small>Silakan isi informasi akun game Anda untuk proses top-up</small>
                                    </div>
                                </div>
                            </div>
                            @endif

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="game_account_id" class="form-label">
                                            <strong>Game Account ID *</strong>
                                        </label>
                                        <input type="text" 
                                               class="form-control @error('game_account_id') is-invalid @enderror" 
                                               id="game_account_id" 
                                               name="game_account_id" 
                                               value="{{ old('game_account_id') }}"
                                               placeholder="Contoh: 123456789"
                                               required>
                                        @error('game_account_id')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                        <div class="form-text">
                                            Masukkan ID game Anda dengan benar
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="game_account_name" class="form-label">
                                            <strong>Game Account Name</strong>
                                        </label>
                                        <input type="text" 
                                               class="form-control @error('game_account_name') is-invalid @enderror" 
                                               id="game_account_name" 
                                               name="game_account_name" 
                                               value="{{ old('game_account_name') }}"
                                               placeholder="Contoh: Player123">
                                        @error('game_account_name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                        <div class="form-text">
                                            Nama karakter/username game (opsional)
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="game_server" class="form-label">
                                            <strong>Server</strong>
                                        </label>
                                        <input type="text" 
                                               class="form-control @error('game_server') is-invalid @enderror" 
                                               id="game_server" 
                                               name="game_server" 
                                               value="{{ old('game_server') }}"
                                               placeholder="Contoh: Server 1 / Asia">
                                        @error('game_server')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                        <div class="form-text">
                                            Nama server/region game (opsional)
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">&nbsp;</label>
                                        <div class="alert alert-warning small">
                                            <i class="fas fa-exclamation-triangle"></i>
                                            <strong>Perhatian:</strong> Pastikan ID game sudah benar. 
                                            Kesalahan pengisian bukan tanggung jawab kami.
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Section 2: Order Notes -->
                        <div class="mb-4">
                            <h5 class="border-bottom pb-2">
                                <i class="fas fa-sticky-note me-2"></i>Catatan Order
                            </h5>
                            <div class="mb-3">
                                <label for="notes" class="form-label">Catatan Tambahan</label>
                                <textarea class="form-control @error('notes') is-invalid @enderror" 
                                          id="notes" 
                                          name="notes" 
                                          rows="3" 
                                          placeholder="Contoh: Top-up untuk karakter utama, proses cepat ya...">{{ old('notes') }}</textarea>
                                @error('notes')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Section 3: Payment Method -->
                        <div class="mb-4">
                            <h5 class="border-bottom pb-2">
                                <i class="fas fa-credit-card me-2"></i>Metode Pembayaran
                            </h5>
                            <div class="alert alert-info">
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-qrcode fa-2x me-3"></i>
                                    <div>
                                        <h6 class="mb-1">QRIS</h6>
                                        <p class="mb-0">Pembayaran menggunakan QR Code (Indonesia)</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary btn-lg" id="placeOrderBtn">
                                <i class="fas fa-shopping-bag me-2"></i>Place Order - Rp {{ number_format($cart->getTotal() - ($appliedPromoCode ? $cart->calculateDiscount($appliedPromoCode) : 0), 0, ',', '.') }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Order Summary Sidebar -->
        <div class="col-md-4">
            <div class="card">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0">Order Summary</h5>
                </div>
                <div class="card-body">
                    <!-- Cart Items -->
                    <h6>Items in Cart:</h6>
                    @foreach($cart->items as $item)
                    <div class="d-flex justify-content-between align-items-center mb-2 pb-2 border-bottom">
                        <div>
                            <small class="fw-bold">{{ $item->product->name }}</small>
                            <br>
                            <small class="text-muted">
                                {{ $item->product->game->name }} • 
                                Qty: {{ $item->quantity }}
                            </small>
                        </div>
                        <small class="fw-bold">
                            Rp {{ number_format($item->product->price * $item->quantity, 0, ',', '.') }}
                        </small>
                    </div>
                    @endforeach

                    <!-- Pricing -->
                    <div class="mt-3">
                        @php
                            $subtotal = $cart->getSubtotal();
                            $discount = $appliedPromoCode ? $cart->calculateDiscount($appliedPromoCode) : 0;
                            $total = $subtotal - $discount;
                        @endphp

                        <div class="d-flex justify-content-between mb-2">
                            <span>Subtotal:</span>
                            <span>Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                        </div>

                        @if($appliedPromoCode)
                        <div class="d-flex justify-content-between mb-2 text-success">
                            <span>Discount ({{ $appliedPromoCode->code }}):</span>
                            <span>- Rp {{ number_format($discount, 0, ',', '.') }}</span>
                        </div>
                        @endif

                        <div class="d-flex justify-content-between mb-2">
                            <span>Tax:</span>
                            <span>Rp 0</span>
                        </div>

                        <hr>
                        <div class="d-flex justify-content-between mb-3">
                            <strong>Total:</strong>
                            <strong>Rp {{ number_format($total, 0, ',', '.') }}</strong>
                        </div>
                    </div>

                    <!-- Game Info -->
                    @if($mainGame)
                    <div class="alert alert-warning small">
                        <i class="fas fa-gamepad me-2"></i>
                        <strong>Game:</strong> {{ $mainGame->name }}<br>
                        <strong>Developer:</strong> {{ $mainGame->developer }}
                    </div>
                    @endif

                    <!-- Promo Code Info -->
                    @if($appliedPromoCode)
                    <div class="card mt-3 border-success">
                        <div class="card-body py-2">
                            <h6 class="text-success mb-1">
                                <i class="fas fa-tag me-2"></i>Promo Code Applied
                            </h6>
                            <p class="mb-1"><strong>{{ $appliedPromoCode->code }}</strong></p>
                            <small class="text-muted">
                                @if($appliedPromoCode->type === 'percentage')
                                    {{ $appliedPromoCode->value }}% discount
                                @else
                                    Rp {{ number_format($appliedPromoCode->value, 0, ',', '.') }} discount
                                @endif
                            </small>
                        </div>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Help Section -->
            <div class="card mt-3">
                <div class="card-header bg-light">
                    <h6 class="mb-0"><i class="fas fa-question-circle me-2"></i>Butuh Bantuan?</h6>
                </div>
                <div class="card-body">
                    <small class="text-muted">
                        <strong>Cara menemukan Game Account ID:</strong>
                        <ul class="mt-2 mb-0 ps-3">
                            <li>Buka game dan masuk ke profile</li>
                            <li>Cari menu "Account" atau "Profile"</li>
                            <li>Salin ID/nomor yang tertera</li>
                            <li>Pastikan ID sesuai dengan server yang dimainkan</li>
                        </ul>
                    </small>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Form validation
document.getElementById('checkoutForm').addEventListener('submit', function(e) {
    const gameAccountId = document.getElementById('game_account_id').value.trim();
    
    if (!gameAccountId) {
        e.preventDefault();
        alert('Harap isi Game Account ID terlebih dahulu.');
        document.getElementById('game_account_id').focus();
        return false;
    }

    // Show loading state
    const submitBtn = document.getElementById('placeOrderBtn');
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Processing...';
});
</script>
@endsection