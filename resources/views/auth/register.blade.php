<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Register - RFM Apparel</title>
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
        </style>
    </head>
    <body class="min-h-screen" style="font-family: 'Poppins', sans-serif; margin: 0; padding: 0; overflow: hidden; background-color: white;">
        
        <!-- Register form container on the LEFT -->
        <div id="formPanel" class="panel-transition" style="position: absolute; left: 0; top: 0; width: 50%; height: 100vh; background-color: white; z-index: 4;">
            
            <!-- Create Account Heading -->
            <h1 style="position: absolute; left: 97px; top: 100px; font-size: 56px; font-weight: 660; color: #249B57; margin: 0;">
                CREATE ACCOUNT
            </h1>
            
            <!-- Subheading -->
            <p style="position: absolute; left: 100px; top: 182px; font-size: 28px; font-weight: 200; color: #999999; margin: 0;">
                Join us! Please create your account.
            </p>
            
            <!-- Register Form -->
            <form method="POST" action="{{ route('register') }}" style="position: relative;">
                @csrf
                
                <!-- Full Name Input -->
                <div style="position: absolute; left: 100px; top: 250px; width: 775px;">
                    <input 
                        id="name" 
                        type="text" 
                        name="name" 
                        value="{{ old('name') }}" 
                        required 
                        autofocus 
                        autocomplete="name"
                        placeholder="Full Name"
                        style="width: 100%; padding: 25px 20px; font-size: 14px; color: #249B57; background-color: #D2FFE5; border: none; border-radius: 16px; font-family: 'Poppins', sans-serif; outline: none; box-sizing: border-box;"
                    />
                    @error('name')
                        <span style="color: red; font-size: 12px;">{{ $message }}</span>
                    @enderror
                </div>
                
                <!-- Email Address Input -->
                <div style="position: absolute; left: 100px; top: 350px; width: 775px;">
                    <input 
                        id="email" 
                        type="email" 
                        name="email" 
                        value="{{ old('email') }}" 
                        required 
                        autocomplete="username"
                        placeholder="Email Address"
                        style="width: 100%; padding: 25px 20px; font-size: 14px; color: #249B57; background-color: #D2FFE5; border: none; border-radius: 16px; font-family: 'Poppins', sans-serif; outline: none; box-sizing: border-box;"
                    />
                    @error('email')
                        <span style="color: red; font-size: 12px;">{{ $message }}</span>
                    @enderror
                </div>
                
                <!-- Create Password Input -->
                <div style="position: absolute; left: 100px; top: 450px; width: 775px;">
                    <input 
                        id="password" 
                        type="password" 
                        name="password" 
                        required 
                        autocomplete="new-password"
                        placeholder="Create Password"
                        style="width: 100%; padding: 25px 20px; padding-right: 50px; font-size: 14px; color: #249B57; background-color: #D2FFE5; border: none; border-radius: 16px; font-family: 'Poppins', sans-serif; outline: none; box-sizing: border-box;"
                    />
                    <img src="/images/hide.png" alt="Toggle password" style="position: absolute; right: 20px; top: 50%; transform: translateY(-50%); width: 20px; height: auto; cursor: pointer;" onclick="togglePassword('password')">
                    @error('password')
                        <span style="color: red; font-size: 12px;">{{ $message }}</span>
                    @enderror
                </div>
                
                <!-- Confirm Password Input -->
                <div style="position: absolute; left: 100px; top: 550px; width: 775px;">
                    <input 
                        id="password_confirmation" 
                        type="password" 
                        name="password_confirmation" 
                        required 
                        autocomplete="new-password"
                        placeholder="Confirm Password"
                        style="width: 100%; padding: 25px 20px; padding-right: 50px; font-size: 14px; color: #249B57; background-color: #D2FFE5; border: none; border-radius: 16px; font-family: 'Poppins', sans-serif; outline: none; box-sizing: border-box;"
                    />
                    <img src="/images/hide.png" alt="Toggle password" style="position: absolute; right: 20px; top: 50%; transform: translateY(-50%); width: 20px; height: auto; cursor: pointer;" onclick="togglePassword('password_confirmation')">
                    @error('password_confirmation')
                        <span style="color: red; font-size: 12px;">{{ $message }}</span>
                    @enderror
                </div>
                
                <!-- Sign Up Button -->
                <button 
                    type="submit" 
                    style="position: absolute; left: 100px; top: 650px; width: 775px; padding: 25px; background-color: #249B57; color: white; font-size: 16px; font-weight: 600; border: none; border-radius: 16px; cursor: pointer; font-family: 'Poppins', sans-serif;"
                >
                    Sign Up
                </button>
                
                <!-- Log In Link -->
                <p style="position: absolute; left: 250px; top: 750px; width: 400px; text-align: center; font-size: 18px; color: #999999; margin: 0;">
                    Already have an account? 
                    <a href="/login" id="loginLink" style="color: #249B57; text-decoration: none; font-weight: 600;">Log in.</a>
                </p>
            </form>
        </div>
        
        <!-- Entire RIGHT side background -->
        <div id="rightPanel" class="panel-transition" style="position: absolute; right: 0; top: 0; width: 100%; height: 100vh; background-image: url('/images/entireLeft.png'); background-size: cover; background-position: center; background-repeat: no-repeat; z-index: 1; transform: scaleX(-1);"></div>
        
        <!-- Eclipse behind RFM logo (on RIGHT side, mirrored) -->
        <div id="eclipse" class="panel-transition" style="position: absolute; right: 140px; top: -3px; z-index: 2; transform: scaleX(-1);">
            <img src="/images/eclipse.png" alt="Eclipse" style="width: 700px; height: auto;">
        </div>
        
        <!-- RFM Logo on top of eclipse (on RIGHT side) -->
        <div id="logo" class="panel-transition" style="position: absolute; right: 300px; top: 175px; z-index: 3;">
            <img src="/images/RFM.png" alt="RFM Logo" style="width: 375px; height: auto;">
        </div>
        
        <script>
            function togglePassword(fieldId) {
                const passwordInput = document.getElementById(fieldId);
                passwordInput.type = passwordInput.type === 'password' ? 'text' : 'password';
            }

            // Transition animation when clicking login link
            document.getElementById('loginLink').addEventListener('click', function(e) {
                e.preventDefault();
                
                const formPanel = document.getElementById('formPanel');
                const rightPanel = document.getElementById('rightPanel');
                const eclipse = document.getElementById('eclipse');
                const logo = document.getElementById('logo');
                
                // Animate panels - form goes right, right panel goes left
                formPanel.classList.add('animate-out-right');
                rightPanel.classList.add('animate-out-left');
                eclipse.classList.add('animate-out-left');
                logo.classList.add('animate-out-left');
                
                // Navigate after animation
                setTimeout(() => {
                    window.location.href = '/login';
                }, 450);
            });
        </script>
    </body>
</html>
