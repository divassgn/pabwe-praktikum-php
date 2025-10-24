<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TodoList - Dashboard Modern</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #6366F1;
            --primary-dark: #4F46E5;
            --primary-light: #818CF8;
            --sidebar-dark: #1E293B;
            --sidebar-darker: #0F172A;
            --sidebar-hover: #334155;
            --success: #10B981;
            --warning: #F59E0B;
            --danger: #EF4444;
            --white: #FFFFFF;
            --bg-main: #F1F5F9;
            --gray-200: #E5E7EB;
            --gray-400: #9CA3AF;
            --gray-500: #6B7280;
            --gray-600: #4B5563;
            --text-dark: #1E293B;
            --sidebar-width: 280px;
            --sidebar-collapsed: 80px;
            --shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1);
            --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Poppins', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background: var(--bg-main);
            overflow-x: hidden;
            color: var(--text-dark);
        }
        
        /* Sidebar */
        .sidebar {
            position: fixed;
            left: 0;
            top: 0;
            height: 100vh;
            width: var(--sidebar-width);
            background: linear-gradient(180deg, var(--sidebar-dark) 0%, var(--sidebar-darker) 100%);
            box-shadow: 4px 0 20px rgba(0, 0, 0, 0.15);
            z-index: 1000;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            overflow-y: auto;
        }
        
        .sidebar::-webkit-scrollbar {
            width: 6px;
        }
        
        .sidebar::-webkit-scrollbar-track {
            background: var(--sidebar-darker);
        }
        
        .sidebar::-webkit-scrollbar-thumb {
            background: var(--sidebar-hover);
            border-radius: 3px;
        }
        
        .sidebar.collapsed {
            width: var(--sidebar-collapsed);
        }
        
        .sidebar-header {
            padding: 2rem 1.5rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        
        .logo {
            display: flex;
            align-items: center;
            gap: 1rem;
            color: white;
            text-decoration: none;
            transition: all 0.3s;
        }
        
        .logo i {
            font-size: 2rem;
            color: var(--primary-light);
            min-width: 32px;
        }
        
        .logo-text {
            font-size: 1.5rem;
            font-weight: 700;
            white-space: nowrap;
            opacity: 1;
            transition: opacity 0.3s;
        }
        
        .sidebar.collapsed .logo-text,
        .sidebar.collapsed .menu-label,
        .sidebar.collapsed .stat-info,
        .sidebar.collapsed .sidebar-stats {
            opacity: 0;
            display: none;
        }
        
        .toggle-btn {
            background: rgba(255, 255, 255, 0.1);
            border: none;
            color: white;
            width: 40px;
            height: 40px;
            border-radius: 10px;
            cursor: pointer;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .toggle-btn:hover {
            background: rgba(255, 255, 255, 0.2);
        }
        
        /* Navigation */
        .nav-menu {
            padding: 1.5rem 0;
        }
        
        .menu-item {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 1rem 1.5rem;
            color: rgba(255, 255, 255, 0.7);
            text-decoration: none;
            transition: all 0.3s;
            cursor: pointer;
            position: relative;
        }
        
        .menu-item::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            bottom: 0;
            width: 4px;
            background: var(--primary-light);
            transform: scaleY(0);
            transition: transform 0.3s;
        }
        
        .menu-item:hover {
            background: rgba(255, 255, 255, 0.1);
            color: white;
        }
        
        .menu-item.active {
            background: var(--sidebar-hover);
            color: white;
        }
        
        .menu-item.active::before {
            transform: scaleY(1);
        }
        
        .menu-item i {
            font-size: 1.25rem;
            min-width: 24px;
            text-align: center;
        }
        
        .menu-label {
            font-weight: 500;
            white-space: nowrap;
        }
        
        /* Sidebar Stats */
        .sidebar-stats {
            padding: 1.5rem;
            margin: 1rem;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 12px;
            backdrop-filter: blur(10px);
        }
        
        .stat-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0.75rem 0;
            color: white;
        }
        
        .stat-item:not(:last-child) {
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        .stat-label {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            color: rgba(255, 255, 255, 0.7);
            font-size: 0.9rem;
        }
        
        .stat-value {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--primary-light);
        }
        
        /* Main Content */
        .main-content {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            transition: margin-left 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            padding: 2rem;
        }
        
        .sidebar.collapsed ~ .main-content {
            margin-left: var(--sidebar-collapsed);
        }
        
        /* Top Bar */
        .top-bar {
            background: var(--white);
            border-radius: 16px;
            padding: 2rem 2.5rem;
            margin-bottom: 2rem;
            box-shadow: var(--shadow);
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 1.5rem;
        }
        
        .page-header-left {
            display: flex;
            flex-direction: column;
            gap: 0.75rem;
        }
        
        .page-title h1 {
            font-size: 2rem;
            font-weight: 700;
            color: var(--text-dark);
            margin: 0;
            line-height: 1.2;
        }
        
        .welcome-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            background: linear-gradient(135deg, var(--primary), var(--primary-light));
            color: white;
            padding: 0.5rem 1.25rem;
            border-radius: 20px;
            font-size: 0.875rem;
            font-weight: 600;
            width: fit-content;
            box-shadow: 0 2px 8px rgba(99, 102, 241, 0.25);
        }
        
        .btn-add-new {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: white;
            border: none;
            padding: 0.875rem 2rem;
            border-radius: 12px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 0.625rem;
            cursor: pointer;
            transition: all 0.3s;
            box-shadow: 0 4px 12px rgba(99, 102, 241, 0.3);
            white-space: nowrap;
        }
        
        .btn-add-new:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(99, 102, 241, 0.4);
        }
        
        /* Dashboard Stats Cards */
        .dashboard-stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }
        
        .stat-card {
            background: var(--white);
            border-radius: 16px;
            padding: 1.75rem;
            box-shadow: var(--shadow);
            transition: all 0.3s;
            border-left: 4px solid;
        }
        
        .stat-card:hover {
            transform: translateY(-4px);
            box-shadow: var(--shadow-lg);
        }
        
        .stat-card.total {
            border-color: var(--primary);
        }
        
        .stat-card.completed {
            border-color: var(--success);
        }
        
        .stat-card.pending {
            border-color: var(--warning);
        }
        
        .stat-card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
        }
        
        .stat-card-icon {
            width: 56px;
            height: 56px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.75rem;
        }
        
        .stat-card.total .stat-card-icon {
            background: rgba(99, 102, 241, 0.1);
            color: var(--primary);
        }
        
        .stat-card.completed .stat-card-icon {
            background: rgba(16, 185, 129, 0.1);
            color: var(--success);
        }
        
        .stat-card.pending .stat-card-icon {
            background: rgba(245, 158, 11, 0.1);
            color: var(--warning);
        }
        
        .stat-card-number {
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--text-dark);
        }
        
        .stat-card-label {
            color: var(--gray-500);
            font-size: 0.95rem;
            font-weight: 500;
        }
        
        /* Mobile Menu Button */
        .mobile-menu-btn {
            display: none;
            position: fixed;
            bottom: 2rem;
            right: 2rem;
            width: 56px;
            height: 56px;
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: white;
            border: none;
            border-radius: 50%;
            box-shadow: var(--shadow-lg);
            z-index: 999;
            cursor: pointer;
            font-size: 1.25rem;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
            }
            
            .sidebar.open {
                transform: translateX(0);
            }
            
            .main-content {
                margin-left: 0;
                padding: 1rem;
            }
            
            .mobile-menu-btn {
                display: flex;
                align-items: center;
                justify-content: center;
            }
            
            .top-bar {
                padding: 1.5rem;
            }
            
            .page-title h1 {
                font-size: 1.5rem;
            }
            
            .btn-add-new {
                width: 100%;
                justify-content: center;
            }
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <a href="#" class="logo">
                <i class="fas fa-clipboard-check"></i>
                <span class="logo-text">TodoList</span>
            </a>
            
            <button class="toggle-btn" onclick="toggleSidebar()">
                <i class="fas fa-bars"></i>
            </button>
        </div>
        
        <nav class="nav-menu">
            <a href="#" class="menu-item active">
                <i class="fas fa-home"></i>
                <span class="menu-label">Dashboard</span>
            </a>
            <a href="#" class="menu-item">
                <i class="fas fa-list"></i>
                <span class="menu-label">Semua Tugas</span>
            </a>
            <a href="#" class="menu-item">
                <i class="fas fa-clock"></i>
                <span class="menu-label">Belum Selesai</span>
            </a>
            <a href="#" class="menu-item">
                <i class="fas fa-check-circle"></i>
                <span class="menu-label">Selesai</span>
            </a>
        </nav>
        
        <div class="sidebar-stats">
            <div class="stat-item">
                <div class="stat-label">
                    <i class="fas fa-list"></i>
                    <span class="stat-info">Total</span>
                </div>
                <div class="stat-value">4</div>
            </div>
            <div class="stat-item">
                <div class="stat-label">
                    <i class="fas fa-check-circle"></i>
                    <span class="stat-info">Selesai</span>
                </div>
                <div class="stat-value">0</div>
            </div>
            <div class="stat-item">
                <div class="stat-label">
                    <i class="fas fa-hourglass-half"></i>
                    <span class="stat-info">Pending</span>
                </div>
                <div class="stat-value">4</div>
            </div>
        </div>
    </aside>
    
    <!-- Main Content -->
    <main class="main-content">
        <!-- Top Bar -->
        <div class="top-bar">
            <div class="page-header-left">
                <div class="page-title">
                    <h1>Dashboard</h1>
                    <div class="welcome-badge">
                        <i class="fas fa-sun"></i>
                        <span>Selamat Datang!</span>
                    </div>
                </div>
            </div>
            
            <button class="btn-add-new">
                <i class="fas fa-plus"></i>
                Tambah Todo Baru
            </button>
        </div>
        
        <!-- Dashboard Stats -->
        <div class="dashboard-stats">
            <div class="stat-card total">
                <div class="stat-card-header">
                    <div>
                        <div class="stat-card-number">4</div>
                        <div class="stat-card-label">Total Tugas</div>
                    </div>
                    <div class="stat-card-icon">
                        <i class="fas fa-list"></i>
                    </div>
                </div>
            </div>
            
            <div class="stat-card completed">
                <div class="stat-card-header">
                    <div>
                        <div class="stat-card-number">0</div>
                        <div class="stat-card-label">Tugas Selesai</div>
                    </div>
                    <div class="stat-card-icon">
                        <i class="fas fa-check-double"></i>
                    </div>
                </div>
            </div>
            
            <div class="stat-card pending">
                <div class="stat-card-header">
                    <div>
                        <div class="stat-card-number">4</div>
                        <div class="stat-card-label">Belum Selesai</div>
                    </div>
                    <div class="stat-card-icon">
                        <i class="fas fa-hourglass-half"></i>
                    </div>
                </div>
            </div>
        </div>
    </main>
    
    <!-- Mobile Menu Button -->
    <button class="mobile-menu-btn" onclick="toggleSidebar()">
        <i class="fas fa-bars"></i>
    </button>
    
    <script>
    function toggleSidebar() {
        const sidebar = document.getElementById('sidebar');
        
        if (window.innerWidth <= 768) {
            // Mode mobile: toggle open class
            sidebar.classList.toggle('open');
        } else {
            // Mode desktop: toggle collapsed class
            sidebar.classList.toggle('collapsed');
            
            // Simpan state ke localStorage
            const isCollapsed = sidebar.classList.contains('collapsed');
            localStorage.setItem('sidebarCollapsed', isCollapsed);
        }
    }
    
    // Load saved state saat page load
    document.addEventListener('DOMContentLoaded', function() {
        const sidebar = document.getElementById('sidebar');
        const savedState = localStorage.getItem('sidebarCollapsed');
        
        // Hanya apply collapsed state di desktop
        if (window.innerWidth > 768 && savedState === 'true') {
            sidebar.classList.add('collapsed');
        }
    });
    
    // Handle resize window
    window.addEventListener('resize', function() {
        const sidebar = document.getElementById('sidebar');
        
        if (window.innerWidth > 768) {
            // Di desktop, remove open class dan restore collapsed state
            sidebar.classList.remove('open');
            const savedState = localStorage.getItem('sidebarCollapsed');
            if (savedState === 'true') {
                sidebar.classList.add('collapsed');
            }
        } else {
            // Di mobile, remove collapsed class
            sidebar.classList.remove('collapsed');
        }
    });
    </script>
</body>
</html>