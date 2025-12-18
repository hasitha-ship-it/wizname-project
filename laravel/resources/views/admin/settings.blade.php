@extends('layouts.admin')

@section('title', 'Settings')
@section('page-title', 'Setting')

@section('content')
<style>
    .settings-header {
        margin-bottom: 24px;
    }
    
    .settings-header h2 {
        font-size: 28px;
        font-weight: 700;
        margin-bottom: 8px;
    }
    
    .settings-header p {
        color: #9ca3af;
        font-size: 15px;
    }
    
    /* Tabs */
    .settings-tabs {
        display: flex;
        gap: 8px;
        margin-bottom: 32px;
        border-bottom: 1px solid #2a2a2a;
        padding-bottom: 0;
    }
    
    .tab-btn {
        padding: 12px 24px;
        background: transparent;
        border: none;
        color: #9ca3af;
        font-size: 15px;
        font-weight: 600;
        cursor: pointer;
        border-bottom: 2px solid transparent;
        transition: all 0.2s;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    
    .tab-btn:hover {
        color: #ffffff;
    }
    
    .tab-btn.active {
        color: #ffa41f;
        border-bottom-color: #ffa41f;
    }
    
    .tab-content {
        display: none;
    }
    
    .tab-content.active {
        display: block;
    }
    
    /* Admin Users Section */
    .admin-section {
        background: #1e1e1e;
        border: 1px solid #2a2a2a;
        border-radius: 12px;
        padding: 24px;
    }
    
    .admin-header {
        display: flex;
        justify-content: space-between;
        align-items: start;
        margin-bottom: 24px;
    }
    
    .admin-header h3 {
        font-size: 18px;
        font-weight: 700;
        margin-bottom: 4px;
    }
    
    .admin-header p {
        color: #9ca3af;
        font-size: 14px;
    }
    
    .add-user-btn {
        background: #ffa41f;
        color: #003155;
        border: none;
        padding: 10px 20px;
        border-radius: 8px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.2s;
        font-size: 14px;
    }
    
    .add-user-btn:hover {
        background: #ff9500;
    }
    
    .search-box-admin {
        position: relative;
        margin-bottom: 20px;
        max-width: 300px;
    }
    
    .search-box-admin input {
        background: #0a0a0a;
        border: 1px solid #2a2a2a;
        border-radius: 8px;
        padding: 10px 16px;
        color: #ffffff;
        width: 100%;
        font-size: 14px;
    }
    
    .search-box-admin input:focus {
        outline: none;
        border-color: #ffa41f;
    }
    
    .admin-table {
        width:100%;
        border-collapse: collapse;
    }
    
    .admin-table thead {
        background: #0a0a0a;
    }
    
    .admin-table th {
        padding: 16px;
        text-align: left;
        color: #9ca3af;
        font-weight: 600;
        font-size: 13px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    
    .admin-table tbody tr {
        border-bottom: 1px solid #2a2a2a;
        transition: background 0.2s;
    }
    
    .admin-table tbody tr:hover {
        background: #222222;
    }
    
    .admin-table td {
        padding: 16px;
        color: #ffffff;
        font-size: 14px;
    }
    
    .admin-name {
        font-weight: 600;
    }
    
    .admin-email {
        color: #3b82f6;
        text-decoration: none;
    }
    
    .role-badge {
        padding: 4px 10px;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 600;
    }
    
    .role-super {
        background: rgba(255, 164, 31, 0.1);
        color: #ffa41f;
    }
    
    .role-billing {
        background: rgba(251, 191, 36, 0.1);
        color: #fbbf24;
    }
    
    .role-support {
        background: rgba(59, 130, 246, 0.1);
        color: #3b82f6;
    }
    
    .role-technical {
        background: rgba(16, 185, 129, 0.1);
        color: #10b981;
    }
    
    .status-active {
        color: #10b981;
    }
    
    .status-inactive {
        color: #9ca3af;
    }
    
    /* General Settings */
    .general-section {
        background: #1e1e1e;
        border: 1px solid #2a2a2a;
        border-radius: 12px;
        padding: 24px;
    }
    
    .form-section {
        margin-bottom: 32px;
    }
    
    .form-section h3 {
        font-size: 18px;
        font-weight: 700;
        margin-bottom: 4px;
    }
    
    .form-section p {
        color: #9ca3af;
        font-size: 14px;
        margin-bottom: 20px;
    }
    
    .form-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
    }
    
    .form-group {
        margin-bottom: 20px;
    }
    
    .form-label {
        display: block;
        color: #ffffff;
        font-weight: 600;
        margin-bottom: 8px;
        font-size: 14px;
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
        border-color: #ffa41f;
    }
    
    .save-btn {
        background: #ffa41f;
        color: #003155;
        border: none;
        padding: 12px 32px;
        border-radius: 8px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.2s;
        font-size: 14px;
        float: right;
    }
    
    .save-btn:hover {
        background: #ff9500;
    }
    
    /* Notifications Settings */
    .notifications-section {
        background: #1e1e1e;
        border: 1px solid #2a2a2a;
        border-radius: 12px;
        padding: 24px;
    }
    
    .notification-item {
        border-bottom: 1px solid #2a2a2a;
        padding: 20px 0;
    }
    
    .notification-item:last-child {
        border-bottom: none;
    }
    
    .notification-item h4 {
        font-size: 16px;
        font-weight: 700;
        margin-bottom: 4px;
    }
    
    .notification-item p {
        color: #9ca3af;
        font-size: 14px;
    }
    
    @media (max-width: 768px) {
        .form-grid {
            grid-template-columns: 1fr;
        }
        
        .admin-table {
            min-width: 800px;
        }
        
        .admin-section {
            overflow-x: auto;
        }
    }
    /* Toast Notification Styles */
    .toast-container {
        position: fixed;
        top: 20px;
        right: 20px;
        z-index: 9999;
        display: flex;
        flex-direction: column;
        gap: 12px;
    }
    
    .toast {
        background: #1e1e1e;
        border: 1px solid #2a2a2a;
        border-radius: 12px;
        padding: 16px 20px;
        min-width: 300px;
        max-width: 400px;
        box-shadow: 0 8px 32px rgba(0, 0, 0, 0.5);
        display: flex;
        align-items: center;
        gap: 12px;
        animation: slideInRight 0.3s ease-out;
        position: relative;
        overflow: hidden;
    }
    
    .toast::before {
        content: '';
        position: absolute;
        left: 0;
        top: 0;
        height: 100%;
        width: 4px;
    }
    
    .toast.success::before {
        background: #10b981;
    }
    
    .toast.error::before {
        background: #ef4444;
    }
    
    .toast.info::before {
        background: #3b82f6;
    }
    
    .toast.warning::before {
        background: #fbbf24;
    }
    
    .toast-icon {
        font-size: 20px;
        flex-shrink: 0;
    }
    
    .toast.success .toast-icon {
        color: #10b981;
    }
    
    .toast.error .toast-icon {
        color: #ef4444;
    }
    
    .toast.info .toast-icon {
        color: #3b82f6;
    }
    
    .toast.warning .toast-icon {
        color: #fbbf24;
    }
    
    .toast-content {
        flex: 1;
        color: #ffffff;
        font-size: 14px;
        line-height: 1.5;
    }
    
    .toast-close {
        background: none;
        border: none;
        color: #9ca3af;
        font-size: 18px;
        cursor: pointer;
        padding: 0;
        width: 20px;
        height: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    
    .toast-close:hover {
        color: #ffffff;
    }
    
    @keyframes slideInRight {
        from {
            transform: translateX(400px);
            opacity: 0;
        }
        to {
            transform: translateX(0);
            opacity: 1;
        }
    }
    
    @keyframes slideOutRight {
        from {
            transform: translateX(0);
            opacity: 1;
        }
        to {
            transform: translateX(400px);
            opacity: 0;
        }
    }
    
    .toast.hiding {
        animation: slideOutRight 0.3s ease-out forwards;
    }
</style>

<!-- Toast Container -->
<div class="toast-container" id="toastContainer"></div>

<!-- Settings Header -->
<div class="settings-header">
    <h2>Setting</h2>
    <p>Settings & Administration Manage your admin panel settings and user access.</p>
</div>

<!-- Settings Tabs -->
<div class="settings-tabs">
    <button class="tab-btn active" onclick="switchTab('admin-users')">
        <i class="fa-solid fa-user-shield"></i>
        Admin Users
    </button>
    <button class="tab-btn" onclick="switchTab('general')">
        <i class="fa-solid fa-building"></i>
        General
    </button>
    <button class="tab-btn" onclick="switchTab('notifications')">
        <i class="fa-solid fa-bell"></i>
        Notifications
    </button>
</div>

<!-- Admin Users Tab -->
<div id="admin-users" class="tab-content active">
    <div class="admin-section">
        <div class="admin-header">
            <div>
                <h3>Admin Users Manage admin accounts</h3>
                <p>and their access levels.</p>
            </div>
            @if(auth()->user()->isSuperAdmin())
            <button class="add-user-btn" onclick="openAddUserModal()">Add Admin</button>
            @endif
        </div>
        
        <div class="search-box-admin">
            <input type="text" placeholder="Search users" id="searchUsers">
        </div>
        
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Last</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody id="adminUsersTableBody">
                @forelse($adminUsers as $admin)
                <tr>
                    <td class="admin-name">{{ $admin->first_name }} {{ $admin->last_name }}</td>
                    <td>
                        <a href="mailto:{{ $admin->email }}" class="admin-email">{{ $admin->email }}</a>
                    </td>
                    <td>
                        <span class="role-badge role-super">{{ $admin->is_super_admin ? 'Super Admin' : 'Admin' }}</span>
                    </td>
                    <td style="color: #9ca3af;">{{ $admin->updated_at->diffForHumans() }}</td>
                    <td>
                        @if($admin->is_active)
                            <span class="status-active">
                                <i class="fa-solid fa-circle" style="font-size: 8px;"></i> Active
                            </span>
                        @else
                            <span class="status-inactive">
                                <i class="fa-solid fa-circle" style="font-size: 8px;"></i> Inactive
                            </span>
                        @endif
                    </td>
                    <td>
                        <div class="dropdown-container">
                            <button class="actions-btn" onclick="toggleDropdown(event, {{ $admin->id }})" style="background: none; border: none; color: #9ca3af; cursor: pointer; font-size: 18px;">
                                <i class="fa-solid fa-ellipsis-vertical"></i>
                            </button>
                            <div class="dropdown-menu" id="dropdown-{{ $admin->id }}">
                                <a href="#" onclick="openEditModal({{ $admin->id }}, '{{ $admin->name }}', '{{ $admin->email }}'); return false;">
                                    <i class="fa-solid fa-edit"></i> Edit
                                </a>
                                <a href="#" onclick="deleteAdmin({{ $admin->id }}); return false;" class="delete-option">
                                    <i class="fa-solid fa-trash"></i> Remove
                                </a>
                            </div>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" style="text-align: center; color: #9ca3af; padding: 32px;">
                        No admin users found. Create one using: php artisan create:admin
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- General Tab -->
<div id="general" class="tab-content">
    <div class="general-section">
        <div class="form-section">
            <h3>Company</h3>
            <p>Update your company details and branding.</p>
            
            <div class="form-grid">
                <div class="form-group">
                    <label class="form-label">Company</label>
                    <input type="text" class="form-input" value="HostAdmin Inc." placeholder="Company name">
                </div>
                <div class="form-group">
                    <label class="form-label">Support</label>
                    <input type="email" class="form-input" value="" placeholder="Support email">
                </div>
            </div>
            
            <div class="form-grid">
                <div class="form-group">
                    <label class="form-label">Billing</label>
                    <input type="email" class="form-input" value="billing@hostadmin.com" placeholder="Billing email">
                </div>
                <div class="form-group">
                    <label class="form-label">Phone</label>
                    <input type="tel" class="form-input" value="+1( 555) 123-4567" placeholder="Phone number">
                </div>
            </div>
            
            <div class="form-group">
                <label class="form-label">Address</label>
                <input type="text" class="form-input" value="" placeholder="Company address">
            </div>
        </div>
        
        <button class="save-btn">Save Changes</button>
    </div>
</div>

<!-- Notifications Tab -->
<div id="notifications" class="tab-content">
    <div class="notifications-section">
        <div class="notification-item">
            <h4>Email</h4>
            <p>Configure which notifications you receive.</p>
        </div>
        
        <div class="notification-item">
            <h4>New</h4>
            <p>Get notified when a new order is placed.</p>
        </div>
        
        <div class="notification-item">
            <h4>New Support Tickets Get notified</h4>
            <p>when a new ticket is opened.</p>
        </div>
        
        <div class="notification-item">
            <h4>Expiring Domains Get notified</h4>
            <p>about domains expiring soon.</p>
        </div>
        
        <div class="notification-item">
            <h4>Failed Payments Get</h4>
            <p>notified when a payment</p>
        </div>
        
        <div class="notification-item">
            <h4>Server</h4>
            <p>Get notified about server issues.</p>
        </div>
    </div>
</div>

<!-- Add User Modal -->
<div id="addUserModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Add Admin User</h3>
            <button class="modal-close" onclick="closeAddUserModal()">&times;</button>
        </div>
        <form id="addUserForm">
            @csrf
            <div class="modal-body">
                <div class="form-group">
                    <label class="form-label">Admin Name *</label>
                    <input type="text" class="form-input" id="admin_name" name="username" placeholder="Enter full name" required>
                    <span class="error-message" id="error_username"></span>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Admin Email *</label>
                    <input type="email" class="form-input" id="admin_email" name="email" placeholder="Enter email address" required>
                    <span class="error-message" id="error_email"></span>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Admin Password *</label>
                    <input type="password" class="form-input" id="admin_password" name="password" placeholder="Minimum 8 characters" required>
                    <span class="error-message" id="error_password"></span>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-cancel" onclick="closeAddUserModal()">Cancel</button>
                <button type="submit" class="btn-submit">Create Admin</button>
            </div>
        </form>
    </div>
</div>

<!-- Edit User Modal -->
<div id="editUserModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Edit Admin User</h3>
            <button class="modal-close" onclick="closeEditModal()">&times;</button>
        </div>
        <form id="editUserForm">
            @csrf
            <input type="hidden" id="edit_user_id" name="user_id">
            <div class="modal-body">
                <div class="form-group">
                    <label class="form-label">Admin Name *</label>
                    <input type="text" class="form-input" id="edit_name" name="name" placeholder="Enter full name" required>
                    <span class="error-message" id="edit_error_name"></span>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Email (cannot be changed)</label>
                    <input type="email" class="form-input" id="edit_email" disabled style="opacity: 0.6; cursor: not-allowed;">
                </div>
                
                <div class="form-group">
                    <label class="form-label">New Password (leave empty to keep current)</label>
                    <input type="password" class="form-input" id="edit_password" name="password" placeholder="Minimum 8 characters">
                    <span class="error-message" id="edit_error_password"></span>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-cancel" onclick="closeEditModal()">Cancel</button>
                <button type="submit" class="btn-submit">Update Admin</button>
            </div>
        </form>
    </div>
</div>

<style>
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
        animation: fadeIn 0.3s;
    }
    
    @keyframes fadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }
    
    .modal-content {
        background: #1e1e1e;
        border: 1px solid #2a2a2a;
        border-radius: 12px;
        margin: 5% auto;
        max-width: 500px;
        animation: slideDown 0.3s;
    }
    
    @keyframes slideDown {
        from {
            transform: translateY(-50px);
            opacity: 0;
        }
        to {
            transform: translateY(0);
            opacity: 1;
        }
    }
    
    .modal-header {
        padding: 24px;
        border-bottom: 1px solid #2a2a2a;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    
    .modal-header h3 {
        font-size: 20px;
        font-weight: 700;
        margin: 0;
    }
    
    .modal-close {
        background: none;
        border: none;
        color: #9ca3af;
        font-size: 28px;
        cursor: pointer;
        line-height: 1;
        padding: 0;
        width: 30px;
        height: 30px;
    }
    
    .modal-close:hover {
        color: #ffffff;
    }
    
    .modal-body {
        padding: 24px;
    }
    
    .modal-footer {
        padding: 20px 24px;
        border-top: 1px solid #2a2a2a;
        display: flex;
        justify-content: flex-end;
        gap: 12px;
    }
    
    .btn-cancel {
        background: transparent;
        border: 1px solid #2a2a2a;
        color: #9ca3af;
        padding: 10px 20px;
        border-radius: 8px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.2s;
    }
    
    .btn-cancel:hover {
        background: #2a2a2a;
        color: #ffffff;
    }
    
    .btn-submit {
        background: #ffa41f;
        color: #003155;
        border: none;
        padding: 10px 24px;
        border-radius: 8px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.2s;
    }
    
    .btn-submit:hover {
        background: #ff9500;
    }
    
    .btn-submit:disabled {
        opacity: 0.5;
        cursor: not-allowed;
    }
    
    .error-message {
        color: #ef4444;
        font-size: 13px;
        display: block;
        margin-top: 4px;
    }
    
    .success-message {
        background: rgba(16, 185, 129, 0.1);
        border: 1px solid #10b981;
        color: #10b981;
        padding: 12px 16px;
        border-radius: 8px;
        margin-bottom: 16px;
    }
    
    /* Dropdown Menu */
    .dropdown-container {
        position: relative;
    }
    
    .dropdown-menu {
        display: none;
        position: absolute;
        right: 0;
        top: 100%;
        background: #1e1e1e;
        border: 1px solid #2a2a2a;
        border-radius: 8px;
        min-width: 150px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.5);
        z-index: 100;
    }
    
    .dropdown-menu.show {
        display: block;
    }
    
    .dropdown-menu a {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 12px 16px;
        color: #ffffff;
        text-decoration: none;
        transition: background 0.2s;
        font-size: 14px;
    }
    
    .dropdown-menu a:hover {
        background: #2a2a2a;
    }
    
    .dropdown-menu a:first-child {
        border-radius: 8px 8px 0 0;
    }
    
    .dropdown-menu a:last-child {
        border-radius: 0 0 8px 8px;
    }
    
    .dropdown-menu a.delete-option {
        color: #ef4444;
        border-top: 1px solid #2a2a2a;
    }
    
    .dropdown-menu a.delete-option:hover {
        background: rgba(239, 68, 68, 0.1);
    }
