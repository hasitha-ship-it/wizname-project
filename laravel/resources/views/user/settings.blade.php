@extends('layouts.user')

@section('title', 'Settings')
@section('page-title', 'Setting')

@section('content')
<style>
    /* Page Header */
    .page-header {
        margin-bottom: 32px;
    }
    
    .page-header h2 {
        font-size: 28px;
        font-weight: 700;
        margin-bottom: 8px;
    }
    
    .page-header p {
        color: #9ca3af;
        font-size: 15px;
    }
    
    /* Settings Sections */
    .settings-section {
        background: #1e1e1e;
        border: 1px solid #2a2a2a;
        border-radius: 12px;
        padding: 32px;
        margin-bottom: 24px;
    }
    
    .section-title {
        font-size: 20px;
        font-weight: 700;
        margin-bottom: 24px;
    }
    
    /* Form Groups */
    .form-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 20px;
    }
    
    .form-group {
        margin-bottom: 20px;
    }
    
    .form-group.full-width {
        grid-column: 1 / -1;
    }
    
    .form-label {
        display: block;
        font-weight: 600;
        margin-bottom: 8px;
        font-size: 14px;
    }
    
    .form-input {
        width: 100%;
        background: #0a0a0a;
        border: 1px solid #2a2a2a;
        border-radius: 8px;
        padding: 12px 16px;
        color: #ffffff;
        font-size: 14px;
    }
    
    .form-input:focus {
        outline: none;
        border-color: #ffa41f;
    }
    
    .form-input:disabled {
        background: #1a1a1a;
        color: #6b7280;
        cursor: not-allowed;
    }
    
    .form-select {
        width: 100%;
        background: #0a0a0a;
        border: 1px solid #2a2a2a;
        border-radius: 8px;
        padding: 12px 16px;
        color: #ffffff;
        font-size: 14px;
        cursor: pointer;
    }
    
    .form-select:focus {
        outline: none;
        border-color: #ffa41f;
    }
    
    /* Buttons */
    .btn-group {
        display: flex;
        gap: 12px;
    }
    
    .btn {
        padding: 12px 24px;
        border-radius: 8px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.2s;
        font-size: 14px;
        border: none;
    }
    
    .btn-primary {
        background: #ffa41f;
        color: #003155;
    }
    
    .btn-primary:hover {
        background: #ff9500;
    }
    
    .btn-secondary {
        background: transparent;
        color: #9ca3af;
        border: 1px solid #2a2a2a;
    }
    
    .btn-secondary:hover {
        background: #2a2a2a;
        color: #ffffff;
    }
    
    /* Password Section */
    .password-input-wrapper {
        position: relative;
    }
    
    .password-toggle {
        position: absolute;
        right: 12px;
        top: 50%;
        transform: translateY(-50%);
        background: none;
        border: none;
        color: #9ca3af;
        cursor: pointer;
        padding: 4px 8px;
    }
    
    .password-toggle:hover {
        color: #ffffff;
    }
    
    @media (max-width: 768px) {
        .form-grid {
            grid-template-columns: 1fr;
        }
        
        .btn-group {
            flex-direction: column;
        }
        
        .btn {
            width: 100%;
        }
    }
</style>

<!-- Page Header -->
<div class="page-header">
    <h2>Settings</h2>
    <p>Manage your account settings and preferences</p>
</div>

<!-- Profile Information -->
<div class="settings-section">
    <h3 class="section-title">Profile Information</h3>
    
    <div class="form-grid">
        <div class="form-group">
            <label class="form-label" for="username">Username</label>
            <input type="text" id="username" class="form-input" value="{{ auth()->user()->username }}" placeholder="johndoe">
        </div>
        
        <div class="form-group">
            <label class="form-label" for="email">Email</label>
            <input type="email" id="email" class="form-input" value="{{ auth()->user()->email }}" placeholder="info@domain@emailhere.com" readonly disabled style="background: #0a0a0a; cursor: not-allowed; opacity: 0.6;">
            <p class="form-hint" style="color: #9ca3af; font-size: 12px; margin-top: 4px;">Email cannot be changed for security reasons</p>
        </div>
    </div>
    
    <div class="btn-group">
        <button type="button" class="btn btn-primary" id="saveProfileBtn">
            <i class="fa-solid fa-save"></i> Save Changes
        </button>
    </div>
