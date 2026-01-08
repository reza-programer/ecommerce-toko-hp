<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - PhoneStore</title>
    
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
            --dark-color: #1e293b;
            --gray-color: #64748b;
            --light-gray: #e2e8f0;
            --border-radius: 16px;
            --border-radius-sm: 10px;
            --box-shadow: 0 4px 20px rgba(15, 23, 42, 0.08);
            --box-shadow-lg: 0 10px 40px rgba(15, 23, 42, 0.12);
            --transition: all 0.3s ease;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #f1f5f9 0%, #e2e8f0 100%);
            color: var(--dark-color);
            line-height: 1.6;
            min-height: 100vh;
        }

        .checkout-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 18px;
        }

        /* Header */
        .checkout-header {
            background: white;
            border-radius: var(--border-radius);
            padding: 18px 24px;
            margin-bottom: 20px;
            box-shadow: var(--box-shadow);
            border: 1px solid var(--light-gray);
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 20px;
        }

        .header-left h1 {
            font-size: 28px;
            font-weight: 700;
            color: var(--dark-color);
            font-family: 'Poppins', sans-serif;
            margin-bottom: 8px;
        }

        .header-left p {
            color: var(--gray-color);
            font-size: 14px;
        }

        .header-right {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .step-indicator {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .step {
            display: flex;
            flex-direction: column;
            align-items: center;
            position: relative;
        }

        .step-number {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background-color: var(--light-gray);
            color: var(--gray-color);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            font-size: 14px;
            transition: var(--transition);
        }

        .step.active .step-number {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            box-shadow: 0 4px 12px rgba(67, 97, 238, 0.3);
        }

        .step.completed .step-number {
            background-color: var(--success-color);
            color: white;
        }

        .step.completed .step-number::after {
            content: "\f00c";
            font-family: "Font Awesome 6 Free";
            font-weight: 900;
        }

        .step-label {
            font-size: 12px;
            color: var(--gray-color);
            margin-top: 8px;
            font-weight: 500;
            text-align: center;
            white-space: nowrap;
        }

        .step.active .step-label {
            color: var(--primary-color);
            font-weight: 600;
        }

        /* Progress Bar */
        .progress-container {
            width: 100%;
            height: 6px;
            background-color: var(--light-gray);
            border-radius: 3px;
            margin-top: 20px;
            position: relative;
            overflow: hidden;
        }

        .progress-bar {
            height: 100%;
            background: linear-gradient(to right, var(--primary-color), var(--secondary-color));
        }

        /* Main Layout */
        .checkout-layout {
            display: grid;
            grid-template-columns: 1fr 400px;
            gap: 24px;
        }

        @media (max-width: 1024px) {
            .checkout-layout {
                grid-template-columns: 1fr;
            }
        }

        /* Left Column - Forms */
        .forms-section {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        /* Form Card */
        .form-card {
            background-color: white;
            border-radius: var(--border-radius);
            overflow: hidden;
            box-shadow: var(--box-shadow);
            border: 1px solid var(--light-gray);
        }

        .form-card-header {
            padding: 25px 30px;
            background: linear-gradient(135deg, #1e293b 0%, #334155 100%);
            color: white;
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .form-card-header i {
            font-size: 24px;
            color: var(--accent-color);
        }

        .form-card-header h2 {
            font-size: 20px;
            font-weight: 700;
            font-family: 'Poppins', sans-serif;
        }

        .form-card-body {
            padding: 20px 24px;
        }

        /* Form Groups */
        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
        }

        @media (max-width: 768px) {
            .form-grid {
                grid-template-columns: 1fr;
            }
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-label {
            display: block;
            margin-bottom: 10px;
            font-weight: 600;
            color: var(--dark-color);
            font-size: 14px;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .form-label .required {
            color: var(--danger-color);
            font-size: 18px;
        }

        .form-input, .form-select, .form-textarea {
            width: 100%;
            padding: 15px 20px;
            border: 2px solid var(--light-gray);
            border-radius: var(--border-radius-sm);
            font-size: 15px;
            font-family: 'Inter', sans-serif;
            transition: var(--transition);
            background-color: white;
        }

        .form-input:focus, .form-select:focus, .form-textarea:focus {
            outline: none;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.15);
        }

        .form-textarea {
            min-height: 120px;
            resize: vertical;
        }

        .form-input.error, .form-select.error, .form-textarea.error {
            border-color: var(--danger-color);
            background-color: rgba(231, 76, 60, 0.02);
        }

        .error-message {
            color: var(--danger-color);
            font-size: 13px;
            margin-top: 8px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .error-message i {
            font-size: 14px;
        }

        /* Shipping Options */
        .shipping-options {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            margin-top: 15px;
        }

        .shipping-option {
            border: 2px solid var(--light-gray);
            border-radius: var(--border-radius-sm);
            padding: 20px;
            cursor: pointer;
            transition: var(--transition);
            position: relative;
        }

        .shipping-option:hover {
            border-color: var(--primary-color);
            transform: translateY(-2px);
        }

        .shipping-option.selected {
            border-color: var(--primary-color);
            background-color: rgba(67, 97, 238, 0.05);
        }

        .shipping-option input[type="radio"] {
            position: absolute;
            opacity: 0;
            width: 0;
            height: 0;
        }

        .shipping-icon {
            width: 50px;
            height: 50px;
            border-radius: 12px;
            background-color: rgba(67, 97, 238, 0.1);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            color: var(--primary-color);
            margin-bottom: 15px;
        }

        .shipping-info h4 {
            font-weight: 600;
            margin-bottom: 8px;
            font-size: 16px;
        }

        .shipping-info p {
            color: var(--gray-color);
            font-size: 13px;
            margin-bottom: 10px;
        }

        .shipping-price {
            font-size: 18px;
            font-weight: 700;
            color: var(--primary-color);
        }

        .shipping-estimate {
            font-size: 12px;
            color: var(--gray-color);
            margin-top: 5px;
        }

        /* Payment Methods */
        .payment-methods {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 15px;
            margin-top: 15px;
        }

        .payment-method {
            border: 2px solid var(--light-gray);
            border-radius: var(--border-radius-sm);
            padding: 20px;
            cursor: pointer;
            transition: var(--transition);
            text-align: center;
            position: relative;
        }

        .payment-method:hover {
            border-color: var(--primary-color);
            transform: translateY(-2px);
        }

        .payment-method.selected {
            border-color: var(--primary-color);
            background-color: rgba(67, 97, 238, 0.05);
        }

        .payment-method input[type="radio"] {
            position: absolute;
            opacity: 0;
            width: 0;
            height: 0;
        }

        .payment-icon {
            font-size: 32px;
            margin-bottom: 15px;
            color: var(--primary-color);
        }

        .payment-name {
            font-weight: 600;
            margin-bottom: 5px;
        }

        .payment-desc {
            font-size: 12px;
            color: var(--gray-color);
        }

        /* Right Column - Order Summary */
        .order-summary {
            position: sticky;
            top: 30px;
        }

        .summary-card {
            background-color: white;
            border-radius: var(--border-radius);
            overflow: hidden;
            box-shadow: var(--box-shadow-lg);
            border: 1px solid var(--light-gray);
            margin-bottom: 20px;
        }

        .summary-header {
            padding: 25px 30px;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
        }

        .summary-header h2 {
            font-size: 20px;
            font-weight: 700;
            font-family: 'Poppins', sans-serif;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .summary-body {
            padding: 20px 24px;
        }

        /* Cart Items */
        .cart-items {
            max-height: 260px;
            overflow-y: auto;
            margin-bottom: 20px;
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
            width: 70px;
            height: 70px;
            border-radius: 10px;
            object-fit: cover;
            background-color: #f8f9fa;
        }

        .cart-item-info {
            flex: 1;
        }

        .cart-item-name {
            font-weight: 600;
            margin-bottom: 5px;
            font-size: 15px;
        }

        .cart-item-meta {
            font-size: 13px;
            color: var(--gray-color);
            margin-bottom: 8px;
        }

        .cart-item-price {
            font-weight: 700;
            color: var(--primary-color);
            font-size: 16px;
        }

        /* Summary Breakdown */
        .summary-breakdown {
            margin-top: 25px;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 0;
            border-bottom: 1px solid var(--light-gray);
        }

        .summary-row:last-child {
            border-bottom: none;
        }

        .summary-row.total {
            font-size: 20px;
            font-weight: 700;
            color: var(--dark-color);
            padding-top: 15px;
            margin-top: 15px;
            border-top: 2px dashed var(--light-gray);
        }

        .summary-label {
            color: var(--gray-color);
        }

        .summary-value {
            font-weight: 600;
            color: var(--dark-color);
        }

        .discount-badge {
            background-color: var(--success-color);
            color: white;
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            margin-left: 10px;
        }

        /* Promo Code */
        .promo-section {
            margin-top: 16px;
            padding: 20px;
            background-color: #f8fafc;
            border-radius: var(--border-radius-sm);
            border: 1px solid var(--light-gray);
        }

        .promo-title {
            font-weight: 600;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .promo-input-group {
            display: flex;
            gap: 10px;
        }

        .promo-input {
            flex: 1;
            padding: 12px 15px;
            border: 2px solid var(--light-gray);
            border-radius: var(--border-radius-sm);
            font-size: 14px;
        }

        .promo-input:focus {
            outline: none;
            border-color: var(--primary-color);
        }

        .apply-promo {
            padding: 12px 20px;
            background-color: var(--primary-color);
            color: white;
            border: none;
            border-radius: var(--border-radius-sm);
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
        }

        .apply-promo:hover {
            background-color: var(--primary-dark);
        }

        /* Action Buttons */
        .action-buttons {
            display: flex;
            flex-direction: column;
            gap: 15px;
            margin-top: 30px;
        }

        .btn {
            padding: 14px 24px;
            border-radius: var(--border-radius-sm);
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
            border: none;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            font-family: 'Inter', sans-serif;
            text-decoration: none;
            text-align: center;
        }

        .btn-primary {
            background: linear-gradient(to right, var(--primary-color), var(--secondary-color));
            color: white;
            box-shadow: 0 4px 15px rgba(67, 97, 238, 0.3);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(67, 97, 238, 0.4);
        }

        .btn-secondary {
            background-color: white;
            color: var(--dark-color);
            border: 2px solid var(--light-gray);
        }

        .btn-secondary:hover {
            background-color: #f8f9fa;
            border-color: var(--primary-color);
            color: var(--primary-color);
        }

        .btn-tertiary {
            background-color: transparent;
            color: var(--gray-color);
        }

        .btn-tertiary:hover {
            color: var(--dark-color);
        }

        /* Security Badges */
        .security-badges {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-top: 25px;
            flex-wrap: wrap;
        }

        .security-badge {
            display: flex;
            align-items: center;
            gap: 8px;
            color: var(--gray-color);
            font-size: 13px;
        }

        .security-badge i {
            color: var(--success-color);
            font-size: 16px;
        }

        /* Alerts */
        .alert {
            padding: 15px 20px;
            border-radius: var(--border-radius-sm);
            margin-bottom: 20px;
            font-size: 14px;
            display: flex;
            align-items: center;
            gap: 12px;
            animation: slideIn 0.3s ease-out;
        }

        @keyframes slideIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .alert-warning {
            background-color: rgba(243, 156, 18, 0.1);
            color: #b45309;
            border-left: 4px solid var(--warning-color);
        }

        .alert-success {
            background-color: rgba(46, 204, 113, 0.1);
            color: #166534;
            border-left: 4px solid var(--success-color);
        }

        .alert-info {
            background-color: rgba(52, 152, 219, 0.1);
            color: #1e40af;
            border-left: 4px solid #3498db;
        }

        .alert i {
            font-size: 18px;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .checkout-header {
                flex-direction: column;
                text-align: center;
            }
            
            .step-indicator {
                width: 100%;
                justify-content: center;
            }
            
            .header-right {
                width: 100%;
                justify-content: center;
            }
            
            .form-card-body {
                padding: 20px;
            }
            
            .summary-body {
                padding: 20px;
            }
            
            .btn {
                padding: 15px 20px;
                font-size: 15px;
            }
        }

        @media (max-width: 480px) {
            .checkout-container {
                padding: 15px;
            }
            
            .shipping-options, .payment-methods {
                grid-template-columns: 1fr;
            }
            
            .step-label {
                font-size: 11px;
            }
        }

        /* Loading States */
        .loading {
            position: relative;
            overflow: hidden;
        }

        .loading::after {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
            animation: loading 1.5s infinite;
        }

        @keyframes loading {
            0% { left: -100%; }
            100% { left: 100%; }
        }

        /* Empty State */
        .empty-cart {
            text-align: center;
            padding: 40px 20px;
        }

        .empty-cart-icon {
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

        .empty-cart h4 {
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 10px;
            color: var(--dark-color);
        }

        .empty-cart p {
            color: var(--gray-color);
            margin-bottom: 25px;
            max-width: 300px;
            margin-left: auto;
            margin-right: auto;
        }

        /* Tooltip */
        .tooltip {
            position: relative;
            display: inline-block;
        }

        .tooltip .tooltip-text {
            visibility: hidden;
            width: 200px;
            background-color: var(--dark-color);
            color: white;
            text-align: center;
            border-radius: 6px;
            padding: 10px;
            position: absolute;
            z-index: 1;
            bottom: 125%;
            left: 50%;
            transform: translateX(-50%);
            opacity: 0;
            transition: opacity 0.3s;
            font-size: 12px;
            font-weight: normal;
        }

        .tooltip:hover .tooltip-text {
            visibility: visible;
            opacity: 1;
        }
    </style>
</head>
<body>
    <div class="checkout-container">
        <form id="checkoutForm" method="POST" action="{{ route('pelanggan.checkout.process') }}">
            @csrf

        <!-- Checkout Header -->
        <div class="checkout-header">
            <div class="header-left">
                <h1>Checkout Pesanan</h1>
                <p>Lengkapi data pengiriman dan pembayaran untuk menyelesaikan pesanan</p>
            </div>
            
            <div class="header-right">
                <div class="step-indicator">
                    <div class="step active" id="step1">
                        <div class="step-number">1</div>
                        <div class="step-label">Pengiriman</div>
                    </div>
                    <div class="step" id="step2">
                        <div class="step-number">2</div>
                        <div class="step-label">Pembayaran</div>
                    </div>
                    <div class="step" id="step3">
                        <div class="step-number">3</div>
                        <div class="step-label">Konfirmasi</div>
                    </div>
                </div>
            </div>
            
            <div class="progress-container">
                <div class="progress-bar" id="progressBar"></div>
            </div>
        </div>

        <!-- Alert Container -->
        <div id="alertContainer"></div>

        <div class="checkout-layout">
            <!-- Left Column - Forms -->
            <div class="forms-section">
                <!-- Shipping Information Form -->
                <div class="form-card" id="shippingForm">
                    <div class="form-card-header">
                        <i class="fas fa-truck"></i>
                        <h2>Informasi Pengiriman</h2>
                    </div>
                    
                    <div class="form-card-body">
                        <div class="form-grid">
                            <div class="form-group">
                                <label class="form-label">
                                    Nama Lengkap <span class="required">*</span>
                                </label>
                                <input type="text" class="form-input" id="fullName" name="full_name" placeholder="Masukkan nama penerima" required>
                                <div class="error-message" id="fullNameError" style="display: none;">
                                    <i class="fas fa-exclamation-circle"></i>
                                    <span>Nama lengkap harus diisi</span>
                                </div>
                            </div>
                            
                            <div class="form-group">
                                <label class="form-label">
                                    Nomor Telepon <span class="required">*</span>
                                </label>
                                <input type="tel" class="form-input" id="phone" name="phone" placeholder="08xxxx" required>
                                <div class="error-message" id="phoneError" style="display: none;">
                                    <i class="fas fa-exclamation-circle"></i>
                                    <span>Nomor telepon harus diisi</span>
                                </div>
                            </div>
                            
                            <div class="form-group" style="grid-column: 1 / -1;">
                                <label class="form-label">
                                    Alamat Lengkap <span class="required">*</span>
                                </label>
                                <textarea class="form-textarea" id="address" name="address" placeholder="Contoh: Jl. Merdeka No. 123, RT 01/RW 02, Kel. Sukajadi, Kec. Sukajadi" required></textarea>
                                <div class="error-message" id="addressError" style="display: none;">
                                    <i class="fas fa-exclamation-circle"></i>
                                    <span>Alamat lengkap harus diisi</span>
                                </div>
                            </div>
                            
                            <div class="form-group">
                                <label class="form-label">
                                    Provinsi <span class="required">*</span>
                                </label>
                                <select class="form-select" id="province" required>
                                    <option value="">Pilih Provinsi</option>
                                    @isset($provinces)
                                        @foreach ($provinces as $province)
                                            <option value="{{ $province['id'] }}">{{ $province['name'] }}</option>
                                        @endforeach
                                    @endisset
                                </select>
                                <div class="error-message" id="provinceError" style="display: none;">
                                    <i class="fas fa-exclamation-circle"></i>
                                    <span>Pilih provinsi</span>
                                </div>
                            </div>
                            
                            <div class="form-group">
                                <label class="form-label">
                                    Kota/Kabupaten <span class="required">*</span>
                                </label>
                                <select class="form-select" id="city" name="destination_city_id" required disabled>
                                    <option value="">Pilih Kota/Kabupaten</option>
                                </select>
                                <div class="error-message" id="cityError" style="display: none;">
                                    <i class="fas fa-exclamation-circle"></i>
                                    <span>Pilih kota/kabupaten</span>
                                </div>
                            </div>
                            
                            <div class="form-group">
                                <label class="form-label">
                                    Kode Pos <span class="required">*</span>
                                </label>
                                <input type="text" class="form-input" id="postalCode" name="postal_code" placeholder="40123" required>
                                <div class="error-message" id="postalCodeError" style="display: none;">
                                    <i class="fas fa-exclamation-circle"></i>
                                    <span>Kode pos harus diisi</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Shipping Method -->
                <div class="form-card" id="shippingMethod">
                    <div class="form-card-header">
                        <i class="fas fa-shipping-fast"></i>
                        <h2>Metode Pengiriman</h2>
                    </div>
                    
                    <div class="form-card-body">
                        <div class="form-group">
                            <label class="form-label">
                                Pilih Kurir <span class="required">*</span>
                            </label>
                            <select class="form-select" id="courier" name="courier" required>
                                <option value="">Pilih Kurir</option>
                                <option value="jne">JNE</option>
                                <option value="pos">POS Indonesia</option>
                                <option value="tiki">TIKI</option>
                            </select>
                            <div class="error-message" id="courierError" style="display: none;">
                                <i class="fas fa-exclamation-circle"></i>
                                <span>Pilih kurir pengiriman</span>
                            </div>
                        </div>
                        
                        <div id="shippingOptionsContainer" style="display: none;">
                            <label class="form-label">Pilih Layanan</label>
                            <div class="shipping-options" id="shippingOptions"></div>
                        </div>
                    </div>
                </div>

                <!-- Payment Method -->
                <div class="form-card" id="paymentMethod">
                    <div class="form-card-header">
                        <i class="fas fa-credit-card"></i>
                        <h2>Metode Pembayaran</h2>
                    </div>
                    
                    <div class="form-card-body">
                        <div class="payment-methods">
                            <label class="payment-method" id="codMethod">
                                <input type="radio" name="payment_method" value="cod">
                                <div class="payment-icon">
                                    <i class="fas fa-money-bill-wave"></i>
                                </div>
                                <div class="payment-name">COD</div>
                                <div class="payment-desc">Bayar di Tempat</div>
                            </label>
                            
                            <label class="payment-method" id="transferMethod">
                                <input type="radio" name="payment_method" value="transfer">
                                <div class="payment-icon">
                                    <i class="fas fa-university"></i>
                                </div>
                                <div class="payment-name">Transfer Bank</div>
                                <div class="payment-desc">BCA, BRI, Mandiri</div>
                            </label>
                            
                            <label class="payment-method" id="ewalletMethod">
                                <input type="radio" name="payment_method" value="ewallet">
                                <div class="payment-icon">
                                    <i class="fas fa-wallet"></i>
                                </div>
                                <div class="payment-name">E-Wallet</div>
                                <div class="payment-desc">OVO, GoPay, Dana</div>
                            </label>
                            
                            <label class="payment-method" id="qrisMethod">
                                <input type="radio" name="payment_method" value="qris">
                                <div class="payment-icon">
                                    <i class="fas fa-qrcode"></i>
                                </div>
                                <div class="payment-name">QRIS</div>
                                <div class="payment-desc">Scan QR Code</div>
                            </label>
                        </div>
                        <div class="error-message" id="paymentError" style="display: none; margin-top: 15px;">
                            <i class="fas fa-exclamation-circle"></i>
                            <span>Pilih metode pembayaran</span>
                        </div>
                    </div>
                </div>

                <!-- Order Notes -->
                <div class="form-card">
                    <div class="form-card-header">
                        <i class="fas fa-sticky-note"></i>
                        <h2>Catatan Pesanan (Opsional)</h2>
                    </div>
                    
                    <div class="form-card-body">
                        <div class="form-group">
                            <textarea class="form-textarea" id="notes" name="notes" placeholder="Contoh: Tolong bungkus dengan rapat, kirim pagi hari, dll."></textarea>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column - Order Summary -->
            <div class="order-summary">
                <!-- Order Summary Card -->
                <div class="summary-card">
                    <div class="summary-header">
                        <h2><i class="fas fa-receipt"></i> Ringkasan Pesanan</h2>
                    </div>
                    
                    <div class="summary-body">
                        <!-- Cart Items -->
                        <div class="cart-items" id="cartItemsContainer">
                            <!-- Cart items will be loaded here -->
                        </div>
                        
                        <!-- Empty Cart State -->
                        <div class="empty-cart" id="emptyCartState" style="display: none;">
                            <div class="empty-cart-icon">
                                <i class="fas fa-shopping-cart"></i>
                            </div>
                            <h4>Keranjang Kosong</h4>
                            <p>Silakan tambahkan produk ke keranjang terlebih dahulu</p>
                            <a href="{{ route('pelanggan.dashboard') }}" class="btn btn-primary">
                                <i class="fas fa-shopping-bag"></i>
                                Belanja Sekarang
                            </a>
                        </div>
                        
                        <!-- Summary Breakdown -->
                        <div class="summary-breakdown" id="summaryBreakdown" style="display: none;">
                            <div class="summary-row">
                                <span class="summary-label">Subtotal</span>
                                <span class="summary-value" id="subtotal">Rp 0</span>
                            </div>
                            <div class="summary-row">
                                <span class="summary-label">Ongkos Kirim</span>
                                <span class="summary-value" id="shippingCost">Rp 0</span>
                            </div>
                            <div class="summary-row">
                                <span class="summary-label">Diskon</span>
                                <span class="summary-value">- <span id="discount">Rp 0</span></span>
                            </div>
                            <div class="summary-row total">
                                <span class="summary-label">Total Pembayaran</span>
                                <span class="summary-value" id="totalAmount">Rp 0</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Promo Code -->
                <div class="promo-section">
                    <div class="promo-title">
                        <i class="fas fa-tag"></i> Kode Promo
                    </div>
                    <div class="promo-input-group">
                        <input type="text" class="promo-input" id="promoCode" placeholder="Masukkan kode promo">
                        <button class="apply-promo" id="applyPromo">Terapkan</button>
                    </div>
                    <div class="error-message" id="promoError" style="display: none; margin-top: 10px;">
                        <i class="fas fa-exclamation-circle"></i>
                        <span>Kode promo tidak valid</span>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="action-buttons">
                    <button type="button" class="btn btn-primary" id="completeOrderBtn" disabled>
                        <i class="fas fa-lock"></i>
                        <span>Bayar Sekarang</span>
                    </button>
                    <a href="{{ route('pelanggan.dashboard') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i>
                        Lanjutkan Belanja
                    </a>
                    <a href="{{ route('pelanggan.dashboard') }}" class="btn btn-tertiary">
                        <i class="fas fa-shopping-cart"></i>
                        Lihat Keranjang
                    </a>
                </div>

                <!-- Security Badges -->
                <div class="security-badges">
                    <div class="security-badge">
                        <i class="fas fa-shield-alt"></i>
                        <span>Pembayaran Aman</span>
                    </div>
                    <div class="security-badge">
                        <i class="fas fa-lock"></i>
                        <span>Data Terenkripsi</span>
                    </div>
                    <div class="security-badge">
                        <i class="fas fa-headset"></i>
                        <span>24/7 Support</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <input type="hidden" name="cart_data" id="cartDataInput">
    <input type="hidden" name="city" id="cityText">
    </form>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Initialize checkout
            initCheckout();
        });
        
        function initCheckout() {
            // DOM Elements
            const cartItemsContainer = document.getElementById('cartItemsContainer');
            const emptyCartState = document.getElementById('emptyCartState');
            const summaryBreakdown = document.getElementById('summaryBreakdown');
            const completeOrderBtn = document.getElementById('completeOrderBtn');
            const alertContainer = document.getElementById('alertContainer');
            const checkoutForm = document.getElementById('checkoutForm');
            const cartDataInput = document.getElementById('cartDataInput');
            const cityTextInput = document.getElementById('cityText');
            
            // State
            let cart = JSON.parse(localStorage.getItem('cart')) || [];
            let shippingCost = 0;
            let discount = 0;
            let selectedShippingOption = null;
            let selectedPaymentMethod = null;
            
            // Initialize
            renderCart();
            updateOrderSummary();
            setupEventListeners();
            
            // Render cart items
            function renderCart() {
                if (cart.length === 0) {
                    cartItemsContainer.innerHTML = '';
                    emptyCartState.style.display = 'block';
                    summaryBreakdown.style.display = 'none';
                    completeOrderBtn.disabled = true;
                    return;
                }
                
                emptyCartState.style.display = 'none';
                summaryBreakdown.style.display = 'block';
                
                let html = '';
                cart.forEach((item, index) => {
                    html += `
                        <div class="cart-item">
                            <img src="${item.image}" alt="${item.name}" class="cart-item-image">
                            <div class="cart-item-info">
                                <div class="cart-item-name">${item.name}</div>
                                <div class="cart-item-meta">Qty: ${item.quantity} × Rp ${formatNumber(item.price)}</div>
                                <div class="cart-item-price">Rp ${formatNumber(item.price * item.quantity)}</div>
                            </div>
                        </div>
                    `;
                });
                
                cartItemsContainer.innerHTML = html;
            }
            
            // Calculate subtotal
            function calculateSubtotal() {
                return cart.reduce((total, item) => total + (item.price * item.quantity), 0);
            }
            
            // Update order summary
            function updateOrderSummary() {
                const subtotal = calculateSubtotal();
                const total = subtotal + shippingCost - discount;
                
                document.getElementById('subtotal').textContent = `Rp ${formatNumber(subtotal)}`;
                document.getElementById('shippingCost').textContent = `Rp ${formatNumber(shippingCost)}`;
                document.getElementById('discount').textContent = `Rp ${formatNumber(discount)}`;
                document.getElementById('totalAmount').textContent = `Rp ${formatNumber(total)}`;
                
                // Enable/disable complete order button
                completeOrderBtn.disabled = !(cart.length > 0 && selectedShippingOption && selectedPaymentMethod);
            }
            
            // Format number with thousand separators
            function formatNumber(number) {
                return number.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
            }
            
            // Setup event listeners
            function setupEventListeners() {
                // Province change
                document.getElementById('province').addEventListener('change', function() {
                    const provinceId = this.value;
                    if (provinceId) {
                        loadCities(provinceId);
                    }
                });
                
                // Courier change
                document.getElementById('courier').addEventListener('change', function() {
                    const courier = this.value;
                    if (courier) {
                        loadShippingOptions(courier);
                    }
                });
                
                // Payment method selection
                document.querySelectorAll('.payment-method').forEach(method => {
                    method.addEventListener('click', function() {
                        // Remove selected class from all
                        document.querySelectorAll('.payment-method').forEach(m => {
                            m.classList.remove('selected');
                        });
                        // Add selected class to clicked
                        this.classList.add('selected');
                        selectedPaymentMethod = this.querySelector('input').value;
                        updateOrderSummary();
                        document.getElementById('paymentError').style.display = 'none';
                    });
                });
                
                // Promo code
                document.getElementById('applyPromo').addEventListener('click', applyPromoCode);
                
                // Complete order
                completeOrderBtn.addEventListener('click', completeOrder);
                
                // Form validation
                document.querySelectorAll('.form-input, .form-select, .form-textarea').forEach(input => {
                    input.addEventListener('blur', validateField);
                    input.addEventListener('input', function() {
                        this.classList.remove('error');
                        const errorId = this.id + 'Error';
                        const errorElement = document.getElementById(errorId);
                        if (errorElement) {
                            errorElement.style.display = 'none';
                        }
                    });
                });
                
                // City change -> simpan nama kota ke hidden cityText
                document.getElementById('city').addEventListener('change', function() {
                    const sel = this.options[this.selectedIndex];
                    if (cityTextInput && sel) {
                        cityTextInput.value = sel.text;
                    }
                });
            }
            
            // Load cities from server
            function loadCities(provinceId) {
                const citySelect = document.getElementById('city');
                citySelect.innerHTML = '<option value="">Memuat kota...</option>';
                citySelect.disabled = true;
                
                fetch(`{{ route('pelanggan.rajaongkir.cities') }}?province_id=${provinceId}`)
                    .then(response => response.json())
                    .then(data => {
                        citySelect.innerHTML = '<option value="">Pilih Kota/Kabupaten</option>';
                        data.forEach(city => {
                            const option = document.createElement('option');
                            option.value = city.id;
                            option.textContent = city.name;
                            citySelect.appendChild(option);
                        });
                        citySelect.disabled = false;
                    })
                    .catch(error => {
                        console.error('Error loading cities:', error);
                        citySelect.innerHTML = '<option value="">Gagal memuat kota</option>';
                        showAlert('Gagal memuat daftar kota/kabupaten', 'warning');
                    });
            }
            
            // Load shipping options
            function loadShippingOptions(courier) {
                const cityId = document.getElementById('city').value;
                if (!cityId) {
                    showAlert('Pilih kota/kabupaten terlebih dahulu', 'warning');
                    return;
                }
                
                const container = document.getElementById('shippingOptions');
                container.innerHTML = '<div class="loading" style="height: 100px;"></div>';
                document.getElementById('shippingOptionsContainer').style.display = 'block';
                
                fetch('{{ route('pelanggan.rajaongkir.shipping-cost') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        destination_city_id: cityId,
                        courier: courier
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.error) {
                        throw new Error(data.error_message || 'Gagal memuat opsi pengiriman');
                    }
                    
                    container.innerHTML = '';
                    
                    if (!data.options || data.options.length === 0) {
                        container.innerHTML = '<div class="alert alert-warning">Tidak ada layanan pengiriman tersedia</div>';
                        return;
                    }
                    
                    data.options.forEach((option, index) => {
                        const optionElement = document.createElement('label');
                        optionElement.className = 'shipping-option';
                        optionElement.innerHTML = `
                            <input type="radio" name="shipping_option" value="${index}">
                            <div class="shipping-icon">
                                <i class="fas fa-box"></i>
                            </div>
                            <div class="shipping-info">
                                <h4>${option.service}</h4>
                                <p>${option.description || 'Layanan pengiriman reguler'}</p>
                                <div class="shipping-price">Rp ${formatNumber(option.cost)}</div>
                                <div class="shipping-estimate">Estimasi: ${option.etd} hari</div>
                            </div>
                        `;
                        
                        optionElement.addEventListener('click', function() {
                            // Remove selected class from all
                            document.querySelectorAll('.shipping-option').forEach(opt => {
                                opt.classList.remove('selected');
                            });
                            // Add selected class to clicked
                            this.classList.add('selected');
                            selectedShippingOption = option;
                            shippingCost = option.cost;
                            updateOrderSummary();
                        });
                        
                        container.appendChild(optionElement);
                        
                        // Auto-select first option
                        if (index === 0) {
                            optionElement.click();
                        }
                    });
                })
                .catch(error => {
                    console.error('Error loading shipping options:', error);
                    container.innerHTML = '<div class="alert alert-warning">Gagal memuat opsi pengiriman</div>';
                    showAlert(error.message || 'Gagal memuat opsi pengiriman', 'warning');
                });
            }
            
            // Apply promo code
            function applyPromoCode() {
                const promoCode = document.getElementById('promoCode').value.trim();
                const promoError = document.getElementById('promoError');
                
                if (!promoCode) {
                    promoError.textContent = 'Masukkan kode promo';
                    promoError.style.display = 'flex';
                    return;
                }
                
                // Simulate promo validation
                const validPromos = {
                    'DISKON10': 0.1,
                    'WELCOME20': 0.2,
                    'PHONESTORE': 0.15
                };
                
                if (validPromos[promoCode.toUpperCase()]) {
                    const subtotal = calculateSubtotal();
                    discount = Math.floor(subtotal * validPromos[promoCode.toUpperCase()]);
                    promoError.style.display = 'none';
                    updateOrderSummary();
                    showAlert(`Promo berhasil diterapkan! Diskon: Rp ${formatNumber(discount)}`, 'success');
                } else {
                    promoError.textContent = 'Kode promo tidak valid atau sudah kedaluwarsa';
                    promoError.style.display = 'flex';
                }
            }
            
            // Validate form field
            function validateField() {
                const value = this.value.trim();
                const fieldId = this.id;
                const errorElement = document.getElementById(fieldId + 'Error');
                
                if (!value && this.hasAttribute('required')) {
                    this.classList.add('error');
                    if (errorElement) {
                        errorElement.style.display = 'flex';
                    }
                    return false;
                }
                
                // Additional validations
                if (fieldId === 'phone' && value) {
                    const phoneRegex = /^[0-9]{10,13}$/;
                    if (!phoneRegex.test(value.replace(/[^0-9]/g, ''))) {
                        this.classList.add('error');
                        errorElement.textContent = 'Format nomor telepon tidak valid';
                        errorElement.style.display = 'flex';
                        return false;
                    }
                }
                
                if (fieldId === 'postalCode' && value) {
                    const postalRegex = /^[0-9]{5}$/;
                    if (!postalRegex.test(value)) {
                        this.classList.add('error');
                        errorElement.textContent = 'Kode pos harus 5 digit angka';
                        errorElement.style.display = 'flex';
                        return false;
                    }
                }
                
                return true;
            }
            
            // Validate entire form
            function validateForm() {
                let isValid = true;
                
                const requiredFields = [
                    'fullName', 'phone', 'address', 'province', 'city', 
                    'postalCode', 'courier'
                ];
                
                requiredFields.forEach(fieldId => {
                    const field = document.getElementById(fieldId);
                    if (field && !validateField.call(field)) {
                        isValid = false;
                    }
                });
                
                // Check shipping option
                if (!selectedShippingOption) {
                    showAlert('Pilih opsi pengiriman', 'warning');
                    isValid = false;
                }
                
                // Check payment method
                if (!selectedPaymentMethod) {
                    document.getElementById('paymentError').style.display = 'flex';
                    isValid = false;
                }
                
                return isValid;
            }
            
            // Complete order
            function completeOrder() {
                if (!validateForm()) {
                    showAlert('Harap lengkapi semua data yang diperlukan', 'warning');
                    return;
                }
                
                // Siapkan hidden input sebelum submit ke backend
                const citySelect = document.getElementById('city');
                if (cityTextInput && citySelect && citySelect.selectedIndex >= 0) {
                    cityTextInput.value = citySelect.options[citySelect.selectedIndex].text;
                }
                if (cartDataInput) {
                    cartDataInput.value = JSON.stringify(cart);
                }

                // Show loading state
                completeOrderBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Memproses...';
                completeOrderBtn.disabled = true;
                
                // Hapus cart di localStorage dan submit form ke backend (akan diarahkan ke Midtrans di controller)
                localStorage.removeItem('cart');
                if (checkoutForm) {
                    checkoutForm.submit();
                }
            }
            
            // Show alert
            function showAlert(message, type = 'info') {
                const alertTypes = {
                    'success': 'alert-success',
                    'warning': 'alert-warning',
                    'info': 'alert-info'
                };
                
                const alert = document.createElement('div');
                alert.className = `alert ${alertTypes[type] || 'alert-info'}`;
                alert.innerHTML = `
                    <i class="fas fa-${type === 'success' ? 'check-circle' : type === 'warning' ? 'exclamation-triangle' : 'info-circle'}"></i>
                    <span>${message}</span>
                `;
                
                alertContainer.appendChild(alert);
                
                // Auto remove after 5 seconds
                setTimeout(() => {
                    if (alert.parentNode) {
                        alert.remove();
                    }
                }, 5000);
            }
        }
    </script>
</body>
</html>