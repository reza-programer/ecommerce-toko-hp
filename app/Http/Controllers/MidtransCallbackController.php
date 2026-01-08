<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Midtrans\Config as MidtransConfig;
use Midtrans\Notification as MidtransNotification;

class MidtransCallbackController extends Controller
{
    public function handle(Request $request)
    {
        MidtransConfig::$serverKey = config('midtrans.server_key');
        MidtransConfig::$isProduction = (bool) config('midtrans.is_production', false);
        MidtransConfig::$isSanitized = true;
        MidtransConfig::$is3ds = true;

        $notification = new MidtransNotification();

        $orderId = $notification->order_id;
        $transactionStatus = $notification->transaction_status;
        $fraudStatus = $notification->fraud_status ?? null;

        $order = Order::where('midtrans_order_id', $orderId)->first();

        if (! $order) {
            return response()->json(['message' => 'Order not found'], 404);
        }

        $paymentStatus = $order->payment_status;
        $status = $order->status;

        if ($transactionStatus === 'capture') {
            if ($fraudStatus === 'challenge') {
                $paymentStatus = 'pending';
            } elseif ($fraudStatus === 'accept') {
                $paymentStatus = 'paid';
                if ($status === 'pending') {
                    $status = 'accepted';
                }
            }
        } elseif ($transactionStatus === 'settlement') {
            $paymentStatus = 'paid';
            if ($status === 'pending') {
                $status = 'accepted';
            }
        } elseif (in_array($transactionStatus, ['cancel', 'deny', 'expire'])) {
            $paymentStatus = 'failed';
            if ($status === 'pending') {
                $status = 'cancelled';
            }
        } elseif ($transactionStatus === 'pending') {
            $paymentStatus = 'pending';
        }

        $order->payment_status = $paymentStatus;
        $order->status = $status;
        $order->save();

        return response()->json(['message' => 'OK']);
    }
}
