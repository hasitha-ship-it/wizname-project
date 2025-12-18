<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') - WizName</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <style>
        /* Reset & Base */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Inter', sans-serif;
            background: #0a0a0a;
            color: #ffffff;
            min-height: 100vh;
        }
        
        /* Layout */
        .user-container {
            display: flex;
            min-height: 100vh;
        }
        
        /* Sidebar */
        .sidebar {
            width: 250px;
            background: #1a1a1a;
            border-right: 1px solid #2a2a2a;
            position: fixed;
            height: 100vh;
            overflow-y: auto;
            z-index: 1000;
            transition: transform 0.3s ease;
        }
        
        .sidebar-header {
            padding: 24px 20px;
            border-bottom: 1px solid #2a2a2a;
            display: flex;
            align-items: center;
            gap: 12px;
        }
        
        .logo-icon {
            width: 40px;
            height: 40px;
            background: #ffa41f;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            color: #003155;
        }
        
        .logo-text {
            font-size: 20px;
            font-weight: 700;
            color: #ffffff;
        }
        
        .sidebar-nav {
            padding: 20px 0;
        }
        
        .nav-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 20px;
            color: #9ca3af;
            text-decoration: none;
            transition: all 0.2s;
            border-left: 3px solid transparent;
        }
        
        .nav-item:hover {
            background: #222222;
            color: #ffffff;
        }
        
        .nav-item.active {
            background: rgba(255, 164, 31, 0.1);
            color: #ffa41f;
            border-left-color: #ffa41f;
        }
        
        .nav-item i {
            width: 20px;
            text-align: center;
        }
        
        .sidebar-footer {
            position: absolute;
            bottom: 0;
            width: 100%;
            padding: 20px;
            border-top: 1px solid #2a2a2a;
            background: #1a1a1a;
        }
        
        .help-card {
            background: #0a0a0a;
            border: 1px solid #2a2a2a;
            border-radius: 8px;
            padding: 16px;
            margin-bottom: 16px;
        }
        
        .help-title {
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 8px;
        }
        
        .help-text {
            font-size: 12px;
            color: #9ca3af;
            margin-bottom: 12px;
        }
        
        .help-btn {
            background: #ffa41f;
            color: #003155;
            border: none;
            padding: 8px 16px;
            border-radius: 6px;
            font-weight: 600;
            cursor: pointer;
            width: 100%;
            font-size: 13px;
            transition: all 0.2s;
        }
        
        .help-btn:hover {
            background: #ff9500;
        }
        
        /* Main Content */
        .main-content {
            margin-left: 250px;
            flex: 1;
            width: calc(100% - 250px);
        }
        
        /* Top Bar */
        .topbar {
            background: #1a1a1a;
            border-bottom: 1px solid #2a2a2a;
            padding: 16px 32px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 100;
        }
        
        .page-title {
            font-size: 24px;
            font-weight: 700;
        }
        
        .topbar-right {
            display: flex;
            align-items: center;
            gap: 20px;
        }
        
        .search-box {
            position: relative;
        }
        
        .search-box input {
            background: #0a0a0a;
            border: 1px solid #2a2a2a;
            border-radius: 8px;
            padding: 8px 16px 8px 40px;
            color: #ffffff;
            width: 300px;
            font-size: 14px;
        }
        
        .search-box input:focus {
            outline: none;
            border-color: #ffa41f;
        }
        
        .search-box i {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: #9ca3af;
        }
        
        .notification-icon,
        .user-menu-icon {
            position: relative;
            color: #9ca3af;
            font-size: 20px;
            cursor: pointer;
            transition: color 0.2s;
        }
        
        .notification-icon:hover,
        .user-menu-icon:hover {
            color: #ffffff;
        }
        
        .notification-badge {
            position: absolute;
            top: -4px;
            right: -4px;
            background: #ef4444;
            color: white;
            border-radius: 50%;
            width: 16px;
            height: 16px;
            font-size: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
        }
        
        /* Content Area */
        .content {
            padding: 32px;
        }
        
        /* Mobile Menu Toggle */
        .mobile-menu-toggle {
            display: none;
            background: none;
            border: none;
            color: #ffffff;
            font-size: 24px;
            cursor: pointer;
            padding: 8px;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
            }
            
            .sidebar.active {
                transform: translateX(0);
            }
            
            .main-content {
                margin-left: 0;
                width: 100%;
            }
            
            .mobile-menu-toggle {
                display: block;
            }
            
            .search-box input {
                width: 200px;
            }
            
            .topbar {
                padding: 16px 20px;
            }
            
            .content {
                padding: 20px;
            }
        }
        
        @media (max-width: 480px) {
            .search-box {
                display: none;
            }
        }
    </style>
