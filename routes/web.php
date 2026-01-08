<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\ChatController as AdminChatController;
use App\Http\Controllers\Pelanggan\OrderController as PelangganOrderController;
use App\Http\Controllers\Pelanggan\OrderReviewController;
use App\Http\Controllers\Pelanggan\ChatController as PelangganChatController;
use App\Http\Controllers\MidtransCallbackController;
use App\Models\Product;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $products = Product::latest()->get();

    return view('pelanggan.dashboard', compact('products'));
});

// Endpoint callback / notification dari Midtrans (tidak perlu auth)
Route::post('/midtrans/notification', [MidtransCallbackController::class, 'handle'])->name('midtrans.notification');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'verified'])->group(function () {
    
    // Dashboard redirect berdasarkan role
    Route::get('/dashboard', function () {
        $user = auth()->user();

        if ($user && $user->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        return redirect()->route('pelanggan.dashboard');
    })->name('dashboard');

    // Route untuk Admin
    Route::middleware(['role:admin'])->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', function () {
            $totalUsers = \App\Models\User::count();
            $totalCustomers = \App\Models\User::where('role', 'pelanggan')->count();
            $totalProducts = \App\Models\Product::count();
            $totalOrders = \App\Models\Order::count();
            $totalRevenue = \App\Models\Order::sum('total_price');

            $latestProducts = \App\Models\Product::latest()->take(5)->get();

            return view('admin.dashboard', [
                'totalUsers' => $totalUsers,
                'totalCustomers' => $totalCustomers,
                'totalProducts' => $totalProducts,
                'totalOrders' => $totalOrders,
                'totalRevenue' => $totalRevenue,
                'latestProducts' => $latestProducts,
            ]);
        })->name('dashboard');

        Route::get('/products', [ProductController::class, 'index'])->name('products.index');
        Route::get('/products/create', [ProductController::class, 'create'])->name('products.create');
        Route::post('/products', [ProductController::class, 'store'])->name('products.store');
        Route::get('/products/{product}/edit', [ProductController::class, 'edit'])->name('products.edit');
        Route::put('/products/{product}', [ProductController::class, 'update'])->name('products.update');
        Route::delete('/products/{product}', [ProductController::class, 'destroy'])->name('products.destroy');

        Route::get('/orders', [AdminOrderController::class, 'index'])->name('orders.index');
        Route::get('/orders/{order}', [AdminOrderController::class, 'show'])->name('orders.show');
        Route::put('/orders/{order}/status', [AdminOrderController::class, 'updateStatus'])->name('orders.update-status');

        // Admin chat with customers
        Route::get('/chat', [AdminChatController::class, 'index'])->name('chat.index');
        Route::get('/chat/{user}', [AdminChatController::class, 'show'])->name('chat.show');
        Route::post('/chat/{user}', [AdminChatController::class, 'store'])->name('chat.store');
    });

    // Route untuk Pelanggan
    Route::middleware(['role:pelanggan'])->prefix('pelanggan')->name('pelanggan.')->group(function () {
        Route::get('/dashboard', function () {
            $products = \App\Models\Product::latest()->get();

            return view('pelanggan.dashboard', compact('products'));
        })->name('dashboard');

        Route::get('/checkout', [PelangganOrderController::class, 'showCheckout'])->name('checkout');

        Route::post('/checkout', [PelangganOrderController::class, 'checkout'])->name('checkout.process');

        // RajaOngkir helper endpoints
        Route::get('/rajaongkir/provinces', [PelangganOrderController::class, 'getProvinces'])->name('rajaongkir.provinces');
        Route::get('/rajaongkir/cities', [PelangganOrderController::class, 'getCities'])->name('rajaongkir.cities');
        Route::post('/rajaongkir/shipping-cost', [PelangganOrderController::class, 'shippingCost'])->name('rajaongkir.shipping-cost');

        Route::post('/products/{product}/order', [PelangganOrderController::class, 'store'])->name('orders.store');

        Route::get('/orders', [PelangganOrderController::class, 'index'])->name('orders.index');
        Route::get('/orders/{order}', [PelangganOrderController::class, 'show'])->name('orders.show');
        Route::post('/orders/{order}/pay', [PelangganOrderController::class, 'pay'])->name('orders.pay');
        Route::post('/orders/{order}/received', [PelangganOrderController::class, 'markAsReceived'])->name('orders.receive');

        // Review produk oleh pelanggan
        Route::post('/orders/{order}/review', [OrderReviewController::class, 'store'])->name('orders.review.store');

        // Customer chat with admin
        Route::get('/chat', [PelangganChatController::class, 'index'])->name('chat.index');
        Route::post('/chat', [PelangganChatController::class, 'store'])->name('chat.store');
    });
});

require __DIR__.'/auth.php';
