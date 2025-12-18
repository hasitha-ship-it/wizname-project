@extends('layouts.auth')

@section('title', 'Reset Password')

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
            
            <h1 class="brand-title">Create New Password</h1>
            <p class="brand-description">Enter your new password below. Make sure it's strong and secure.</p>
            
            <ul class="brand-features">
                <li>Minimum 8 characters</li>
                <li>Mix letters and numbers</li>
                <li>Use special characters</li>
            </ul>
        </div>
    </div>

    <!-- Right Column - Form Section -->
    <div class="auth-form-section">
        <div class="auth-card">
            <div class="auth-card-logo">
                <img src="/assets/images/wizname-logo.png" alt="WizName" style="width: 140px; height: 80px; object-fit: contain;">
            </div>
            
            <h2 class="auth-card-title">Reset Password</h2>
            <p class="auth-card-subtitle">Enter your new password</p>

            <!-- Reset Password Form -->
            <form method="POST" action="{{ route('password.update') }}" class="auth-form">
                @csrf
                <input type="hidden" name="token" value="{{ $token }}">

                <!-- Email Address (Read-only) -->
                <div class="form-group">
                    <label for="email" class="form-label">Email Address</label>
                    <div class="form-input-wrapper">
                        <span class="form-input-icon"><i class="fa-solid fa-envelope"></i></span>
                        <input 
                            id="email" 
                            type="email" 
                            class="form-input @error('email') is-invalid @enderror" 
                            name="email" 
                            value="{{ $email ?? old('email') }}" 
                            required 
                            autofocus
                            readonly
                            style="background: #0f0f0f; cursor: not-allowed;"
                        >
                    </div>
                    @error('email')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>

                <!-- New Password -->
                <div class="form-group">
                    <label for="password" class="form-label">New Password</label>
                    <div class="form-input-wrapper">
                        <span class="form-input-icon"><i class="fa-solid fa-lock"></i></span>
                        <input 
                            id="password" 
                            type="password" 
                            class="form-input @error('password') is-invalid @enderror" 
                            name="password" 
                            required
                            placeholder="••••••••"
                        >
                        <button type="button" class="password-toggle" onclick="togglePassword('password')"><i class="fa-solid fa-eye"></i></button>
                    </div>
                    @error('password')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>

                <!-- Confirm Password -->
                <div class="form-group">
                    <label for="password-confirm" class="form-label">Confirm Password</label>
                    <div class="form-input-wrapper">
                        <span class="form-input-icon"><i class="fa-solid fa-lock"></i></span>
                        <input 
                            id="password-confirm" 
                            type="password" 
                            class="form-input" 
                            name="password_confirmation" 
                            required
                            placeholder="••••••••"
                        >
                        <button type="button" class="password-toggle" onclick="togglePassword('password-confirm')"><i class="fa-solid fa-eye"></i></button>
                    </div>
                </div>

                <!-- Submit Button -->
                <button type="submit" class="auth-submit-btn" style="position: relative; overflow: hidden;">
                    Reset Password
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
            <div class="auth-footer" style="margin-top: 40px;">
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
