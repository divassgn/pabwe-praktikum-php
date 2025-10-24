<?php
if (!isset($todos)) {
    $todos = [];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TodoList - Diva Cantik</title>
    <link href="/assets/vendor/bootstrap-5.3.8-dist/css/bootstrap.min.css" rel="stylesheet" />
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
            --info: #06B6D4;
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
            --shadow-xl: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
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
        
        .stat-card.total { border-color: var(--primary); }
        .stat-card.completed { border-color: var(--success); }
        .stat-card.pending { border-color: var(--warning); }
        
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
        
        /* Filter Section */
        .filter-section {
            background: var(--white);
            border-radius: 16px;
            padding: 1.5rem;
            margin-bottom: 2rem;
            box-shadow: var(--shadow);
        }
        
        .search-filter-row {
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
        }
        
        .search-wrapper {
            flex: 1;
            min-width: 300px;
            position: relative;
        }
        
        .search-wrapper i {
            position: absolute;
            left: 1.25rem;
            top: 50%;
            transform: translateY(-50%);
            color: var(--gray-400);
        }
        
        .search-input {
            width: 100%;
            padding: 1rem 1.25rem 1rem 3.25rem;
            border: 2px solid var(--gray-200);
            border-radius: 12px;
            font-size: 0.95rem;
            transition: all 0.3s;
        }
        
        .search-input:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.1);
        }
        
        .filter-chips {
            display: flex;
            gap: 0.75rem;
            flex-wrap: wrap;
        }
        
        .filter-chip {
            padding: 0.875rem 1.5rem;
            border: 2px solid var(--gray-200);
            background: var(--white);
            border-radius: 10px;
            font-weight: 600;
            color: var(--gray-600);
            cursor: pointer;
            transition: all 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .filter-chip:hover {
            border-color: var(--primary);
            color: var(--primary);
        }
        
        .filter-chip.active {
            background: var(--primary);
            border-color: var(--primary);
            color: var(--white);
        }
        
        /* Todo Cards Grid */
        .todos-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 1.5rem;
            width: 100%;
            padding: 0 0 2rem 0;
        }
        
        .todo-card {
            box-sizing: border-box;
            position: relative;
            border-radius: 16px;
            padding: 1.75rem;
            background: #fff;
            box-shadow: 0 1px 4px 0 rgba(0,0,0,0.04), 0 8px 16px 0 rgba(99, 102, 241, 0.03);
            border: 2px solid transparent;
            width: 100%;
            transition: all 0.3s;
            display: flex;
            flex-direction: column;
        }
        
        .todo-card:hover {
            transform: translateY(-6px);
            box-shadow: var(--shadow-xl);
            border-color: var(--primary-light);
        }
        
        .todo-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 6px;
            background: linear-gradient(90deg, var(--primary), var(--primary-light));
            border-radius: 16px 16px 0 0;
        }
        
        .todo-card.completed::before {
            background: linear-gradient(90deg, var(--success), #34D399);
        }
        
        .todo-card.completed .todo-title {
            text-decoration: line-through;
            color: var(--gray-400);
        }
        
        .drag-handle {
            cursor: grab;
            position: absolute;
            top: 1.75rem;
            right: 2.2rem;
            color: #CBD5E1;
            font-size: 1.25rem;
            z-index: 10;
        }
        
        .drag-handle:active {
            cursor: grabbing;
        }
        
        .sortable-ghost {
            opacity: 0.4;
            background: #f3f4f6;
        }
        
        .todo-header {
            display: flex;
            justify-content: space-between;
            align-items: start;
            margin-bottom: 1rem;
        }
        
        .todo-title {
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--text-dark);
            margin-bottom: 0.5rem;
            line-height: 1.4;
        }
        
        .status-pill {
            padding: 0.375rem 1rem;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 0.375rem;
            white-space: nowrap;
        }
        
        .status-pill.pending {
            background: #FEF3C7;
            color: #92400e;
        }
        
        .status-pill.completed {
            background: #D1FAE5;
            color: #065f46;
        }
        
        .todo-description {
            color: var(--gray-600);
            font-size: 0.95rem;
            line-height: 1.6;
            margin-bottom: 1.25rem;
        }
        
        .todo-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-top: 1rem;
            border-top: 1px solid var(--gray-200);
        }
        
        .todo-meta {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            color: var(--gray-500);
            font-size: 0.85rem;
        }
        
        .todo-actions {
            display: flex;
            gap: 0.5rem;
        }
        
        .btn-icon {
            width: 36px;
            height: 36px;
            border-radius: 8px;
            border: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s;
            font-size: 0.9rem;
        }
        
        .btn-icon.btn-view {
            background: rgba(6, 182, 212, 0.1);
            color: var(--info);
        }
        
        .btn-icon.btn-view:hover {
            background: var(--info);
            color: white;
        }
        
        .btn-icon.btn-edit {
            background: rgba(245, 158, 11, 0.1);
            color: var(--warning);
        }
        
        .btn-icon.btn-edit:hover {
            background: var(--warning);
            color: white;
        }
        
        .btn-icon.btn-delete {
            background: rgba(239, 68, 68, 0.1);
            color: var(--danger);
        }
        
        .btn-icon.btn-delete:hover {
            background: var(--danger);
            color: white;
        }
        
        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 4rem 2rem;
            background: var(--white);
            border-radius: 16px;
            box-shadow: var(--shadow);
        }
        
        .empty-state i {
            font-size: 5rem;
            color: #D1D5DB;
            margin-bottom: 1.5rem;
        }
        
        .empty-state h3 {
            font-size: 1.5rem;
            color: var(--text-dark);
            margin-bottom: 0.75rem;
        }
        
        .empty-state p {
            color: var(--gray-500);
        }
        
        /* Alert */
        .alert-floating {
            position: fixed;
            top: 2rem;
            right: 2rem;
            z-index: 9999;
            min-width: 320px;
            background: var(--white);
            border-radius: 12px;
            padding: 1.25rem 1.5rem;
            box-shadow: var(--shadow-xl);
            display: flex;
            align-items: center;
            gap: 1rem;
            animation: slideInRight 0.3s ease;
            border-left: 4px solid;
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
        
        .alert-floating.success {
            border-color: var(--success);
        }
        
        .alert-floating.danger {
            border-color: var(--danger);
        }
        
        .alert-floating i {
            font-size: 1.5rem;
        }
        
        .alert-floating.success i {
            color: var(--success);
        }
        
        .alert-floating.danger i {
            color: var(--danger);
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
            box-shadow: var(--shadow-xl);
            z-index: 999;
            cursor: pointer;
            font-size: 1.25rem;
        }
        
        /* Sidebar Overlay for Mobile */
        .sidebar-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.5);
            z-index: 999;
            opacity: 0;
            transition: opacity 0.3s;
        }
        
        .sidebar-overlay.active {
            opacity: 1;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
            }
            
            .sidebar.open {
                transform: translateX(0);
            }
            
            .sidebar-overlay {
                display: block;
            }
            
            .sidebar-overlay.active {
                display: block;
            }
            
            .main-content {
                margin-left: 0;
                padding: 1rem;
            }
            
            .sidebar.collapsed ~ .main-content {
                margin-left: 0;
            }
            
            .todos-grid {
                gap: 0.8rem;
            }
            
            .dashboard-stats {
                grid-template-columns: 1fr;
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
            
            .todo-card {
                padding: 1.25rem 1rem;
            }
            
            .drag-handle {
                right: 1rem;
                top: 1.25rem;
            }
        }
    </style>
