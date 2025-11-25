<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth" id="top">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Profile - RFM Apparel</title>
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen overflow-y-scroll relative" style="font-family: 'Poppins', sans-serif; background-color: white;">
        <!-- Top navigation bar (z-40) -->
        <div class="absolute z-40" style="top: 20px; left: 50%; transform: translateX(-50%); width: 1700px; height: 80px; background-image: url('/images/Top2.png'); background-size: 100% 100%; background-repeat: no-repeat;"></div>
        
        <!-- Logo on top of navigation bar (z-50) -->
        <a href="/dashboard" class="absolute z-50" style="left: 200px; top: 25px; cursor: pointer;">
            <img src="/images/Logo2.png" alt="RFM Logo" style="width: 60px; height: 60px;">
        </a>
        
        <!-- Navigation Menu (z-50) -->
        <nav class="absolute z-50" style="left: 350px; top: 45px;">
            <ul style="display: flex; gap: 40px; list-style: none; margin: 0; padding: 0;">
                <li>
                    <a href="/dashboard#categories" style="font-size: 16px; font-weight: 700; color: white; text-decoration: none; cursor: pointer;">
                        Categories
                    </a>
                </li>
                <li>
                    <a href="/dashboard#products" style="font-size: 16px; font-weight: 700; color: white; text-decoration: none; cursor: pointer;">
                        Products
                    </a>
                </li>
                <li>
                    <a href="/dashboard#how-it-works" style="font-size: 16px; font-weight: 700; color: white; text-decoration: none; cursor: pointer;">
                        How it Works
                    </a>
                </li>
                <li>
                    <a href="/dashboard#pricing" style="font-size: 16px; font-weight: 700; color: white; text-decoration: none; cursor: pointer;">
                        Pricing
                    </a>
                </li>
                <li>
                    <a href="/dashboard#gallery" style="font-size: 16px; font-weight: 700; color: white; text-decoration: none; cursor: pointer;">
                        Gallery
                    </a>
                </li>
            </ul>
        </nav>
        
        <!-- User Dropdown (z-50) -->
        <div class="absolute z-50" style="right: 300px; top: 35px;">
            <div style="position: relative;">
                <button id="userDropdownBtn" style="font-size: 16px; font-weight: 700; color: white; text-decoration: none; cursor: pointer; background: none; border: none; padding: 10px 15px;">
                    {{ Auth::user()->name }}
                </button>
                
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
        <div class="absolute z-50" style="right: 200px; top: 40px;">
            <img src="/images/Bag.png" alt="Shopping Cart" style="width: 60px; height: auto;">
        </div>

        <!-- Profile Content Container (z-30) -->
        <div class="relative z-30" style="padding-top: 180px; padding-bottom: 100px; min-height: 100vh;">
            <div style="max-width: 1400px; margin: 0 auto; padding: 0 150px;">
                
                <!-- Page Heading -->
                <h1 style="font-size: 48px; font-weight: 800; color: #249B57; margin-bottom: 40px;">
                    Profile Settings
                </h1>

                <!-- Profile Information Section -->
                <div style="background-color: white; border-radius: 16px; padding: 40px; margin-bottom: 30px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
                    <h2 style="font-size: 28px; font-weight: 700; color: #249B57; margin-bottom: 10px;">
                        Profile Information
                    </h2>
                    <p style="font-size: 14px; color: #999999; margin-bottom: 30px;">
                        Update your account's profile information and email address.
                    </p>

                    <form method="post" action="{{ route('profile.update') }}">
                        @csrf
                        @method('patch')

                        <!-- Name Input -->
                        <div style="margin-bottom: 25px;">
                            <label for="name" style="display: block; font-size: 14px; font-weight: 600; color: #249B57; margin-bottom: 8px;">
                                Name
                            </label>
                            <input 
                                id="name" 
                                name="name" 
                                type="text" 
                                value="{{ old('name', $user->name) }}" 
                                required 
                                autofocus 
                                autocomplete="name"
                                style="width: 100%; max-width: 600px; padding: 15px 20px; font-size: 14px; color: #249B57; background-color: #D2FFE5; border: none; border-radius: 12px; font-family: 'Poppins', sans-serif; outline: none;"
                            />
                            @error('name')
                                <span style="color: #ef4444; font-size: 12px; margin-top: 5px; display: block;">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Email Input -->
                        <div style="margin-bottom: 25px;">
                            <label for="email" style="display: block; font-size: 14px; font-weight: 600; color: #249B57; margin-bottom: 8px;">
                                Email
                            </label>
                            <input 
                                id="email" 
                                name="email" 
                                type="email" 
                                value="{{ old('email', $user->email) }}" 
                                required 
                                autocomplete="username"
                                style="width: 100%; max-width: 600px; padding: 15px 20px; font-size: 14px; color: #249B57; background-color: #D2FFE5; border: none; border-radius: 12px; font-family: 'Poppins', sans-serif; outline: none;"
                            />
                            @error('email')
                                <span style="color: #ef4444; font-size: 12px; margin-top: 5px; display: block;">{{ $message }}</span>
                            @enderror

                            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                                <div style="margin-top: 10px;">
                                    <p style="font-size: 14px; color: #999999;">
                                        Your email address is unverified.
                                        <button form="send-verification" style="color: #249B57; text-decoration: underline; background: none; border: none; cursor: pointer; font-family: 'Poppins', sans-serif;">
                                            Click here to re-send the verification email.
                                        </button>
                                    </p>
                                    @if (session('status') === 'verification-link-sent')
                                        <p style="margin-top: 10px; font-size: 14px; color: #00E286;">
                                            A new verification link has been sent to your email address.
                                        </p>
                                    @endif
                                </div>
                            @endif
                        </div>

                        <!-- Save Button -->
                        <div style="display: flex; align-items: center; gap: 15px;">
                            <button 
                                type="submit" 
                                style="padding: 15px 40px; background-color: #249B57; color: white; font-size: 16px; font-weight: 600; border: none; border-radius: 12px; cursor: pointer; font-family: 'Poppins', sans-serif;"
                            >
                                Save Changes
                            </button>
                            @if (session('status') === 'profile-updated')
                                <p style="font-size: 14px; color: #00E286; font-weight: 600;">
                                    Saved!
                                </p>
                            @endif
                        </div>
                    </form>

                    <form id="send-verification" method="post" action="{{ route('verification.send') }}" style="display: none;">
                        @csrf
                    </form>
                </div>

                <!-- Update Password Section -->
                <div style="background-color: white; border-radius: 16px; padding: 40px; margin-bottom: 30px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
                    <h2 style="font-size: 28px; font-weight: 700; color: #249B57; margin-bottom: 10px;">
                        Update Password
                    </h2>
                    <p style="font-size: 14px; color: #999999; margin-bottom: 30px;">
                        Ensure your account is using a long, random password to stay secure.
                    </p>

                    <form method="post" action="{{ route('password.update') }}">
                        @csrf
                        @method('put')

                        <!-- Current Password -->
                        <div style="margin-bottom: 25px;">
                            <label for="update_password_current_password" style="display: block; font-size: 14px; font-weight: 600; color: #249B57; margin-bottom: 8px;">
                                Current Password
                            </label>
                            <input 
                                id="update_password_current_password" 
                                name="current_password" 
                                type="password" 
                                autocomplete="current-password"
                                style="width: 100%; max-width: 600px; padding: 15px 20px; font-size: 14px; color: #249B57; background-color: #D2FFE5; border: none; border-radius: 12px; font-family: 'Poppins', sans-serif; outline: none;"
                            />
                            @error('current_password', 'updatePassword')
                                <span style="color: #ef4444; font-size: 12px; margin-top: 5px; display: block;">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- New Password -->
                        <div style="margin-bottom: 25px;">
                            <label for="update_password_password" style="display: block; font-size: 14px; font-weight: 600; color: #249B57; margin-bottom: 8px;">
                                New Password
                            </label>
                            <input 
                                id="update_password_password" 
                                name="password" 
                                type="password" 
                                autocomplete="new-password"
                                style="width: 100%; max-width: 600px; padding: 15px 20px; font-size: 14px; color: #249B57; background-color: #D2FFE5; border: none; border-radius: 12px; font-family: 'Poppins', sans-serif; outline: none;"
                            />
                            @error('password', 'updatePassword')
                                <span style="color: #ef4444; font-size: 12px; margin-top: 5px; display: block;">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Confirm Password -->
                        <div style="margin-bottom: 25px;">
                            <label for="update_password_password_confirmation" style="display: block; font-size: 14px; font-weight: 600; color: #249B57; margin-bottom: 8px;">
                                Confirm Password
                            </label>
                            <input 
                                id="update_password_password_confirmation" 
                                name="password_confirmation" 
                                type="password" 
                                autocomplete="new-password"
                                style="width: 100%; max-width: 600px; padding: 15px 20px; font-size: 14px; color: #249B57; background-color: #D2FFE5; border: none; border-radius: 12px; font-family: 'Poppins', sans-serif; outline: none;"
                            />
                            @error('password_confirmation', 'updatePassword')
                                <span style="color: #ef4444; font-size: 12px; margin-top: 5px; display: block;">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Save Button -->
                        <div style="display: flex; align-items: center; gap: 15px;">
                            <button 
                                type="submit" 
                                style="padding: 15px 40px; background-color: #249B57; color: white; font-size: 16px; font-weight: 600; border: none; border-radius: 12px; cursor: pointer; font-family: 'Poppins', sans-serif;"
                            >
                                Save Changes
                            </button>
                            @if (session('status') === 'password-updated')
                                <p style="font-size: 14px; color: #00E286; font-weight: 600;">
                                    Saved!
                                </p>
                            @endif
                        </div>
                    </form>
                </div>

                <!-- Delete Account Section -->
                <div style="background-color: white; border-radius: 16px; padding: 40px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
                    <h2 style="font-size: 28px; font-weight: 700; color: #ef4444; margin-bottom: 10px;">
                        Delete Account
                    </h2>
                    <p style="font-size: 14px; color: #999999; margin-bottom: 30px;">
                        Once your account is deleted, all of its resources and data will be permanently deleted. Before deleting your account, please download any data or information that you wish to retain.
                    </p>

                    <button 
                        onclick="document.getElementById('deleteModal').style.display='flex'"
                        style="padding: 15px 40px; background-color: #ef4444; color: white; font-size: 16px; font-weight: 600; border: none; border-radius: 12px; cursor: pointer; font-family: 'Poppins', sans-serif;"
                    >
                        Delete Account
                    </button>
                </div>

            </div>
        </div>

        <!-- Delete Account Modal -->
        <div id="deleteModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background-color: rgba(0,0,0,0.5); z-index: 1000; align-items: center; justify-content: center;">
            <div style="background-color: white; border-radius: 16px; padding: 40px; max-width: 500px; margin: 20px;">
                <h2 style="font-size: 24px; font-weight: 700; color: #249B57; margin-bottom: 15px;">
                    Are you sure you want to delete your account?
                </h2>
                <p style="font-size: 14px; color: #999999; margin-bottom: 30px;">
                    Once your account is deleted, all of its resources and data will be permanently deleted. Please enter your password to confirm you would like to permanently delete your account.
                </p>

                <form method="post" action="{{ route('profile.destroy') }}">
                    @csrf
                    @method('delete')

                    <div style="margin-bottom: 25px;">
                        <label for="password" style="display: block; font-size: 14px; font-weight: 600; color: #249B57; margin-bottom: 8px;">
                            Password
                        </label>
                        <input 
                            id="password" 
                            name="password" 
                            type="password" 
                            placeholder="Enter your password"
                            style="width: 100%; padding: 15px 20px; font-size: 14px; color: #249B57; background-color: #D2FFE5; border: none; border-radius: 12px; font-family: 'Poppins', sans-serif; outline: none;"
                        />
                        @error('password', 'userDeletion')
                            <span style="color: #ef4444; font-size: 12px; margin-top: 5px; display: block;">{{ $message }}</span>
                        @enderror
                    </div>

                    <div style="display: flex; gap: 15px; justify-content: flex-end;">
                        <button 
                            type="button"
                            onclick="document.getElementById('deleteModal').style.display='none'"
                            style="padding: 12px 30px; background-color: #e5e7eb; color: #4b5563; font-size: 16px; font-weight: 600; border: none; border-radius: 12px; cursor: pointer; font-family: 'Poppins', sans-serif;"
                        >
                            Cancel
                        </button>
                        <button 
                            type="submit" 
                            style="padding: 12px 30px; background-color: #ef4444; color: white; font-size: 16px; font-weight: 600; border: none; border-radius: 12px; cursor: pointer; font-family: 'Poppins', sans-serif;"
                        >
                            Delete Account
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <script>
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

            // Close modal when clicking outside
            document.getElementById('deleteModal').addEventListener('click', function(e) {
                if (e.target === this) {
                    this.style.display = 'none';
                }
            });

            // Show delete modal if there are validation errors
            const hasUserDeletionErrors = {{ $errors->userDeletion->isNotEmpty() ? 'true' : 'false' }};
            if (hasUserDeletionErrors) {
                document.getElementById('deleteModal').style.display = 'flex';
            }
        </script>
    </body>
</html>
