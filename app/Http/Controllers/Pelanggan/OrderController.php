<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Midtrans\Config as MidtransConfig;
use Midtrans\Snap;

class OrderController extends Controller
{
    public function showCheckout()
    {
        $provinces = [];

        try {
            $response = Http::withoutVerifying()->withHeaders([
                'Key' => env('RAJAONGKIR_KEY'),
            ])->get('https://rajaongkir.komerce.id/api/v1/destination/province');

            if ($response->successful()) {
                $provinces = $response['data'] ?? [];
            }
        } catch (\Throwable $e) {
            // biarkan kosong jika gagal, form masih bisa dipakai tanpa dropdown
        }

        return view('pelanggan.checkout', compact('provinces'));
    }

    public function index()
    {
        $orders = Order::with('product')
            ->where('user_id', Auth::id())
            ->latest()
            ->paginate(10);

        return view('pelanggan.orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        abort_unless($order->user_id === Auth::id(), 403);

        $order->load('product');

        return view('pelanggan.orders.show', compact('order'));
    }

    public function store(Request $request, Product $product)
    {
        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:1'],
        ]);

        $quantity = $validated['quantity'];

        $total = $product->price * $quantity;

        Order::create([
            'user_id' => Auth::id(),
            'product_id' => $product->id,
            'quantity' => $quantity,
            'total_price' => $total,
            'status' => 'pending',
        ]);

