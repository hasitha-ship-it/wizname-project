@extends('layouts.user')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
<style>
    /* Welcome Section */
    .welcome-section {
        margin-bottom: 32px;
    }
    
    .welcome-text h2 {
        font-size: 28px;
        font-weight: 700;
        margin-bottom: 8px;
    }
    
    .welcome-text p {
        color: #9ca3af;
        font-size: 15px;
    }
    
    /* Stats Grid */
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 20px;
        margin-bottom: 32px;
    }
    
    .stat-card {
        background: #1e1e1e;
        border: 1px solid #2a2a2a;
        border-radius: 12px;
        padding: 24px;
        position: relative;
        overflow: hidden;
    }
    
    .stat-header {
        display: flex;
        justify-content: space-between;
        align-items: start;
        margin-bottom: 16px;
    }
    
    .stat-label {
        color: #9ca3af;
        font-size: 14px;
        font-weight: 500;
    }
    
    .stat-icon {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
    }
    
    .stat-value {
        font-size: 32px;
        font-weight: 700;
        margin-bottom: 8px;
    }
    
    .stat-change {
        font-size: 13px;
        font-weight: 500;
    }
    
    .stat-change.positive {
        color: #10b981;
    }
    
    .stat-change.negative {
        color: #ef4444;
    }
    
    /* Section Container */
    .section-container {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 24px;
        margin-bottom: 24px;
    }
    
    /* Recent Sections */
    .recent-section {
        background: #1e1e1e;
        border: 1px solid #2a2a2a;
        border-radius: 12px;
        padding: 24px;
    }
    
    .section-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
    }
    
    .section-title {
        font-size: 18px;
        font-weight: 700;
    }
    
    .section-subtitle {
        color: #9ca3af;
        font-size: 13px;
        margin-top: 4px;
    }
    
    .section-amount {
        font-size: 20px;
        font-weight: 700;
        color: #ffa41f;
    }
    
    .manage-link {
        color: #3b82f6;
        text-decoration: none;
        font-size: 14px;
        font-weight: 500;
        padding: 8px 16px;
        border: 1px solid #2a2a2a;
        border-radius: 6px;
        transition: all 0.2s;
    }
    
    .manage-link:hover {
        background: #1e1e1e;
        border-color: #3b82f6;
    }
    
    /* Renewals List */
    .renewals-list {
        display: flex;
        flex-direction: column;
        gap: 12px;
    }
    
    .renewal-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 14px;
        background: #0a0a0a;
        border-radius: 8px;
        border-left: 3px solid #ffa41f;
    }
    
    .renewal-info {
        flex: 1;
    }
    
    .renewal-domain {
        font-weight: 600;
        margin-bottom: 4px;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    
    .renewal-date {
        color: #9ca3af;
        font-size: 13px;
    }
    
    .renewal-amount {
        font-weight: 700;
        font-size: 16px;
        color: #ffa41f;
    }
    
    /* Security Health */
    .security-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 16px;
    }
    
    .security-score {
        font-size: 32px;
        font-weight: 700;
        color: #10b981;
    }
    
    .security-status {
        padding: 12px 16px;
        background: rgba(16, 185, 129, 0.1);
        border-radius: 8px;
        text-align: center;
        margin-bottom: 16px;
    }
    
    .security-status-text {
        font-weight: 600;
        color: #10b981;
        font-size: 14px;
    }
    
    .security-description {
        color: #9ca3af;
        font-size: 13px;
        margin-bottom: 16px;
    }
    
    .security-items {
        display: flex;
        flex-direction: column;
        gap: 12px;
    }
    
    .security-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 12px;
        background: #0a0a0a;
        border-radius: 8px;
    }
    
    .security-item-info {
        display: flex;
        align-items: center;
        gap: 10px;
    }
    
    .security-item-icon {
        width: 32px;
        height: 32px;
        border-radius: 6px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
    }
    
    .security-item-text {
        font-size: 14px;
    }
    
    .security-item-status {
        font-size: 12px;
        font-weight: 600;
    }
    
    .status-secured {
        color: #10b981;
    }
    
    .status-warning {
        color: #fbbf24;
    }
    
    /* Financial Warning */
    .financial-warning {
        background: linear-gradient(135deg, rgba(251, 191, 36, 0.1) 0%, rgba(239, 68, 68, 0.05) 100%);
        border: 1px solid rgba(251, 191, 36, 0.2);
        border-radius: 12px;
        padding: 20px;
        margin-bottom: 20px;
    }
    
    .warning-text {
        color: #fbbf24;
        font-weight: 600;
        font-size: 14px;
        margin-bottom: 4px;
    }
    
    .warning-description {
        color: #9ca3af;
        font-size: 13px;
    }
    
    @media (max-width: 1024px) {
        .section-container {
            grid-template-columns: 1fr;
        }
    }
    
    @media (max-width: 768px) {
        .stats-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<!-- Welcome Section -->
<div class="welcome-section">
    <div class="welcome-text">
        <h2>Welcome back! Here's an overview of your domain portfolio</h2>
        <p>Dashboard overview</p>
    </div>
</div>

<!-- Stats Grid -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-header">
            <div class="stat-label">Total Domains</div>
            <div class="stat-icon" style="background: rgba(59, 130, 246, 0.1); color: #3b82f6;">
                <i class="fa-solid fa-globe"></i>
            </div>
        </div>
        <div class="stat-value">{{ $totalDomains }}</div>
        <div class="stat-change" style="color: #9ca3af;">
            <i class="fa-solid fa-circle" style="font-size: 8px;"></i> 
            Active Domains
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-header">
            <div class="stat-label">Portfolio Value</div>
            <div class="stat-icon" style="background: rgba(255, 164, 31, 0.1); color: #ffa41f;">
                <i class="fa-solid fa-dollar-sign"></i>
            </div>
        </div>
        <div class="stat-value">${{ number_format($portfolioValue, 2) }}</div>
        <div class="stat-change" style="color: #9ca3af;">
            <i class="fa-solid fa-circle" style="font-size: 8px;"></i> 
            Total Spent
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-header">
            <div class="stat-label">Hosting Services</div>
            <div class="stat-icon" style="background: rgba(16, 185, 129, 0.1); color: #10b981;">
                <i class="fa-solid fa-server"></i>
            </div>
        </div>
        <div class="stat-value">{{ $totalHosting }}</div>
        <div class="stat-change" style="color: #9ca3af;">
            <i class="fa-solid fa-circle" style="font-size: 8px;"></i> 
            Active Services
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-header">
            <div class="stat-label">Total Invoices</div>
            <div class="stat-icon" style="background: rgba(139, 92, 246, 0.1); color: #8b5cf6;">
                <i class="fa-solid fa-file-invoice"></i>
            </div>
        </div>
        <div class="stat-value">{{ $totalInvoices }}</div>
        <div class="stat-change" style="color: #9ca3af;">
            <i class="fa-solid fa-circle" style="font-size: 8px;"></i> 
            Paid Orders
        </div>
    </div>
</div>

<!-- Two Column Layout -->
<div class="section-container">
    <!-- Upcoming Renewals -->
    <div class="recent-section">
        <div class="section-header">
            <div>
                <h3 class="section-title">Upcoming Renewals</h3>
                <p class="section-subtitle">Due in Next 30 Days</p>
            </div>
            <div class="section-amount">${{ number_format($renewalsTotal, 2) }}</div>
        </div>
        
        @if(count($upcomingRenewals) > 0)
        <!-- Financial Warning -->
        <div class="financial-warning">
            <div class="warning-text">The total financial commitment coming up soon.</div>
            <div class="warning-description">Helps you budget and avoid unexpected!</div>
        </div>
        
        <div class="renewals-list">
            @foreach($upcomingRenewals as $renewal)
            <div class="renewal-item">
                <div class="renewal-info">
                    <div class="renewal-domain">
                        <i class="fa-solid fa-globe" style="color: #9ca3af;"></i>
                        {{ $renewal['domain'] }}
                    </div>
                    <div class="renewal-date">{{ $renewal['expiry_date']->format('M d, Y') }}</div>
                </div>
                <div class="renewal-amount">${{ number_format($renewal['renewal_price'], 2) }}</div>
            </div>
            @endforeach
        </div>
        @else
        <div style="text-align: center; padding: 40px; color: #9ca3af;">
            <i class="fa-solid fa-check-circle" style="font-size: 48px; color: #10b981; margin-bottom: 16px;"></i>
            <p style="font-size: 16px; font-weight: 600; margin-bottom: 8px;">No Upcoming Renewals</p>
            <p style="font-size: 14px;">All your domains are active for more than 30 days!</p>
        </div>
        @endif
        
        <div style="text-align: center; margin-top: 16px;">
            <a href="{{ route('user.domains') }}" class="manage-link">Manage Domains</a>
        </div>
    </div>
    
    <!-- Security Health -->
    <div class="recent-section">
        <div class="section-header">
            <div>
                <h3 class="section-title">Security Health</h3>
                <p class="section-subtitle">Domain Protection Status</p>
            </div>
            <div class="security-score">100 %</div>
        </div>
        
        <div class="security-status">
            <div class="security-status-text">All Domains Secured</div>
        </div>
        
        <div class="security-description">
            A clear indicator of how many of your domains have an active SSL certificate or security package.
        </div>
        
        <div class="security-items">
            <div class="security-item">
                <div class="security-item-info">
                    <div class="security-item-icon" style="background: rgba(16, 185, 129, 0.1); color: #10b981;">
                        <i class="fa-solid fa-check"></i>
                    </div>
                    <div class="security-item-text">SSL Certificate Active</div>
                </div>
                <div class="security-item-status status-secured">12/12</div>
            </div>
            
            <div class="security-item">
                <div class="security-item-info">
                    <div class="security-item-icon" style="background: rgba(16, 185, 129, 0.1); color: #10b981;">
                        <i class="fa-solid fa-check"></i>
                    </div>
                    <div class="security-item-text">DNSSEC Enabled</div>
                </div>
                <div class="security-item-status status-secured">12/12</div>
            </div>
            
            <div class="security-item">
                <div class="security-item-info">
                    <div class="security-item-icon" style="background: rgba(16, 185, 129, 0.1); color: #10b981;">
                        <i class="fa-solid fa-check"></i>
                    </div>
                    <div class="security-item-text">Privacy Protection</div>
                </div>
                <div class="security-item-status status-secured">12/12</div>
            </div>
            
            <div class="security-item">
                <div class="security-item-info">
                    <div class="security-item-icon" style="background: rgba(251, 191, 36, 0.1); color: #fbbf24;">
                        <i class="fa-solid fa-exclamation-triangle"></i>
                    </div>
                    <div class="security-item-text">2FA Auth Lock</div>
                </div>
                <div class="security-item-status status-warning">1/12</div>
            </div>
        </div>
    </div>
</div>
@endsection
