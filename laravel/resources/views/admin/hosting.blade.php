@extends('layouts.admin')

@section('title', 'Hosting')
@section('page-title', 'hosting')

@section('content')
<style>
    /* Reuse styles from domains page */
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
    
    .package-name {
        font-weight: 600;
    }
    
    .server-ip {
        background: #0a0a0a;
        padding: 6px 12px;
        border-radius: 6px;
        font-family: 'Courier New', monospace;
        font-size: 13px;
        color: #9ca3af;
        display: inline-block;
    }
    
    /* Disk Usage Progress Bar */
    .disk-usage {
        width: 120px;
    }
    
    .disk-progress-wrapper {
        margin-bottom: 4px;
    }
    
    .disk-progress-bar {
        width: 100%;
        height: 8px;
        background: #0a0a0a;
        border-radius: 4px;
        overflow: hidden;
        position: relative;
    }
    
    .disk-progress-fill {
        height: 100%;
        background: #ffa41f;
        border-radius: 4px;
        transition: width 0.3s;
    }
    
    .disk-progress-fill.high {
        background: #ef4444;
    }
    
    .disk-text {
        font-size: 12px;
        color: #9ca3af;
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
    
    .status-pending {
        background: rgba(156, 163, 175, 0.1);
        color: #9ca3af;
    }
    
    .status-expired {
        background: rgba(239, 68, 68, 0.1);
        color: #ef4444;
    }
    
    .badge-secondary {
        background: rgba(156, 163, 175, 0.1);
        color: #9ca3af;
    }
    
    /* Modal Styles */
    .modal {
        display: none;
        position: fixed;
        z-index: 1000;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0, 0, 0, 0.7);
        backdrop-filter: blur(4px);
    }

    .modal.active {
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .modal-content {
        background: #1e1e1e;
        border: 1px solid #2a2a2a;
        border-radius: 12px;
        padding: 32px;
        max-width: 500px;
        width: 90%;
    }

    .modal-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 24px;
    }

    .modal-header h3 {
        font-size: 20px;
        font-weight: 700;
    }

    .modal-close {
        background: none;
        border: none;
        color: #9ca3af;
        cursor: pointer;
        font-size: 24px;
        padding: 0;
    }

    .modal-close:hover {
        color: #ffffff;
    }

    .form-group {
        margin-bottom: 20px;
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
        border-color: #3b82f6;
    }

    .modal-actions {
        display: flex;
        gap: 12px;
        justify-content: flex-end;
        margin-top: 24px;
    }

    .btn {
        padding: 12px 24px;
        border-radius: 8px;
        font-weight: 600;
        font-size: 14px;
        cursor: pointer;
        transition: all 0.2s;
        border: none;
    }

    .btn-secondary {
        background: #2a2a2a;
        color: #ffffff;
    }

    .btn-secondary:hover {
        background: #3a3a3a;
    }
    
    .server-status {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 13px;
        font-weight: 600;
    }
    
    .server-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
    }
    
    .server-online {
        color: #10b981;
    }
    
    .server-online .server-dot {
        background: #10b981;
    }
    
    .server-offline {
        color: #9ca3af;
    }
    
    .server-offline .server-dot {
        background: #9ca3af;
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
            min-width: 800px;
        }
    }
</style>

<!-- Page Header -->
<div class="page-header">
    <div>
        <h2>Hosting Management</h2>
        <p>Manage all hosting packages and services.</p>
    </div>
    <a href="{{ route('admin.hosting.plans') }}" class="primary-btn">Create Hosting Plans</a>
</div>

<!-- Stats Grid -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon" style="background: rgba(255, 164, 31, 0.1); color: #ffa41f;">
            <i class="fa-solid fa-server"></i>
        </div>
        <div class="stat-info">
            <h3>{{ $hostingStats['total'] }}</h3>
            <p>Total Accounts</p>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-icon" style="background: rgba(16, 185, 129, 0.1); color: #10b981;">
            <i class="fa-solid fa-check-circle"></i>
        </div>
        <div class="stat-info">
            <h3>{{ $hostingStats['active'] }}</h3>
            <p>Active</p>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-icon" style="background: rgba(239, 68, 68, 0.1); color: #ef4444;">
            <i class="fa-solid fa-exclamation-triangle"></i>
        </div>
        <div class="stat-info">
            <h3>{{ $hostingStats['expired'] }}</h3>
            <p>Expired</p>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-icon" style="background: rgba(156, 163, 175, 0.1); color: #9ca3af;">
            <i class="fa-solid fa-ban"></i>
        </div>
        <div class="stat-info">
            <h3>{{ $hostingStats['suspended'] }}</h3>
            <p>Suspended</p>
        </div>
    </div>
</div>

<!-- Hosting Table -->
<div class="table-section">
    <div class="section-header">
        <h3 class="section-title">All Hosting Packages</h3>
        <div class="search-box">
            <i class="fa-solid fa-search"></i>
            <input type="text" placeholder="Search by customer..." id="searchInput">
        </div>
    </div>
    
    <table class="data-table">
        <thead>
            <tr>
                <th>Package</th>
                <th>Customer</th>
                <th>Hosting Type</th>
                <th>Expiry Date</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody id="hostingTableBody">
            @foreach($hosting as $host)
            <tr data-hosting-id="{{ $host['id'] }}">
                <td class="package-name">{{ $host['package'] }}</td>
                <td>{{ $host['customer'] }}</td>
                <td>
                    <span class="status-badge badge-secondary">{{ $host['hosting_type'] }}</span>
                </td>
                <td>{{ $host['expiry_date'] }}</td>
                <td>
                    <span class="status-badge status-{{ strtolower($host['status']) }}">
                        {{ $host['status'] }}
                    </span>
                </td>
                <td>
                    <button class="btn-suspend-hosting" data-id="{{ $host['id'] }}" data-package="{{ $host['package'] }}" title="Suspend Hosting" style="background: none; border: none; color: #ef4444; cursor: pointer; font-size: 16px; padding: 8px;">
                        <i class="fa-solid fa-ban"></i>
                    </button>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

