<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Daftar Produk HP') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="mb-4">
                <a href="{{ route('admin.products.create') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-500 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                    + Tambah Produk
                </a>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    @if (session('status'))
                        <div class="mb-4 text-sm text-green-600">
                            {{ session('status') }}
                        </div>
                    @endif

                    @if ($products->count())
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Gambar</th>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama</th>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Brand</th>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Harga</th>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Diskon</th>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Stok</th>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Opsi</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @foreach ($products as $product)
                                    <tr>
                                        <td class="px-4 py-2 text-sm text-gray-900">
                                            @if ($product->image_path)
                                                <img src="{{ asset('storage/'.$product->image_path) }}" alt="{{ $product->name }}" class="h-12 w-12 object-cover rounded border">
                                            @else
                                                <span class="text-xs text-gray-400">Tidak ada gambar</span>
                                            @endif
                                        </td>
                                        <td class="px-4 py-2 text-sm text-gray-900">{{ $product->name }}</td>
                                        <td class="px-4 py-2 text-sm text-gray-500">{{ $product->brand }}</td>
                                        <td class="px-4 py-2 text-sm text-gray-900">Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                                        <td class="px-4 py-2 text-sm text-gray-900">
                                            @if(!is_null($product->discount_percent) && $product->discount_percent > 0)
                                                <div class="text-red-600 font-semibold">{{ $product->discount_percent }}%</div>
                                                @php
                                                    $discounted = (int) round($product->price * (100 - $product->discount_percent) / 100);
                                                @endphp
                                                <div class="text-xs text-gray-600">Harga setelah diskon: Rp {{ number_format($discounted, 0, ',', '.') }}</div>
                                            @else
                                                <span class="text-xs text-gray-400">Tidak ada diskon</span>
                                            @endif
                                        </td>
                                        <td class="px-4 py-2 text-sm text-gray-900">{{ $product->stock }}</td>
                                        <td class="px-4 py-2 text-sm text-gray-900 space-y-1">
                                            <select class="border-gray-300 rounded-md text-xs px-2 py-1 focus:ring-blue-500 focus:border-blue-500">
                                                <option value="Hitam">Warna: Hitam</option>
                                                <option value="Putih">Warna: Putih</option>
                                                <option value="Biru">Warna: Biru</option>
                                                <option value="Merah">Warna: Merah</option>
                                            </select>
                                            <button type="button"
                                                class="inline-flex items-center px-2.5 py-1.5 border border-gray-300 shadow-sm text-xs font-medium rounded text-gray-700 bg-white hover:bg-gray-50"
                                                data-name="{{ $product->name }}"
                                                data-brand="{{ $product->brand }}"
                                                data-price="Rp {{ number_format($product->price, 0, ',', '.') }}"
                                                data-stock="{{ $product->stock }} unit"
                                                data-description="{{ $product->description ?? 'Belum ada deskripsi spesifikasi.' }}">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h10M4 18h6" />
                                                </svg>
                                                Lihat Spesifikasi
                                            </button>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>

                        <div class="mt-4">
                            {{ $products->links() }}
                        </div>
                    @else
                        <p class="text-sm text-gray-500">Belum ada produk. Tambahkan produk pertama Anda.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
    
    <!-- Modal Spesifikasi Produk -->
    <div id="adminSpecModal" class="fixed inset-0 z-40 hidden items-center justify-center bg-gray-900 bg-opacity-50">
        <div class="bg-white rounded-lg shadow-xl max-w-lg w-full mx-4">
            <div class="flex items-center justify-between px-4 py-3 border-b">
                <div>
                    <h3 class="text-sm font-semibold text-gray-900">Spesifikasi Produk</h3>
                    <p id="adminSpecBrand" class="text-xs text-gray-500"></p>
                </div>
                <button type="button" id="adminSpecClose" class="text-gray-400 hover:text-gray-600 focus:outline-none">
                    <span class="sr-only">Tutup</span>
                    <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
            <div class="px-4 py-3 text-sm text-gray-700">
                <dl class="space-y-1">
                    <div>
                        <dt class="font-medium">Nama Produk</dt>
                        <dd id="adminSpecName" class="text-gray-800">-</dd>
                    </div>
                    <div>
                        <dt class="font-medium">Harga</dt>
                        <dd id="adminSpecPrice" class="text-gray-800">-</dd>
                    </div>
                    <div>
                        <dt class="font-medium">Stok</dt>
                        <dd id="adminSpecStock" class="text-gray-800">-</dd>
                    </div>
                    <div>
                        <dt class="font-medium">Deskripsi / Spesifikasi</dt>
                        <dd id="adminSpecDescription" class="text-gray-800 whitespace-pre-line">-</dd>
                    </div>
                </dl>
            </div>
            <div class="px-4 py-3 bg-gray-50 text-right">
                <button type="button" id="adminSpecOk" class="inline-flex justify-center px-3 py-1.5 text-xs font-medium text-white bg-blue-600 border border-transparent rounded hover:bg-blue-500 focus:outline-none">
                    Tutup
                </button>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const modal = document.getElementById('adminSpecModal');
            const nameEl = document.getElementById('adminSpecName');
            const brandEl = document.getElementById('adminSpecBrand');
            const priceEl = document.getElementById('adminSpecPrice');
            const stockEl = document.getElementById('adminSpecStock');
            const descEl = document.getElementById('adminSpecDescription');
            const closeBtn = document.getElementById('adminSpecClose');
            const okBtn = document.getElementById('adminSpecOk');

            function openModal(button) {
                nameEl.textContent = button.getAttribute('data-name') || '-';
                brandEl.textContent = 'Brand: ' + (button.getAttribute('data-brand') || '-');
                priceEl.textContent = button.getAttribute('data-price') || '-';
                stockEl.textContent = button.getAttribute('data-stock') || '-';
                descEl.textContent = button.getAttribute('data-description') || '-';
                modal.classList.remove('hidden');
                modal.classList.add('flex');
            }

            function closeModal() {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
            }

            document.querySelectorAll('button[data-name][data-brand]').forEach(btn => {
                btn.addEventListener('click', function () {
                    openModal(this);
                });
            });

            closeBtn.addEventListener('click', closeModal);
            okBtn.addEventListener('click', closeModal);
            modal.addEventListener('click', function (e) {
                if (e.target === modal) {
                    closeModal();
                }
            });
        });
    </script>
</x-app-layout>
