@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-upload me-2"></i>Upload Payment Proof
                    </h5>
                </div>
                <div class="card-body">
                    <!-- Order Information -->
                    <div class="alert alert-info">
                        <h6 class="alert-heading">Order Information</h6>
                        <div class="row">
                            <div class="col-md-6">
                                <p class="mb-1"><strong>Order Code:</strong> {{ $order->order_code }}</p>
                                <p class="mb-1"><strong>Date:</strong> {{ $order->created_at->format('d M Y H:i') }}</p>
                            </div>
                            <div class="col-md-6">
                                <p class="mb-1"><strong>Total Amount:</strong> Rp {{ number_format($order->total, 0, ',', '.') }}</p>
                                <p class="mb-0"><strong>Payment Method:</strong> QRIS</p>
                            </div>
                        </div>
                    </div>

                    <!-- Upload Form -->
                    <form action="{{ route('payment-proof.upload', $order->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        
                        <div class="mb-4">
                            <label for="payment_proof" class="form-label fw-bold">Payment Proof (Screenshot/Photo)</label>
                            <input type="file" class="form-control @error('payment_proof') is-invalid @enderror" 
                                   id="payment_proof" name="payment_proof" accept="image/*" required>
                            @error('payment_proof')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text">
                                <i class="fas fa-info-circle me-1"></i>
                                Supported formats: JPEG, PNG, JPG, GIF, WEBP. Maximum file size: 2MB
                            </div>
                        </div>

                        <!-- Preview Image -->
                        <div class="mb-4 d-none" id="imagePreview">
                            <label class="form-label fw-bold">Preview:</label>
                            <div class="border rounded p-3 text-center">
                                <img id="preview" src="#" alt="Preview" class="img-fluid rounded" style="max-height: 300px; display: none;">
                                <p class="text-muted mt-2" id="previewText">Image preview will appear here</p>
                            </div>
                        </div>

                        <!-- Instructions -->
                        <div class="alert alert-warning">
                            <h6 class="alert-heading">
                                <i class="fas fa-exclamation-triangle me-2"></i>Important Instructions
                            </h6>
                            <ul class="mb-0">
                                <li>Ensure the payment proof image is clear and readable</li>
                                <li>The amount must match the order total</li>
                                <li>Payment will be verified by admin within 24 hours</li>
                                <li>Make sure the transaction details are visible in the screenshot</li>
                            </ul>
                        </div>

                        <!-- Action Buttons -->
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <a href="{{ route('order.detail', $order->id) }}" class="btn btn-secondary me-md-2">
                                <i class="fas fa-arrow-left me-2"></i>Back to Order
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-upload me-2"></i>Upload Payment Proof
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- JavaScript for Image Preview -->
<script>
document.getElementById('payment_proof').addEventListener('change', function(e) {
    const preview = document.getElementById('preview');
    const previewText = document.getElementById('previewText');
    const imagePreview = document.getElementById('imagePreview');
    
    if (this.files && this.files[0]) {
        const reader = new FileReader();
        
        reader.onload = function(e) {
            preview.src = e.target.result;
            preview.style.display = 'block';
            previewText.style.display = 'none';
            imagePreview.classList.remove('d-none');
        }
        
        reader.readAsDataURL(this.files[0]);
    } else {
        preview.style.display = 'none';
        previewText.style.display = 'block';
        imagePreview.classList.add('d-none');
    }
});
</script>

<style>
.card {
    box-shadow: 0 4px 6px rgba(0,0,0,0.1);
    border: none;
}

.card-header {
    border-bottom: 2px solid rgba(255,255,255,0.2);
}

.alert {
    border: none;
    border-left: 4px solid;
}

.alert-info {
    border-left-color: #0dcaf0;
    background-color: #d1ecf1;
}

.alert-warning {
    border-left-color: #ffc107;
    background-color: #fff3cd;
}

.btn {
    border-radius: 6px;
    padding: 10px 20px;
}

.form-control {
    border-radius: 6px;
    padding: 10px 15px;
}

.form-control:focus {
    box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.25);
    border-color: #86b7fe;
}
</style>
@endsection