<!-- Suspend Confirmation Modal -->
<div id="suspendModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3 style="color: #ef4444;">
                <i class="fa-solid fa-triangle-exclamation"></i> Suspend Hosting Package
            </h3>
            <button class="modal-close" onclick="closeSuspendModal()">
                <i class="fa-solid fa-times"></i>
            </button>
        </div>
        <div style="padding: 20px 0;">
            <p style="margin-bottom: 20px; color: #9ca3af;">
                This will suspend the hosting package <strong id="suspendPackageName" style="color: #ffffff;"></strong>. This action can affect the customer's service.
            </p>
            <p style="margin-bottom: 16px; color: #9ca3af;">
                To confirm, type <strong style="color: #ef4444;" id="suspendConfirmText"></strong> in the box below:
            </p>
            <div class="form-group">
                <input type="text" class="form-input" id="suspendConfirmInput" placeholder="Type here to confirm">
            </div>
        </div>
        <div class="modal-actions">
            <button type="button" class="btn btn-secondary" onclick="closeSuspendModal()">Cancel</button>
            <button type="button" class="btn" id="confirmSuspendBtn" style="background: #ef4444; color: white;" disabled>Suspend Package</button>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/izitoast@1.4.0/dist/js/iziToast.min.js"></script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/izitoast@1.4.0/dist/css/iziToast.min.css">

<script>
    // Search functionality
    document.getElementById('searchInput').addEventListener('keyup', function() {
        const searchValue = this.value.toLowerCase();
        const rows = document.querySelectorAll('#hostingTableBody tr');
        
        rows.forEach(row => {
            const customer = row.cells[1].textContent.toLowerCase();
            if (customer.includes(searchValue)) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    });

    // Suspend modal variables
    let currentSuspendId = null;
    let currentSuspendPackage = null;

    // Open suspend modal
    function openSuspendModal(id, packageName) {
        currentSuspendId = id;
        currentSuspendPackage = packageName;
        const confirmText = `SUSPEND+${packageName}`;
        
        document.getElementById('suspendPackageName').textContent = packageName;
        document.getElementById('suspendConfirmText').textContent = confirmText;
        document.getElementById('suspendConfirmInput').value = '';
        document.getElementById('confirmSuspendBtn').disabled = true;
        document.getElementById('suspendModal').classList.add('active');
    }

    // Close suspend modal
    function closeSuspendModal() {
        document.getElementById('suspendModal').classList.remove('active');
        currentSuspendId = null;
        currentSuspendPackage = null;
    }

    // Suspend confirmation input
    document.getElementById('suspendConfirmInput').addEventListener('input', function() {
        const confirmText = `SUSPEND+${currentSuspendPackage}`;
        const inputValue = this.value;
        const suspendBtn = document.getElementById('confirmSuspendBtn');
        
        if (inputValue === confirmText) {
            suspendBtn.disabled = false;
            suspendBtn.style.opacity = '1';
            suspendBtn.style.cursor = 'pointer';
        } else {
            suspendBtn.disabled = true;
            suspendBtn.style.opacity = '0.5';
            suspendBtn.style.cursor = 'not-allowed';
        }
    });

    // Confirm suspend button
    document.getElementById('confirmSuspendBtn').addEventListener('click', function() {
        if (!this.disabled && currentSuspendId) {
            suspendHosting(currentSuspendId);
        }
    });

    // Suspend hosting function
    function suspendHosting(id) {
        fetch(`{{ url('/admin/hosting') }}/${id}/suspend`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                iziToast.success({
                    title: 'Success',
                    message: data.message,
                    position: 'topRight'
                });
                closeSuspendModal();
                // Update the row status
                const row = document.querySelector(`tr[data-hosting-id="${id}"]`);
                if (row) {
                    const statusBadge = row.querySelector('.status-badge:not(.badge-secondary)');
                    if (statusBadge) {
                        statusBadge.className = 'status-badge status-suspended';
                        statusBadge.textContent = 'Suspended';
                    }
                }
                // Reload page to update stats
                setTimeout(() => location.reload(), 1500);
            } else {
                iziToast.error({
                    title: 'Error',
                    message: data.message,
                    position: 'topRight'
                });
            }
        })
        .catch(error => {
            iziToast.error({
                title: 'Error',
                message: 'Failed to suspend hosting package',
                position: 'topRight'
            });
        });
    }

    // Suspend button click handlers
    document.querySelectorAll('.btn-suspend-hosting').forEach(btn => {
        btn.addEventListener('click', function() {
            const id = this.dataset.id;
            const packageName = this.dataset.package;
            openSuspendModal(id, packageName);
        });
    });

    // Close modal on outside click
    document.getElementById('suspendModal').addEventListener('click', function(e) {
        if (e.target === this) {
            closeSuspendModal();
        }
    });
</script>
@endsection
