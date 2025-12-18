<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') - WizName Admin</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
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
        .admin-container {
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
            background: #3b82f6;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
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
        #billing-sub-nav {
            padding-left:55px;
        }
        
        .nav-item:hover {
            background: #222222;
            color: #ffffff;
        }
        
        .nav-item.active {
            background: #1e293b;
            color: #ffffff;
            border-left-color: #3b82f6;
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
        
        .user-profile {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        
        .user-avatar {
            width: 40px;
            height: 40px;
            background: #3b82f6;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #ffffff;
            font-weight: 600;
        }
        
        .user-info {
            flex: 1;
        }
        
        .user-name {
            font-size: 14px;
            font-weight: 600;
            color: #ffffff;
        }
        
        .user-role {
            font-size: 12px;
            color: #9ca3af;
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
            border-color: #3b82f6;
        }
        
        .search-box i {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: #9ca3af;
        }
        
        .notification-icon {
            position: relative;
            color: #9ca3af;
            font-size: 20px;
            cursor: pointer;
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
    <div class="admin-container">
        <!-- Sidebar -->
        <aside class="sidebar" id="sidebar">
            <div class="sidebar-header">
                <div class="logo-icon">
                    <i class="fa-solid fa-cube"></i>
                </div>
                <div class="logo-text">Wizname</div>
            </div>
            
            <nav class="sidebar-nav">
                <a href="{{ route('admin.dashboard') }}" class="nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <i class="fa-solid fa-grip"></i>
                    <span>Dashboard</span>
                </a>
                <a href="{{ route('admin.users') }}" class="nav-item {{ request()->routeIs('admin.users') ? 'active' : '' }}">
                    <i class="fa-solid fa-users"></i>
                    <span>Users</span>
                </a>
                <a href="{{ route('admin.domains') }}" class="nav-item {{ request()->routeIs('admin.domains') ? 'active' : '' }}">
                    <i class="fa-solid fa-globe"></i>
                    <span>Domains</span>
                </a>
                <a href="{{ route('admin.hosting') }}" class="nav-item {{ request()->routeIs('admin.hosting') ? 'active' : '' }}">
                    <i class="fa-solid fa-server"></i>
                    <span>Hosting</span>
                </a>
                <a href="#" class="nav-item">
                    <i class="fa-solid fa-credit-card"></i>
                    <span>Billing</span>
                </a>
                <a href="{{ route('admin.orders') }}" class="nav-item  {{ request()->routeIs('admin.orders') ? 'active' : '' }}" id="billing-sub-nav">
                    <i class="fa-solid fa-shopping-cart"></i>
                    <span>Orders</span>
                </a>
                <a href="{{ route('admin.invoices') }}" class="nav-item {{ request()->routeIs('admin.invoices') ? 'active' : '' }}" id="billing-sub-nav">
                    <i class="fa-solid fa-file-invoice"></i>
                    <span>Invoices</span>
                </a>
                <a href="{{ route('admin.promo-codes') }}" class="nav-item {{ request()->routeIs('admin.promo-codes') ? 'active' : '' }}" id="billing-sub-nav">
                    <i class="fa-solid fa-tag"></i>
                    <span>Promo Codes</span>
                </a>
                <a href="{{ route('admin.whois') }}" class="nav-item {{ request()->routeIs('admin.whois') ? 'active' : '' }}" >
                    <i class="fa-solid fa-magnifying-glass-chart"></i>
                    <span>WHOIS Lookup</span>
                </a>
                <a href="{{ route('admin.support') }}" class="nav-item {{ request()->routeIs('admin.support') ? 'active' : '' }}">
                    <i class="fa-solid fa-headset"></i>
                    <span>Support</span>
                </a>
                <a href="{{ route('admin.settings') }}" class="nav-item {{ request()->routeIs('admin.settings') ? 'active' : '' }}">
                    <i class="fa-solid fa-cog"></i>
                    <span>Settings</span>
                </a>
            </nav>
            
            <div class="sidebar-footer">
                <div class="user-info">
                    <div class="user-avatar">
                        <i class="fa-solid fa-user-shield"></i>
                    </div>
                    <div class="user-details">
                        <div class="user-name">{{ auth()->user()->username }}</div>
                        <div class="user-role">Administrator</div>
                    </div>
                </div>
                <form id="admin-logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                    @csrf
                </form>
                <button class="logout-btn" onclick="event.preventDefault(); document.getElementById('admin-logout-form').submit();" style="display: flex; align-items: center; gap: 10px; width: 100%; background: rgba(239, 68, 68, 0.1); border: 1px solid rgba(239, 68, 68, 0.3); color: #ef4444; padding: 12px 16px; border-radius: 8px; cursor: pointer; transition: all 0.2s; font-weight: 600; margin-top: 12px;">
                    <i class="fa-solid fa-arrow-right-from-bracket"></i>
                    <span>Logout</span>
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
                        <input type="text" placeholder="Search ...">
                    </div>
                    <div class="notification-icon">
                        <i class="fa-solid fa-bell"></i>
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
    </script>
</body>
</html>
