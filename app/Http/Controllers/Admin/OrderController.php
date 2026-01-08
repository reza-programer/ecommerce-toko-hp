<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::with(['user', 'product'])->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('keyword')) {
            $keyword = $request->keyword;
            $query->whereHas('user', function ($q) use ($keyword) {
                $q->where('name', 'like', "%{$keyword}%")
                  ->orWhere('email', 'like', "%{$keyword}%");
            });
        }

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $orders = $query->paginate(10)->appends($request->query());

        return view('admin.orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        $order->load(['user', 'product']);

        return view('admin.orders.show', compact('order'));
    }

    public function updateStatus(Order $order)
    {
        $data = request()->validate([
            'status' => ['required', 'string', 'max:50'],
            'tracking_number' => ['nullable', 'string', 'max:100'],
        ]);

        $payload = [
            'status' => $data['status'],
        ];

        // Only touch tracking_number when field is present in the request
        if (request()->has('tracking_number')) {
            $payload['tracking_number'] = $data['tracking_number'];
        }

        $order->update($payload);

        return back()->with('status', 'Status pesanan berhasil diperbarui.');
    }
}
