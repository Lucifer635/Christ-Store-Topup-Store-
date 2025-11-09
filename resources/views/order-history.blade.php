@extends('layouts.app')

@section('content')
<div class="container py-5">
    <h2 class="mb-4">Order History</h2>

    @if($orders->count() > 0)
    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Order Code</th>
                            <th>Date</th>
                            <th>Items</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($orders as $order)
                        <tr>
                            <td>
                                <strong>{{ $order->order_code }}</strong>
                                @if($order->notes)
                                <br><small class="text-muted">{{ Str::limit($order->notes, 30) }}</small>
                                @endif
                            </td>
                            <td>{{ $order->created_at->format('d M Y') }}</td>
                            <td>{{ $order->items->count() }} items</td>
                            <td>Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                            <td>
                                <span class="badge bg-{{ 
                                    $order->status == 'completed' ? 'success' : 
                                    ($order->status == 'processing' ? 'info' : 
                                    ($order->status == 'pending' ? 'warning' : 'danger')) 
                                }}">
                                    {{ ucfirst($order->status) }}
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('order.detail', $order->id) }}" class="btn btn-sm btn-outline-primary">
                                    View Details
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="d-flex justify-content-center mt-4">
                {{ $orders->links() }}
            </div>
        </div>
    </div>
    @else
    <div class="text-center py-5">
        <i class="fas fa-receipt fa-4x text-muted mb-3"></i>
        <h4>No orders yet</h4>
        <p class="text-muted">You haven't placed any orders yet.</p>
        <a href="{{ route('products') }}" class="btn btn-primary">Start Shopping</a>
    </div>
    @endif
</div>
@endsection