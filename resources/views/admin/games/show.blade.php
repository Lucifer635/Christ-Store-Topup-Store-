@extends('layouts.admin')

@section('title', 'Game Details: ' . $game->name)

@section('content')
<div class="row">
    <div class="col-md-4">
        <div class="card">
            <div class="card-body text-center">
                <img src="{{ $game->image_url }}" 
                     alt="{{ $game->name }}" 
                     style="max-width: 100%; height: 300px; object-fit: cover; border-radius: 8px;"
                     onerror="this.src='https://via.placeholder.com/300x300/6c757d/ffffff?text=No+Image'">
                
                <h3 class="mt-3">{{ $game->name }}</h3>
                <p class="text-muted">{{ $game->developer }}</p>
                
                <div class="mb-3">
                    <span class="badge bg-{{ $game->is_active ? 'success' : 'danger' }} fs-6">
                        {{ $game->is_active ? 'Active' : 'Inactive' }}
                    </span>
                </div>
                
                <div class="d-grid gap-2">
                    <a href="{{ route('admin.games.edit', $game->id) }}" class="btn btn-warning">
                        <i class="fas fa-edit"></i> Edit Game
                    </a>
                    <a href="{{ route('admin.products.create') }}?game_id={{ $game->id }}" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Add Product
                    </a>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5>Game Information</h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <strong>Description:</strong>
                    <p class="mt-1">{{ $game->description ?: 'No description provided.' }}</p>
                </div>
                
                <div class="row">
                    <div class="col-md-6">
                        <strong>Slug:</strong>
                        <p class="text-muted">{{ $game->slug }}</p>
                    </div>
                    <div class="col-md-6">
                        <strong>Created:</strong>
                        <p class="text-muted">{{ $game->created_at->format('d M Y, H:i') }}</p>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6">
                        <strong>Last Updated:</strong>
                        <p class="text-muted">{{ $game->updated_at->format('d M Y, H:i') }}</p>
                    </div>
                    <div class="col-md-6">
                        <strong>Total Products:</strong>
                        <p class="text-muted">{{ $game->products->count() }} products</p>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Products List -->
        <div class="card mt-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5>Products ({{ $game->products->count() }})</h5>
                <a href="{{ route('admin.products.create') }}?game_id={{ $game->id }}" class="btn btn-sm btn-primary">
                    <i class="fas fa-plus"></i> Add Product
                </a>
            </div>
            <div class="card-body">
                @if($game->products->count() > 0)
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Price</th>
                                <th>Stock</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($game->products as $product)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <img src="{{ $product->image_url }}" 
                                             alt="{{ $product->name }}" 
                                             style="width: 40px; height: 40px; object-fit: cover; border-radius: 4px; margin-right: 10px;"
                                             onerror="this.src='https://via.placeholder.com/40x40/007bff/ffffff?text=P'">
                                        <div>
                                            <strong>{{ $product->name }}</strong>
                                            <br><small class="text-muted">{{ $product->category->name }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td>Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                                <td>{{ $product->stock }}</td>
                                <td>
                                    <span class="badge bg-{{ $product->is_active ? 'success' : 'danger' }}">
                                        {{ $product->is_active ? 'Active' : 'Inactive' }}
                                    </span>
                                </td>
                                <td>
                                    <a href="{{ route('admin.products.edit', $product->id) }}" 
                                       class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                <div class="text-center py-4">
                    <i class="fas fa-box-open fa-3x text-muted mb-3"></i>
                    <h6>No Products Yet</h6>
                    <p class="text-muted">This game doesn't have any products yet.</p>
                    <a href="{{ route('admin.products.create') }}?game_id={{ $game->id }}" class="btn btn-primary btn-sm">
                        Add First Product
                    </a>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<div class="mt-3">
    <a href="{{ route('admin.games.index') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Back to Games
    </a>
</div>
@endsection