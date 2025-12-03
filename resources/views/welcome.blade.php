<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth" id="top">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>RFM Apparel - Your Go-To Print & Advertising Hub</title>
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
        
        <!-- Log In Button (z-1100) -->
        <a href="/login" class="fixed" style="z-index: 1100; right: 300px; top: 45px; font-size: 16px; font-weight: 700; color: white; text-decoration: none; cursor: pointer;">
            Log In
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
        
        <!-- Circle 1 (x=1270px, y=260px, z=31) -->
        <a href="javascript:void(0)" class="absolute" style="left: 1350px; top: 260px; z-index: 31; display: block; width: 50px; height: 50px; border-radius: 50%; background: white; box-shadow: 0 2px 8px rgba(0,0,0,0.08); cursor: pointer;"></a>
        
        <!-- Circle 2 (x=1270px, y=330px, z=31) -->
        <a href="javascript:void(0)" class="absolute" style="left: 1290px; top: 330px; z-index: 31; display: block; width: 50px; height: 50px; border-radius: 50%; background: white; box-shadow: 0 2px 8px rgba(0,0,0,0.08); cursor: pointer;"></a>
        
        <!-- Circle 3 (x=1270px, y=400px, z=31) -->
        <a href="javascript:void(0)" class="absolute" style="left: 1250px; top: 430px; z-index: 31; display: block; width: 50px; height: 50px; border-radius: 50%; background: white; box-shadow: 0 2px 8px rgba(0,0,0,0.08); cursor: pointer;"></a>
        
        <!-- Circle 4 (x=1270px, y=470px, z=31) -->
        <a href="javascript:void(0)" class="absolute" style="left: 1290px; top: 530px; z-index: 31; display: block; width: 50px; height: 50px; border-radius: 50%; background: white; box-shadow: 0 2px 8px rgba(0,0,0,0.08); cursor: pointer;"></a>
        
        <!-- Circle 5 (x=1270px, y=540px, z=31) -->
        <a href="javascript:void(0)" class="absolute" style="left: 1350px; top: 620px; z-index: 31; display: block; width: 50px; height: 50px; border-radius: 50%; background: white; box-shadow: 0 2px 8px rgba(0,0,0,0.08); cursor: pointer;"></a>
        
        <!-- T-shirt image (gemi.png) -->
        <div class="absolute" style="left: 1355px; top: 225px; z-index: 30;">
            <img src="/images/gemi.png" alt="T-shirt" style="width: 500px; height: auto;">
        </div>
        
        <!-- Shadow below t-shirt (shadow.png) -->
        <div class="absolute" style="left: 1475px; top: 700px; z-index: 25;">
            <img src="/images/shadow.png" alt="Shadow" style="width: 250px; height: auto;">
        </div>
        
        <!-- Explore Popular Categories Heading (x=150px, y=900px) -->
        <h2 class="absolute" style="left: 150px; top: 900px; z-index: 20; font-size: 24px; font-weight: 700; color: #000000; margin: 0;">
            Explore Popular Categories
        </h2>
        
        <!-- Left Arrow (x=80px, y=1055px) -->
        <a href="javascript:void(0)" class="absolute" style="left: 110px; top: 1030px; z-index: 20; cursor: pointer;">
            <img src="/images/arrow.png" alt="Previous" style="width: 40px; height: auto;">
        </a>
        
        <!-- Category Column Bar 1 (x=210px, y=970px) -->
        <a href="javascript:void(0)" class="absolute" style="left: 200px; top: 970px; z-index: 20; display: block; width: 208px; height: 170px; background: #D1D5DB; border-radius: 12px; cursor: pointer;"></a>
        
        <!-- Category Column Bar 2 (x=400px, y=970px) -->
        <a href="javascript:void(0)" class="absolute" style="left: 470px; top: 970px; z-index: 20; display: block; width: 208px; height: 170px; background: #D1D5DB; border-radius: 12px; cursor: pointer;"></a>
        
        <!-- Category Column Bar 3 (x=450px, y=970px) -->
        <a href="javascript:void(0)" class="absolute" style="left: 720px; top: 970px; z-index: 20; display: block; width: 208px; height: 170px; background: #D1D5DB; border-radius: 12px; cursor: pointer;"></a>
        
        <!-- Category Column Bar 4 (x=570px, y=970px) -->
        <a href="javascript:void(0)" class="absolute" style="left: 970px; top: 970px; z-index: 20; display: block; width: 208px; height: 170px; background: #D1D5DB; border-radius: 12px; cursor: pointer;"></a>
        
        <!-- Category Column Bar 5 (x=690px, y=970px) -->
        <a href="javascript:void(0)" class="absolute" style="left: 1220px; top: 970px; z-index: 20; display: block; width: 208px; height: 170px; background: #D1D5DB; border-radius: 12px; cursor: pointer;"></a>
        
        <!-- Category Column Bar 6 (x=810px, y=970px) -->
        <a href="javascript:void(0)" class="absolute" style="left: 1470px; top: 970px; z-index: 20; display: block; width: 208px; height: 170px; background: #D1D5DB; border-radius: 12px; cursor: pointer;"></a>
        
        <!-- Right Arrow (x=1820px, y=1030px) - Rotated 180deg -->
        <a href="javascript:void(0)" class="absolute" style="left: 1720px; top: 1030px; z-index: 20; cursor: pointer;">
            <img src="/images/arrow.png" alt="Next" style="width: 40px; height: auto; transform: rotate(180deg);">
        </a>
        
        <!-- Left Card Container with leftBG.png (x=70px, y=1250px) -->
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
            
            <!-- Button Section (Independent) - (x=30px, y=230px) -->
            <div style="position: absolute; left: 30px; top: 300px; z-index: 22;">
                <button style="padding: 15px 60px; background-color: #00E286; color: white; font-size: 16px; font-weight: 600; border: none; border-radius: 8px; cursor: pointer; font-family: 'Poppins', sans-serif;">
                    Start Designing
                </button>
            </div>
            
            <!-- PC Image -->
            <img src="/images/PC.png" alt="Person with PC" style="position: absolute; right: 20px; top: 50%; transform: translateY(-50%); width: 300px; height: auto; z-index: 21;">
        </div>
        
        <!-- Right Card Container with rightBG.png (x=600px, y=1250px) -->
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
            
            <!-- Button Section (Independent) - (x=30px, y=230px) -->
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
        <!-- Product Box 1 (x=150px, y=1800px) -->
        <div class="absolute" style="left: 150px; top: 1800px; z-index: 20; width: 358px; height: 444px; background: #D1D5DB; border-radius: 20px;"></div>
        
        <!-- Product Box 2 (x=564px, y=1800px) -->
        <div class="absolute" style="left: 564px; top: 1800px; z-index: 20; width: 358px; height: 444px; background: #D1D5DB; border-radius: 20px;"></div>
        
        <!-- Product Box 3 (x=978px, y=1800px) -->
        <div class="absolute" style="left: 978px; top: 1800px; z-index: 20; width: 358px; height: 444px; background: #D1D5DB; border-radius: 20px;"></div>
        
        <!-- Product Box 4 (x=1392px, y=1800px) -->
        <div class="absolute" style="left: 1392px; top: 1800px; z-index: 20; width: 358px; height: 444px; background: #D1D5DB; border-radius: 20px;"></div>
        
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
        
        <!-- OG.png Background Image (x=300px, y=3000px, width=1400px, height=auto) -->
        <img src="/images/OG.png" alt="Background" class="absolute" style=" left: 185px; top: 3000px; z-index: 20; width: 1550px; height: auto; border-radius: 20px;">
        
        <!-- White Text Box (x=850px, y=3100px, width=650px, height=350px) -->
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
        
        <!-- Step 01 Circle (x=220px, y=4200px) -->
        <div class="absolute" style="left: 220px; top: 4200px; z-index: 20; width: 160px; height: 160px; background: #D1D5DB; border-radius: 50%;"></div>
        
        <!-- Step 01 Text (positioned to the left of circle) -->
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
        
        <!-- Arrow 1 (connecting 01 to 02) -->
        <img src="/images/arrow1.png" alt="Arrow" class="absolute" style="left: 360px; top: 4165px; z-index: 19; width: 200px; height: auto;">
        
        <!-- Step 02 Circle (x=580px, y=4150px) -->
        <div class="absolute" style="left: 580px; top: 4150px; z-index: 20; width: 160px; height: 160px; background: #D1D5DB; border-radius: 50%;"></div>
        
        <!-- Step 02 Text (positioned above circle) -->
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
        
        <!-- Arrow 2 (connecting 02 to 03) -->
        <img src="/images/arrow2.png" alt="Arrow" class="absolute" style="left: 720px; top: 4220px; z-index: 19; width: 230px; height: auto;">
        
        <!-- Step 03 Circle (x=970px, y=4310px) -->
        <div class="absolute" style="left: 970px; top: 4310px; z-index: 20; width: 160px; height: 160px; background: #D1D5DB; border-radius: 50%;"></div>
        
        <!-- Step 03 Text (positioned to the right of circle) -->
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
        
        <!-- Arrow 3 (connecting 03 to 04) -->
        <img src="/images/arrow3.png" alt="Arrow" class="absolute" style="left: 1110px; top: 4180px; z-index: 19; width: 230px; height: auto;">
        
        <!-- Step 04 Circle (x=1360px, y=4150px) -->
        <div class="absolute" style="left: 1360px; top: 4150px; z-index: 20; width: 160px; height: 160px; background: #D1D5DB; border-radius: 50%;"></div>
        
        <!-- Step 04 Text (positioned above circle) -->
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
        </script>
    </body>
</html>
