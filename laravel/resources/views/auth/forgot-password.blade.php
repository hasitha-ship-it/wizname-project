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
            <p class="brand-description">No worries! Enter your account information and we'll send you a password reset link.</p>
            
            <ul class="brand-features">
                <li>Secure password reset</li>
                <li>Quick email delivery</li>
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
            
            <h2 class="auth-card-title">Forgot Password?</h2>
            <p class="auth-card-subtitle">Enter your account information to receive a reset link</p>

            <!-- Success/Error Messages -->
            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-error">
                    @foreach ($errors->all() as $error)
                        {{ $error }}
                    @endforeach
                </div>
            @endif

            <!-- Forgot Password Form -->
            <form method="POST" action="{{ route('password.email') }}" class="auth-form">
                @csrf

                <!-- Lookup Type Selection -->
                <div class="form-group">
                    <label class="form-label">Find your account by:</label>
                    <div class="radio-group">
                        <label class="radio-option">
                            <input type="radio" name="lookup_type" value="username" checked onchange="updatePlaceholder()">
                            <span>Username</span>
                        </label>
                        <label class="radio-option">
                            <input type="radio" name="lookup_type" value="email" onchange="updatePlaceholder()">
                            <span>Email</span>
                        </label>
                        <label class="radio-option">
                            <input type="radio" name="lookup_type" value="domain" onchange="updatePlaceholder()">
                            <span>Domain Name</span>
                        </label>
                    </div>
                </div>

                <!-- Dynamic Input Field -->
                <div class="form-group">
                    <label for="lookup_value" class="form-label">
                        <i class="fa-solid fa-user icon"></i>
                        <span id="input-label">Username</span>
                    </label>
                    <div class="form-input-wrapper">
                        <input 
                            type="text" 
                            id="lookup_value" 
                            name="lookup_value" 
                            class="form-input @error('lookup_value') error @enderror" 
                            placeholder="Enter your username"
                            value="{{ old('lookup_value') }}"
                            required
                        >
                    </div>
                    @error('lookup_value')
                        <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Submit Button -->
                <button type="submit" class="btn-primary btn-full">
                    Send Reset Link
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
    .radio-group {
        display: flex;
        gap: 16px;
        margin-top: 8px;
        justify-content: center;
    }
    
    .radio-option {
        display: flex;
        align-items: center;
        gap: 8px;
        cursor: pointer;
        padding: 12px 16px;
        border: 1px solid #2a2a2a;
        border-radius: 8px;
        background: #0a0a0a;
        transition: all 0.2s;
    }
    
    .radio-option:hover {
        border-color: #ffa41f;
        background: #1a1a1a;
    }
    
    .radio-option input[type="radio"] {
        accent-color: #ffa41f;
        cursor: pointer;
    }
    
    .radio-option span {
        color: #ffffff;
        font-size: 14px;
    }
    
    /* Center the "Find your account by:" label */
    .form-group .form-label {
        text-align: center;
        display: block;
        margin-bottom: 8px;
    }
    
    /* Send Reset Link Button Styling */
    .btn-primary.btn-full {
        width: 100%;
        padding: 14px;
        background: linear-gradient(135deg, #ffa41f 0%, #ff8c00 100%);
        color: #ffffff;
        border: none;
        border-radius: 8px;
        font-size: 16px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(255, 164, 31, 0.3);
    }
    
    .btn-primary.btn-full:hover {
        background: linear-gradient(135deg, #ff8c00 0%, #ffa41f 100%);
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(255, 164, 31, 0.4);
    }
    
    .btn-primary.btn-full:active {
        transform: translateY(0);
    }
    
    .alert {
        padding: 12px 16px;
        border-radius: 8px;
        margin-bottom: 20px;
    }
    
    .alert-success {
        background: rgba(16, 185, 129, 0.1);
        border: 1px solid #10b981;
        color: #10b981;
    }
    
    .alert-error {
        background: rgba(239, 68, 68, 0.1);
        border: 1px solid #ef4444;
        color: #ef4444;
    }
</style>

<script>
    function updatePlaceholder() {
        const selectedType = document.querySelector('input[name="lookup_type"]:checked').value;
        const input = document.getElementById('lookup_value');
        const label = document.getElementById('input-label');
        
        switch(selectedType) {
            case 'username':
                input.placeholder = 'Enter your username';
                label.textContent = 'Username';
                break;
            case 'email':
                input.placeholder = 'Enter your email address';
                label.textContent = 'Email Address';
                break;
            case 'domain':
                input.placeholder = 'Enter your domain name';
                label.textContent = 'Domain Name';
                break;
        }
    }
</script>
@endsection