</style>

<script>
    // Dropdown functionality
    function toggleDropdown(event, userId) {
        event.stopPropagation();
        
        // Close all other dropdowns
        document.querySelectorAll('.dropdown-menu').forEach(menu => {
            if (menu.id !== 'dropdown-' + userId) {
                menu.classList.remove('show');
            }
        });
        
        // Toggle current dropdown
        const dropdown = document.getElementById('dropdown-' + userId);
        dropdown.classList.toggle('show');
    }
    
    // Close dropdowns when clicking outside
    document.addEventListener('click', function(event) {
        if (!event.target.closest('.dropdown-container')) {
            document.querySelectorAll('.dropdown-menu').forEach(menu => {
                menu.classList.remove('show');
            });
        }
    });
    
    // Edit Modal Functions
    function openEditModal(userId, name, email) {
        document.getElementById('editUserModal').style.display = 'block';
        document.getElementById('edit_user_id').value = userId;
        document.getElementById('edit_name').value = name;
        document.getElementById('edit_email').value = email;
        document.getElementById('edit_password').value = '';
        
        // Clear errors
        document.querySelectorAll('.error-message').forEach(el => el.textContent = '');
        
        // Close dropdown
        document.querySelectorAll('.dropdown-menu').forEach(menu => menu.classList.remove('show'));
    }
    
    function closeEditModal() {
        document.getElementById('editUserModal').style.display = 'none';
    }
    
    // Handle edit form submission
    document.getElementById('editUserForm').addEventListener('submit', async function(e) {
        e.preventDefault();
        
        // Clear previous errors
        document.querySelectorAll('.error-message').forEach(el => el.textContent = '');
        
        const submitBtn = this.querySelector('.btn-submit');
        submitBtn.disabled = true;
        submitBtn.textContent = 'Updating...';
        
        const userId = document.getElementById('edit_user_id').value;
        const formData = new FormData(this);
        
        try {
            const response = await fetch(`/admin/admin-users/${userId}`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value,
                    'Accept': 'application/json',
                    'X-HTTP-Method-Override': 'PUT'
                },
                body: formData
            });
            
            const data = await response.json();
            
            if (response.ok && data.success) {
                // Find and update the row in the table
                const rows = document.querySelectorAll('#adminUsersTableBody tr');
                rows.forEach(row => {
                    const actionsBtn = row.querySelector(`[onclick*="toggleDropdown(event, ${userId})"]`);
                    if (actionsBtn) {
                        row.querySelector('.admin-name').textContent = data.user.first_name + ' ' + data.user.last_name;
                        row.querySelector('td[style*="color: #9ca3af"]').textContent = data.user.last_active;
                    }
                });
                
                closeEditModal();
                showToast('Admin user updated successfully!', 'success');
                
            } else {
                if (data.errors) {
                    for (let field in data.errors) {
                        const errorElement = document.getElementById('edit_error_' + field);
                        if (errorElement) {
                            errorElement.textContent = data.errors[field][0];
                        }
                    }
                }
            }
        } catch (error) {
            showToast('An error occurred. Please try again.', 'error');
            console.error('Error:', error);
        } finally {
            submitBtn.disabled = false;
            submitBtn.textContent = 'Update Admin';
        }
    });
    
    // Delete Admin Function
    async function deleteAdmin(userId) {
        if (!confirm('Are you sure you want to delete this admin user? This action cannot be undone.')) {
            return;
        }
        
        // Close dropdown
        document.querySelectorAll('.dropdown-menu').forEach(menu => menu.classList.remove('show'));
        
        try {
            const response = await fetch(`/admin/admin-users/${userId}`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value,
                    'Accept': 'application/json',
                    'X-HTTP-Method-Override': 'DELETE'
                }
            });
            
            const data = await response.json();
            
            if (response.ok && data.success) {
                // Remove the row from table
                const rows = document.querySelectorAll('#adminUsersTableBody tr');
                rows.forEach(row => {
                    const actionsBtn = row.querySelector(`[onclick*="toggleDropdown(event, ${userId})"]`);
                    if (actionsBtn) {
                        row.remove();
                    }
                });
                
                // Check if table is empty
                const tbody = document.getElementById('adminUsersTableBody');
                if (tbody.children.length === 0) {
                    tbody.innerHTML = `
                        <tr>
                            <td colspan="6" style="text-align: center; color: #9ca3af; padding: 32px;">
                                No admin users found. Create one using php artisan create:admin
                            </td>
                        </tr>
                    `;
                }
                
                showToast('Admin user deleted successfully!', 'success');
                
            } else {
                showToast(data.message || 'Failed to delete admin user.', 'error');
            }
        } catch (error) {
            showToast('An error occurred. Please try again.', 'error');
            console.error('Error:', error);
        }
    }
    
    // Add User Modal Functions
    function openAddUserModal() {
        document.getElementById('addUserModal').style.display = 'block';
        // Clear form and errors
        document.getElementById('addUserForm').reset();
        document.querySelectorAll('.error-message').forEach(el => el.textContent = '');
    }
    
    function closeAddUserModal() {
        document.getElementById('addUserModal').style.display = 'none';
    }
    
    // Close modal when clicking outside
    window.onclick = function(event) {
        const modal = document.getElementById('addUserModal');
        if (event.target == modal) {
            closeAddUserModal();
        }
    }
    
    // Handle form submission
    document.getElementById('addUserForm').addEventListener('submit', async function(e) {
        e.preventDefault();
        
        // Clear previous errors
        document.querySelectorAll('.error-message').forEach(el => el.textContent = '');
        
        const submitBtn = this.querySelector('.btn-submit');
        submitBtn.disabled = true;
        submitBtn.textContent = 'Creating...';
        
        const formData = new FormData(this);
        
        try {
            const response = await fetch('{{ route("admin.users.create") }}', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value,
                    'Accept': 'application/json',
                },
                body: formData
            });
            
            const data = await response.json();
            
            if (response.ok && data.success) {
                // Add new row to table
                const tbody = document.getElementById('adminUsersTableBody');
                
                // Remove "no users" message if it exists
                const noUsersRow = tbody.querySelector('td[colspan="6"]');
                if (noUsersRow) {
                    noUsersRow.parentElement.remove();
                }
                
                const newRow = `
                    <tr>
                        <td class="admin-name">${data.user.first_name} ${data.user.last_name}</td>
                        <td>
                            <a href="mailto:${data.user.email}" class="admin-email">${data.user.email}</a>
                        </td>
                        <td>
                            <span class="role-badge role-super">Admin</span>
                        </td>
                        <td style="color: #9ca3af;">${data.user.last_active}</td>
                        <td>
                            <span class="${data.user.is_active ? 'status-active' : 'status-inactive'}">
                                <i class="fa-solid fa-circle" style="font-size: 8px;"></i> ${data.user.is_active ? 'Active' : 'Inactive'}
                            </span>
                        </td>
                        <td>
                            <button class="actions-btn" style="background: none; border: none; color: #9ca3af; cursor: pointer; font-size: 18px;">
                                <i class="fa-solid fa-ellipsis-vertical"></i>
                            </button>
                        </td>
                    </tr>
                `;
                
                tbody.insertAdjacentHTML('beforeend', newRow);
                
                // Reset button state first
                submitBtn.disabled = false;
                submitBtn.textContent = 'Create Admin';
                
                // Then close modal and show success
                closeAddUserModal();
                showToast(data.message, 'success');
                
                // Reset form
                document.getElementById('addUserForm').reset();
                
            } else {
                // Handle validation errors or permission errors
                if (data.errors) {
                    for (let field in data.errors) {
                        const errorElement = document.getElementById('error_' + field);
                        if (errorElement) {
                            errorElement.textContent = data.errors[field][0];
                        }
                    }
                } else if (data.message) {
                    // Show permission error
                    showToast(data.message, 'error');
                }
                
                // Reset button state
                submitBtn.disabled = false;
                submitBtn.textContent = 'Create Admin';
            }
        } catch (error) {
            showToast('An error occurred. Please try again.', 'error');
            console.error('Error:', error);
            
            // Reset button state
            submitBtn.disabled = false;
            submitBtn.textContent = 'Create Admin';
        }
    });
    
    function switchTab(tabName) {
        // Hide all tab contents
        document.querySelectorAll('.tab-content').forEach(tab => {
            tab.classList.remove('active');
        });
        
        // Remove active class from all buttons
        document.querySelectorAll('.tab-btn').forEach(btn => {
            btn.classList.remove('active');
        });
        
        // Show selected tab
        document.getElementById(tabName).classList.add('active');
        
        // Add active class to clicked button
        event.currentTarget.classList.add('active');
    }
    
    // Search functionality for admin users
    document.getElementById('searchUsers').addEventListener('keyup', function() {
        const searchValue = this.value.toLowerCase();
        const rows = document.querySelectorAll('#adminUsersTableBody tr');
        
        rows.forEach(row => {
            const name = row.querySelector('.admin-name')?.textContent.toLowerCase() || '';
            const email = row.querySelector('.admin-email')?.textContent.toLowerCase() || '';
            if (name.includes(searchValue) || email.includes(searchValue)) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    });
    
    // Toast Notification Function
    function showToast(message, type = 'info') {
        const container = document.getElementById('toastContainer');
        const toast = document.createElement('div');
        toast.className = `toast ${type}`;
        
        // Icon based on type
        let icon = 'fa-circle-info';
        if (type === 'success') icon = 'fa-circle-check';
        else if (type === 'error') icon = 'fa-circle-exclamation';
        else if (type === 'warning') icon = 'fa-triangle-exclamation';
        
        toast.innerHTML = `
            <i class="fa-solid ${icon} toast-icon"></i>
            <div class="toast-content">${message}</div>
            <button class="toast-close" onclick="removeToast(this.parentElement)">
                <i class="fa-solid fa-xmark"></i>
            </button>
        `;
        
        container.appendChild(toast);
        
        // Auto remove after 5 seconds
        setTimeout(() => {
            removeToast(toast);
        }, 5000);
    }
    
    function removeToast(toast) {
        if (!toast) return;
        toast.classList.add('hiding');
        setTimeout(() => {
            toast.remove();
        }, 300);
    }
</script>
@endsection
