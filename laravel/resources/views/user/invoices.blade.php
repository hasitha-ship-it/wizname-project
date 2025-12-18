@extends('layouts.user')

@section('title', 'Invoices')
@section('page-title', 'Invoices')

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
    
    /* Stats Grid */
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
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
    
    /* Filter Bar */
    .filter-bar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 16px;
        margin-bottom: 24px;
        flex-wrap: wrap;
    }
    
    .filter-tabs {
        display: flex;
        gap: 8px;
    }
    
    .filter-tab {
        padding: 10px 20px;
        background: transparent;
        border: 1px solid #2a2a2a;
        border-radius: 8px;
        color: #9ca3af;
        cursor: pointer;
        transition: all 0.2s;
        font-size: 14px;
    }
    
    .filter-tab:hover {
        background: #1e1e1e;
        color: #ffffff;
    }
    
    .filter-tab.active {
        background: #ffa41f;
        color: #003155;
        border-color: #ffa41f;
    }
    
    .filter-actions {
        display: flex;
        gap: 12px;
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
        background: #1e1e1e;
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
    
    .filter-btn {
        background: #1e1e1e;
        border: 1px solid #2a2a2a;
        color: #9ca3af;
        padding: 10px 16px;
        border-radius: 8px;
        cursor: pointer;
        font-size: 14px;
        transition: all 0.2s;
    }
    
    .filter-btn:hover {
        background: #2a2a2a;
        color: #ffffff;
    }
    
    /* Invoice Table */
    .table-section {
        background: #1e1e1e;
        border: 1px solid #2a2a2a;
        border-radius: 12px;
        padding: 24px;
    }
    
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
    
    .invoice-id {
        display: flex;
        align-items: center;
        gap: 12px;
    }
    
    .invoice-icon {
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
    
    .invoice-details {
        display: flex;
        flex-direction: column;
    }
    
    .invoice-number {
        font-weight: 600;
    }
    
    .invoice-description {
        color: #9ca3af;
        font-size: 13px;
    }
    
    .status-badge {
        padding: 6px 12px;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 600;
        display: inline-block;
    }
    
    .status-paid {
        background: rgba(16, 185, 129, 0.1);
        color: #10b981;
    }
    
    .status-pending {
        background: rgba(251, 191, 36, 0.1);
        color: #fbbf24;
    }
    
    .status-overdue {
        background: rgba(239, 68, 68, 0.1);
        color: #ef4444;
    }
    
    .status-cancelled {
        background: rgba(156, 163, 175, 0.1);
        color: #9ca3af;
    }
    
    .actions-cell {
        display: flex;
        gap: 8px;
        align-items: center;
    }
    
    .action-icon {
        background: none;
        border: none;
        color: #9ca3af;
        cursor: pointer;
        font-size: 16px;
        padding: 8px;
        transition: color 0.2s;
    }
    
    .action-icon:hover {
        color: #ffffff;
    }
    
    @media (max-width: 768px) {
        .stats-grid {
            grid-template-columns: 1fr;
        }
        
        .filter-bar {
            flex-direction: column;
            align-items: stretch;
        }
        
        .search-box {
            width: 100%;
        }
        
        .table-section {
            overflow-x: auto;
        }
        
        .data-table {
            min-width: 1000px;
        }
    }
</style>

<!-- Page Header -->
<div class="page-header">
    <h2>Invoices</h2>
    <p>Manage your domain purchases and billing history</p>
</div>

<!-- Stats Grid -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon" style="background: rgba(59, 130, 246, 0.1); color: #3b82f6;">
            <i class="fa-solid fa-file-invoice"></i>
        </div>
        <div class="stat-info">
            <h3>${{ number_format($totalRevenue, 2) }}</h3>
            <p>Total Revenue</p>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-icon" style="background: rgba(255, 164, 31, 0.1); color: #ffa41f;">
            <i class="fa-solid fa-file-invoice"></i>
        </div>
        <div class="stat-info">
            <h3>${{ number_format($paidInvoicesTotal, 2) }}</h3>
            <p>Paid Invoices</p>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-icon" style="background: rgba(251, 191, 36, 0.1); color: #fbbf24;">
            <i class="fa-solid fa-clock"></i>
        </div>
        <div class="stat-info">
            <h3>{{ $pendingCount }}</h3>
            <p>Pending</p>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-icon" style="background: rgba(16, 185, 129, 0.1); color: #10b981;">
            <i class="fa-solid fa-circle-check"></i>
        </div>
        <div class="stat-info">
            <h3>{{ $totalInvoices }}</h3>
            <p>Total Invoices</p>
        </div>
    </div>
</div>

<!-- Filter Bar -->
<div class="filter-bar">
    <div class="filter-tabs">
        <button class="filter-tab active">All Invoices</button>
        <button class="filter-tab">Recent</button>
        <button class="filter-tab">Recurring</button>
    </div>
    
    <div class="filter-actions">
        <div class="search-box">
            <i class="fa-solid fa-search"></i>
            <input type="text" placeholder="Search invoices ...">
        </div>
        <button class="filter-btn">
            <i class="fa-solid fa-filter"></i> All Status
        </button>
        <button class="filter-btn">
            <i class="fa-solid fa-times"></i>
        </button>
    </div>
</div>

<!-- Invoices Table -->
<div class="table-section">
    <table class="data-table">
        <thead>
            <tr>
                <th>Invoice</th>
                <th>Date</th>
                <th>Due Date</th>
                <th>Amount</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($invoices as $invoice)
            <tr>
                <td>
                    <div class="invoice-id">
                        <div class="invoice-icon">
                            <i class="fa-solid fa-file-invoice"></i>
                        </div>
                        <div class="invoice-details">
                            <div class="invoice-number">#{{ $invoice['order_number'] }}</div>
                            <div class="invoice-description">{{ $invoice['description'] }}</div>
                        </div>
                    </div>
                </td>
                <td>{{ $invoice['date'] }}</td>
                <td>{{ $invoice['due_date'] }}</td>
                <td>${{ number_format($invoice['amount'], 2) }}</td>
                <td>
                    <span class="status-badge {{ $invoice['status_class'] }}">{{ $invoice['status_label'] }}</span>
                </td>
                <td>
                    <div class="actions-cell">
                        <button class="action-icon" title="View">
                            <i class="fa-solid fa-eye"></i>
                        </button>
                        <button class="action-icon" title="Download">
                            <i class="fa-solid fa-download"></i>
                        </button>
                        <button class="action-icon" title="More">
                            <i class="fa-solid fa-ellipsis-vertical"></i>
                        </button>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" style="text-align: center; padding: 60px 20px; color: #9ca3af;">
                    <i class="fa-solid fa-file-invoice" style="font-size: 64px; color: #2a2a2a; margin-bottom: 20px; display: block;"></i>
                    <h3 style="font-size: 20px; font-weight: 600; margin-bottom: 8px; color: #ffffff;">No Invoices Found</h3>
                    <p style="font-size: 15px;">You haven't placed any orders yet.</p>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<script>
// Filter functionality
let currentFilter = 'all';
let currentStatusFilter = 'all';
let allInvoices = [];

// Store all invoices on page load
document.addEventListener('DOMContentLoaded', function() {
    const rows = document.querySelectorAll('.data-table tbody tr');
    rows.forEach(row => {
        if (!row.querySelector('td[colspan]')) { // Not empty state row
            allInvoices.push({
                element: row,
                date: row.querySelector('td:nth-child(2)').textContent,
                status: row.querySelector('.status-badge').textContent.trim().toLowerCase()
            });
        }
    });
});

// Tab filter buttons
document.querySelectorAll('.filter-tab').forEach(tab => {
    tab.addEventListener('click', function() {
        // Update active state
        document.querySelectorAll('.filter-tab').forEach(t => t.classList.remove('active'));
        this.classList.add('active');
        
        // Get filter type
        const filterText = this.textContent.trim();
        if (filterText === 'All Invoices') {
            currentFilter = 'all';
        } else if (filterText === 'Recent') {
            currentFilter = 'recent';
        } else if (filterText === 'Recurring') {
            currentFilter = 'recurring';
        }
        
        applyFilters();
    });
});

// Search functionality
const searchInput = document.querySelector('.search-box input');
if (searchInput) {
    searchInput.addEventListener('input', function(e) {
        const searchTerm = e.target.value.toLowerCase();
        const rows = document.querySelectorAll('.data-table tbody tr');
        
        rows.forEach(row => {
            if (!row.querySelector('td[colspan]')) {
                const text = row.textContent.toLowerCase();
                if (text.includes(searchTerm)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            }
        });
        
        checkEmptyState();
    });
}

// Status filter
const statusFilterBtn = document.querySelector('.filter-btn');
if (statusFilterBtn) {
    statusFilterBtn.addEventListener('click', function() {
        // Rotate through status filters
        const statuses = ['all', 'paid', 'pending', 'cancelled'];
        const currentIndex = statuses.indexOf(currentStatusFilter);
        currentStatusFilter = statuses[(currentIndex + 1) % statuses.length];
        
        // Update button text
        const statusLabels = {
            'all': 'All Status',
            'paid': 'Paid Only',
            'pending': 'Pending Only',
            'cancelled': 'Cancelled Only'
        };
        this.innerHTML = `<i class="fa-solid fa-filter"></i> ${statusLabels[currentStatusFilter]}`;
        
        applyFilters();
    });
}

// Clear filters button
const clearBtn = document.querySelectorAll('.filter-btn')[1];
if (clearBtn) {
    clearBtn.addEventListener('click', function() {
        // Reset all filters
        currentFilter = 'all';
        currentStatusFilter = 'all';
        searchInput.value = '';
        
        // Reset button states
        document.querySelectorAll('.filter-tab').forEach(t => t.classList.remove('active'));
        document.querySelector('.filter-tab').classList.add('active');
        statusFilterBtn.innerHTML = '<i class="fa-solid fa-filter"></i> All Status';
        
        applyFilters();
    });
}

function applyFilters() {
    const now = new Date();
    const thirtyDaysAgo = new Date(now.getTime() - (30 * 24 * 60 * 60 * 1000));
    
    allInvoices.forEach(invoice => {
        let show = true;
        
        // Apply tab filter
        if (currentFilter === 'recent') {
            const invoiceDate = new Date(invoice.date);
            show = invoiceDate >= thirtyDaysAgo;
        } else if (currentFilter === 'recurring') {
            // Show only if there are multiple invoices (simplified)
            show = allInvoices.length > 1;
        }
        
        // Apply status filter
        if (show && currentStatusFilter !== 'all') {
            show = invoice.status === currentStatusFilter;
        }
        
        invoice.element.style.display = show ? '' : 'none';
    });
    
    checkEmptyState();
}

function checkEmptyState() {
    const visibleRows = Array.from(document.querySelectorAll('.data-table tbody tr')).filter(row => {
        return !row.querySelector('td[colspan]') && row.style.display !== 'none';
    });
    
    const emptyRow = document.querySelector('.data-table tbody tr td[colspan]');
    if (emptyRow) {
        emptyRow.parentElement.style.display = visibleRows.length === 0 ? '' : 'none';
    }
}
</script>
@endsection
