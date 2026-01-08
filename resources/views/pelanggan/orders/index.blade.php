<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Pesanan - PhoneStore</title>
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
            max-width: 1100px;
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
            font-size: 26px;
            font-weight: 700;
            color: #0f172a;
        }
        .page-subtitle {
            font-size: 14px;
            color: #64748b;
            margin-bottom: 24px;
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
        .link-button-primary {
            border-color: #4f46e5;
            background: linear-gradient(to right, #4f46e5, #6366f1);
            color: #ffffff;
        }
        .orders-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
        }
        @media (max-width: 800px) {
            .orders-grid {
                grid-template-columns: 1fr;
            }
        }
        .order-card {
            background-color: #ffffff;
            border-radius: 14px;
            padding: 14px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 4px 20px rgba(15, 23, 42, 0.04);
            display: flex;
            gap: 12px;
        }
        .order-image {
            width: 64px;
            height: 64px;
            border-radius: 12px;
            object-fit: cover;
            background-color: #e5e7eb;
        }
        .order-main {
            flex: 1;
            display: flex;
            flex-direction: column;
            gap: 4px;
        }
        .order-title {
            font-size: 15px;
            font-weight: 600;
            color: #0f172a;
        }
        .order-meta {
            font-size: 13px;
            color: #64748b;
        }
        .order-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 6px;
        }
        .order-price {
            font-size: 15px;
            font-weight: 700;
            color: #1d4ed8;
        }
        .status-pill {
            display: inline-flex;
            align-items: center;
            padding: 3px 10px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 500;
        }
        .status-pending { background-color: #fef9c3; color: #854d0e; }
        .status-paid { background-color: #dcfce7; color: #166534; }
        .status-shipped { background-color: #e0f2fe; color: #075985; }
        .status-completed { background-color: #ecfdf3; color: #15803d; }
        .status-cancelled { background-color: #fee2e2; color: #b91c1c; }
        .empty-state {
            margin-top: 40px;
            text-align: center;
            color: #64748b;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <div class="page-container">
        <div class="page-header">
            <div>
                <div class="page-title">Riwayat Pesanan</div>
                <div class="page-subtitle">Lihat daftar HP yang pernah kamu pesan dan status pengirimannya.</div>
            </div>
            <div style="display:flex; gap:8px;">
                <a href="{{ route('pelanggan.dashboard') }}" class="link-button">&larr; Kembali ke Beranda</a>
                <a href="{{ route('pelanggan.checkout') }}" class="link-button link-button-primary">Checkout Keranjang</a>
            </div>
        </div>

        @if ($orders->count())
            <div class="orders-grid">
                @foreach ($orders as $order)
                    <a href="{{ route('pelanggan.orders.show', $order) }}" class="order-card" style="text-decoration:none; color:inherit;">
                        <img
                            src="{{ $order->product && $order->product->image_path ? asset('storage/'.$order->product->image_path) : 'https://via.placeholder.com/200x200?text=HP' }}"
                            alt="{{ $order->product->name ?? 'Produk' }}"
                            class="order-image"
                        >
                        <div class="order-main">
                            <div class="order-title">{{ $order->product->name ?? 'Produk tidak tersedia' }}</div>
                            @php
                                $displayTotal = (!is_null($order->grand_total) && $order->grand_total > 0)
                                    ? $order->grand_total
                                    : $order->total_price;
                            @endphp
                            <div class="order-meta">
                                Qty: {{ $order->quantity }} &middot;
                                Total: Rp {{ number_format($displayTotal, 0, ',', '.') }}
                            </div>
                            <div class="order-meta">
                                Tanggal: {{ $order->created_at->format('d M Y, H:i') }}
                            </div>
                            <div class="order-footer">
                                <div class="order-price">Rp {{ number_format($displayTotal, 0, ',', '.') }}</div>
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
                                @endphp
                                <span class="status-pill {{ $statusClass }}">{{ $statusText }}</span>
                                <span class="order-meta" style="display:block; margin-top:4px;">
                                    No. Resi: {{ $order->tracking_number ?? 'Belum tersedia' }}
                                </span>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>

            <div style="margin-top:20px;">
                {{ $orders->links() }}
            </div>
        @else
            <div class="empty-state">
                <p>Belum ada pesanan yang tercatat di akunmu.</p>
                <p>Yuk mulai belanja HP favoritmu dari halaman beranda.</p>
            </div>
        @endif
    </div>
</body>
</html>
