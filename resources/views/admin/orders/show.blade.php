@extends('layouts.admin')

@section('title', 'Order Details - ' . $order->order_code)

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Order Details - {{ $order->order_code }}</h5>
                <span class="badge bg-{{ 
                    $order->status == 'completed' ? 'success' : 
                    ($order->status == 'processing' ? 'info' : 
                    ($order->status == 'pending' ? 'warning' : 'danger')) 
                }}">
                    {{ ucfirst($order->status) }}
                </span>
            </div>
            <div class="card-body">
                <!-- Order Items -->
                <h6 class="mb-3">Order Items</h6>
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Game</th>
                                <th>Quantity</th>
                                <th>Price</th>
                                <th>Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($order->items as $item)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <img src="{{ $item->product->image ? asset('storage/' . $item->product->image) : 'https://via.placeholder.com/50?text=' . $item->product->name }}" 
                                             class="img-thumbnail me-2" alt="{{ $item->product->name }}" style="width: 40px; height: 40px; object-fit: cover;">
                                        <div>
                                            <strong>{{ $item->product->name }}</strong><br>
                                            <small class="text-muted">{{ $item->product->item_code }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td>{{ $item->product->game->name }}</td>
                                <td>{{ $item->quantity }}</td>
                                <td>Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                                <td>Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Tambahkan di admin order detail -->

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
                                <code class="text-primary fs-5">{{ $order->game_account_id }}</code>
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
                        <div class="mt-3 alert alert-warning">
                            <strong>Game:</strong> {{ $order->mainGame->name }} | 
                            <strong>Developer:</strong> {{ $order->mainGame->developer }}
                        </div>
                        @endif
                    </div>
                </div>

                <!-- Order Notes -->
                @if($order->notes)
                <div class="mt-4">
                    <h6>Order Notes</h6>
                    <div class="alert alert-light">
                        {{ $order->notes }}
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <!-- Order Summary -->
        <div class="card mb-4">
            <div class="card-header">
                <h6 class="mb-0">Order Summary</h6>
            </div>
            <div class="card-body">
                <div class="d-flex justify-content-between mb-2">
                    <span>Subtotal:</span>
                    <span>Rp {{ number_format($order->subtotal, 0, ',', '.') }}</span>
                </div>

                @if($order->discount > 0)
                <div class="d-flex justify-content-between mb-2 text-success">
                    <span>Discount:</span>
                    <span>- Rp {{ number_format($order->discount, 0, ',', '.') }}</span>
                </div>
                @endif

                @if($order->promoCode)
                <div class="d-flex justify-content-between mb-2">
                    <span>Promo Code:</span>
                    <span class="text-success">{{ $order->promoCode->code }}</span>
                </div>
                @endif

                <hr>
                <div class="d-flex justify-content-between mb-3">
                    <strong>Total:</strong>
                    <strong class="text-primary">Rp {{ number_format($order->total, 0, ',', '.') }}</strong>
                </div>

                <div class="d-flex justify-content-between">
                    <span>Order Date:</span>
                    <span>{{ $order->created_at->format('d M Y, H:i') }}</span>
                </div>
            </div>
        </div>

        <!-- Customer Information -->
        <div class="card mb-4">
            <div class="card-header">
                <h6 class="mb-0">Customer Information</h6>
            </div>
            <div class="card-body">
                <p class="mb-2"><strong>Name:</strong> {{ $order->user->name }}</p>
                <p class="mb-2"><strong>Email:</strong> {{ $order->user->email }}</p>
                <p class="mb-0"><strong>Member since:</strong> {{ $order->user->created_at->format('d M Y') }}</p>
            </div>
        </div>

        <!-- Payment Information -->
        @if($order->transaction)
        <div class="card mb-4">
            <div class="card-header">
                <h6 class="mb-0">Payment Information</h6>
            </div>
            <div class="card-body">
                <div class="d-flex justify-content-between mb-2">
                    <span>Transaction Code:</span>
                    <span>{{ $order->transaction->transaction_code }}</span>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span>Payment Method:</span>
                    <span class="text-uppercase">{{ $order->transaction->payment_method }}</span>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span>Payment Status:</span>
                    <span class="badge bg-{{ 
                        $order->transaction->status == 'paid' ? 'success' : 
                        ($order->transaction->status == 'pending' ? 'warning' : 'danger') 
                    }}">
                        {{ ucfirst($order->transaction->status) }}
                    </span>
                </div>
                @if($order->transaction->expired_at)
                <div class="d-flex justify-content-between">
                    <span>Expired At:</span>
                    <span>{{ $order->transaction->expired_at->format('d M Y, H:i') }}</span>
                </div>
                @endif
                <!-- Payment Proof -->
                    <!-- Di dalam card Payment Information, ganti bagian Payment Proof dengan: -->
                    @if($order->transaction->payment_proof)
                        <div class="mt-3">
                            <p><strong>Payment Proof:</strong></p>
                            <div class="d-grid gap-2 mb-3">
                                <a href="{{ route('payment-proof.view', $order->transaction->id) }}" 
                                class="btn btn-outline-primary btn-sm" 
                                target="_blank">
                                    <i class="fas fa-eye me-2"></i>View Payment Proof
                                </a>
                                <a href="{{ route('payment-proof.download', $order->transaction->id) }}" 
                                class="btn btn-outline-success btn-sm">
                                    <i class="fas fa-download me-2"></i>Download Proof
                                </a>
                            </div>
                            
                            <!-- Verification Actions -->
                            @if($order->transaction->status == 'processing')
                                <form action="{{ route('admin.orders.update-status', $order->id) }}" method="POST" class="d-grid gap-2">
                                    @csrf
                                    <button type="submit" name="status" value="completed" class="btn btn-success btn-sm">
                                        <i class="fas fa-check me-2"></i>Verify Payment
                                    </button>
                                    <button type="submit" name="status" value="cancelled" class="btn btn-danger btn-sm">
                                        <i class="fas fa-times me-2"></i>Reject Payment
                                    </button>
                                </form>
                            @endif
                        </div>
                    @else
                        <div class="alert alert-warning">
                            <small>
                                <i class="fas fa-exclamation-triangle"></i>
                                Payment proof not uploaded yet.
                            </small>
                        </div>
                    @endif

            </div>
        </div>
        @endif

        <!-- Update Order Status -->
        <div class="card">
            <div class="card-header">
                <h6 class="mb-0">Update Order Status</h6>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.orders.update-status', $order->id) }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <select class="form-select" name="status" required>
                            <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="processing" {{ $order->status == 'processing' ? 'selected' : '' }}>Processing</option>
                            <option value="completed" {{ $order->status == 'completed' ? 'selected' : '' }}>Completed</option>
                            <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Update Status</button>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="mt-3">
    <a href="{{ route('admin.orders.index') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left me-2"></i>Back to Orders
    </a>
</div>
@endsection