<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\ProductReview;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderReviewController extends Controller
{
    public function store(Request $request, Order $order)
    {
        abort_unless($order->user_id === Auth::id(), 403);

        // Hanya pesanan yang sudah selesai yang boleh direview
        if ($order->status !== 'completed') {
            return back()->withErrors(['review' => 'Review hanya bisa diberikan untuk pesanan yang sudah selesai.']);
        }

        $validated = $request->validate([
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'comment' => ['nullable', 'string', 'max:2000'],
        ]);

        // Cegah review dobel untuk order yang sama
        if ($order->review) {
            return back()->withErrors(['review' => 'Anda sudah memberikan review untuk pesanan ini.']);
        }

        ProductReview::create([
            'user_id' => Auth::id(),
            'product_id' => $order->product_id,
            'order_id' => $order->id,
            'rating' => $validated['rating'],
            'comment' => $validated['comment'] ?? null,
        ]);

        return back()->with('status', 'Terima kasih, review Anda berhasil disimpan.');
    }
}
