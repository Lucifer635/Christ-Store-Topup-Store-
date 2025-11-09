@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Payment Instructions - Order #{{ $order->order_code }}</h5>
                </div>
                <div class="card-body">
                    <!-- Order Summary -->
                    <div class="alert alert-info">
                        <h6>Order Summary:</h6>
                        <div class="row">
                            <div class="col-md-6">
                                <p class="mb-1"><strong>Order Code:</strong> {{ $order->order_code }}</p>
                                <p class="mb-1"><strong>Total Amount:</strong> Rp {{ number_format($order->total, 0, ',', '.') }}</p>
                            </div>
                            <div class="col-md-6">
                                <p class="mb-1"><strong>Payment Method:</strong> QRIS</p>
                                <p class="mb-0"><strong>Expired:</strong> {{ $order->transaction->expired_at->format('d M Y H:i') }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- QRIS Payment -->
                    <div class="text-center mb-4">
                        <h5>Scan QR Code Below to Pay</h5>
                        
                        <!-- Simple approach - langsung akses file di public folder -->
                        @php
                            $qrisPath = 'qrcodes/Qris Christ Store.jpeg';
                            $qrisUrl = asset($qrisPath);
                        @endphp
                        
                        @if(file_exists(public_path($qrisPath)))
                            <div class="mb-3">
                                <img src="{{ $qrisUrl }}" 
                                     alt="QRIS Payment Code" 
                                     class="img-fluid rounded border"
                                     style="max-width: 300px; max-height: 300px;">
                            </div>
                            <p class="text-muted">
                                Scan this QR code using your mobile banking app or e-wallet to complete payment
                            </p>
                        @else
                            <div class="alert alert-warning">
                                <i class="fas fa-exclamation-triangle"></i>
                                QRIS image not found. Please make sure the file exists at: public/qrcodes/Qris Christ Store.jpeg
                            </div>
                            <!-- Debug info -->
                            <div class="text-start small text-muted">
                                <p>Expected path: {{ public_path($qrisPath) }}</p>
                                <p>File exists: {{ file_exists(public_path($qrisPath)) ? 'Yes' : 'No' }}</p>
                            </div>
                        @endif
                    </div>

                    <!-- Payment Instructions -->
                    <div class="alert alert-warning">
                        <h6><i class="fas fa-info-circle"></i> Payment Instructions:</h6>
                        <ol class="mb-0">
                            <li>Open your mobile banking app or e-wallet (GoPay, OVO, DANA, LinkAja, etc.)</li>
                            <li>Tap on QRIS or Scan QR Code feature</li>
                            <li>Scan the QR code above</li>
                            <li>Check the amount: <strong>Rp {{ number_format($order->total, 0, ',', '.') }}</strong></li>
                            <li>Complete the payment</li>
                            <li>Take a screenshot of the payment confirmation</li>
                            <li>Upload the payment proof using the button below</li>
                        </ol>
                    </div>

                    <!-- Important Notes -->
                    <div class="alert alert-danger">
                        <h6><i class="fas fa-exclamation-triangle"></i> Important:</h6>
                        <ul class="mb-0">
                            <li>Make sure the payment amount is correct</li>
                            <li>Payment will expire on: <strong>{{ $order->transaction->expired_at->format('d M Y H:i') }}</strong></li>
                            <li>Orders will be automatically cancelled if payment is not completed before expiry time</li>
                            <li>Upload payment proof immediately after payment</li>
                        </ul>
                    </div>

                    <!-- Action Buttons -->
                    <div class="d-grid gap-2 d-md-flex justify-content-md-center">
                        <a href="{{ route('payment-proof.upload-form', $order->id) }}" 
                           class="btn btn-success btn-lg">
                            <i class="fas fa-upload me-2"></i>Upload Payment Proof
                        </a>
                        <a href="{{ route('order.detail', $order->id) }}" 
                           class="btn btn-outline-primary btn-lg">
                            <i class="fas fa-eye me-2"></i>View Order Details
                        </a>
                    </div>

                    <!-- Testing Note (Hanya untuk development) -->
                    @if(app()->environment('local'))
                    <div class="alert alert-info mt-3">
                        <h6><i class="fas fa-flask"></i> Development Mode:</h6>
                        <p class="mb-0">
                            Since this is a demo, you can proceed without actual payment. 
                            Click "Upload Payment Proof" to simulate completed payment.
                        </p>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection