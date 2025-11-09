@extends('layouts.admin')

@section('title', 'Manage Games')

@section('content')
<div class="card">
    <div class="card-header">
        <div class="d-flex justify-content-between align-items-center">
            <h4>Games Management</h4>
            <a href="{{ route('admin.games.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Add New Game
            </a>
        </div>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Image</th>
                        <th>Name</th>
                        <th>Developer</th>
                        <th>Products</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($games as $game)
                    <tr>
                        <td>
                            <img src="{{ $game->image_url }}" 
                                 alt="{{ $game->name }}" 
                                 style="width: 60px; height: 60px; object-fit: cover; border-radius: 8px;"
                                 onerror="this.src='https://via.placeholder.com/60x60/6c757d/ffffff?text=G'">
                        </td>
                        <td>
                            <strong>{{ $game->name }}</strong>
                            @if($game->description)
                            <br><small class="text-muted">{{ Str::limit($game->description, 50) }}</small>
                            @endif
                        </td>
                        <td>{{ $game->developer }}</td>
                        <td>
                            <span class="badge bg-info">{{ $game->products_count }} products</span>
                        </td>
                        <td>
                            <span class="badge bg-{{ $game->is_active ? 'success' : 'danger' }}">
                                {{ $game->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </td>
                        <td>
                            <div class="btn-group" role="group">
                                <a href="{{ route('admin.games.show', $game->id) }}" 
                                   class="btn btn-sm btn-info" title="View">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('admin.games.edit', $game->id) }}" 
                                   class="btn btn-sm btn-warning" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                
                                <form action="{{ route('admin.games.toggle-status', $game->id) }}" 
                                      method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-{{ $game->is_active ? 'secondary' : 'success' }}" 
                                            title="{{ $game->is_active ? 'Deactivate' : 'Activate' }}">
                                        <i class="fas fa-{{ $game->is_active ? 'times' : 'check' }}"></i>
                                    </button>
                                </form>

                                <form action="{{ route('admin.games.destroy', $game->id) }}" 
                                      method="POST" class="d-inline"
                                      onsubmit="return confirm('Are you sure you want to delete this game?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" title="Delete"
                                            {{ $game->products_count > 0 ? 'disabled' : '' }}>
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-4">
                            <i class="fas fa-gamepad fa-3x text-muted mb-3"></i>
                            <h5>No Games Found</h5>
                            <p class="text-muted">Start by adding your first game.</p>
                            <a href="{{ route('admin.games.create') }}" class="btn btn-primary">
                                Add First Game
                            </a>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="d-flex justify-content-center mt-4">
            {{ $games->links() }}
        </div>
    </div>
</div>
@endsection