<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PhoneStore - Beli HP Terbaru</title>
    
    <!-- Fonts & Icons -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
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
            background-color: #f8f9fa;
            color: var(--dark-color);
            line-height: 1.6;
            overflow-x: hidden;
        }

        /* Header & Navigation */
        .top-header {
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%);
            color: white;
            padding: 15px 0;
        }

        .header-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
            color: white;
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
            font-size: 24px;
            font-weight: 700;
            font-family: 'Poppins', sans-serif;
        }

        .logo-subtitle {
            font-size: 12px;
            color: rgba(255, 255, 255, 0.7);
            margin-top: -5px;
        }

        .header-actions {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .user-menu {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            color: white;
        }

        .user-info h4 {
            font-size: 14px;
            font-weight: 600;
        }

        .user-info p {
            font-size: 12px;
            color: rgba(255, 255, 255, 0.7);
        }

        /* Navigation */
        .main-nav {
            background-color: white;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .nav-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            height: 60px;
        }

        .nav-categories {
            display: flex;
            gap: 20px;
        }

        .nav-link {
            text-decoration: none;
            color: var(--dark-color);
            font-weight: 500;
            padding: 8px 0;
            position: relative;
            transition: var(--transition);
            display: inline-block;
        }

        .nav-link:hover {
            color: var(--primary-color);
        }

        .nav-link.active {
            color: var(--primary-color);
        }

        .nav-link.active::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            width: 100%;
            height: 2px;
            background-color: var(--primary-color);
            border-radius: 2px;
        }

        .nav-actions {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .nav-action-btn {
            position: relative;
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

        .nav-action-btn:hover {
            background-color: var(--light-gray);
            color: var(--dark-color);
        }

        .badge {
            position: absolute;
            top: 0;
            right: 0;
            background-color: var(--danger-color);
            color: white;
            font-size: 11px;
            font-weight: 600;
            width: 18px;
            height: 18px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 2px solid white;
        }

        /* Search Bar */
        .search-container {
            flex: 1;
            max-width: 500px;
            margin: 0 30px;
            position: relative;
        }

        .search-box {
            width: 100%;
            padding: 12px 20px 12px 45px;
            border: 2px solid var(--light-gray);
            border-radius: var(--border-radius);
            font-size: 15px;
            transition: var(--transition);
            background-color: white;
        }

        .search-box:focus {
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

        /* Main Content */
        .main-container {
            max-width: 1200px;
            margin: 30px auto;
            padding: 0 20px;
        }

        /* Hero Banner */
        .hero-banner {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: var(--border-radius);
            color: white;
            padding: 40px;
            margin-bottom: 30px;
            position: relative;
            overflow: hidden;
        }

        .hero-content {
            position: relative;
            z-index: 1;
            max-width: 600px;
        }

        .hero-content h1 {
            font-size: 36px;
            font-weight: 700;
            margin-bottom: 15px;
            font-family: 'Poppins', sans-serif;
        }

        .hero-content p {
            font-size: 16px;
            color: rgba(255, 255, 255, 0.9);
            margin-bottom: 25px;
        }

        .hero-banner::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -10%;
            width: 400px;
            height: 400px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
        }

        /* Filters Section */
        .filters-section {
            background-color: white;
            border-radius: var(--border-radius);
            padding: 20px;
            margin-bottom: 30px;
            box-shadow: var(--box-shadow);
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

        .filter-select {
            width: 100%;
            padding: 10px 15px;
            border: 2px solid var(--light-gray);
            border-radius: var(--border-radius-sm);
            font-size: 14px;
            background-color: white;
            cursor: pointer;
            transition: var(--transition);
        }

        .filter-select:focus {
            outline: none;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.15);
        }

        .price-range {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .price-input {
            flex: 1;
            padding: 10px;
            border: 2px solid var(--light-gray);
            border-radius: var(--border-radius-sm);
            font-size: 14px;
        }

        .filter-actions {
            display: flex;
            gap: 10px;
            margin-top: 20px;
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

        .btn-outline {
            background-color: transparent;
            color: var(--primary-color);
            border: 2px solid var(--primary-color);
        }

        .btn-outline:hover {
            background-color: rgba(67, 97, 238, 0.05);
        }

        /* Products Grid */
        .products-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .section-title {
            font-size: 24px;
            font-weight: 700;
            color: var(--dark-color);
            font-family: 'Poppins', sans-serif;
        }

        .sort-select {
            padding: 8px 15px;
            border: 2px solid var(--light-gray);
            border-radius: var(--border-radius-sm);
            font-size: 14px;
            background-color: white;
            cursor: pointer;
        }

        .products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
            gap: 25px;
            margin-bottom: 40px;
        }

        @media (min-width: 992px) {
            .products-grid {
                grid-template-columns: repeat(4, minmax(240px, 1fr));
            }
        }

        /* Product Card */
        .product-card {
            background-color: white;
            border-radius: var(--border-radius);
            overflow: hidden;
            box-shadow: var(--box-shadow);
            transition: var(--transition);
            border: 1px solid var(--light-gray);
            height: 100%;
            display: flex;
            flex-direction: column;
        }

        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--box-shadow-lg);
            border-color: var(--primary-color);
        }

        .product-image {
            position: relative;
            height: 140px;
            overflow: hidden;
            background-color: #f8fafc;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 6px;
        }

        .product-image img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            transition: var(--transition);
        }

        .product-card:hover .product-image img {
            transform: scale(1.05);
        }

        .product-badge {
            position: absolute;
            top: 15px;
            left: 15px;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            color: white;
        }

        .badge-new {
            background-color: var(--success-color);
        }

        .badge-sale {
            background-color: var(--danger-color);
        }

        .badge-popular {
            background-color: var(--warning-color);
        }

        .wishlist-btn {
            position: absolute;
            top: 15px;
            right: 15px;
            background-color: white;
            border: none;
            width: 36px;
            height: 36px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            color: var(--gray-color);
            transition: var(--transition);
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .wishlist-btn:hover,
        .wishlist-btn.active {
            color: var(--danger-color);
            background-color: #fff5f5;
        }

        .product-info {
            padding: 14px 16px 16px;
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        .product-brand {
            font-size: 12px;
            color: var(--gray-color);
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 5px;
        }

        .product-name {
            font-size: 15px;
            font-weight: 600;
            color: var(--dark-color);
            margin-bottom: 10px;
            line-height: 1.4;
            flex: 1;
        }

        .product-description {
            display: none;
        }

        .product-price {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 10px;
        }

        .current-price {
            font-size: 18px;
            font-weight: 700;
            color: var(--dark-color);
        }

        .original-price {
            font-size: 14px;
            color: var(--gray-color);
            text-decoration: line-through;
        }

        .discount-badge {
            background-color: var(--danger-color);
            color: white;
            padding: 3px 8px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: 600;
        }

        .product-stock {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 20px;
            font-size: 14px;
        }

        .stock-in {
            color: var(--success-color);
            font-weight: 600;
        }

        .stock-low {
            color: var(--warning-color);
            font-weight: 600;
        }

        .stock-out {
            color: var(--danger-color);
            font-weight: 600;
        }

        .product-actions {
            display: flex;
            gap: 10px;
            margin-top: auto;
        }

        .quantity-selector {
            display: flex;
            align-items: center;
            border: 2px solid var(--light-gray);
            border-radius: var(--border-radius-sm);
            overflow: hidden;
            width: 120px;
        }

        .qty-btn {
            background: none;
            border: none;
            width: 36px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            color: var(--gray-color);
            transition: var(--transition);
        }

        .qty-btn:hover {
            background-color: var(--light-gray);
            color: var(--dark-color);
        }

        .qty-input {
            width: 48px;
            height: 40px;
            border: none;
            text-align: center;
            font-size: 16px;
            font-weight: 600;
        }

        .qty-input:focus {
            outline: none;
        }

        .add-to-cart {
            flex: 1;
            background-color: var(--primary-color);
            color: white;
            border: none;
            border-radius: var(--border-radius-sm);
            font-weight: 600;
            font-size: 14px;
            cursor: pointer;
            transition: var(--transition);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 0 20px;
        }

        .add-to-cart:hover {
            background-color: var(--primary-dark);
            transform: translateY(-2px);
        }

        .buy-now {
            width: 100%;
            background: linear-gradient(to right, var(--success-color), #27ae60);
            color: white;
            border: none;
            border-radius: var(--border-radius-sm);
            font-weight: 600;
            font-size: 14px;
            cursor: pointer;
            transition: var(--transition);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 12px;
            margin-top: 10px;
        }

        .buy-now:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(46, 204, 113, 0.3);
        }

        /* Pagination */
        .pagination {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 10px;
            margin: 40px 0;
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

        /* Sidebar Cart (Flyout) */
        .cart-sidebar {
            position: fixed;
            top: 0;
            right: -400px;
            width: 380px;
            height: 100vh;
            background-color: white;
            box-shadow: -5px 0 30px rgba(0, 0, 0, 0.1);
            z-index: 1000;
            transition: var(--transition);
            display: flex;
            flex-direction: column;
        }

        .cart-sidebar.active {
            right: 0;
        }

        .cart-header {
            padding: 20px;
            border-bottom: 1px solid var(--light-gray);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .cart-header h3 {
            font-size: 20px;
            font-weight: 700;
            color: var(--dark-color);
        }

        .close-cart {
            background: none;
            border: none;
            font-size: 24px;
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

        .close-cart:hover {
            background-color: var(--light-gray);
        }

        .cart-items {
            flex: 1;
            overflow-y: auto;
            padding: 20px;
        }

        .cart-item {
            display: flex;
            gap: 15px;
            padding: 15px 0;
            border-bottom: 1px solid var(--light-gray);
        }

        .cart-item:last-child {
            border-bottom: none;
        }

        .cart-item-image {
            width: 80px;
            height: 80px;
            border-radius: 8px;
            object-fit: cover;
        }

        .cart-item-info {
            flex: 1;
        }

        .cart-item-name {
            font-weight: 600;
            margin-bottom: 5px;
            font-size: 14px;
        }

        .cart-item-price {
            color: var(--primary-color);
            font-weight: 600;
            font-size: 16px;
            margin-bottom: 10px;
        }

        .cart-item-actions {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .cart-item-qty {
            display: flex;
            align-items: center;
            border: 1px solid var(--light-gray);
            border-radius: 4px;
            overflow: hidden;
        }

        .cart-qty-btn {
            width: 28px;
            height: 28px;
            background: none;
            border: none;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            color: var(--gray-color);
        }

        .cart-qty-input {
            width: 40px;
            height: 28px;
            border: none;
            text-align: center;
            font-size: 14px;
        }

        .remove-item {
            background: none;
            border: none;
            color: var(--danger-color);
            cursor: pointer;
            font-size: 14px;
            display: flex;
            align-items: center;
            gap: 5px;
            margin-left: auto;
        }

        .cart-footer {
            padding: 20px;
            border-top: 1px solid var(--light-gray);
            background-color: #f8f9fa;
        }

        .cart-total {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            font-size: 18px;
            font-weight: 700;
        }

        .cart-actions {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        /* Empty States */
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

        /* Overlay */
        .overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 999;
            display: none;
        }

        .overlay.active {
            display: block;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .header-container {
                flex-direction: column;
                gap: 15px;
            }

            .search-container {
                order: 3;
                width: 100%;
                max-width: 100%;
                margin: 15px 0;
            }

            .nav-container {
                flex-direction: column;
                align-items: flex-start;
                gap: 8px;
                height: auto;
                padding: 10px 16px;
            }

            .nav-categories {
                order: 2;
                width: 100%;
                margin-top: 15px;
                overflow-x: auto;
                padding-bottom: 10px;
            }

            .nav-categories::-webkit-scrollbar {
                height: 4px;
            }

            .nav-actions {
                width: 100%;
                justify-content: flex-start;
                margin-top: 4px;
            }

            .hero-banner {
                padding: 20px 18px;
            }

            .hero-content h1 {
                font-size: 24px;
            }

            .hero-content p {
                font-size: 13px;
            }

            .filters-section {
                padding: 16px;
            }

            .filter-actions {
                flex-direction: column;
            }

            .filter-actions .btn {
                width: 100%;
                justify-content: center;
            }

            .products-grid {
                grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
            }

            .cart-sidebar {
                width: 100%;
                right: -100%;
            }
        }

        @media (max-width: 576px) {
            .products-grid {
                grid-template-columns: 1fr;
            }

            .filters-grid {
                grid-template-columns: 1fr;
            }

            .product-actions {
                flex-direction: column;
            }

            .quantity-selector {
                width: 100%;
            }

            .main-container {
                margin: 20px auto;
                padding: 0 16px;
            }

            .hero-banner {
                margin-bottom: 20px;
            }
        }

        /* Product color selector & spec button */
        .product-meta-row {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            align-items: center;
            margin-bottom: 16px;
        }

        .color-select {
            padding: 6px 10px;
            border-radius: var(--border-radius-sm);
            border: 2px solid var(--light-gray);
            font-size: 13px;
            background-color: #ffffff;
            cursor: pointer;
        }

        .view-spec-btn {
            padding: 6px 10px;
            border-radius: var(--border-radius-sm);
            border: none;
            background-color: #e5e7eb;
            font-size: 13px;
            font-weight: 500;
            color: #111827;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            cursor: pointer;
            transition: var(--transition);
        }

        .view-spec-btn i {
            font-size: 12px;
        }

        .view-spec-btn:hover {
            background-color: #d1d5db;
        }

        /* Spec modal */
        .spec-modal-backdrop {
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.5);
            display: none;
            align-items: center;
            justify-content: center;
            z-index: 1100;
        }

        .spec-modal-backdrop.active {
            display: flex;
        }

        .spec-modal {
            background: #ffffff;
            border-radius: 16px;
            max-width: 520px;
            width: 90%;
            box-shadow: var(--box-shadow-lg);
            padding: 20px 24px;
        }

        .spec-modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 12px;
        }

        .spec-modal-title {
            font-size: 18px;
            font-weight: 600;
        }

        .spec-modal-close {
            background: none;
            border: none;
            width: 32px;
            height: 32px;
            border-radius: 999px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            color: var(--gray-color);
        }

        .spec-modal-close:hover {
            background-color: var(--light-gray);
        }

        .spec-modal-body {
            font-size: 14px;
            color: #4b5563;
        }

        .spec-modal-body dl {
            margin: 0;
        }

        .spec-modal-body dt {
            font-weight: 600;
            margin-top: 8px;
        }

        .spec-modal-body dd {
            margin: 2px 0 6px;
        }

        /* Header wishlist icon near cart */
        #wishlistBtn i {
            color: #ef4444;
        }
    </style>
</head>
<body>
    <!-- Top Header -->
    <header class="top-header">
        <div class="header-container">
            <a href="#" class="logo">
                <div class="logo-icon">
                    <i class="fas fa-mobile-alt"></i>
                </div>
                <div>
                    <div class="logo-text">PhoneStore</div>
                    <div class="logo-subtitle">Toko HP Terpercaya untuk Kebutuhan Kamu</div>
                </div>
            </a>

            <div class="search-container">
                <i class="fas fa-search search-icon"></i>
                <input type="text" class="search-box" placeholder="Cari HP, brand, atau spesifikasi...">
            </div>

            <div class="header-actions">
                <div class="user-menu">
                    <div class="user-avatar">
                        {{ strtoupper(substr(auth()->user()->name ?? 'P', 0, 1)) }}
                    </div>
                    <div class="user-info">
                        <h4>{{ auth()->user()->name ?? 'Pelanggan' }}</h4>
                        <p>Pelanggan Terdaftar</p>
                    </div>
                </div>

                <a href="{{ route('profile.edit') }}" class="btn btn-outline" style="text-decoration:none;">
                    <i class="fas fa-user-edit"></i>
                    Edit Profil
                </a>
            </div>
        </div>
    </header>

    <!-- Navigation -->
    <nav class="main-nav">
        <div class="nav-container">
            <div class="nav-categories">
                <a href="#" class="nav-link active">Semua Produk</a>
                <a href="#" class="nav-link">iPhone</a>
                <a href="#" class="nav-link">Samsung</a>
                <a href="#" class="nav-link">Xiaomi</a>
                <a href="#" class="nav-link">Oppo</a>
                <a href="#" class="nav-link">Vivo</a>
                <a href="#" class="nav-link">Realme</a>
                <a href="#" class="nav-link">Spesial Promo</a>
                <a href="{{ route('pelanggan.orders.index') }}" class="nav-link">Riwayat Pesanan</a>
                <a href="{{ route('pelanggan.chat.index') }}" class="nav-link">Chat Admin</a>
            </div>

            <div class="nav-actions">
                <button class="nav-action-btn" id="wishlistBtn">
                    <i class="fas fa-heart"></i>
                    <span class="badge">3</span>
                </button>
                <button class="nav-action-btn" id="cartBtn">
                    <i class="fas fa-shopping-cart"></i>
                    <span class="badge" id="cartBadge">2</span>
                </button>
                <form method="POST" action="{{ route('logout') }}" style="margin:0;">
                    @csrf
                    <button type="submit" class="nav-action-btn" title="Logout" style="width:auto; padding:0 14px; font-size:13px; color:#ef4444;">
                        <i class="fas fa-sign-out-alt" style="margin-right:6px;"></i> Keluar
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="main-container">
        @if (session('status'))
            <div style="margin-bottom:16px; padding:12px 16px; border-radius:12px; background:linear-gradient(to right, #22c55e, #16a34a); color:white; display:flex; justify-content:space-between; align-items:center; box-shadow:0 6px 20px rgba(22,163,74,0.35);">
                <span style="font-weight:600; font-size:14px;">{{ session('status') }}</span>
            </div>
        @endif

        <!-- Hero Banner -->
        <section class="hero-banner">
            <div class="hero-content">
                <h1>Temukan HP Impianmu</h1>
                <p>Dapatkan smartphone terbaru dengan harga terbaik, garansi resmi, dan pengiriman cepat ke seluruh Indonesia.</p>
                <button class="btn btn-primary">
                    <i class="fas fa-bolt"></i>
                    Lihat Promo Hari Ini
                </button>
            </div>
        </section>

        <!-- Filters Section -->
        <section class="filters-section">
            <div class="filters-grid">
                <div class="filter-group">
                    <label class="filter-label">Brand</label>
                    <select class="filter-select" id="brandFilter">
                        <option value="">Semua Brand</option>
                        <option value="apple">Apple</option>
                        <option value="samsung">Samsung</option>
                        <option value="xiaomi">Xiaomi</option>
                        <option value="oppo">Oppo</option>
                        <option value="vivo">Vivo</option>
                        <option value="realme">Realme</option>
                    </select>
                </div>

                <div class="filter-group">
                    <label class="filter-label">Harga</label>
                    <div class="price-range">
                        <input type="number" class="price-input" placeholder="Min" id="minPrice">
                        <span>-</span>
                        <input type="number" class="price-input" placeholder="Max" id="maxPrice">
                    </div>
                </div>

                <div class="filter-group">
                    <label class="filter-label">Urutkan</label>
                    <select class="filter-select" id="sortFilter">
                        <option value="newest">Terbaru</option>
                        <option value="price_low">Harga: Rendah ke Tinggi</option>
                        <option value="price_high">Harga: Tinggi ke Rendah</option>
                        <option value="popular">Populer</option>
                        <option value="discount">Diskon Terbesar</option>
                    </select>
                </div>

                <div class="filter-group">
                    <label class="filter-label">Stok</label>
                    <select class="filter-select" id="stockFilter">
                        <option value="">Semua</option>
                        <option value="in_stock">Tersedia</option>
                        <option value="low_stock">Stok Terbatas</option>
                    </select>
                </div>
            </div>

            <div class="filter-actions">
                <button class="btn btn-primary" id="applyFilters">
                    <i class="fas fa-filter"></i>
                    Terapkan Filter
                </button>
                <button class="btn btn-outline" id="resetFilters">
                    <i class="fas fa-redo"></i>
                    Reset Filter
                </button>
            </div>
        </section>

        <!-- Products Section -->
        <section class="products-section">
            <div class="products-header">
                <h2 class="section-title">Daftar HP</h2>
                <select class="sort-select" id="mobileSort">
                    <option value="newest">Terbaru</option>
                    <option value="price_low">Harga: Rendah ke Tinggi</option>
                    <option value="price_high">Harga: Tinggi ke Rendah</option>
                    <option value="popular">Populer</option>
                </select>
            </div>

            @if ($products->count())
                <div class="products-grid" id="productsGrid">
                    @foreach ($products as $product)
                        <div class="product-card" data-product-id="{{ $product->id }}" data-brand="{{ strtolower($product->brand) }}" data-price="{{ $product->price }}" data-stock="{{ $product->stock }}" data-name="{{ strtolower($product->name) }}">
                            <div class="product-image">
                                @if ($product->image_path)
                                    <img src="{{ asset('storage/'.$product->image_path) }}" alt="{{ $product->name }}">
                                @else
                                    <img src="https://via.placeholder.com/300x200/667eea/ffffff?text=PhoneStore" alt="{{ $product->name }}">
                                @endif
                                
                                @if($loop->first)
                                    <span class="product-badge badge-new">NEW</span>
                                @endif
                                
                                @if(!is_null($product->discount_percent) && $product->discount_percent > 0)
                                    <span class="product-badge badge-sale">SALE</span>
                                @endif
                                
                                <button class="wishlist-btn" data-product-id="{{ $product->id }}">
                                    <i class="far fa-heart"></i>
                                </button>
                            </div>

                            <div class="product-info">
                                <div class="product-brand">{{ $product->brand }}</div>
                                <h3 class="product-name">{{ $product->name }}</h3>
                                <p class="product-description">{{ $product->description ?? 'Smartphone dengan spesifikasi terbaik di kelasnya.' }}</p>
                                
                                <div class="product-price">
                                    @php
                                        $hasDiscount = !is_null($product->discount_percent) && $product->discount_percent > 0;
                                        $discountedPrice = $hasDiscount
                                            ? (int) round($product->price * (100 - $product->discount_percent) / 100)
                                            : (int) $product->price;
                                    @endphp

                                    @if($hasDiscount)
                                        <span class="current-price">Rp {{ number_format($discountedPrice, 0, ',', '.') }}</span>
                                        <span class="original-price">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                                        <span class="discount-badge">-{{ $product->discount_percent }}%</span>
                                    @else
                                        <span class="current-price">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                                    @endif
                                </div>

                                <div class="product-stock">
                                    @if($product->stock > 10)
                                        <span class="stock-in"><i class="fas fa-check-circle"></i> Tersedia</span>
                                    @elseif($product->stock > 0)
                                        <span class="stock-low"><i class="fas fa-exclamation-triangle"></i> Stok Terbatas</span>
                                    @else
                                        <span class="stock-out"><i class="fas fa-times-circle"></i> Habis</span>
                                    @endif
                                    <span class="text-sm text-gray-500">({{ $product->stock }} unit)</span>
                                </div>

                                <div class="product-meta-row">
                                    <select class="color-select" data-product-id="{{ $product->id }}">
                                        <option value="Hitam">Warna: Hitam</option>
                                        <option value="Putih">Warna: Putih</option>
                                        <option value="Biru">Warna: Biru</option>
                                        <option value="Merah">Warna: Merah</option>
                                    </select>
                                    <button type="button" class="view-spec-btn" data-product-id="{{ $product->id }}">
                                        <i class="fas fa-list"></i>
                                        Lihat Spesifikasi
                                    </button>
                                </div>

                                <div class="product-actions">
                                    <div class="quantity-selector">
                                        <button class="qty-btn minus" data-product-id="{{ $product->id }}">-</button>
                                        <input type="number" class="qty-input" value="1" min="1" max="{{ $product->stock }}" data-product-id="{{ $product->id }}">
                                        <button class="qty-btn plus" data-product-id="{{ $product->id }}">+</button>
                                    </div>
                                    <button class="add-to-cart" data-product-id="{{ $product->id }}">
                                        <i class="fas fa-cart-plus"></i>
                                        Keranjang
                                    </button>
                                </div>
                                
                                <form class="mt-2">
                                    <button type="button" class="buy-now" data-product-id="{{ $product->id }}" {{ $product->stock == 0 ? 'disabled' : '' }}>
                                        <i class="fas fa-bolt"></i>
                                        Beli Sekarang
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Pagination -->
                <div class="pagination">
                    <button class="page-btn"><i class="fas fa-chevron-left"></i></button>
                    <button class="page-btn active">1</button>
                    <button class="page-btn">2</button>
                    <button class="page-btn">3</button>
                    <button class="page-btn"><i class="fas fa-chevron-right"></i></button>
                </div>
            @else
                <div class="empty-state">
                    <div class="empty-state-icon">
                        <i class="fas fa-box-open"></i>
                    </div>
                    <h4>Belum ada produk</h4>
                    <p>Maaf, produk sedang tidak tersedia. Silakan coba lagi nanti.</p>
                    <button class="btn btn-primary" id="refreshProducts">
                        <i class="fas fa-redo"></i>
                        Refresh Halaman
                    </button>
                </div>
            @endif
        </section>
    </main>

    <!-- Cart Sidebar -->
    <div class="cart-sidebar" id="cartSidebar">
        <div class="cart-header">
            <h3><i class="fas fa-shopping-cart"></i> Keranjang Belanja</h3>
            <button class="close-cart" id="closeCart">
                <i class="fas fa-times"></i>
            </button>
        </div>
        
        <div class="cart-items" id="cartItems">
            <!-- Cart items will be loaded here -->
            <div class="empty-state" style="padding: 40px 20px;">
                <div class="empty-state-icon">
                    <i class="fas fa-shopping-cart"></i>
                </div>
                <h4>Keranjang kosong</h4>
                <p>Tambahkan produk ke keranjang belanja Anda</p>
            </div>
        </div>
        
        <div class="cart-footer" id="cartFooter" style="display: none;">
            <div class="cart-total">
                <span>Total:</span>
                <span id="cartTotal">Rp 0</span>
            </div>
            <div class="cart-actions">
                <button class="btn btn-primary" id="checkoutBtn">
                    <i class="fas fa-credit-card"></i>
                    Checkout Sekarang
                </button>
                <a href="#" class="btn btn-outline">
                    <i class="fas fa-shopping-bag"></i>
                    Lihat Keranjang Detail
                </a>
            </div>
        </div>
    </div>

    <!-- Overlay -->
    <div class="overlay" id="overlay"></div>

    <!-- Spec Modal -->
    <div class="spec-modal-backdrop" id="specModalBackdrop">
        <div class="spec-modal">
            <div class="spec-modal-header">
                <div>
                    <div class="spec-modal-title" id="specModalTitle">Spesifikasi HP</div>
                    <div style="font-size:12px; color:#6b7280;" id="specModalBrand"></div>
                </div>
                <button type="button" class="spec-modal-close" id="specModalClose">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="spec-modal-body">
                <dl>
                    <dt>Nama Produk</dt>
                    <dd id="specName">-</dd>

                    <dt>Harga</dt>
                    <dd id="specPrice">-</dd>

                    <dt>Stok</dt>
                    <dd id="specStock">-</dd>

                    <dt>Deskripsi / Spesifikasi</dt>
                    <dd id="specDescription">-</dd>
                </dl>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const isAuthenticated = {{ auth()->check() ? 'true' : 'false' }};

            // Cart Management
            let cart = JSON.parse(localStorage.getItem('cart')) || [];
            
            const cartBtn = document.getElementById('cartBtn');
            const cartSidebar = document.getElementById('cartSidebar');
            const closeCart = document.getElementById('closeCart');
            const overlay = document.getElementById('overlay');
            const cartBadge = document.getElementById('cartBadge');
            
            // Update cart badge
            function updateCartBadge() {
                const totalItems = cart.reduce((sum, item) => sum + item.quantity, 0);
                cartBadge.textContent = totalItems;
                cartBadge.style.display = totalItems > 0 ? 'flex' : 'none';
            }
            
            // Update cart display
            function updateCartDisplay() {
                if (cart.length === 0) {
                    cartItems.innerHTML = `
                        <div class="empty-state" style="padding: 40px 20px;">
                            <div class="empty-state-icon">
                                <i class="fas fa-shopping-cart"></i>
                            </div>
                            <h4>Keranjang kosong</h4>
                            <p>Tambahkan produk ke keranjang belanja Anda</p>
                        </div>
                    `;
                    cartFooter.style.display = 'none';
                } else {
                    let itemsHTML = '';
                    let total = 0;
                    
                    cart.forEach((item, index) => {
                        const itemTotal = item.price * item.quantity;
                        total += itemTotal;
                        
                        itemsHTML += `
                            <div class="cart-item">
                                <img src="${item.image}" alt="${item.name}" class="cart-item-image">
                                <div class="cart-item-info">
                                    <div class="cart-item-name">${item.name}</div>
                                    <div class="cart-item-price">Rp ${item.price.toLocaleString('id-ID')}</div>
                                    ${item.color ? `<div style="font-size:12px; color:#6b7280; margin-bottom:4px;">Warna: ${item.color}</div>` : ''}
                                    <div class="cart-item-actions">
                                        <div class="cart-item-qty">
                                            <button class="cart-qty-btn minus" data-index="${index}">-</button>
                                            <input type="number" class="cart-qty-input" value="${item.quantity}" min="1" data-index="${index}">
                                            <button class="cart-qty-btn plus" data-index="${index}">+</button>
                                        </div>
                                        <button class="remove-item" data-index="${index}">
                                            <i class="fas fa-trash"></i> Hapus
                                        </button>
                                    </div>
                                </div>
                            </div>
                        `;
                    });
                    
                    cartItems.innerHTML = itemsHTML;
                    cartTotal.textContent = `Rp ${total.toLocaleString('id-ID')}`;
                    cartFooter.style.display = 'block';
                    
                    // Add event listeners to cart items
                    document.querySelectorAll('.cart-qty-btn.minus').forEach(btn => {
                        btn.addEventListener('click', function() {
                            const index = parseInt(this.dataset.index);
                            if (cart[index].quantity > 1) {
                                cart[index].quantity--;
                                saveCart();
                            }
                        });
                    });
                    
                    document.querySelectorAll('.cart-qty-btn.plus').forEach(btn => {
                        btn.addEventListener('click', function() {
                            const index = parseInt(this.dataset.index);
                            cart[index].quantity++;
                            saveCart();
                        });
                    });
                    
                    document.querySelectorAll('.cart-qty-input').forEach(input => {
                        input.addEventListener('change', function() {
                            const index = parseInt(this.dataset.index);
                            const newQty = parseInt(this.value) || 1;
                            
                            if (newQty < 1) newQty = 1;
                            cart[index].quantity = newQty;
                            saveCart();
                        });
                    });
                    
                    document.querySelectorAll('.remove-item').forEach(btn => {
                        btn.addEventListener('click', function() {
                            const index = parseInt(this.dataset.index);
                            cart.splice(index, 1);
                            saveCart();
                        });
                    });
                }
            }
            
            // Save cart to localStorage
            function saveCart() {
                localStorage.setItem('cart', JSON.stringify(cart));
                updateCartBadge();
                updateCartDisplay();
            }
            
            // Add to cart functionality
            document.querySelectorAll('.add-to-cart').forEach(button => {
                button.addEventListener('click', function() {
                    const productId = this.dataset.productId;
                    const productCard = this.closest('.product-card');
                    const productName = productCard.querySelector('.product-name').textContent;
                    const productPrice = parseInt(productCard.querySelector('.current-price').textContent
                        .replace('Rp', '')
                        .replace(/\./g, '')
                        .trim());
                    const productImage = productCard.querySelector('img').src;
                    const quantity = parseInt(productCard.querySelector('.qty-input').value);
                    const colorSelect = productCard.querySelector('.color-select');
                    const selectedColor = colorSelect ? colorSelect.value : null;
                    
                    // Check if product already in cart
                    const existingItem = cart.find(item => item.id == productId && item.color === selectedColor);
                    
                    if (existingItem) {
                        existingItem.quantity += quantity;
                    } else {
                        cart.push({
                            id: productId,
                            name: productName,
                            price: productPrice,
                            image: productImage,
                            quantity: quantity,
                            color: selectedColor
                        });
                    }
                    
                    saveCart();
                    
                    // Show success message
                    showNotification('Produk ditambahkan ke keranjang!', 'success');
                    
                    // Open cart sidebar
                    cartSidebar.classList.add('active');
                    overlay.classList.add('active');
                });
            });
            
            // Header wishlist button near cart
            const headerWishlistBtn = document.getElementById('wishlistBtn');
            if (headerWishlistBtn) {
                headerWishlistBtn.addEventListener('click', function() {
                    showNotification('Fitur wishlist global belum tersedia. Gunakan ikon hati di setiap produk untuk menandai favorit.', 'info');
                });
            }

            // View specification modal
            const specModalBackdrop = document.getElementById('specModalBackdrop');
            const specModalClose = document.getElementById('specModalClose');
            const specName = document.getElementById('specName');
            const specPrice = document.getElementById('specPrice');
            const specStock = document.getElementById('specStock');
            const specDescription = document.getElementById('specDescription');
            const specModalTitle = document.getElementById('specModalTitle');
            const specModalBrand = document.getElementById('specModalBrand');

            function openSpecModal(card) {
                const name = card.querySelector('.product-name')?.textContent || '-';
                const brand = card.querySelector('.product-brand')?.textContent || '';
                const price = card.querySelector('.current-price')?.textContent || '-';
                const stockText = card.querySelector('.text-sm.text-gray-500')?.textContent || '-';
                const desc = card.querySelector('.product-description')?.textContent || '-';

                specModalTitle.textContent = 'Spesifikasi HP';
                specModalBrand.textContent = brand ? `Brand: ${brand}` : '';
                specName.textContent = name;
                specPrice.textContent = price;
                specStock.textContent = stockText;
                specDescription.textContent = desc;

                specModalBackdrop.classList.add('active');
            }

            document.querySelectorAll('.view-spec-btn').forEach(btn => {
                btn.addEventListener('click', function() {
                    const card = this.closest('.product-card');
                    if (card) {
                        openSpecModal(card);
                    }
                });
            });

            specModalClose.addEventListener('click', function() {
                specModalBackdrop.classList.remove('active');
            });

            specModalBackdrop.addEventListener('click', function(e) {
                if (e.target === specModalBackdrop) {
                    specModalBackdrop.classList.remove('active');
                }
            });
            
            // Quantity selectors
            document.querySelectorAll('.qty-btn.minus').forEach(btn => {
                btn.addEventListener('click', function() {
                    const productId = this.dataset.productId;
                    const qtyInput = document.querySelector(`.qty-input[data-product-id="${productId}"]`);
                    const currentVal = parseInt(qtyInput.value);
                    if (currentVal > 1) {
                        qtyInput.value = currentVal - 1;
                        updateBuyQuantity(productId, qtyInput.value);
                    }
                });
            });
            
            document.querySelectorAll('.qty-btn.plus').forEach(btn => {
                btn.addEventListener('click', function() {
                    const productId = this.dataset.productId;
                    const qtyInput = document.querySelector(`.qty-input[data-product-id="${productId}"]`);
                    const maxStock = parseInt(qtyInput.max);
                    const currentVal = parseInt(qtyInput.value);
                    if (currentVal < maxStock) {
                        qtyInput.value = currentVal + 1;
                        updateBuyQuantity(productId, qtyInput.value);
                    } else {
                        showNotification('Stok tidak mencukupi', 'warning');
                    }
                });
            });
            
            document.querySelectorAll('.qty-input').forEach(input => {
                input.addEventListener('change', function() {
                    const productId = this.dataset.productId;
                    const maxStock = parseInt(this.max);
                    let value = parseInt(this.value) || 1;
                    
                    if (value < 1) value = 1;
                    if (value > maxStock) {
                        value = maxStock;
                        showNotification('Stok maksimum: ' + maxStock, 'warning');
                    }
                    
                    this.value = value;
                    updateBuyQuantity(productId, value);
                });
            });
            
            function updateBuyQuantity(productId, quantity) {
                // fungsi lama untuk sinkronisasi form sudah tidak dibutuhkan
                // namun dibiarkan kosong agar tidak memicu error dari pemanggilan sebelumnya
            }
            
            // "Beli Sekarang" -> tambahkan ke cart lalu langsung ke checkout
            document.querySelectorAll('.buy-now').forEach(button => {
                button.addEventListener('click', function() {
                    if (!isAuthenticated) {
                        showNotification('Anda harus login terlebih dahulu untuk melakukan pembelian.', 'warning');
                        setTimeout(() => {
                            window.location.href = '{{ route("login") }}';
                        }, 1200);
                        return;
                    }

                    const productId = this.dataset.productId;
                    const productCard = this.closest('.product-card');
                    if (!productCard) return;

                    const productName = productCard.querySelector('.product-name')?.textContent || '';
                    const productPrice = parseInt(productCard.querySelector('.current-price').textContent
                        .replace('Rp', '')
                        .replace(/\./g, '')
                        .trim());
                    const productImage = productCard.querySelector('img').src;
                    const qtyInput = productCard.querySelector('.qty-input');
                    const quantity = qtyInput ? parseInt(qtyInput.value || '1', 10) : 1;
                    const colorSelect = productCard.querySelector('.color-select');
                    const selectedColor = colorSelect ? colorSelect.value : null;

                    // cari item di cart dengan id & warna yang sama
                    const existingItem = cart.find(item => item.id == productId && item.color === selectedColor);
                    if (existingItem) {
                        existingItem.quantity = quantity; // override ke qty terbaru untuk beli sekarang
                    } else {
                        cart.push({
                            id: productId,
                            name: productName,
                            price: productPrice,
                            image: productImage,
                            quantity: quantity,
                            color: selectedColor
                        });
                    }

                    saveCart();

                    // langsung arahkan ke halaman checkout
                    window.location.href = '{{ route("pelanggan.checkout") }}';
                });
            });
            
            // Cart sidebar toggle
            cartBtn.addEventListener('click', function() {
                cartSidebar.classList.add('active');
                overlay.classList.add('active');
            });
            
            closeCart.addEventListener('click', function() {
                cartSidebar.classList.remove('active');
                overlay.classList.remove('active');
            });
            
            overlay.addEventListener('click', function() {
                cartSidebar.classList.remove('active');
                this.classList.remove('active');
            });
            
            // Wishlist functionality
            document.querySelectorAll('.wishlist-btn').forEach(btn => {
                btn.addEventListener('click', function() {
                    const icon = this.querySelector('i');
                    if (icon.classList.contains('far')) {
                        icon.classList.remove('far');
                        icon.classList.add('fas');
                        this.classList.add('active');
                        showNotification('Ditambahkan ke wishlist', 'success');
                    } else {
                        icon.classList.remove('fas');
                        icon.classList.add('far');
                        this.classList.remove('active');
                        showNotification('Dihapus dari wishlist', 'info');
                    }
                });
            });
            
            // Helper: apply filters & search to product cards
            function filterProducts() {
                const brand = document.getElementById('brandFilter').value;
                const minPrice = parseInt(document.getElementById('minPrice').value || '0', 10);
                const maxPriceRaw = document.getElementById('maxPrice').value;
                const maxPrice = maxPriceRaw ? parseInt(maxPriceRaw, 10) : null;
                const stockFilter = document.getElementById('stockFilter').value;
                const searchInput = document.querySelector('.search-box');
                const searchTerm = searchInput && searchInput.value ? searchInput.value.toLowerCase().trim() : '';

                document.querySelectorAll('.product-card').forEach(card => {
                    const cardBrand = (card.dataset.brand || '').toLowerCase();
                    const cardPrice = parseInt(card.dataset.price || '0', 10);
                    const cardStock = parseInt(card.dataset.stock || '0', 10);
                    const cardName = (card.dataset.name || '').toLowerCase();

                    let visible = true;

                    if (brand && cardBrand !== brand) {
                        visible = false;
                    }

                    if (visible && minPrice && cardPrice < minPrice) {
                        visible = false;
                    }

                    if (visible && maxPrice !== null && cardPrice > maxPrice) {
                        visible = false;
                    }

                    if (visible && stockFilter === 'in_stock' && cardStock <= 0) {
                        visible = false;
                    }

                    if (visible && stockFilter === 'low_stock' && !(cardStock > 0 && cardStock <= 10)) {
                        visible = false;
                    }

                    if (visible && searchTerm && !cardName.includes(searchTerm)) {
                        visible = false;
                    }

                    card.style.display = visible ? 'block' : 'none';
                });
            }

            // Filters functionality
            document.getElementById('applyFilters').addEventListener('click', function() {
                filterProducts();
            });
            
            document.getElementById('resetFilters').addEventListener('click', function() {
                document.getElementById('brandFilter').value = '';
                document.getElementById('minPrice').value = '';
                document.getElementById('maxPrice').value = '';
                document.getElementById('sortFilter').value = 'newest';
                document.getElementById('stockFilter').value = '';
                if (searchBox) {
                    searchBox.value = '';
                }
                filterProducts();
            });
            
            // Search functionality
            const searchBox = document.querySelector('.search-box');
            let searchTimer;
            
            searchBox.addEventListener('input', function() {
                clearTimeout(searchTimer);
                searchTimer = setTimeout(() => {
                    filterProducts();
                }, 500);
            });
            
            // Checkout button
            document.getElementById('checkoutBtn').addEventListener('click', function() {
                if (cart.length === 0) {
                    showNotification('Keranjang belanja kosong', 'warning');
                    return;
                }

                if (!isAuthenticated) {
                    showNotification('Anda harus login terlebih dahulu untuk melanjutkan ke checkout.', 'warning');
                    setTimeout(() => {
                        window.location.href = '{{ route("login") }}';
                    }, 1200);
                    return;
                }

                // Redirect to checkout page
                window.location.href = '{{ route("pelanggan.checkout") }}';
            });

            // Refresh products
            document.getElementById('refreshProducts')?.addEventListener('click', function() {
                location.reload();
            });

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

                // Add styles (pojok kanan atas, efek 3D, bentuk lebih bulat)
                notification.style.cssText = `
                    position: fixed;
                    top: 20px;
                    right: 20px;
                    left: auto;
                    transform: none;

                    background: radial-gradient(circle at top left, rgba(255,255,255,0.25), transparent 55%),
                                ${type === 'success' ? '#2ecc71' : type === 'warning' ? '#f39c12' : '#3498db'};
                    color: white;
                    padding: 18px 26px;
                    border-radius: 999px;
                    box-shadow: 0 18px 45px rgba(0,0,0,0.35);
                    display: flex;
                    align-items: center;
                    justify-content: space-between;
                    gap: 15px;
                    z-index: 10000;
                    min-width: 260px;
                    max-width: 420px;
                    animation: slideIn 0.25s ease-out;
                    backdrop-filter: blur(8px);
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

                // Add keyframes (once per page load is fine)
                if (!document.getElementById('notification-animations')) {
                    const style = document.createElement('style');
                    style.id = 'notification-animations';
                    style.textContent = `
                        @keyframes slideIn {
                            from { transform: translateY(-10px); opacity: 0; }
                            to { transform: translateY(0); opacity: 1; }
                        }
                        @keyframes slideOut {
                            from { transform: translateY(0); opacity: 1; }
                            to { transform: translateY(-10px); opacity: 0; }
                        }
                    `;
                    document.head.appendChild(style);
                }
            }
            
            // Initialize cart
            updateCartBadge();
            updateCartDisplay();
            
            // Sample data for cart
            if (cart.length === 0 && {{ $products->count() }} > 0) {
                // Add sample items for demo
                const sampleProduct = document.querySelector('.product-card');
                if (sampleProduct) {
                    const productId = sampleProduct.dataset.productId;
                    const productName = sampleProduct.querySelector('.product-name').textContent;
                    const productPrice = parseInt(sampleProduct.querySelector('.current-price').textContent
                        .replace('Rp', '')
                        .replace(/\./g, '')
                        .trim());
                    const productImage = sampleProduct.querySelector('img').src;
                    
                    cart.push({
                        id: productId + '_sample',
                        name: productName + ' (Sample)',
                        price: productPrice,
                        image: productImage,
                        quantity: 1
                    });
                    
                    saveCart();
                }
            }
        });
    </script>
</body>
</html>