</div>

<!-- Security Settings -->
<div class="settings-section">
    <h3 class="section-title">Security Settings</h3>
    
    <div class="form-group full-width">
        <label class="form-label" for="current-password">Change Password</label>
        <div class="password-input-wrapper">
            <input type="password" id="current-password" class="form-input" placeholder="Current password">
            <button type="button" class="password-toggle" onclick="togglePassword('current-password')">
                <i class="fa-solid fa-eye"></i>
            </button>
        </div>
    </div>
    
    <div class="form-grid">
        <div class="form-group">
            <label class="form-label" for="new-password">New Password</label>
            <div class="password-input-wrapper">
                <input type="password" id="new-password" class="form-input" placeholder="New password">
                <button type="button" class="password-toggle" onclick="togglePassword('new-password')">
                    <i class="fa-solid fa-eye"></i>
                </button>
            </div>
        </div>
        
        <div class="form-group">
            <label class="form-label" for="confirm-password">Confirm Password</label>
            <div class="password-input-wrapper">
                <input type="password" id="confirm-password" class="form-input" placeholder="Confirm password">
                <button type="button" class="password-toggle" onclick="togglePassword('confirm-password')">
                    <i class="fa-solid fa-eye"></i>
                </button>
            </div>
        </div>
    </div>
    
    <div class="btn-group">
        <button type="button" class="btn btn-primary" id="updatePasswordBtn">
            <i class="fa-solid fa-key"></i> Update Password
        </button>
    </div>
</div>

<!-- Currency and Language Settings -->
<div class="settings-section">
    <h3 class="section-title">Currency and Language Settings</h3>
    
    <div class="form-grid">
        <div class="form-group">
            <label class="form-label" for="currency">Currency</label>
            <select id="currency" class="form-select">
                <option value="USD" {{ auth()->user()->currency == 'USD' ? 'selected' : '' }}>USD - US Dollar</option>
                <option value="EUR" {{ auth()->user()->currency == 'EUR' ? 'selected' : '' }}>EUR - Euro</option>
                <option value="GBP" {{ auth()->user()->currency == 'GBP' ? 'selected' : '' }}>GBP - British Pound</option>
                <option value="JPY" {{ auth()->user()->currency == 'JPY' ? 'selected' : '' }}>JPY - Japanese Yen</option>
                <option value="CAD" {{ auth()->user()->currency == 'CAD' ? 'selected' : '' }}>CAD - Canadian Dollar</option>
                <option value="AUD" {{ auth()->user()->currency == 'AUD' ? 'selected' : '' }}>AUD - Australian Dollar</option>
                <option value="CHF" {{ auth()->user()->currency == 'CHF' ? 'selected' : '' }}>CHF - Swiss Franc</option>
                <option value="CNY" {{ auth()->user()->currency == 'CNY' ? 'selected' : '' }}>CNY - Chinese Yuan</option>
                <option value="INR" {{ auth()->user()->currency == 'INR' ? 'selected' : '' }}>INR - Indian Rupee</option>
                <option value="BRL" {{ auth()->user()->currency == 'BRL' ? 'selected' : '' }}>BRL - Brazilian Real</option>
                <option value="MXN" {{ auth()->user()->currency == 'MXN' ? 'selected' : '' }}>MXN - Mexican Peso</option>
                <option value="SGD" {{ auth()->user()->currency == 'SGD' ? 'selected' : '' }}>SGD - Singapore Dollar</option>
                <option value="HKD" {{ auth()->user()->currency == 'HKD' ? 'selected' : '' }}>HKD - Hong Kong Dollar</option>
                <option value="NZD" {{ auth()->user()->currency == 'NZD' ? 'selected' : '' }}>NZD - New Zealand Dollar</option>
                <option value="SEK" {{ auth()->user()->currency == 'SEK' ? 'selected' : '' }}>SEK - Swedish Krona</option>
            </select>
        </div>
        
        <div class="form-group">
            <label class="form-label" for="language">Language</label>
            <select id="language" class="form-select">
                <option value="en" {{ auth()->user()->language == 'en' ? 'selected' : '' }}>English</option>
                <option value="es" {{ auth()->user()->language == 'es' ? 'selected' : '' }}>Español</option>
                <option value="fr" {{ auth()->user()->language == 'fr' ? 'selected' : '' }}>Français</option>
                <option value="de" {{ auth()->user()->language == 'de' ? 'selected' : '' }}>Deutsch</option>
                <option value="zh" {{ auth()->user()->language == 'zh' ? 'selected' : '' }}>中文</option>
            </select>
        </div>
    </div>
    
    <div class="btn-group">
        <button type="button" class="btn btn-primary" id="savePreferencesBtn">
            <i class="fa-solid fa-save"></i> Save Preferences
        </button>
    </div>
</div>

<!-- Notification Settings -->
<div class="settings-section">
    <h3 class="section-title">Notification Preferences</h3>
    <p style="color: #9ca3af; margin-bottom: 24px; font-size: 14px;">Manage how you receive notifications</p>
    
    <style>
        .notification-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px;
            background: #0a0a0a;
            border: 1px solid #2a2a2a;
            border-radius: 8px;
            margin-bottom: 16px;
        }
        
        .notification-content {
            display: flex;
            gap: 16px;
            align-items: center;
            flex: 1;
        }
        
        .notification-icon {
            width: 48px;
            height: 48px;
            background: rgba(255, 164, 31, 0.1);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #ffa41f;
            font-size: 20px;
            flex-shrink: 0;
        }
        
        .notification-info {
            flex: 1;
        }
        
        .notification-title {
            font-weight: 600;
            font-size: 15px;
            margin-bottom: 4px;
        }
        
        .notification-description {
            color: #9ca3af;
            font-size: 13px;
        }
        
        .toggle-switch {
            position: relative;
            width: 52px;
            height: 28px;
            flex-shrink: 0;
        }
        
        .toggle-switch input {
            opacity: 0;
            width: 0;
            height: 0;
        }
        
        .toggle-slider {
            position: absolute;
            cursor: pointer;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: #2a2a2a;
            transition: 0.3s;
            border-radius: 28px;
        }
        
        .toggle-slider:before {
            position: absolute;
            content: "";
            height: 20px;
            width: 20px;
            left: 4px;
            bottom: 4px;
            background-color: #9ca3af;
            transition: 0.3s;
            border-radius: 50%;
        }
        
        input:checked + .toggle-slider {
            background-color: #ffa41f;
        }
        
        input:checked + .toggle-slider:before {
            background-color: #003155;
            transform: translateX(24px);
        }
    </style>
    
    <!-- Domain Offers -->
    <div class="notification-item">
        <div class="notification-content">
            <div class="notification-icon">
                <i class="fa-solid fa-tag"></i>
            </div>
            <div class="notification-info">
                <div class="notification-title">Domain Offers</div>
                <div class="notification-description">Get notified when someone makes an offer on your domains</div>
            </div>
        </div>
        <label class="toggle-switch">
            <input type="checkbox" checked>
            <span class="toggle-slider"></span>
        </label>
    </div>
    
    <!-- Domain Purchases -->
    <div class="notification-item">
        <div class="notification-content">
            <div class="notification-icon">
                <i class="fa-solid fa-trophy"></i>
            </div>
            <div class="notification-info">
                <div class="notification-title">Domain Purchases</div>
                <div class="notification-description">Notifications when you successfully purchase a domain</div>
            </div>
        </div>
        <label class="toggle-switch">
            <input type="checkbox" checked>
            <span class="toggle-slider"></span>
        </label>
    </div>
    
    <!-- Renewal Reminders -->
    <div class="notification-item">
        <div class="notification-content">
            <div class="notification-icon">
                <i class="fa-solid fa-clock"></i>
            </div>
            <div class="notification-info">
                <div class="notification-title">Renewal Reminders</div>
                <div class="notification-description">Get reminded when your domains are about to expire</div>
            </div>
        </div>
        <label class="toggle-switch">
            <input type="checkbox" checked>
            <span class="toggle-slider"></span>
        </label>
    </div>
    
    <!-- Security Alerts -->
    <div class="notification-item">
        <div class="notification-content">
            <div class="notification-icon">
                <i class="fa-solid fa-shield-halved"></i>
            </div>
            <div class="notification-info">
                <div class="notification-title">Security Alerts</div>
                <div class="notification-description">Important security notifications and login alerts</div>
            </div>
        </div>
        <label class="toggle-switch">
            <input type="checkbox" checked>
            <span class="toggle-slider"></span>
        </label>
    </div>
</div>

<script>
    // CSRF Token for AJAX requests
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '{{ csrf_token() }}';
    
    // Toggle password visibility
    function togglePassword(inputId) {
        const input = document.getElementById(inputId);
        const icon = event.currentTarget.querySelector('i');
        
        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
        }
    }
    
    // Update Profile
    async function updateProfile() {
        const username = document.getElementById('username').value;
        
        if (!username || username.trim() === '') {
            alert('❌ Username cannot be empty');
            return;
        }
        
        try {
            const response = await fetch('{{ route("user.settings.profile") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ username })
            });
            
            const data = await response.json();
            
            if (data.success) {
                alert('✅ ' + data.message);
            } else {
                alert('❌ Error: ' + (data.message || 'Failed to update profile'));
            }
        } catch (error) {
            console.error('Error:', error);
            alert('❌ An error occurred while updating profile');
        }
    }
    
    // Update Password
    async function updatePassword() {
        const currentPassword = document.getElementById('current-password').value;
        const newPassword = document.getElementById('new-password').value;
        const confirmPassword = document.getElementById('confirm-password').value;
        
        if (newPassword !== confirmPassword) {
            alert('❌ New passwords do not match');
            return;
        }
        
        if (newPassword.length < 8) {
            alert('❌ Password must be at least 8 characters long');
            return;
        }
        
        try {
            const response = await fetch('{{ route("user.settings.password") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    current_password: currentPassword,
                    new_password: newPassword,
                    new_password_confirmation: confirmPassword
                })
            });
            
            const data = await response.json();
            
            if (data.success) {
                alert('✅ ' + data.message);
                // Clear password fields
                document.getElementById('current-password').value = '';
                document.getElementById('new-password').value = '';
                document.getElementById('confirm-password').value = '';
            } else {
                alert('❌ Error: ' + (data.message || 'Failed to update password'));
            }
        } catch (error) {
            console.error('Error:', error);
            alert('❌ An error occurred while updating password');
        }
    }
    
    // Update Preferences (Currency & Language)
    async function updatePreferences() {
        const currency = document.getElementById('currency').value;
        const language = document.getElementById('language').value;
        
        try {
            const response = await fetch('{{ route("user.settings.preferences") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ currency, language })
            });
            
            const data = await response.json();
            
            if (data.success) {
                alert('✅ ' + data.message + '\n\nCurrency: ' + data.currency + '\nLanguage: ' + data.language + '\n\nPage will reload to apply changes.');
                // Reload page to apply currency changes
                setTimeout(() => location.reload(), 1500);
            } else {
                alert('❌ Error: ' + (data.message || 'Failed to update preferences'));
            }
        } catch (error) {
            console.error('Error:', error);
            alert('❌ An error occurred while updating preferences');
        }
    }
    
    // Attach event listeners when page loads
    document.addEventListener('DOMContentLoaded', function() {
        // Profile save button
        const profileBtn = document.getElementById('saveProfileBtn');
        if (profileBtn) {
            profileBtn.onclick = function(e) {
                e.preventDefault();
                updateProfile();
            };
        }
        
        // Password update button
        const passwordBtn = document.getElementById('updatePasswordBtn');
        if (passwordBtn) {
            passwordBtn.onclick = function(e) {
                e.preventDefault();
                updatePassword();
            };
        }
        
        // Preferences save button
        const preferencesBtn = document.getElementById('savePreferencesBtn');
        if (preferencesBtn) {
            preferencesBtn.onclick = function(e) {
                e.preventDefault();
                updatePreferences();
            };
        }
    });
</script>
@endsection
