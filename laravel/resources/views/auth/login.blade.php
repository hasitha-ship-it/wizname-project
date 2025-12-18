@extends('layouts.auth')

@section('title', 'Login')

@section('content')
<div class="auth-container">
    <!-- Left Column - Brand Section -->
    <div class="auth-brand-section">
        <div class="brand-content">
            <div class="brand-logo">
                <img src="/assets/images/wizname-logo.png" alt="WizName Logo" style="width: 140px; height: 80px; object-fit: contain;">
            </div>
            
            <div class="brand-illustration">
                <img src="{{ asset('images/brand-illustration.png') }}" alt="Brand Illustration">
            </div>
            
            <h1 class="brand-title">Welcome back to WizName</h1>
            <p class="brand-description">Access your account and continue your journey with us. Secure, fast, and reliable authentication.</p>
            
            <ul class="brand-features">
                <li>Secure authentication</li>
                <li>Lightning-fast access</li>
                <li>24/7 customer support</li>
            </ul>
        </div>
    </div>

    <!-- Right Column - Form Section -->
    <div class="auth-form-section">
        <div class="auth-card">
            <div class="auth-card-logo">
                <img src="/assets/images/wizname-logo.png" alt="WizName" style="width: 140px; height: 80px; object-fit: contain;">
            </div>
            
            <h2 class="auth-card-title">Welcome back</h2>
            <p class="auth-card-subtitle">Enter your credentials to access your account</p>
            
            <!-- Tab Navigation -->
            <div class="auth-tabs">
                <a href="{{ route('login') }}" class="auth-tab active">Log in</a>
                <a href="{{ route('register') }}" class="auth-tab">Sign up</a>
            </div>

            <!-- Login Form -->
            <form method="POST" action="{{ route('login') }}" class="auth-form">
                @csrf
                
                <!-- Hidden redirect field to preserve redirect URL -->
                @if(request()->has('redirect'))
                    <input type="hidden" name="redirect" value="{{ request()->input('redirect') }}">
                @endif

                <!-- Email Address -->
                <div class="form-group">
                    <label for="email" class="form-label">Email address</label>
                    <div class="form-input-wrapper">
                        <span class="form-input-icon"><i class="fa-solid fa-envelope"></i></span>
                        <input 
                            id="email" 
                            type="email" 
                            class="form-input @error('email') is-invalid @enderror" 
                            name="email" 
                            value="{{ old('email') }}" 
                            required 
                            autocomplete="email" 
                            autofocus
                            placeholder="you@example.com"
                        >
                    </div>
                    @error('email')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>

                <!-- Password -->
                <div class="form-group">
                    <label for="password" class="form-label">Password</label>
                    <div class="form-input-wrapper">
                        <span class="form-input-icon"><i class="fa-solid fa-lock"></i></span>
                        <input 
                            id="password" 
                            type="password" 
                            class="form-input @error('password') is-invalid @enderror" 
                            name="password" 
                            required 
                            autocomplete="current-password"
                            placeholder="••••••••"
                        >
                        <button type="button" class="password-toggle" onclick="togglePassword('password')"><i class="fa-solid fa-eye"></i></button>
                    </div>
                    @error('password')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                    
                    <!-- Forgot Password Link -->
                    <!-- <div style="margin-top: 8px; text-align: right;">
                        <a href="{{ route('password.request') }}" style="color: #ffa41f; font-size: 14px; text-decoration: none;">
                            Forgot Password?
                        </a>
                    </div> -->
                </div>

                <!-- Remember Me & Forgot Password -->
                <div class="form-row">
                    <div class="form-checkbox-wrapper">
                        <input 
                            class="form-checkbox" 
                            type="checkbox" 
                            name="remember" 
                            id="remember" 
                            {{ old('remember') ? 'checked' : '' }}
                        >
                        <label class="form-checkbox-label" for="remember">
                            Remember me
                        </label>
                    </div>
                    
                    @if (Route::has('password.request'))
                        <a class="form-link" href="{{ route('password.request') }}">
                            Forgot password?
                        </a>
                    @endif
                </div>

                <!-- Submit Button -->
                <button type="submit" class="auth-submit-btn">
                    Log in
                    <span>→</span>
                </button>
            </form>

            <!-- Footer -->
            <div class="auth-footer">
                By continuing, you agree to our 
                <a href="#">Terms of Service</a> and 
                <a href="#">Privacy Policy</a>
            </div>
        </div>
    </div>
</div>

<script>
function togglePassword(inputId) {
    const input = document.getElementById(inputId);
    const button = input.nextElementSibling;
    const icon = button.querySelector('i');
    
    if (input.type === 'password') {
        input.type = 'text';
        icon.className = 'fa-solid fa-eye-slash';
    } else {
        input.type = 'password';
        icon.className = 'fa-solid fa-eye';
    }
}
</script>
@endsection
