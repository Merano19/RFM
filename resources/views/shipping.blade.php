<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shipping Address - RFM Apparel</title>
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
        .form-group {
            margin-bottom: 18px;
        }
        .form-label {
            display: block;
            font-size: 14px;
            font-weight: 500;
            margin-bottom: 8px;
            color: #333;
        }
        .form-input, .form-select {
            width: 100%;
            padding: 12px;
            border: 1px solid #e0e0e0;
            border-radius: 6px;
            font-size: 14px;
            transition: border-color 0.3s ease;
            font-family: 'Poppins', sans-serif;
        }
        .form-input:focus, .form-select:focus {
            outline: none;
            border-color: #00E286;
        }
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }
        .form-textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #e0e0e0;
            border-radius: 6px;
            font-size: 14px;
            font-family: 'Poppins', sans-serif;
            resize: vertical;
            min-height: 80px;
        }
        .form-textarea:focus {
            outline: none;
            border-color: #00E286;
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
        .store-info {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 25px;
            border-left: 4px solid #00E286;
        }
        .store-info-title {
            font-size: 14px;
            font-weight: 600;
            color: #000;
            margin-bottom: 8px;
        }
        .store-info-text {
            font-size: 13px;
            color: #666;
            line-height: 1.6;
        }
        .shipping-option {
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 15px;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .shipping-option:hover {
            border-color: #00E286;
        }
        .shipping-option.selected {
            border-color: #00E286;
            background: #f0fdf7;
        }
        .shipping-radio {
            width: 20px;
            height: 20px;
            border-radius: 50%;
            border: 2px solid #e0e0e0;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .shipping-option.selected .shipping-radio {
            border-color: #00E286;
        }
        .shipping-radio-dot {
            width: 10px;
            height: 10px;
            border-radius: 50%;
            background: #00E286;
            display: none;
        }
        .shipping-option.selected .shipping-radio-dot {
            display: block;
        }
        .shipping-details {
            flex: 1;
        }
        .shipping-name {
            font-size: 14px;
            font-weight: 600;
            color: #000;
            margin-bottom: 4px;
        }
        .shipping-time {
            font-size: 12px;
            color: #666;
        }
        .shipping-price {
            font-size: 16px;
            font-weight: 600;
            color: #00E286;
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
            <div class="step active">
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
                <!-- Store Information -->
                <div class="store-info">
                    <div class="store-info-title">📍 Shipping From</div>
                    <div class="store-info-text">
                        <strong>RFM ADS</strong><br>
                        Lapu-Lapu City, Pajo<br>
                        Destination: Cebu
                    </div>
                </div>

                <!-- Shipping Address -->
                <h2 class="section-title">Shipping Address</h2>
                
                <form id="shippingForm">
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">First Name*</label>
                            <input type="text" id="firstName" class="form-input" placeholder="Michael" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Last Name*</label>
                            <input type="text" id="lastName" class="form-input" placeholder="Merano" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Phone Number*</label>
                        <div style="display: flex; gap: 10px;">
                            <select class="form-select" style="width: 100px;">
                                <option>PH +63</option>
                            </select>
                            <input type="tel" id="phone" class="form-input" placeholder="928 934 6421" required>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">State/Province*</label>
                            <select id="province" class="form-select" required>
                                <option value="">Select Province</option>
                                <option value="Cebu" selected>Cebu</option>
                                <option value="Manila">Manila</option>
                                <option value="Davao">Davao</option>
                                <option value="Bohol">Bohol</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-label">City/Municipality*</label>
                            <select id="city" class="form-select" required>
                                <option value="">Select City</option>
                                <option value="Lapu-Lapu City" selected>Lapu-Lapu City</option>
                                <option value="Cebu City">Cebu City</option>
                                <option value="Mandaue City">Mandaue City</option>
                                <option value="Talisay City">Talisay City</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Barangay*</label>
                        <select id="barangay" class="form-select" required>
                            <option value="">Select Barangay</option>
                            <option value="Agus" selected>Agus</option>
                            <option value="Pajo">Pajo</option>
                            <option value="Poblacion">Poblacion</option>
                            <option value="Mactan">Mactan</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Address Line 1*</label>
                        <input type="text" id="address1" class="form-input" placeholder="Agus, Deca Homes 1 Block 5 Lot 12" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Post/Zip Code*</label>
                        <input type="text" id="zipCode" class="form-input" placeholder="6015" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Note (Optional)</label>
                        <textarea id="note" class="form-textarea" placeholder="Phase/Suite/Unit/Floor, Landmark"></textarea>
                    </div>

                    <!-- Shipping Options -->
                    <h2 class="section-title" style="margin-top: 30px;">Choose Your Shipping Options</h2>
                    
                    <div class="shipping-option selected" onclick="selectShipping(this)">
                        <div class="shipping-radio">
                            <div class="shipping-radio-dot"></div>
                        </div>
                        <div class="shipping-details">
                            <div class="shipping-name">Standard Shipping - J&T Express</div>
                            <div class="shipping-time">Arrives between Dec 15 - Dec 18</div>
                        </div>
                        <div class="shipping-price">FREE</div>
                    </div>

                    <div style="margin-top: 20px; padding: 15px; background: #fff9e6; border-radius: 8px; border-left: 4px solid #ffc107;">
                        <div style="font-size: 13px; color: #856404;">
                            <strong>🚚 Shipping Information:</strong><br>
                            Your order will be handled by J&T Express for safe and fast delivery.
                        </div>
                    </div>
                </form>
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
                        foreach($cart as $item) {
                            $subtotal += $item['price'] * $item['quantity'];
                        }
                        $promotions = 0;
                        $coupon = 0;
                        $shipping = 0;
                        $total = $subtotal - $promotions - $coupon + $shipping;
                    @endphp
                    
                    <div class="summary-row">
                        <span class="label">Retail Price ({{ $cartCount }} items):</span>
                        <span class="value">₱{{ number_format($subtotal, 0) }}</span>
                    </div>
                    
                    <div class="summary-row">
                        <span class="label">Promotions:</span>
                        <span class="value" style="color: #FF6B6B;">-₱{{ number_format($promotions, 0) }}</span>
                    </div>
                    
                    <div class="summary-row">
                        <span class="label">Shipping (J&T Express):</span>
                        <span class="value" style="color: #00E286;">FREE</span>
                    </div>
                    
                    <div class="summary-row total">
                        <span class="label">Order Total:</span>
                        <span class="value">₱{{ number_format($total, 0) }}</span>
                    </div>

                    <div style="margin-top: 15px; padding-top: 15px; border-top: 1px solid #f0f0f0;">
                        <div style="font-size: 12px; color: #666; margin-bottom: 8px;">
                            🎁 Reward {{ floor($total * 0.1) }} RFM Points
                        </div>
                    </div>

                    <button class="checkout-btn" onclick="proceedToPayment()">
                        Continue to Payment
                        <div style="font-size: 12px; font-weight: 400; margin-top: 4px;">Next step →</div>
                    </button>

                    <button class="back-btn" onclick="window.location.href='/checkout'">
                        ← Back to Cart
                    </button>

                    <div style="font-size: 11px; color: #999; text-align: center; margin-top: 15px;">
                        By continuing, you agree to J&T Terms & Conditions
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function selectShipping(element) {
            // Remove selected class from all options
            document.querySelectorAll('.shipping-option').forEach(option => {
                option.classList.remove('selected');
            });
            // Add selected class to clicked option
            element.classList.add('selected');
        }

        function proceedToPayment() {
            // Validate form
            const form = document.getElementById('shippingForm');
            if (!form.checkValidity()) {
                form.reportValidity();
                return;
            }

            // Collect shipping data
            const shippingData = {
                firstName: document.getElementById('firstName').value,
                lastName: document.getElementById('lastName').value,
                phone: document.getElementById('phone').value,
                province: document.getElementById('province').value,
                city: document.getElementById('city').value,
                barangay: document.getElementById('barangay').value,
                address1: document.getElementById('address1').value,
                zipCode: document.getElementById('zipCode').value,
                note: document.getElementById('note').value,
                shippingMethod: 'J&T Express - Standard Shipping'
            };

            // Save to session via AJAX
            fetch('/shipping/save', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify(shippingData)
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    window.location.href = '/payment';
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Failed to save shipping information. Please try again.');
            });
        }
    </script>
</body>
</html>