</head>
<body>
    <div class="user-container">
        <!-- Sidebar -->
        <aside class="sidebar" id="sidebar">
            <div class="sidebar-header">
                <div class="logo-icon">
                    <i class="fa-solid fa-cube"></i>
                </div>
                <div class="logo-text">Wizname</div>
            </div>
            
            <nav class="sidebar-nav">
                <a href="{{ route('user.dashboard') }}" class="nav-item {{ request()->routeIs('user.dashboard') ? 'active' : '' }}">
                    <i class="fa-solid fa-grip"></i>
                    <span>Overview</span>
                </a>
                <a href="{{ route('user.domains') }}" class="nav-item {{ request()->routeIs('user.domains') ? 'active' : '' }}">
                    <i class="fa-solid fa-globe"></i>
                    <span>My Domain</span>
                </a>
                <a href="{{ route('user.hosting') }}" class="nav-item {{ request()->routeIs('user.hosting') ? 'active' : '' }}">
                    <i class="fa-solid fa-server"></i>
                    <span>Hosting</span>
                </a>
                <a href="{{ route('user.invoices') }}" class="nav-item {{ request()->routeIs('user.invoices') ? 'active' : '' }}">
                    <i class="fa-solid fa-file-invoice"></i>
                    <span>Invoices</span>
                </a>
                <a href="{{ route('user.offers') }}" class="nav-item {{ request()->routeIs('user.offers') ? 'active' : '' }}">
                    <i class="fa-solid fa-tag"></i>
                    <span>Offers</span>
                </a>
                <a href="{{ route('user.billing') }}" class="nav-item {{ request()->routeIs('user.billing') ? 'active' : '' }}">
                    <i class="fa-solid fa-credit-card"></i>
                    <span>Billing</span>
                </a>
                <a href="{{ route('user.notifications') }}" class="nav-item {{ request()->routeIs('user.notifications') ? 'active' : '' }}">
                    <i class="fa-solid fa-bell"></i>
                    <span>Notifications</span>
                </a>
                <a href="{{ route('user.settings') }}" class="nav-item {{ request()->routeIs('user.settings') ? 'active' : '' }}">
                    <i class="fa-solid fa-cog"></i>
                    <span>Setting</span>
                </a>
                <a href="{{ route('user.help') }}" class="nav-item {{ request()->routeIs('user.help') ? 'active' : '' }}">
                    <i class="fa-solid fa-question-circle"></i>
                    <span>Help</span>
                </a>
            </nav>
            
            <div class="sidebar-footer">
                <div style="background: #0a0a0a; border: 1px solid #2a2a2a; border-radius: 8px; padding: 16px; margin-bottom: 12px;">
                    <div style="display: flex; align-items: center; gap: 12px;">
                        <div style="width: 40px; height: 40px; background: rgba(255, 164, 31, 0.1); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: #ffa41f;">
                            <i class="fa-solid fa-user"></i>
                        </div>
                        <div style="flex: 1; min-width: 0;">
                            <div style="font-weight: 600; font-size: 14px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">{{ auth()->user()->username }}</div>
                            <div style="font-size: 12px; color: #9ca3af; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">{{ auth()->user()->email }}</div>
                        </div>
                    </div>
                </div>
                
                <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                    @csrf
                </form>
                <button onclick="event.preventDefault(); document.getElementById('logout-form').submit();" style="display: flex; align-items: center; justify-content: center; width: 100%; background: rgba(239, 68, 68, 0.1); border: 1px solid rgba(239, 68, 68, 0.3); color: #ef4444; padding: 12px; border-radius: 8px; cursor: pointer; transition: all 0.2s; font-size: 18px;" title="Logout">
                    <i class="fa-solid fa-arrow-right-from-bracket"></i>
                </button>
            </div>
        </aside>
        
        <!-- Main Content -->
        <main class="main-content">
            <!-- Top Bar -->
            <div class="topbar">
                <div style="display: flex; align-items: center; gap: 16px;">
                    <button class="mobile-menu-toggle" onclick="toggleSidebar()">
                        <i class="fa-solid fa-bars"></i>
                    </button>
                    <h1 class="page-title">@yield('page-title', 'Dashboard')</h1>
                </div>
                
                <div class="topbar-right">
                    <div class="search-box">
                        <i class="fa-solid fa-search"></i>
                        <input type="text" placeholder="Search domains...">
                    </div>
                    
                    <!-- Notification Bell -->
                    <div class="notification-icon" id="notificationBell" onclick="toggleNotificationDropdown()" style="position: relative;">
                        <i class="fa-solid fa-bell"></i>
                        <span class="notification-badge" id="notificationCount" style="display: none;">0</span>
                        
                        <!-- Notification Dropdown -->
                        <div id="notificationDropdown" style="display: none; position: absolute; top: 40px; right: 0; width: 350px; background: #1a1a1a; border: 1px solid #2a2a2a; border-radius: 12px; box-shadow: 0 10px 40px rgba(0,0,0,0.5); z-index: 10000;">
                            <div style="padding: 16px; border-bottom: 1px solid #2a2a2a; display: flex; justify-content: space-between; align-items: center;">
                                <h3 style="font-size: 16px; font-weight: 700;">Notifications</h3>
                                <a href="{{ route('user.notifications') }}" style="color: #ffa41f; font-size: 13px; text-decoration: none;">See All</a>
                            </div>
                            
                            <div id="notificationList" style="max-height: 400px; overflow-y: auto;">
                                <!-- Loading state -->
                                <div id="notificationLoading" style="padding: 40px; text-align: center; color: #9ca3af;">
                                    <i class="fa-solid fa-spinner fa-spin" style="font-size: 24px;"></i>
                                    <p style="margin-top: 12px; font-size: 14px;">Loading...</p>
                                </div>
                                
                                <!-- Empty state -->
                                <div id="notificationEmpty" style="display: none; padding: 40px; text-align: center; color: #9ca3af;">
                                    <i class="fa-solid fa-bell-slash" style="font-size: 32px; opacity: 0.5;"></i>
                                    <p style="margin-top: 12px; font-size: 14px;">No notifications yet</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="user-menu-icon">
                        <i class="fa-solid fa-user-circle"></i>
                    </div>
                </div>
            </div>
            
            <!-- Page Content -->
            <div class="content">
                @yield('content')
            </div>
        </main>
    </div>
    
    <script>
        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('active');
        }
        
        // Notification System
        let notificationDropdownOpen = false;
        
        function toggleNotificationDropdown() {
            notificationDropdownOpen = !notificationDropdownOpen;
            const dropdown = document.getElementById('notificationDropdown');
            
            if (notificationDropdownOpen) {
                dropdown.style.display = 'block';
                loadNotifications();
            } else {
                dropdown.style.display = 'none';
            }
        }
        
        async function loadNotifications() {
            const loading = document.getElementById('notificationLoading');
            const empty = document.getElementById('notificationEmpty');
            const list = document.getElementById('notificationList');
            
            loading.style.display = 'block';
            empty.style.display = 'none';
            
            try {
                const response = await fetch('{{ route("api.notifications.recent") }}');
                const data = await response.json();
                
                loading.style.display = 'none';
                
                // Update badge count
                const badge = document.getElementById('notificationCount');
                if (data.unread_count > 0) {
                    badge.textContent = data.unread_count > 9 ? '9+' : data.unread_count;
                    badge.style.display = 'flex';
                } else {
                    badge.style.display = 'none';
                }
                
                // Display notifications
                if (data.notifications.length === 0) {
                    empty.style.display = 'block';
                } else {
                    list.innerHTML = data.notifications.map(notif => `
                        <div style="padding: 16px; border-bottom: 1px solid #2a2a2a; cursor: pointer; transition: background 0.2s; ${notif.read_at ? '' : 'background: rgba(255, 164, 31, 0.05);'}" 
                             onclick="markAsRead(${notif.id})"
                             onmouseover="this.style.background='#222222'" 
                             onmouseout="this.style.background='${notif.read_at ? '' : 'rgba(255, 164, 31, 0.05)'}'">
                            <div style="display: flex; gap: 12px;">
                                <div style="width: 40px; height: 40px; background: rgba(255, 164, 31, 0.1); border-radius: 50%; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                                    <i class="fa-solid ${getNotificationIcon(notif.type)}" style="color: #ffa41f;"></i>
                                </div>
                                <div style="flex: 1; min-width: 0;">
                                    <div style="font-weight: 600; font-size: 14px; margin-bottom: 4px;">${notif.title}</div>
                                    <div style="color: #9ca3af; font-size: 13px; line-height: 1.5;">${notif.message}</div>
                                    <div style="color: #6b7280; font-size: 12px; margin-top: 6px;">${timeAgo(notif.created_at)}</div>
                                </div>
                                ${!notif.read_at ? '<div style="width: 8px; height: 8px; background: #ffa41f; border-radius: 50%; flex-shrink: 0;"></div>' : ''}
                            </div>
                        </div>
                    `).join('');
                }
            } catch (error) {
                console.error('Error loading notifications:', error);
                loading.style.display = 'none';
                empty.style.display = 'block';
            }
        }
        
        function getNotificationIcon(type) {
            const icons = {
                'offer_received': 'fa-tag',
                'offer_accepted': 'fa-check-circle',
                'offer_declined': 'fa-times-circle',
                'domain_purchased': 'fa-trophy',
                'renewal_reminder': 'fa-clock'
            };
            return icons[type] || 'fa-bell';
        }
        
        function timeAgo(date) {
            const seconds = Math.floor((new Date() - new Date(date)) / 1000);
            
            if (seconds < 60) return 'Just now';
            const minutes = Math.floor(seconds / 60);
            if (minutes < 60) return minutes + 'm ago';
            const hours = Math.floor(minutes / 60);
            if (hours < 24) return hours + 'h ago';
            const days = Math.floor(hours / 24);
            return days + 'd ago';
        }
        
        async function markAsRead(notificationId) {
            try {
                await fetch(`/notifications/${notificationId}/read`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Content-Type': 'application/json'
                    }
                });
                
                // Reload notifications
                loadNotifications();
            } catch (error) {
                console.error('Error marking notification as read:', error);
            }
        }
        
        // Load notifications on page load and refresh every 30 seconds
        document.addEventListener('DOMContentLoaded', function() {
            loadNotifications();
            setInterval(loadNotifications, 30000); // Refresh every 30 seconds
        });
        
        // Close dropdown when clicking outside
        document.addEventListener('click', function(event) {
            const bell = document.getElementById('notificationBell');
            const dropdown = document.getElementById('notificationDropdown');
            
            if (notificationDropdownOpen && !bell.contains(event.target)) {
                notificationDropdownOpen = false;
                dropdown.style.display = 'none';
            }
        });
    </script>
</body>
</html>
