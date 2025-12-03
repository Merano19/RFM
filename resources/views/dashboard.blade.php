<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth" id="top">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Dashboard - RFM Apparel</title>
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen overflow-y-scroll relative" style="font-family: 'Poppins', sans-serif;">
        <!-- Gradient image at the very back (z-0) -->
        <div class="absolute left-0 z-0" style="top: -8vh; height: 100vh; width: 90%; background-image: url('/images/gradient.png'); background-size: cover; background-position: center; border-radius: 109px;"></div>
        
        <!-- Background image (z-10) -->
        <div class="absolute top-0 left-0 z-10" style="height: 92vh; width: 100%; background-image: url('/images/background.png'); background-size: cover; background-position: center;"></div>
        
        <!-- Layered background on the right (z-20) -->
        <div class="absolute top-0 right-0 z-20 flex justify-end" style="height: 92vh; width: 100%;">
            <img src="/images/layeredBG.png" alt="" class="h-full w-1/2 object-cover">
        </div>
        
        <!-- Top navigation bar (z-1000) -->
        <div class="fixed" style="z-index: 1000; top: 20px; left: 50%; transform: translateX(-50%); width: 1700px; height: 80px; background-image: url('/images/Top2.png'); background-size: 100% 100%; background-repeat: no-repeat;"></div>
        
        <!-- Logo on top of navigation bar (z-1100) -->
        <a href="javascript:void(0)" id="scrollToTop" class="fixed" style="z-index: 1100; left: 200px; top: 25px; cursor: pointer;">
            <img src="/images/Logo2.png" alt="RFM Logo" style="width: 60px; height: 60px;">
        </a>
        
        <!-- Navigation Menu (z-1100) -->
        <nav class="fixed" style="z-index: 1100; left: 350px; top: 45px;">
            <ul style="display: flex; gap: 40px; list-style: none; margin: 0; padding: 0;">
                <li>
                    <a href="#categories" style="font-size: 16px; font-weight: 700; color: white; text-decoration: none; cursor: pointer;">
                        Categories
                    </a>
                </li>
                <li>
                    <a href="#products" style="font-size: 16px; font-weight: 700; color: white; text-decoration: none; cursor: pointer;">
                        Products
                    </a>
                </li>
                <li>
                    <a href="#how-it-works" style="font-size: 16px; font-weight: 700; color: white; text-decoration: none; cursor: pointer;">
                        How it Works
                    </a>
                </li>
                <li>
                    <a href="#pricing" style="font-size: 16px; font-weight: 700; color: white; text-decoration: none; cursor: pointer;">
                        Pricing
                    </a>
                </li>
                <li>
                    <a href="#gallery" style="font-size: 16px; font-weight: 700; color: white; text-decoration: none; cursor: pointer;">
                        Gallery
                    </a>
                </li>
            </ul>
        </nav>
        
        <!-- User Dropdown (z-1100) - Replaces Log In button -->
        <div class="fixed" style="z-index: 1100; right: 300px; top: 35px;">
            <div style="position: relative;">
                <!-- Username Button -->
                <button id="userDropdownBtn" style="font-size: 16px; font-weight: 700; color: white; text-decoration: none; cursor: pointer; background: none; border: none; padding: 10px 15px;">
                    {{ Auth::user()->name }}
                </button>
                
                <!-- Dropdown Menu -->
                <div id="userDropdownMenu" style="display: none; position: absolute; top: 100%; right: 0; background-color: white; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); min-width: 150px; margin-top: 5px; z-index: 100;">
                    <a href="{{ route('profile.edit') }}" style="display: block; padding: 12px 20px; color: #249B57; text-decoration: none; font-size: 14px; font-weight: 600; border-bottom: 1px solid #f0f0f0;">
                        Profile
                    </a>
                    <form method="POST" action="{{ route('logout') }}" style="margin: 0;">
                        @csrf
                        <button type="submit" style="display: block; width: 100%; text-align: left; padding: 12px 20px; color: #249B57; text-decoration: none; font-size: 14px; font-weight: 600; background: none; border: none; cursor: pointer;">
                            Logout
                        </button>
                    </form>
                </div>
            </div>
        </div>
        
        <!-- Shopping cart bag on navigation bar (z-1100) - Fixed position -->
        <a href="{{ route('checkout') }}" class="fixed" style="z-index: 1100; right: 200px; top: 40px; cursor: pointer; position: fixed;">
            <img src="/images/Bag.png" alt="Shopping Cart" style="width: 60px; height: auto;">
            <!-- Cart Count Badge -->
            @php
                $cartCount = count(session('cart', []));
            @endphp
            @if($cartCount > 0)
            <div id="cartBadge" style="position: absolute; top: -5px; right: -5px; background: #FF6B6B; color: white; border-radius: 50%; width: 24px; height: 24px; display: flex; align-items: center; justify-content: center; font-size: 12px; font-weight: 700; border: 2px solid white;">
                {{ $cartCount }}
            </div>
            @endif
        </a>
        
        <!-- Heading and Subheading Section (z-30) -->
        <div class="absolute" style="left: 150px; top: 250px; z-index: 30; max-width: 750px;">
            <!-- Main Heading -->
            <h1 style="font-size: 48px; font-weight: 800; color: white; line-height: 1.2; margin-bottom: 20px;">
                Your Go-To Print & Advertising Hub in the City
            </h1>
            
            <!-- Subheading 1 -->
            <p style="font-size: 16px; font-weight: 400; color: white; margin-bottom: 15px; line-height: 1.5;">
                From Large Format Printing to IDs, Stickers, and Signage — We've Got You Covered!
            </p>
            
            <!-- Subheading 2 - Clickable Address -->
            <a href="https://maps.app.goo.gl/oThjimV1rqeYaqMd9" target="_blank" style="font-size: 16px; font-weight: 400; color: white; text-decoration: underline; display: inline-block; line-height: 1.5; margin-bottom: 30px;">
                404 M.L. Quezon National Highway, Lapu-Lapu, 6015 Cebu
            </a>
            
            <!-- Action Buttons -->
            <div style="display: flex; gap: 20px; margin-top: 30px;">
                <button style="padding: 15px 40px; background-color: #00E286; color: white; font-size: 16px; font-weight: 500; border: 2px solid white; border-radius: 8px; cursor: pointer; font-family: 'Poppins', sans-serif;">
                    Start Designing
                </button>
                <button style="padding: 15px 40px; background-color: #00E286; color: white; font-size: 16px; font-weight: 500; border: 2px solid white; border-radius: 8px; cursor: pointer; font-family: 'Poppins', sans-serif;">
                    Upload your file
                </button>
            </div>
        </div>
        
        <!-- T-shirt image (gemi.png) -->
        <div class="absolute" style="left: 1355px; top: 225px; z-index: 30;">
            <img src="/images/gemi.png" alt="T-shirt" style="width: 500px; height: auto;">
        </div>
        
        <!-- Shadow below t-shirt (shadow.png) -->
        <div class="absolute" style="left: 1475px; top: 700px; z-index: 25;">
            <img src="/images/shadow.png" alt="Shadow" style="width: 250px; height: auto;">
        </div>
        
        <!-- Circle 1 (x=1350px, y=260px, z=31) -->
        <a href="javascript:void(0)" class="absolute" style="left: 1350px; top: 260px; z-index: 31; display: block; width: 50px; height: 50px; border-radius: 50%; background: white; box-shadow: 0 2px 8px rgba(0,0,0,0.08); cursor: pointer;"></a>
        
        <!-- Circle 2 (x=1290px, y=330px, z=31) -->
        <a href="javascript:void(0)" class="absolute" style="left: 1290px; top: 330px; z-index: 31; display: block; width: 50px; height: 50px; border-radius: 50%; background: white; box-shadow: 0 2px 8px rgba(0,0,0,0.08); cursor: pointer;"></a>
        
        <!-- Circle 3 (x=1250px, y=430px, z=31) -->
        <a href="javascript:void(0)" class="absolute" style="left: 1250px; top: 430px; z-index: 31; display: block; width: 50px; height: 50px; border-radius: 50%; background: white; box-shadow: 0 2px 8px rgba(0,0,0,0.08); cursor: pointer;"></a>
        
        <!-- Circle 4 (x=1290px, y=530px, z=31) -->
        <a href="javascript:void(0)" class="absolute" style="left: 1290px; top: 530px; z-index: 31; display: block; width: 50px; height: 50px; border-radius: 50%; background: white; box-shadow: 0 2px 8px rgba(0,0,0,0.08); cursor: pointer;"></a>
        
        <!-- Circle 5 (x=1350px, y=620px, z=31) -->
        <a href="javascript:void(0)" class="absolute" style="left: 1350px; top: 620px; z-index: 31; display: block; width: 50px; height: 50px; border-radius: 50%; background: white; box-shadow: 0 2px 8px rgba(0,0,0,0.08); cursor: pointer;"></a>
        
        <!-- Explore Popular Categories Heading (x=150px, y=900px) -->
        <h2 class="absolute" style="left: 150px; top: 900px; z-index: 20; font-size: 24px; font-weight: 700; color: #000000; margin: 0;">
            Explore Popular Categories
        </h2>
        
        <!-- Left Arrow (x=110px, y=1030px) -->
        <a href="javascript:void(0)" class="absolute" style="left: 110px; top: 1030px; z-index: 20; cursor: pointer;">
            <img src="/images/arrow.png" alt="Previous" style="width: 40px; height: auto;">
        </a>
        
        <!-- Category Column Bar 1 (x=200px, y=970px) -->
        <a href="javascript:void(0)" class="absolute" style="left: 200px; top: 970px; z-index: 20; display: block; width: 208px; height: 170px; background: #D1D5DB; border-radius: 12px; cursor: pointer;"></a>
        
        <!-- Category Column Bar 2 (x=470px, y=970px) -->
        <a href="javascript:void(0)" class="absolute" style="left: 470px; top: 970px; z-index: 20; display: block; width: 208px; height: 170px; background: #D1D5DB; border-radius: 12px; cursor: pointer;"></a>
        
        <!-- Category Column Bar 3 (x=720px, y=970px) -->
        <a href="javascript:void(0)" class="absolute" style="left: 720px; top: 970px; z-index: 20; display: block; width: 208px; height: 170px; background: #D1D5DB; border-radius: 12px; cursor: pointer;"></a>
        
        <!-- Category Column Bar 4 (x=970px, y=970px) -->
        <a href="javascript:void(0)" class="absolute" style="left: 970px; top: 970px; z-index: 20; display: block; width: 208px; height: 170px; background: #D1D5DB; border-radius: 12px; cursor: pointer;"></a>
        
        <!-- Category Column Bar 5 (x=1220px, y=970px) -->
        <a href="javascript:void(0)" class="absolute" style="left: 1220px; top: 970px; z-index: 20; display: block; width: 208px; height: 170px; background: #D1D5DB; border-radius: 12px; cursor: pointer;"></a>
        
        <!-- Category Column Bar 6 (x=1470px, y=970px) -->
        <a href="javascript:void(0)" class="absolute" style="left: 1470px; top: 970px; z-index: 20; display: block; width: 208px; height: 170px; background: #D1D5DB; border-radius: 12px; cursor: pointer;"></a>
        
        <!-- Right Arrow (x=1720px, y=1030px) - Rotated 180deg -->
        <a href="javascript:void(0)" class="absolute" style="left: 1720px; top: 1030px; z-index: 20; cursor: pointer;">
            <img src="/images/arrow.png" alt="Next" style="width: 40px; height: auto; transform: rotate(180deg);">
        </a>
        
        <!-- Left Card Container with leftBG.png (x=180px, y=1200px) -->
        <div class="absolute" style="left: 180px; top: 1200px; z-index: 20; width: 680px; height: 400px; background-image: url('/images/leftBG.png'); background-size: cover; background-position: center; border-radius: 20px; overflow: hidden;">
            <!-- Text Section -->
            <div style="position: absolute; left: 30px; top: 80px; z-index: 22; max-width: 145px;">
                <h3 style="font-size: 28px; font-weight: 620; color: #000000; margin: 0 0 10px 0; line-height: 1.3;">
                    Customize<br>Your Print
                </h3>
                <p style="font-size: 16px; font-weight: 400; color: #000000; margin: 0; line-height: 1.5;">
                    Design your shirt, sticker, or banner just the way you like it
                </p>
            </div>
            
            <!-- Button Section (Independent) - (x=30px, y=300px) -->
            <div style="position: absolute; left: 30px; top: 300px; z-index: 22;">
                <button style="padding: 15px 60px; background-color: #00E286; color: white; font-size: 16px; font-weight: 600; border: none; border-radius: 8px; cursor: pointer; font-family: 'Poppins', sans-serif;">
                    Start Designing
                </button>
            </div>
            
            <!-- PC Image -->
            <img src="/images/PC.png" alt="Person with PC" style="position: absolute; right: 20px; top: 50%; transform: translateY(-50%); width: 300px; height: auto; z-index: 21;">
        </div>
        
        <!-- Right Card Container with rightBG.png (x=1000px, y=1200px) -->
        <div class="absolute" style="left: 1000px; top: 1200px; z-index: 20; width: 680px; height: 400px; background-image: url('/images/rightBG.png'); background-size: cover; background-position: center; border-radius: 20px; overflow: hidden;">
            <!-- Text Section -->
            <div style="position: absolute; left: 30px; top: 80px; z-index: 22; max-width: 180px;">
                <h3 style="font-size: 28px; font-weight: 620; color: #000000; margin: 0 0 10px 0; line-height: 1.3;">
                    Create Your<br>Unique Style
                </h3>
                <p style="font-size: 16px; font-weight: 400; color: #000000; margin: 0; line-height: 1.5;">
                    Fast and easy way to bring your ideas to life
                </p>
            </div>
            
            <!-- Button Section (Independent) - (x=30px, y=300px) -->
            <div style="position: absolute; left: 30px; top: 300px; z-index: 22;">
                <button style="padding: 15px 60px; background-color: #00E286; color: white; font-size: 16px; font-weight: 600; border: none; border-radius: 8px; cursor: pointer; font-family: 'Poppins', sans-serif;">
                    Shop Now
                </button>
            </div>
            
            <!-- Tshirt Image -->
            <img src="/images/tshirt.png" alt="T-shirt" style="position: absolute; right: 10px; top: 50%; transform: translateY(-50%); width: 400px; height: auto; z-index: 21;">
        </div>
        
        <!-- "Todays Best Deals For You!" Section -->
        <h2 class="absolute" style="left: 50%; top: 1680px; transform: translateX(-50%); z-index: 20; font-size: 28px; font-weight: 700; color: #000000; margin: 0; text-align: center;">
            Todays Best Deals For You!
        </h2>
        
        <!-- Category Tabs (x=150px, y=1740px) -->
        <div class="absolute" style="left: 150px; top: 1740px; z-index: 20; display: flex; gap: 30px;">
            <a href="javascript:void(0)" style="font-size: 16px; font-weight: 600; color: #000000; text-decoration: none; cursor: pointer;">Tshirt</a>
            <a href="javascript:void(0)" style="font-size: 16px; font-weight: 400; color: #9CA3AF; text-decoration: none; cursor: pointer;">Tarpaulin</a>
            <a href="javascript:void(0)" style="font-size: 16px; font-weight: 400; color: #9CA3AF; text-decoration: none; cursor: pointer;">Signage</a>
            <a href="javascript:void(0)" style="font-size: 16px; font-weight: 400; color: #9CA3AF; text-decoration: none; cursor: pointer;">Stickers</a>
            <a href="javascript:void(0)" style="font-size: 16px; font-weight: 400; color: #9CA3AF; text-decoration: none; cursor: pointer;">Mugs</a>
        </div>
        
        <!-- Product Grid Row 1 -->
        <!-- Product Box 1 (x=150px, y=1800px) - Sinulog Tshirt -->
        <div class="absolute product-card" style="left: 150px; top: 1800px; z-index: 20; width: 358px; height: 520px; background: white; border-radius: 20px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.1);" data-card-id="1">
            <!-- Image Container with Double Hover Effect -->
            <div class="image-container" style="position: relative; width: 100%; height: 358px; overflow: hidden; cursor: pointer;">
                <img src="/images/1-0.jpg" alt="Sinulog Tshirt" class="default-img" style="width: 100%; height: 100%; object-fit: cover; object-position: center center; position: absolute; top: 0; left: 0; transition: opacity 0.3s ease;">
                <img src="/images/1-Hover.jpg" alt="Sinulog Tshirt Hover 1" class="hover-img-1" style="width: 100%; height: 100%; object-fit: cover; object-position: center center; position: absolute; top: 0; left: 0; opacity: 0; transition: opacity 0.3s ease;">
                <img src="/images/1-1.jpg" alt="Sinulog Tshirt Hover 2" class="hover-img-2" style="width: 100%; height: 100%; object-fit: cover; object-position: center center; position: absolute; top: 0; left: 0; opacity: 0; transition: opacity 0.3s ease;">
            </div>
            
            <!-- Product Info -->
            <div style="padding: 12px 15px;">
                <!-- Looping Timer -->
                <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 8px;">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#FF6B6B" stroke-width="2">
                        <circle cx="12" cy="12" r="10"></circle>
                        <polyline points="12 6 12 12 16 14"></polyline>
                    </svg>
                    <span class="timer-text" style="font-size: 13px; color: #FF6B6B; font-weight: 500;">Ends in <span class="countdown">05:19:59</span></span>
                </div>
                
                <!-- Product Name -->
                <h3 style="font-size: 15px; font-weight: 500; color: #000; margin: 0 0 6px 0; line-height: 1.3;">Sinulog Tshirt</h3>
                
                <!-- Status Message (alternates with rolling animation) -->
                <div class="status-message" style="font-size: 13px; margin-bottom: 6px; height: 18px; overflow: hidden; position: relative;">
                    <div class="status-roller" style="transition: transform 0.5s ease-in-out;">
                        <div class="status-text" style="color: #666; height: 18px; display: flex; align-items: center;">🔥 #1 Bestseller in Summer Men T-Shirts</div>
                        <div class="status-text-alt" style="color: #FF6B6B; height: 18px; display: flex; align-items: center;">⚡ Almost sold out! ⭐⭐⭐⭐⭐ (100+)</div>
                    </div>
                </div>
                
                <!-- Price and Add to Cart -->
                <div style="display: flex; align-items: center; justify-content: space-between;">
                    <div style="display: flex; align-items: center; gap: 8px;">
                        <span style="font-size: 18px; font-weight: 700; color: #000;">₱350</span>
                        <span style="font-size: 14px; color: #999; text-decoration: line-through;">₱650</span>
                        <span style="font-size: 12px; color: #FF6B6B; font-weight: 600;">-46%</span>
                    </div>
                    <!-- Add to Cart Icon -->
                    <div style="width: 36px; height: 36px; background: white; border: 1px solid #e0e0e0; border-radius: 50%; display: flex; align-items: center; justify-content: center; cursor: pointer; transition: all 0.3s ease;" class="add-cart-btn" onclick="addToCart(1, 'Sinulog Tshirt - Prititit Edition', 350, '1-0.jpg')" onmouseover="this.style.background='#00E286'; this.style.borderColor='#00E286';" onmouseout="this.style.background='white'; this.style.borderColor='#e0e0e0';">
                        <img src="/images/addCart.png" alt="Add to Cart" style="width: 20px; height: 20px;">
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Product Box 2 (x=564px, y=1800px) - Sinulog Tshirt -->
        <div class="absolute product-card" style="left: 564px; top: 1800px; z-index: 20; width: 358px; height: 520px; background: white; border-radius: 20px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.1);" data-card-id="2">
            <!-- Image Container with Double Hover Effect -->
            <div class="image-container" style="position: relative; width: 100%; height: 358px; overflow: hidden; cursor: pointer;">
                <img src="/images/2-0.jpg" alt="Sinulog Tshirt" class="default-img" style="width: 100%; height: 100%; object-fit: cover; object-position: center center; position: absolute; top: 0; left: 0; transition: opacity 0.3s ease;">
                <img src="/images/2-Hover.jpg" alt="Sinulog Tshirt Hover 1" class="hover-img-1" style="width: 100%; height: 100%; object-fit: cover; object-position: center center; position: absolute; top: 0; left: 0; opacity: 0; transition: opacity 0.3s ease;">
                <img src="/images/2-1.jpg" alt="Sinulog Tshirt Hover 2" class="hover-img-2" style="width: 100%; height: 100%; object-fit: cover; object-position: center center; position: absolute; top: 0; left: 0; opacity: 0; transition: opacity 0.3s ease;">
            </div>
            
            <!-- Product Info -->
            <div style="padding: 12px 15px;">
                <!-- Looping Timer -->
                <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 8px;">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#FF6B6B" stroke-width="2">
                        <circle cx="12" cy="12" r="10"></circle>
                        <polyline points="12 6 12 12 16 14"></polyline>
                    </svg>
                    <span class="timer-text" style="font-size: 13px; color: #FF6B6B; font-weight: 500;">Ends in <span class="countdown">05:19:59</span></span>
                </div>
                
                <!-- Product Name -->
                <h3 style="font-size: 15px; font-weight: 500; color: #000; margin: 0 0 6px 0; line-height: 1.3;">Sinulog Tshirt</h3>
                
                <!-- Status Message (alternates with rolling animation) -->
                <div class="status-message" style="font-size: 13px; margin-bottom: 6px; height: 18px; overflow: hidden; position: relative;">
                    <div class="status-roller" style="transition: transform 0.5s ease-in-out;">
                        <div class="status-text" style="color: #666; height: 18px; display: flex; align-items: center;">🔥 #2 Bestseller in Summer Men T-Shirts</div>
                        <div class="status-text-alt" style="color: #FF6B6B; height: 18px; display: flex; align-items: center;">⚡ Almost sold out! ⭐⭐⭐⭐⭐ (85+)</div>
                    </div>
                </div>
                
                <!-- Price and Add to Cart -->
                <div style="display: flex; align-items: center; justify-content: space-between;">
                    <div style="display: flex; align-items: center; gap: 8px;">
                        <span style="font-size: 18px; font-weight: 700; color: #000;">₱320</span>
                        <span style="font-size: 14px; color: #999; text-decoration: line-through;">₱600</span>
                        <span style="font-size: 12px; color: #FF6B6B; font-weight: 600;">-47%</span>
                    </div>
                    <!-- Add to Cart Icon -->
                    <div style="width: 36px; height: 36px; background: white; border: 1px solid #e0e0e0; border-radius: 50%; display: flex; align-items: center; justify-content: center; cursor: pointer; transition: all 0.3s ease;" class="add-cart-btn" onclick="addToCart(2, 'Sinulog Tshirt - Classic Design', 320, '2-0.jpg')" onmouseover="this.style.background='#00E286'; this.style.borderColor='#00E286';" onmouseout="this.style.background='white'; this.style.borderColor='#e0e0e0';">
                        <img src="/images/addCart.png" alt="Add to Cart" style="width: 20px; height: 20px;">
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Product Box 3 (x=978px, y=1800px) - Sinulog Tshirt -->
        <div class="absolute product-card" style="left: 978px; top: 1800px; z-index: 20; width: 358px; height: 520px; background: white; border-radius: 20px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.1);" data-card-id="3">
            <!-- Image Container with Double Hover Effect -->
            <div class="image-container" style="position: relative; width: 100%; height: 358px; overflow: hidden; cursor: pointer;">
                <img src="/images/3-0.jpg" alt="Sinulog Tshirt" class="default-img" style="width: 100%; height: 100%; object-fit: cover; object-position: center center; position: absolute; top: 0; left: 0; transition: opacity 0.3s ease;">
                <img src="/images/3-Hover.jpg" alt="Sinulog Tshirt Hover 1" class="hover-img-1" style="width: 100%; height: 100%; object-fit: cover; object-position: center center; position: absolute; top: 0; left: 0; opacity: 0; transition: opacity 0.3s ease;">
                <img src="/images/3-1.jpg" alt="Sinulog Tshirt Hover 2" class="hover-img-2" style="width: 100%; height: 100%; object-fit: cover; object-position: center center; position: absolute; top: 0; left: 0; opacity: 0; transition: opacity 0.3s ease;">
            </div>
            
            <!-- Product Info -->
            <div style="padding: 12px 15px;">
                <!-- Looping Timer -->
                <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 8px;">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#FF6B6B" stroke-width="2">
                        <circle cx="12" cy="12" r="10"></circle>
                        <polyline points="12 6 12 12 16 14"></polyline>
                    </svg>
                    <span class="timer-text" style="font-size: 13px; color: #FF6B6B; font-weight: 500;">Ends in <span class="countdown">05:19:59</span></span>
                </div>
                
                <!-- Product Name -->
                <h3 style="font-size: 15px; font-weight: 500; color: #000; margin: 0 0 6px 0; line-height: 1.3;">Sinulog Tshirt</h3>
                
                <!-- Status Message (alternates with rolling animation) -->
                <div class="status-message" style="font-size: 13px; margin-bottom: 6px; height: 18px; overflow: hidden; position: relative;">
                    <div class="status-roller" style="transition: transform 0.5s ease-in-out;">
                        <div class="status-text" style="color: #666; height: 18px; display: flex; align-items: center;">🔥 #3 Bestseller in Summer Men T-Shirts</div>
                        <div class="status-text-alt" style="color: #FF6B6B; height: 18px; display: flex; align-items: center;">⚡ Almost sold out! ⭐⭐⭐⭐ (72+)</div>
                    </div>
                </div>
                
                <!-- Price and Add to Cart -->
                <div style="display: flex; align-items: center; justify-content: space-between;">
                    <div style="display: flex; align-items: center; gap: 8px;">
                        <span style="font-size: 18px; font-weight: 700; color: #000;">₱280</span>
                        <span style="font-size: 14px; color: #999; text-decoration: line-through;">₱550</span>
                        <span style="font-size: 12px; color: #FF6B6B; font-weight: 600;">-49%</span>
                    </div>
                    <!-- Add to Cart Icon -->
                    <div style="width: 36px; height: 36px; background: white; border: 1px solid #e0e0e0; border-radius: 50%; display: flex; align-items: center; justify-content: center; cursor: pointer; transition: all 0.3s ease;" class="add-cart-btn" onclick="addToCart(3, 'Sinulog Tshirt - Festival Edition', 280, '3-0.jpg')" onmouseover="this.style.background='#00E286'; this.style.borderColor='#00E286';" onmouseout="this.style.background='white'; this.style.borderColor='#e0e0e0';">
                        <img src="/images/addCart.png" alt="Add to Cart" style="width: 20px; height: 20px;">
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Product Box 4 (x=1392px, y=1800px) - Sinulog Tshirt -->
        <div class="absolute product-card" style="left: 1392px; top: 1800px; z-index: 20; width: 358px; height: 520px; background: white; border-radius: 20px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.1);" data-card-id="4">
            <!-- Image Container with Double Hover Effect -->
            <div class="image-container" style="position: relative; width: 100%; height: 358px; overflow: hidden; cursor: pointer;">
                <img src="/images/4-0.jpg" alt="Sinulog Tshirt" class="default-img" style="width: 100%; height: 100%; object-fit: cover; object-position: center center; position: absolute; top: 0; left: 0; transition: opacity 0.3s ease;">
                <img src="/images/4-Hover.jpg" alt="Sinulog Tshirt Hover 1" class="hover-img-1" style="width: 100%; height: 100%; object-fit: cover; object-position: center center; position: absolute; top: 0; left: 0; opacity: 0; transition: opacity 0.3s ease;">
                <img src="/images/4-1.jpg" alt="Sinulog Tshirt Hover 2" class="hover-img-2" style="width: 100%; height: 100%; object-fit: cover; object-position: center center; position: absolute; top: 0; left: 0; opacity: 0; transition: opacity 0.3s ease;">
            </div>
            
            <!-- Product Info -->
            <div style="padding: 12px 15px;">
                <!-- Looping Timer -->
                <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 8px;">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#FF6B6B" stroke-width="2">
                        <circle cx="12" cy="12" r="10"></circle>
                        <polyline points="12 6 12 12 16 14"></polyline>
                    </svg>
                    <span class="timer-text" style="font-size: 13px; color: #FF6B6B; font-weight: 500;">Ends in <span class="countdown">05:19:59</span></span>
                </div>
                
                <!-- Product Name -->
                <h3 style="font-size: 15px; font-weight: 500; color: #000; margin: 0 0 6px 0; line-height: 1.3;">Sinulog Tshirt</h3>
                
                <!-- Status Message (alternates with rolling animation) -->
                <div class="status-message" style="font-size: 13px; margin-bottom: 6px; height: 18px; overflow: hidden; position: relative;">
                    <div class="status-roller" style="transition: transform 0.5s ease-in-out;">
                        <div class="status-text" style="color: #666; height: 18px; display: flex; align-items: center;">🔥 #4 Bestseller in Summer Men T-Shirts</div>
                        <div class="status-text-alt" style="color: #FF6B6B; height: 18px; display: flex; align-items: center;">⚡ Almost sold out! ⭐⭐⭐⭐ (60+)</div>
                    </div>
                </div>
                
                <!-- Price and Add to Cart -->
                <div style="display: flex; align-items: center; justify-content: space-between;">
                    <div style="display: flex; align-items: center; gap: 8px;">
                        <span style="font-size: 18px; font-weight: 700; color: #000;">₱299</span>
                        <span style="font-size: 14px; color: #999; text-decoration: line-through;">₱580</span>
                        <span style="font-size: 12px; color: #FF6B6B; font-weight: 600;">-48%</span>
                    </div>
                    <!-- Add to Cart Icon -->
                    <div style="width: 36px; height: 36px; background: white; border: 1px solid #e0e0e0; border-radius: 50%; display: flex; align-items: center; justify-content: center; cursor: pointer; transition: all 0.3s ease;" class="add-cart-btn" onclick="addToCart(4, 'Sinulog Tshirt - Premium Edition', 299, '4-0.jpg')" onmouseover="this.style.background='#00E286'; this.style.borderColor='#00E286';" onmouseout="this.style.background='white'; this.style.borderColor='#e0e0e0';">
                        <img src="/images/addCart.png" alt="Add to Cart" style="width: 20px; height: 20px;">
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Product Grid Row 2 -->
        <!-- Product Box 5 (x=150px, y=2300px) -->
        <div class="absolute" style="left: 150px; top: 2300px; z-index: 20; width: 358px; height: 444px; background: #D1D5DB; border-radius: 20px;"></div>
        
        <!-- Product Box 6 (x=564px, y=2300px) -->
        <div class="absolute" style="left: 564px; top: 2300px; z-index: 20; width: 358px; height: 444px; background: #D1D5DB; border-radius: 20px;"></div>
        
        <!-- Product Box 7 (x=978px, y=2300px) -->
        <div class="absolute" style="left: 978px; top: 2300px; z-index: 20; width: 358px; height: 444px; background: #D1D5DB; border-radius: 20px;"></div>
        
        <!-- Product Box 8 (x=1392px, y=2300px) -->
        <div class="absolute" style="left: 1392px; top: 2300px; z-index: 20; width: 358px; height: 444px; background: #D1D5DB; border-radius: 20px;"></div>
        
        <!-- "See all products" Button (centered below grid) -->
        <div class="absolute" style="left: 50%; top: 2820px; transform: translateX(-50%); z-index: 20;">
            <button style="padding: 15px 60px; background-color: #00E286; color: white; font-size: 16px; font-weight: 600; border: none; border-radius: 8px; cursor: pointer; font-family: 'Poppins', sans-serif;">
                See all products
            </button>
        </div>
        
        <!-- OG.png Background Image -->
        <img src="/images/OG.png" alt="Background" class="absolute" style=" left: 185px; top: 3000px; z-index: 20; width: 1550px; height: auto; border-radius: 20px;">
        
        <!-- White Text Box -->
        <div class="absolute" style="left:400px; top: 3420px; z-index: 21; background: white; padding: 40px 50px; width: 1100px; height: 450px; border-bottom: 5px solid #cecfd0ff;">
            <h2 style="font-size: 32px; font-weight: 700; color: #313131ff; margin: 0 0 20px 0; font-family: 'Poppins', sans-serif; text-align: center;">
                We Bring Ideas to Life
            </h2>
            <p style="font-size: 18px; font-weight: 400; color: #76777bff; margin: 50px 0 30px 0px; line-height: 0.8; font-family: 'Poppins', sans-serif; text-align: center;">
                RFM Ads & Graphix Design was founded in 2017 with a mission to make <br> </br>creative printing and design accessible to everyone. From personalized shirts <br> </br> to large format prints, stickers, and signage, we turn your ideas into reality <br> </br> with precision and style. Our online platform lets you upload your own design, <br> </br> get instant pricing, and order with ease — all in one place.<br> </br>
            </p>
            <div style="text-align: center;">
                <button style="padding: 12px 40px; background-color: transparent; color: #00E286; font-size: 16px; font-weight: 600; border: 2px solid #00E286; border-radius: 8px; cursor: pointer; font-family: 'Poppins', sans-serif;">
                    Learn more
                </button>
            </div>
        </div>
        
        <!-- "How It Works" Section -->
        <h2 class="absolute" style="left: 50%; top: 4050px; transform: translateX(-50%); z-index: 20; font-size: 32px; font-weight: 700; color: #000000; margin: 0; text-align: center;">
            How It Works
        </h2>
        
        <!-- Step 01 Circle -->
        <div class="absolute" style="left: 220px; top: 4000px; z-index: 20; width: 160px; height: 160px; background: #D1D5DB; border-radius: 50%;"></div>
        
        <!-- Step 01 Text -->
        <div class="absolute" style="left: 150px; top: 4380px; z-index: 20; max-width: 200px;">
            <h3 style="font-size: 20px; font-weight: 700; color: #000000; margin: 0 0 5px 0; font-family: 'Poppins', sans-serif;">
                01
            </h3>
            <h4 style="font-size: 16px; font-weight: 600; color: #000000; margin: 0 0 8px 0; font-family: 'Poppins', sans-serif;">
                Design Your Idea
            </h4>
            <p style="font-size: 13px; font-weight: 400; color: #9CA3AF; margin: 0; line-height: 1.4; font-family: 'Poppins', sans-serif;">
                Start by creating your design or upload your ready file through our online platform.
            </p>
        </div>
        
        <!-- Arrow 1 -->
        <img src="/images/arrow1.png" alt="Arrow" class="absolute" style="left: 360px; top: 4165px; z-index: 19; width: 200px; height: auto;">
        
        <!-- Step 02 Circle -->
        <div class="absolute" style="left: 580px; top: 4150px; z-index: 20; width: 160px; height: 160px; background: #D1D5DB; border-radius: 50%;"></div>
        
        <!-- Step 02 Text -->
        <div class="absolute" style="left: 580px; top: 4000px; z-index: 20; max-width: 220px;">
            <h3 style="font-size: 20px; font-weight: 700; color: #000000; margin: 0 0 5px 0; font-family: 'Poppins', sans-serif;">
                02
            </h3>
            <h4 style="font-size: 16px; font-weight: 600; color: #000000; margin: 0 0 8px 0; font-family: 'Poppins', sans-serif;">
                Choose Your Product
            </h4>
            <p style="font-size: 13px; font-weight: 400; color: #9CA3AF; margin: 0; line-height: 1.4; font-family: 'Poppins', sans-serif;">
                Select from our wide range of items such as shirts, stickers, tarpaulins, and signage.
            </p>
        </div>
        
        <!-- Arrow 2 -->
        <img src="/images/arrow2.png" alt="Arrow" class="absolute" style="left: 720px; top: 4220px; z-index: 19; width: 230px; height: auto;">
        
        <!-- Step 03 Circle -->
        <div class="absolute" style="left: 970px; top: 4310px; z-index: 20; width: 160px; height: 160px; background: #D1D5DB; border-radius: 50%;"></div>
        
        <!-- Step 03 Text -->
        <div class="absolute" style="left: 920px; top: 4490px; z-index: 20; max-width: 240px;">
            <h3 style="font-size: 20px; font-weight: 700; color: #000000; margin: 0 0 5px 0; font-family: 'Poppins', sans-serif;">
                03
            </h3>
            <h4 style="font-size: 16px; font-weight: 600; color: #000000; margin: 0 0 8px 0; font-family: 'Poppins', sans-serif;">
                Design Your Idea
            </h4>
            <p style="font-size: 13px; font-weight: 400; color: #9CA3AF; margin: 0; line-height: 1.4; font-family: 'Poppins', sans-serif;">
                Once your order is placed, our team will review and start the printing process with precision and care.
            </p>
        </div>
        
        <!-- Arrow 3 -->
        <img src="/images/arrow3.png" alt="Arrow" class="absolute" style="left: 1110px; top: 4180px; z-index: 19; width: 230px; height: auto;">
        
        <!-- Step 04 Circle -->
        <div class="absolute" style="left: 1360px; top: 4150px; z-index: 20; width: 160px; height: 160px; background: #D1D5DB; border-radius: 50%;"></div>
        
        <!-- Step 04 Text -->
        <div class="absolute" style="left: 1280px; top: 4000px; z-index: 20; max-width: 240px;">
            <h3 style="font-size: 20px; font-weight: 700; color: #000000; margin: 0 0 5px 0; font-family: 'Poppins', sans-serif;">
                04
            </h3>
            <h4 style="font-size: 16px; font-weight: 600; color: #000000; margin: 0 0 8px 0; font-family: 'Poppins', sans-serif;">
                Design Your Idea
            </h4>
            <p style="font-size: 13px; font-weight: 400; color: #9CA3AF; margin: 0; line-height: 1.4; font-family: 'Poppins', sans-serif;">
                Receive your finished product right at your doorstep — ready to wear, display, or promote.
            </p>
        </div>
        
        <!-- Empty spacer for scrolling and future designs -->
        <div class="relative z-20" style="height: 600vh;"></div>

        <script>
            document.getElementById('scrollToTop').addEventListener('click', function(e) {
                e.preventDefault();
                window.scrollTo({
                    top: 0,
                    behavior: 'smooth'
                });
            });

            // Dropdown toggle functionality
            const dropdownBtn = document.getElementById('userDropdownBtn');
            const dropdownMenu = document.getElementById('userDropdownMenu');
            
            dropdownBtn.addEventListener('click', function(e) {
                e.stopPropagation();
                dropdownMenu.style.display = dropdownMenu.style.display === 'none' ? 'block' : 'none';
            });
            
            // Close dropdown when clicking outside
            document.addEventListener('click', function(e) {
                if (!dropdownBtn.contains(e.target) && !dropdownMenu.contains(e.target)) {
                    dropdownMenu.style.display = 'none';
                }
            });

            // Product Card Interactions
            // Countdown Timer (starts from 5:19:59 and counts down)
            let hours = 5;
            let minutes = 19;
            let seconds = 59;
            
            function updateTimer() {
                const timerElements = document.querySelectorAll('.countdown');
                timerElements.forEach(timer => {
                    const timeStr = String(hours).padStart(2, '0') + ':' + 
                                  String(minutes).padStart(2, '0') + ':' + 
                                  String(seconds).padStart(2, '0');
                    timer.textContent = timeStr;
                });
                
                // Countdown logic
                seconds--;
                if (seconds < 0) {
                    seconds = 59;
                    minutes--;
                    if (minutes < 0) {
                        minutes = 59;
                        hours--;
                        if (hours < 0) {
                            // Reset to 5:19:59 when it reaches 0
                            hours = 5;
                            minutes = 19;
                            seconds = 59;
                        }
                    }
                }
            }
            
            setInterval(updateTimer, 1000);
            updateTimer(); // Initialize immediately

            // Rolling Status Message Animation (every 3 seconds)
            let showBestseller = true;
            
            function alternateStatus() {
                const statusRollers = document.querySelectorAll('.status-roller');
                statusRollers.forEach(roller => {
                    if (showBestseller) {
                        roller.style.transform = 'translateY(-18px)'; // Roll to second message
                    } else {
                        roller.style.transform = 'translateY(0)'; // Roll back to first message
                    }
                });
                showBestseller = !showBestseller;
            }
            
            setInterval(alternateStatus, 3000);

            // Double Hover Image System
            const productCards = document.querySelectorAll('.product-card');
            const hoverTimers = new Map();

            productCards.forEach(card => {
                const imageContainer = card.querySelector('.image-container');
                const defaultImg = card.querySelector('.default-img');
                const hoverImg1 = card.querySelector('.hover-img-1');
                const hoverImg2 = card.querySelector('.hover-img-2');
                const cardId = card.getAttribute('data-card-id');

                let hoverTimeout1, hoverTimeout2;

                card.addEventListener('mouseenter', () => {
                    // Hide default image and show first hover image
                    defaultImg.style.opacity = '0';
                    hoverImg1.style.opacity = '1';
                    hoverImg2.style.opacity = '0';

                    // After 4 seconds, switch to second hover image
                    hoverTimeout1 = setTimeout(() => {
                        hoverImg1.style.opacity = '0';
                        hoverImg2.style.opacity = '1';

                        // After 5 more seconds (total 9 seconds), loop back to first hover image
                        hoverTimeout2 = setTimeout(() => {
                            hoverImg2.style.opacity = '0';
                            hoverImg1.style.opacity = '1';

                            // Keep looping: after another 4 seconds, show second image again
                            const loopHover = () => {
                                hoverTimeout1 = setTimeout(() => {
                                    hoverImg1.style.opacity = '0';
                                    hoverImg2.style.opacity = '1';
                                    
                                    hoverTimeout2 = setTimeout(() => {
                                        hoverImg2.style.opacity = '0';
                                        hoverImg1.style.opacity = '1';
                                        loopHover(); // Continue looping
                                    }, 5000);
                                }, 4000);
                            };
                            loopHover();
                        }, 5000);
                    }, 4000);
                });

                card.addEventListener('mouseleave', () => {
                    // Clear all timeouts
                    clearTimeout(hoverTimeout1);
                    clearTimeout(hoverTimeout2);

                    // Reset to default image
                    defaultImg.style.opacity = '1';
                    hoverImg1.style.opacity = '0';
                    hoverImg2.style.opacity = '0';
                });
            });

            // Add to Cart Function
            function addToCart(id, name, price, image) {
                // Send AJAX request to add item to cart
                fetch('/cart/add', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        id: id,
                        name: name,
                        price: price,
                        image: image,
                        quantity: 1
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        // Update cart badge
                        updateCartBadge(data.cartCount);
                        
                        // Show success notification
                        showNotification('Added to cart!');
                    }
                })
                .catch(error => console.error('Error:', error));
            }

            // Update cart badge
            function updateCartBadge(count) {
                let badge = document.getElementById('cartBadge');
                const cartLink = document.querySelector('a[href="{{ route('checkout') }}"]');
                
                if (count > 0) {
                    if (!badge) {
                        badge = document.createElement('div');
                        badge.id = 'cartBadge';
                        badge.style.cssText = 'position: absolute; top: -5px; right: -5px; background: #FF6B6B; color: white; border-radius: 50%; width: 24px; height: 24px; display: flex; align-items: center; justify-content: center; font-size: 12px; font-weight: 700; border: 2px solid white;';
                        cartLink.appendChild(badge);
                    }
                    badge.textContent = count;
                } else if (badge) {
                    badge.remove();
                }
            }

            // Show notification
            function showNotification(message) {
                const notification = document.createElement('div');
                notification.style.cssText = 'position: fixed; top: 100px; right: 20px; background: #00E286; color: white; padding: 15px 25px; border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.15); z-index: 10000; font-weight: 600; animation: slideIn 0.3s ease;';
                notification.textContent = message;
                
                // Add animation
                const style = document.createElement('style');
                style.textContent = '@keyframes slideIn { from { transform: translateX(400px); opacity: 0; } to { transform: translateX(0); opacity: 1; } }';
                document.head.appendChild(style);
                
                document.body.appendChild(notification);
                
                setTimeout(() => {
                    notification.style.animation = 'slideOut 0.3s ease';
                    setTimeout(() => notification.remove(), 300);
                }, 2000);
                
                const styleOut = document.createElement('style');
                styleOut.textContent = '@keyframes slideOut { from { transform: translateX(0); opacity: 1; } to { transform: translateX(400px); opacity: 0; } }';
                document.head.appendChild(styleOut);
            }
        </script>
    </body>
</html>
