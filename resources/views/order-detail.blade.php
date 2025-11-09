@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Order Details - {{ $order->order_code }}</h5>
                </div>
                <div class="card-body">
                    <!-- Order Status -->
                    <div class="alert alert-{{ $order->status == 'completed' ? 'success' : ($order->status == 'processing' ? 'info' : 'warning') }}">
                        <h6 class="alert-heading">Order Status: {{ strtoupper($order->status) }}</h6>
                        @if($order->status == 'pending')
                            <p class="mb-0">Please complete your payment using QRIS and upload payment proof.</p>
                        @elseif($order->status == 'processing')
                            <p class="mb-0">Payment proof uploaded. Waiting for admin verification.</p>
                        @elseif($order->status == 'completed')
                            <p class="mb-0">Payment verified. Your items will be processed shortly.</p>
                        @endif
                    </div>

                    <!-- Order Items -->
                    <h6>Order Items:</h6>
                    @foreach($order->items as $item)
                    <div class="row align-items-center mb-3 pb-3 border-bottom">
                        <div class="col-2">
                            <img src="{{ $item->product->image ? asset('storage/' . $item->product->image) : 'https://via.placeholder.com/60?text=' . $item->product->name }}" 
                                 class="img-fluid rounded" alt="{{ $item->product->name }}">
                        </div>
                        <div class="col-6">
                            <h6 class="mb-1">{{ $item->product->name }}</h6>
                            <small class="text-muted">{{ $item->product->game->name }}</small>
                        </div>
                        <div class="col-2 text-center">
                            <small>{{ $item->quantity }} x</small>
                        </div>
                        <div class="col-2 text-end">
                            <span class="fw-bold">Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}</span>
                        </div>
                    </div>
                    @endforeach

                    <!-- Order Summary -->
                    <div class="row mt-4">
                        <div class="col-6">
                            <p><strong>Subtotal:</strong></p>
                            @if($order->discount > 0)
                            <p><strong>Discount:</strong></p>
                            @endif
                            <p><strong>Total:</strong></p>
                        </div>
                        <div class="col-6 text-end">
                            <p>Rp {{ number_format($order->subtotal, 0, ',', '.') }}</p>
                            @if($order->discount > 0)
                            <p>- Rp {{ number_format($order->discount, 0, ',', '.') }}</p>
                            @endif
                            <p class="fw-bold">Rp {{ number_format($order->total, 0, ',', '.') }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <!-- Payment Information -->
            <div class="card mb-4">
                <div class="card-header bg-info text-white">
                    <h6 class="mb-0">Payment Information</h6>
                </div>
                <div class="card-body">
                    @if($order->transaction)
                        <p><strong>Transaction Code:</strong><br>{{ $order->transaction->transaction_code }}</p>
                        <p><strong>Payment Method:</strong><br>{{ strtoupper($order->transaction->payment_method) }}</p>
                        <p><strong>Amount:</strong><br>Rp {{ number_format($order->transaction->amount, 0, ',', '.') }}</p>
                        <p><strong>Status:</strong><br>
                            <span class="badge bg-{{ $order->transaction->status == 'paid' ? 'success' : ($order->transaction->status == 'processing' ? 'warning' : 'danger') }}">
                                {{ strtoupper($order->transaction->status) }}
                            </span>
                        </p>

                        <!-- QRIS Image for Pending Payments -->
                        @if($order->status == 'pending')
                            <div class="text-center mt-3">
                                <h6>QRIS Payment</h6>
                                <img src="{{ $order->transaction->getStaticQrisImage() }}" 
                                     alt="QRIS Christ Store" 
                                     class="img-fluid rounded border"
                                     style="max-width: 200px;">
                                <p class="small text-muted mt-2">Scan dengan aplikasi e-wallet atau mobile banking</p>
                            </div>
                        @endif

                        <!-- Payment Proof Section -->
                        @if($order->transaction->payment_proof)
                            <div class="mt-3">
                                <p><strong>Payment Proof:</strong></p>
                                <a href="{{ route('payment-proof.view', $order->transaction->id) }}" 
                                   class="btn btn-outline-primary btn-sm w-100" target="_blank">
                                    <i class="fas fa-eye me-2"></i>View Payment Proof
                                </a>
                            </div>
                        @elseif($order->status == 'pending')
                            <div class="mt-3">
                                <a href="{{ route('payment-proof.upload-form', $order->id) }}" 
                                   class="btn btn-primary btn-sm w-100">
                                    <i class="fas fa-upload me-2"></i>Upload Payment Proof
                                </a>
                            </div>
                        @endif

                    @else
                        <p class="text-muted">No transaction information available.</p>
                    @endif
                </div>
            </div>

            <!-- Order Information -->
            <div class="card">
                <div class="card-header bg-secondary text-white">
                    <h6 class="mb-0">Order Information</h6>
                </div>
                <div class="card-body">
                    <p><strong>Order Date:</strong><br>{{ $order->created_at->format('d M Y H:i') }}</p>
                    @if($order->notes)
                        <p><strong>Notes:</strong><br>{{ $order->notes }}</p>
                    @endif

                    <!-- Tambahkan setelah order info section -->

                    <!-- Game Account Information -->
                    <div class="card mt-4">
                        <div class="card-header bg-info text-white">
                            <h5 class="mb-0">
                                <i class="fas fa-gamepad me-2"></i>Informasi Akun Game
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-4">
                                    <strong>Game Account ID:</strong><br>
                                    <span class="text-primary fw-bold">{{ $order->game_account_id }}</span>
                                </div>
                                <div class="col-md-4">
                                    <strong>Game Account Name:</strong><br>
                                    <span>{{ $order->game_account_name ?: 'Tidak diisi' }}</span>
                                </div>
                                <div class="col-md-4">
                                    <strong>Server:</strong><br>
                                    <span>{{ $order->game_server ?: 'Tidak diisi' }}</span>
                                </div>
                            </div>
                            
                            @if($order->mainGame)
                            <div class="mt-3 alert alert-warning small">
                                <i class="fas fa-info-circle me-2"></i>
                                <strong>Game:</strong> {{ $order->mainGame->name }} | 
                                <strong>Developer:</strong> {{ $order->mainGame->developer }}
                            </div>
                            @endif
                        </div>
                    </div>
                                        
                    <!-- Quick Actions -->
                    @if($order->status == 'pending')
                    <div class="mt-3">
                        <a href="{{ route('order.payment', $order->id) }}" 
                           class="btn btn-warning btn-sm w-100">
                            <i class="fas fa-qrcode me-2"></i>View QRIS Payment
                        </a>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection