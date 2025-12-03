<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - RFM Apparel</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }
        body {
            background: #f5f5f5;
        }
        .checkout-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 20px;
        }
        .checkout-header {
            background: white;
            padding: 20px 40px;
            border-bottom: 1px solid #e5e5e5;
            margin-bottom: 30px;
        }
        .checkout-steps {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 40px;
            margin-top: 20px;
        }
        .step {
            display: flex;
            align-items: center;
            gap: 10px;
            color: #999;
            font-size: 14px;
        }
        .step.active {
            color: #000;
            font-weight: 600;
        }
        .step-number {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            background: #e5e5e5;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            font-size: 14px;
        }
        .step.active .step-number {
            background: #00E286;
            color: white;
        }
        .step-arrow {
            color: #ccc;
            margin: 0 -20px;
        }
        .checkout-content {
            display: grid;
            grid-template-columns: 1fr 400px;
            gap: 30px;
        }
        .checkout-left {
            background: white;
            padding: 30px;
            border-radius: 8px;
        }
        .section-title {
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 20px;
            color: #000;
        }
        .cart-item {
            display: flex;
            gap: 15px;
            padding: 15px 0;
            border-bottom: 1px solid #f0f0f0;
        }
        .cart-item:last-child {
            border-bottom: none;
        }
        .item-image {
            width: 80px;
            height: 80px;
            border-radius: 8px;
            object-fit: cover;
            background: #f5f5f5;
        }
        .item-details {
            flex: 1;
        }
        .item-name {
            font-size: 14px;
            font-weight: 500;
            color: #000;
            margin-bottom: 5px;
        }
        .item-variant {
            font-size: 12px;
            color: #999;
            margin-bottom: 8px;
        }
        .item-price {
            font-size: 16px;
            font-weight: 600;
            color: #000;
        }
        .item-qty {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-top: 10px;
        }
        .qty-btn {
            width: 24px;
            height: 24px;
            border: 1px solid #e0e0e0;
            border-radius: 4px;
            background: white;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
        }
        .qty-input {
            width: 40px;
            text-align: center;
            border: 1px solid #e0e0e0;
            border-radius: 4px;
            padding: 4px;
            font-size: 14px;
        }
        .checkout-right {
            position: sticky;
            top: 20px;
            height: fit-content;
        }
        .order-summary {
            background: white;
            padding: 25px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        .summary-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 12px;
            font-size: 14px;
        }
        .summary-row.total {
            padding-top: 12px;
            border-top: 1px solid #f0f0f0;
            margin-top: 12px;
            font-size: 16px;
            font-weight: 600;
        }
        .summary-row .label {
            color: #666;
        }
        .summary-row .value {
            color: #000;
            font-weight: 500;
        }
        .summary-row.total .value {
            color: #00E286;
            font-size: 20px;
        }
        .savings {
            color: #00E286;
            font-size: 13px;
            text-align: right;
            margin-top: 5px;
        }
        .checkout-btn {
            width: 100%;
            padding: 15px;
            background: #000;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        .checkout-btn:hover {
            background: #333;
        }
        .coupon-section {
            background: #fff9e6;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .coupon-text {
            font-size: 13px;
            color: #856404;
        }
        .coupon-amount {
            font-weight: 600;
            color: #00E286;
        }
        .payment-methods {
            background: white;
            padding: 25px;
            border-radius: 8px;
        }
        .payment-title {
            font-size: 16px;
            font-weight: 600;
            margin-bottom: 15px;
        }
        .payment-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 12px;
        }
        .payment-method {
            border: 1px solid #e0e0e0;
            border-radius: 6px;
            padding: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s ease;
            background: white;
        }
        .payment-method:hover {
            border-color: #00E286;
            transform: translateY(-2px);
            box-shadow: 0 2px 8px rgba(0,226,134,0.1);
        }
        .payment-method img {
            height: 24px;
            width: auto;
            object-fit: contain;
        }
        .secure-checkout {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            margin-top: 15px;
            font-size: 13px;
            color: #00E286;
        }
        .shipping-info {
            margin-bottom: 30px;
        }
        .form-group {
            margin-bottom: 15px;
        }
        .form-label {
            display: block;
            font-size: 14px;
            font-weight: 500;
            margin-bottom: 8px;
            color: #333;
        }
        .form-input {
            width: 100%;
            padding: 12px;
            border: 1px solid #e0e0e0;
            border-radius: 6px;
            font-size: 14px;
            transition: border-color 0.3s ease;
        }
        .form-input:focus {
            outline: none;
            border-color: #00E286;
        }
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }
        .promo-banner {
            background: linear-gradient(135deg, #00E286 0%, #00b86b 100%);
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            color: white;
            text-align: center;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="checkout-header">
        <div style="max-width: 1400px; margin: 0 auto; display: flex; align-items: center; justify-content: space-between;">
            <a href="{{ route('dashboard') }}" style="cursor: pointer;">
                <img src="/images/Logo2.png" alt="RFM Apparel" style="height: 60px;">
            </a>
            <div style="display: flex; align-items: center; gap: 8px;">
                <svg width="16" height="16" fill="#00E286" viewBox="0 0 24 24">
                    <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/>
                </svg>
                <span style="color: #00E286; font-weight: 600; font-size: 14px;">Secure Checkout</span>
            </div>
        </div>
        
        <!-- Checkout Steps -->
        <div class="checkout-steps">
            <div class="step active">
                <div class="step-number">1</div>
                <span>Cart</span>
            </div>
            <div class="step-arrow">›</div>
            <div class="step">
                <div class="step-number">2</div>
                <span>Place Order</span>
            </div>
            <div class="step-arrow">›</div>
            <div class="step">
                <div class="step-number">3</div>
                <span>Pay</span>
            </div>
            <div class="step-arrow">›</div>
            <div class="step">
                <div class="step-number">4</div>
                <span>Order Complete</span>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="checkout-container">
        <div class="checkout-content">
            <!-- Left Section -->
            <div class="checkout-left">
                <!-- Promo Banner -->
                <div class="promo-banner">
                    ✓ Enjoy Free Shipping! Checkout now!
                </div>

                <!-- All Items Section -->
                <div style="margin-bottom: 30px;">
                    @php
                        $cart = session('cart', []);
                        $cartCount = count($cart);
                    @endphp
                    
                    <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 15px;">
                        <h2 class="section-title">ALL ITEMS ({{ $cartCount }})</h2>
                        <span style="font-size: 13px; color: #00E286; font-weight: 500;">🎁 100 Points If Late</span>
                    </div>

                    @if($cartCount > 0)
                        @foreach($cart as $index => $item)
                        <div class="cart-item">
                            <img src="/images/{{ $item['image'] }}" alt="Product" class="item-image">
                            <div class="item-details">
                                <div class="item-name">{{ $item['name'] }}</div>
                                <div class="item-variant">{{ $item['variant'] ?? 'Standard' }}</div>
                                <div class="item-price">₱{{ number_format($item['price'], 0) }}</div>
                            </div>
                            <div class="item-qty">
                                <span style="font-size: 12px; color: #666;">Qty:</span>
                                <button class="qty-btn" onclick="updateQuantity({{ $index }}, -1)">-</button>
                                <input type="number" value="{{ $item['quantity'] }}" class="qty-input" readonly>
                                <button class="qty-btn" onclick="updateQuantity({{ $index }}, 1)">+</button>
                                <button class="qty-btn" onclick="removeItem({{ $index }})" style="margin-left: 10px; color: #FF6B6B;">🗑</button>
                            </div>
                        </div>
                        @endforeach
                    @else
                        <div style="text-align: center; padding: 40px; color: #999;">
                            <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" style="margin: 0 auto 15px;">
                                <circle cx="9" cy="21" r="1"></circle>
                                <circle cx="20" cy="21" r="1"></circle>
                                <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
                            </svg>
                            <p style="font-size: 16px; margin-bottom: 8px;">Your cart is empty</p>
                            <p style="font-size: 14px; color: #ccc;">Add some products to get started!</p>
                            <a href="/dashboard" style="display: inline-block; margin-top: 20px; padding: 12px 30px; background: #00E286; color: white; text-decoration: none; border-radius: 6px; font-weight: 500;">Continue Shopping</a>
                        </div>
                    @endif
                </div>

                <!-- Shipping Information -->
                <div class="shipping-info">
                    <h2 class="section-title">Shipping Information</h2>
                    
                    <div class="form-group">
                        <label class="form-label">Full Name</label>
                        <input type="text" class="form-input" placeholder="Enter your full name">
                    </div>

                    <div class="form-group">
                        <label class="form-label">Phone Number</label>
                        <input type="tel" class="form-input" placeholder="+63 900 000 0000">
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">Province</label>
                            <select class="form-input">
                                <option>Select Province</option>
                                <option>Cebu</option>
                                <option>Manila</option>
                                <option>Davao</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-label">City</label>
                            <select class="form-input">
                                <option>Select City</option>
                                <option>Cebu City</option>
                                <option>Mandaue</option>
                                <option>Lapu-Lapu</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Complete Address</label>
                        <textarea class="form-input" rows="3" placeholder="House No., Street, Barangay"></textarea>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Postal Code</label>
                        <input type="text" class="form-input" placeholder="6000">
                    </div>
                </div>
            </div>

            <!-- Right Section -->
            <div class="checkout-right">
                <!-- Coupon Section -->
                <div class="coupon-section">
                    <div>
                        <div class="coupon-text">✓ Use coupon now to save <span class="coupon-amount">₱200</span></div>
                    </div>
                </div>

                <!-- Order Summary -->
                <div class="order-summary">
                    <h3 class="section-title">Order Summary</h3>
                    
                    @php
                        $subtotal = 0;
                        foreach($cart as $item) {
                            $subtotal += $item['price'] * $item['quantity'];
                        }
                        $promotions = 0;
                        $coupon = 0;
                        $total = $subtotal - $promotions - $coupon;
                        $saved = $promotions + $coupon;
                    @endphp
                    
                    <div class="summary-row">
                        <span class="label">Retail Price:</span>
                        <span class="value">₱{{ number_format($subtotal, 0) }}</span>
                    </div>
                    
                    <div class="summary-row">
                        <span class="label">Promotions:</span>
                        <span class="value" style="color: #FF6B6B;">-₱{{ number_format($promotions, 0) }}</span>
                    </div>
                    
                    <div class="summary-row">
                        <span class="label">Coupon:</span>
                        <span class="value" style="color: #FF6B6B;">-₱{{ number_format($coupon, 0) }}</span>
                    </div>

                    <div class="summary-row">
                        <span class="label">Shipping:</span>
                        <span class="value" style="color: #00E286;">FREE</span>
                    </div>
                    
                    <div class="summary-row total">
                        <span class="label">Estimated Price:</span>
                        <span class="value">₱{{ number_format($total, 0) }}</span>
                    </div>
                    
                    @if($saved > 0)
                    <div class="savings">Saved ₱{{ number_format($saved, 0) }}</div>
                    @endif

                    <div style="margin-top: 15px; padding-top: 15px; border-top: 1px solid #f0f0f0;">
                        <div style="font-size: 12px; color: #666; margin-bottom: 8px;">Reward 42 RFM Points⭕</div>
                    </div>

                    <button class="checkout-btn" style="margin-top: 20px;" {{ $cartCount == 0 ? 'disabled' : '' }}>
                        Checkout Now ({{ $cartCount }})
                        <div style="font-size: 12px; font-weight: 400; margin-top: 4px;">💰 Coupon Savings!</div>
                    </button>

                    <div style="font-size: 11px; color: #999; text-align: center; margin-top: 10px;">
                        Apply a Coupon Code, RFM Points on the next step
                    </div>
                </div>

                <!-- Payment Methods -->
                <div class="payment-methods">
                    <div class="payment-title">We Accept</div>
                    <div class="payment-grid">
                        <div class="payment-method">
                            <img src="/images/paypal.png" alt="PayPal">
                        </div>
                        <div class="payment-method">
                            <img src="/images/visa.jpg" alt="Visa">
                        </div>
                        <div class="payment-method">
                            <img src="/images/mastercard.png" alt="Mastercard">
                        </div>
                        <div class="payment-method">
                            <img src="/images/gcash.png" alt="GCash">
                        </div>
                        <div class="payment-method">
                            <img src="/images/grab.png" alt="GrabPay">
                        </div>
                        <div class="payment-method">
                            <span style="font-size: 12px; color: #666;">Cash</span>
                        </div>
                    </div>
                    <div class="secure-checkout">
                        <svg width="14" height="14" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M18 8h-1V6c0-2.76-2.24-5-5-5S7 3.24 7 6v2H6c-1.1 0-2 .9-2 2v10c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2V10c0-1.1-.9-2-2-2zm-6 9c-1.1 0-2-.9-2-2s.9-2 2-2 2 .9 2 2-.9 2-2 2zm3.1-9H8.9V6c0-1.71 1.39-3.1 3.1-3.1 1.71 0 3.1 1.39 3.1 3.1v2z"/>
                        </svg>
                        <span>Secure Checkout</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Update quantity function
        function updateQuantity(index, change) {
            fetch('/cart/update', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    index: index,
                    change: change
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    window.location.reload();
                }
            })
            .catch(error => console.error('Error:', error));
        }

        // Remove item function
        function removeItem(index) {
            if (confirm('Remove this item from cart?')) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = '/cart/remove';
                
                const csrfInput = document.createElement('input');
                csrfInput.type = 'hidden';
                csrfInput.name = '_token';
                csrfInput.value = '{{ csrf_token() }}';
                
                const indexInput = document.createElement('input');
                indexInput.type = 'hidden';
                indexInput.name = 'index';
                indexInput.value = index;
                
                form.appendChild(csrfInput);
                form.appendChild(indexInput);
                document.body.appendChild(form);
                form.submit();
            }
        }
    </script>
</body>
</html>
