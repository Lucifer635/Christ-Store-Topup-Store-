@extends('layouts.admin')

@section('title', 'Orders Management')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4>Orders Management</h4>
</div>

<div class="card">
    <div class="card-body">
        @if($orders->count() > 0)
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Order Code</th>
                        <th>Customer</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th>Actions</th>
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
                        <td>{{ $order->user->name }}</td>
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
                        <td>{{ $order->created_at->format('d M Y, H:i') }}</td>
                        <td>
                            <div class="btn-group" role="group">
                                <a href="{{ route('admin.orders.show', $order->id) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="fas fa-eye"></i>
                                </a>
                            </div>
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
        @else
        <div class="text-center py-5">
            <i class="fas fa-shopping-cart fa-4x text-muted mb-3"></i>
            <h5>No orders found</h5>
            <p class="text-muted">There are no orders in the system yet.</p>
        </div>
        @endif
    </div>
</div>
@endsection