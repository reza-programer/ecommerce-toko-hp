<!-- Halaman tambah produk khusus admin, tanpa layout Laravel default -->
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
            --transition: all 0.3s ease;
        }

        .product-form-container {
            max-width: 820px;
            margin: 20px auto;
            padding: 10px;
        }

        .form-card {
            background: white;
            border-radius: var(--border-radius);
            box-shadow: var(--box-shadow);
            overflow: hidden;
            border: 1px solid var(--light-gray);
        }

        .form-header {
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%);
            color: white;
            padding: 18px 22px;
        }

        .form-header h3 {
            font-size: 20px;
            font-weight: 700;
            margin-bottom: 8px;
            font-family: 'Poppins', sans-serif;
        }

        .form-header p {
            color: rgba(255, 255, 255, 0.8);
            font-size: 14px;
        }

        .form-body {
            padding: 20px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 18px;
        }

        @media (max-width: 768px) {
            .form-grid {
                grid-template-columns: 1fr;
            }
        }

        .form-group {
            margin-bottom: 18px;
        }

        .form-group.full-width {
            grid-column: 1 / -1;
        }

        .form-label {
            display: block;
            margin-bottom: 6px;
            font-weight: 600;
            color: var(--dark-color);
            font-size: 14px;
            display: flex;
            align-items: center;
        }

        .form-label .required {
            color: var(--danger-color);
            margin-left: 4px;
        }

        .form-input {
            width: 100%;
            padding: 10px 14px;
            border: 2px solid var(--light-gray);
            border-radius: var(--border-radius-sm);
            font-size: 14px;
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
        }

        .form-textarea {
            width: 100%;
            padding: 10px 14px;
            border: 2px solid var(--light-gray);
            border-radius: var(--border-radius-sm);
            font-size: 14px;
            font-family: 'Inter', sans-serif;
            transition: var(--transition);
            background-color: white;
            min-height: 150px;
            resize: vertical;
        }

        .form-textarea:focus {
            outline: none;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.15);
        }

        .form-textarea.error {
            border-color: var(--danger-color);
        }

        .error-message {
            color: var(--danger-color);
            font-size: 13px;
            margin-top: 6px;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .error-message i {
            font-size: 14px;
        }

        /* File Upload Styling */
        .file-upload-container {
            border: 2px dashed var(--light-gray);
            border-radius: var(--border-radius-sm);
            padding: 24px 16px;
            text-align: center;
            background-color: #fafafa;
            transition: var(--transition);
            cursor: pointer;
            position: relative;
        }

        .file-upload-container:hover {
            border-color: var(--primary-color);
            background-color: rgba(67, 97, 238, 0.03);
        }

        .file-upload-container.dragover {
            border-color: var(--primary-color);
            background-color: rgba(67, 97, 238, 0.08);
        }

        .file-upload-icon {
            font-size: 36px;
            color: var(--primary-color);
            margin-bottom: 15px;
        }

        .file-upload-text h4 {
            font-weight: 600;
            margin-bottom: 8px;
            color: var(--dark-color);
        }

        .file-upload-text p {
            color: var(--gray-color);
            font-size: 14px;
            margin-bottom: 15px;
        }

        .file-upload-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 20px;
            background-color: var(--primary-color);
            color: white;
            border-radius: var(--border-radius-sm);
            font-weight: 600;
            font-size: 14px;
            cursor: pointer;
            transition: var(--transition);
            border: none;
        }

        .file-upload-btn:hover {
            background-color: var(--primary-dark);
        }

        .file-input {
            position: absolute;
            width: 100%;
            height: 100%;
            top: 0;
            left: 0;
            opacity: 0;
            cursor: pointer;
        }

        .file-preview {
            margin-top: 20px;
            display: none;
        }

        .preview-container {
            display: flex;
            align-items: center;
            gap: 15px;
            background-color: #f8f9fa;
            border-radius: var(--border-radius-sm);
            padding: 15px;
            border: 1px solid var(--light-gray);
        }

        .preview-image {
            width: 80px;
            height: 80px;
            border-radius: 8px;
            object-fit: cover;
            background-color: #e9ecef;
        }

        .preview-info {
            flex: 1;
        }

        .preview-info h5 {
            font-weight: 600;
            margin-bottom: 5px;
            color: var(--dark-color);
        }

        .preview-info p {
            font-size: 13px;
            color: var(--gray-color);
            margin-bottom: 8px;
        }

        .preview-remove {
            background: none;
            border: none;
            color: var(--danger-color);
            font-size: 18px;
            cursor: pointer;
            width: 36px;
            height: 36px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: var(--transition);
        }

        .preview-remove:hover {
            background-color: rgba(231, 76, 60, 0.1);
        }

        /* Form Actions */
        .form-actions {
            display: flex;
            gap: 12px;
            margin-top: 24px;
            padding-top: 18px;
            border-top: 1px solid var(--light-gray);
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
            gap: 10px;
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

        .btn-cancel {
            background-color: transparent;
            color: var(--gray-color);
            border: 2px solid var(--light-gray);
        }

        .btn-cancel:hover {
            background-color: #f8f9fa;
            border-color: #dee2e6;
        }

        /* Brand Suggestions */
        .brand-suggestions {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-top: 10px;
        }

        .brand-chip {
            padding: 6px 12px;
            background-color: #f0f4ff;
            color: var(--primary-color);
            border-radius: 20px;
            font-size: 13px;
            font-weight: 500;
            cursor: pointer;
            transition: var(--transition);
            border: 1px solid rgba(67, 97, 238, 0.2);
        }

        .brand-chip:hover {
            background-color: rgba(67, 97, 238, 0.1);
            transform: translateY(-1px);
        }

        /* Price Format */
        .price-input-container {
            position: relative;
        }

        .price-prefix {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--gray-color);
            font-weight: 600;
        }

        .price-input {
            padding-left: 50px !important;
        }

        /* Character Counter */
        .char-counter {
            text-align: right;
            font-size: 12px;
            color: var(--gray-color);
            margin-top: 5px;
        }

        .char-counter.warning {
            color: var(--warning-color);
        }

        .char-counter.error {
            color: var(--danger-color);
        }

        /* Form Tips */
        .form-tips {
            background-color: #f8f9fa;
            border-radius: var(--border-radius-sm);
            padding: 16px;
            margin-top: 24px;
            border-left: 4px solid var(--primary-color);
        }

        .form-tips h4 {
            font-weight: 600;
            margin-bottom: 10px;
            color: var(--dark-color);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .form-tips ul {
            list-style-type: none;
            padding-left: 0;
        }

        .form-tips li {
            padding: 5px 0;
            color: var(--gray-color);
            display: flex;
            align-items: flex-start;
            gap: 8px;
        }

        .form-tips li i {
            color: var(--primary-color);
            font-size: 12px;
            margin-top: 4px;
        }
    </style>

<!-- Tambahkan Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<div class="product-form-container">
    <div class="form-card">
        <div class="form-header">
            <h3><i class="fas fa-plus-circle mr-2"></i>Tambah Produk Baru</h3>
            <p>Isi formulir di bawah untuk menambahkan produk HP ke katalog toko</p>
        </div>

        <div class="form-body">
            <form method="POST" action="{{ route('admin.products.store') }}" enctype="multipart/form-data" id="productForm">
                @csrf

                <div class="form-grid">
                    <!-- Nama HP -->
                    <div class="form-group">
                        <label class="form-label">
                            Nama HP <span class="required">*</span>
                        </label>
                        <input 
                            type="text" 
                            id="name" 
                            name="name" 
                            class="form-input @error('name') error @enderror" 
                            value="{{ old('name') }}" 
                            required 
                            autofocus 
                            placeholder="Contoh: iPhone 14 Pro Max 256GB"
                        >
                        @error('name')
                            <div class="error-message">
                                <i class="fas fa-exclamation-circle"></i>
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <!-- Brand -->
                    <div class="form-group">
                        <label class="form-label">
                            Brand / Merek <span class="required">*</span>
                        </label>
                        <input 
                            type="text" 
                            id="brand" 
                            name="brand" 
                            class="form-input @error('brand') error @enderror" 
                            value="{{ old('brand') }}" 
                            required 
                            placeholder="Contoh: Apple, Samsung, Xiaomi"
                        >
                        @error('brand')
                            <div class="error-message">
                                <i class="fas fa-exclamation-circle"></i>
                                {{ $message }}
                            </div>
                        @enderror
                        
                        <!-- Brand Suggestions -->
                        <div class="brand-suggestions">
                            <span class="brand-chip" data-brand="Apple">Apple</span>
                            <span class="brand-chip" data-brand="Samsung">Samsung</span>
                            <span class="brand-chip" data-brand="Xiaomi">Xiaomi</span>
                            <span class="brand-chip" data-brand="Oppo">Oppo</span>
                            <span class="brand-chip" data-brand="Vivo">Vivo</span>
                            <span class="brand-chip" data-brand="Realme">Realme</span>
                            <span class="brand-chip" data-brand="OnePlus">OnePlus</span>
                            <span class="brand-chip" data-brand="Google">Google</span>
                        </div>
                    </div>

                    <!-- Harga -->
                    <div class="form-group">
                        <label class="form-label">
                            Harga <span class="required">*</span>
                        </label>
                        <div class="price-input-container">
                            <span class="price-prefix">Rp</span>
                            <input 
                                type="number" 
                                id="price" 
                                name="price" 
                                class="form-input price-input @error('price') error @enderror" 
                                value="{{ old('price') }}" 
                                required 
                                min="0" 
                                step="1000"
                                placeholder="0"
                            >
                        </div>
                        @error('price')
                            <div class="error-message">
                                <i class="fas fa-exclamation-circle"></i>
                                {{ $message }}
                            </div>
                        @enderror
                        <div class="char-counter">
                            <span id="priceFormatted">Rp 0</span>
                        </div>
                    </div>

                    <!-- Diskon (%) -->
                    <div class="form-group">
                        <label class="form-label">
                            Diskon (%)
                        </label>
                        <input
                            type="number"
                            id="discount_percent"
                            name="discount_percent"
                            class="form-input @error('discount_percent') error @enderror"
                            value="{{ old('discount_percent') }}"
                            min="0"
                            max="100"
                            placeholder="Contoh: 10 untuk diskon 10%"
                        >
                        @error('discount_percent')
                            <div class="error-message">
                                <i class="fas fa-exclamation-circle"></i>
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <!-- Stok -->
                    <div class="form-group">
                        <label class="form-label">
                            Stok <span class="required">*</span>
                        </label>
                        <input 
                            type="number" 
                            id="stock" 
                            name="stock" 
                            class="form-input @error('stock') error @enderror" 
                            value="{{ old('stock', 0) }}" 
                            required 
                            min="0"
                            placeholder="0"
                        >
                        @error('stock')
                            <div class="error-message">
                                <i class="fas fa-exclamation-circle"></i>
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <!-- Deskripsi -->
                    <div class="form-group full-width">
                        <label class="form-label">
                            Deskripsi Produk
                        </label>
                        <textarea 
                            id="description" 
                            name="description" 
                            class="form-textarea @error('description') error @enderror" 
                            rows="4"
                            placeholder="Deskripsi lengkap produk, spesifikasi, fitur, dll."
                        >{{ old('description') }}</textarea>
                        @error('description')
                            <div class="error-message">
                                <i class="fas fa-exclamation-circle"></i>
                                {{ $message }}
                            </div>
                        @enderror
                        <div class="char-counter">
                            <span id="charCount">0</span> karakter (disarankan 100-500 karakter)
                        </div>
                    </div>

                    <!-- Gambar Produk -->
                    <div class="form-group full-width">
                        <label class="form-label">
                            Gambar Produk <span class="required">*</span>
                        </label>
                        
                        <div class="file-upload-container" id="fileUploadContainer">
                            <div class="file-upload-icon">
                                <i class="fas fa-cloud-upload-alt"></i>
                            </div>
                            <div class="file-upload-text">
                                <h4>Upload Gambar Produk</h4>
                                <p>Seret & lepas file gambar di sini atau klik untuk memilih</p>
                                <button type="button" class="file-upload-btn">
                                    <i class="fas fa-folder-open"></i>
                                    Pilih File
                                </button>
                            </div>
                            <input 
                                type="file" 
                                id="image" 
                                name="image" 
                                accept="image/*" 
                                class="file-input" 
                                required
                            >
                        </div>
                        
                        <div class="file-preview" id="filePreview">
                            <div class="preview-container">
                                <img id="previewImage" class="preview-image" src="" alt="Preview">
                                <div class="preview-info">
                                    <h5 id="fileName">Nama file akan muncul di sini</h5>
                                    <p id="fileSize">Ukuran file akan muncul di sini</p>
                                    <button type="button" class="preview-remove" id="removeImage">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                        
                        @error('image')
                            <div class="error-message">
                                <i class="fas fa-exclamation-circle"></i>
                                {{ $message }}
                            </div>
                        @enderror
                        
                        <p class="text-sm text-gray-500 mt-2">
                            <i class="fas fa-info-circle mr-1"></i>
                            Format: JPG, JPEG, PNG, WEBP. Maksimal 2MB. Rekomendasi: 800x800px
                        </p>
                    </div>
                </div>

                <!-- Form Tips -->
                <div class="form-tips">
                    <h4><i class="fas fa-lightbulb"></i> Tips Pengisian Form</h4>
                    <ul>
                        <li><i class="fas fa-check-circle"></i> Gunakan nama produk yang lengkap dan deskriptif</li>
                        <li><i class="fas fa-check-circle"></i> Pastikan harga yang dimasukkan sudah termasuk PPN</li>
                        <li><i class="fas fa-check-circle"></i> Gunakan gambar dengan latar belakang bersih dan pencahayaan baik</li>
                        <li><i class="fas fa-check-circle"></i> Periksa stok secara berkala untuk menghindari kehabisan</li>
                    </ul>
                </div>

                <!-- Form Actions -->
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i>
                        Simpan Produk
                    </button>
                    <a href="{{ route('admin.products.index') }}" class="btn btn-cancel">
                        <i class="fas fa-times"></i>
                        Batal
                    </a>
                    <button type="button" id="resetForm" class="btn btn-secondary">
                        <i class="fas fa-redo"></i>
                        Reset Form
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Format price input
        const priceInput = document.getElementById('price');
        const priceFormatted = document.getElementById('priceFormatted');
        
        function formatPrice(value) {
            return new Intl.NumberFormat('id-ID', {
                style: 'currency',
                currency: 'IDR',
                minimumFractionDigits: 0
            }).format(value);
        }
        
        priceInput.addEventListener('input', function() {
            const value = parseFloat(this.value) || 0;
            priceFormatted.textContent = formatPrice(value);
        });
        
        // Initialize price format
        const initialPrice = parseFloat(priceInput.value) || 0;
        priceFormatted.textContent = formatPrice(initialPrice);
        
        // Character counter for description
        const descriptionTextarea = document.getElementById('description');
        const charCount = document.getElementById('charCount');
        
        descriptionTextarea.addEventListener('input', function() {
            const count = this.value.length;
            charCount.textContent = count;
            
            // Update color based on length
            if (count < 100) {
                charCount.className = 'char-counter warning';
            } else if (count > 1000) {
                charCount.className = 'char-counter error';
            } else {
                charCount.className = 'char-counter';
            }
        });
        
        // Initialize character count
        charCount.textContent = descriptionTextarea.value.length;
        
        // Brand suggestions
        const brandInput = document.getElementById('brand');
        const brandChips = document.querySelectorAll('.brand-chip');
        
        brandChips.forEach(chip => {
            chip.addEventListener('click', function() {
                brandInput.value = this.getAttribute('data-brand');
                brandInput.focus();
            });
        });
        
        // File upload functionality
        const fileInput = document.getElementById('image');
        const fileUploadContainer = document.getElementById('fileUploadContainer');
        const filePreview = document.getElementById('filePreview');
        const previewImage = document.getElementById('previewImage');
        const fileName = document.getElementById('fileName');
        const fileSize = document.getElementById('fileSize');
        const removeImageBtn = document.getElementById('removeImage');
        
        // Handle file selection
        fileInput.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                // Validate file type
                const validTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/webp'];
                if (!validTypes.includes(file.type)) {
                    alert('Format file tidak didukung. Harap pilih file gambar (JPG, JPEG, PNG, WEBP).');
                    this.value = '';
                    return;
                }
                
                // Validate file size (2MB)
                if (file.size > 2 * 1024 * 1024) {
                    alert('Ukuran file terlalu besar. Maksimal 2MB.');
                    this.value = '';
                    return;
                }
                
                // Show preview
                const reader = new FileReader();
                reader.onload = function(e) {
                    previewImage.src = e.target.result;
                    fileName.textContent = file.name;
                    fileSize.textContent = formatFileSize(file.size);
                    filePreview.style.display = 'block';
                    fileUploadContainer.style.display = 'none';
                };
                reader.readAsDataURL(file);
            }
        });
        
        // Remove image
        removeImageBtn.addEventListener('click', function() {
            fileInput.value = '';
            filePreview.style.display = 'none';
            fileUploadContainer.style.display = 'block';
        });
        
        // Drag and drop functionality
        fileUploadContainer.addEventListener('dragover', function(e) {
            e.preventDefault();
            this.classList.add('dragover');
        });
        
        fileUploadContainer.addEventListener('dragleave', function(e) {
            e.preventDefault();
            this.classList.remove('dragover');
        });
        
        fileUploadContainer.addEventListener('drop', function(e) {
            e.preventDefault();
            this.classList.remove('dragover');
            
            if (e.dataTransfer.files.length) {
                fileInput.files = e.dataTransfer.files;
                fileInput.dispatchEvent(new Event('change'));
            }
        });
        
        // Reset form
        document.getElementById('resetForm').addEventListener('click', function() {
            if (confirm('Apakah Anda yakin ingin mengosongkan semua form?')) {
                document.getElementById('productForm').reset();
                filePreview.style.display = 'none';
                fileUploadContainer.style.display = 'block';
                
                // Reset price format
                priceFormatted.textContent = formatPrice(0);
                
                // Reset character count
                charCount.textContent = 0;
                charCount.className = 'char-counter';
            }
        });
        
        // Form validation before submit
        document.getElementById('productForm').addEventListener('submit', function(e) {
            // Basic validation
            const name = document.getElementById('name').value.trim();
            const brand = document.getElementById('brand').value.trim();
            const price = document.getElementById('price').value;
            const stock = document.getElementById('stock').value;
            const image = document.getElementById('image').files.length;
            
            let isValid = true;
            let errorMessage = '';
            
            if (!name) {
                isValid = false;
                errorMessage = 'Nama HP harus diisi';
            } else if (!brand) {
                isValid = false;
                errorMessage = 'Brand harus diisi';
            } else if (!price || parseFloat(price) <= 0) {
                isValid = false;
                errorMessage = 'Harga harus lebih dari 0';
            } else if (!stock || parseInt(stock) < 0) {
                isValid = false;
                errorMessage = 'Stok tidak valid';
            } else if (!image) {
                isValid = false;
                errorMessage = 'Gambar produk harus diupload';
            }
            
            if (!isValid) {
                e.preventDefault();
                alert('Harap periksa form:\n' + errorMessage);
            }
        });
        
        // Helper function to format file size
        function formatFileSize(bytes) {
            if (bytes === 0) return '0 Bytes';
            const k = 1024;
            const sizes = ['Bytes', 'KB', 'MB', 'GB'];
            const i = Math.floor(Math.log(bytes) / Math.log(k));
            return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
        }
    });
</script>