<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Login - RFM Apparel</title>
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <style>
            .panel-transition {
                transition: transform 1s cubic-bezier(0.4, 0, 0.2, 1), opacity 1s cubic-bezier(0.4, 0, 0.2, 1);
            }
            .animate-out-left {
                transform: translateX(-100%);
                opacity: 0;
            }
            .animate-out-right {
                transform: translateX(100%);
                opacity: 0;
            }
        </style>
    </head>
    <body class="min-h-screen" style="font-family: 'Poppins', sans-serif; margin: 0; padding: 0; overflow: hidden; background-color: white;">
        <!-- Entire left side background -->
        <div id="leftPanel" class="panel-transition" style="position: absolute; left: 0; top: 0; width: 100%; height: 100vh; background-image: url('/images/entireLeft.png'); background-size: cover; background-position: center; background-repeat: no-repeat; z-index: 1;"></div>
        
        <!-- Eclipse behind RFM logo -->
        <div id="eclipse" class="panel-transition" style="position: absolute; left: 140px; top: -3px; z-index: 2;">
            <img src="/images/eclipse.png" alt="Eclipse" style="width: 700px; height: auto;">
        </div>
        
        <!-- RFM Logo on top of eclipse -->
        <div id="logo" class="panel-transition" style="position: absolute; left: 300px; top: 175px; z-index: 3;">
            <img src="/images/RFM.png" alt="RFM Logo" style="width: 375px; height: auto;">
        </div>
        
        <!-- Login form container on the right -->
        <div id="formPanel" class="panel-transition" style="position: absolute; right: 0; top: 0; width: 50%; height: 100vh; background-color: white; z-index: 4;">
            
            <!-- Welcome Back Heading - Individual positioning -->
            <h1 style="position: absolute; left: 97px; top: 100px; font-size: 56px; font-weight: 660; color: #249B57; margin: 0;">
                WELCOME BACK
            </h1>
            
            <!-- Subheading - Individual positioning -->
            <p style="position: absolute; left: 100px; top: 182px; font-size: 28px; font-weight: 200; color: #999999; margin: 0;">
                Welcome back! Please enter your details.
            </p>
            
            <!-- Login Form -->
            <form method="POST" action="{{ route('login') }}" style="position: relative;">
                @csrf
                
                <!-- Email Input - Individual positioning -->
                <div style="position: absolute; left: 100px; top: 250px; width: 775px;">
                    <input 
                        id="email" 
                        type="email" 
                        name="email" 
                        value="{{ old('email') }}" 
                        required 
                        autofocus 
                        autocomplete="username"
                        placeholder="Enter your email"
                        style="width: 100%; padding: 25px 20px; font-size: 14px; color: #249B57; background-color: #D2FFE5; border: none; border-radius: 16px; font-family: 'Poppins', sans-serif; outline: none; box-sizing: border-box;"
                    />
                    @error('email')
                        <span style="color: red; font-size: 12px;">{{ $message }}</span>
                    @enderror
                </div>
                
                <!-- Password Input - Individual positioning -->
                <div style="position: absolute; left: 100px; top: 350px; width: 775px;">
                    <input 
                        id="password" 
                        type="password" 
                        name="password" 
                        required 
                        autocomplete="current-password"
                        placeholder="Password"
                        style="width: 100%; padding: 25px 20px; padding-right: 50px; font-size: 14px; color: #249B57; background-color: #D2FFE5; border: none; border-radius: 16px; font-family: 'Poppins', sans-serif; outline: none; box-sizing: border-box;"
                    />
                    <img src="/images/hide.png" alt="Toggle password" style="position: absolute; right: 20px; top: 50%; transform: translateY(-50%); width: 20px; height: auto; cursor: pointer;" onclick="togglePassword()">
                    @error('password')
                        <span style="color: red; font-size: 12px;">{{ $message }}</span>
                    @enderror
                </div>
                
                <!-- Remember Me - Individual positioning -->
                <label style="position: absolute; left: 100px; top: 450px; display: flex; align-items: center; font-size: 16px; color: #999999; cursor: pointer;">
                    <input type="checkbox" name="remember" id="remember_me" style="margin-right: 8px; width: 24px; height: 24px; cursor: pointer;">
                    Remember me
                </label>
                
                <!-- Forgot Password - Individual positioning -->
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" style="position: absolute; right: 100px; top: 450px; font-size: 16px; color: #999999; text-decoration: none;">
                        Forgot password?
                    </a>
                @endif
                
                <!-- Login Button - Individual positioning -->
                <button 
                    type="submit" 
                    style="position: absolute; left: 100px; top: 530px; width: 775px; padding: 25px; background-color: #249B57; color: white; font-size: 16px; font-weight: 600; border: none; border-radius: 16px; cursor: pointer; font-family: 'Poppins', sans-serif;"
                >
                    Login
                </button>
                
                <!-- Sign Up Link - Individual positioning -->
                <p style="position: absolute; left: 250px; top: 630px; width: 400px; text-align: center; font-size: 18px; color: #999999; margin: 0;">
                    Don't have an account? 
                    <a href="/register" id="registerLink" style="color: #249B57; text-decoration: none; font-weight: 600;">Sign up here.</a>
                </p>
            </form>
        </div>
        
        <script>
            function togglePassword() {
                const passwordInput = document.getElementById('password');
                passwordInput.type = passwordInput.type === 'password' ? 'text' : 'password';
            }

            // Transition animation when clicking register link
            document.getElementById('registerLink').addEventListener('click', function(e) {
                e.preventDefault();
                
                const leftPanel = document.getElementById('leftPanel');
                const eclipse = document.getElementById('eclipse');
                const logo = document.getElementById('logo');
                const formPanel = document.getElementById('formPanel');
                
                // Animate panels
                leftPanel.classList.add('animate-out-right');
                eclipse.classList.add('animate-out-right');
                logo.classList.add('animate-out-right');
                formPanel.classList.add('animate-out-left');
                
                // Navigate after animation
                setTimeout(() => {
                    window.location.href = '/register';
                }, 450);
            });
        </script>
    </body>
</html>
