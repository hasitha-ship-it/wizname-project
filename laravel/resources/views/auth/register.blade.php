@extends('layouts.auth')

@section('title', 'Register')

@section('content')
<div class="auth-container">
    <!-- Left Column - Brand Section -->
    <div class="auth-brand-section">
        <div class="brand-content" id="reg-brand-content">
            <div class="brand-logo">
                <img src="{{ asset('assets/images/wizname-logo.png') }}" alt="WizName Logo" style="width: 140px; height: 80px; object-fit: contain;">
            </div>
            
            <div class="brand-illustration">
                <img src="{{ asset('images/brand-illustration.png') }}" alt="Brand Illustration">
            </div>
            
            <h1 class="brand-title">Join WizName today</h1>
            <p class="brand-description">Create your account and unlock all the amazing features we have to offer. It only takes a minute!</p>
            
            <ul class="brand-features">
                <li>Quick and easy setup</li>
                <li>Free to get started</li>
                <li>Cancel anytime</li>
            </ul>
        </div>
    </div>

    <!-- Right Column - Form Section -->
    <div class="auth-form-section">
        <div class="auth-card">
            <div class="auth-card-logo">
                <img src="{{ asset('assets/images/wizname-logo.png') }}" alt="WizName" style="width: 140px; height: 80px; object-fit: contain;">
            </div>
            
            <h2 class="auth-card-title">Create your account</h2>
            <p class="auth-card-subtitle">Sign up to get started with your free account</p>
            
            <!-- Tab Navigation -->
            <div class="auth-tabs">
                <a href="{{ route('login') }}" class="auth-tab">Log in</a>
                <a href="{{ route('register') }}" class="auth-tab active">Register</a>
            </div>

            <!-- Register Form -->
            <form method="POST" action="{{ route('register') }}" class="auth-form">
                @csrf
                
                <!-- Hidden redirect field to preserve redirect URL -->
                @if(request()->has('redirect'))
                    <input type="hidden" name="redirect" value="{{ request()->input('redirect') }}">
                @endif

                <!-- Personal Information Section -->
                <div class="form-section">
                    <div class="form-section-title">Personal Information</div>
                    
                    <div class="form-grid-2col">
                        <!-- First Name -->
                        <div class="form-group">
                            <label for="first_name" class="form-label">First name</label>
                            <div class="form-input-wrapper">
                                <span class="form-input-icon"><i class="fa-solid fa-user"></i></span>
                                <input 
                                    id="first_name" 
                                    type="text" 
                                    class="form-input @error('first_name') is-invalid @enderror" 
                                    name="first_name" 
                                    value="{{ old('first_name') }}" 
                                    required 
                                    autocomplete="given-name" 
                                    autofocus
                                    placeholder="John"
                                >
                            </div>
                            @error('first_name')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <!-- Last Name -->
                        <div class="form-group">
                            <label for="last_name" class="form-label">Last name</label>
                            <div class="form-input-wrapper">
                            <span class="form-input-icon"><i class="fa-solid fa-user"></i></span>
                                <input 
                                    id="last_name" 
                                    type="text" 
                                    class="form-input @error('last_name') is-invalid @enderror" 
                                    name="last_name" 
                                    value="{{ old('last_name') }}" 
                                    required 
                                    autocomplete="family-name"
                                    placeholder="Doe"
                                >
                            </div>
                            @error('last_name')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <!-- Username -->
                        <div class="form-group">
                            <label for="username" class="form-label">Username</label>
                            <div class="form-input-wrapper">
                                <span class="form-input-icon"><i class="fa-solid fa-user"></i></span>
                                <input 
                                    id="username" 
                                    type="text" 
                                    class="form-input @error('username') is-invalid @enderror" 
                                    name="username" 
                                    value="{{ old('username') }}" 
                                    required
                                    placeholder="Choose a unique username"
                                >
                                <span id="username-check" style="position: absolute; right: 16px; top: 50%; transform: translateY(-50%); display: none;">
                                    <i class="fa-solid fa-spinner fa-spin" style="color: #ffa41f;"></i>
                                </span>
                            </div>
                            <div id="username-feedback" style="margin-top: 6px; font-size: 13px; display: none;"></div>
                            @error('username')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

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
                                    placeholder="you@example.com"
                                >
                                <span id="email-check" style="position: absolute; right: 16px; top: 50%; transform: translateY(-50%); display: none;">
                                    <i class="fa-solid fa-spinner fa-spin" style="color: #ffa41f;"></i>
                                </span>
                            </div>
                            <div id="email-feedback" style="margin-top: 6px; font-size: 13px; display: none;"></div>
                            @error('email')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <!-- Phone Number -->
                        <div class="form-group">
                            <label for="phone_number" class="form-label">Phone number <span style="color: #9ca3af; font-weight: 400;">(optional)</span></label>
                            <div class="phone-input-group">
                                <select class="country-code-select" name="country_code" id="phone_country_code">
                                    <option value="+93" {{ ($detected_phone_code ?? '+1') == '+93' ? 'selected' : '' }}>AF +93</option>
                                    <option value="+355" {{ ($detected_phone_code ?? '+1') == '+355' ? 'selected' : '' }}>AL +355</option>
                                    <option value="+213" {{ ($detected_phone_code ?? '+1') == '+213' ? 'selected' : '' }}>DZ +213</option>
                                    <option value="+376" {{ ($detected_phone_code ?? '+1') == '+376' ? 'selected' : '' }}>AD +376</option>
                                    <option value="+244" {{ ($detected_phone_code ?? '+1') == '+244' ? 'selected' : '' }}>AO +244</option>
                                    <option value="+54" {{ ($detected_phone_code ?? '+1') == '+54' ? 'selected' : '' }}>AR +54</option>
                                    <option value="+374" {{ ($detected_phone_code ?? '+1') == '+374' ? 'selected' : '' }}>AM +374</option>
                                    <option value="+61" {{ ($detected_phone_code ?? '+1') == '+61' ? 'selected' : '' }}>AU +61</option>
                                    <option value="+43" {{ ($detected_phone_code ?? '+1') == '+43' ? 'selected' : '' }}>AT +43</option>
                                    <option value="+994" {{ ($detected_phone_code ?? '+1') == '+994' ? 'selected' : '' }}>AZ +994</option>
                                    <option value="+973" {{ ($detected_phone_code ?? '+1') == '+973' ? 'selected' : '' }}>BH +973</option>
                                    <option value="+880" {{ ($detected_phone_code ?? '+1') == '+880' ? 'selected' : '' }}>BD +880</option>
                                    <option value="+375" {{ ($detected_phone_code ?? '+1') == '+375' ? 'selected' : '' }}>BY +375</option>
                                    <option value="+32" {{ ($detected_phone_code ?? '+1') == '+32' ? 'selected' : '' }}>BE +32</option>
                                    <option value="+501" {{ ($detected_phone_code ?? '+1') == '+501' ? 'selected' : '' }}>BZ +501</option>
                                    <option value="+229" {{ ($detected_phone_code ?? '+1') == '+229' ? 'selected' : '' }}>BJ +229</option>
                                    <option value="+975" {{ ($detected_phone_code ?? '+1') == '+975' ? 'selected' : '' }}>BT +975</option>
                                    <option value="+591" {{ ($detected_phone_code ?? '+1') == '+591' ? 'selected' : '' }}>BO +591</option>
                                    <option value="+387" {{ ($detected_phone_code ?? '+1') == '+387' ? 'selected' : '' }}>BA +387</option>
                                    <option value="+267" {{ ($detected_phone_code ?? '+1') == '+267' ? 'selected' : '' }}>BW +267</option>
                                    <option value="+55" {{ ($detected_phone_code ?? '+1') == '+55' ? 'selected' : '' }}>BR +55</option>
                                    <option value="+673" {{ ($detected_phone_code ?? '+1') == '+673' ? 'selected' : '' }}>BN +673</option>
                                    <option value="+359" {{ ($detected_phone_code ?? '+1') == '+359' ? 'selected' : '' }}>BG +359</option>
                                    <option value="+1" {{ ($detected_phone_code ?? '+1') == '+1' ? 'selected' : '' }}>CA/US +1</option>
                                    <option value="+86" {{ ($detected_phone_code ?? '+1') == '+86' ? 'selected' : '' }}>CN +86</option>
                                    <option value="+33" {{ ($detected_phone_code ?? '+1') == '+33' ? 'selected' : '' }}>FR +33</option>
                                    <option value="+49" {{ ($detected_phone_code ?? '+1') == '+49' ? 'selected' : '' }}>DE +49</option>
                                    <option value="+91" {{ ($detected_phone_code ?? '+1') == '+91' ? 'selected' : '' }}>IN +91</option>
                                    <option value="+39" {{ ($detected_phone_code ?? '+1') == '+39' ? 'selected' : '' }}>IT +39</option>
                                    <option value="+81" {{ ($detected_phone_code ?? '+1') == '+81' ? 'selected' : '' }}>JP +81</option>
                                    <option value="+82" {{ ($detected_phone_code ?? '+1') == '+82' ? 'selected' : '' }}>KR +82</option>
                                    <option value="+60" {{ ($detected_phone_code ?? '+1') == '+60' ? 'selected' : '' }}>MY +60</option>
                                    <option value="+52" {{ ($detected_phone_code ?? '+1') == '+52' ? 'selected' : '' }}>MX +52</option>
                                    <option value="+31" {{ ($detected_phone_code ?? '+1') == '+31' ? 'selected' : '' }}>NL +31</option>
                                    <option value="+64" {{ ($detected_phone_code ?? '+1') == '+64' ? 'selected' : '' }}>NZ +64</option>
                                    <option value="+92" {{ ($detected_phone_code ?? '+1') == '+92' ? 'selected' : '' }}>PK +92</option>
                                    <option value="+63" {{ ($detected_phone_code ?? '+1') == '+63' ? 'selected' : '' }}>PH +63</option>
                                    <option value="+48" {{ ($detected_phone_code ?? '+1') == '+48' ? 'selected' : '' }}>PL +48</option>
                                    <option value="+7" {{ ($detected_phone_code ?? '+1') == '+7' ? 'selected' : '' }}>RU +7</option>
                                    <option value="+966" {{ ($detected_phone_code ?? '+1') == '+966' ? 'selected' : '' }}>SA +966</option>
                                    <option value="+65" {{ ($detected_phone_code ?? '+1') == '+65' ? 'selected' : '' }}>SG +65</option>
                                    <option value="+27" {{ ($detected_phone_code ?? '+1') == '+27' ? 'selected' : '' }}>ZA +27</option>
                                    <option value="+34" {{ ($detected_phone_code ?? '+1') == '+34' ? 'selected' : '' }}>ES +34</option>
                                    <option value="+94" {{ ($detected_phone_code ?? '+1') == '+94' ? 'selected' : '' }}>LK +94</option>
                                    <option value="+46" {{ ($detected_phone_code ?? '+1') == '+46' ? 'selected' : '' }}>SE +46</option>
                                    <option value="+41" {{ ($detected_phone_code ?? '+1') == '+41' ? 'selected' : '' }}>CH +41</option>
                                    <option value="+66" {{ ($detected_phone_code ?? '+1') == '+66' ? 'selected' : '' }}>TH +66</option>
                                    <option value="+90" {{ ($detected_phone_code ?? '+1') == '+90' ? 'selected' : '' }}>TR +90</option>
                                    <option value="+971" {{ ($detected_phone_code ?? '+1') == '+971' ? 'selected' : '' }}>AE +971</option>
                                    <option value="+44" {{ ($detected_phone_code ?? '+1') == '+44' ? 'selected' : '' }}>GB +44</option>
                                    <option value="+84" {{ ($detected_phone_code ?? '+1') == '+84' ? 'selected' : '' }}>VN +84</option>
                                </select>
                                <div class="form-input-wrapper phone-input-flex">
                                    <span class="form-input-icon"><i class="fa-solid fa-phone"></i></span>
                                    <input 
                                        id="phone_number" 
                                        type="tel" 
                                        class="form-input @error('phone_number') is-invalid @enderror" 
                                        name="phone_number" 
                                        value="{{ old('phone_number') }}" 
                                        autocomplete="tel"
                                        placeholder="555-123-4567"
                                    >
                                </div>
                            </div>
                            @error('phone_number')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Billing Address Section -->
                <div class="form-section">
                    <div class="form-section-title">Billing Address</div>
                    
                    <div class="form-grid-2col">
                        <!-- Street Address -->
                        <div class="form-group form-grid-full">
                            <label for="street_address" class="form-label">Street address <span style="color: #9ca3af; font-weight: 400;">(optional)</span></label>
                            <div class="form-input-wrapper">
                                <span class="form-input-icon"><i class="fa-solid fa-home"></i></span>
                                <input 
                                    id="street_address" 
                                    type="text" 
                                    class="form-input @error('street_address') is-invalid @enderror" 
                                    name="street_address" 
                                    value="{{ old('street_address') }}" 
                                    autocomplete="address-line1"
                                    placeholder="123 Main Street"
                                >
                            </div>
                            @error('street_address')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <!-- Street Address 2 -->
                        <div class="form-group form-grid-full">
                            <label for="street_address_2" class="form-label">Street address 2 <span style="color: #9ca3af; font-weight: 400;">(optional)</span></label>
                            <div class="form-input-wrapper">
                                <span class="form-input-icon"><i class="fa-solid fa-building"></i></span>
                                <input 
                                    id="street_address_2" 
                                    type="text" 
                                    class="form-input @error('street_address_2') is-invalid @enderror" 
                                    name="street_address_2" 
                                    value="{{ old('street_address_2') }}" 
                                    autocomplete="address-line2"
                                    placeholder="Apt 4B, Suite 200"
                                >
                            </div>
                            @error('street_address_2')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <!-- City -->
                        <div class="form-group">
                            <label for="city" class="form-label">City <span style="color: #9ca3af; font-weight: 400;">(optional)</span></label>
                            <div class="form-input-wrapper">
                                <span class="form-input-icon"><i class="fa-solid fa-city"></i></span>
                                <input 
                                    id="city" 
                                    type="text" 
                                    class="form-input @error('city') is-invalid @enderror" 
                                    name="city" 
                                    value="{{ old('city') }}" 
                                    autocomplete="address-level2"
                                    placeholder="New York"
                                >
                            </div>
                            @error('city')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <!-- State -->
                        <div class="form-group">
                            <label for="state" class="form-label">State <span style="color: #9ca3af; font-weight: 400;">(optional)</span></label>
                            <div class="form-input-wrapper">
                                <span class="form-input-icon"><i class="fa-solid fa-map-marker-alt"></i></span>
                                <input 
                                    id="state" 
                                    type="text" 
                                    class="form-input @error('state') is-invalid @enderror" 
                                    name="state" 
                                    value="{{ old('state') }}" 
                                    autocomplete="address-level1"
                                    placeholder="NY"
                                >
                            </div>
                            @error('state')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <!-- Postcode -->
                        <div class="form-group">
                            <label for="postcode" class="form-label">Postcode <span style="color: #9ca3af; font-weight: 400;">(optional)</span></label>
                            <div class="form-input-wrapper">
                                <span class="form-input-icon"><i class="fa-solid fa-mail-bulk"></i></span>
                                <input 
                                    id="postcode" 
                                    type="text" 
                                    class="form-input @error('postcode') is-invalid @enderror" 
                                    name="postcode" 
                                    value="{{ old('postcode') }}" 
                                    autocomplete="postal-code"
                                    placeholder="10001"
                                >
                            </div>
                            @error('postcode')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <!-- Country -->
                        <div class="form-group">
                            <label for="country" class="form-label">Country <span style="color: #9ca3af; font-weight: 400;">(optional)</span></label>
                            <div class="form-input-wrapper">
                                <span class="form-input-icon"><i class="fa-solid fa-globe"></i></span>
                                <select 
                                    id="country" 
                                    class="form-input @error('country') is-invalid @enderror" 
                                    name="country"
                                    autocomplete="country-name"
                                    style="padding-left: 45px;"
                                >
                                    <option value="">Select Country</option>
                                    @foreach($countries as $country)
                                        <option value="{{ $country }}" {{ old('country', $detected_country) == $country ? 'selected' : '' }}>
                                            {{ $country }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            @error('country')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Security Section -->
                <div class="form-section">
                    <div class="form-section-title">Security</div>
                    
                    <div class="form-grid-2col">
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
                                    autocomplete="new-password"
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
                            <label for="password-confirm" class="form-label">Confirm password</label>
                            <div class="form-input-wrapper">
                                <span class="form-input-icon"><i class="fa-solid fa-lock"></i></span>
                                <input 
                                    id="password-confirm" 
                                    type="password" 
                                    class="form-input" 
                                    name="password_confirmation" 
                                    required 
                                    autocomplete="new-password"
                                    placeholder="••••••••"
                                >
                                <button type="button" class="password-toggle" onclick="togglePassword('password-confirm')"><i class="fa-solid fa-eye"></i></button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Submit Button -->
                <button type="submit" class="auth-submit-btn">
                    Create account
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

// Real-time username availability checking
let usernameTimeout;
const usernameInput = document.getElementById('username');
const usernameCheck = document.getElementById('username-check');
const usernameFeedback = document.getElementById('username-feedback');

if (usernameInput) {
    usernameInput.addEventListener('input', function() {
        const username = this.value.trim();
        
        // Clear previous timeout
        clearTimeout(usernameTimeout);
        
        // Hide feedback if empty
        if (username.length === 0) {
            usernameCheck.style.display = 'none';
            usernameFeedback.style.display = 'none';
            usernameInput.style.borderColor = '';
            return;
        }
        
        // Validate username format (alphanumeric, underscore, dash)
        const usernameRegex = /^[a-zA-Z0-9_-]+$/;
        if (!usernameRegex.test(username)) {
            usernameFeedback.style.display = 'block';
            usernameFeedback.style.color = '#ef4444';
            usernameFeedback.innerHTML = '<i class="fa-solid fa-times-circle"></i> Username can only contain letters, numbers, underscores, and dashes';
            usernameInput.style.borderColor = '#ef4444';
            usernameCheck.style.display = 'none';
            return;
        }
        
        // Show loading spinner
        usernameCheck.style.display = 'block';
        usernameCheck.innerHTML = '<i class="fa-solid fa-spinner fa-spin" style="color: #ffa41f;"></i>';
        usernameFeedback.style.display = 'none';
        
        // Check availability after 500ms delay
        usernameTimeout = setTimeout(async () => {
            try {
                const response = await fetch(`{{ url('/api/check-username') }}?username=${encodeURIComponent(username)}`, {
                    credentials: 'same-origin',
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });
                
                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }
                
                const data = await response.json();
                
                usernameCheck.style.display = 'block';
                usernameFeedback.style.display = 'block';
                
                if (data.available) {
                    usernameCheck.innerHTML = '<i class="fa-solid fa-check-circle" style="color: #10b981;"></i>';
                    usernameFeedback.style.color = '#10b981';
                    usernameFeedback.innerHTML = '<i class="fa-solid fa-check-circle"></i> Username is available!';
                    usernameInput.style.borderColor = '#10b981';
                } else {
                    usernameCheck.innerHTML = '<i class="fa-solid fa-times-circle" style="color: #ef4444;"></i>';
                    usernameFeedback.style.color = '#ef4444';
                    usernameFeedback.innerHTML = '<i class="fa-solid fa-times-circle"></i> Username is already taken';
                    usernameInput.style.borderColor = '#ef4444';
                }
            } catch (error) {
                console.error('Error checking username:', error);
                console.error('Response status:', error.response?.status);
                console.error('Response text:', error.response?.statusText);
                usernameCheck.style.display = 'none';
                usernameFeedback.style.display = 'block';
                usernameFeedback.style.color = '#ef4444';
                usernameFeedback.innerHTML = '<i class="fa-solid fa-exclamation-triangle"></i> Error: ' + (error.message || 'Unknown error');
            }
        }, 500);
    });
}

