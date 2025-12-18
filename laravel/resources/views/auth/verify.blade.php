@extends('layouts.auth')

@section('title', 'Verify Email')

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
            
            <h1 class="brand-title">Verify Your Email</h1>
            <p class="brand-description">We've sent a verification link to your email. Please click the link to verify your account.</p>
            
            <ul class="brand-features">
                <li>Secure your account</li>
                <li>Access all features</li>
                <li>One-time verification</li>
            </ul>
        </div>
    </div>

    <!-- Right Column - Form Section -->
    <div class="auth-form-section">
        <div class="auth-card">
            <div class="auth-card-logo">
                <img src="/assets/images/wizname-logo.png" alt="WizName" style="width: 140px; height: 80px; object-fit: contain;">
            </div>
            
            <h2 class="auth-card-title">Verify Your Email Address</h2>
            <p class="auth-card-subtitle">Before proceeding, please check your email for a verification link.</p>

            @if (session('resent'))
                <div style="background: rgba(16, 185, 129, 0.1); border: 1px solid #10b981; border-radius: 8px; padding: 12px 16px; margin-bottom: 20px; color: #10b981; font-size: 14px;">
                    A fresh verification link has been sent to your email address.
                </div>
            @endif

            <!-- Resend Email Form -->
            <div style="text-align: center; margin: 30px 0;">
                <div style="color: #9ca3af; margin-bottom: 20px;">
                    Didn't receive the email?
                </div>
                <form method="POST" action="{{ route('verification.resend') }}" style="display: inline;">
                    @csrf
                    <button type="submit" class="auth-submit-btn" style="max-width: 300px; margin: 0 auto;">
                        Resend Verification Email
                        <span>→</span>
                    </button>
                </form>
            </div>

            <!-- Back to Dashboard -->
            <div style="margin-top: 30px; text-align: center;">
                <a href="{{ route('user.dashboard') }}" style="color: #9ca3af; font-size: 14px; text-decoration: none; display: inline-flex; align-items: center; gap: 8px;">
                    <i class="fa-solid fa-arrow-left"></i>
                    Back to Dashboard
                </a>
            </div>

            <!-- Footer -->
            <div class="auth-footer" style="margin-top: 40px;">
                By continuing, you agree to our 
                <a href="#">Terms of Service</a> and 
                <a href="#">Privacy Policy</a>
            </div>
        </div>
    </div>
</div>
@endsection
