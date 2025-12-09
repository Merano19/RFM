<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Complete - RFM Apparel</title>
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
            max-width: 1200px;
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
            color: #00E286;
            font-size: 14px;
        }
        .step-number {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            background: #00E286;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            font-size: 14px;
            color: white;
        }
        .step-arrow {
            color: #00E286;
            margin: 0 -20px;
        }
        .success-banner {
            background: white;
            padding: 40px;
            border-radius: 12px;
            text-align: center;
            margin-bottom: 30px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }
        .success-icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, #00E286 0%, #00b86b 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            animation: scaleIn 0.5s ease-out;
        }
        @keyframes scaleIn {
            from {
                transform: scale(0);
            }
            to {
                transform: scale(1);
            }
        }
        .success-title {
            font-size: 28px;
            font-weight: 700;
            color: #000;
            margin-bottom: 10px;
        }
        .success-subtitle {
            font-size: 16px;
            color: #666;
            margin-bottom: 25px;
        }
        .order-number {
            display: inline-block;
            background: #f8f9fa;
            padding: 12px 24px;
            border-radius: 8px;
            font-size: 14px;
            color: #000;
            margin-bottom: 20px;
        }
        .order-number strong {
            color: #00E286;
            font-weight: 600;
        }
        .content-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 20px;
        }
        .info-card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }
        .card-title {
            font-size: 16px;
            font-weight: 600;
            color: #000;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .card-content {
            font-size: 14px;
            color: #666;
            line-height: 1.8;
        }
        .card-content strong {
            color: #000;
            font-weight: 500;
        }
        .tracking-container {
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
            margin-bottom: 20px;
        }
        .tracking-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            padding-bottom: 20px;
            border-bottom: 2px solid #f0f0f0;
        }
        .tracking-title {
            font-size: 18px;
            font-weight: 600;
            color: #000;
        }
        .tracking-number {
            font-size: 14px;
            color: #666;
        }
        .tracking-number strong {
            color: #00E286;
            font-weight: 600;
        }
        .tracking-steps {
            position: relative;
            padding-left: 40px;
        }
        .tracking-step {
            position: relative;
            padding-bottom: 30px;
        }
        .tracking-step:last-child {
            padding-bottom: 0;
        }
        .tracking-step::before {
            content: '';
            position: absolute;
            left: -28px;
            top: 0;
            bottom: -30px;
            width: 2px;
            background: #e0e0e0;
        }
        .tracking-step:last-child::before {
            display: none;
        }
        .tracking-dot {
            position: absolute;
            left: -35px;
            top: 0;
            width: 16px;
            height: 16px;
            border-radius: 50%;
            background: #e0e0e0;
        }
        .tracking-step.active .tracking-dot {
            background: #00E286;
            box-shadow: 0 0 0 4px rgba(0,226,134,0.2);
        }
        .tracking-step.completed .tracking-dot {
            background: #00E286;
        }
        .tracking-step.completed::before {
            background: #00E286;
        }
        .tracking-step-title {
            font-size: 15px;
            font-weight: 600;
            color: #000;
            margin-bottom: 4px;
        }
        .tracking-step.pending .tracking-step-title {
            color: #999;
        }
        .tracking-step-date {
            font-size: 12px;
            color: #666;
            margin-bottom: 6px;
        }
        .tracking-step-description {
            font-size: 13px;
            color: #666;
            line-height: 1.5;
        }
        .order-items {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
            margin-bottom: 20px;
        }
        .order-item {
            display: flex;
            gap: 15px;
            padding: 15px 0;
            border-bottom: 1px solid #f0f0f0;
        }
        .order-item:last-child {
            border-bottom: none;
        }
        .item-image {
            width: 80px;
            height: 80px;
            border-radius: 8px;
            object-fit: cover;
        }
        .item-details {
            flex: 1;
        }
        .item-name {
            font-size: 14px;
            font-weight: 500;
            color: #000;
            margin-bottom: 4px;
        }
        .item-variant {
            font-size: 12px;
            color: #999;
            margin-bottom: 8px;
        }
        .item-qty {
            font-size: 13px;
            color: #666;
        }
        .item-price {
            font-size: 16px;
            font-weight: 600;
            color: #000;
            text-align: right;
        }
        .price-summary {
            margin-top: 20px;
            padding-top: 20px;
            border-top: 2px solid #f0f0f0;
        }
        .price-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
            font-size: 14px;
        }
        .price-row.total {
            font-size: 18px;
            font-weight: 700;
            color: #00E286;
            margin-top: 15px;
            padding-top: 15px;
            border-top: 1px solid #f0f0f0;
        }
        .action-buttons {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            margin-top: 30px;
        }
        .btn {
            padding: 15px 30px;
            border-radius: 8px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-align: center;
            text-decoration: none;
            display: inline-block;
        }
        .btn-primary {
            background: #000;
            color: white;
            border: none;
        }
        .btn-primary:hover {
            background: #333;
        }
        .btn-secondary {
            background: white;
            color: #000;
            border: 2px solid #e0e0e0;
        }
        .btn-secondary:hover {
            border-color: #000;
        }
        .estimated-delivery {
            background: linear-gradient(135deg, #fff3cd 0%, #ffe69c 100%);
            padding: 20px;
            border-radius: 8px;
            text-align: center;
            margin-top: 20px;
        }
        .estimated-delivery-title {
            font-size: 14px;
            color: #856404;
            margin-bottom: 8px;
        }
        .estimated-delivery-date {
            font-size: 20px;
            font-weight: 700;
            color: #000;
        }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="checkout-header">
        <div style="max-width: 1200px; margin: 0 auto; display: flex; align-items: center; justify-content: space-between;">
            <a href="{{ route('dashboard') }}" style="cursor: pointer;">
                <img src="/images/Logo2.png" alt="RFM Apparel" style="height: 60px;">
            </a>
            <div style="display: flex; align-items: center; gap: 8px;">
                <svg width="16" height="16" fill="#00E286" viewBox="0 0 24 24">
                    <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/>
                </svg>
                <span style="color: #00E286; font-weight: 600; font-size: 14px;">Order Confirmed</span>
            </div>
        </div>
        
        <!-- Checkout Steps -->
        <div class="checkout-steps">
            <div class="step">
                <div class="step-number">✓</div>
                <span>Cart</span>
            </div>
            <div class="step-arrow">›</div>
            <div class="step">
                <div class="step-number">✓</div>
                <span>Place Order</span>
            </div>
            <div class="step-arrow">›</div>
            <div class="step">
                <div class="step-number">✓</div>
                <span>Pay</span>
            </div>
            <div class="step-arrow">›</div>
            <div class="step">
                <div class="step-number">✓</div>
                <span>Order Complete</span>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="checkout-container">
        <!-- Success Banner -->
        <div class="success-banner">
            <div class="success-icon">
                <svg width="40" height="40" fill="white" viewBox="0 0 24 24">
                    <path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/>
                </svg>
            </div>
            <h1 class="success-title">Order Placed Successfully!</h1>
            <p class="success-subtitle">Thank you for your purchase. Your order has been confirmed and will be shipped soon.</p>
            
            @php
                $order = session('order', []);
                $orderNumber = $order['orderNumber'] ?? 'RFM' . date('Ymd') . rand(1000, 9999);
                $trackingNumber = '903800455927'; // J&T tracking format
            @endphp
            
            <div class="order-number">
                Order Number: <strong>{{ $orderNumber }}</strong>
            </div>

            <div class="estimated-delivery">
                <div class="estimated-delivery-title">📦 Estimated Delivery Time</div>
                <div class="estimated-delivery-date">Dec 15, 2025 - Dec 18, 2025</div>
            </div>
        </div>

        <!-- Information Cards -->
        <div class="content-grid">
            <!-- Shipping Information -->
            <div class="info-card">
                <div class="card-title">
                    <span>📍</span> Shipping Address
                </div>
                <div class="card-content">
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
                    <strong>{{ $shipping['firstName'] ?? '' }} {{ $shipping['lastName'] ?? '' }}</strong><br>
                    {{ $shipping['phone'] ?? '' }}<br>
                    {{ $shipping['address1'] ?? '' }}<br>
                    {{ $shipping['barangay'] ?? '' }}, {{ $shipping['city'] ?? '' }}<br>
                    {{ $shipping['province'] ?? '' }} {{ $shipping['zipCode'] ?? '' }}
                </div>
            </div>

            <!-- Payment Information -->
            <div class="info-card">
                <div class="card-title">
                    <span>💳</span> Payment Method
                </div>
                <div class="card-content">
                    @php
                        $paymentMethod = session('paymentMethod', 'Cash on Delivery');
                        $paymentLabels = [
                            'cod' => 'Cash on Delivery',
                            'gcash' => 'GCash',
                            'grabpay' => 'GrabPay',
                            'card' => 'Credit/Debit Card',
                            'paypal' => 'PayPal'
                        ];
                        $paymentName = $paymentLabels[$paymentMethod] ?? 'Cash on Delivery';
                    @endphp
                    <strong>{{ $paymentName }}</strong><br>
                    @if($paymentMethod == 'cod')
                        Pay with cash when you receive your order
                    @else
                        Payment processed successfully
                    @endif
                    <br><br>
                    <strong>Shipping Method:</strong><br>
                    J&T Express - Standard Shipping (FREE)
                </div>
            </div>
        </div>

        <!-- J&T Tracking -->
        <div class="tracking-container">
            <div class="tracking-header">
                <div>
                    <div class="tracking-title">🚚 J&T Express Tracking</div>
                    <div class="tracking-number" style="margin-top: 8px;">
                        Tracking No: <strong>{{ $trackingNumber }}</strong>
                    </div>
                </div>
                <div style="text-align: right;">
                    <div style="font-size: 12px; color: #666; margin-bottom: 4px;">Estimated Delivery</div>
                    <div style="font-size: 16px; font-weight: 600; color: #00E286;">Dec 15-18, 2025</div>
                </div>
            </div>

            <div class="tracking-steps">
                <div class="tracking-step completed">
                    <div class="tracking-dot"></div>
                    <div class="tracking-step-title">Order Placed</div>
                    <div class="tracking-step-date">{{ date('M d, Y H:i') }}</div>
                    <div class="tracking-step-description">Your order has been received and confirmed</div>
                </div>

                <div class="tracking-step active">
                    <div class="tracking-dot"></div>
                    <div class="tracking-step-title">Order Processing</div>
                    <div class="tracking-step-date">Expected: Dec 11, 2025</div>
                    <div class="tracking-step-description">RFM ADS is preparing your items for shipment</div>
                </div>

                <div class="tracking-step pending">
                    <div class="tracking-dot"></div>
                    <div class="tracking-step-title">Shipped</div>
                    <div class="tracking-step-date">Expected: Dec 12, 2025</div>
                    <div class="tracking-step-description">Package handed over to J&T Express</div>
                </div>

                <div class="tracking-step pending">
                    <div class="tracking-dot"></div>
                    <div class="tracking-step-title">In Transit</div>
                    <div class="tracking-step-date">Expected: Dec 13-14, 2025</div>
                    <div class="tracking-step-description">Package is on the way to destination [Lapu-Lapu City → Cebu]</div>
                </div>

                <div class="tracking-step pending">
                    <div class="tracking-dot"></div>
                    <div class="tracking-step-title">Out for Delivery</div>
                    <div class="tracking-step-date">Expected: Dec 15, 2025</div>
                    <div class="tracking-step-description">Package is out for delivery by J&T courier</div>
                </div>

                <div class="tracking-step pending">
                    <div class="tracking-dot"></div>
                    <div class="tracking-step-title">Delivered</div>
                    <div class="tracking-step-date">Expected: Dec 15-18, 2025</div>
                    <div class="tracking-step-description">Package has been received by [{{ $shipping['firstName'] ?? 'Customer' }}]</div>
                </div>
            </div>

            <div style="margin-top: 25px; padding: 15px; background: #f8f9fa; border-radius: 8px;">
                <div style="font-size: 13px; color: #666;">
                    <strong style="color: #000;">📞 Need Help?</strong><br>
                    Contact J&T Express: <strong>2-8858-5858</strong> or visit their website for real-time tracking updates.
                </div>
            </div>
        </div>

        <!-- Order Items -->
        <div class="order-items">
            <div class="card-title" style="margin-bottom: 20px;">
                <span>📦</span> Order Items
            </div>

            @php
                $cart = session('cart', []);
                $subtotal = 0;
            @endphp

            @foreach($cart as $item)
            @php
                $itemTotal = $item['price'] * $item['quantity'];
                $subtotal += $itemTotal;
            @endphp
            <div class="order-item">
                <img src="/images/{{ $item['image'] }}" alt="{{ $item['name'] }}" class="item-image">
                <div class="item-details">
                    <div class="item-name">{{ $item['name'] }}</div>
                    <div class="item-variant">{{ $item['variant'] ?? 'Standard' }}</div>
                    <div class="item-qty">Quantity: {{ $item['quantity'] }}</div>
                </div>
                <div class="item-price">₱{{ number_format($itemTotal, 0) }}</div>
            </div>
            @endforeach

            <!-- Price Summary -->
            <div class="price-summary">
                <div class="price-row">
                    <span>Subtotal:</span>
                    <span>₱{{ number_format($subtotal, 0) }}</span>
                </div>
                <div class="price-row">
                    <span>Shipping Fee:</span>
                    <span style="color: #00E286;">FREE</span>
                </div>
                <div class="price-row">
                    <span>Promotions:</span>
                    <span style="color: #FF6B6B;">-₱0</span>
                </div>
                <div class="price-row total">
                    <span>Total Amount:</span>
                    <span>₱{{ number_format($subtotal, 0) }}</span>
                </div>

                <div style="margin-top: 15px; padding: 12px; background: #f0fdf7; border-radius: 6px; text-align: center;">
                    <span style="font-size: 14px; color: #00875a;">
                        🎁 You've earned <strong>{{ floor($subtotal * 0.1) }} RFM Points</strong> from this order!
                    </span>
                </div>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="action-buttons">
            <a href="{{ route('dashboard') }}" class="btn btn-primary">
                Continue Shopping
            </a>
            <button class="btn btn-secondary" onclick="window.print()">
                Download Invoice
            </button>
        </div>
    </div>

    <script>
        // Clear cart after order completion
        @if(count($cart) > 0)
        fetch('/cart/clear', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            }
        });
        @endif
    </script>
</body>
</html>
