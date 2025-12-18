@extends('layouts.admin')

@section('title', 'Users')
@section('page-title', 'users')

@section('content')
<style>
    /* User Management Header */
    .user-header {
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
    
    /* User Stats */
    .user-stats {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 20px;
        margin-bottom: 32px;
    }
    
    .user-stat-card {
        background: #1e1e1e;
        border: 1px solid #2a2a2a;
        border-radius: 12px;
        padding: 20px;
        display: flex;
        align-items: center;
        gap: 16px;
    }
    
    .user-stat-icon {
        width: 56px;
        height: 56px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
    }
    
    .user-stat-info h3 {
        font-size: 28px;
        font-weight: 700;
        margin-bottom: 4px;
    }
    
    .user-stat-info p {
        color: #9ca3af;
        font-size: 14px;
    }
    
    /* Users Table Section */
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
    .users-table {
        width: 100%;
        border-collapse: collapse;
    }
    
    .users-table thead {
        background: #0a0a0a;
        border-radius: 8px;
    }
    
    .users-table th {
        padding: 16px;
        text-align: left;
        color: #9ca3af;
        font-weight: 600;
        font-size: 13px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    
    .users-table tbody tr {
        border-bottom: 1px solid #2a2a2a;
        transition: background 0.2s;
    }
    
    .users-table tbody tr:hover {
        background: #222222;
    }
    
    .users-table td {
        padding: 16px;
        color: #ffffff;
        font-size: 14px;
    }

    .user-info {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .user-avatar {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 600;
        text-transform: uppercase;
        font-size: 14px;
    }
    
    .user-name {
        font-weight: 600;
    }
    
    .user-email {
        color: #3b82f6;
        font-size: 13px;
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
    
    .status-inactive {
        background: rgba(156, 163, 175, 0.1);
        color: #9ca3af;
    }

    .type-paid {
        background: rgba(59, 130, 246, 0.1);
        color: #3b82f6;
    }

    .type-free {
        background: rgba(251, 146, 60, 0.1);
        color: #fb923c;
    }
    
    .action-buttons {
        display: flex;
        gap: 8px;
    }

    .btn-icon {
        background: none;
        border: none;
        color: #9ca3af;
        cursor: pointer;
        font-size: 16px;
        padding: 8px;
        transition: all 0.2s;
        border-radius: 6px;
    }

    .btn-icon:hover {
        background: rgba(59, 130, 246, 0.1);
        color: #3b82f6;
    }

    .btn-suspend:hover {
        background: rgba(239, 68, 68, 0.1);
        color: #ef4444;
    }

    /* Email Modal */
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
        max-height: 90vh;
        overflow-y: auto;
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
        transition: color 0.2s;
    }

    .modal-close:hover {
        color: #ffffff;
    }

    .form-group {
        margin-bottom: 20px;
    }

    .form-label {
        display: block;
        color: #9ca3af;
        font-size: 14px;
        font-weight: 600;
        margin-bottom: 8px;
    }

    .form-input,
    .form-textarea {
        width: 100%;
        background: #0a0a0a;
        border: 1px solid #2a2a2a;
        border-radius: 8px;
        padding: 12px 16px;
        color: #ffffff;
        font-size: 14px;
        font-family: inherit;
    }

    .form-textarea {
        min-height: 120px;
        resize: vertical;
    }

    .form-input:focus,
    .form-textarea:focus {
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

    .btn-primary {
        background: #3b82f6;
        color: #ffffff;
    }

    .btn-primary:hover {
        background: #2563eb;
    }

    .btn-secondary {
        background: #2a2a2a;
        color: #ffffff;
    }

    .btn-secondary:hover {
        background: #3a3a3a;
    }
    
    @media (max-width: 768px) {
        .user-stats {
            grid-template-columns: 1fr;
        }
        
        .search-input {
            width: 100%;
        }
        
        .table-section {
            overflow-x: auto;
        }
        
        .users-table {
            min-width: 800px;
        }
    }
</style>

<!-- User Header -->
<div class="user-header">
    <div class="header-top">
        <div class="header-title">
            <h2>User Management</h2>
            <p>Manage all user accounts and permissions.</p>
        </div>
    </div>
    
    <!-- User Stats -->
    <div class="user-stats">
        <div class="user-stat-card">
            <div class="user-stat-icon" style="background: rgba(59, 130, 246, 0.1); color: #3b82f6;">
                <i class="fa-solid fa-users"></i>
            </div>
            <div class="user-stat-info">
                <h3>{{ $userStats['total'] }}</h3>
                <p>Total Users</p>
            </div>
        </div>
        
        <div class="user-stat-card">
            <div class="user-stat-icon" style="background: rgba(16, 185, 129, 0.1); color: #10b981;">
                <i class="fa-solid fa-user-check"></i>
            </div>
            <div class="user-stat-info">
                <h3>{{ $userStats['active'] }}</h3>
                <p>Active</p>
            </div>
        </div>
        
        <div class="user-stat-card">
            <div class="user-stat-icon" style="background: rgba(156, 163, 175, 0.1); color: #9ca3af;">
                <i class="fa-solid fa-user-minus"></i>
            </div>
            <div class="user-stat-info">
                <h3>{{ $userStats['inactive'] }}</h3>
                <p>Inactive</p>
            </div>
        </div>
        
        <div class="user-stat-card">
            <div class="user-stat-icon" style="background: rgba(239, 68, 68, 0.1); color: #ef4444;">
                <i class="fa-solid fa-user-slash"></i>
            </div>
            <div class="user-stat-info">
                <h3>{{ $userStats['suspended'] }}</h3>
                <p>Suspended</p>
            </div>
        </div>

        <div class="user-stat-card">
            <div class="user-stat-icon" style="background: rgba(59, 130, 246, 0.1); color: #3b82f6;">
                <i class="fa-solid fa-crown"></i>
            </div>
            <div class="user-stat-info">
                <h3>{{ $userStats['paid'] }}</h3>
                <p>Paid Users</p>
            </div>
        </div>

        <div class="user-stat-card">
            <div class="user-stat-icon" style="background: rgba(251, 146, 60, 0.1); color: #fb923c;">
                <i class="fa-solid fa-user"></i>
            </div>
            <div class="user-stat-info">
                <h3>{{ $userStats['free'] }}</h3>
                <p>Free Users</p>
            </div>
        </div>
    </div>
</div>

<!-- Users Table -->
<div class="table-section">
    <div class="table-header">
        <h3 class="table-title">All Users</h3>
        <div class="search-wrapper">
            <i class="fa-solid fa-search"></i>
            <input type="text" class="search-input" placeholder="Search by name or email..." id="searchInput">
        </div>
    </div>
    
    <table class="users-table">
        <thead>
            <tr>
                <th>User</th>
                <th>Status</th>
                <th>User Type</th>
                <th>Joined</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody id="usersTableBody">
            @foreach($users as $user)
            <tr data-user-id="{{ $user['id'] }}" class="user-row" style="cursor: pointer;">
                <td>
                    <div class="user-info">
                        <div class="user-avatar">{{ substr($user['username'], 0, 2) }}</div>
                        <div>
                            <div class="user-name">{{ $user['username'] }}</div>
                            <div class="user-email">{{ $user['email'] }}</div>
                        </div>
                    </div>
                </td>
                <td><span class="status-badge status-{{ strtolower($user['status']) }}">{{ $user['status'] }}</span></td>
                <td><span class="status-badge type-{{ strtolower($user['user_type']) }}">{{ $user['user_type'] }}</span></td>
                <td>{{ $user['joined'] }}</td>
                <td>
                    <div class="action-buttons" onclick="event.stopPropagation();">
                        <button class="btn-icon btn-email" title="Send Email" data-user-id="{{ $user['id'] }}" data-user-email="{{ $user['email'] }}">
                            <i class="fa-solid fa-envelope"></i>
                        </button>
                        <button class="btn-icon btn-suspend" title="Delete User" data-user-id="{{ $user['id'] }}" data-username="{{ $user['username'] }}">
                            <i class="fa-solid fa-ban"></i>
                        </button>
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

<!-- User Details Modal -->
<div id="userDetailsModal" class="modal">
    <div class="modal-content" style="max-width: 800px;">
        <div class="modal-header">
            <h3>User Details</h3>
            <button class="modal-close" onclick="closeUserDetailsModal()">
                <i class="fa-solid fa-times"></i>
            </button>
        </div>
        <div id="userDetailsContent">
            <!-- Content will be loaded here -->
        </div>
    </div>
</div>

<!-- Email Modal -->
<div id="emailModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Send Email to User</h3>
            <button class="modal-close" onclick="closeEmailModal()">
                <i class="fa-solid fa-times"></i>
            </button>
        </div>
        <form id="emailForm">
            <input type="hidden" id="emailUserId">
            <div class="form-group">
                <label class="form-label">To:</label>
                <input type="text" class="form-input" id="emailUserEmail" readonly>
            </div>
            <div class="form-group">
                <label class="form-label">Subject:</label>
                <input type="text" class="form-input" id="emailSubject" required>
            </div>
            <div class="form-group">
                <label class="form-label">Message:</label>
                <textarea class="form-textarea" id="emailMessage" required></textarea>
            </div>
            <div class="modal-actions">
                <button type="button" class="btn btn-secondary" onclick="closeEmailModal()">Cancel</button>
                <button type="submit" class="btn btn-primary">Send Email</button>
            </div>
        </form>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div id="deleteModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3 style="color: #ef4444;">
                <i class="fa-solid fa-triangle-exclamation"></i> Delete User
            </h3>
            <button class="modal-close" onclick="closeDeleteModal()">
                <i class="fa-solid fa-times"></i>
            </button>
        </div>
        <div style="padding: 20px 0;">
            <p style="margin-bottom: 20px; color: #9ca3af;">
                This action will permanently delete the user <strong id="deleteUsername" style="color: #ffffff;"></strong> from the database. This cannot be undone.
            </p>
            <p style="margin-bottom: 16px; color: #9ca3af;">
                To confirm, type <strong style="color: #ef4444;" id="deleteConfirmText"></strong> in the box below:
            </p>
            <div class="form-group">
                <input type="text" class="form-input" id="deleteConfirmInput" placeholder="Type here to confirm">
            </div>
        </div>
        <div class="modal-actions">
            <button type="button" class="btn btn-secondary" onclick="closeDeleteModal()">Cancel</button>
            <button type="button" class="btn" id="confirmDeleteBtn" style="background: #ef4444; color: white;" disabled>Delete User</button>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/izitoast@1.4.0/dist/js/iziToast.min.js"></script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/izitoast@1.4.0/dist/css/iziToast.min.css">

<script>
    // Search functionality
    document.getElementById('searchInput').addEventListener('keyup', function() {
        const searchValue = this.value.toLowerCase();
        const rows = document.querySelectorAll('#usersTableBody tr');
        
        rows.forEach(row => {
            const name = row.querySelector('.user-name').textContent.toLowerCase();
            const email = row.querySelector('.user-email').textContent.toLowerCase();
            if (name.includes(searchValue) || email.includes(searchValue)) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    });

    // Email Modal Functions
    function openEmailModal(userId, userEmail) {
        document.getElementById('emailUserId').value = userId;
        document.getElementById('emailUserEmail').value = userEmail;
        document.getElementById('emailSubject').value = '';
        document.getElementById('emailMessage').value = '';
        document.getElementById('emailModal').classList.add('active');
    }

    function closeEmailModal() {
        document.getElementById('emailModal').classList.remove('active');
    }

    // Email Button Click
    document.querySelectorAll('.btn-email').forEach(btn => {
        btn.addEventListener('click', function() {
            const userId = this.dataset.userId;
            const userEmail = this.dataset.userEmail;
            openEmailModal(userId, userEmail);
        });
    });

    // Email Form Submit
    document.getElementById('emailForm').addEventListener('submit', function(e) {
        e.preventDefault();
        
        const userId = document.getElementById('emailUserId').value;
        const subject = document.getElementById('emailSubject').value;
        const message = document.getElementById('emailMessage').value;
        
        fetch(`{{ url('/admin/users') }}/${userId}/send-email`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({ subject, message })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                iziToast.success({
                    title: 'Success',
                    message: data.message,
                    position: 'topRight'
                });
                closeEmailModal();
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
                message: 'Failed to send email',
                position: 'topRight'
            });
        });
    });

    // User Row Click - Show Details
    document.querySelectorAll('.user-row').forEach(row => {
        row.addEventListener('click', function() {
            const userId = this.dataset.userId;
            loadUserDetails(userId);
        });
    });

    // Load User Details
    function loadUserDetails(userId) {
        fetch(`{{ url('/admin/users') }}/${userId}/details`)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    displayUserDetails(data);
                    document.getElementById('userDetailsModal').classList.add('active');
                } else {
                    iziToast.error({
                        title: 'Error',
                        message: 'Failed to load user details',
                        position: 'topRight'
                    });
                }
            })
            .catch(error => {
                iziToast.error({
                    title: 'Error',
                    message: 'Failed to load user details',
                    position: 'topRight'
                });
            });
    }

    // Display User Details
    function displayUserDetails(data) {
        const user = data.user;
        const content = `
            <div style="padding: 20px 0;">
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 30px;">
                    <div>
                        <h4 style="color: #9ca3af; font-size: 14px; margin-bottom: 8px;">Username</h4>
                        <p style="font-size: 16px;">${user.username}</p>
                    </div>
                    <div>
                        <h4 style="color: #9ca3af; font-size: 14px; margin-bottom: 8px;">Email</h4>
                        <p style="font-size: 16px; color: #3b82f6;">${user.email}</p>
                    </div>
                    <div>
                        <h4 style="color: #9ca3af; font-size: 14px; margin-bottom: 8px;">Full Name</h4>
                        <p style="font-size: 16px;">${user.first_name || ''} ${user.last_name || ''}</p>
                    </div>
                    <div>
                        <h4 style="color: #9ca3af; font-size: 14px; margin-bottom: 8px;">Phone</h4>
                        <p style="font-size: 16px;">${user.phone_number || 'N/A'}</p>
                    </div>
                    <div>
                        <h4 style="color: #9ca3af; font-size: 14px; margin-bottom: 8px;">Status</h4>
                        <span class="status-badge status-${user.status.toLowerCase()}">${user.status}</span>
                    </div>
                    <div>
                        <h4 style="color: #9ca3af; font-size: 14px; margin-bottom: 8px;">User Type</h4>
                        <span class="status-badge type-${user.user_type.toLowerCase()}">${user.user_type}</span>
                    </div>
                    <div>
                        <h4 style="color: #9ca3af; font-size: 14px; margin-bottom: 8px;">Joined</h4>
                        <p style="font-size: 16px;">${user.joined}</p>
                    </div>
                    <div>
                        <h4 style="color: #9ca3af; font-size: 14px; margin-bottom: 8px;">Last Login</h4>
                        <p style="font-size: 16px;">${user.last_login}</p>
                    </div>
                    <div>
                        <h4 style="color: #9ca3af; font-size: 14px; margin-bottom: 8px;">Country</h4>
                        <p style="font-size: 16px;">${user.country || 'N/A'}</p>
                    </div>
                    <div>
                        <h4 style="color: #9ca3af; font-size: 14px; margin-bottom: 8px;">City</h4>
                        <p style="font-size: 16px;">${user.city || 'N/A'}</p>
                    </div>
                </div>

                ${data.orders.length > 0 ? `
                <div style="margin-bottom: 30px;">
                    <h4 style="font-size: 18px; margin-bottom: 16px;">Orders (${data.orders.length})</h4>
                    <div style="background: #0a0a0a; border-radius: 8px; padding: 16px;">
                        ${data.orders.map(order => `
                            <div style="display: flex; justify-content: space-between; padding: 12px 0; border-bottom: 1px solid #2a2a2a;">
                                <div>
                                    <strong>${order.order_number}</strong>
                                    <span style="color: #9ca3af; margin-left: 12px;">${order.date}</span>
                                </div>
                                <div>
                                    <span style="margin-right: 16px;">$${order.total}</span>
                                    <span class="status-badge status-${order.status.toLowerCase()}">${order.status}</span>
                                </div>
                            </div>
                        `).join('')}
                    </div>
                    <p style="margin-top: 12px; color: #9ca3af;">Total Spent: <strong style="color: #10b981;">$${data.total_spent}</strong></p>
                </div>
                ` : ''}

                ${data.domains.length > 0 ? `
                <div style="margin-bottom: 30px;">
                    <h4 style="font-size: 18px; margin-bottom: 16px;">Domains (${data.domains.length})</h4>
                    <div style="background: #0a0a0a; border-radius: 8px; padding: 16px;">
                        ${data.domains.map(domain => `
                            <div style="padding: 8px 0; border-bottom: 1px solid #2a2a2a;">
                                <strong>${domain.name}</strong> - ${domain.years} year(s) - $${domain.price}
                            </div>
                        `).join('')}
                    </div>
                </div>
                ` : ''}

                ${data.hosting_plans.length > 0 ? `
                <div>
                    <h4 style="font-size: 18px; margin-bottom: 16px;">Hosting Plans (${data.hosting_plans.length})</h4>
                    <div style="background: #0a0a0a; border-radius: 8px; padding: 16px;">
                        ${data.hosting_plans.map(plan => `
                            <div style="padding: 8px 0; border-bottom: 1px solid #2a2a2a;">
                                <strong>${plan.plan}</strong> - $${plan.price}
                            </div>
                        `).join('')}
                    </div>
                </div>
                ` : ''}
            </div>
        `;
        document.getElementById('userDetailsContent').innerHTML = content;
    }

    // Close User Details Modal
    function closeUserDetailsModal() {
        document.getElementById('userDetailsModal').classList.remove('active');
    }

    // Delete Modal Functions
    let currentDeleteUserId = null;
    let currentDeleteUsername = null;

    function openDeleteModal(userId, username) {
        currentDeleteUserId = userId;
        currentDeleteUsername = username;
        const confirmText = `DELETE+${username}`;
        
        document.getElementById('deleteUsername').textContent = username;
        document.getElementById('deleteConfirmText').textContent = confirmText;
        document.getElementById('deleteConfirmInput').value = '';
        document.getElementById('confirmDeleteBtn').disabled = true;
        document.getElementById('deleteModal').classList.add('active');
    }

    function closeDeleteModal() {
        document.getElementById('deleteModal').classList.remove('active');
        currentDeleteUserId = null;
        currentDeleteUsername = null;
    }

    // Delete Confirmation Input
    document.getElementById('deleteConfirmInput').addEventListener('input', function() {
        const confirmText = `DELETE+${currentDeleteUsername}`;
        const inputValue = this.value;
        const deleteBtn = document.getElementById('confirmDeleteBtn');
        
        if (inputValue === confirmText) {
            deleteBtn.disabled = false;
            deleteBtn.style.opacity = '1';
            deleteBtn.style.cursor = 'pointer';
        } else {
            deleteBtn.disabled = true;
            deleteBtn.style.opacity = '0.5';
            deleteBtn.style.cursor = 'not-allowed';
        }
    });

    // Confirm Delete Button
    document.getElementById('confirmDeleteBtn').addEventListener('click', function() {
        if (!this.disabled && currentDeleteUserId) {
            deleteUser(currentDeleteUserId);
        }
    });


    // Delete User Function
    function deleteUser(userId) {
        fetch(`{{ url('/admin/users') }}/${userId}/suspend`, {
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
                closeDeleteModal();
                
                // Remove the row from table
                const row = document.querySelector(`tr[data-user-id="${userId}"]`);
                row.remove();
                
                // Update statistics
                updateStats();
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
                message: 'Failed to delete user',
                position: 'topRight'
            });
        });
    }

    // Update Statistics
    function updateStats() {
        // Count remaining rows
        const totalUsers = document.querySelectorAll('#usersTableBody tr').length;
        
        // Update total users stat
        const totalStat = document.querySelector('.user-stats .user-stat-card:nth-child(1) h3');
        if (totalStat) totalStat.textContent = totalUsers;
        
        // Increment suspended count
        const suspendedStat = document.querySelector('.user-stats .user-stat-card:nth-child(4) h3');
        if (suspendedStat) {
            const currentSuspended = parseInt(suspendedStat.textContent);
            suspendedStat.textContent = currentSuspended + 1;
        }
    }

    // Suspend User - Open Delete Modal
    document.querySelectorAll('.btn-suspend').forEach(btn => {
        btn.addEventListener('click', function() {
            const userId = this.dataset.userId;
            const username = this.dataset.username;
            openDeleteModal(userId, username);
        });
    });

    // Close modals on outside click
    document.getElementById('userDetailsModal').addEventListener('click', function(e) {
        if (e.target === this) {
            closeUserDetailsModal();
        }
    });

    document.getElementById('emailModal').addEventListener('click', function(e) {
        if (e.target === this) {
            closeEmailModal();
        }
    });

    document.getElementById('deleteModal').addEventListener('click', function(e) {
        if (e.target === this) {
            closeDeleteModal();
        }
    });
</script>
@endsection
