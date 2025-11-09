<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminProductController;
use App\Http\Controllers\AdminGameController;
use App\Http\Controllers\AdminOrderController;
use App\Http\Controllers\PaymentProofController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Public Routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/products', [HomeController::class, 'products'])->name('products');
Route::get('/product/{id}', [HomeController::class, 'productDetail'])->name('product.detail');

// Authentication Routes dengan redirect ke homepage
Auth::routes(['register' => true, 'verify' => false]);

// Redirect /home ke homepage
Route::get('/home', function () {
    return redirect('/');
})->name('home.redirect');

// Protected User Routes
Route::middleware(['auth'])->group(function () {
    // Cart Routes
    Route::get('/cart', [CartController::class, 'index'])->name('cart');
    Route::post('/cart/add/{productId}', [CartController::class, 'addToCart'])->name('cart.add');
    Route::post('/cart/update/{itemId}', [CartController::class, 'updateCart'])->name('cart.update');
    Route::delete('/cart/remove/{itemId}', [CartController::class, 'removeFromCart'])->name('cart.remove');
    Route::post('/cart/apply-promo', [CartController::class, 'applyPromoCode'])->name('cart.apply-promo');
    Route::post('/cart/remove-promo', [CartController::class, 'removePromoCode'])->name('cart.remove-promo');

    // Order Routes
    Route::get('/checkout', [OrderController::class, 'checkout'])->name('checkout');
    Route::post('/place-order', [OrderController::class, 'placeOrder'])->name('order.place');
    Route::get('/order/payment/{orderId}', [OrderController::class, 'payment'])->name('order.payment');
    Route::get('/order/history', [OrderController::class, 'orderHistory'])->name('order.history');
    Route::get('/order/detail/{orderId}', [OrderController::class, 'orderDetail'])->name('order.detail');

    // Payment Proof Routes
Route::middleware(['auth'])->group(function () {
    Route::get('/order/{orderId}/upload-payment-proof', [PaymentProofController::class, 'showUploadForm'])->name('payment-proof.upload-form');
    Route::post('/order/{orderId}/upload-payment-proof', [PaymentProofController::class, 'uploadProof'])->name('payment-proof.upload');
    Route::get('/payment-proof/{transactionId}', [PaymentProofController::class, 'viewProof'])->name('payment-proof.view');
    Route::get('/payment-proof/{transactionId}/download', [PaymentProofController::class, 'downloadProof'])->name('payment-proof.download'); // New route
});
});

// Admin Routes
Route::prefix('admin')->middleware(['auth', 'admin'])->group(function () {
    // Dashboard
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    
    // Game Management - CRUD Games
    Route::get('/games', [AdminGameController::class, 'index'])->name('admin.games.index');
    Route::get('/games/create', [AdminGameController::class, 'create'])->name('admin.games.create');
    Route::post('/games', [AdminGameController::class, 'store'])->name('admin.games.store');
    Route::get('/games/{game}', [AdminGameController::class, 'show'])->name('admin.games.show');
    Route::get('/games/{game}/edit', [AdminGameController::class, 'edit'])->name('admin.games.edit');
    Route::put('/games/{game}', [AdminGameController::class, 'update'])->name('admin.games.update');
    Route::delete('/games/{game}', [AdminGameController::class, 'destroy'])->name('admin.games.destroy');
    Route::post('/games/{game}/toggle-status', [AdminGameController::class, 'toggleStatus'])->name('admin.games.toggle-status');
    
    // Product Management - CRUD Products
    Route::get('/products', [AdminProductController::class, 'index'])->name('admin.products.index');
    Route::get('/products/create', [AdminProductController::class, 'create'])->name('admin.products.create');
    Route::post('/products', [AdminProductController::class, 'store'])->name('admin.products.store');
    Route::get('/products/{product}', [AdminProductController::class, 'show'])->name('admin.products.show');
    Route::get('/products/{product}/edit', [AdminProductController::class, 'edit'])->name('admin.products.edit');
    Route::put('/products/{product}', [AdminProductController::class, 'update'])->name('admin.products.update');
    Route::delete('/products/{product}', [AdminProductController::class, 'destroy'])->name('admin.products.destroy');
    
    // Order Management
    Route::get('/orders', [AdminOrderController::class, 'index'])->name('admin.orders.index');
    Route::get('/orders/{order}', [AdminOrderController::class, 'show'])->name('admin.orders.show');
    Route::post('/orders/{order}/update-status', [AdminOrderController::class, 'updateStatus'])->name('admin.orders.update-status');

    
    // Payment Verification
    Route::post('/orders/{order}/verify-payment', [PaymentProofController::class, 'verifyPayment'])->name('payment-proof.verify');
});

// Debug Routes (Hapus di production)
Route::get('/debug/storage', function() {
    $files = Illuminate\Support\Facades\Storage::disk('public')->allFiles('payment-proofs');
    return response()->json([
        'storage_link_exists' => file_exists(public_path('storage')),
        'payment_proofs_files' => $files,
        'storage_path' => storage_path('app/public'),
        'public_path' => public_path('storage')
    ]);
});

Route::get('/debug/transaction/{id}', function($id) {
    $transaction = \App\Models\Transaction::find($id);
    if (!$transaction) {
        return response()->json(['error' => 'Transaction not found']);
    }
    
    return response()->json([
        'transaction' => $transaction,
        'payment_proof' => $transaction->payment_proof,
        'payment_proof_url' => $transaction->payment_proof_url,
        'file_exists' => $transaction->paymentProofExists(),
        'full_path' => $transaction->getPaymentProofPath()
    ]);
});