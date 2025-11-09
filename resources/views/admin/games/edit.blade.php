@extends('layouts.admin')

@section('title', 'Edit Game: ' . $game->name)

@section('content')
<div class="card">
    <div class="card-header">
        <h4>Edit Game: {{ $game->name }}</h4>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.games.update', $game->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            
            <div class="row">
                <div class="col-md-8">
                    <div class="mb-3">
                        <label for="name" class="form-label">Game Name *</label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror" 
                               id="name" name="name" value="{{ old('name', $game->name) }}" required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label for="developer" class="form-label">Developer *</label>
                        <input type="text" class="form-control @error('developer') is-invalid @enderror" 
                               id="developer" name="developer" value="{{ old('developer', $game->developer) }}" required>
                        @error('developer')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea class="form-control @error('description') is-invalid @enderror" 
                                  id="description" name="description" rows="4">{{ old('description', $game->description) }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                
                <div class="col-md-4">
                    <!-- Current Image -->
                    <div class="mb-3">
                        <label class="form-label">Current Image</label>
                        <div class="text-center">
                            <img src="{{ $game->image_url }}" 
                                 alt="{{ $game->name }}" 
                                 style="max-width: 200px; max-height: 200px; border: 2px dashed #ddd; padding: 10px; border-radius: 8px;"
                                 onerror="this.src='https://via.placeholder.com/200x200/6c757d/ffffff?text=No+Image'">
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="image" class="form-label">Change Image</label>
                        <input type="file" class="form-control @error('image') is-invalid @enderror" 
                               id="image" name="image" accept="image/*">
                        @error('image')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="form-text">Kosongkan jika tidak ingin mengubah gambar</div>
                        
                        <!-- New Image Preview -->
                        <div id="imagePreview" class="mt-3 text-center" style="display: none;">
                            <img id="preview" src="#" alt="New Preview" 
                                 style="max-width: 200px; max-height: 200px; border: 2px dashed #007bff; padding: 10px; border-radius: 8px;">
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1" 
                                   {{ old('is_active', $game->is_active) ? 'checked' : '' }}>
                            <label class="form-check-label" for="is_active">Active Game</label>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Update Game
                </button>
                <a href="{{ route('admin.games.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Cancel
                </a>
            </div>
        </form>
    </div>
</div>

<!-- JavaScript untuk Image Preview -->
<script>
document.getElementById('image').addEventListener('change', function(e) {
    const preview = document.getElementById('preview');
    const imagePreview = document.getElementById('imagePreview');
    
    if (this.files && this.files[0]) {
        const reader = new FileReader();
        
        reader.onload = function(e) {
            preview.src = e.target.result;
            imagePreview.style.display = 'block';
        }
        
        reader.readAsDataURL(this.files[0]);
    } else {
        imagePreview.style.display = 'none';
    }
});
</script>
@endsection