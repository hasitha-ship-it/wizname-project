@extends('layouts.auth')

@section('title', 'Admin Login')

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
            
            <h1 class="brand-title">Admin Portal</h1>
            <p class="brand-description">Secure access to administrative dashboard. For authorized administrators only.</p>
            
            <ul class="brand-features">
                <li>Enhanced security</li>
                <li>Full system control</li>
                <li>Real-time monitoring</li>
            </ul>
        </div>
    </div>

    <!-- Right Column - Form Section -->
    <div class="auth-form-section">
        <div class="auth-card">
            <div class="auth-card-logo">
                <img src="/assets/images/wizname-logo.png" alt="WizName" style="width: 140px; height: 80px; object-fit: contain;">
            </div>
            
            <h2 class="auth-card-title">Admin Login</h2>
            <p class="auth-card-subtitle">Enter your administrator credentials</p>
            
            <!-- Login Form -->
            <form method="POST" action="{{ route('admin.login.post') }}" class="auth-form">
                @csrf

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
                            placeholder="admin@example.com"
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
                </div>

                <!-- Remember Me -->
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
                </div>

                <!-- Submit Button -->
                <button type="submit" class="auth-submit-btn">
                    Admin Log in
                    <span>→</span>
                </button>
            </form>

            <!-- Footer -->
            <div class="auth-footer">
                This is a secure admin portal. Unauthorized access is prohibited.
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
