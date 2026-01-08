<!-- Halaman edit produk khusus admin, tanpa layout Laravel default -->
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
        font-family: 'Inter', system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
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
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
    }

    .form-header h3 {
        font-size: 20px;
        font-weight: 700;
        margin-bottom: 4px;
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
    }

    .required {
        color: var(--danger-color);
        margin-left: 4px;
    }

    .form-input,
    .form-textarea {
        width: 100%;
        padding: 10px 14px;
        border: 2px solid var(--light-gray);
        border-radius: var(--border-radius-sm);
        font-size: 14px;
        font-family: inherit;
        transition: var(--transition);
        background-color: white;
    }

    .form-input:focus,
    .form-textarea:focus {
        outline: none;
        border-color: var(--primary-color);
        box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.15);
    }

    .form-input.error,
    .form-textarea.error {
        border-color: var(--danger-color);
    }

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

    .file-upload-container {
        border: 2px dashed var(--light-gray);
        border-radius: var(--border-radius-sm);
        padding: 16px;
        text-align: center;
        background-color: #fafafa;
        transition: var(--transition);
        cursor: pointer;
        position: relative;
        margin-bottom: 12px;
    }

    .file-upload-container:hover {
        border-color: var(--primary-color);
        background-color: rgba(67, 97, 238, 0.03);
    }

    .file-upload-icon {
        font-size: 32px;
        color: var(--primary-color);
        margin-bottom: 10px;
    }

    .file-upload-text h4 {
        font-weight: 600;
        margin-bottom: 6px;
        color: var(--dark-color);
    }

    .file-upload-text p {
        color: var(--gray-color);
        font-size: 13px;
        margin-bottom: 10px;
    }

    .file-upload-btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 8px 16px;
        background-color: var(--primary-color);
        color: white;
        border-radius: var(--border-radius-sm);
        font-weight: 600;
        font-size: 13px;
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

    .current-image {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 10px;
    }

    .current-image img {
        width: 80px;
        height: 80px;
        border-radius: 8px;
        object-fit: cover;
        border: 1px solid var(--light-gray);
    }

    .current-image-info {
        font-size: 13px;
        color: var(--gray-color);
    }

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
        gap: 8px;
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
</style>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<div class="product-form-container">
    <div class="form-card">
        <div class="form-header">
            <div>
                <h3><i class="fas fa-pen-to-square mr-2"></i>Edit Produk</h3>
                <p>Perbarui informasi produk HP di katalog toko</p>
            </div>
            <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i>
                Kembali
            </a>
        </div>

        <div class="form-body">
            <form method="POST" action="{{ route('admin.products.update', $product->id) }}" enctype="multipart/form-data" id="productEditForm">
                @csrf
                @method('PUT')

                <div class="form-grid">
                    <div class="form-group">
                        <label class="form-label">Nama HP <span class="required">*</span></label>
                        <input
                            type="text"
                            name="name"
                            class="form-input @error('name') error @enderror"
                            value="{{ old('name', $product->name) }}"
                            required
                        >
                        @error('name')
                            <div class="error-message"><i class="fas fa-exclamation-circle"></i>{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">Brand / Merek <span class="required">*</span></label>
                        <input
                            type="text"
                            name="brand"
                            class="form-input @error('brand') error @enderror"
                            value="{{ old('brand', $product->brand) }}"
                            required
                        >
                        @error('brand')
                            <div class="error-message"><i class="fas fa-exclamation-circle"></i>{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">Harga <span class="required">*</span></label>
                        <div class="price-input-container">
                            <span class="price-prefix">Rp</span>
                            <input
                                type="number"
                                name="price"
                                class="form-input price-input @error('price') error @enderror"
                                value="{{ old('price', $product->price) }}"
                                required
                                min="0"
                                step="1000"
                            >
                        </div>
                        @error('price')
                            <div class="error-message"><i class="fas fa-exclamation-circle"></i>{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">Diskon (%)</label>
                        <input
                            type="number"
                            name="discount_percent"
                            class="form-input @error('discount_percent') error @enderror"
                            value="{{ old('discount_percent', $product->discount_percent) }}"
                            min="0"
                            max="100"
                        >
                        @error('discount_percent')
                            <div class="error-message"><i class="fas fa-exclamation-circle"></i>{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">Stok <span class="required">*</span></label>
                        <input
                            type="number"
                            name="stock"
                            class="form-input @error('stock') error @enderror"
                            value="{{ old('stock', $product->stock) }}"
                            required
                            min="0"
                        >
                        @error('stock')
                            <div class="error-message"><i class="fas fa-exclamation-circle"></i>{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group full-width">
                        <label class="form-label">Deskripsi Produk</label>
                        <textarea
                            name="description"
                            class="form-textarea @error('description') error @enderror"
                            rows="4"
                        >{{ old('description', $product->description) }}</textarea>
                        @error('description')
                            <div class="error-message"><i class="fas fa-exclamation-circle"></i>{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group full-width">
                        <label class="form-label">Gambar Produk</label>

                        @if ($product->image_path)
                            <div class="current-image">
                                <img src="{{ asset('storage/' . $product->image_path) }}" alt="{{ $product->name }}">
                                <div class="current-image-info">
                                    <div>Gambar saat ini</div>
                                    <div style="font-size: 12px; color: var(--gray-color)">Anda bisa membiarkannya kosong jika tidak ingin mengganti gambar.</div>
                                </div>
                            </div>
                        @endif

                        <div class="file-upload-container" id="fileUploadContainerEdit">
                            <div class="file-upload-icon">
                                <i class="fas fa-cloud-upload-alt"></i>
                            </div>
                            <div class="file-upload-text">
                                <h4>Upload Gambar Baru</h4>
                                <p>Seret & lepas file gambar di sini atau klik untuk memilih</p>
                                <button type="button" class="file-upload-btn">
                                    <i class="fas fa-folder-open"></i>
                                    Pilih File
                                </button>
                            </div>
                            <input type="file" name="image" id="imageEdit" class="file-input" accept="image/*">
                        </div>

                        @error('image')
                            <div class="error-message"><i class="fas fa-exclamation-circle"></i>{{ $message }}</div>
                        @enderror

                        <p style="font-size: 12px; color: var(--gray-color); margin-top: 6px;">
                            <i class="fas fa-info-circle"></i>
                            Format: JPG, JPEG, PNG, WEBP. Maksimal 2MB.
                        </p>
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i>
                        Simpan Perubahan
                    </button>
                    <a href="{{ route('admin.products.index') }}" class="btn btn-cancel">
                        <i class="fas fa-times"></i>
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const fileInput = document.getElementById('imageEdit');
        const uploadContainer = document.getElementById('fileUploadContainerEdit');

        uploadContainer.addEventListener('dragover', function (e) {
            e.preventDefault();
            this.classList.add('dragover');
        });

        uploadContainer.addEventListener('dragleave', function (e) {
            e.preventDefault();
            this.classList.remove('dragover');
        });

        uploadContainer.addEventListener('drop', function (e) {
            e.preventDefault();
            this.classList.remove('dragover');
            if (e.dataTransfer.files.length) {
                fileInput.files = e.dataTransfer.files;
            }
        });
    });
</script>
