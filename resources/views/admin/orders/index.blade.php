<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    {{ __('Daftar Pesanan') }}
                </h2>
                <p class="text-sm text-gray-600 mt-1">Kelola semua pesanan pelanggan dari sini</p>
            </div>
            <div class="flex gap-3">
                <button onclick="printOrders()" class="inline-flex items-center px-4 py-2 bg-gray-100 border border-gray-300 rounded-lg font-semibold text-sm text-gray-700 uppercase tracking-widest hover:bg-gray-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500 transition-colors">
                    <i class="fas fa-print mr-2"></i>
                    Print
                </button>
                <button onclick="exportOrders()" class="inline-flex items-center px-4 py-2 bg-blue-50 border border-blue-200 rounded-lg font-semibold text-sm text-blue-700 uppercase tracking-widest hover:bg-blue-100 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors">
                    <i class="fas fa-download mr-2"></i>
                    Export
                </button>
            </div>
        </div>
    </x-slot>

    <!-- Tambahkan CSS kustom -->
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

        .orders-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 20px;
        }

        /* Summary Cards */
        .summary-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .summary-card {
            background-color: white;
            border-radius: var(--border-radius);
            padding: 25px;
            box-shadow: var(--box-shadow);
            border: 1px solid var(--light-gray);
            transition: var(--transition);
            cursor: pointer;
        }

        .summary-card:hover {
            transform: translateY(-3px);
            box-shadow: var(--box-shadow-lg);
        }

        .summary-card.pending {
            border-left: 4px solid #f39c12;
        }

        .summary-card.accepted {
            border-left: 4px solid #3498db;
        }

        .summary-card.shipped {
            border-left: 4px solid #9b59b6;
        }

        .summary-card.completed {
            border-left: 4px solid #2ecc71;
        }

        .summary-card.cancelled {
            border-left: 4px solid #e74c3c;
        }

        .summary-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }

        .summary-icon {
            width: 50px;
            height: 50px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
        }

        .summary-icon.pending {
            background-color: rgba(243, 156, 18, 0.1);
            color: #f39c12;
        }

        .summary-icon.accepted {
            background-color: rgba(52, 152, 219, 0.1);
            color: #3498db;
        }

        .summary-icon.shipped {
            background-color: rgba(155, 89, 182, 0.1);
            color: #9b59b6;
        }

        .summary-icon.completed {
            background-color: rgba(46, 204, 113, 0.1);
            color: #2ecc71;
        }

        .summary-icon.cancelled {
            background-color: rgba(231, 76, 60, 0.1);
            color: #e74c3c;
        }

        .summary-value {
            font-size: 28px;
            font-weight: 700;
            color: var(--dark-color);
            margin-bottom: 5px;
        }

        .summary-label {
            font-size: 14px;
            color: var(--gray-color);
        }

        .summary-change {
            font-size: 12px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .change-up {
            color: var(--success-color);
        }

        .change-down {
            color: var(--danger-color);
        }

        /* Filters Card */
        .filters-card {
            background-color: white;
            border-radius: var(--border-radius);
            padding: 25px;
            margin-bottom: 30px;
            box-shadow: var(--box-shadow);
            border: 1px solid var(--light-gray);
        }

        .filters-title {
            font-size: 18px;
            font-weight: 700;
            margin-bottom: 20px;
            color: var(--dark-color);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .filters-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
        }

        .filter-group {
            margin-bottom: 15px;
        }

        .filter-label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            font-size: 14px;
            color: var(--dark-color);
        }

        .filter-input, .filter-select {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid var(--light-gray);
            border-radius: var(--border-radius-sm);
            font-size: 14px;
            background-color: white;
            transition: var(--transition);
        }

        .filter-input:focus, .filter-select:focus {
            outline: none;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.15);
        }

        .filter-actions {
            display: flex;
            gap: 10px;
            margin-top: 20px;
            padding-top: 20px;
            border-top: 1px solid var(--light-gray);
        }

        .btn {
            padding: 12px 24px;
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

        /* Orders Table Card */
        .orders-card {
            background-color: white;
            border-radius: var(--border-radius);
            overflow: hidden;
            box-shadow: var(--box-shadow);
            border: 1px solid var(--light-gray);
        }

        .card-header {
            padding: 25px;
            border-bottom: 1px solid var(--light-gray);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .card-title {
            font-size: 20px;
            font-weight: 700;
            color: var(--dark-color);
        }

        .card-actions {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .refresh-btn {
            background: none;
            border: none;
            font-size: 18px;
            color: var(--gray-color);
            cursor: pointer;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: var(--transition);
        }

        .refresh-btn:hover {
            background-color: var(--light-gray);
            color: var(--dark-color);
        }

        /* Table Styling */
        .table-container {
            overflow-x: auto;
        }

        .orders-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;
        }

        .orders-table thead {
            background-color: #f8f9fa;
        }

        .orders-table th {
            padding: 18px 20px;
            text-align: left;
            font-weight: 600;
            color: var(--dark-color);
            border-bottom: 1px solid var(--light-gray);
            white-space: nowrap;
            position: relative;
        }

        .sortable {
            cursor: pointer;
            user-select: none;
        }

        .sortable:hover {
            background-color: #f0f4ff;
        }

        .sort-icon {
            margin-left: 5px;
            color: var(--gray-color);
            font-size: 12px;
        }

        .orders-table td {
            padding: 18px 20px;
            border-bottom: 1px solid var(--light-gray);
            vertical-align: middle;
        }

        .orders-table tbody tr {
            transition: var(--transition);
        }

        .orders-table tbody tr:hover {
            background-color: #f8f9fa;
        }

        /* Order ID */
        .order-id {
            font-weight: 600;
            color: var(--primary-color);
            font-family: 'Courier New', monospace;
            font-size: 13px;
        }

        .order-date {
            font-size: 12px;
            color: var(--gray-color);
            margin-top: 3px;
        }

        /* Customer Info */
        .customer-cell {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .customer-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            color: white;
            font-size: 16px;
        }

        .customer-info h4 {
            font-weight: 600;
            margin-bottom: 3px;
        }

        .customer-info p {
            font-size: 12px;
            color: var(--gray-color);
        }

        /* Product Info */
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
        }

        .product-info h4 {
            font-weight: 600;
            margin-bottom: 5px;
            font-size: 14px;
        }

        .product-info p {
            font-size: 12px;
            color: var(--gray-color);
        }

        /* Price */
        .price-cell {
            font-weight: 700;
            color: var(--dark-color);
        }

        /* Status Badge */
        .status-badge {
            padding: 8px 16px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            white-space: nowrap;
        }

        .status-pending {
            background-color: rgba(243, 156, 18, 0.1);
            color: #f39c12;
            border: 1px solid rgba(243, 156, 18, 0.2);
        }

        .status-accepted {
            background-color: rgba(52, 152, 219, 0.1);
            color: #3498db;
            border: 1px solid rgba(52, 152, 219, 0.2);
        }

        .status-shipped {
            background-color: rgba(155, 89, 182, 0.1);
            color: #9b59b6;
            border: 1px solid rgba(155, 89, 182, 0.2);
        }

        .status-completed {
            background-color: rgba(46, 204, 113, 0.1);
            color: #2ecc71;
            border: 1px solid rgba(46, 204, 113, 0.2);
        }

        .status-cancelled {
            background-color: rgba(231, 76, 60, 0.1);
            color: #e74c3c;
            border: 1px solid rgba(231, 76, 60, 0.2);
        }

        /* Action Buttons */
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
            transform: translateY(-2px);
        }

        .btn-view:hover {
            background-color: rgba(67, 97, 238, 0.1);
            color: var(--primary-color);
            border-color: var(--primary-color);
        }

        .btn-edit:hover {
            background-color: rgba(52, 152, 219, 0.1);
            color: #3498db;
            border-color: #3498db;
        }

        .btn-ship:hover {
            background-color: rgba(155, 89, 182, 0.1);
            color: #9b59b6;
            border-color: #9b59b6;
        }

        .btn-delete:hover {
            background-color: rgba(231, 76, 60, 0.1);
            color: var(--danger-color);
            border-color: var(--danger-color);
        }

        /* Status Update */
        .status-update {
            display: flex;
            gap: 8px;
            align-items: center;
        }

        .status-select {
            padding: 8px 12px;
            border: 2px solid var(--light-gray);
            border-radius: var(--border-radius-sm);
            font-size: 13px;
            background-color: white;
            cursor: pointer;
            min-width: 140px;
        }

        .status-select:focus {
            outline: none;
            border-color: var(--primary-color);
        }

        .update-btn {
            padding: 8px 16px;
            background-color: var(--primary-color);
            color: white;
            border: none;
            border-radius: var(--border-radius-sm);
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
        }

        .update-btn:hover {
            background-color: var(--primary-dark);
            transform: translateY(-1px);
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 60px 20px;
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

        /* Pagination */
        .pagination-container {
            padding: 25px;
            border-top: 1px solid var(--light-gray);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .pagination-info {
            font-size: 14px;
            color: var(--gray-color);
        }

        .pagination {
            display: flex;
            gap: 8px;
        }

        .page-btn {
            width: 40px;
            height: 40px;
            border: 2px solid var(--light-gray);
            border-radius: var(--border-radius-sm);
            background: white;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: var(--transition);
            font-weight: 600;
            font-size: 14px;
        }

        .page-btn:hover {
            border-color: var(--primary-color);
            color: var(--primary-color);
        }

        .page-btn.active {
            background-color: var(--primary-color);
            color: white;
            border-color: var(--primary-color);
        }

        .page-btn.disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }

        .page-btn.disabled:hover {
            border-color: var(--light-gray);
            color: inherit;
        }

        /* Quick Stats */
        .quick-stats {
            display: flex;
            gap: 15px;
            margin-bottom: 25px;
            flex-wrap: wrap;
        }

        .stat-badge {
            padding: 8px 16px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
            border: 2px solid transparent;
        }

        .stat-badge:hover {
            transform: translateY(-2px);
        }

        .stat-badge.all {
            background-color: #f8f9fa;
            color: var(--dark-color);
        }

        .stat-badge.all.active {
            background-color: var(--primary-color);
            color: white;
            border-color: var(--primary-color);
        }

        .stat-badge.pending {
            background-color: rgba(243, 156, 18, 0.1);
            color: #f39c12;
        }

        .stat-badge.pending.active {
            background-color: #f39c12;
            color: white;
            border-color: #f39c12;
        }

        .stat-badge.accepted {
            background-color: rgba(52, 152, 219, 0.1);
            color: #3498db;
        }

        .stat-badge.accepted.active {
            background-color: #3498db;
            color: white;
            border-color: #3498db;
        }

        .stat-badge.shipped {
            background-color: rgba(155, 89, 182, 0.1);
            color: #9b59b6;
        }

        .stat-badge.shipped.active {
            background-color: #9b59b6;
            color: white;
            border-color: #9b59b6;
        }

        .stat-badge.completed {
            background-color: rgba(46, 204, 113, 0.1);
            color: #2ecc71;
        }

        .stat-badge.completed.active {
            background-color: #2ecc71;
            color: white;
            border-color: #2ecc71;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .summary-cards {
                grid-template-columns: repeat(2, 1fr);
            }
            
            .filters-grid {
                grid-template-columns: 1fr;
            }
            
            .card-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }
            
            .card-actions {
                width: 100%;
                justify-content: space-between;
            }
            
            .pagination-container {
                flex-direction: column;
                gap: 15px;
                text-align: center;
            }
            
            .action-buttons {
                flex-wrap: wrap;
                justify-content: center;
            }
        }

        @media (max-width: 480px) {
            .summary-cards {
                grid-template-columns: 1fr;
            }
            
            .quick-stats {
                justify-content: center;
            }
        }
    </style>

    <!-- Tambahkan Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <div class="orders-container">
        <!-- Summary Cards -->
        <div class="summary-cards">
            <div class="summary-card pending" onclick="filterByStatus('pending')">
                <div class="summary-header">
                    <div class="summary-icon pending">
                        <i class="fas fa-clock"></i>
                    </div>
                    <div class="summary-change change-up">
                        <i class="fas fa-arrow-up"></i>
                        12%
                    </div>
                </div>
                <div class="summary-value">{{ $pendingCount ?? 0 }}</div>
                <div class="summary-label">Menunggu Konfirmasi</div>
            </div>

            <div class="summary-card accepted" onclick="filterByStatus('accepted')">
                <div class="summary-header">
                    <div class="summary-icon accepted">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <div class="summary-change change-up">
                        <i class="fas fa-arrow-up"></i>
                        8%
                    </div>
                </div>
                <div class="summary-value">{{ $acceptedCount ?? 0 }}</div>
                <div class="summary-label">Diterima & Diproses</div>
            </div>

            <div class="summary-card shipped" onclick="filterByStatus('shipped')">
                <div class="summary-header">
                    <div class="summary-icon shipped">
                        <i class="fas fa-shipping-fast"></i>
                    </div>
                    <div class="summary-change change-up">
                        <i class="fas fa-arrow-up"></i>
                        15%
                    </div>
                </div>
                <div class="summary-value">{{ $shippedCount ?? 0 }}</div>
                <div class="summary-label">Sedang Dikirim</div>
            </div>

            <div class="summary-card completed" onclick="filterByStatus('completed')">
                <div class="summary-header">
                    <div class="summary-icon completed">
                        <i class="fas fa-box-check"></i>
                    </div>
                    <div class="summary-change change-up">
                        <i class="fas fa-arrow-up"></i>
                        5%
                    </div>
                </div>
                <div class="summary-value">{{ $completedCount ?? 0 }}</div>
                <div class="summary-label">Selesai</div>
            </div>

            <div class="summary-card cancelled" onclick="filterByStatus('cancelled')">
                <div class="summary-header">
                    <div class="summary-icon cancelled">
                        <i class="fas fa-times-circle"></i>
                    </div>
                    <div class="summary-change change-down">
                        <i class="fas fa-arrow-down"></i>
                        3%
                    </div>
                </div>
                <div class="summary-value">{{ $cancelledCount ?? 0 }}</div>
                <div class="summary-label">Dibatalkan</div>
            </div>
        </div>

        <!-- Quick Stats -->
        <div class="quick-stats">
            <span class="stat-badge all {{ !request('status') ? 'active' : '' }}" onclick="clearStatusFilter()">Semua ({{ $orders->total() }})</span>
            <span class="stat-badge pending {{ request('status') == 'pending' ? 'active' : '' }}" onclick="filterByStatus('pending')">Pending ({{ $pendingCount ?? 0 }})</span>
            <span class="stat-badge accepted {{ request('status') == 'accepted' ? 'active' : '' }}" onclick="filterByStatus('accepted')">Diterima ({{ $acceptedCount ?? 0 }})</span>
            <span class="stat-badge shipped {{ request('status') == 'shipped' ? 'active' : '' }}" onclick="filterByStatus('shipped')">Dikirim ({{ $shippedCount ?? 0 }})</span>
            <span class="stat-badge completed {{ request('status') == 'completed' ? 'active' : '' }}" onclick="filterByStatus('completed')">Selesai ({{ $completedCount ?? 0 }})</span>
            <span class="stat-badge cancelled {{ request('status') == 'cancelled' ? 'active' : '' }}" onclick="filterByStatus('cancelled')">Dibatalkan ({{ $cancelledCount ?? 0 }})</span>
        </div>

        <!-- Filters Card -->
        <div class="filters-card">
            <div class="filters-title">
                <i class="fas fa-filter"></i>
                Filter Pesanan
            </div>
            
            <form method="GET" action="{{ route('admin.orders.index') }}" id="filterForm">
                <div class="filters-grid">
                    <div class="filter-group">
                        <label class="filter-label">Status</label>
                        <select name="status" class="filter-select">
                            <option value="">Semua Status</option>
                            <option value="pending" @selected(request('status') === 'pending')>Menunggu Konfirmasi</option>
                            <option value="accepted" @selected(request('status') === 'accepted')>Diterima</option>
                            <option value="shipped" @selected(request('status') === 'shipped')>Dikirim</option>
                            <option value="completed" @selected(request('status') === 'completed')>Selesai</option>
                            <option value="cancelled" @selected(request('status') === 'cancelled')>Dibatalkan</option>
                        </select>
                    </div>

                    <div class="filter-group">
                        <label class="filter-label">Pelanggan</label>
                        <input type="text" name="keyword" value="{{ request('keyword') }}" placeholder="Nama atau email" class="filter-input">
                    </div>

                    <div class="filter-group">
                        <label class="filter-label">Tanggal Mulai</label>
                        <input type="date" name="date_from" value="{{ request('date_from') }}" class="filter-input">
                    </div>

                    <div class="filter-group">
                        <label class="filter-label">Tanggal Akhir</label>
                        <input type="date" name="date_to" value="{{ request('date_to') }}" class="filter-input">
                    </div>
                </div>

                <div class="filter-actions">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-search"></i>
                        Terapkan Filter
                    </button>
                    <button type="button" onclick="resetFilters()" class="btn btn-secondary">
                        <i class="fas fa-redo"></i>
                        Reset Filter
                </div>

                <div class="summary-card completed" onclick="filterByStatus('completed')">
                    <div class="summary-header">
                        <div class="summary-icon completed">
                            <i class="fas fa-box-check"></i>
                        </div>
                        <div class="summary-change change-up">
                            <i class="fas fa-arrow-up"></i>
                            5%
                        </div>
                    </div>
                    <div class="summary-value">{{ $completedCount ?? 0 }}</div>
                    <div class="summary-label">Selesai</div>
                </div>

                <div class="summary-card cancelled" onclick="filterByStatus('cancelled')">
                    <div class="summary-header">
                        <div class="summary-icon cancelled">
                            <i class="fas fa-times-circle"></i>
                        </div>
                        <div class="summary-change change-down">
                            <i class="fas fa-arrow-down"></i>
                            3%
                        </div>
                    </div>
                    <div class="summary-value">{{ $cancelledCount ?? 0 }}</div>
                    <div class="summary-label">Dibatalkan</div>
                </div>
            </div>

            <!-- Quick Stats -->
            <div class="quick-stats">
                <span class="stat-badge all {{ !request('status') ? 'active' : '' }}" onclick="clearStatusFilter()">Semua ({{ $orders->total() }})</span>
                <span class="stat-badge pending {{ request('status') == 'pending' ? 'active' : '' }}" onclick="filterByStatus('pending')">Pending ({{ $pendingCount ?? 0 }})</span>
                <span class="stat-badge accepted {{ request('status') == 'accepted' ? 'active' : '' }}" onclick="filterByStatus('accepted')">Diterima ({{ $acceptedCount ?? 0 }})</span>
                <span class="stat-badge shipped {{ request('status') == 'shipped' ? 'active' : '' }}" onclick="filterByStatus('shipped')">Dikirim ({{ $shippedCount ?? 0 }})</span>
                <span class="stat-badge completed {{ request('status') == 'completed' ? 'active' : '' }}" onclick="filterByStatus('completed')">Selesai ({{ $completedCount ?? 0 }})</span>
                <span class="stat-badge cancelled {{ request('status') == 'cancelled' ? 'active' : '' }}" onclick="filterByStatus('cancelled')">Dibatalkan ({{ $cancelledCount ?? 0 }})</span>
            </div>

            <!-- Filters Card -->
            <div class="filters-card">
                <div class="filters-title">
                    <i class="fas fa-filter"></i>
                    Filter Pesanan
                </div>
                
                <form method="GET" action="{{ route('admin.orders.index') }}" id="filterForm">
                    <div class="filters-grid">
                        <div class="filter-group">
                            <label class="filter-label">Status</label>
                            <select name="status" class="filter-select">
                                <option value="">Semua Status</option>
                                <option value="pending" @selected(request('status') === 'pending')>Menunggu Konfirmasi</option>
                                <option value="accepted" @selected(request('status') === 'accepted')>Diterima</option>
                                <option value="shipped" @selected(request('status') === 'shipped')>Dikirim</option>
                                <option value="completed" @selected(request('status') === 'completed')>Selesai</option>
                                <option value="cancelled" @selected(request('status') === 'cancelled')>Dibatalkan</option>
                            </select>
                        </div>

                        <div class="filter-group">
                            <label class="filter-label">Pelanggan</label>
                            <input type="text" name="keyword" value="{{ request('keyword') }}" placeholder="Nama atau email" class="filter-input">
                        </div>

                        <div class="filter-group">
                            <label class="filter-label">Tanggal Mulai</label>
                            <input type="date" name="date_from" value="{{ request('date_from') }}" class="filter-input">
                        </div>

                        <div class="filter-group">
                            <label class="filter-label">Tanggal Akhir</label>
                            <input type="date" name="date_to" value="{{ request('date_to') }}" class="filter-input">
                        </div>
                    </div>

                    <div class="filter-actions">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-search"></i>
                            Terapkan Filter
                        </button>
                        <button type="button" onclick="resetFilters()" class="btn btn-secondary">
                            <i class="fas fa-redo"></i>
                            Reset Filter
                        </button>
                    </div>
                </form>
            </div>

            <!-- Orders Table Card -->
            <div class="orders-card">
                <div class="card-header">
                    <div class="card-title">
                        <i class="fas fa-shopping-bag mr-2"></i>
                        Daftar Pesanan
                        <span class="text-sm text-gray-500 ml-2">({{ $orders->total() }} pesanan ditemukan)</span>
                    </div>
                    <div class="card-actions">
                        <button class="refresh-btn" onclick="refreshTable()" title="Refresh">
                            <i class="fas fa-sync-alt"></i>
                        </button>
                    </div>
                </div>

                @if ($orders->count())
                    <div class="table-container">
                        <table class="orders-table">
                            <thead>
                                <tr>
                                    <th class="sortable" onclick="sortTable('id')">
                                        Order ID <i class="fas fa-sort sort-icon"></i>
                                    </th>
                                    <th class="sortable" onclick="sortTable('customer')">
                                        Pelanggan <i class="fas fa-sort sort-icon"></i>
                                    </th>
                                    <th>Produk</th>
                                    <th class="sortable" onclick="sortTable('quantity')">
                                        Qty <i class="fas fa-sort sort-icon"></i>
                                    </th>
                                    <th class="sortable" onclick="sortTable('total')">
                                        Total <i class="fas fa-sort sort-icon"></i>
                                    </th>
                                    <th>Pembayaran</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($orders as $order)
                                    <tr>
                                        <td>
                                            <div class="order-id">#{{ str_pad($order->id, 6, '0', STR_PAD_LEFT) }}</div>
                                            <div class="order-date">{{ $order->created_at->format('d/m/Y H:i') }}</div>
                                        </td>
                                        <td>
                                            <div class="customer-cell">
                                                <div class="customer-avatar">
                                                    {{ strtoupper(substr($order->user->name, 0, 1)) }}
                                                </div>
                                                <div class="customer-info">
                                                    <h4>{{ $order->user->name }}</h4>
                                                    <p>{{ $order->user->email }}</p>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="product-cell">
                                                @if ($order->product->image_path)
                                                    <img src="{{ asset('storage/'.$order->product->image_path) }}" alt="{{ $order->product->name }}" class="product-image">
                                                @else
                                                    <div class="product-image" style="display: flex; align-items: center; justify-content: center; color: var(--gray-color);">
                                                        <i class="fas fa-mobile-alt"></i>
                                                    </div>
                                                @endif
                                                <div class="product-info">
                                                    <h4>{{ $order->product->name }}</h4>
                                                    <p>{{ $order->product->brand }}</p>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="text-center font-semibold">{{ $order->quantity }}</td>
                                        @php
                                            $adminDisplayTotal = (!is_null($order->grand_total) && $order->grand_total > 0)
                                                ? $order->grand_total
                                                : $order->total_price;
                                        @endphp
                                        <td class="price-cell">Rp {{ number_format($adminDisplayTotal, 0, ',', '.') }}</td>
                                        <td>
                                            @php
                                                $paymentClasses = [
                                                    'unpaid' => 'status-pending',
                                                    'pending' => 'status-pending',
                                                    'paid' => 'status-completed',
                                                    'failed' => 'status-cancelled',
                                                ];

                                                $paymentTexts = [
                                                    'unpaid' => 'Belum dibayar',
                                                    'pending' => 'Menunggu konfirmasi',
                                                    'paid' => 'Sudah dibayar',
                                                    'failed' => 'Pembayaran gagal',
                                                ];
                                            @endphp
                                            <span class="status-badge {{ $paymentClasses[$order->payment_status] ?? 'status-pending' }}">
                                                {{ $paymentTexts[$order->payment_status] ?? ($order->payment_status ?: 'Belum dibayar') }}
                                            </span>
                                        </td>
                                        <td>
                                            @php
                                                $statusClasses = [
                                                    'pending' => 'status-pending',
                                                    'accepted' => 'status-accepted',
                                                    'shipped' => 'status-shipped',
                                                    'completed' => 'status-completed',
                                                    'cancelled' => 'status-cancelled',
                                                ];
                                                $statusIcons = [
                                                    'pending' => 'fas fa-clock',
                                                    'accepted' => 'fas fa-check-circle',
                                                    'shipped' => 'fas fa-shipping-fast',
                                                    'completed' => 'fas fa-box-check',
                                                    'cancelled' => 'fas fa-times-circle',
                                                ];
                                                $statusTexts = [
                                                    'pending' => 'Menunggu Konfirmasi',
                                                    'accepted' => 'Diterima',
                                                    'shipped' => 'Dikirim',
                                                    'completed' => 'Selesai',
                                                    'cancelled' => 'Dibatalkan',
                                                ];
                                            @endphp
                                            <span class="status-badge {{ $statusClasses[$order->status] ?? 'status-pending' }}">
                                                <i class="{{ $statusIcons[$order->status] ?? 'fas fa-clock' }}"></i>
                                                {{ $statusTexts[$order->status] ?? ucfirst($order->status) }}
                                            </span>
                                            @if ($order->tracking_number)
                                                <div class="text-xs text-gray-500 mt-1">Resi: {{ $order->tracking_number }}</div>
                                            @endif
                                            <form action="{{ route('admin.orders.update-status', $order) }}" method="POST" class="mt-2 flex gap-2 items-center">
                                                @csrf
                                                @method('PUT')
                                                <input type="hidden" name="status" value="{{ $order->status }}">
                                                <input
                                                    type="text"
                                                    name="tracking_number"
                                                    value="{{ $order->tracking_number }}"
                                                    placeholder="Input resi"
                                                    class="status-select"
                                                    style="padding:6px 10px; min-width: 180px;"
                                                >
                                                <button type="submit" class="update-btn">Simpan Resi</button>
                                            </form>
                                        </td>
                                        <td>
                                            <div class="action-buttons">
                                                <a href="{{ route('admin.orders.show', $order) }}" class="btn-icon btn-view" title="Lihat Detail">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <button class="btn-icon btn-edit" onclick="editOrder({{ $order->id }})" title="Edit">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                
                                                @if($order->status === 'accepted')
                                                    <button class="btn-icon btn-ship" onclick="shipOrder({{ $order->id }})" title="Kirim Pesanan">
                                                        <i class="fas fa-shipping-fast"></i>
                                                    </button>
                                                @endif
                                                
                                                @if(in_array($order->status, ['pending', 'accepted']))
                                                    <form action="{{ route('admin.orders.update-status', $order) }}" method="POST" class="d-inline">
                                                        @csrf
                                                        @method('PUT')
                                                        <div class="status-update">
                                                            <select name="status" class="status-select" onchange="this.form.submit()">
                                                                <option value="pending" @selected($order->status === 'pending')>Pending</option>
                                                                <option value="accepted" @selected($order->status === 'accepted')>Diterima</option>
                                                                <option value="shipped" @selected($order->status === 'shipped')>Dikirim</option>
                                                                <option value="completed" @selected($order->status === 'completed')>Selesai</option>
                                                                <option value="cancelled" @selected($order->status === 'cancelled')>Batal</option>
                                                            </select>
                                                        </div>
                                                    </form>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="pagination-container">
                        <div class="pagination-info">
                            Menampilkan {{ $orders->firstItem() }} - {{ $orders->lastItem() }} dari {{ $orders->total() }} pesanan
                        </div>
                        <div class="pagination">
                            <button class="page-btn {{ $orders->onFirstPage() ? 'disabled' : '' }}" onclick="changePage({{ $orders->currentPage() - 1 }})" {{ $orders->onFirstPage() ? 'disabled' : '' }}>
                                <i class="fas fa-chevron-left"></i>
                            </button>
                            
                            @for ($i = 1; $i <= $orders->lastPage(); $i++)
                                @if ($i == 1 || $i == $orders->lastPage() || ($i >= $orders->currentPage() - 2 && $i <= $orders->currentPage() + 2))
                                    <button class="page-btn {{ $i == $orders->currentPage() ? 'active' : '' }}" onclick="changePage({{ $i }})">
                                        {{ $i }}
                                    </button>
                                @elseif ($i == 2 || $i == $orders->lastPage() - 1)
                                    <span class="page-btn disabled">...</span>
                                @endif
                            @endfor
                            
                            <button class="page-btn {{ $orders->hasMorePages() ? '' : 'disabled' }}" onclick="changePage({{ $orders->currentPage() + 1 }})" {{ $orders->hasMorePages() ? '' : 'disabled' }}>
                                <i class="fas fa-chevron-right"></i>
                            </button>
                        </div>
                    </div>
                @else
                    <div class="empty-state">
                        <div class="empty-state-icon">
                            <i class="fas fa-box-open"></i>
                        </div>
                        <h4>Belum ada pesanan</h4>
                        <p>Tidak ada pesanan yang ditemukan dengan filter yang diterapkan.</p>
                        <button onclick="resetFilters()" class="btn btn-primary">
                            <i class="fas fa-redo"></i>
                            Reset Filter
                        </button>
                    </div>
                @endif
            </div>
        </div>

        <script>
            document.addEventListener('DOMContentLoaded', function() {
                // Update summary cards with real data
                updateSummaryCards();
                
                // Initialize table sorting
                initTableSorting();
            
            // Initialize table sorting
            initTableSorting();
        });
        
        // Filter functions
        function filterByStatus(status) {
            const form = document.getElementById('filterForm');
            form.querySelector('[name="status"]').value = status;
            form.submit();
        }
        
        function clearStatusFilter() {
            const form = document.getElementById('filterForm');
            form.querySelector('[name="status"]').value = '';
            form.submit();
        }
        
        function resetFilters() {
            const form = document.getElementById('filterForm');
            form.reset();
            form.querySelector('[name="status"]').value = '';
            form.submit();
        }
        
        function refreshTable() {
            const form = document.getElementById('filterForm');
            form.submit();
        }
        
        // Pagination
        function changePage(page) {
            const form = document.getElementById('filterForm');
            const pageInput = document.createElement('input');
            pageInput.type = 'hidden';
            pageInput.name = 'page';
            pageInput.value = page;
            form.appendChild(pageInput);
            form.submit();
        }
        
        // Table sorting
        let currentSort = 'id';
        let sortDirection = 'asc';
        
        function initTableSorting() {
            // Add sorting indicators
            const headers = document.querySelectorAll('.sortable');
            headers.forEach(header => {
                header.addEventListener('click', function() {
                    const sortField = this.getAttribute('onclick').match(/sortTable\('(\w+)'\)/)[1];
                    sortTable(sortField);
                });
            });
        }
        
        function sortTable(field) {
            if (currentSort === field) {
                sortDirection = sortDirection === 'asc' ? 'desc' : 'asc';
            } else {
                currentSort = field;
                sortDirection = 'asc';
            }
            
            // Update UI indicators
            updateSortIndicators();
            
            // Submit form with sort parameters
            const form = document.getElementById('filterForm');
            const sortInput = document.createElement('input');
            sortInput.type = 'hidden';
            sortInput.name = 'sort';
            sortInput.value = field;
            
            const directionInput = document.createElement('input');
            directionInput.type = 'hidden';
            directionInput.name = 'direction';
            directionInput.value = sortDirection;
            
            form.appendChild(sortInput);
            form.appendChild(directionInput);
            form.submit();
        }
        
        function updateSortIndicators() {
            const headers = document.querySelectorAll('.sortable');
            headers.forEach(header => {
                const icon = header.querySelector('.sort-icon');
                if (header.getAttribute('onclick').includes(currentSort)) {
                    icon.className = `fas fa-sort-${sortDirection === 'asc' ? 'up' : 'down'} sort-icon`;
                } else {
                    icon.className = 'fas fa-sort sort-icon';
                }
            });
        }
        
        // Order actions
        function editOrder(orderId) {
            // Implement edit order modal
            showNotification(`Edit order #${orderId}`, 'info');
        }
        
        function shipOrder(orderId) {
            if (confirm('Apakah Anda yakin ingin menandai pesanan ini sebagai dikirim?')) {
                // Submit form to update status
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = `/admin/orders/${orderId}/status`;
                
                const csrfToken = document.createElement('input');
                csrfToken.type = 'hidden';
                csrfToken.name = '_token';
                csrfToken.value = '{{ csrf_token() }}';
                
                const methodInput = document.createElement('input');
                methodInput.type = 'hidden';
                methodInput.name = '_method';
                methodInput.value = 'PUT';
                
                const statusInput = document.createElement('input');
                statusInput.type = 'hidden';
                statusInput.name = 'status';
                statusInput.value = 'shipped';
                
                form.appendChild(csrfToken);
                form.appendChild(methodInput);
                form.appendChild(statusInput);
                document.body.appendChild(form);
                form.submit();
            }
        }
        
        // Export functions
        function printOrders() {
            window.print();
        }
        
        function exportOrders() {
            const form = document.getElementById('filterForm');
            const exportInput = document.createElement('input');
            exportInput.type = 'hidden';
            exportInput.name = 'export';
            exportInput.value = 'csv';
            form.appendChild(exportInput);
            form.submit();
        }
        
        // Update summary cards with animation
        function updateSummaryCards() {
            const cards = document.querySelectorAll('.summary-card');
            cards.forEach(card => {
                const valueElement = card.querySelector('.summary-value');
                const currentValue = parseInt(valueElement.textContent) || 0;
                
                // Animate count
                let count = 0;
                const target = currentValue;
                const increment = Math.ceil(target / 30);
                const timer = setInterval(() => {
                    count += increment;
                    if (count >= target) {
                        valueElement.textContent = target.toLocaleString();
                        clearInterval(timer);
                    } else {
                        valueElement.textContent = count.toLocaleString();
                    }
                }, 30);
            });
        }
        
        // Notification function
        function showNotification(message, type = 'info') {
            // Remove existing notification
            const existingNotification = document.querySelector('.notification');
            if (existingNotification) {
                existingNotification.remove();
            }
            
            // Create notification
            const notification = document.createElement('div');
            notification.className = `notification notification-${type}`;
            notification.innerHTML = `
                <div class="notification-content">
                    <i class="fas fa-${type === 'success' ? 'check-circle' : type === 'warning' ? 'exclamation-triangle' : 'info-circle'}"></i>
                    <span>${message}</span>
                </div>
                <button class="notification-close"><i class="fas fa-times"></i></button>
            `;
            
            // Add styles
            notification.style.cssText = `
                position: fixed;
                top: 20px;
                right: 20px;
                background-color: ${type === 'success' ? '#2ecc71' : type === 'warning' ? '#f39c12' : '#3498db'};
                color: white;
                padding: 15px 20px;
                border-radius: 8px;
                box-shadow: 0 5px 15px rgba(0,0,0,0.2);
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 15px;
                z-index: 10000;
                animation: slideIn 0.3s ease-out;
            `;
            
            const notificationContent = notification.querySelector('.notification-content');
            notificationContent.style.cssText = `
                display: flex;
                align-items: center;
                gap: 10px;
            `;
            
            const closeBtn = notification.querySelector('.notification-close');
            closeBtn.style.cssText = `
                background: none;
                border: none;
                color: white;
                cursor: pointer;
                font-size: 14px;
                opacity: 0.8;
                transition: opacity 0.3s;
            `;
            
            closeBtn.addEventListener('mouseover', () => {
                closeBtn.style.opacity = '1';
            });
            
            closeBtn.addEventListener('mouseout', () => {
                closeBtn.style.opacity = '0.8';
            });
            
            closeBtn.addEventListener('click', () => {
                notification.remove();
            });
            
            document.body.appendChild(notification);
            
            // Auto remove after 3 seconds
            setTimeout(() => {
                if (notification.parentNode) {
                    notification.style.animation = 'slideOut 0.3s ease-in';
                    setTimeout(() => {
                        if (notification.parentNode) {
                            notification.remove();
                        }
                    }, 300);
                }
            }, 3000);
            
            // Add keyframes if not exists
            if (!document.querySelector('#notification-styles')) {
                const style = document.createElement('style');
                style.id = 'notification-styles';
                style.textContent = `
                    @keyframes slideIn {
                        from { transform: translateX(100%); opacity: 0; }
                        to { transform: translateX(0); opacity: 1; }
                    }
                    @keyframes slideOut {
                        from { transform: translateX(0); opacity: 1; }
                        to { transform: translateX(100%); opacity: 0; }
                    }
                `;
                document.head.appendChild(style);
            }
        }
    </script>
</x-app-layout>