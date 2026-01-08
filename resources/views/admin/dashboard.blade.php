 <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Admin Dashboard - E-Commerce</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --primary-color: #4361ee;
            --primary-dark: #3a56d4;
            --secondary-color: #7209b7;
            --accent-color: #4cc9f0;
            --success-color: #2ecc71;
            --warning-color: #f39c12;
            --danger-color: #e74c3c;
            --light-color: #f8f9fa;
            --dark-color: #212529;
            --gray-color: #6c757d;
            --light-gray: #e9ecef;
            --border-radius: 12px;
            --border-radius-sm: 8px;
            --box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            --box-shadow-lg: 0 10px 40px rgba(0, 0, 0, 0.12);
            --transition: all 0.3s ease;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: #f5f7fb;
            color: var(--dark-color);
            line-height: 1.6;
            min-height: 100vh;
            overflow-x: hidden;
        }

        .dashboard-container {
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar Styles */
        .sidebar {
            width: 260px;
            background: linear-gradient(180deg, #1a1a2e 0%, #16213e 100%);
            color: white;
            padding: 25px 0;
            display: flex;
            flex-direction: column;
            position: fixed;
            height: 100vh;
            z-index: 100;
            box-shadow: 4px 0 20px rgba(0, 0, 0, 0.1);
            transition: var(--transition);
        }

        .sidebar-header {
            padding: 0 25px 25px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            margin-bottom: 25px;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 5px;
        }

        .logo-icon {
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
        }

        .logo-text {
            font-size: 22px;
            font-weight: 700;
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(to right, #fff, #a5b4fc);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .logo-subtitle {
            font-size: 12px;
            color: rgba(255, 255, 255, 0.6);
            margin-left: 52px;
        }

        .sidebar-nav {
            flex: 1;
            overflow-y: auto;
            padding: 0 15px;
        }

        .nav-section {
            margin-bottom: 25px;
        }

        .nav-title {
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: rgba(255, 255, 255, 0.5);
            margin-bottom: 15px;
            padding: 0 10px;
        }

        .nav-item {
            display: flex;
            align-items: center;
            padding: 12px 15px;
            border-radius: 10px;
            color: rgba(255, 255, 255, 0.8);
            text-decoration: none;
            margin-bottom: 5px;
            transition: var(--transition);
            position: relative;
        }

        .nav-item:hover {
            background-color: rgba(255, 255, 255, 0.1);
            color: white;
            transform: translateX(5px);
        }

        .nav-item.active {
            background: linear-gradient(90deg, rgba(67, 97, 238, 0.2) 0%, rgba(114, 9, 183, 0.2) 100%);
            color: white;
            border-left: 4px solid var(--primary-color);
        }

        .nav-icon {
            width: 24px;
            height: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 12px;
            font-size: 18px;
        }

        .nav-text {
            font-size: 15px;
            font-weight: 500;
        }

        .nav-badge {
            margin-left: auto;
            background-color: var(--primary-color);
            color: white;
            font-size: 11px;
            padding: 2px 8px;
            border-radius: 20px;
            font-weight: 600;
        }

        .sidebar-footer {
            padding: 20px 25px 0;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            margin-top: 20px;
        }

        .user-profile {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .user-avatar {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            font-size: 18px;
        }

        .user-info h4 {
            font-size: 15px;
            font-weight: 600;
            margin-bottom: 3px;
        }

        .user-info p {
            font-size: 12px;
            color: rgba(255, 255, 255, 0.6);
        }

        /* Main Content Styles */
        .main-content {
            flex: 1;
            margin-left: 260px;
            padding: 25px;
            transition: var(--transition);
        }

        .top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            background-color: white;
            padding: 18px 25px;
            border-radius: var(--border-radius);
            box-shadow: var(--box-shadow);
        }

        .page-title h1 {
            font-size: 24px;
            font-weight: 700;
            color: var(--dark-color);
            font-family: 'Poppins', sans-serif;
        }

        .page-title p {
            font-size: 14px;
            color: var(--gray-color);
            margin-top: 5px;
        }

        .top-bar-actions {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .search-box {
            position: relative;
        }

        .search-box input {
            padding: 12px 20px 12px 45px;
            border: 1px solid var(--light-gray);
            border-radius: var(--border-radius);
            width: 280px;
            font-size: 15px;
            transition: var(--transition);
        }

        .search-box input:focus {
            outline: none;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.15);
        }

        .search-icon {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--gray-color);
            font-size: 18px;
        }

        .notification-btn {
            position: relative;
            background: none;
            border: none;
            font-size: 20px;
            color: var(--gray-color);
            cursor: pointer;
            width: 45px;
            height: 45px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: var(--transition);
        }

        .notification-btn:hover {
            background-color: var(--light-gray);
            color: var(--dark-color);
        }

        .notification-badge {
            position: absolute;
            top: 5px;
            right: 5px;
            width: 8px;
            height: 8px;
            background-color: var(--danger-color);
            border-radius: 50%;
            border: 2px solid white;
        }

        /* Welcome Banner */
        .welcome-banner {
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%);
            border-radius: var(--border-radius);
            color: white;
            padding: 30px;
            margin-bottom: 30px;
            position: relative;
            overflow: hidden;
            box-shadow: var(--box-shadow-lg);
        }

        .welcome-banner::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -10%;
            width: 300px;
            height: 300px;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 50%;
        }

        .welcome-content {
            position: relative;
            z-index: 1;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 20px;
        }

        .welcome-text h2 {
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 10px;
            font-family: 'Poppins', sans-serif;
        }

        .welcome-text p {
            color: rgba(255, 255, 255, 0.8);
            max-width: 500px;
        }

        .revenue-card {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border-radius: var(--border-radius-sm);
            padding: 20px;
            min-width: 250px;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .revenue-label {
            font-size: 14px;
            color: rgba(255, 255, 255, 0.7);
            margin-bottom: 8px;
        }

        .revenue-amount {
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 5px;
        }

        .revenue-subtext {
            font-size: 13px;
            color: rgba(255, 255, 255, 0.6);
        }

        /* Stats Cards */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background-color: white;
            border-radius: var(--border-radius);
            padding: 25px;
            box-shadow: var(--box-shadow);
            transition: var(--transition);
            border: 1px solid var(--light-gray);
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--box-shadow-lg);
        }

        .stat-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 20px;
        }

        .stat-icon {
            width: 50px;
            height: 50px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
        }

        .stat-icon.users {
            background-color: rgba(67, 97, 238, 0.1);
            color: var(--primary-color);
        }

        .stat-icon.customers {
            background-color: rgba(46, 204, 113, 0.1);
            color: var(--success-color);
        }

        .stat-icon.products {
            background-color: rgba(243, 156, 18, 0.1);
            color: var(--warning-color);
        }

        .stat-icon.orders {
            background-color: rgba(155, 89, 182, 0.1);
            color: #9b59b6;
        }

        .stat-trend {
            font-size: 14px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .trend-up {
            color: var(--success-color);
        }

        .trend-down {
            color: var(--danger-color);
        }

        .stat-value {
            font-size: 32px;
            font-weight: 700;
            color: var(--dark-color);
            margin-bottom: 5px;
        }

        .stat-label {
            font-size: 14px;
            color: var(--gray-color);
        }

        /* Main Content Grid */
        .content-grid {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 25px;
        }

        @media (max-width: 1200px) {
            .content-grid {
                grid-template-columns: 1fr;
            }
        }

        /* Products Table */
        .card {
            background-color: white;
            border-radius: var(--border-radius);
            box-shadow: var(--box-shadow);
            overflow: hidden;
            border: 1px solid var(--light-gray);
        }

        .card-header {
            padding: 25px 25px 15px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid var(--light-gray);
        }

        .card-title {
            font-size: 18px;
            font-weight: 700;
            color: var(--dark-color);
            font-family: 'Poppins', sans-serif;
        }

        .card-subtitle {
            font-size: 14px;
            color: var(--gray-color);
            margin-top: 5px;
        }

        .card-actions {
            display: flex;
            gap: 10px;
        }

        .btn {
            padding: 10px 20px;
            border-radius: var(--border-radius-sm);
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
            border: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-family: 'Inter', sans-serif;
        }

        .btn-primary {
            background: linear-gradient(to right, var(--primary-color), var(--secondary-color));
            color: white;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(67, 97, 238, 0.3);
        }

        .btn-secondary {
            background-color: var(--light-gray);
            color: var(--dark-color);
        }

        .btn-secondary:hover {
            background-color: #dee2e6;
        }

        .btn-success {
            background-color: var(--success-color);
            color: white;
        }

        .btn-success:hover {
            background-color: #27ae60;
            transform: translateY(-2px);
        }

        .card-body {
            padding: 25px;
        }

        .table-container {
            overflow-x: auto;
        }

        .table {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;
        }

        .table thead {
            background-color: #f8f9fa;
        }

        .table th {
            padding: 15px 20px;
            text-align: left;
            font-weight: 600;
            color: var(--dark-color);
            border-bottom: 1px solid var(--light-gray);
            white-space: nowrap;
        }

        .table td {
            padding: 15px 20px;
            border-bottom: 1px solid var(--light-gray);
            vertical-align: middle;
        }

        .table tbody tr {
            transition: var(--transition);
        }

        .table tbody tr:hover {
            background-color: #f8f9fa;
        }

        .product-cell {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .product-image {
            width: 50px;
            height: 50px;
            border-radius: 8px;
            object-fit: cover;
            background-color: #f8f9fa;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--gray-color);
            font-size: 20px;
        }

        .product-info h4 {
            font-weight: 600;
            margin-bottom: 5px;
        }

        .product-info p {
            font-size: 13px;
            color: var(--gray-color);
        }

        .status-badge {
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            display: inline-block;
        }

        .status-active {
            background-color: rgba(46, 204, 113, 0.1);
            color: var(--success-color);
        }

        .status-low {
            background-color: rgba(243, 156, 18, 0.1);
            color: var(--warning-color);
        }

        .status-out {
            background-color: rgba(231, 76, 60, 0.1);
            color: var(--danger-color);
        }

        .action-buttons {
            display: flex;
            gap: 8px;
        }

        .btn-icon {
            width: 36px;
            height: 36px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: none;
            border: 1px solid var(--light-gray);
            color: var(--gray-color);
            cursor: pointer;
            transition: var(--transition);
        }

        .btn-icon:hover {
            background-color: var(--light-gray);
            color: var(--dark-color);
        }

        .btn-edit:hover {
            background-color: rgba(67, 97, 238, 0.1);
            color: var(--primary-color);
            border-color: var(--primary-color);
        }

        .btn-delete:hover {
            background-color: rgba(231, 76, 60, 0.1);
            color: var(--danger-color);
            border-color: var(--danger-color);
        }

        /* Orders Summary */
        .orders-summary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            border-radius: var(--border-radius);
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .orders-summary h3 {
            font-size: 22px;
            font-weight: 700;
            margin-bottom: 10px;
            font-family: 'Poppins', sans-serif;
        }

        .orders-summary p {
            color: rgba(255, 255, 255, 0.8);
            margin-bottom: 25px;
            font-size: 14px;
        }

        .orders-stats {
            display: flex;
            gap: 20px;
            margin-bottom: 30px;
        }

        .order-stat {
            text-align: center;
            flex: 1;
        }

        .order-stat-value {
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 5px;
        }

        .order-stat-label {
            font-size: 13px;
            color: rgba(255, 255, 255, 0.7);
        }

        .btn-outline-light {
            background: transparent;
            border: 2px solid rgba(255, 255, 255, 0.3);
            color: white;
            align-self: flex-start;
        }

        .btn-outline-light:hover {
            background: rgba(255, 255, 255, 0.1);
            border-color: white;
        }

        /* Quick Actions */
        .quick-actions {
            margin-top: 30px;
        }

        .quick-actions-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
        }

        .action-card {
            background-color: white;
            border-radius: var(--border-radius);
            padding: 25px;
            text-align: center;
            box-shadow: var(--box-shadow);
            transition: var(--transition);
            border: 1px solid var(--light-gray);
        }

        .action-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--box-shadow-lg);
            border-color: var(--primary-color);
        }

        .action-icon {
            width: 60px;
            height: 60px;
            border-radius: 12px;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            margin: 0 auto 20px;
        }

        .action-title {
            font-size: 16px;
            font-weight: 600;
            margin-bottom: 10px;
            color: var(--dark-color);
        }

        .action-desc {
            font-size: 13px;
            color: var(--gray-color);
            margin-bottom: 20px;
        }

        /* Responsive */
        @media (max-width: 1024px) {
            .sidebar {
                transform: translateX(-100%);
            }
            
            .sidebar.active {
                transform: translateX(0);
            }
            
            .main-content {
                margin-left: 0;
                padding: 20px;
            }
            
            .menu-toggle {
                display: block;
            }
        }

        @media (max-width: 768px) {
            .top-bar {
                flex-direction: column;
                align-items: flex-start;
                gap: 20px;
            }
            
            .search-box input {
                width: 100%;
            }

            .top-bar-actions {
                width: 100%;
                justify-content: space-between;
            }
            
            .welcome-content {
                flex-direction: column;
                align-items: flex-start;
            }
            
            .revenue-card {
                width: 100%;
            }
            
            .stats-grid {
                grid-template-columns: 1fr;
            }
            
            .content-grid {
                grid-template-columns: 1fr;
            }
            
            .quick-actions-grid {
                grid-template-columns: 1fr;
            }
            
            .main-content {
                padding: 15px;
            }
        }

        @media (max-width: 576px) {
            .stats-grid {
                grid-template-columns: 1fr;
            }
            
            .quick-actions-grid {
                grid-template-columns: 1fr;
            }
            
            .card-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }
            
            .card-actions {
                width: 100%;
            }
            
            .btn {
                flex: 1;
                justify-content: center;
            }
        }

        /* Menu Toggle Button (for mobile) */
        .menu-toggle {
            display: none;
            background: none;
            border: none;
            font-size: 24px;
            color: var(--dark-color);
            cursor: pointer;
            width: 45px;
            height: 45px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: var(--transition);
        }

        .menu-toggle:hover {
            background-color: var(--light-gray);
        }

        @media (max-width: 1024px) {
            .menu-toggle {
                display: flex;
            }
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 50px 20px;
        }

        .empty-state-icon {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            background-color: #f8f9fa;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 32px;
            color: var(--gray-color);
            margin: 0 auto 20px;
        }

        .empty-state h4 {
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 10px;
            color: var(--dark-color);
        }

        .empty-state p {
            color: var(--gray-color);
            max-width: 400px;
            margin: 0 auto 25px;
        }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="sidebar-header">
                <div class="logo">
                    <div class="logo-icon">
                        <i class="fas fa-mobile-alt"></i>
                    </div>
                    <div class="logo-text">PhoneStore</div>
                </div>
                <div class="logo-subtitle">Admin Dashboard</div>
            </div>

            <nav class="sidebar-nav">
                <div class="nav-section">
                    <div class="nav-title">Main</div>
                    <a href="#" class="nav-item active">
                        <div class="nav-icon">
                            <i class="fas fa-home"></i>
                        </div>
                        <div class="nav-text">Dashboard</div>
                    </a>
                    <a href="#" class="nav-item">
                        <div class="nav-icon">
                            <i class="fas fa-chart-line"></i>
                        </div>
                        <div class="nav-text">Analytics</div>
                    </a>
                    <a href="{{ route('admin.orders.index') }}" class="nav-item">
                        <div class="nav-icon">
                            <i class="fas fa-shopping-cart"></i>
                        </div>
                        <div class="nav-text">Orders</div>
                        <span class="nav-badge">5</span>
                    </a>
                </div>

                <div class="nav-section">
                    <div class="nav-title">Management</div>
                    <a href="#" class="nav-item">
                        <div class="nav-icon">
                            <i class="fas fa-box"></i>
                        </div>
                        <div class="nav-text">Products</div>
                        <span class="nav-badge">{{ $totalProducts ?? 0 }}</span>
                    </a>
                    <a href="#" class="nav-item">
                        <div class="nav-icon">
                            <i class="fas fa-users"></i>
                        </div>
                        <div class="nav-text">Customers</div>
                        <span class="nav-badge">{{ $totalCustomers ?? 0 }}</span>
                    </a>
                    <a href="#" class="nav-item">
                        <div class="nav-icon">
                            <i class="fas fa-tags"></i>
                        </div>
                        <div class="nav-text">Categories</div>
                    </a>
                    <a href="#" class="nav-item">
                        <div class="nav-icon">
                            <i class="fas fa-image"></i>
                        </div>
                        <div class="nav-text">Media Gallery</div>
                    </a>
                    <a href="{{ route('admin.chat.index') }}" class="nav-item">
                        <div class="nav-icon">
                            <i class="fas fa-comments"></i>
                        </div>
                        <div class="nav-text">Chat Pelanggan</div>
                    </a>
                </div>

                <div class="nav-section">
                    <div class="nav-title">Settings</div>
                    <a href="#" class="nav-item">
                        <div class="nav-icon">
                            <i class="fas fa-cog"></i>
                        </div>
                        <div class="nav-text">Settings</div>
                    </a>
                    <a href="#" class="nav-item">
                        <div class="nav-icon">
                            <i class="fas fa-user-shield"></i>
                        </div>
                        <div class="nav-text">Admin Users</div>
                    </a>
                    <a href="#" class="nav-item">
                        <div class="nav-icon">
                            <i class="fas fa-file-invoice"></i>
                        </div>
                        <div class="nav-text">Reports</div>
                    </a>
                </div>
            </nav>

            <div class="sidebar-footer">
                <div class="user-profile">
                    <div class="user-avatar">
                        <i class="fas fa-user"></i>
                    </div>
                    <div class="user-info">
                        <h4>Admin User</h4>
                        <p>Super Administrator</p>
                    </div>
                </div>

                <form method="POST" action="{{ route('logout') }}" style="margin-top: 15px;">
                    @csrf
                    <button type="submit" style="width: 100%; padding: 10px 14px; margin-top: 8px; border-radius: 8px; border: none; background: rgba(255,255,255,0.1); color: #fff; font-size: 14px; font-weight: 500; display: flex; align-items: center; justify-content: center; gap: 8px; cursor: pointer;">
                        <i class="fas fa-sign-out-alt"></i>
                        <span>Logout</span>
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <!-- Top Bar -->
            <div class="top-bar">
                <button class="menu-toggle" id="menuToggle">
                    <i class="fas fa-bars"></i>
                </button>
                
                <div class="page-title">
                    <h1>Dashboard Admin</h1>
                    <p>Selamat datang di panel admin PhoneStore</p>
                </div>

                <div class="top-bar-actions">
                    <div class="search-box">
                        <i class="fas fa-search search-icon"></i>
                        <input type="text" placeholder="Search products, customers, orders...">
                    </div>
                    
                    <button class="notification-btn">
                        <i class="fas fa-bell"></i>
                        <span class="notification-badge"></span>
                    </button>
                </div>
            </div>

            <!-- Welcome Banner -->
            <div class="welcome-banner">
                <div class="welcome-content">
                    <div class="welcome-text">
                        <h2>Selamat Datang, Admin!</h2>
                        <p>Pantau penjualan HP, kelola produk, dan lihat statistik pelanggan dalam satu dashboard yang terintegrasi.</p>
                    </div>
                    
                    <div class="revenue-card">
                        <div class="revenue-label">Total Pendapatan</div>
                        <div class="revenue-amount">Rp {{ number_format($totalRevenue ?? 0, 0, ',', '.') }}</div>
                        <div class="revenue-subtext">Dari {{ $totalOrders ?? 0 }} pesanan yang berhasil</div>
                    </div>
                </div>
            </div>

            <!-- Stats Cards -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-header">
                        <div class="stat-icon users">
                            <i class="fas fa-users"></i>
                        </div>
                        <div class="stat-trend trend-up">
                            <i class="fas fa-arrow-up"></i>
                            12.5%
                        </div>
                    </div>
                    <div class="stat-value">{{ $totalUsers ?? 0 }}</div>
                    <div class="stat-label">Total Pengguna</div>
                </div>

                <div class="stat-card">
                    <div class="stat-header">
                        <div class="stat-icon customers">
                            <i class="fas fa-user-tie"></i>
                        </div>
                        <div class="stat-trend trend-up">
                            <i class="fas fa-arrow-up"></i>
                            8.3%
                        </div>
                    </div>
                    <div class="stat-value">{{ $totalCustomers ?? 0 }}</div>
                    <div class="stat-label">Pelanggan Aktif</div>
                </div>

                <div class="stat-card">
                    <div class="stat-header">
                        <div class="stat-icon products">
                            <i class="fas fa-mobile-alt"></i>
                        </div>
                        <div class="stat-trend trend-up">
                            <i class="fas fa-arrow-up"></i>
                            5.2%
                        </div>
                    </div>
                    <div class="stat-value">{{ $totalProducts ?? 0 }}</div>
                    <div class="stat-label">Total Produk</div>
                </div>

                <div class="stat-card">
                    <div class="stat-header">
                        <div class="stat-icon orders">
                            <i class="fas fa-shopping-bag"></i>
                        </div>
                        <div class="stat-trend trend-up">
                            <i class="fas fa-arrow-up"></i>
                            15.7%
                        </div>
                    </div>
                    <div class="stat-value">{{ $totalOrders ?? 0 }}</div>
                    <div class="stat-label">Total Pesanan</div>
                </div>
            </div>

            <!-- Main Content Grid -->
            <div class="content-grid">
                <!-- Products Table -->
                <div class="card">
                    <div class="card-header">
                        <div>
                            <div class="card-title">Produk Terbaru</div>
                            <div class="card-subtitle">Daftar HP yang terakhir ditambahkan ke katalog</div>
                        </div>
                        <div class="card-actions">
                            <a href="{{ route('admin.products.create') }}" class="btn btn-primary">
                                <i class="fas fa-plus"></i>
                                Tambah Produk
                            </a>
                            <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">
                                Lihat Semua
                            </a>
                        </div>
                    </div>
                    
                    <div class="card-body">
                        @if (!empty($latestProducts) && $latestProducts->count())
                            <div class="table-container">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th>Produk</th>
                                            <th>Brand</th>
                                            <th>Harga</th>
                                            <th>Stok</th>
                                            <th>Status</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($latestProducts as $product)
                                            <tr>
                                                <td>
                                                    <div class="product-cell">
                                                        @if ($product->image_path)
                                                            <img src="{{ asset('storage/' . $product->image_path) }}" alt="{{ $product->name }}" class="product-image">
                                                        @else
                                                            <div class="product-image">
                                                                <i class="fas fa-mobile-alt"></i>
                                                            </div>
                                                        @endif
                                                        <div class="product-info">
                                                            <h4>{{ $product->name }}</h4>
                                                            <p>SKU: {{ $product->sku ?? 'N/A' }}</p>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>{{ $product->brand }}</td>
                                                <td>Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                                                <td>{{ $product->stock }}</td>
                                                <td>
                                                    @if ($product->stock > 10)
                                                        <span class="status-badge status-active">Tersedia</span>
                                                    @elseif ($product->stock > 0)
                                                        <span class="status-badge status-low">Terbatas</span>
                                                    @else
                                                        <span class="status-badge status-out">Habis</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    <div class="action-buttons">
                                                        <a href="{{ route('admin.products.edit', $product->id) }}" class="btn-icon btn-edit">
                                                            <i class="fas fa-edit"></i>
                                                        </a>
                                                        <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST" style="display:inline;">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="btn-icon btn-delete" onclick="return confirm('Hapus produk ini?');">
                                                                <i class="fas fa-trash"></i>
                                                            </button>
                                                        </form>
                                                        <button type="button"
                                                            class="btn-icon"
                                                            style="border-color: #d1d5db;"
                                                            data-spec-name="{{ $product->name }}"
                                                            data-spec-brand="{{ $product->brand }}"
                                                            data-spec-price="Rp {{ number_format($product->price, 0, ',', '.') }}"
                                                            data-spec-stock="{{ $product->stock }} unit"
                                                            data-spec-description="{{ $product->description ?? 'Belum ada deskripsi spesifikasi.' }}">
                                                            <i class="fas fa-list"></i>
                                                        </button>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="empty-state">
                                <div class="empty-state-icon">
                                    <i class="fas fa-box-open"></i>
                                </div>
                                <h4>Belum ada produk</h4>
                                <p>Mulai dengan menambahkan produk pertama Anda ke katalog toko.</p>
                                <a href="{{ route('admin.products.create') }}" class="btn btn-primary">
                                    <i class="fas fa-plus"></i>
                                    Tambah Produk Pertama
                                </a>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Orders Summary -->
                <div class="orders-summary">
                    <h3>Ringkasan Pesanan</h3>
                    <p>Lihat daftar lengkap pesanan pelanggan dan status pengiriman.</p>
                    
                    <div class="orders-stats">
                        <div class="order-stat">
                            <div class="order-stat-value">{{ $totalOrders ?? 0 }}</div>
                            <div class="order-stat-label">Total Pesanan</div>
                        </div>
                        <div class="order-stat">
                            <div class="order-stat-value">12</div>
                            <div class="order-stat-label">Pending</div>
                        </div>
                        <div class="order-stat">
                            <div class="order-stat-value">8</div>
                            <div class="order-stat-label">Dikirim</div>
                        </div>
                    </div>
                    
                    <a href="{{ route('admin.orders.index') }}" class="btn btn-outline-light">
                        <i class="fas fa-external-link-alt"></i>
                        Lihat Detail Pesanan
                    </a>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="quick-actions">
                <h2 style="font-size: 20px; font-weight: 600; margin-bottom: 20px; color: var(--dark-color);">Aksi Cepat</h2>
                
                <div class="quick-actions-grid">
                    <div class="action-card">
                        <div class="action-icon">
                            <i class="fas fa-plus-circle"></i>
                        </div>
                        <div class="action-title">Tambah Produk Baru</div>
                        <div class="action-desc">Tambahkan HP baru ke katalog toko</div>
                        <a href="{{ route('admin.products.create') }}" class="btn btn-primary" style="width: 100%;">
                            Tambah Sekarang
                        </a>
                    </div>
                    
                    <div class="action-card">
                        <div class="action-icon">
                            <i class="fas fa-image"></i>
                        </div>
                        <div class="action-title">Upload Gambar</div>
                        <div class="action-desc">Upload foto produk ke media gallery</div>
                        <button class="btn btn-success" style="width: 100%;">
                            Upload Gambar
                        </button>
                    </div>
                    
                    <div class="action-card">
                        <div class="action-icon">
                            <i class="fas fa-chart-bar"></i>
                        </div>
                        <div class="action-title">Laporan Penjualan</div>
                        <div class="action-desc">Lihat laporan penjualan bulan ini</div>
                        <button class="btn btn-secondary" style="width: 100%;">
                            Lihat Laporan
                        </button>
                    </div>
                    
                    <div class="action-card">
                        <div class="action-icon">
                            <i class="fas fa-cog"></i>
                        </div>
                        <div class="action-title">Pengaturan</div>
                        <div class="action-desc">Kelola pengaturan toko dan sistem</div>
                        <button class="btn btn-secondary" style="width: 100%;">
                            Buka Pengaturan
                        </button>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <!-- Modal Spesifikasi Produk (Dashboard Admin) -->
    <div id="dashboardSpecModal" class="spec-modal-backdrop">
        <div class="spec-modal">
            <div class="spec-modal-header">
                <div>
                    <div class="spec-modal-title" id="dashSpecTitle">Spesifikasi Produk</div>
                    <div style="font-size:12px; color:#6b7280;" id="dashSpecBrand"></div>
                </div>
                <button type="button" class="spec-modal-close" id="dashSpecClose">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="spec-modal-body">
                <dl>
                    <dt>Nama Produk</dt>
                    <dd id="dashSpecName">-</dd>

                    <dt>Harga</dt>
                    <dd id="dashSpecPrice">-</dd>

                    <dt>Stok</dt>
                    <dd id="dashSpecStock">-</dd>

                    <dt>Deskripsi / Spesifikasi</dt>
                    <dd id="dashSpecDescription">-</dd>
                </dl>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Mobile menu toggle
            const menuToggle = document.getElementById('menuToggle');
            const sidebar = document.querySelector('.sidebar');
            
            menuToggle.addEventListener('click', function() {
                sidebar.classList.toggle('active');
            });
            
            // Close sidebar when clicking outside on mobile
            document.addEventListener('click', function(event) {
                if (window.innerWidth <= 1024) {
                    if (!sidebar.contains(event.target) && !menuToggle.contains(event.target)) {
                        sidebar.classList.remove('active');
                    }
                }
            });
            
            // Table row click for mobile
            const tableRows = document.querySelectorAll('.table tbody tr');
            tableRows.forEach(row => {
                row.addEventListener('click', function(e) {
                    // Don't trigger if clicking on action buttons
                    if (!e.target.closest('.action-buttons')) {
                        console.log('View product details');
                        // Here you would typically navigate to product details
                    }
                });
            });
            
            // Update notification badge
            function updateNotificationBadge() {
                // Simulate new notifications
                const badge = document.querySelector('.notification-badge');
                const hasNotifications = Math.random() > 0.5;
                
                if (hasNotifications) {
                    badge.style.display = 'block';
                } else {
                    badge.style.display = 'none';
                }
            }
            
            // Update stats with animation
            function animateStats() {
                const statValues = document.querySelectorAll('.stat-value');
                statValues.forEach(value => {
                    const originalValue = value.textContent;
                    const numValue = parseInt(originalValue.replace(/,/g, ''));
                    
                    // Reset to 0
                    value.textContent = '0';
                    
                    // Animate to actual value
                    let current = 0;
                    const increment = Math.ceil(numValue / 30);
                    const timer = setInterval(() => {
                        current += increment;
                        if (current >= numValue) {
                            value.textContent = originalValue;
                            clearInterval(timer);
                        } else {
                            value.textContent = current.toLocaleString();
                        }
                    }, 50);
                });
            }
            
            // Initialize animations
            setTimeout(animateStats, 500);
            updateNotificationBadge();
            
            // Simulate live updates every 30 seconds
            setInterval(updateNotificationBadge, 30000);

            // Dashboard product specs modal
            const dashSpecModal = document.getElementById('dashboardSpecModal');
            const dashSpecClose = document.getElementById('dashSpecClose');
            const dashSpecName = document.getElementById('dashSpecName');
            const dashSpecBrand = document.getElementById('dashSpecBrand');
            const dashSpecPrice = document.getElementById('dashSpecPrice');
            const dashSpecStock = document.getElementById('dashSpecStock');
            const dashSpecDescription = document.getElementById('dashSpecDescription');

            function openDashSpecModal(btn) {
                dashSpecName.textContent = btn.getAttribute('data-spec-name') || '-';
                dashSpecBrand.textContent = 'Brand: ' + (btn.getAttribute('data-spec-brand') || '-');
                dashSpecPrice.textContent = btn.getAttribute('data-spec-price') || '-';
                dashSpecStock.textContent = btn.getAttribute('data-spec-stock') || '-';
                dashSpecDescription.textContent = btn.getAttribute('data-spec-description') || '-';
                dashSpecModal.classList.add('active');
            }

            document.querySelectorAll('button[data-spec-name]').forEach(btn => {
                btn.addEventListener('click', function() {
                    openDashSpecModal(this);
                });
            });

            dashSpecClose.addEventListener('click', function() {
                dashSpecModal.classList.remove('active');
            });

            dashSpecModal.addEventListener('click', function(e) {
                if (e.target === dashSpecModal) {
                    dashSpecModal.classList.remove('active');
                }
            });
        });
    </script>
</body>
</html>