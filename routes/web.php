<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\CartController;
use App\Models\Product;
use App\Models\Order;
use App\Models\Category;
use Illuminate\Http\Request;

// Public Routes
Route::get('/', function () {
    $latestProducts = Product::with('categoryRef')->latest()->take(8)->get();
    $categories = Category::all();
    return view('home', compact('latestProducts', 'categories'));
});

Route::get('/shop', [App\Http\Controllers\ShopController::class, 'index'])->name('shop.index');
Route::get('/shop/{product}', [App\Http\Controllers\ShopController::class, 'show'])->name('shop.show');

// Cart Routes
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::get('/add-to-cart/{product}', [CartController::class, 'store'])->name('cart.add');
Route::get('/update-cart', [CartController::class, 'update'])->name('cart.update');
Route::post('/remove-from-cart', [CartController::class, 'destroy'])->name('cart.remove');

// Static Pages
Route::get('/about', function () {
    return view('about');
})->name('about');

Route::get('/contact', function () {
    return view('contact');
})->name('contact');

// Checkout
Route::get('/checkout', function () {
    return view('checkout.index');
})->name('checkout.index');
Route::post('/order', [App\Http\Controllers\OrderController::class, 'store'])->name('order.store');

Route::post('/checkout', function (Request $request) {
    // Basic validation
    $validated = $request->validate([
        'full_name' => 'required|string',
        'phone' => 'required|string',
        'address' => 'required|string',
    ]);

    // Create Order from Session Cart
    $cart = session()->get('cart');
    
    if(!$cart) {
        return redirect()->back()->with('error', 'Your cart is empty!');
    }

    $total = 0;
    foreach($cart as $item) {
        $total += $item['price'] * $item['quantity'];
    }
    
    $order = Order::create([
        'customer_name' => $validated['full_name'],
        'customer_phone' => $validated['phone'],
        'customer_email' => 'phone@order.com', // Fallback as DB might require it
        'customer_address' => $validated['address'],
        'total_price' => $total,
        'status' => 'pending',
    ]);

    // Save Order Items
    foreach($cart as $id => $details) {
        $order->items()->create([
            'product_id' => $id,
            'quantity' => $details['quantity'],
            'price' => $details['price'],
        ]);
        
        // Optional: Decrement stock
        $product = Product::find($id);
        if($product) {
            $product->decrement('stock', $details['quantity']);
        }
    }

    // Clear Cart
    session()->forget('cart');

    return redirect()->route('shop.index')->with('success', 'Thank you! Your order #' . $order->id . ' has been placed.');
})->name('checkout.store');


use App\Http\Controllers\Admin\CategoryController;

// Admin Routes
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/', function () {
        $totalOrders = Order::count();
        $revenue = Order::sum('total_price');
        $pendingSewing = Order::where('status', 'sewing')->count();
        $recentOrders = Order::latest()->take(5)->get();
        
        return view('admin.dashboard', compact('totalOrders', 'revenue', 'pendingSewing', 'recentOrders')); 
    })->name('dashboard');

    Route::resource('products', ProductController::class);
    Route::resource('categories', CategoryController::class);
    Route::get('orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('orders/{order}', [OrderController::class, 'show'])->name('orders.show');
    Route::patch('orders/{order}/status', [OrderController::class, 'updateStatus'])->name('orders.update-status');
});

// Auth Routes
Route::get('/login', [App\Http\Controllers\AuthController::class, 'login'])->name('login');
Route::post('/login', [App\Http\Controllers\AuthController::class, 'authenticate'])->name('login.authenticate');
Route::post('/logout', [App\Http\Controllers\AuthController::class, 'logout'])->name('logout');
Route::get('/register', [App\Http\Controllers\AuthController::class, 'register'])->name('register');
Route::post('/register', [App\Http\Controllers\AuthController::class, 'store'])->name('register.store');

// End of Web Routes
