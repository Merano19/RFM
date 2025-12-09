<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment - RFM Apparel</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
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
        .step.completed {
            color: #00E286;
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
        .step.completed .step-number {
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
        .payment-method-card {
            border: 2px solid #e0e0e0;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 15px;
            cursor: pointer;
            transition: all 0.3s ease;
            position: relative;
        }
        .payment-method-card:hover {
            border-color: #00E286;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0,226,134,0.1);
        }
        .payment-method-card.selected {
            border-color: #00E286;
            background: #f0fdf7;
            box-shadow: 0 4px 12px rgba(0,226,134,0.15);
        }
        .payment-method-card.selected::after {
            content: '✓';
            position: absolute;
            top: 15px;
            right: 15px;
            background: #00E286;
            color: white;
            width: 24px;
            height: 24px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
            font-weight: bold;
        }
        .payment-header {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 10px;
        }
        .payment-icon {
            width: 50px;
            height: 50px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #f8f9fa;
        }
        .payment-icon img {
            max-width: 40px;
            max-height: 40px;
            object-fit: contain;
        }
        .payment-name {
            font-size: 16px;
            font-weight: 600;
            color: #000;
        }
        .payment-description {
            font-size: 13px;
            color: #666;
            margin-top: 8px;
            line-height: 1.5;
        }
        .payment-badge {
            display: inline-block;
            background: #fff3cd;
            color: #856404;
            font-size: 11px;
            padding: 4px 8px;
            border-radius: 4px;
            font-weight: 500;
            margin-top: 8px;
        }
        .payment-badge.recommended {
            background: #d1f4e0;
            color: #00875a;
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
        .summary-item {
            display: flex;
            gap: 12px;
            padding: 12px 0;
            border-bottom: 1px solid #f0f0f0;
        }
        .summary-item-image {
            width: 60px;
            height: 60px;
            border-radius: 6px;
            object-fit: cover;
        }
        .summary-item-details {
            flex: 1;
        }
        .summary-item-name {
            font-size: 13px;
            font-weight: 500;
            color: #000;
            margin-bottom: 4px;
        }
        .summary-item-qty {
            font-size: 12px;
            color: #666;
        }
        .summary-item-price {
            font-size: 14px;
            font-weight: 600;
            color: #000;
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
        .checkout-btn:disabled {
            background: #ccc;
            cursor: not-allowed;
        }
        .back-btn {
            width: 100%;
            padding: 15px;
            background: white;
            color: #000;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 15px;
        }
        .back-btn:hover {
            border-color: #000;
        }
        .shipping-address-box {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 25px;
            border-left: 4px solid #00E286;
        }
        .shipping-address-title {
            font-size: 14px;
            font-weight: 600;
            color: #000;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .shipping-address-text {
            font-size: 13px;
            color: #666;
            line-height: 1.6;
        }
        .change-link {
            font-size: 13px;
            color: #00E286;
            text-decoration: none;
            font-weight: 500;
        }
        .change-link:hover {
            text-decoration: underline;
        }
        .promo-banner {
            background: linear-gradient(135deg, #00E286 0%, #00b86b 100%);
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            color: white;
            text-align: center;
            font-size: 14px;
            font-weight: 500;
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
            <div class="step completed">
                <div class="step-number">✓</div>
                <span>Cart</span>
            </div>
            <div class="step-arrow">›</div>
            <div class="step completed">
                <div class="step-number">✓</div>
                <span>Place Order</span>
            </div>
            <div class="step-arrow">›</div>
            <div class="step active">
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
                    🔒 Your payment information is secure and encrypted
                </div>

                <!-- Shipping Address Review -->
                <div class="shipping-address-box">
                    <div class="shipping-address-title">
                        <span>📍 Shipping To</span>
                        <a href="/shipping" class="change-link">Change</a>
                    </div>
                    <div class="shipping-address-text">
                        @php
                            $shipping = session('shipping', [
                                'firstName' => 'Michael',
                                'lastName' => 'Merano',
                                'phone' => '928 934 6421',
                                'address1' => 'Agus, Deca Homes 1 Block 5 Lot 12',
                                'barangay' => 'Agus',
                                'city' => 'Lapu-Lapu City',
                                'province' => 'Cebu',
                                'zipCode' => '6015'
                            ]);
                        @endphp
                        <strong>{{ $shipping['firstName'] ?? 'Guest' }} {{ $shipping['lastName'] ?? '' }}</strong><br>
                        {{ $shipping['phone'] ?? '' }}<br>
                        {{ $shipping['address1'] ?? '' }}, {{ $shipping['barangay'] ?? '' }}<br>
                        {{ $shipping['city'] ?? '' }}, {{ $shipping['province'] ?? '' }} {{ $shipping['zipCode'] ?? '' }}
                    </div>
                </div>

                <!-- Payment Methods -->
                <h2 class="section-title">Payment Method</h2>

                <!-- Cash on Delivery -->
                <div class="payment-method-card selected" id="cod" onclick="selectPayment('cod')">
                    <div class="payment-header">
                        <div class="payment-icon">
                            <span style="font-size: 24px;">💵</span>
                        </div>
                        <div>
                            <div class="payment-name">Cash on Delivery</div>
                            <span class="payment-badge recommended">Recommended</span>
                        </div>
                    </div>
                    <div class="payment-description">
                        Pay with cash when you receive your order. Available for all locations.
                    </div>
                </div>

                <!-- GCash -->
                <div class="payment-method-card" id="gcash" onclick="selectPayment('gcash')">
                    <div class="payment-header">
                        <div class="payment-icon">
                            <img src="/images/gcash.png" alt="GCash">
                        </div>
                        <div>
                            <div class="payment-name">GCash</div>
                        </div>
                    </div>
                    <div class="payment-description">
                        Pay securely using your GCash account. Instant confirmation.
                    </div>
                </div>

                <!-- GrabPay -->
                <div class="payment-method-card" id="grabpay" onclick="selectPayment('grabpay')">
                    <div class="payment-header">
                        <div class="payment-icon">
                            <img src="/images/grab.png" alt="GrabPay">
                        </div>
                        <div>
                            <div class="payment-name">GrabPay</div>
                        </div>
                    </div>
                    <div class="payment-description">
                        Use your GrabPay wallet for a quick and secure checkout.
                    </div>
                </div>

                <!-- Credit/Debit Card -->
                <div class="payment-method-card" id="card" onclick="selectPayment('card')">
                    <div class="payment-header">
                        <div class="payment-icon">
                            <img src="/images/visa.jpg" alt="Card" style="max-width: 30px;">
                        </div>
                        <div>
                            <div class="payment-name">Credit/Debit Card</div>
                        </div>
                    </div>
                    <div class="payment-description">
                        We accept Visa, Mastercard, and other major credit cards.
                    </div>
                </div>

                <!-- PayPal -->
                <div class="payment-method-card" id="paypal" onclick="selectPayment('paypal')">
                    <div class="payment-header">
                        <div class="payment-icon">
                            <img src="/images/paypal.png" alt="PayPal">
                        </div>
                        <div>
                            <div class="payment-name">PayPal</div>
                        </div>
                    </div>
                    <div class="payment-description">
                        The safer, easier way to pay online.
                    </div>
                </div>

                <!-- Security Notice -->
                <div style="margin-top: 25px; padding: 15px; background: #f8f9fa; border-radius: 8px;">
                    <div style="font-size: 13px; color: #666; line-height: 1.6;">
                        <strong style="color: #000;">🔒 Secure Payment</strong><br>
                        All transactions are encrypted and secure. Your payment information is never stored on our servers.
                    </div>
                </div>
            </div>

            <!-- Right Section -->
            <div class="checkout-right">
                <!-- Order Summary -->
                <div class="order-summary">
                    <h3 class="section-title">Order Summary</h3>
                    
                    @php
                        $cart = session('cart', []);
                        $cartCount = count($cart);
                        $subtotal = 0;
                    @endphp
                    
                    <!-- Order Items -->
                    <div style="margin-bottom: 20px;">
                        @foreach($cart as $item)
                        @php
                            $subtotal += $item['price'] * $item['quantity'];
                        @endphp
                        <div class="summary-item">
                            <img src="/images/{{ $item['image'] }}" alt="Product" class="summary-item-image">
                            <div class="summary-item-details">
                                <div class="summary-item-name">{{ $item['name'] }}</div>
                                <div class="summary-item-qty">Qty: {{ $item['quantity'] }}</div>
                            </div>
                            <div class="summary-item-price">₱{{ number_format($item['price'] * $item['quantity'], 0) }}</div>
                        </div>
                        @endforeach
                    </div>
                    
                    @php
                        $promotions = 0;
                        $coupon = 0;
                        $shipping = 0;
                        $total = $subtotal - $promotions - $coupon + $shipping;
                    @endphp
                    
                    <div class="summary-row">
                        <span class="label">Subtotal ({{ $cartCount }} items):</span>
                        <span class="value">₱{{ number_format($subtotal, 0) }}</span>
                    </div>
                    
                    <div class="summary-row">
                        <span class="label">Shipping (J&T Express):</span>
                        <span class="value" style="color: #00E286;">FREE</span>
                    </div>
                    
                    <div class="summary-row total">
                        <span class="label">Total Amount:</span>
                        <span class="value">₱{{ number_format($total, 0) }}</span>
                    </div>

                    <div style="margin-top: 15px; padding-top: 15px; border-top: 1px solid #f0f0f0;">
                        <div style="font-size: 12px; color: #666;">
                            🎁 You'll earn <strong style="color: #00E286;">{{ floor($total * 0.1) }} RFM Points</strong> from this order
                        </div>
                    </div>

                    <button class="checkout-btn" onclick="completeOrder()">
                        Place Order - ₱{{ number_format($total, 0) }}
                        <div style="font-size: 12px; font-weight: 400; margin-top: 4px;">Complete Purchase</div>
                    </button>

                    <button class="back-btn" onclick="window.location.href='/shipping'">
                        ← Back to Shipping
                    </button>

                    <div style="font-size: 11px; color: #999; text-align: center; margin-top: 15px; line-height: 1.5;">
                        By placing your order, you agree to RFM's Privacy Policy and Terms & Conditions
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        let selectedPaymentMethod = 'cod';

        function selectPayment(method) {
            // Remove selected class from all cards
            document.querySelectorAll('.payment-method-card').forEach(card => {
                card.classList.remove('selected');
            });
            
            // Add selected class to clicked card
            document.getElementById(method).classList.add('selected');
            selectedPaymentMethod = method;
        }

        function completeOrder() {
            // Prepare order data
            const orderData = {
                paymentMethod: selectedPaymentMethod
            };

            // Save payment method and create order
            fetch('/order/complete', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify(orderData)
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    window.location.href = '/order-complete';
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Failed to complete order. Please try again.');
            });
        }
    </script>
</body>
</html>
