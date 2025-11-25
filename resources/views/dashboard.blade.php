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
        
        <!-- Top navigation bar (z-40) -->
        <div class="fixed z-40" style="top: 20px; left: 50%; transform: translateX(-50%); width: 1700px; height: 80px; background-image: url('/images/Top2.png'); background-size: 100% 100%; background-repeat: no-repeat;"></div>
        
        <!-- Logo on top of navigation bar (z-50) -->
        <a href="javascript:void(0)" id="scrollToTop" class="fixed z-50" style="left: 200px; top: 25px; cursor: pointer;">
            <img src="/images/Logo2.png" alt="RFM Logo" style="width: 60px; height: 60px;">
        </a>
        
        <!-- Navigation Menu (z-50) -->
        <nav class="fixed z-50" style="left: 350px; top: 45px;">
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
        
        <!-- User Dropdown (z-50) - Replaces Log In button -->
        <div class="fixed z-50" style="right: 300px; top: 35px;">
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
        
        <!-- Shopping cart bag on navigation bar (z-50) -->
        <div class="fixed z-50" style="right: 200px; top: 40px;">
            <img src="/images/Bag.png" alt="Shopping Cart" style="width: 60px; height: auto;">
        </div>
        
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
        
        <!-- Empty spacer for scrolling -->
        <div class="relative z-20" style="height: 200vh;"></div>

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
        </script>
    </body>
</html>
