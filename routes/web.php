<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/login', function () {
    return view('login');
})->name('login.page');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::get('/checkout', function () {
    return view('checkout');
})->name('checkout');

Route::get('/shipping', function () {
    return view('shipping');
})->name('shipping');

Route::get('/payment', function () {
    return view('payment');
})->name('payment');

Route::get('/order-complete', function () {
    return view('order-complete');
})->name('order-complete');

// Cart routes
Route::post('/cart/add', function (Illuminate\Http\Request $request) {
    $cart = session('cart', []);
    
    // Check if item already exists in cart
    $itemExists = false;
    foreach ($cart as &$item) {
        if ($item['id'] == $request->id) {
            $item['quantity'] += $request->quantity;
            $itemExists = true;
            break;
        }
    }
    
    // If item doesn't exist, add it
    if (!$itemExists) {
        $cart[] = [
            'id' => $request->id,
            'name' => $request->name,
            'price' => $request->price,
            'image' => $request->image,
            'quantity' => $request->quantity,
            'variant' => 'Standard'
        ];
    }
    
    session(['cart' => $cart]);
    
    return response()->json([
        'success' => true,
        'cartCount' => count($cart)
    ]);
});

Route::post('/cart/update', function (Illuminate\Http\Request $request) {
    $cart = session('cart', []);
    
    if (isset($cart[$request->index])) {
        $cart[$request->index]['quantity'] += $request->change;
        
        // Remove item if quantity is 0 or less
        if ($cart[$request->index]['quantity'] <= 0) {
            array_splice($cart, $request->index, 1);
        }
    }
    
    session(['cart' => $cart]);
    
    return response()->json([
        'success' => true,
        'cartCount' => count($cart)
    ]);
});

Route::post('/cart/remove', function (Illuminate\Http\Request $request) {
    $cart = session('cart', []);
    
    if (isset($cart[$request->index])) {
        array_splice($cart, $request->index, 1);
    }
    
    session(['cart' => $cart]);
    
    return redirect()->route('checkout');
});

Route::post('/shipping/save', function (Illuminate\Http\Request $request) {
    $shippingData = $request->all();
    session(['shipping' => $shippingData]);
    
    return response()->json([
        'success' => true
    ]);
});

Route::post('/order/complete', function (Illuminate\Http\Request $request) {
    $orderData = [
        'orderNumber' => 'RFM' . date('Ymd') . rand(1000, 9999),
        'orderDate' => now(),
        'cart' => session('cart', []),
        'shipping' => session('shipping', []),
        'paymentMethod' => $request->paymentMethod
    ];
    
    session(['order' => $orderData]);
    session(['paymentMethod' => $request->paymentMethod]);
    
    return response()->json([
        'success' => true,
        'orderNumber' => $orderData['orderNumber']
    ]);
});

Route::post('/cart/clear', function () {
    session()->forget('cart');
    
    return response()->json([
        'success' => true
    ]);
});


Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
