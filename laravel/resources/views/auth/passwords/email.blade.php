@extends('layouts.auth')

@section('title', 'Forgot Password')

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
            
            <h1 class="brand-title">Password Recovery</h1>
            <p class="brand-description">Don't worry! Enter your email or username and we'll send you a link to reset your password.</p>
            
            <ul class="brand-features">
                <li>Secure password reset</li>
                <li>Email verification</li>
                <li>Quick recovery process</li>
            </ul>
        </div>
    </div>

    <!-- Right Column - Form Section -->
    <div class="auth-form-section">
        <div class="auth-card">
            <div class="auth-card-logo">
                <img src="/assets/images/wizname-logo.png" alt="WizName" style="width: 140px; height: 80px; object-fit: contain;">
            </div>
            
            <h2 class="auth-card-title">Forgot Password?</h2>
            <p class="auth-card-subtitle">Enter your email or username to reset your password</p>

            @if (session('status'))
                <div style="background: rgba(16, 185, 129, 0.1); border: 1px solid #10b981; border-radius: 8px; padding: 12px 16px; margin-bottom: 20px; color: #10b981; font-size: 14px;">
                    {{ session('status') }}
                </div>
            @endif

            <!-- Forgot Password Form -->
            <form method="POST" action="{{ route('password.email') }}" class="auth-form">
                @csrf

                <!-- Email or Username -->
                <div class="form-group">
                    <label for="email" class="form-label">Email Address or Username</label>
                    <div class="form-input-wrapper">
                        <span class="form-input-icon"><i class="fa-solid fa-envelope"></i></span>
                        <input 
                            id="email" 
                            type="text" 
                            class="form-input @error('email') is-invalid @enderror" 
                            name="email" 
                            value="{{ old('email') }}" 
                            required 
                            autofocus
                            placeholder="you@example.com or username"
                        >
                    </div>
                    @error('email')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>

                <!-- Submit Button -->
                <button type="submit" class="auth-submit-btn">
                    Send Reset Link
                    <span>→</span>
                </button>

                <!-- Back to Login -->
                <div style="margin-top: 20px; text-align: center;">
                    <a href="{{ route('login') }}" style="color: #9ca3af; font-size: 14px; text-decoration: none; display: inline-flex; align-items: center; gap: 8px;">
                        <i class="fa-solid fa-arrow-left"></i>
                        Back to Login
                    </a>
                </div>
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
@endsection
