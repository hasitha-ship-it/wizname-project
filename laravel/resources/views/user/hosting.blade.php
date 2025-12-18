@extends('layouts.user')

@section('title', 'Hosting')
@section('page-title', 'Hosting')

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
    
    .breadcrumb {
        display: flex;
        align-items: center;
        gap: 8px;
        color: #9ca3af;
        font-size: 13px;
        margin-bottom: 16px;
    }
    
    .breadcrumb a {
        color: #9ca3af;
        text-decoration: none;
    }
    
    .breadcrumb a:hover {
        color: #ffa41f;
    }
    
    /* Package Info Card */
    .package-card {
        background: #1e1e1e;
        border: 1px solid #2a2a2a;
        border-radius: 12px;
        padding: 24px;
        margin-bottom: 24px;
    }
    
    .package-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 16px;
        padding-bottom: 16px;
        border-bottom: 1px solid #2a2a2a;
    }
    
    .package-title {
        font-size: 20px;
        font-weight: 700;
    }
    
    .usage-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 16px;
        margin-bottom: 16px;
    }
    
    .usage-item {
        text-align: center;
    }
    
    .usage-label {
        color: #9ca3af;
        font-size: 12px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 8px;
    }
    
    .usage-value {
        font-size: 18px;
        font-weight: 700;
    }
    
    /* Usage Cards Grid */
    .usage-cards-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 20px;
        margin-bottom: 24px;
    }
    
    .usage-card {
        background: #1e1e1e;
        border: 1px solid #2a2a2a;
        border-radius: 12px;
        padding: 20px;
    }
    
    .usage-card-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 16px;
    }
    
    .usage-card-title {
        font-size: 16px;
        font-weight: 700;
    }
    
    .usage-card-subtitle {
        color: #9ca3af;
        font-size: 13px;
    }
    
    .usage-percentage {
        font-size: 24px;
        font-weight: 700;
        color: #ffa41f;
    }
    
    .progress-bar {
        width: 100%;
        height: 8px;
        background: #0a0a0a;
        border-radius: 4px;
        overflow: hidden;
        margin-bottom: 12px;
    }
    
    .progress-fill {
        height: 100%;
        background: linear-gradient(90deg, #ffa41f 0%, #ff9500 100%);
        border-radius: 4px;
        transition: width 0.3s;
    }
    
    .progress-fill.high {
        background: linear-gradient(90deg, #ef4444 0%, #dc2626 100%);
    }
    
    .usage-details {
        color: #9ca3af;
        font-size: 13px;
    }
    
    /* Account Section */
    .account-section {
        background: #1e1e1e;
        border: 1px solid #2a2a2a;
        border-radius: 12px;
        padding: 24px;
        margin-bottom: 24px;
    }
    
    .section-title {
        font-size: 18px;
        font-weight: 700;
        margin-bottom: 20px;
    }
    
    .account-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 16px;
    }
    
    .account-item {
        background: #0a0a0a;
        padding: 16px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        gap: 12px;
    }
    
    .account-icon {
        width: 40px;
        height: 40px;
        background: rgba(255, 164, 31, 0.1);
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #ffa41f;
        font-size: 16px;
    }
    
    .account-info {
        flex: 1;
    }
    
    .account-label {
        color: #9ca3af;
        font-size: 12px;
        margin-bottom: 4px;
    }
    
    .account-value {
        font-weight: 600;
        font-size: 14px;
    }
    
    @media (max-width: 768px) {
        .usage-grid {
            grid-template-columns: 1fr;
        }
        
        .usage-cards-grid {
            grid-template-columns: 1fr;
        }
        
        .account-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<!-- Breadcrumb -->
<div class="breadcrumb">
    <a href="#"><i class="fa-solid fa-chevron-left"></i> Back to Overview</a>
</div>

<!-- Page Header -->
<div class="page-header">
    <h2>Selected Package:</h2>
</div>

<!-- Package Info -->
<div class="package-card">
    <div class="package-header">
        <div class="package-title">SHARED HOSTING BASIC (yearly plan)</div>
    </div>
    
    <div class="usage-grid">
        <div class="usage-item">
            <div class="usage-label">CPU Usage</div>
            <div class="usage-value">25%</div>
        </div>
        <div class="usage-item">
            <div class="usage-label">RAM Usage</div>
            <div class="usage-value">1.2 GB</div>
        </div>
        <div class="usage-item">
            <div class="usage-label">Storage Usage</div>
            <div class="usage-value">45 GB</div>
        </div>
    </div>
</div>

<!-- Usage Details Cards -->
<div class="usage-cards-grid">
    <!-- Bandwidth Card -->
    <div class="usage-card">
        <div class="usage-card-header">
            <div>
                <div class="usage-card-title">Bandwidth</div>
                <div class="usage-card-subtitle">50GB/1TB used</div>
            </div>
            <div class="usage-percentage">5%</div>
        </div>
        <div class="progress-bar">
            <div class="progress-fill" style="width: 5%"></div>
        </div>
        <div class="usage-details">Excellent - Plenty of bandwidth available</div>
    </div>
    
    <!-- Email Accounts Card -->
    <div class="usage-card">
        <div class="usage-card-header">
            <div>
                <div class="usage-card-title">Email Accounts</div>
                <div class="usage-card-subtitle">20/50 accounts used</div>
            </div>
            <div class="usage-percentage">40%</div>
        </div>
        <div class="progress-bar">
            <div class="progress-fill" style="width: 40%"></div>
        </div>
        <div class="usage-details">Good usage level</div>
    </div>
    
    <!-- Database Usage Card -->
    <div class="usage-card">
        <div class="usage-card-header">
            <div>
                <div class="usage-card-title">Database Usage</div>
                <div class="usage-card-subtitle">FTP Accounts</div>
            </div>
        </div>
        <div style="margin-top: 8px; color: #9ca3af; font-size: 14px;">
            5 FTP accounts configured and ready to use
        </div>
    </div>
</div>

<!-- Subdomains Section -->
<div class="account-section">
    <h3 class="section-title">Subdomains</h3>
    <div class="account-grid">
        <div class="account-item">
            <div class="account-icon">
                <i class="fa-solid fa-globe"></i>
            </div>
            <div class="account-info">
                <div class="account-label">Subdomain 1</div>
                <div class="account-value">blog.techbiz.com</div>
            </div>
        </div>
        
        <div class="account-item">
            <div class="account-icon">
                <i class="fa-solid fa-globe"></i>
            </div>
            <div class="account-info">
                <div class="account-label">Subdomain 2</div>
                <div class="account-value">shop.techbiz.com</div>
            </div>
        </div>
        
        <div class="account-item">
            <div class="account-icon">
                <i class="fa-solid fa-globe"></i>
            </div>
            <div class="account-info">
                <div class="account-label">Subdomain 3</div>
                <div class="account-value">api.techbiz.com</div>
            </div>
        </div>
    </div>
</div>

<!-- Database Usage Section -->
<div class="account-section">
    <h3 class="section-title">Database Usage</h3>
    <div class="account-grid">
        <div class="account-item">
            <div class="account-icon">
                <i class="fa-solid fa-database"></i>
            </div>
            <div class="account-info">
                <div class="account-label">Database 1</div>
                <div class="account-value">techbiz_main</div>
            </div>
        </div>
        
        <div class="account-item">
            <div class="account-icon">
                <i class="fa-solid fa-database"></i>
            </div>
            <div class="account-info">
                <div class="account-label">FTP Accounts</div>
                <div class="account-value">5 accounts</div>
            </div>
        </div>
    </div>
</div>

<!-- Another Database Usage Section -->
<div class="account-section">
    <h3 class="section-title">Database Usage</h3>
    <div class="account-grid">
        <div class="account-item">
            <div class="account-icon">
                <i class="fa-solid fa-database"></i>
            </div>
            <div class="account-info">
                <div class="account-label">Database 1</div>
                <div class="account-value">techbiz_analytics</div>
            </div>
        </div>
        
        <div class="account-item">
            <div class="account-icon">
                <i class="fa-solid fa-server"></i>
            </div>
            <div class="account-info">
                <div class="account-label">FTP Accounts</div>
                <div class="account-value">3 accounts</div>
            </div>
        </div>
    </div>
</div>
@endsection
