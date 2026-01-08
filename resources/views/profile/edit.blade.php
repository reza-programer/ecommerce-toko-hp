<x-app-layout>
    <x-slot name="header">
        <div class="profile-header">
            <div class="header-left">
                <div class="page-subtitle">Pengaturan Akun</div>
                <h1 class="page-title">Edit Profil</h1>
                <p class="page-description">Kelola informasi akun dan preferensi Anda</p>
            </div>
            <div class="header-right">
                <div class="user-avatar-large">
                    {{ strtoupper(substr(Auth::user()->name ?? 'U', 0, 1)) }}
                </div>
            </div>
        </div>
    </x-slot>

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

        /* Header Styling */
        .profile-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 0;
            flex-wrap: wrap;
            gap: 20px;
        }

        .header-left {
            flex: 1;
        }

        .page-subtitle {
            font-size: 12px;
            color: var(--gray-color);
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 4px;
            font-weight: 600;
        }

        .page-title {
            font-size: 28px;
            font-weight: 800;
            color: var(--dark-color);
            margin: 0;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .page-description {
            font-size: 14px;
            color: var(--gray-color);
            margin-top: 4px;
        }

        .user-avatar-large {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 32px;
            box-shadow: 0 8px 25px rgba(67, 97, 238, 0.3);
            border: 4px solid white;
        }

        /* Main Content */
        .profile-content {
            padding: 20px 0;
        }

        .profile-layout {
            display: grid;
            grid-template-columns: 280px 1fr;
            gap: 30px;
        }

        @media (max-width: 1024px) {
            .profile-layout {
                grid-template-columns: 1fr;
            }
        }

        /* Sidebar */
        .profile-sidebar {
            position: sticky;
            top: 30px;
            height: fit-content;
        }

        .sidebar-card {
            background: white;
            border-radius: var(--border-radius);
            overflow: hidden;
            box-shadow: var(--box-shadow);
            border: 1px solid var(--light-gray);
        }

        .sidebar-header {
            padding: 25px;
            background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
            border-bottom: 1px solid var(--light-gray);
        }

        .sidebar-header h3 {
            font-size: 18px;
            font-weight: 700;
            color: var(--dark-color);
            margin: 0;
        }

        .sidebar-nav {
            padding: 20px 0;
        }

        .nav-item {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 15px 25px;
            color: var(--gray-color);
            text-decoration: none;
            transition: var(--transition);
            border-left: 4px solid transparent;
            cursor: pointer;
        }

        .nav-item:hover {
            background-color: #f8fafc;
            color: var(--primary-color);
            border-left-color: var(--primary-color);
        }

        .nav-item.active {
            background-color: rgba(67, 97, 238, 0.05);
            color: var(--primary-color);
            border-left-color: var(--primary-color);
            font-weight: 600;
        }

        .nav-icon {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: rgba(67, 97, 238, 0.1);
            color: var(--primary-color);
            font-size: 18px;
        }

        .nav-item.active .nav-icon {
            background-color: var(--primary-color);
            color: white;
        }

        .nav-text {
            flex: 1;
            font-size: 15px;
        }

        /* Main Content */
        .profile-main {
            display: flex;
            flex-direction: column;
            gap: 25px;
        }

        /* Profile Card */
        .profile-card {
            background: white;
            border-radius: var(--border-radius);
            overflow: hidden;
            box-shadow: var(--box-shadow);
            border: 1px solid var(--light-gray);
        }

        .card-header {
            padding: 25px;
            border-bottom: 1px solid var(--light-gray);
        }

        .card-header h3 {
            font-size: 20px;
            font-weight: 700;
            color: var(--dark-color);
            margin: 0;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .card-header p {
            font-size: 14px;
            color: var(--gray-color);
            margin-top: 8px;
            margin-bottom: 0;
        }

        .card-body {
            padding: 25px;
        }

        /* Form Styling */
        .form-group {
            margin-bottom: 25px;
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

        .form-input {
            width: 100%;
            padding: 15px 20px;
            border: 2px solid var(--light-gray);
            border-radius: var(--border-radius-sm);
            font-size: 15px;
            font-family: 'Inter', sans-serif;
            transition: var(--transition);
            background-color: white;
        }

        .form-input:focus {
            outline: none;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.15);
        }

        .form-input.error {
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

        /* Form Grid */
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

        /* Profile Photo Upload */
        .photo-upload {
            display: flex;
            align-items: center;
            gap: 25px;
            margin-bottom: 30px;
        }

        .photo-preview {
            position: relative;
        }

        .current-photo {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid white;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
        }

        .photo-placeholder {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 40px;
            border: 4px solid white;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
        }

        .photo-change {
            flex: 1;
        }

        .photo-change h4 {
            font-size: 16px;
            font-weight: 600;
            margin-bottom: 10px;
            color: var(--dark-color);
        }

        .photo-change p {
            font-size: 14px;
            color: var(--gray-color);
            margin-bottom: 15px;
        }

        .file-upload {
            position: relative;
            display: inline-block;
        }

        .file-input {
            position: absolute;
            left: 0;
            top: 0;
            opacity: 0;
            width: 100%;
            height: 100%;
            cursor: pointer;
        }

        .upload-btn {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 12px 24px;
            background-color: white;
            border: 2px solid var(--primary-color);
            border-radius: var(--border-radius-sm);
            color: var(--primary-color);
            font-weight: 600;
            font-size: 14px;
            cursor: pointer;
            transition: var(--transition);
        }

        .upload-btn:hover {
            background-color: rgba(67, 97, 238, 0.05);
        }

        /* Password Strength */
        .password-strength {
            margin-top: 10px;
        }

        .strength-bar {
            height: 6px;
            background-color: var(--light-gray);
            border-radius: 3px;
            overflow: hidden;
            margin-bottom: 8px;
        }

        .strength-fill {
            height: 100%;
            width: 0%;
            border-radius: 3px;
            transition: var(--transition);
        }

        .strength-weak .strength-fill {
            background-color: var(--danger-color);
            width: 25%;
        }

        .strength-medium .strength-fill {
            background-color: var(--warning-color);
            width: 50%;
        }

        .strength-good .strength-fill {
            background-color: #f1c40f;
            width: 75%;
        }

        .strength-strong .strength-fill {
            background-color: var(--success-color);
            width: 100%;
        }

        .strength-text {
            font-size: 12px;
            color: var(--gray-color);
        }

        /* Delete Account Card */
        .delete-card {
            border: 2px solid rgba(231, 76, 60, 0.2);
            background-color: rgba(231, 76, 60, 0.02);
        }

        .delete-card .card-header {
            background-color: rgba(231, 76, 60, 0.05);
            border-bottom-color: rgba(231, 76, 60, 0.2);
        }

        .delete-card .card-header h3 {
            color: var(--danger-color);
        }

        .warning-box {
            background-color: rgba(243, 156, 18, 0.1);
            border: 1px solid rgba(243, 156, 18, 0.3);
            border-radius: var(--border-radius-sm);
            padding: 20px;
            margin-bottom: 25px;
        }

        .warning-box h4 {
            color: var(--warning-color);
            font-size: 16px;
            font-weight: 600;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .warning-box ul {
            margin: 0;
            padding-left: 20px;
            color: var(--gray-color);
            font-size: 14px;
        }

        .warning-box li {
            margin-bottom: 8px;
        }

        /* Confirmation Dialog */
        .confirmation-dialog {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 1000;
            align-items: center;
            justify-content: center;
        }

        .confirmation-dialog.active {
            display: flex;
        }

        .dialog-content {
            background-color: white;
            border-radius: var(--border-radius);
            padding: 30px;
            max-width: 500px;
            width: 90%;
            box-shadow: var(--box-shadow-lg);
        }

        .dialog-header {
            margin-bottom: 20px;
        }

        .dialog-header h4 {
            font-size: 20px;
            font-weight: 700;
            color: var(--danger-color);
            margin: 0;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .dialog-body {
            margin-bottom: 25px;
        }

        .dialog-body p {
            color: var(--gray-color);
            line-height: 1.6;
            margin-bottom: 15px;
        }

        .confirm-input {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid var(--light-gray);
            border-radius: var(--border-radius-sm);
            font-size: 14px;
            margin-top: 10px;
        }

        .confirm-input:focus {
            outline: none;
            border-color: var(--primary-color);
        }

        .dialog-actions {
            display: flex;
            gap: 15px;
            justify-content: flex-end;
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
        }

        .btn-secondary {
            background-color: var(--light-gray);
            color: var(--dark-color);
        }

        .btn-secondary:hover {
            background-color: #dee2e6;
        }

        .btn-danger {
            background: linear-gradient(to right, var(--danger-color), #c0392b);
            color: white;
        }

        .btn-danger:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(231, 76, 60, 0.3);
        }

        .btn-primary {
            background: linear-gradient(to right, var(--primary-color), var(--secondary-color));
            color: white;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(67, 97, 238, 0.3);
        }

        /* Success Message */
        .success-message {
            background-color: rgba(46, 204, 113, 0.1);
            border: 1px solid rgba(46, 204, 113, 0.3);
            border-radius: var(--border-radius-sm);
            padding: 15px 20px;
            margin-bottom: 20px;
            display: none;
            align-items: center;
            gap: 12px;
        }

        .success-message.active {
            display: flex;
        }

        .success-message i {
            color: var(--success-color);
            font-size: 20px;
        }

        .success-message span {
            color: #166534;
            font-size: 14px;
            flex: 1;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .profile-header {
                flex-direction: column;
                text-align: center;
            }

            .user-avatar-large {
                margin: 0 auto;
            }

            .photo-upload {
                flex-direction: column;
                text-align: center;
            }

            .photo-change {
                width: 100%;
            }

            .dialog-actions {
                flex-direction: column;
            }

            .btn {
                width: 100%;
                justify-content: center;
            }
        }

        /* Animations */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .fade-in {
            animation: fadeIn 0.5s ease-out;
        }

        /* Loading State */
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
    </style>

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <div class="profile-content fade-in">
        <div class="profile-layout">
            <!-- Sidebar -->
            <div class="profile-sidebar">
                <div class="sidebar-card">
                    <div class="sidebar-header">
                        <h3><i class="fas fa-cog"></i> Pengaturan Akun</h3>
                    </div>
                    <nav class="sidebar-nav">
                        <a href="#profile" class="nav-item active" onclick="showSection('profile')">
                            <div class="nav-icon">
                                <i class="fas fa-user"></i>
                            </div>
                            <div class="nav-text">Profil</div>
                        </a>
                        <a href="#password" class="nav-item" onclick="showSection('password')">
                            <div class="nav-icon">
                                <i class="fas fa-key"></i>
                            </div>
                            <div class="nav-text">Password</div>
                        </a>
                        <a href="#delete" class="nav-item" onclick="showSection('delete')">
                            <div class="nav-icon">
                                <i class="fas fa-trash"></i>
                            </div>
                            <div class="nav-text">Hapus Akun</div>
                        </a>
                    </nav>
                </div>
            </div>

            <!-- Main Content -->
            <div class="profile-main">
                <!-- Success Message -->
                <div id="successMessage" class="success-message">
                    <i class="fas fa-check-circle"></i>
                    <span id="successText">Perubahan berhasil disimpan!</span>
                </div>

                <!-- Profile Information -->
                <div id="profileSection" class="profile-card">
                    <div class="card-header">
                        <h3><i class="fas fa-user-edit"></i> Informasi Profil</h3>
                        <p>Perbarui nama, email, dan foto profil Anda</p>
                    </div>
                    <div class="card-body">
                        <!-- Photo Upload -->
                        <div class="photo-upload">
                            <div class="photo-preview">
                                @if(Auth::user()->profile_photo_path)
                                    <img src="{{ asset('storage/' . Auth::user()->profile_photo_path) }}" alt="Profile Photo" class="current-photo">
                                @else
                                    <div class="photo-placeholder">
                                        {{ strtoupper(substr(Auth::user()->name ?? 'U', 0, 1)) }}
                                    </div>
                                @endif
                            </div>
                            <div class="photo-change">
                                <h4>Foto Profil</h4>
                                <p>Upload foto baru. Format: JPG, PNG. Maks: 2MB</p>
                                <div class="file-upload">
                                    <input type="file" id="profilePhoto" class="file-input" accept="image/*">
                                    <button class="upload-btn">
                                        <i class="fas fa-upload"></i>
                                        Pilih Foto
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Update Profile Form -->
                        <form method="POST" action="{{ route('profile.update') }}" id="profileForm" enctype="multipart/form-data">
                            @csrf
                            @method('PATCH')
                            
                            <div class="form-grid">
                                <div class="form-group">
                                    <label class="form-label">
                                        Nama Lengkap <span class="required">*</span>
                                    </label>
                                    <input type="text" class="form-input" name="name" value="{{ old('name', $user->name) }}" required autocomplete="name">
                                    <div class="error-message" id="nameError" style="display: none;">
                                        <i class="fas fa-exclamation-circle"></i>
                                        <span>Nama harus diisi</span>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="form-label">
                                        Email <span class="required">*</span>
                                    </label>
                                    <input type="email" class="form-input" name="email" value="{{ old('email', $user->email) }}" required autocomplete="email">
                                    <div class="error-message" id="emailError" style="display: none;">
                                        <i class="fas fa-exclamation-circle"></i>
                                        <span>Email harus valid</span>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="form-label">
                                    Bio (Opsional)
                                </label>
                                <textarea class="form-input" name="bio" rows="3" placeholder="Ceritakan sedikit tentang diri Anda">{{ old('bio', $user->bio ?? '') }}</textarea>
                            </div>

                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i>
                                Simpan Perubahan
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Update Password -->
                <div id="passwordSection" class="profile-card" style="display: none;">
                    <div class="card-header">
                        <h3><i class="fas fa-lock"></i> Ubah Password</h3>
                        <p>Pastikan password baru Anda kuat dan berbeda dari sebelumnya</p>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('password.update') }}" id="passwordForm">
                            @csrf
                            @method('PUT')
                            
                            <div class="form-group">
                                <label class="form-label">
                                    Password Sekarang <span class="required">*</span>
                                </label>
                                <input type="password" class="form-input" name="current_password" required autocomplete="current-password">
                                <div class="error-message" id="currentPasswordError" style="display: none;">
                                    <i class="fas fa-exclamation-circle"></i>
                                    <span>Password saat ini salah</span>
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="form-label">
                                    Password Baru <span class="required">*</span>
                                </label>
                                <input type="password" class="form-input" name="password" required autocomplete="new-password" id="newPassword">
                                <div class="password-strength" id="passwordStrength">
                                    <div class="strength-bar">
                                        <div class="strength-fill"></div>
                                    </div>
                                    <div class="strength-text">Kekuatan password: <span id="strengthText">Lemah</span></div>
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="form-label">
                                    Konfirmasi Password Baru <span class="required">*</span>
                                </label>
                                <input type="password" class="form-input" name="password_confirmation" required autocomplete="new-password">
                                <div class="error-message" id="passwordConfirmError" style="display: none;">
                                    <i class="fas fa-exclamation-circle"></i>
                                    <span>Password tidak cocok</span>
                                </div>
                            </div>

                            <div class="warning-box">
                                <h4><i class="fas fa-lightbulb"></i> Tips Password Aman</h4>
                                <ul>
                                    <li>Gunakan minimal 8 karakter</li>
                                    <li>Kombinasikan huruf besar, kecil, angka, dan simbol</li>
                                    <li>Jangan gunakan informasi pribadi</li>
                                    <li>Gunakan password yang berbeda untuk setiap akun</li>
                                </ul>
                            </div>

                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-key"></i>
                                Ubah Password
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Delete Account -->
                <div id="deleteSection" class="profile-card delete-card" style="display: none;">
                    <div class="card-header">
                        <h3><i class="fas fa-exclamation-triangle"></i> Hapus Akun</h3>
                        <p>Tindakan ini bersifat permanen dan tidak dapat dibatalkan</p>
                    </div>
                    <div class="card-body">
                        <div class="warning-box">
                            <h4><i class="fas fa-radiation"></i> Peringatan Penting</h4>
                            <ul>
                                <li>Semua data Anda akan dihapus permanen</li>
                                <li>Dokumen dan file akan hilang</li>
                                <li>Aktivitas dan riwayat akan terhapus</li>
                                <li>Tidak dapat dikembalikan setelah 30 hari</li>
                            </ul>
                        </div>

                        <div class="form-group">
                            <label class="form-label">
                                Konfirmasi Password <span class="required">*</span>
                            </label>
                            <input type="password" class="form-input" id="deletePassword" placeholder="Masukkan password untuk konfirmasi">
                            <div class="error-message" id="deletePasswordError" style="display: none;">
                                <i class="fas fa-exclamation-circle"></i>
                                <span>Password salah</span>
                            </div>
                        </div>

                        <button type="button" class="btn btn-danger" onclick="confirmDelete()">
                            <i class="fas fa-trash"></i>
                            Hapus Akun Saya
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Delete Confirmation Dialog -->
    <div id="deleteDialog" class="confirmation-dialog">
        <div class="dialog-content">
            <div class="dialog-header">
                <h4><i class="fas fa-skull-crossbones"></i> Konfirmasi Penghapusan Akun</h4>
            </div>
            <div class="dialog-body">
                <p>Anda akan menghapus akun <strong>{{ Auth::user()->email }}</strong> secara permanen.</p>
                <p>Untuk melanjutkan, ketik <strong>"HAPUS AKUN"</strong> di bawah ini:</p>
                <input type="text" id="confirmText" class="confirm-input" placeholder='Ketik "HAPUS AKUN"'>
            </div>
            <div class="dialog-actions">
                <button type="button" class="btn btn-secondary" onclick="closeDialog()">
                    <i class="fas fa-times"></i>
                    Batal
                </button>
                <button type="button" class="btn btn-danger" id="finalDeleteBtn" disabled onclick="submitDelete()">
                    <i class="fas fa-trash"></i>
                    Ya, Hapus Akun
                </button>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Initialize profile page
            initProfilePage();
        });

        function initProfilePage() {
            // Section navigation
            const sections = ['profile', 'password', 'delete'];
            const navItems = document.querySelectorAll('.nav-item');

            // Show/hide sections
            function showSection(sectionId) {
                // Hide all sections
                sections.forEach(section => {
                    document.getElementById(sectionId + 'Section').style.display = 'none';
                });

                // Remove active class from all nav items
                navItems.forEach(item => {
                    item.classList.remove('active');
                });

                // Show selected section
                document.getElementById(sectionId + 'Section').style.display = 'block';

                // Add active class to clicked nav item
                document.querySelector(`.nav-item[href="#${sectionId}"]`).classList.add('active');

                // Scroll to top of section
                window.scrollTo({ top: 0, behavior: 'smooth' });
            }

            // Password strength checker
            const passwordInput = document.getElementById('newPassword');
            const strengthBar = document.querySelector('.strength-fill');
            const strengthText = document.getElementById('strengthText');
            const passwordStrength = document.getElementById('passwordStrength');

            passwordInput.addEventListener('input', function() {
                const password = this.value;
                let strength = 0;

                // Length check
                if (password.length >= 8) strength++;
                if (password.length >= 12) strength++;

                // Character type checks
                if (/[a-z]/.test(password)) strength++;
                if (/[A-Z]/.test(password)) strength++;
                if (/[0-9]/.test(password)) strength++;
                if (/[^A-Za-z0-9]/.test(password)) strength++;

                // Update UI
                passwordStrength.className = 'password-strength';
                if (strength <= 2) {
                    passwordStrength.classList.add('strength-weak');
                    strengthText.textContent = 'Lemah';
                } else if (strength <= 3) {
                    passwordStrength.classList.add('strength-medium');
                    strengthText.textContent = 'Cukup';
                } else if (strength <= 4) {
                    passwordStrength.classList.add('strength-good');
                    strengthText.textContent = 'Baik';
                } else {
                    passwordStrength.classList.add('strength-strong');
                    strengthText.textContent = 'Sangat Kuat';
                }
            });

            // Form validation
            function validateForm(formId) {
                const form = document.getElementById(formId);
                let isValid = true;

                // Clear previous errors
                form.querySelectorAll('.error-message').forEach(error => {
                    error.style.display = 'none';
                });

                form.querySelectorAll('.form-input').forEach(input => {
                    input.classList.remove('error');
                });

                // Profile form validation
                if (formId === 'profileForm') {
                    const name = form.querySelector('[name="name"]');
                    const email = form.querySelector('[name="email"]');

                    if (!name.value.trim()) {
                        name.classList.add('error');
                        document.getElementById('nameError').style.display = 'flex';
                        isValid = false;
                    }

                    if (!email.value.trim() || !isValidEmail(email.value)) {
                        email.classList.add('error');
                        document.getElementById('emailError').style.display = 'flex';
                        isValid = false;
                    }
                }

                // Password form validation
                if (formId === 'passwordForm') {
                    const newPassword = form.querySelector('[name="password"]');
                    const confirmPassword = form.querySelector('[name="password_confirmation"]');

                    if (newPassword.value.length < 8) {
                        newPassword.classList.add('error');
                        document.getElementById('currentPasswordError').style.display = 'flex';
                        isValid = false;
                    }

                    if (newPassword.value !== confirmPassword.value) {
                        confirmPassword.classList.add('error');
                        document.getElementById('passwordConfirmError').style.display = 'flex';
                        isValid = false;
                    }
                }

                return isValid;
            }

            // Email validation helper
            function isValidEmail(email) {
                const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                return emailRegex.test(email);
            }

            // Profile form submission
            document.getElementById('profileForm').addEventListener('submit', function(e) {
                if (!validateForm('profileForm')) {
                    e.preventDefault();
                    showError('Harap perbaiki kesalahan pada form');
                }
            });

            // Password form submission
            document.getElementById('passwordForm').addEventListener('submit', function(e) {
                if (!validateForm('passwordForm')) {
                    e.preventDefault();
                    showError('Harap perbaiki kesalahan pada form');
                }
            });

            // Photo upload preview
            const photoInput = document.getElementById('profilePhoto');
            const photoPreview = document.querySelector('.current-photo');
            const photoPlaceholder = document.querySelector('.photo-placeholder');

            photoInput.addEventListener('change', function(e) {
                const file = e.target.files[0];
                if (file) {
                    // Validate file
                    if (!file.type.match('image.*')) {
                        showError('File harus berupa gambar');
                        return;
                    }

                    if (file.size > 2 * 1024 * 1024) {
                        showError('Ukuran file maksimal 2MB');
                        return;
                    }

                    // Preview image
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        if (photoPreview) {
                            photoPreview.src = e.target.result;
                        } else {
                            // Create new image element
                            const img = document.createElement('img');
                            img.src = e.target.result;
                            img.className = 'current-photo';
                            photoPlaceholder.parentNode.replaceChild(img, photoPlaceholder);
                        }
                    };
                    reader.readAsDataURL(file);
                }
            });

            // Delete confirmation text validation
            const confirmText = document.getElementById('confirmText');
            const finalDeleteBtn = document.getElementById('finalDeleteBtn');

            confirmText.addEventListener('input', function() {
                finalDeleteBtn.disabled = this.value !== 'HAPUS AKUN';
            });

            // Show success message
            function showSuccess(message) {
                const successMessage = document.getElementById('successMessage');
                const successText = document.getElementById('successText');
                
                successText.textContent = message;
                successMessage.classList.add('active');
                
                setTimeout(() => {
                    successMessage.classList.remove('active');
                }, 5000);
            }

            // Show error message
            function showError(message) {
                alert(message);
            }

            // Expose functions to global scope
            window.showSection = showSection;
            window.confirmDelete = confirmDelete;
            window.closeDialog = closeDialog;
            window.submitDelete = submitDelete;

            // Simulate existing success messages
            @if(session('status'))
                showSuccess('{{ session('status') }}');
            @endif

            @if(session('error'))
                showError('{{ session('error') }}');
            @endif
        }

        // Delete account functions
        function confirmDelete() {
            const password = document.getElementById('deletePassword').value;
            if (!password) {
                document.getElementById('deletePasswordError').style.display = 'flex';
                return;
            }

            // In real implementation, verify password with AJAX
            // For now, just show the dialog
            document.getElementById('deleteDialog').classList.add('active');
        }

        function closeDialog() {
            document.getElementById('deleteDialog').classList.remove('active');
            document.getElementById('confirmText').value = '';
            document.getElementById('finalDeleteBtn').disabled = true;
        }

        function submitDelete() {
            // In real implementation, submit the delete form
            // For now, just show a message
            alert('Akun akan dihapus. Di implementasi nyata, ini akan mengirim form ke server.');
            
            // Submit the actual form
            document.querySelector('form[action="{{ route("profile.destroy") }}"]').submit();
        }
    </script>
</x-app-layout>