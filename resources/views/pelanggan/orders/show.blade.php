<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pesanan #{{ $order->id }} - PhoneStore</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background-color: #f8fafc;
            margin: 0;
            padding: 0;
        }
        .page-container {
            max-width: 900px;
            margin: 32px auto;
            padding: 0 16px;
        }
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 16px;
        }
        .page-title {
            font-size: 22px;
            font-weight: 700;
            color: #0f172a;
        }
        .page-subtitle {
            font-size: 13px;
            color: #64748b;
            margin-bottom: 20px;
        }
        .link-button {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 13px;
            padding: 8px 14px;
            border-radius: 999px;
            text-decoration: none;
            border: 1px solid #cbd5e1;
            color: #0f172a;
            background-color: #ffffff;
        }
        .layout-grid {
            display: grid;
            grid-template-columns: 1.5fr 1fr;
            gap: 16px;
        }
        @media (max-width: 768px) {
            .layout-grid {
                grid-template-columns: 1fr;
            }
        }
        .card {
            background-color: #ffffff;
            border-radius: 14px;
            padding: 16px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 4px 20px rgba(15, 23, 42, 0.04);
        }
        .product-section {
            display: flex;
            gap: 14px;
        }
        .product-image {
            width: 72px;
            height: 72px;
            border-radius: 12px;
            object-fit: cover;
            background-color: #e5e7eb;
        }
        .product-title {
            font-size: 16px;
            font-weight: 600;
            color: #0f172a;
            margin-bottom: 4px;
        }
        .product-meta {
            font-size: 13px;
            color: #64748b;
        }
        .summary-row {
            display: flex;
            justify-content: space-between;
            font-size: 14px;
            margin-top: 6px;
        }
        .summary-row.total {
            font-weight: 700;
            margin-top: 10px;
            padding-top: 8px;
            border-top: 1px dashed #e2e8f0;
        }
        .status-pill {
            display: inline-flex;
            align-items: center;
            padding: 4px 10px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 500;
            margin-top: 6px;
        }
        .status-pending { background-color: #fef9c3; color: #854d0e; }
        .status-paid { background-color: #dcfce7; color: #166534; }
        .status-shipped { background-color: #e0f2fe; color: #075985; }
        .status-completed { background-color: #ecfdf3; color: #15803d; }
        .status-cancelled { background-color: #fee2e2; color: #b91c1c; }
        .section-title {
            font-size: 14px;
            font-weight: 600;
            color: #0f172a;
            margin-bottom: 6px;
        }
        .section-text {
            font-size: 13px;
            color: #64748b;
        }
    </style>
</head>
<body>
    <div class="page-container">
        <div class="page-header">
            <div>
                <div class="page-title">Detail Pesanan #{{ $order->id }}</div>
                <div class="page-subtitle">Ringkasan HP yang kamu pesan dan status prosesnya.</div>
            </div>
            <div style="display:flex; gap:8px;">
                <a href="{{ route('pelanggan.orders.index') }}" class="link-button">&larr; Riwayat Pesanan</a>
                <a href="{{ route('pelanggan.dashboard') }}" class="link-button">Beranda</a>
            </div>
        </div>

        <div class="layout-grid">
            <div class="card">
                <div class="product-section">
                    <img
                        src="{{ $order->product && $order->product->image_path ? asset('storage/'.$order->product->image_path) : 'https://via.placeholder.com/200x200?text=HP' }}"
                        alt="{{ $order->product->name ?? 'Produk' }}"
                        class="product-image"
                    >
                    <div>
                        <div class="product-title">{{ $order->product->name ?? 'Produk tidak tersedia' }}</div>
                        <div class="product-meta">Qty: {{ $order->quantity }}</div>
                        <div class="product-meta">Tanggal: {{ $order->created_at->format('d M Y, H:i') }}</div>
                        @php
                            $statusClass = [
                                'pending' => 'status-pending',
                                'accepted' => 'status-paid',
                                'shipped' => 'status-shipped',
                                'completed' => 'status-completed',
                                'cancelled' => 'status-cancelled',
                            ][$order->status] ?? 'status-pending';

                            $statusText = [
                                'pending' => 'Menunggu konfirmasi admin',
                                'accepted' => 'Pesanan diterima, sedang diproses',
                                'shipped' => 'Sedang dikirim',
                                'completed' => 'Selesai',
                                'cancelled' => 'Dibatalkan',
                            ][$order->status] ?? ucfirst($order->status);

                            $paymentText = [
                                'unpaid' => 'Belum dibayar',
                                'pending' => 'Menunggu konfirmasi pembayaran',
                                'paid' => 'Sudah dibayar',
                                'failed' => 'Pembayaran gagal',
                            ][$order->payment_status] ?? ($order->payment_status ?: 'Belum dibayar');
                        @endphp
                        <div class="status-pill {{ $statusClass }}">{{ $statusText }}</div>
                        <div class="section-text" style="margin-top:4px;">Pembayaran: {{ $paymentText }}</div>
                        <div class="section-text" style="margin-top:4px;">
                            No. Resi:
                            <span style="font-weight:600; color:#0f172a;">
                                {{ $order->tracking_number ?? 'Belum tersedia' }}
                            </span>
                        </div>
                        @if (in_array($order->status, ['shipped', 'accepted', 'paid']))
                            <form action="{{ route('pelanggan.orders.receive', $order) }}" method="POST" style="margin-top:10px;">
                                @csrf
                                <button type="submit" style="padding:8px 14px; border-radius:999px; border:none; background:linear-gradient(to right,#16a34a,#22c55e); color:#fff; font-size:13px; font-weight:600; cursor:pointer;">
                                    Pesanan sudah diterima
                                </button>
                            </form>
                        @endif
                    </div>
                </div>

                <div style="margin-top:16px;">
                    <div class="summary-row">
                        <span>Subtotal</span>
                        <span>Rp {{ number_format($order->total_price, 0, ',', '.') }}</span>
                    </div>
                    @if(!is_null($order->shipping_cost))
                        <div class="summary-row">
                            <span>Ongkir</span>
                            <span>Rp {{ number_format($order->shipping_cost, 0, ',', '.') }}</span>
                        </div>
                    @endif
                    @if(!is_null($order->grand_total) && $order->grand_total > 0)
                        <div class="summary-row total">
                            <span>Total Bayar</span>
                            <span>Rp {{ number_format($order->grand_total, 0, ',', '.') }}</span>
                        </div>
                    @endif
                </div>
            </div>

            <div class="card">
                <div class="section-title">Informasi Pengiriman</div>
                @if ($order->recipient_name)
                    <p class="section-text"><strong>Penerima:</strong> {{ $order->recipient_name }}</p>
                    <p class="section-text"><strong>Telepon:</strong> {{ $order->recipient_phone }}</p>
                    <p class="section-text"><strong>Alamat:</strong> {{ $order->recipient_address }}</p>
                    <p class="section-text"><strong>Kota:</strong> {{ $order->recipient_city }}</p>
                    <p class="section-text"><strong>Kode Pos:</strong> {{ $order->recipient_postal_code }}</p>
                    @if ($order->recipient_notes)
                        <p class="section-text" style="margin-top:4px;"><strong>Catatan:</strong> {{ $order->recipient_notes }}</p>
                    @endif
                @else
                    <p class="section-text">Data alamat penerima tidak tersedia.</p>
                @endif
            </div>
        </div>

        {{-- Review Produk --}}
        @if ($order->status === 'completed')
            <div style="margin-top:24px;" class="card">
                <div class="section-title">Review Produk</div>

                @if (session('status'))
                    <p class="section-text" style="margin-bottom:8px; color:#16a34a;">{{ session('status') }}</p>
                @endif

                @if ($errors->has('review') || $errors->has('rating'))
                    <p class="section-text" style="margin-bottom:8px; color:#b91c1c;">{{ $errors->first('review') ?? $errors->first('rating') }}</p>
                @endif

                @if ($order->review)
                    <div class="section-text">
                        <div style="margin-bottom:6px;">
                            @for ($i = 1; $i <= 5; $i++)
                                @if ($i <= $order->review->rating)
                                    <span style="color:#facc15;">★</span>
                                @else
                                    <span style="color:#e5e7eb;">★</span>
                                @endif
                            @endfor
                        </div>
                        @if ($order->review->comment)
                            <p style="margin-top:4px;">"{{ $order->review->comment }}"</p>
                        @endif
                        <p style="margin-top:4px; font-size:12px; color:#94a3b8;">
                            Diulas pada {{ $order->review->created_at->format('d M Y, H:i') }}
                        </p>
                    </div>
                @else
                    <form action="{{ route('pelanggan.orders.review.store', $order) }}" method="POST" style="margin-top:8px;">
                        @csrf
                        <div style="margin-bottom:10px;">
                            <label class="section-text" style="display:block; margin-bottom:4px;">Rating</label>
                            <div style="display:flex; gap:6px; font-size:22px; cursor:pointer;" id="rating-stars">
                                @for ($i = 1; $i <= 5; $i++)
                                    <span data-value="{{ $i }}" style="color:#e5e7eb;">★</span>
                                @endfor
                            </div>
                            <input type="hidden" name="rating" id="rating-input" value="{{ old('rating', 5) }}">
                        </div>

                        <div style="margin-bottom:10px;">
                            <label class="section-text" style="display:block; margin-bottom:4px;">Komentar (opsional)</label>
                            <textarea name="comment" rows="3" style="width:100%; border-radius:10px; border:1px solid #cbd5e1; padding:8px; font-size:13px; font-family:inherit;">{{ old('comment') }}</textarea>
                        </div>

                        <button type="submit" style="padding:8px 16px; border-radius:999px; border:none; background:linear-gradient(to right,#4338ca,#6366f1); color:#fff; font-size:13px; font-weight:600; cursor:pointer;">
                            Kirim Review
                        </button>
                    </form>

                    <script>
                        document.addEventListener('DOMContentLoaded', function () {
                            const stars = document.querySelectorAll('#rating-stars span');
                            const input = document.getElementById('rating-input');

                            function renderStars(value) {
                                stars.forEach(star => {
                                    const starValue = parseInt(star.getAttribute('data-value'));
                                    star.style.color = starValue <= value ? '#facc15' : '#e5e7eb';
                                });
                            }

                            const initial = parseInt(input.value || '5');
                            renderStars(initial);

                            stars.forEach(star => {
                                star.addEventListener('click', function () {
                                    const value = parseInt(this.getAttribute('data-value'));
                                    input.value = value;
                                    renderStars(value);
                                });
                            });
                        });
                    </script>
                @endif
            </div>
        @endif
    </div>
</body>
</html>
