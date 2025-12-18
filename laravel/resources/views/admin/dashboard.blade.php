@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
<style>
    /* Welcome Section */
    .welcome-section {
        margin-bottom: 32px;
        display: flex;
        justify-content: space-between;
        align-items: start;
        flex-wrap: wrap;
        gap: 20px;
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
    
    .time-filters {
        display: flex;
        gap: 8px;
    }
    
    .filter-btn {
        padding: 10px 20px;
        border: 1px solid #2a2a2a;
        background: transparent;
        color: #9ca3af;
        border-radius: 8px;
        cursor: pointer;
        transition: all 0.2s;
        font-size: 14px;
    }
    
    .filter-btn:hover {
        background: #1e1e1e;
        color: #ffffff;
    }
    
    .filter-btn.active {
        background: #3b82f6;
        color: #ffffff;
        border-color: #3b82f6;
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
    
    /* Recent Sections */
    .recent-section {
        background: #1e1e1e;
        border: 1px solid #2a2a2a;
        border-radius: 12px;
        padding: 24px;
        margin-bottom: 24px;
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
    
    .view-all-link {
        color: #3b82f6;
        text-decoration: none;
        font-size: 14px;
        display: flex;
        align-items: center;
        gap: 4px;
    }
    
    /* Orders Table */
    .orders-list {
        display: flex;
        flex-direction: column;
        gap: 16px;
    }
    
    .order-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 16px;
        background: #0a0a0a;
        border-radius: 8px;
    }
    
    .order-info {
        flex: 1;
    }
    
    .order-id {
        font-weight: 600;
        margin-bottom: 4px;
    }
    
    .order-customer {
        color: #9ca3af;
        font-size: 14px;
    }
    
    .order-amount {
        font-weight: 600;
        margin-right: 16px;
    }
    
    .status-badge {
        padding: 6px 12px;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 600;
    }
    
    .status-pending {
        background: rgba(251, 191, 36, 0.1);
        color: #fbbf24;
    }
    
    .status-paid {
        background: rgba(16, 185, 129, 0.1);
        color: #10b981;
    }
    
    /* Tickets */
    .tickets-list {
        display: flex;
        flex-direction: column;
        gap: 16px;
    }
    
    .ticket-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 16px;
        background: #0a0a0a;
        border-radius: 8px;
    }
    
    .ticket-info {
        flex: 1;
    }
    
    .ticket-id {
        font-weight: 600;
        margin-bottom: 4px;
    }
    
    .ticket-title {
        color: #9ca3af;
        font-size: 14px;
    }
    
    .priority-badge {
        padding: 4px 8px;
        border-radius: 4px;
        font-size: 11px;
        font-weight: 600;
        margin-right: 12px;
    }
    
    .priority-high {
        background: rgba(239, 68, 68, 0.1);
        color: #ef4444;
    }
    
    .priority-medium {
        background: rgba(251, 191, 36, 0.1);
        color: #fbbf24;
    }
    
    .priority-low {
        background: rgba(156, 163, 175, 0.1);
        color: #9ca3af;
    }
    
    .status-open {
        background: rgba(59, 130, 246, 0.1);
        color: #3b82f6;
    }
    
    @media (max-width: 768px) {
        .stats-grid {
            grid-template-columns: 1fr;
        }
        
        .welcome-section {
            flex-direction: column;
        }
        
        .time-filters {
            width: 100%;
            justify-content: space-between;
        }
        
        .filter-btn {
            flex: 1;
            padding: 8px 12px;
            font-size: 13px;
        }
    }
</style>

<!-- Welcome Section -->
<div class="welcome-section">
    <div class="welcome-text">
        <h2>Welcome back, {{ auth()->user()->username }}</h2>
        <p>Here's what's happening with your business</p>
    </div>
    <div class="time-filters">
        <button class="filter-btn">Today</button>
        <button class="filter-btn">This Week</button>
        <button class="filter-btn active">This Month</button>
    </div>
</div>

<!-- Stats Grid -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-header">
            <div class="stat-label">Total Revenue</div>
            <div class="stat-icon" style="background: rgba(59, 130, 246, 0.1); color: #3b82f6;">
                <i class="fa-solid fa-dollar-sign"></i>
            </div>
        </div>
        <div class="stat-value">${{ number_format($stats['revenue'], 2) }}</div>
        <div class="stat-change positive">
            <i class="fa-solid fa-arrow-up"></i> 
            From paid orders
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-header">
            <div class="stat-label">New Customers</div>
            <div class="stat-icon" style="background: rgba(16, 185, 129, 0.1); color: #10b981;">
                <i class="fa-solid fa-users"></i>
            </div>
        </div>
        <div class="stat-value">{{ number_format($stats['users']) }}</div>
        <div class="stat-change positive">
            <i class="fa-solid fa-arrow-up"></i> 
            Total registered
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-header">
            <div class="stat-label">Active Domains</div>
            <div class="stat-icon" style="background: rgba(251, 191, 36, 0.1); color: #fbbf24;">
                <i class="fa-solid fa-globe"></i>
            </div>
        </div>
        <div class="stat-value">{{ number_format($stats['active_domains']) }}</div>
        <div class="stat-change positive">
            <i class="fa-solid fa-arrow-up"></i> 
            Active domains
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-header">
            <div class="stat-label">Active Hosting</div>
            <div class="stat-icon" style="background: rgba(139, 92, 246, 0.1); color: #8b5cf6;">
                <i class="fa-solid fa-server"></i>
            </div>
        </div>
        <div class="stat-value">{{ number_format($stats['active_hosting']) }}</div>
        <div class="stat-change positive">
            <i class="fa-solid fa-arrow-up"></i> 
            Active services
        </div>
    </div>
    


</div>

<div style="display: grid; grid-template-columns: 1fr; gap: 24px;">
    <!-- Recent Orders -->
    <div class="recent-section">
        <div class="section-header">
            <h3 class="section-title">Recent Orders</h3>
            <a href="#" class="view-all-link">
                View <i class="fa-solid fa-arrow-right"></i>
            </a>
        </div>
        <div class="orders-list">
            @foreach($recentOrders as $order)
            <div class="order-item">
                <div class="order-info">
                    <div class="order-id">{{ $order['order_number'] }}</div>
                    <div class="order-customer">{{ $order['customer'] }}</div>
                </div>
                <div class="order-amount">${{ number_format($order['amount'], 2) }}</div>
                <div class="status-badge status-{{ strtolower($order['status']) }}">
                    {{ $order['status'] }}
                </div>
            </div>
            @endforeach
        </div>
    </div>
    

</div>

<style>
    @media (max-width: 1024px) {
        .content > div:last-child {
            grid-template-columns: 1fr !important;
        }
    }
</style>
@endsection
