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
            <p class="brand-description">Your new password must be different from previously used passwords.</p>
            
            <ul class="brand-features">
                <li>Secure encryption</li>
                <li>Password strength validation</li>
                <li>Instant access after reset</li>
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
            <p class="auth-card-subtitle">Enter your new password below</p>

            <!-- Error Messages -->
            @if ($errors->any())
                <div class="alert alert-error">
                    @foreach ($errors->all() as $error)
                        {{ $error }}<br>
                    @endforeach
                </div>
            @endif

            <!-- Reset Password Form -->
            <form method="POST" action="{{ route('password.update') }}" class="auth-form">
                @csrf

                <input type="hidden" name="token" value="{{ $token }}">

                <!-- Email Address -->
                <div class="form-group">
                    <label for="email" class="form-label">
                        <i class="fa-solid fa-envelope icon"></i>
                        Email Address
                    </label>
                    <div class="form-input-wrapper">
                        <input 
                            type="email" 
                            id="email" 
                            name="email" 
                            class="form-input @error('email') error @enderror" 
                            placeholder="Enter your email"
                            value="{{ request('email') ?? old('email') }}"
                            required
                        >
                    </div>
                    @error('email')
                        <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>

                <!-- New Password -->
                <div class="form-group">
                    <label for="password" class="form-label">
                        <i class="fa-solid fa-lock icon"></i>
                        New Password
                    </label>
                    <div class="form-input-wrapper">
                        <input 
                            type="password" 
                            id="password" 
                            name="password" 
                            class="form-input @error('password') error @enderror" 
                            placeholder="Enter new password (min. 8 characters)"
                            required
                        >
                    </div>
                    @error('password')
                        <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Confirm Password -->
                <div class="form-group">
                    <label for="password_confirmation" class="form-label">
                        <i class="fa-solid fa-lock icon"></i>
                        Confirm Password
                    </label>
                    <div class="form-input-wrapper">
                        <input 
                            type="password" 
                            id="password_confirmation" 
                            name="password_confirmation" 
                            class="form-input" 
                            placeholder="Confirm your new password"
                            required
                        >
                    </div>
                </div>

                <!-- Submit Button -->
                <button type="submit" class="btn-primary btn-full">
                    Reset Password
                </button>

                <!-- Back to Login Link -->
                <div class="auth-footer" style="margin-top: 20px; text-align: center;">
                    <a href="{{ route('login') }}" class="auth-link" style="color: #ffa41f; text-decoration: none; display: inline-flex; align-items: center; gap: 8px;">
                        <i class="fa-solid fa-arrow-left"></i>
                        Back to Login
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    .alert {
        padding: 12px 16px;
        border-radius: 8px;
        margin-bottom: 20px;
    }
    
    .alert-error {
        background: rgba(239, 68, 68, 0.1);
        border: 1px solid #ef4444;
        color: #ef4444;
    }
</style>
@endsection
