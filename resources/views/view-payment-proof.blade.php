<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Proof - Christ Store</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
            padding: 20px;
        }
        .proof-container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        .proof-image {
            max-width: 100%;
            max-height: 70vh;
            border-radius: 5px;
            border: 2px solid #dee2e6;
        }
    </style>
</head>
<body>
    <div class="proof-container">
        <!-- Header -->
        <div class="card-header bg-primary text-white p-3 rounded-top">
            <div class="d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="fas fa-receipt me-2"></i>Payment Proof
                </h5>
                <a href="javascript:window.close()" class="btn btn-sm btn-light">
                    <i class="fas fa-times"></i>
                </a>
            </div>
        </div>

        <!-- Content -->
        <div class="card-body p-4">
            <!-- Transaction Info -->
            <div class="row mb-4">
                <div class="col-md-6">
                    <p class="mb-2"><strong>Transaction Code:</strong></p>
                    <p class="mb-2"><strong>Amount:</strong></p>
                    <p class="mb-0"><strong>Status:</strong></p>
                </div>
                <div class="col-md-6">
                    <p class="mb-2">{{ $transaction->transaction_code }}</p>
                    <p class="mb-2">Rp {{ number_format($transaction->amount, 0, ',', '.') }}</p>
                    <p class="mb-0">
                        <span class="badge bg-{{ $transaction->status == 'paid' ? 'success' : ($transaction->status == 'processing' ? 'warning' : 'danger') }}">
                            {{ ucfirst($transaction->status) }}
                        </span>
                    </p>
                </div>
            </div>

            <hr>

            <!-- Payment Proof Image -->
            <div class="text-center mb-4">
                @if($transaction->payment_proof)
                    <div class="mb-3">
                        <img src="{{ asset('storage/' . $transaction->payment_proof) }}" 
                             alt="Payment Proof" 
                             class="proof-image"
                             id="proofImage">
                    </div>
                    
                    <!-- Action Buttons -->
                    <div class="d-flex justify-content-center gap-2 flex-wrap">
                        <a href="{{ route('payment-proof.download', $transaction->id) }}" 
                           class="btn btn-primary">
                            <i class="fas fa-download me-2"></i>Download
                        </a>
                        
                        @if(Auth::user()->role === 'admin')
                            <a href="{{ route('admin.orders.show', $transaction->order_id) }}" 
                               class="btn btn-outline-primary">
                                <i class="fas fa-eye me-2"></i>View Order
                            </a>
                        @else
                            <a href="{{ route('order.detail', $transaction->order_id) }}" 
                               class="btn btn-outline-primary">
                                <i class="fas fa-arrow-left me-2"></i>Back to Order
                            </a>
                        @endif
                        
                        <button onclick="window.print()" class="btn btn-outline-secondary">
                            <i class="fas fa-print me-2"></i>Print
                        </button>
                    </div>
                @else
                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        Payment proof not available.
                    </div>
                @endif
            </div>

            <!-- Additional Info -->
            <div class="alert alert-info mt-3">
                <small>
                    <i class="fas fa-info-circle me-2"></i>
                    This payment proof was uploaded on {{ $transaction->updated_at->format('d M Y H:i') }}
                </small>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Auto-fit image to container
        function resizeImage() {
            const image = document.getElementById('proofImage');
            if (image) {
                const container = document.querySelector('.proof-container');
                const maxWidth = container.offsetWidth - 100; // 50px padding each side
                const maxHeight = window.innerHeight - 200; // Account for header and buttons
                
                if (image.naturalWidth > maxWidth || image.naturalHeight > maxHeight) {
                    image.style.maxWidth = maxWidth + 'px';
                    image.style.maxHeight = maxHeight + 'px';
                }
            }
        }

        // Resize on load and window resize
        window.addEventListener('load', resizeImage);
        window.addEventListener('resize', resizeImage);

        // Keyboard shortcuts
        document.addEventListener('keydown', function(e) {
            // ESC to close
            if (e.key === 'Escape') {
                window.close();
            }
            // Ctrl+P for print
            if (e.ctrlKey && e.key === 'p') {
                e.preventDefault();
                window.print();
            }
        });
    </script>
</body>
</html>