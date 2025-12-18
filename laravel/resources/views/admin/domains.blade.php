@extends('layouts.admin')

@section('title', 'Domains')
@section('page-title', 'customers')

@section('content')
<style>
    /* Header */
    .page-header {
        margin-bottom: 32px;
        display: flex;
        justify-content: space-between;
        align-items: start;
        flex-wrap: wrap;
        gap: 16px;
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
    
    .primary-btn {
        background: #ffa41f;
        color: #003155;
        border: none;
        padding: 12px 24px;
        border-radius: 8px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.2s;
        font-size: 14px;
    }
    
    .primary-btn:hover {
        background: #ff9500;
        transform: translateY(-1px);
    }
    
    /* Stats */
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 20px;
        margin-bottom: 32px;
    }
    
    .stat-card {
        background: #1e1e1e;
        border: 1px solid #2a2a2a;
        border-radius: 12px;
        padding: 20px;
        display: flex;
        align-items: center;
        gap: 16px;
    }
    
    .stat-icon {
        width: 56px;
        height: 56px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
    }
    
    .stat-info h3 {
        font-size: 28px;
        font-weight: 700;
        margin-bottom: 4px;
    }
    
    .stat-info p {
        color: #9ca3af;
        font-size: 14px;
    }
    
    /* Table Section */
    .table-section {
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
        flex-wrap: wrap;
        gap: 16px;
    }
    
    .section-title {
        font-size: 18px;
        font-weight: 700;
    }
    
    .search-box {
        position: relative;
        width: 300px;
    }
    
    .search-box i {
        position: absolute;
        left: 14px;
        top: 50%;
        transform: translateY(-50%);
        color: #9ca3af;
    }
    
    .search-box input {
        background: #0a0a0a;
        border: 1px solid #2a2a2a;
        border-radius: 8px;
        padding: 10px 16px 10px 40px;
        color: #ffffff;
        width: 100%;
        font-size: 14px;
    }
    
    .search-box input:focus {
        outline: none;
        border-color: #ffa41f;
    }
    
    /* Data Table */
    .data-table {
        width: 100%;
        border-collapse: collapse;
    }
    
    .data-table thead {
        background: #0a0a0a;
    }
    
    .data-table th {
        padding: 16px;
        text-align: left;
        color: #9ca3af;
        font-weight: 600;
        font-size: 13px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    
    .data-table tbody tr {
        border-bottom: 1px solid #2a2a2a;
        transition: background 0.2s;
    }
    
    .data-table tbody tr:hover {
        background: #222222;
    }
    
    .data-table td {
        padding: 16px;
        color: #ffffff;
        font-size: 14px;
    }
    
    .domain-name {
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    
    .domain-icon {
        color: #9ca3af;
        font-size: 16px;
    }
    
    .expiry-soon {
        color: #ef4444;
    }
    
    .status-badge {
        padding: 6px 12px;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 600;
        display: inline-block;
    }
    
    .status-active {
        background: rgba(16, 185, 129, 0.1);
        color: #10b981;
    }
    
    .status-expired {
        background: rgba(239, 68, 68, 0.1);
        color: #ef4444;
    }
    
    .status-pending {
        background: rgba(156, 163, 175, 0.1);
        color: #9ca3af;
    }
    
    .lock-icon {
        color: #10b981;
        font-size: 16px;
    }
    
    .lock-icon.unlocked {
        color: #9ca3af;
    }
    
    .actions-btn {
        background: none;
        border: none;
        color: #9ca3af;
        cursor: pointer;
        font-size: 18px;
        padding: 8px;
        transition: color 0.2s;
    }
    
    .actions-btn:hover {
        color: #ffffff;
    }
    
    @media (max-width: 768px) {
        .search-box {
            width: 100%;
        }
        
        .table-section {
            overflow-x: auto;
        }
        
        .data-table {
            min-width: 900px;
        }
    }
</style>

<!-- Page Header -->
<div class="page-header">
    <div>
        <h2>Domain Management</h2>
        <p>Manage all registered and transferred domains.</p>
    </div>
    <div style="display: flex; gap: 12px;">
        <a href="{{ route('admin.domain-prices.index') }}" class="primary-btn">
            <i class="fa-solid fa-dollar-sign"></i> Update Prices
        </a>
        <button class="primary-btn">ADD Domain</button>
    </div>
</div>

<!-- Stats Grid -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon" style="background: rgba(255, 164, 31, 0.1); color: #ffa41f;">
            <i class="fa-solid fa-globe"></i>
        </div>
        <div class="stat-info">
            <h3>{{ $domainStats['total'] }}</h3>
            <p>Total Domains</p>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-icon" style="background: rgba(16, 185, 129, 0.1); color: #10b981;">
            <i class="fa-solid fa-check-circle"></i>
        </div>
        <div class="stat-info">
            <h3>{{ $domainStats['active'] }}</h3>
            <p>Active</p>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-icon" style="background: rgba(239, 68, 68, 0.1); color: #ef4444;">
            <i class="fa-solid fa-exclamation-circle"></i>
        </div>
        <div class="stat-info">
            <h3>{{ $domainStats['expiring'] }}</h3>
            <p>Expiring soon</p>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-icon" style="background: rgba(156, 163, 175, 0.1); color: #9ca3af;">
            <i class="fa-solid fa-times-circle"></i>
        </div>
        <div class="stat-info">
            <h3>{{ $domainStats['expired'] }}</h3>
            <p>Expired</p>
        </div>
    </div>
</div>

<!-- Domains Table -->
<div class="table-section">
    <div class="section-header">
        <h3 class="section-title">All</h3>
        <div class="search-box">
            <i class="fa-solid fa-search"></i>
            <input type="text" placeholder="Search domains" id="searchInput">
        </div>
    </div>
    
    <table class="data-table">
        <thead>
            <tr>
                <th>Domain</th>
                <th>Customer</th>
                <th>Register Date</th>
                <th>Expiry Date</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody id="domainsTableBody">
            @foreach($domains as $domain)
            <tr>
                <td>
                    <div class="domain-name">
                        <i class="fa-solid fa-globe domain-icon"></i>
                        {{ $domain['domain'] }}
                    </div>
                </td>
                <td>{{ $domain['customer'] }}</td>
                <td>{{ $domain['register_date'] }}</td>
                <td class="{{ $domain['status'] == 'Expired' ? 'expiry-soon' : '' }}">
                    {{ $domain['expiry'] }}
                </td>
                <td>
                    <span class="status-badge status-{{ strtolower($domain['status']) }}">
                        {{ $domain['status'] }}
                    </span>
                </td>
                <td>
                    <button class="actions-btn">
                        <i class="fa-solid fa-ellipsis-vertical"></i>
                    </button>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

<script>
    document.getElementById('searchInput').addEventListener('keyup', function() {
        const searchValue = this.value.toLowerCase();
        const rows = document.querySelectorAll('#domainsTableBody tr');
        
        rows.forEach(row => {
            const domain = row.querySelector('.domain-name').textContent.toLowerCase();
            if (domain.includes(searchValue)) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    });
</script>
@endsection
