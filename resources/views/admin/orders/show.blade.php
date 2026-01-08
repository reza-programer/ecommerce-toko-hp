<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Detail Pesanan') }} #{{ $order->id }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 text-sm space-y-4">
                    <div>
                        <h3 class="font-semibold mb-2">Informasi Pelanggan</h3>
                        <p><span class="font-medium">Akun:</span> {{ $order->user->name }} ({{ $order->user->email }})</p>
                        @if ($order->recipient_name)
                            <p class="mt-2"><span class="font-medium">Nama Penerima:</span> {{ $order->recipient_name }}</p>
                            <p><span class="font-medium">Telepon:</span> {{ $order->recipient_phone }}</p>
                            <p><span class="font-medium">Alamat:</span> {{ $order->recipient_address }}, {{ $order->recipient_city }} {{ $order->recipient_postal_code }}</p>
                            @if ($order->recipient_notes)
                                <p><span class="font-medium">Catatan:</span> {{ $order->recipient_notes }}</p>
                            @endif
                        @endif
                    </div>

                    <div>
                        <h3 class="font-semibold mb-2">Informasi Produk</h3>
                        <p><span class="font-medium">Produk:</span> {{ $order->product->name }}</p>
                        <p><span class="font-medium">Qty:</span> {{ $order->quantity }}</p>
                        <p><span class="font-medium">Subtotal:</span> Rp {{ number_format($order->total_price, 0, ',', '.') }}</p>
                        @if(!is_null($order->shipping_cost))
                            <p><span class="font-medium">Ongkir:</span> Rp {{ number_format($order->shipping_cost, 0, ',', '.') }}</p>
                        @endif
                        @if(!is_null($order->grand_total) && $order->grand_total > 0)
                            <p><span class="font-medium">Grand Total:</span> Rp {{ number_format($order->grand_total, 0, ',', '.') }}</p>
                        @endif
                    </div>

                    <div>
                        <h3 class="font-semibold mb-2">Status & Pembayaran</h3>
                        @php
                            $statusText = [
                                'pending' => 'Menunggu konfirmasi admin',
                                'accepted' => 'Pesanan diterima, sedang diproses',
                                'shipped' => 'Sedang dikirim ke pelanggan',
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

                        <p><span class="font-medium">Status Pesanan:</span> {{ $statusText }}</p>
                        <p><span class="font-medium">Status Pembayaran:</span> {{ $paymentText }}</p>
                        @if ($order->payment_method)
                            <p><span class="font-medium">Metode Pembayaran:</span> {{ strtoupper($order->payment_method) }}</p>
                        @endif
                        <p>
                            <span class="font-medium">No. Resi:</span>
                            {{ $order->tracking_number ?? 'Belum diisi' }}
                        </p>
                        @if ($order->midtrans_order_id)
                            <p><span class="font-medium">Midtrans Order ID:</span> {{ $order->midtrans_order_id }}</p>
                        @endif
                        <p class="mt-2"><span class="font-medium">Dibuat:</span> {{ $order->created_at->format('d/m/Y H:i') }}</p>
                        <p><span class="font-medium">Diupdate:</span> {{ $order->updated_at->format('d/m/Y H:i') }}</p>
                    </div>

                    @if ($order->review)
                        <div>
                            <h3 class="font-semibold mb-2">Review Pelanggan</h3>
                            <p class="mb-1">
                                <span class="font-medium">Rating:</span>
                                @for ($i = 1; $i <= 5; $i++)
                                    @if ($i <= $order->review->rating)
                                        <span class="text-yellow-400">★</span>
                                    @else
                                        <span class="text-gray-300">★</span>
                                    @endif
                                @endfor
                            </p>
                            @if ($order->review->comment)
                                <p class="mb-1"><span class="font-medium">Komentar:</span> {{ $order->review->comment }}</p>
                            @endif
                            <p class="text-xs text-gray-500">Dibuat pada {{ $order->review->created_at->format('d/m/Y H:i') }}</p>
                        </div>
                    @endif

                    <div class="pt-4 border-t border-gray-200">
                        <h3 class="font-semibold mb-3">Perbarui Status & Resi</h3>
                        <form action="{{ route('admin.orders.update-status', $order) }}" method="POST" class="space-y-3">
                            @csrf
                            @method('PUT')
                            <div>
                                <label for="status" class="block text-sm font-medium text-gray-700">Status pesanan</label>
                                <select id="status" name="status" class="mt-1 border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                                    <option value="pending" @selected($order->status === 'pending')>Pending</option>
                                    <option value="accepted" @selected($order->status === 'accepted')>Diterima</option>
                                    <option value="shipped" @selected($order->status === 'shipped')>Dikirim</option>
                                    <option value="completed" @selected($order->status === 'completed')>Selesai</option>
                                    <option value="cancelled" @selected($order->status === 'cancelled')>Batal</option>
                                </select>
                            </div>
                            <div>
                                <label for="tracking_number" class="block text-sm font-medium text-gray-700">No. Resi (isi saat status dikirim)</label>
                                <input
                                    id="tracking_number"
                                    name="tracking_number"
                                    type="text"
                                    value="{{ old('tracking_number', $order->tracking_number) }}"
                                    class="mt-1 w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm"
                                    placeholder="Contoh: JNE123456789"
                                >
                            </div>
                            <button type="submit" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                Simpan perubahan
                            </button>
                        </form>
                    </div>

                    <div class="pt-4">
                        <a href="{{ route('admin.orders.index') }}" class="text-blue-600 hover:underline">&larr; Kembali ke daftar pesanan</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