        return redirect()->back()->with('status', 'Pesanan berhasil dibuat.');
    }

    public function checkout(Request $request)
    {
        $validated = $request->validate([
            'full_name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:50'],
            'address' => ['required', 'string'],
            'city' => ['required', 'string', 'max:100'],
            'postal_code' => ['required', 'string', 'max:20'],
            'destination_city_id' => ['required', 'integer'],
            'courier' => ['required', 'string', 'max:20'],
            'payment_method' => ['required', 'string', 'max:50'],
            'cart_data' => ['required', 'string'],
        ]);

        $cart = json_decode($validated['cart_data'], true);

        if (!is_array($cart) || empty($cart)) {
            return back()->withErrors(['cart_data' => 'Keranjang kosong atau tidak valid.'])->withInput();
        }
        $orderIds = [];
        $subtotal = 0;
        $shippingCost = 0;
        $shippingService = null;
        $shippingEtd = null;

        foreach ($cart as $item) {
            if (!isset($item['id'], $item['quantity'])) {
                continue;
            }

            $product = Product::find($item['id']);

            if (!$product) {
                continue;
            }

            $quantity = max(1, (int) $item['quantity']);

            if ($product->stock <= 0) {
                continue;
            }

            if ($quantity > $product->stock) {
                $quantity = $product->stock;
            }

            $total = $product->price * $quantity;
            $subtotal += $total;

            $order = Order::create([
                'user_id' => Auth::id(),
                'product_id' => $product->id,
                'recipient_name' => $validated['full_name'],
                'recipient_phone' => $validated['phone'],
                'recipient_address' => $validated['address'],
                'recipient_city' => $validated['city'],
                'recipient_postal_code' => $validated['postal_code'],
                'recipient_notes' => $request->input('notes'),
                'quantity' => $quantity,
                'total_price' => $total,
                'shipping_cost' => 0,
                'grand_total' => $total,
                'status' => 'pending',
                'payment_status' => 'unpaid',
                'payment_method' => 'midtrans',
            ]);

            $orderIds[] = $order->id;

            $product->decrement('stock', $quantity);
        }

        if (empty($orderIds)) {
            return back()->withErrors(['cart_data' => 'Tidak ada item yang valid di keranjang.'])->withInput();
        }
        // Hitung ongkir dinamis via RajaOngkir Komerce (menggunakan origin & destination yang sama seperti helper shippingCost)
        $origin = env('RAJAONGKIR_ORIGIN_ID');
        $destination = $validated['destination_city_id'];
        $weight = 250; // 250 gram per pesanan (lebih cocok untuk HP)
        $courier = strtolower($validated['courier']);

        try {
            $response = Http::withoutVerifying()
                ->asForm()
                ->withHeaders([
                    'Key' => env('RAJAONGKIR_KEY'),
                    'Content-Type' => 'application/x-www-form-urlencoded',
                ])->post('https://rajaongkir.komerce.id/api/v1/calculate/district/domestic-cost', [
                    'origin' => $origin,
                    'destination' => $destination,
                    'weight' => $weight,
                    'courier' => $courier,
                    'price' => 'lowest',
                ]);

            if ($response->successful()) {
                $json = $response->json();
                if (isset($json['data'][0])) {
                    $first = $json['data'][0];
                    $shippingCost = isset($first['cost']) ? (int) $first['cost'] : 0;
                    $shippingService = $first['service'] ?? null;
                    $shippingEtd = $first['etd'] ?? null;
                }
            }
        } catch (\Throwable $e) {
            // biarkan ongkir 0 jika gagal, agar tetap bisa lanjut ke proses pembayaran
        }

        $grandTotal = $subtotal + $shippingCost;

        $firstOrder = Order::find($orderIds[0]);
        $midtransOrderId = 'ORDER-' . $firstOrder->id . '-' . time();

        $firstOrder->update([
            'shipping_cost' => $shippingCost,
            'grand_total' => $grandTotal,
            'shipping_service' => $shippingService,
            'shipping_etd' => $shippingEtd,
            'midtrans_order_id' => $midtransOrderId,
        ]);

        MidtransConfig::$serverKey = config('midtrans.server_key');
        MidtransConfig::$isProduction = (bool) config('midtrans.is_production', false);
        MidtransConfig::$isSanitized = true;
        MidtransConfig::$is3ds = true;

        $params = [
            'transaction_details' => [
                'order_id' => $midtransOrderId,
                'gross_amount' => (int) $grandTotal,
            ],
            'customer_details' => [
                'first_name' => $validated['full_name'],
                'phone' => $validated['phone'],
            ],
        ];

        $snapToken = Snap::getSnapToken($params);

        return view('pelanggan.payment', [
            'snapToken' => $snapToken,
            'clientKey' => config('midtrans.client_key'),
        ]);
    }

    public function getProvinces()
    {
        try {
            $response = Http::withoutVerifying()->withHeaders([
                'key' => env('RAJAONGKIR_KEY'),
            ])->get(rtrim(env('RAJAONGKIR_BASE_URL', 'https://api.rajaongkir.com/starter'), '/') . '/province');

            if ($response->successful()) {
                return response()->json($response['rajaongkir']['results'] ?? []);
            }
        } catch (\Throwable $e) {
            // ignore and fall through
        }

        return response()->json([], 500);
    }

    public function getCities(Request $request)
    {
        $provinceId = $request->query('province_id');

        if (!$provinceId) {
            return response()->json([], 400);
        }

        try {
            $response = Http::withoutVerifying()->withHeaders([
                'Key' => env('RAJAONGKIR_KEY'),
            ])->get('https://rajaongkir.komerce.id/api/v1/destination/city/' . $provinceId);

            if ($response->successful()) {
                return response()->json($response['data'] ?? []);
            }
        } catch (\Throwable $e) {
            // ignore and fall through
        }

        return response()->json([], 500);
    }

    public function shippingCost(Request $request)
    {
        $validated = $request->validate([
            'destination_city_id' => ['required', 'integer'],
            'courier' => ['required', 'string', 'max:20'],
        ]);

        $origin = env('RAJAONGKIR_ORIGIN_ID');
        $destination = $validated['destination_city_id'];
        $weight = 250; // gram, disamakan dengan checkout
        $courier = strtolower($validated['courier']);

        // Peta kurir dari UI ke kode yang diizinkan Komerce
        $allowedCouriers = [
            'jne' => 'jne',
            'pos' => 'pos',
            'tiki' => 'tiki',
        ];

        if (!isset($allowedCouriers[$courier])) {
            return response()->json([
                'error_message' => 'Kurir tidak didukung untuk perhitungan ongkir.',
            ], 400);
        }

        $options = [];

        try {
            $response = Http::withoutVerifying()
                ->asForm()
                ->withHeaders([
                    'Key' => env('RAJAONGKIR_KEY'),
                    'Content-Type' => 'application/x-www-form-urlencoded',
                ])->post('https://rajaongkir.komerce.id/api/v1/calculate/district/domestic-cost', [
                    'origin' => $origin,
                    'destination' => $destination,
                    'weight' => $weight,
                    'courier' => $allowedCouriers[$courier],
                    'price' => 'lowest',
                ]);

            if (!$response->successful()) {
                return response()->json([
                    'error_message' => 'RajaOngkir Komerce error: HTTP ' . $response->status(),
                ], 500);
            }

            $json = $response->json();

            if (!isset($json['data']) || !is_array($json['data'])) {
                return response()->json([
                    'error_message' => 'Struktur respons RajaOngkir Komerce tidak sesuai.',
                    'raw' => $json,
                ], 500);
            }

            foreach ($json['data'] as $item) {
                $options[] = [
                    'service' => $item['service'] ?? null,
                    'description' => ($item['name'] ?? '') . (isset($item['description']) ? ' - ' . $item['description'] : ''),
                    'cost' => isset($item['cost']) ? (int) $item['cost'] : 0,
                    'etd' => $item['etd'] ?? null,
                ];
            }
        } catch (\Throwable $e) {
            return response()->json([
                'error_message' => 'Exception saat memanggil RajaOngkir Komerce: ' . $e->getMessage(),
            ], 500);
        }

        return response()->json([
            'options' => $options,
        ]);
    }

    public function pay(Order $order)
    {
        abort_unless($order->user_id === Auth::id(), 403);

        if ($order->status === 'pending') {
            $order->update(['status' => 'paid']);
        }

        return redirect()->route('pelanggan.orders.show', $order)
            ->with('status', 'Pembayaran berhasil disimulasikan. Status pesanan: Dibayar.');
    }

    public function markAsReceived(Order $order)
    {
        abort_unless($order->user_id === Auth::id(), 403);

        if (in_array($order->status, ['shipped', 'accepted', 'paid'])) {
            $order->update([
                'status' => 'completed',
            ]);
        }

        return redirect()->route('pelanggan.orders.show', $order)
            ->with('status', 'Pesanan berhasil ditandai sudah diterima.');
    }
}