// Real-time email availability checking
let emailTimeout;
const emailInput = document.getElementById('email');
const emailCheck = document.getElementById('email-check');
const emailFeedback = document.getElementById('email-feedback');

if (emailInput) {
    emailInput.addEventListener('input', function() {
        const email = this.value.trim();
        
        // Clear previous timeout
        clearTimeout(emailTimeout);
        
        // Hide feedback if empty
        if (email.length === 0) {
            emailCheck.style.display = 'none';
            emailFeedback.style.display = 'none';
            emailInput.style.borderColor = '';
            return;
        }
        
        // Basic email format validation
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailRegex.test(email)) {
            emailFeedback.style.display = 'block';
            emailFeedback.style.color = '#ef4444';
            emailFeedback.innerHTML = '<i class="fa-solid fa-times-circle"></i> Please enter a valid email address';
            emailInput.style.borderColor = '#ef4444';
            emailCheck.style.display = 'none';
            return;
        }
        
        // Show loading spinner
        emailCheck.style.display = 'block';
        emailCheck.innerHTML = '<i class="fa-solid fa-spinner fa-spin" style="color: #ffa41f;"></i>';
        emailFeedback.style.display = 'none';
        
        // Check availability after 500ms delay
        emailTimeout = setTimeout(async () => {
            try {
                const response = await fetch(`{{ url('/api/check-email') }}?email=${encodeURIComponent(email)}`, {
                    credentials: 'same-origin',
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });
                
                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }
                
                const data = await response.json();
                
                emailCheck.style.display = 'block';
                emailFeedback.style.display = 'block';
                
                if (data.available) {
                    emailCheck.innerHTML = '<i class="fa-solid fa-check-circle" style="color: #10b981;"></i>';
                    emailFeedback.style.color = '#10b981';
                    emailFeedback.innerHTML = '<i class="fa-solid fa-check-circle"></i> Email is available!';
                    emailInput.style.borderColor = '#10b981';
                } else {
                    emailCheck.innerHTML = '<i class="fa-solid fa-times-circle" style="color: #ef4444;"></i>';
                    emailFeedback.style.color = '#ef4444';
                    emailFeedback.innerHTML = '<i class="fa-solid fa-times-circle"></i> Email is already registered';
                    emailInput.style.borderColor = '#ef4444';
                }
            } catch (error) {
                console.error('Error checking email:', error);
                emailCheck.style.display = 'none';
                emailFeedback.style.display = 'block';
                emailFeedback.style.color = '#ef4444';
                emailFeedback.innerHTML = '<i class="fa-solid fa-exclamation-triangle"></i> Error: ' + (error.message || 'Unknown error');
            }
        }, 500);
    });
}
</script>
@endsection
