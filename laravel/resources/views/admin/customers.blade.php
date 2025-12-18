@extends('layouts.admin')

@section('title', 'Customers')
@section('page-title', 'customers')

@section('content')
<style>
    /* Customer Management Header */
    .customer-header {
        margin-bottom: 32px;
    }
    
    .header-top {
        display: flex;
        justify-content: space-between;
        align-items: start;
        margin-bottom: 24px;
        flex-wrap: wrap;
        gap: 16px;
    }
    
    .header-title h2 {
        font-size: 28px;
        font-weight: 700;
        margin-bottom: 8px;
    }
    
    .header-title p {
        color: #9ca3af;
        font-size: 15px;
    }
    
    .add-btn {
        background: #3b82f6;
        color: #ffffff;
        border: none;
        padding: 12px 24px;
        border-radius: 8px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.2s;
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 14px;
    }
    
    .add-btn:hover {
        background: #2563eb;
    }
    
    /* Customer Stats */
    .customer-stats {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 20px;
        margin-bottom: 32px;
    }
    
    .customer-stat-card {
        background: #1e1e1e;
        border: 1px solid #2a2a2a;
        border-radius: 12px;
        padding: 20px;
        display: flex;
        align-items: center;
        gap: 16px;
    }
    
    .customer-stat-icon {
        width: 56px;
        height: 56px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
    }
    
    .customer-stat-info h3 {
        font-size: 28px;
        font-weight: 700;
        margin-bottom: 4px;
    }
    
    .customer-stat-info p {
        color: #9ca3af;
        font-size: 14px;
    }
    
    /* Customers Table Section */
    .table-section {
        background: #1e1e1e;
        border: 1px solid #2a2a2a;
        border-radius: 12px;
        padding: 24px;
    }
    
    .table-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
        flex-wrap: wrap;
        gap: 16px;
    }
    
    .table-title {
        font-size: 18px;
        font-weight: 700;
    }
    
    .search-input {
        background: #0a0a0a;
        border: 1px solid #2a2a2a;
        border-radius: 8px;
        padding: 10px 16px 10px 40px;
        color: #ffffff;
        width: 300px;
        font-size: 14px;
    }
    
    .search-input:focus {
        outline: none;
        border-color: #3b82f6;
    }
    
    .search-wrapper {
        position: relative;
    }
    
    .search-wrapper i {
        position: absolute;
        left: 14px;
        top: 50%;
        transform: translateY(-50%);
        color: #9ca3af;
    }
    
    /* Table */
    .customers-table {
        width: 100%;
        border-collapse: collapse;
    }
    
    .customers-table thead {
        background: #0a0a0a;
        border-radius: 8px;
    }
    
    .customers-table th {
        padding: 16px;
        text-align: left;
        color: #9ca3af;
        font-weight: 600;
        font-size: 13px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    
    .customers-table tbody tr {
        border-bottom: 1px solid #2a2a2a;
        transition: background 0.2s;
    }
    
    .customers-table tbody tr:hover {
        background: #222222;
    }
    
    .customers-table td {
        padding: 16px;
        color: #ffffff;
        font-size: 14px;
    }
    
    .customer-id {
        font-weight: 600;
        color: #9ca3af;
    }
    
    .customer-name {
        font-weight: 600;
    }
    
    .customer-email {
        color: #3b82f6;
        text-decoration: none;
    }
    
    .customer-email:hover {
        text-decoration: underline;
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
    
    .status-suspended {
        background: rgba(239, 68, 68, 0.1);
        color: #ef4444;
    }
    
    .status-inactive {
        background: rgba(156, 163, 175, 0.1);
        color: #9ca3af;
    }
    
    .status-pending-payment {
        background: rgba(251, 146, 60, 0.1);
        color: #fb923c;
    }
    
    .status-paid {
        background: rgba(16, 185, 129, 0.1);
        color: #10b981;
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
        .customer-stats {
            grid-template-columns: 1fr;
        }
        
        .search-input {
            width: 100%;
        }
        
        .table-section {
            overflow-x: auto;
        }
        
        .customers-table {
            min-width: 800px;
        }
    }
</style>

<!-- Customer Header -->
<div class="customer-header">
    <div class="header-top">
        <div class="header-title">
            <h2>Customer Management</h2>
            <p>Manage your customer base and their accounts.</p>
        </div>
        <button class="add-btn">
            <i class="fa-solid fa-plus"></i>
            Add Customer
        </button>
    </div>
    
    <!-- Customer Stats -->
    <div class="customer-stats">
        <div class="customer-stat-card">
            <div class="customer-stat-icon" style="background: rgba(59, 130, 246, 0.1); color: #3b82f6;">
                <i class="fa-solid fa-users"></i>
            </div>
            <div class="customer-stat-info">
                <h3>{{ $customerStats['total'] }}</h3>
                <p>Total Customers</p>
            </div>
        </div>
        
        <div class="customer-stat-card">
            <div class="customer-stat-icon" style="background: rgba(16, 185, 129, 0.1); color: #10b981;">
                <i class="fa-solid fa-user-check"></i>
            </div>
            <div class="customer-stat-info">
                <h3>{{ $customerStats['active'] }}</h3>
                <p>Active</p>
            </div>
        </div>
        
        <div class="customer-stat-card">
            <div class="customer-stat-icon" style="background: rgba(239, 68, 68, 0.1); color: #ef4444;">
                <i class="fa-solid fa-user-slash"></i>
            </div>
            <div class="customer-stat-info">
                <h3>{{ $customerStats['suspended'] }}</h3>
                <p>Suspended</p>
            </div>
        </div>
        
        <div class="customer-stat-card">
            <div class="customer-stat-icon" style="background: rgba(156, 163, 175, 0.1); color: #9ca3af;">
                <i class="fa-solid fa-user-minus"></i>
            </div>
            <div class="customer-stat-info">
                <h3>{{ $customerStats['inactive'] }}</h3>
                <p>Inactive</p>
            </div>
        </div>
    </div>
</div>

<!-- Customers Table -->
<div class="table-section">
    <div class="table-header">
        <h3 class="table-title">All Customers</h3>
        <div class="search-wrapper">
            <i class="fa-solid fa-search"></i>
            <input type="text" class="search-input" placeholder="Search by name ..." id="searchInput">
        </div>
    </div>
    
    <table class="customers-table">
        <thead>
            <tr>
                <th>Customer</th>
                <th>Status</th>
                <th>Hosting Plan</th>
                <th>Joined</th>
                <th>Domains</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody id="customersTableBody">
            @foreach($customers as $customer)
            <tr data-customer-id="{{ $customer['id'] }}">
                <td>
                    <div class="customer-info">
                        <div class="customer-avatar">{{ substr($customer['username'], 0, 2) }}</div>
                        <div>
                            <div class="customer-name">{{ $customer['username'] }}</div>
                            <div class="customer-email">{{ $customer['email'] }}</div>
                        </div>
                    </div>
                </td>
                <td><span class="status-badge status-{{ strtolower(str_replace(' ', '-', $customer['status'])) }}">{{ $customer['status'] }}</span></td>
                <td>{{ $customer['hosting_plan'] }}</td>
                <td>{{ $customer['joined'] }}</td>
                <td>{{ $customer['domains'] }}</td>
                <td>
                    <div class="action-buttons">
                        <button class="btn-icon btn-view" title="View" data-customer-id="{{ $customer['id'] }}"><i class="fa-solid fa-eye"></i></button>
                        <button class="btn-icon btn-delete" title="Delete" data-customer-id="{{ $customer['id'] }}"><i class="fa-solid fa-trash"></i></button>
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

<script>
    // Simple search functionality
    document.getElementById('searchInput').addEventListener('keyup', function() {
        const searchValue = this.value.toLowerCase();
        const rows = document.querySelectorAll('#customersTableBody tr');
        
        rows.forEach(row => {
            const name = row.querySelector('.customer-name').textContent.toLowerCase();
            if (name.includes(searchValue)) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    });
</script>
@endsection