</head>
<body>
    <!-- Sidebar Overlay -->
    <div class="sidebar-overlay" id="sidebarOverlay" onclick="closeSidebar()"></div>
    
    <!-- Sidebar -->
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <a href="index.php" class="logo">
                <i class="fas fa-clipboard-check"></i>
                <span class="logo-text">TodoList</span>
            </a>
            
            <button class="toggle-btn" onclick="toggleSidebar()">
                <i class="fas fa-bars"></i>
            </button>
        </div>
        
        <nav class="nav-menu">
            <a href="index.php" class="menu-item active">
                <i class="fas fa-home"></i>
                <span class="menu-label">Dashboard</span>
            </a>
            <a href="?filter=all" class="menu-item">
                <i class="fas fa-list"></i>
                <span class="menu-label">Semua Tugas</span>
            </a>
            <a href="?filter=unfinished" class="menu-item">
                <i class="fas fa-clock"></i>
                <span class="menu-label">Belum Selesai</span>
            </a>
            <a href="?filter=finished" class="menu-item">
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
                <div class="stat-value"><?= count($todos) ?></div>
            </div>
            <div class="stat-item">
                <div class="stat-label">
                    <i class="fas fa-check-circle"></i>
                    <span class="stat-info">Selesai</span>
                </div>
                <div class="stat-value"><?= count(array_filter($todos, fn($t) => $t['is_finished'] === 't' || $t['is_finished'] === true)) ?></div>
            </div>
            <div class="stat-item">
                <div class="stat-label">
                    <i class="fas fa-hourglass-half"></i>
                    <span class="stat-info">Pending</span>
                </div>
                <div class="stat-value"><?= count(array_filter($todos, fn($t) => $t['is_finished'] === 'f' || $t['is_finished'] === false)) ?></div>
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
            
            <button class="btn-add-new" data-bs-toggle="modal" data-bs-target="#addTodo">
                <i class="fas fa-plus"></i>
                Tambah Todo Baru
            </button>
        </div>
        
        <!-- Alert Messages -->
        <?php if (isset($message) && $message): ?>
        <div class="alert-floating <?= $messageType ?>" role="alert">
            <i class="fas fa-<?= $messageType === 'success' ? 'check-circle' : 'exclamation-triangle' ?>"></i>
            <span><?= htmlspecialchars($message) ?></span>
        </div>
        <?php endif; ?>
        
        <!-- Dashboard Stats -->
        <div class="dashboard-stats">
            <div class="stat-card total">
                <div class="stat-card-header">
                    <div>
                        <div class="stat-card-number"><?= count($todos) ?></div>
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
                        <div class="stat-card-number"><?= count(array_filter($todos, fn($t) => $t['is_finished'] === 't' || $t['is_finished'] === true)) ?></div>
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
                        <div class="stat-card-number"><?= count(array_filter($todos, fn($t) => $t['is_finished'] === 'f' || $t['is_finished'] === false)) ?></div>
                        <div class="stat-card-label">Belum Selesai</div>
                    </div>
                    <div class="stat-card-icon">
                        <i class="fas fa-hourglass-half"></i>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Search and Filter -->
        <div class="filter-section">
            <form method="GET" action="index.php">
                <div class="search-filter-row">
                    <div class="search-wrapper">
                        <i class="fas fa-search"></i>
                        <input type="text" name="search" class="search-input" 
                               placeholder="Cari tugas berdasarkan judul atau deskripsi..." 
                               value="<?= htmlspecialchars($_GET['search'] ?? '') ?>">
                    </div>
                    
                    <div class="filter-chips">
                        <button type="submit" name="filter" value="all" 
                                class="filter-chip <?= (!isset($_GET['filter']) || $_GET['filter'] === 'all') ? 'active' : '' ?>">
                            <i class="fas fa-list"></i>
                            Semua
                        </button>
                        <button type="submit" name="filter" value="finished" 
                                class="filter-chip <?= ($_GET['filter'] ?? '') === 'finished' ? 'active' : '' ?>">
                            <i class="fas fa-check-circle"></i>
                            Selesai
                        </button>
                        <button type="submit" name="filter" value="unfinished" 
                                class="filter-chip <?= ($_GET['filter'] ?? '') === 'unfinished' ? 'active' : '' ?>">
                            <i class="fas fa-clock"></i>
                            Belum Selesai
                        </button>
                    </div>
                </div>
            </form>
        </div>
        
        <!-- Todo Cards Grid -->
        <?php if (empty($todos)): ?>
        <div class="empty-state">
            <i class="fas fa-inbox"></i>
            <h3>Belum Ada Tugas</h3>
            <p>Mulai kelola produktivitas Anda dengan menambahkan tugas pertama!</p>
        </div>
        <?php else: ?>
        <div class="todos-grid" id="todoList">
            <?php foreach ($todos as $todo): ?>
            <?php $isCompleted = ($todo['is_finished'] === 't' || $todo['is_finished'] === true); ?>
            <div class="todo-card <?= $isCompleted ? 'completed' : '' ?>" data-id="<?= $todo['id'] ?>">
                <div class="drag-handle">
                    <i class="fas fa-grip-vertical"></i>
                </div>
                
                <div class="todo-header">
                    <div style="flex: 1;">
                        <h3 class="todo-title"><?= htmlspecialchars($todo['title']) ?></h3>
                        <span class="status-pill <?= $isCompleted ? 'completed' : 'pending' ?>">
                            <i class="fas fa-<?= $isCompleted ? 'check-circle' : 'clock' ?>"></i>
                            <?= $isCompleted ? 'Selesai' : 'Belum Selesai' ?>
                        </span>
                    </div>
                </div>
                
                <?php if (!empty($todo['description'])): ?>
                <p class="todo-description"><?= htmlspecialchars($todo['description']) ?></p>
                <?php endif; ?>
                
                <div class="todo-footer">
                    <div class="todo-meta">
                        <i class="fas fa-calendar-alt"></i>
                        <span><?= date('d M Y', strtotime($todo['created_at'])) ?></span>
                    </div>
                    
                    <div class="todo-actions">
                        <a href="?page=detail&id=<?= $todo['id'] ?>" class="btn-icon btn-view" title="Lihat Detail">
                            <i class="fas fa-eye"></i>
                        </a>
                        <button class="btn-icon btn-edit" title="Edit"
                                onclick="showModalEditTodo(<?= $todo['id'] ?>, '<?= htmlspecialchars(addslashes($todo['title'])) ?>', '<?= htmlspecialchars(addslashes($todo['description'] ?? '')) ?>', '<?= $todo['is_finished'] ?>')">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button class="btn-icon btn-delete" title="Hapus"
                                onclick="showModalDeleteTodo(<?= $todo['id'] ?>, '<?= htmlspecialchars(addslashes($todo['title'])) ?>')">
                            <i class="fas fa-trash-alt"></i>
                        </button>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </main>
    
    <!-- Mobile Menu Button -->
    <button class="mobile-menu-btn" onclick="toggleSidebar()">
        <i class="fas fa-bars"></i>
    </button>
    
    <!-- MODAL ADD TODO -->
    <div class="modal fade" id="addTodo" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="border-radius: 16px; border: none; overflow: hidden;">
                <div class="modal-header" style="background: linear-gradient(135deg, #6366F1, #4F46E5); color: white; border: none;">
                    <h5 class="modal-title" style="display: flex; align-items: center; gap: 0.75rem;">
                        <i class="fas fa-plus-circle"></i>
                        Tambah Todo Baru
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" style="filter: brightness(0) invert(1);"></button>
                </div>
                <form action="?page=create" method="POST">
                    <div class="modal-body" style="padding: 2rem;">
                        <div class="mb-3">
                            <label for="inputTitle" class="form-label" style="font-weight: 600; color: #374151; display: flex; align-items: center; gap: 0.5rem;">
                                <i class="fas fa-heading" style="color: #6366F1;"></i>
                                Judul <span style="color: #EF4444;">*</span>
                            </label>
                            <input type="text" name="title" class="form-control" id="inputTitle" required maxlength="250" style="border: 2px solid #E5E7EB; border-radius: 10px; padding: 0.75rem 1rem;">
                        </div>
                        <div class="mb-3">
                            <label for="inputDescription" class="form-label" style="font-weight: 600; color: #374151; display: flex; align-items: center; gap: 0.5rem;">
                                <i class="fas fa-align-left" style="color: #6366F1;"></i>
                                Deskripsi
                            </label>
                            <textarea name="description" class="form-control" id="inputDescription" rows="4" style="border: 2px solid #E5E7EB; border-radius: 10px; padding: 0.75rem 1rem;"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer" style="background: #F9FAFB; border: none; padding: 1.5rem 2rem;">
                        <button type="button" class="btn" data-bs-dismiss="modal" style="background: #6B7280; color: white; padding: 0.75rem 1.75rem; border-radius: 10px; font-weight: 600;">
                            <i class="fas fa-times"></i> Batal
                        </button>
                        <button type="submit" class="btn" style="background: #6366F1; color: white; padding: 0.75rem 1.75rem; border-radius: 10px; font-weight: 600;">
                            <i class="fas fa-save"></i> Simpan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <!-- MODAL EDIT TODO -->
    <div class="modal fade" id="editTodo" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="border-radius: 16px; border: none; overflow: hidden;">
                <div class="modal-header" style="background: linear-gradient(135deg, #6366F1, #4F46E5); color: white; border: none;">
                    <h5 class="modal-title" style="display: flex; align-items: center; gap: 0.75rem;">
                        <i class="fas fa-edit"></i>
                        Ubah Todo
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" style="filter: brightness(0) invert(1);"></button>
                </div>
                <form action="?page=update" method="POST">
                    <input name="id" type="hidden" id="inputEditTodoId">
                    <div class="modal-body" style="padding: 2rem;">
                        <div class="mb-3">
                            <label for="inputEditTitle" class="form-label" style="font-weight: 600; color: #374151; display: flex; align-items: center; gap: 0.5rem;">
                                <i class="fas fa-heading" style="color: #6366F1;"></i>
                                Judul <span style="color: #EF4444;">*</span>
                            </label>
                            <input type="text" name="title" class="form-control" id="inputEditTitle" required maxlength="250" style="border: 2px solid #E5E7EB; border-radius: 10px; padding: 0.75rem 1rem;">
                        </div>
                        <div class="mb-3">
                            <label for="inputEditDescription" class="form-label" style="font-weight: 600; color: #374151; display: flex; align-items: center; gap: 0.5rem;">
                                <i class="fas fa-align-left" style="color: #6366F1;"></i>
                                Deskripsi
                            </label>
                            <textarea name="description" class="form-control" id="inputEditDescription" rows="4" style="border: 2px solid #E5E7EB; border-radius: 10px; padding: 0.75rem 1rem;"></textarea>
                        </div>
                        <div class="mb-3">
                            <label for="selectEditStatus" class="form-label" style="font-weight: 600; color: #374151; display: flex; align-items: center; gap: 0.5rem;">
                                <i class="fas fa-tasks" style="color: #6366F1;"></i>
                                Status
                            </label>
                            <select class="form-select" name="is_finished" id="selectEditStatus" style="border: 2px solid #E5E7EB; border-radius: 10px; padding: 0.75rem 1rem;">
                                <option value="0">Belum Selesai</option>
                                <option value="1">Selesai</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer" style="background: #F9FAFB; border: none; padding: 1.5rem 2rem;">
                        <button type="button" class="btn" data-bs-dismiss="modal" style="background: #6B7280; color: white; padding: 0.75rem 1.75rem; border-radius: 10px; font-weight: 600;">
                            <i class="fas fa-times"></i> Batal
                        </button>
                        <button type="submit" class="btn" style="background: #6366F1; color: white; padding: 0.75rem 1.75rem; border-radius: 10px; font-weight: 600;">
                            <i class="fas fa-save"></i> Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <!-- MODAL DELETE TODO -->
    <div class="modal fade" id="deleteTodo" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="border-radius: 16px; border: none; overflow: hidden;">
                <div class="modal-header" style="background: linear-gradient(135deg, #EF4444, #DC2626); color: white; border: none;">
                    <h5 class="modal-title" style="display: flex; align-items: center; gap: 0.75rem;">
                        <i class="fas fa-exclamation-triangle"></i>
                        Hapus Todo
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" style="filter: brightness(0) invert(1);"></button>
                </div>
                <div class="modal-body text-center py-4">
                    <i class="fas fa-trash-alt fa-3x mb-3" style="color: #EF4444;"></i>
                    <h5 style="color: #1E293B; font-weight: 700;">Apakah Anda yakin?</h5>
                    <p class="mb-0" style="color: #6B7280;">
                        Anda akan menghapus todo: <strong style="color: #EF4444;" id="deleteTodoTitle"></strong>
                    </p>
                    <p style="color: #9CA3AF; font-size: 0.9rem; margin-top: 0.5rem;">
                        Tindakan ini tidak dapat dibatalkan!
                    </p>
                </div>
                <div class="modal-footer" style="background: #F9FAFB; border: none; padding: 1.5rem 2rem;">
                    <button type="button" class="btn" data-bs-dismiss="modal" style="background: #6B7280; color: white; padding: 0.75rem 1.75rem; border-radius: 10px; font-weight: 600;">
                        <i class="fas fa-times"></i> Batal
                    </button>
                    <a id="btnDeleteTodo" class="btn" style="background: #EF4444; color: white; padding: 0.75rem 1.75rem; border-radius: 10px; font-weight: 600; text-decoration: none;">
                        <i class="fas fa-trash"></i> Ya, Hapus
                    </a>
                </div>
            </div>
        </div>
    </div>
    
    <script src="/assets/vendor/bootstrap-5.3.8-dist/js/bootstrap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Sortable/1.15.2/Sortable.min.js"></script>
    <script>
    // Sidebar Toggle Function
    function toggleSidebar() {
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('sidebarOverlay');
        
        if (window.innerWidth <= 768) {
            // Mobile: toggle open class
            sidebar.classList.toggle('open');
            overlay.classList.toggle('active');
        } else {
            // Desktop: toggle collapsed class
            sidebar.classList.toggle('collapsed');
            
            // Save state to localStorage
            const isCollapsed = sidebar.classList.contains('collapsed');
            localStorage.setItem('sidebarCollapsed', isCollapsed);
        }
    }
    
    // Close sidebar on mobile
    function closeSidebar() {
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('sidebarOverlay');
        
        sidebar.classList.remove('open');
        overlay.classList.remove('active');
    }
    
    // Load sidebar state on page load
    window.addEventListener('DOMContentLoaded', function() {
        if (window.innerWidth > 768) {
            const sidebarCollapsed = localStorage.getItem('sidebarCollapsed');
            if (sidebarCollapsed === 'true') {
                document.getElementById('sidebar').classList.add('collapsed');
            }
        }
    });
    
    // Handle window resize
    window.addEventListener('resize', function() {
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('sidebarOverlay');
        
        if (window.innerWidth > 768) {
            // Desktop mode: remove mobile classes
            sidebar.classList.remove('open');
            overlay.classList.remove('active');
        } else {
            // Mobile mode: remove desktop collapsed class
            sidebar.classList.remove('collapsed');
        }
    });
    
    // Modal Functions
    function showModalEditTodo(todoId, title, description, isFinished) {
        document.getElementById("inputEditTodoId").value = todoId;
        document.getElementById("inputEditTitle").value = title;
        document.getElementById("inputEditDescription").value = description;
        let statusValue = (isFinished === 't' || isFinished === '1' || isFinished === 1 || isFinished === true) ? '1' : '0';
        document.getElementById("selectEditStatus").value = statusValue;
        var myModal = new bootstrap.Modal(document.getElementById("editTodo"));
        myModal.show();
    }
    
    function showModalDeleteTodo(todoId, title) {
        document.getElementById("deleteTodoTitle").innerText = title;
        document.getElementById("btnDeleteTodo").setAttribute("href", `?page=delete&id=${todoId}`);
        var myModal = new bootstrap.Modal(document.getElementById("deleteTodo"));
        myModal.show();
    }
    
    // Sortable Drag & Drop
    document.addEventListener("DOMContentLoaded", function () {
        const todoGrid = document.getElementById('todoList');
        if (!todoGrid) return;
        
        const storageKey = "todoCustomOrder";
        let savedOrder = localStorage.getItem(storageKey);
        
        if (savedOrder) {
            savedOrder = JSON.parse(savedOrder);
            let cards = Array.from(todoGrid.children);
            let cardMap = {};
            cards.forEach(card => {
                cardMap[card.getAttribute('data-id')] = card;
            });
            savedOrder.forEach(id => {
                if (cardMap[id]) {
                    todoGrid.appendChild(cardMap[id]);
                }
            });
            cards.forEach(card => {
                if (!savedOrder.includes(card.getAttribute('data-id'))) {
                    todoGrid.appendChild(card);
                }
            });
        }
        
        new Sortable(todoGrid, {
            animation: 200,
            handle: ".drag-handle",
            ghostClass: "sortable-ghost",
            onSort: function () {
                const order = Array.from(todoGrid.children).map(card => card.getAttribute('data-id'));
                localStorage.setItem(storageKey, JSON.stringify(order));
            }
        });
    });
    
    // Auto hide alert after 5 seconds
    setTimeout(() => {
        const alert = document.querySelector('.alert-floating');
        if (alert) {
            alert.style.animation = 'slideOutRight 0.3s ease';
            setTimeout(() => alert.remove(), 300);
        }
    }, 5000);
    </script>
</body>
</html>