@extends('layouts.user')

@section('title', 'My Domains')
@section('page-title', 'My Domains')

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
    
    /* Search and Filter Bar */
    .search-filter-bar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 16px;
        margin-bottom: 24px;
        flex-wrap: wrap;
    }
    
    .search-box {
        flex: 1;
        min-width: 300px;
        position: relative;
    }
    
    .search-box i {
        position: absolute;
        left: 14px;
        top: 50%;
        transform: translateY(-50%);
        color: #9ca3af;
    }
    
    .search-box input {
        background: #1e1e1e;
        border: 1px solid #2a2a2a;
        border-radius: 8px;
        padding: 12px 16px 12px 40px;
        color: #ffffff;
        width: 100%;
        font-size: 14px;
    }
    
    .search-box input:focus {
        outline: none;
        border-color: #ffa41f;
    }
    
    .filter-btn {
        background: #1e1e1e;
        border: 1px solid #2a2a2a;
        color: #9ca3af;
        padding: 12px 20px;
        border-radius: 8px;
        cursor: pointer;
        font-size: 14px;
        transition: all 0.2s;
    }
    
    .filter-btn:hover {
        background: #2a2a2a;
        color: #ffffff;
    }
    
    /* Domain Cards Grid */
    .domains-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(360px, 1fr));
        gap: 20px;
    }
    
    .domain-card {
        background: #1e1e1e;
        border: 1px solid #2a2a2a;
        border-radius: 12px;
        padding: 24px;
        transition: all 0.2s;
    }
    
    .domain-card:hover {
        border-color: #ffa41f;
        transform: translateY(-2px);
    }
    
    .domain-header {
        display: flex;
        justify-content: space-between;
        align-items: start;
        margin-bottom: 16px;
    }
    
    .domain-icon {
        width: 48px;
        height: 48px;
        background: rgba(255, 164, 31, 0.1);
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #ffa41f;
        font-size: 20px;
    }
    
    .domain-menu {
        background: none;
        border: none;
        color: #9ca3af;
        cursor: pointer;
        font-size: 18px;
        padding: 4px 8px;
        transition: color 0.2s;
    }
    
    .domain-menu:hover {
        color: #ffffff;
    }
    
    .domain-name {
        font-size: 20px;
        font-weight: 700;
        margin-bottom: 4px;
    }
    
    .domain-tld {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 4px 10px;
        background: #0a0a0a;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 600;
        margin-bottom: 12px;
    }
    
    .domain-info {
        display: flex;
        flex-direction: column;
        gap: 8px;
        margin-bottom: 16px;
        padding-top: 12px;
        border-top: 1px solid #2a2a2a;
    }
    
    .info-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-size: 14px;
    }
    
    .info-label {
        color: #9ca3af;
    }
    
    .info-value {
        font-weight: 600;
    }
    
    .status-badge {
        padding: 4px 10px;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 600;
        display: inline-block;
    }
    
    .status-active {
        background: rgba(16, 185, 129, 0.1);
        color: #10b981;
    }
    
    .status-expiring {
        background: rgba(251, 191, 36, 0.1);
        color: #fbbf24;
    }
    
    .status-expired {
        background: rgba(239, 68, 68, 0.1);
        color: #ef4444;
    }
    
    .domain-actions {
        display: flex;
        gap: 8px;
    }
    
    .action-btn {
        flex: 1;
        padding: 10px 16px;
        border-radius: 8px;
        border: 1px solid #2a2a2a;
        background: transparent;
        color: #ffffff;
        cursor: pointer;
        font-size: 13px;
        font-weight: 500;
        transition: all 0.2s;
    }
    
    .action-btn:hover {
        background: #2a2a2a;
    }
    
    .action-btn.primary {
        background: #ffa41f;
        color: #003155;
        border-color: #ffa41f;
    }
    
    .action-btn.primary:hover {
        background: #ff9500;
    }
    
    @media (max-width: 768px) {
        .domains-grid {
            grid-template-columns: 1fr;
        }
        
        .search-filter-bar {
            flex-direction: column;
            align-items: stretch;
        }
        
        .search-box {
            width: 100%;
            min-width: auto;
        }
    }
</style>

<!-- Page Header -->
<div class="page-header">
    <h2>My Domains</h2>
    <p>Manage and overview all your domains in one place</p>
</div>

<!-- Search and Filter -->
<div class="search-filter-bar">
    <div class="search-box">
        <i class="fa-solid fa-search"></i>
        <input type="text" placeholder="Search domains ...">
    </div>
    <button class="filter-btn">
        <i class="fa-solid fa-filter"></i> All Domains
    </button>
</div>

<!-- Domain Cards -->
<div class="domains-grid">
    @forelse($domains as $domain)
    <!-- Domain Card -->
    <div class="domain-card">
        <div class="domain-header">
            <div class="domain-icon">
                <i class="fa-solid fa-globe"></i>
            </div>
            <button class="domain-menu">
                <i class="fa-solid fa-ellipsis-vertical"></i>
            </button>
        </div>
        
        <div class="domain-name">{{ $domain['name'] }}</div>
        <div class="domain-tld">
            <i class="fa-solid fa-circle" style="font-size: 6px; color: 
                @if($domain['status_class'] === 'status-active') #10b981
                @elseif($domain['status_class'] === 'status-expiring') #fbbf24
                @else #ef4444
                @endif;"></i>
            <span>{{ $domain['tld'] }}</span>
        </div>
        
        <div class="domain-info">
            <div class="info-row">
                <span class="info-label">Expires:</span>
                <span class="info-value">{{ $domain['expiry_date']->format('M d, Y') }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Registered:</span>
                <span class="info-value">{{ $domain['expiry_date']->copy()->subYears(1)->format('M d, Y') }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Status:</span>
                <span class="status-badge {{ $domain['status_class'] }}">{{ $domain['status'] }}</span>
            </div>
        </div>
        
        <div class="domain-actions">
            <button class="action-btn"><i class="fa-solid fa-arrow-right"></i> View</button>
            <button class="action-btn">Manage</button>
        </div>
    </div>
    @empty
    <!-- No Domains Message -->
    <div style="grid-column: 1 / -1; text-align: center; padding: 60px 20px; color: #9ca3af;">
        <i class="fa-solid fa-globe" style="font-size: 64px; color: #2a2a2a; margin-bottom: 20px;"></i>
        <h3 style="font-size: 20px; font-weight: 600; margin-bottom: 8px; color: #ffffff;">No Domains Found</h3>
        <p style="font-size: 15px; margin-bottom: 24px;">You haven't purchased any domains yet.</p>
        <a href="{{ route('domain.check') }}" class="action-btn primary" style="display: inline-block; text-decoration: none;">
            <i class="fa-solid fa-search"></i> Search Domains
        </a>
    </div>
    @endforelse
</div>
@endsection
