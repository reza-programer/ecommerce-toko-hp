<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Daftar | Akun Pelanggan</title>
    <link rel="icon" href="{{ asset('assets/img/icon.ico') }}" type="image/x-icon"/>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    
    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --primary-color: #4361ee;
            --primary-dark: #3a56d4;
            --secondary-color: #7209b7;
            --accent-color: #4cc9f0;
            --light-color: #f8f9fa;
            --dark-color: #212529;
            --gray-color: #6c757d;
            --light-gray: #e9ecef;
            --success-color: #2ecc71;
            --error-color: #e74c3c;
            --warning-color: #f39c12;
            --border-radius: 12px;
            --box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            --transition: all 0.3s ease;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            color: var(--dark-color);
            line-height: 1.6;
        }

        .register-container {
            display: flex;
            width: 100%;
            max-width: 1040px;
            min-height: 580px;
            background-color: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: var(--box-shadow);
            animation: fadeIn 0.8s ease-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .register-left {
            flex: 1;
            background: linear-gradient(135deg, var(--secondary-color) 0%, var(--primary-color) 100%);
            color: white;
            padding: 38px 30px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }

        .register-left::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -20%;
            width: 300px;
            height: 300px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
        }

        .register-left::after {
            content: '';
            position: absolute;
            bottom: -30%;
            left: -10%;
            width: 200px;
            height: 200px;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 50%;
        }

        .logo {
            display: flex;
            align-items: center;
            margin-bottom: 40px;
            z-index: 1;
            position: relative;
        }

        .logo-icon {
            width: 50px;
            height: 50px;
            background-color: rgba(255, 255, 255, 0.2);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 15px;
            font-size: 24px;
        }

        .logo-text {
            font-size: 24px;
            font-weight: 700;
            font-family: 'Poppins', sans-serif;
        }

        .welcome-text {
            margin-bottom: 30px;
            z-index: 1;
            position: relative;
        }

        .welcome-text h1 {
            font-size: 26px;
            font-weight: 700;
            margin-bottom: 10px;
            font-family: 'Poppins', sans-serif;
        }

        .welcome-text p {
            font-size: 14px;
            opacity: 0.9;
            max-width: 400px;
        }

        .features {
            margin-top: 30px;
            z-index: 1;
            position: relative;
        }

        .feature {
            display: flex;
            align-items: center;
            margin-bottom: 20px;
        }

        .feature i {
            background-color: rgba(255, 255, 255, 0.2);
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 15px;
            font-size: 18px;
        }

        .feature span {
            font-size: 15px;
        }

        .register-right {
            flex: 1.2;
            padding: 38px 30px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            overflow-y: auto;
            max-height: 650px;
        }

        .register-header {
            margin-bottom: 30px;
            text-align: center;
        }

        .register-header h2 {
            font-size: 24px;
            font-weight: 700;
            color: var(--dark-color);
            margin-bottom: 10px;
            font-family: 'Poppins', sans-serif;
        }

        .register-header p {
            color: var(--gray-color);
            font-size: 15px;
        }

        .alert {
            padding: 14px 18px;
            border-radius: 10px;
            margin-bottom: 25px;
            font-size: 14px;
            display: flex;
            align-items: center;
            animation: slideIn 0.5s ease-out;
        }

        @keyframes slideIn {
            from { opacity: 0; transform: translateX(-20px); }
            to { opacity: 1; transform: translateX(0); }
        }

        .alert-danger {
            background-color: rgba(231, 76, 60, 0.1);
            color: #c0392b;
            border-left: 4px solid var(--error-color);
        }

        .alert i {
            margin-right: 10px;
            font-size: 18px;
        }

        .form-group {
            margin-bottom: 22px;
            position: relative;
        }

        .form-label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: var(--dark-color);
            font-size: 15px;
            display: flex;
            align-items: center;
        }

        .required {
            color: var(--error-color);
            margin-left: 4px;
        }

        .input-with-icon {
            position: relative;
        }

        .input-with-icon i {
            position: absolute;
            left: 18px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--gray-color);
            font-size: 18px;
        }

        .form-control {
            width: 100%;
            padding: 12px 18px 12px 46px;
            border: 2px solid var(--light-gray);
            border-radius: var(--border-radius);
            font-size: 16px;
            font-family: 'Inter', sans-serif;
            transition: var(--transition);
            background-color: white;
        }

        select.form-control {
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='%236c757d' viewBox='0 0 16 16'%3E%3Cpath d='M7.247 11.14 2.451 5.658C1.885 5.013 2.345 4 3.204 4h9.592a1 1 0 0 1 .753 1.659l-4.796 5.48a1 1 0 0 1-1.506 0z'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 18px center;
            background-size: 16px;
            padding-right: 50px;
        }

        .form-control:focus {
            outline: none;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.15);
        }

        .password-toggle {
            position: absolute;
            right: 18px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: var(--gray-color);
            font-size: 18px;
            cursor: pointer;
            transition: var(--transition);
        }

        .password-toggle:hover {
            color: var(--primary-color);
        }

        .password-strength {
            margin-top: 8px;
            height: 6px;
            border-radius: 3px;
            background-color: var(--light-gray);
            overflow: hidden;
            position: relative;
        }

        .password-strength-bar {
            height: 100%;
            width: 0%;
            border-radius: 3px;
            transition: var(--transition);
        }

        .strength-weak {
            background-color: var(--error-color);
            width: 25%;
        }

        .strength-medium {
            background-color: var(--warning-color);
            width: 50%;
        }

        .strength-good {
            background-color: #f1c40f;
            width: 75%;
        }

        .strength-strong {
            background-color: var(--success-color);
            width: 100%;
        }

        .password-hints {
            margin-top: 8px;
            font-size: 13px;
            color: var(--gray-color);
            display: none;
        }

        .password-hint {
            display: flex;
            align-items: center;
            margin-bottom: 4px;
        }

        .password-hint i {
            margin-right: 8px;
            font-size: 12px;
        }

        .hint-valid {
            color: var(--success-color);
        }

        .hint-invalid {
            color: var(--gray-color);
        }

        .role-options {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 12px;
            margin-top: 8px;
        }

        .role-option {
            border: 2px solid var(--light-gray);
            border-radius: var(--border-radius);
            padding: 18px 15px;
            text-align: center;
            cursor: pointer;
            transition: var(--transition);
            background-color: white;
            position: relative;
        }

        .role-option:hover {
            border-color: var(--primary-color);
            transform: translateY(-2px);
        }

        .role-option.selected {
            border-color: var(--primary-color);
            background-color: rgba(67, 97, 238, 0.05);
        }

        .role-icon {
            font-size: 28px;
            margin-bottom: 10px;
            color: var(--primary-color);
        }

        .role-name {
            font-weight: 600;
            margin-bottom: 5px;
            font-size: 15px;
        }

        .role-desc {
            font-size: 12px;
            color: var(--gray-color);
        }

        .role-option input[type="radio"] {
            position: absolute;
            opacity: 0;
            width: 0;
            height: 0;
        }

        .terms-container {
            margin: 25px 0;
            padding: 20px;
            background-color: rgba(248, 249, 250, 0.8);
            border-radius: var(--border-radius);
            border: 1px solid var(--light-gray);
        }

        .checkbox-container {
            display: flex;
            align-items: flex-start;
            cursor: pointer;
            user-select: none;
        }

        .checkbox-container input {
            position: absolute;
            opacity: 0;
            cursor: pointer;
            height: 0;
            width: 0;
        }

        .checkmark {
            min-height: 22px;
            min-width: 22px;
            background-color: white;
            border: 2px solid var(--light-gray);
            border-radius: 6px;
            margin-right: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: var(--transition);
            flex-shrink: 0;
            margin-top: 2px;
        }

        .checkbox-container input:checked ~ .checkmark {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
        }

        .checkmark:after {
            content: "";
            display: none;
            color: white;
        }

        .checkbox-container input:checked ~ .checkmark:after {
            display: block;
        }

        .checkbox-container .checkmark:after {
            content: "\f00c";
            font-family: "Font Awesome 6 Free";
            font-weight: 900;
            font-size: 13px;
        }

        .terms-text {
            font-size: 14px;
            color: var(--dark-color);
        }

        .terms-link {
            color: var(--primary-color);
            text-decoration: none;
            font-weight: 500;
        }

        .terms-link:hover {
            text-decoration: underline;
        }

        .form-actions {
            display: flex;
            gap: 15px;
            margin-top: 10px;
        }

        .btn {
            padding: 14px 24px;
            border-radius: var(--border-radius);
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
            font-family: 'Poppins', sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
            border: none;
            flex: 1;
        }

        .btn i {
            margin-right: 10px;
            font-size: 18px;
        }

        .btn-cancel {
            background-color: var(--light-gray);
            color: var(--dark-color);
        }

        .btn-cancel:hover {
            background-color: #dee2e6;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .btn-register {
            background: linear-gradient(to right, var(--secondary-color), var(--primary-color));
            color: white;
        }

        .btn-register:hover {
            transform: translateY(-2px);
            box-shadow: 0 7px 20px rgba(67, 97, 238, 0.3);
        }

        .btn-register:disabled {
            opacity: 0.6;
            cursor: not-allowed;
            transform: none;
            box-shadow: none;
        }

        .login-link {
            text-align: center;
            margin-top: 25px;
            color: var(--gray-color);
            font-size: 15px;
        }

        .login-link a {
            color: var(--primary-color);
            text-decoration: none;
            font-weight: 600;
            margin-left: 5px;
            transition: var(--transition);
        }

        .login-link a:hover {
            text-decoration: underline;
        }

        .progress-steps {
            display: flex;
            justify-content: space-between;
            margin-bottom: 28px;
            position: relative;
        }

        .progress-steps::before {
            content: '';
            position: absolute;
            top: 15px;
            left: 0;
            width: 100%;
            height: 3px;
            background-color: var(--light-gray);
            z-index: 1;
        }

        .progress-bar {
            position: absolute;
            top: 15px;
            left: 0;
            height: 3px;
            background-color: var(--primary-color);
            z-index: 2;
            transition: var(--transition);
        }

        .step {
            display: flex;
            flex-direction: column;
            align-items: center;
            position: relative;
            z-index: 3;
        }

        .step-icon {
            width: 35px;
            height: 35px;
            border-radius: 50%;
            background-color: white;
            border: 3px solid var(--light-gray);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            color: var(--gray-color);
            margin-bottom: 8px;
            transition: var(--transition);
        }

        .step.active .step-icon {
            border-color: var(--primary-color);
            background-color: var(--primary-color);
            color: white;
        }

        .step.completed .step-icon {
            border-color: var(--primary-color);
            background-color: var(--primary-color);
            color: white;
        }

        .step.completed .step-icon::after {
            content: "\f00c";
            font-family: "Font Awesome 6 Free";
            font-weight: 900;
        }

        .step-label {
            font-size: 13px;
            color: var(--gray-color);
            font-weight: 500;
        }

        .step.active .step-label {
            color: var(--primary-color);
            font-weight: 600;
        }

        /* Responsive Styles */
        @media (max-width: 950px) {
            .register-container {
                flex-direction: column;
                max-width: 600px;
            }
            
            .register-left {
                padding: 40px 30px;
            }
            
            .register-right {
                padding: 40px 30px;
                max-height: none;
            }
            
            .welcome-text h1 {
                font-size: 28px;
            }
            
            .role-options {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 480px) {
            body {
                padding: 10px;
            }

            .register-container {
                min-height: auto;
            }

            .register-left {
                padding: 30px 20px;
            }

            .register-right {
                padding: 30px 20px;
                max-height: none;
            }

            .register-header h2 {
                font-size: 22px;
            }
            
            .welcome-text h1 {
                font-size: 22px;
            }

            .progress-steps {
                margin-bottom: 24px;
            }

            .step-icon {
                width: 28px;
                height: 28px;
                border-width: 2px;
                font-size: 13px;
                margin-bottom: 4px;
            }

            .step-label {
                font-size: 11px;
            }

            .form-actions {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    <div class="register-container">
        <!-- Left side with branding -->
        <div class="register-left">
            <div class="logo">
                <div class="logo-icon">
                    <i class="fas fa-user-plus"></i>
                </div>
                <div class="logo-text">PhoneStore</div>
            </div>
            
            <div class="welcome-text">
                <h1>Gabung dengan PhoneStore</h1>
                <p>Buat akun untuk belanja gadget lebih mudah, cepat, dan aman.</p>
            </div>
            
            <div class="features">
                <div class="feature">
                    <i class="fas fa-user-shield"></i>
                    <span>Akun aman untuk mengelola pesanan dan data Anda</span>
                </div>
                <div class="feature">
                    <i class="fas fa-bolt"></i>
                    <span>Proses pendaftaran cepat, hanya beberapa langkah</span>
                </div>
                <div class="feature">
                    <i class="fas fa-headset"></i>
                    <span>Bantuan pelanggan jika ada kendala saat berbelanja</span>
                </div>
            </div>
        </div>
        
        <!-- Right side with registration form -->
        <div class="register-right">
            <div class="register-header">
                <h2>Buat Akun Pelanggan</h2>
                <p>Lengkapi data Anda untuk mulai berbelanja</p>
            </div>
            
            <!-- Progress Steps -->
            <div class="progress-steps">
                <div class="progress-bar" id="progressBar" style="width: 0%;"></div>
                <div class="step active" id="step1">
                    <div class="step-icon">1</div>
                    <div class="step-label">Data Pribadi</div>
                </div>
                <div class="step" id="step2">
                    <div class="step-icon">2</div>
                    <div class="step-label">Detail Akun</div>
                </div>
                <div class="step" id="step3">
                    <div class="step-icon">3</div>
                    <div class="step-label">Konfirmasi</div>
                </div>
            </div>
            
            <!-- Alert Messages -->
            @if ($errors->any())
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-triangle"></i>
                    <div>{{ $errors->first() }}</div>
                </div>
            @endif
            
            <form method="POST" action="{{ route('register') }}" id="registerForm">
                @csrf
                
                <!-- Step 1: Personal Information -->
                <div class="form-step" id="formStep1">
                    <div class="form-group">
                        <label class="form-label" for="name">
                            Nama Lengkap <span class="required">*</span>
                        </label>
                        <div class="input-with-icon">
                            <i class="fas fa-user"></i>
                            <input 
                                type="text" 
                                id="name" 
                                name="name" 
                                class="form-control" 
                                placeholder="Masukkan nama lengkap Anda"
                                value="{{ old('name') }}" 
                                required 
                                autofocus 
                                autocomplete="name"
                            >
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label" for="phone">
                            No. Telepon <span class="required">*</span>
                        </label>
                        <div class="input-with-icon">
                            <i class="fas fa-phone"></i>
                            <input 
                                type="text" 
                                id="phone" 
                                name="phone" 
                                class="form-control" 
                                placeholder="Masukkan nomor telepon aktif"
                                value="{{ old('phone') }}" 
                                required 
                                autocomplete="tel"
                            >
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="address">
                            Alamat Lengkap <span class="required">*</span>
                        </label>
                        <div class="input-with-icon">
                            <i class="fas fa-map-marker-alt"></i>
                            <input
                                type="text"
                                id="address"
                                name="address"
                                class="form-control"
                                placeholder="Nama jalan, nomor rumah, RT/RW, dsb."
                                value="{{ old('address') }}"
                                required
                                autocomplete="street-address"
                            >
                        </div>
                    </div>

                    <div class="form-group" style="display:flex; gap:12px; flex-wrap:wrap;">
                        <div style="flex:1 1 55%; min-width:0;">
                            <label class="form-label" for="city">
                                Kota / Kabupaten
                            </label>
                            <div class="input-with-icon">
                                <i class="fas fa-city"></i>
                                <input
                                    type="text"
                                    id="city"
                                    name="city"
                                    class="form-control"
                                    placeholder="Contoh: Jakarta Selatan"
                                    value="{{ old('city') }}"
                                    autocomplete="address-level2"
                                >
                            </div>
                        </div>

                        <div style="flex:1 1 35%; min-width:0;">
                            <label class="form-label" for="postal_code">
                                Kode Pos
                            </label>
                            <div class="input-with-icon">
                                <i class="fas fa-mail-bulk"></i>
                                <input
                                    type="text"
                                    id="postal_code"
                                    name="postal_code"
                                    class="form-control"
                                    placeholder="Kode pos"
                                    value="{{ old('postal_code') }}"
                                    autocomplete="postal-code"
                                >
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="email">
                            Alamat Email <span class="required">*</span>
                        </label>
                        <div class="input-with-icon">
                            <i class="fas fa-envelope"></i>
                            <input 
                                type="email" 
                                id="email" 
                                name="email" 
                                class="form-control" 
                                placeholder="Masukkan alamat email Anda"
                                value="{{ old('email') }}" 
                                required 
                                autocomplete="email"
                            >
                        </div>
                        <div class="email-validation" id="emailValidation" style="display: none; font-size: 13px; margin-top: 5px;"></div>
                    </div>
                    
                    <input type="hidden" name="role" value="pelanggan">
                    
                    <div class="form-actions">
                        <a href="{{ route('login') }}" class="btn btn-cancel">
                            <i class="fas fa-arrow-left"></i>
                            Kembali ke halaman login
                        </a>
                        <button type="button" class="btn btn-register" id="nextStep1">
                            Lanjut <i class="fas fa-arrow-right"></i>
                        </button>
                    </div>
                </div>
                
                <!-- Step 2: Account Details -->
                <div class="form-step" id="formStep2" style="display: none;">
                    <div class="form-group">
                        <label class="form-label" for="password">
                            Kata Sandi <span class="required">*</span>
                        </label>
                        <div class="input-with-icon">
                            <i class="fas fa-lock"></i>
                            <input 
                                type="password" 
                                id="password" 
                                name="password" 
                                class="form-control" 
                                placeholder="Buat kata sandi yang kuat"
                                required 
                                autocomplete="new-password"
                            >
                            <button type="button" class="password-toggle" id="togglePassword1">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                        <div class="password-strength">
                            <div class="password-strength-bar" id="passwordStrengthBar"></div>
                        </div>
                        <div class="password-hints" id="passwordHints">
                            <div class="password-hint" id="hintLength">
                                <i class="fas fa-circle"></i>
                                <span>At least 8 characters</span>
                            </div>
                            <div class="password-hint" id="hintLowercase">
                                <i class="fas fa-circle"></i>
                                <span>Contains lowercase letter</span>
                            </div>
                            <div class="password-hint" id="hintUppercase">
                                <i class="fas fa-circle"></i>
                                <span>Contains uppercase letter</span>
                            </div>
                            <div class="password-hint" id="hintNumber">
                                <i class="fas fa-circle"></i>
                                <span>Contains number</span>
                            </div>
                            <div class="password-hint" id="hintSpecial">
                                <i class="fas fa-circle"></i>
                                <span>Contains special character</span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label" for="password_confirmation">
                            Konfirmasi Kata Sandi <span class="required">*</span>
                        </label>
                        <div class="input-with-icon">
                            <i class="fas fa-lock"></i>
                            <input 
                                type="password" 
                                id="password_confirmation" 
                                name="password_confirmation" 
                                class="form-control" 
                                placeholder="Masukkan kembali kata sandi Anda"
                                required 
                                autocomplete="new-password"
                            >
                            <button type="button" class="password-toggle" id="togglePassword2">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                        <div class="password-match" id="passwordMatch" style="display: none; font-size: 13px; margin-top: 5px;"></div>
                    </div>
                    
                    <div class="terms-container">
                        <label class="checkbox-container">
                            <input type="checkbox" id="agree" name="agree" required>
                            <span class="checkmark"></span>
                            <span class="terms-text">
                                Saya setuju dengan <a href="#" class="terms-link">Syarat & Ketentuan</a> dan <a href="#" class="terms-link">Kebijakan Privasi</a>
                                <span class="required">*</span>
                            </span>
                        </label>
                    </div>
                    
                    <div class="form-actions">
                        <button type="button" class="btn btn-cancel" id="prevStep2">
                            <i class="fas fa-arrow-left"></i>
                            Sebelumnya
                        </button>
                        <button type="button" class="btn btn-register" id="nextStep2">
                            Next <i class="fas fa-arrow-right"></i>
                        </button>
                    </div>
                </div>
                
                <!-- Step 3: Confirmation -->
                <div class="form-step" id="formStep3" style="display: none;">
                    <div class="form-group">
                        <h3 style="margin-bottom: 20px; color: var(--dark-color);">Periksa Kembali Data Anda</h3>
                        
                        <div class="review-card" style="background-color: rgba(248, 249, 250, 0.8); padding: 25px; border-radius: var(--border-radius); margin-bottom: 25px;">
                            <div class="review-item" style="margin-bottom: 15px; padding-bottom: 15px; border-bottom: 1px solid var(--light-gray);">
                                <div style="font-size: 13px; color: var(--gray-color); margin-bottom: 5px;">Nama Lengkap</div>
                                <div style="font-weight: 600; font-size: 16px;" id="reviewName"></div>
                            </div>
                            <div class="review-item" style="margin-bottom: 15px; padding-bottom: 15px; border-bottom: 1px solid var(--light-gray);">
                                <div style="font-size: 13px; color: var(--gray-color); margin-bottom: 5px;">Alamat Email</div>
                                <div style="font-weight: 600; font-size: 16px;" id="reviewEmail"></div>
                            </div>
                            <div class="review-item" style="margin-bottom: 15px; padding-bottom: 15px; border-bottom: 1px solid var(--light-gray);">
                                <div style="font-size: 13px; color: var(--gray-color); margin-bottom: 5px;">No. Telepon</div>
                                <div style="font-weight: 600; font-size: 16px;" id="reviewPhone"></div>
                            </div>
                            <div class="review-item" style="margin-bottom: 15px; padding-bottom: 15px; border-bottom: 1px solid var(--light-gray);">
                                <div style="font-size: 13px; color: var(--gray-color); margin-bottom: 5px;">Alamat Lengkap</div>
                                <div style="font-weight: 500; font-size: 14px;" id="reviewAddress"></div>
                            </div>
                            <div class="review-item" style="margin-bottom: 15px; padding-bottom: 15px; border-bottom: 1px solid var(--light-gray);">
                                <div style="font-size: 13px; color: var(--gray-color); margin-bottom: 5px;">Kota / Kode Pos</div>
                                <div style="font-weight: 500; font-size: 14px;" id="reviewCityPostal"></div>
                            </div>
                            <div class="review-item">
                                <div style="font-size: 13px; color: var(--gray-color); margin-bottom: 5px;">Tipe Akun</div>
                                <div style="font-weight: 600; font-size: 16px;" id="reviewRole"></div>
                            </div>
                        </div>
                        
                        <div class="terms-container">
                            <label class="checkbox-container">
                                <input type="checkbox" id="confirmInfo">
                                <span class="checkmark"></span>
                                <span class="terms-text">
                                    Saya menyatakan bahwa semua data yang saya isi sudah benar.
                                    <span class="required">*</span>
                                </span>
                            </label>
                        </div>
                    </div>
                    
                    <div class="form-actions">
                        <button type="button" class="btn btn-cancel" id="prevStep3">
                            <i class="fas fa-arrow-left"></i>
                            Previous
                        </button>
                        <button type="submit" class="btn btn-register" id="submitForm" disabled>
                            <i class="fas fa-user-plus"></i>
                            Buat Akun
                        </button>
                    </div>
                </div>
            </form>
            
            <div class="login-link">
                Sudah punya akun?
                <a href="{{ route('login') }}">Masuk di sini</a>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Step management
            let currentStep = 1;
            const totalSteps = 3;
            const progressBar = document.getElementById('progressBar');
            const steps = document.querySelectorAll('.step');
            const formSteps = document.querySelectorAll('.form-step');
            
            // Form elements
            const nameInput = document.getElementById('name');
            const emailInput = document.getElementById('email');
            const phoneInput = document.getElementById('phone');
            const addressInput = document.getElementById('address');
            const cityInput = document.getElementById('city');
            const postalInput = document.getElementById('postal_code');
            const passwordInput = document.getElementById('password');
            const confirmPasswordInput = document.getElementById('password_confirmation');
            const agreeCheckbox = document.getElementById('agree');
            const confirmCheckbox = document.getElementById('confirmInfo');
            const submitButton = document.getElementById('submitForm');
            
            // Review elements
            const reviewName = document.getElementById('reviewName');
            const reviewEmail = document.getElementById('reviewEmail');
            const reviewRole = document.getElementById('reviewRole');
            const reviewPhone = document.getElementById('reviewPhone');
            const reviewAddress = document.getElementById('reviewAddress');
            const reviewCityPostal = document.getElementById('reviewCityPostal');
            
            // Step navigation
            document.getElementById('nextStep1').addEventListener('click', function() {
                if (validateStep1()) {
                    goToStep(2);
                }
            });
            
            document.getElementById('nextStep2').addEventListener('click', function() {
                if (validateStep2()) {
                    updateReview();
                    goToStep(3);
                }
            });
            
            document.getElementById('prevStep2').addEventListener('click', function() {
                goToStep(1);
            });
            
            document.getElementById('prevStep3').addEventListener('click', function() {
                goToStep(2);
            });
            
            // Go to specific step
            function goToStep(step) {
                // Hide all form steps
                formSteps.forEach(formStep => {
                    formStep.style.display = 'none';
                });
                
                // Show current form step
                document.getElementById(`formStep${step}`).style.display = 'block';
                
                // Update progress bar
                const progressPercentage = ((step - 1) / (totalSteps - 1)) * 100;
                progressBar.style.width = `${progressPercentage}%`;
                
                // Update step indicators
                steps.forEach((stepElement, index) => {
                    stepElement.classList.remove('active', 'completed');
                    
                    if (index + 1 < step) {
                        stepElement.classList.add('completed');
                    } else if (index + 1 === step) {
                        stepElement.classList.add('active');
                    }
                });
                
                currentStep = step;
            }
            
            // Validate step 1
            function validateStep1() {
                let isValid = true;
                
                // Validate name
                if (!nameInput.value.trim()) {
                    showError(nameInput, 'Please enter your full name');
                    isValid = false;
                } else {
                    removeError(nameInput);
                }
                
                // Validate email
                if (!emailInput.value.trim()) {
                    showError(emailInput, 'Please enter your email address');
                    isValid = false;
                } else if (!isValidEmail(emailInput.value)) {
                    showError(emailInput, 'Please enter a valid email address');
                    isValid = false;
                } else {
                    removeError(emailInput);
                }

                // Validate phone
                if (!phoneInput.value.trim()) {
                    showError(phoneInput, 'Please enter your phone number');
                    isValid = false;
                } else {
                    removeError(phoneInput);
                }

                // Validate address
                if (!addressInput.value.trim()) {
                    showError(addressInput, 'Please enter your full address');
                    isValid = false;
                } else {
                    removeError(addressInput);
                }

                // Role saat ini selalu pelanggan (hidden input), jadi tidak perlu validasi pilihan role

                return isValid;
            }
            
            // Validate step 2
            function validateStep2() {
                let isValid = true;
                
                // Validate password
                if (!passwordInput.value) {
                    showError(passwordInput, 'Please create a password');
                    isValid = false;
                } else if (passwordInput.value.length < 8) {
                    showError(passwordInput, 'Password must be at least 8 characters');
                    isValid = false;
                } else {
                    removeError(passwordInput);
                }
                
                // Validate password confirmation
                if (!confirmPasswordInput.value) {
                    showError(confirmPasswordInput, 'Please confirm your password');
                    isValid = false;
                } else if (passwordInput.value !== confirmPasswordInput.value) {
                    showError(confirmPasswordInput, 'Passwords do not match');
                    isValid = false;
                } else {
                    removeError(confirmPasswordInput);
                }
                
                // Validate terms agreement
                if (!agreeCheckbox.checked) {
                    showError(agreeCheckbox, 'You must agree to the terms and conditions');
                    isValid = false;
                } else {
                    removeError(agreeCheckbox);
                }
                
                return isValid;
            }
            
            // Update review information
            function updateReview() {
                reviewName.textContent = nameInput.value;
                reviewEmail.textContent = emailInput.value;
                reviewPhone.textContent = phoneInput.value;
                reviewAddress.textContent = addressInput.value;

                const city = cityInput.value.trim();
                const postal = postalInput.value.trim();
                if (city || postal) {
                    reviewCityPostal.textContent = [city, postal].filter(Boolean).join('  b7 ');
                } else {
                    reviewCityPostal.textContent = '-';
                }

                // Role fix: selalu tampil sebagai Pelanggan
                reviewRole.textContent = 'Pelanggan';
            }
            
            // Password toggle functionality
            const togglePassword1 = document.getElementById('togglePassword1');
            const togglePassword2 = document.getElementById('togglePassword2');
            const eyeIcon1 = togglePassword1.querySelector('i');
            const eyeIcon2 = togglePassword2.querySelector('i');
            
            togglePassword1.addEventListener('click', function() {
                const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
                passwordInput.setAttribute('type', type);
                
                eyeIcon1.classList.toggle('fa-eye');
                eyeIcon1.classList.toggle('fa-eye-slash');
            });
            
            togglePassword2.addEventListener('click', function() {
                const type = confirmPasswordInput.getAttribute('type') === 'password' ? 'text' : 'password';
                confirmPasswordInput.setAttribute('type', type);
                
                eyeIcon2.classList.toggle('fa-eye');
                eyeIcon2.classList.toggle('fa-eye-slash');
            });
            
            // Password strength indicator
            passwordInput.addEventListener('input', function() {
                const password = passwordInput.value;
                const strengthBar = document.getElementById('passwordStrengthBar');
                const hints = document.getElementById('passwordHints');
                
                // Show hints when typing
                if (password.length > 0) {
                    hints.style.display = 'block';
                } else {
                    hints.style.display = 'none';
                }
                
                // Check password criteria
                const hasMinLength = password.length >= 8;
                const hasLowerCase = /[a-z]/.test(password);
                const hasUpperCase = /[A-Z]/.test(password);
                const hasNumber = /\d/.test(password);
                const hasSpecialChar = /[!@#$%^&*()_+\-=\[\]{};':"\\|,.<>\/?]/.test(password);
                
                // Update hints
                updateHint('hintLength', hasMinLength);
                updateHint('hintLowercase', hasLowerCase);
                updateHint('hintUppercase', hasUpperCase);
                updateHint('hintNumber', hasNumber);
                updateHint('hintSpecial', hasSpecialChar);
                
                // Calculate strength
                let strength = 0;
                if (hasMinLength) strength++;
                if (hasLowerCase) strength++;
                if (hasUpperCase) strength++;
                if (hasNumber) strength++;
                if (hasSpecialChar) strength++;
                
                // Update strength bar
                strengthBar.className = 'password-strength-bar';
                if (strength <= 1) {
                    strengthBar.classList.add('strength-weak');
                } else if (strength <= 2) {
                    strengthBar.classList.add('strength-medium');
                } else if (strength <= 3) {
                    strengthBar.classList.add('strength-good');
                } else {
                    strengthBar.classList.add('strength-strong');
                }
            });
            
            function updateHint(hintId, isValid) {
                const hintElement = document.getElementById(hintId);
                const icon = hintElement.querySelector('i');
                
                if (isValid) {
                    hintElement.classList.add('hint-valid');
                    hintElement.classList.remove('hint-invalid');
                    icon.className = 'fas fa-check-circle';
                } else {
                    hintElement.classList.add('hint-invalid');
                    hintElement.classList.remove('hint-valid');
                    icon.className = 'fas fa-circle';
                }
            }
            
            // Password match indicator
            confirmPasswordInput.addEventListener('input', function() {
                const matchIndicator = document.getElementById('passwordMatch');
                
                if (passwordInput.value && confirmPasswordInput.value) {
                    if (passwordInput.value === confirmPasswordInput.value) {
                        matchIndicator.innerHTML = '<i class="fas fa-check-circle" style="color: var(--success-color); margin-right: 5px;"></i>Passwords match';
                        matchIndicator.style.color = 'var(--success-color)';
                        matchIndicator.style.display = 'block';
                        removeError(confirmPasswordInput);
                    } else {
                        matchIndicator.innerHTML = '<i class="fas fa-exclamation-circle" style="color: var(--error-color); margin-right: 5px;"></i>Passwords do not match';
                        matchIndicator.style.color = 'var(--error-color)';
                        matchIndicator.style.display = 'block';
                        showError(confirmPasswordInput, '');
                    }
                } else {
                    matchIndicator.style.display = 'none';
                }
            });
            
            // Confirm info checkbox
            confirmCheckbox.addEventListener('change', function() {
                submitButton.disabled = !this.checked;
            });
            
            // Auto-remove alerts after 5 seconds
            setTimeout(() => {
                const alerts = document.querySelectorAll('.alert');
                alerts.forEach(alert => {
                    alert.style.opacity = '0';
                    alert.style.transform = 'translateX(20px)';
                    setTimeout(() => {
                        if (alert.parentNode) {
                            alert.parentNode.removeChild(alert);
                        }
                    }, 500);
                });
            }, 5000);
            
            // Helper functions
            function isValidEmail(email) {
                const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                return emailRegex.test(email);
            }
            
            function showError(element, message) {
                element.style.borderColor = 'var(--error-color)';
                element.style.boxShadow = '0 0 0 3px rgba(231, 76, 60, 0.15)';
                
                // Create error message if it doesn't exist
                let errorElement = element.nextElementSibling;
                if (!errorElement || !errorElement.classList.contains('error-message')) {
                    errorElement = document.createElement('div');
                    errorElement.className = 'error-message';
                    errorElement.style.color = 'var(--error-color)';
                    errorElement.style.fontSize = '13px';
                    errorElement.style.marginTop = '5px';
                    element.parentNode.insertBefore(errorElement, element.nextSibling);
                }
                
                errorElement.textContent = message;
            }
            
            function removeError(element) {
                element.style.borderColor = '';
                element.style.boxShadow = '';
                
                // Remove error message if it exists
                const errorElement = element.nextElementSibling;
                if (errorElement && errorElement.classList.contains('error-message')) {
                    errorElement.remove();
                }
            }
            
            // Form submission
            document.getElementById('registerForm').addEventListener('submit', function(event) {
                if (!validateStep1() || !validateStep2() || !confirmCheckbox.checked) {
                    event.preventDefault();
                    goToStep(1);
                    
                    // Show error message
                    if (!document.querySelector('.alert-danger')) {
                        const errorDiv = document.createElement('div');
                        errorDiv.className = 'alert alert-danger';
                        errorDiv.innerHTML = '<i class="fas fa-exclamation-triangle"></i><div>Please complete all required fields correctly.</div>';
                        this.insertBefore(errorDiv, this.firstChild);
                    }
                }
            });
        });
    </script>
</body>
</html>