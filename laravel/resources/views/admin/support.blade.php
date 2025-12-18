@extends('layouts.admin')

@section('title', 'Support')
@section('page-title', 'Support')

@section('content')
<style>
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
    
    .ticket-id {
        font-weight: 600;
    }
    
    .ticket-subject {
        font-weight: 600;
    }
    
    .ticket-customer {
        color: #9ca3af;
        font-size: 13px;
        display: block;
        margin-top: 4px;
    }
    
    .priority-badge {
        font-size: 12px;
        font-weight: 600;
    }
    
    .priority-high {
        color: #ef4444;
    }
    
    .priority-medium {
        color: #fbbf24;
    }
    
    .priority-low {
        color: #9ca3af;
    }
    
    .status-badge {
        padding: 6px 12px;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 600;
        display: inline-block;
    }
    
    .status-open {
        background: rgba(59, 130, 246, 0.1);
        color: #3b82f6;
    }
    
    .status-pending {
        background: rgba(251, 191, 36, 0.1);
        color: #fbbf24;
    }
    
    .status-closed {
        background: rgba(15, 163, 175, 0.1);
        color: #9ca3af;
    }
    
    @media (max-width: 768px) {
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
    <h2>Support</h2>
    <p>Manage all registered and transferred domains.</p>
</div>

<!-- Stats Grid -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon" style="background: rgba(255, 164, 31, 0.1); color: #ffa41f;">
            <i class="fa-solid fa-ticket"></i>
        </div>
        <div class="stat-info">
            <h3>{{ $ticketStats['new'] }}</h3>
            <p>New Tickets</p>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-icon" style="background: rgba(16, 185, 129, 0.1); color: #10b981;">
            <i class="fa-solid fa-clock"></i>
        </div>
        <div class="stat-info">
            <h3>{{ $ticketStats['awaiting'] }}</h3>
            <p>Awaiting Reply</p>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-icon" style="background: rgba(239, 68, 68, 0.1); color: #ef4444;">
            <i class="fa-solid fa-exclamation-triangle"></i>
        </div>
        <div class="stat-info">
            <h3>{{ $ticketStats['high_priority'] }}</h3>
            <p>High priority</p>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-icon" style="background: rgba(156, 163, 175, 0.1); color: #9ca3af;">
            <i class="fa-solid fa-check-circle"></i>
        </div>
        <div class="stat-info">
            <h3>{{ $ticketStats['closed'] }}</h3>
            <p>Closed</p>
        </div>
    </div>
</div>

<!-- Tickets Table -->
<div class="table-section">
    <div class="section-header">
        <h3 class="section-title">All Tickets</h3>
        <div class="search-box">
            <i class="fa-solid fa-search"></i>
            <input type="text" placeholder="Search tickets ..." id="searchInput">
        </div>
    </div>
    
    <table class="data-table">
        <thead>
            <tr>
                <th>Ticket ID</th>
                <th>Subject</th>
                <th>Priority</th>
                <th>Assigned To</th>
                <th>Last Reply</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody id="ticketsTableBody">
            @foreach($tickets as $ticket)
            <tr>
                <td class="ticket-id">{{ $ticket['id'] }}</td>
                <td>
                    <div class="ticket-subject">{{ $ticket['subject'] }}</div>
                    <span class="ticket-customer">{{ $ticket['customer'] }}</span>
                </td>
                <td>
                    <span class="priority-badge priority-{{ strtolower($ticket['priority']) }}">
                        {{ $ticket['priority'] }}
                    </span>
                </td>
                <td>{{ $ticket['assigned'] }}</td>
                <td style="color: #9ca3af;">{{ $ticket['last_reply'] }}</td>
                <td>
                    <span class="status-badge status-{{ strtolower($ticket['status']) }}">
                        {{ $ticket['status'] }}
                    </span>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

<script>
    document.getElementById('searchInput').addEventListener('keyup', function() {
        const searchValue = this.value.toLowerCase();
        const rows = document.querySelectorAll('#ticketsTableBody tr');
        
        rows.forEach(row => {
            const subject = row.querySelector('.ticket-subject').textContent.toLowerCase();
            const customer = row.querySelector('.ticket-customer').textContent.toLowerCase();
            if (subject.includes(searchValue) || customer.includes(searchValue)) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    });
</script>
@endsection
