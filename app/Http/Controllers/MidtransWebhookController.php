<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use Midtrans\Config;
use Midtrans\Notification;

class MidtransWebhookController extends Controller
{
    // Menerima notifikasi otomatis (Webhook) dari server Midtrans
    public function handle(Request $request)
    {
        // 1. Konfigurasi Midtrans
        $serverKey = trim((string) config('midtrans.server_key'), " \t\n\r\0\x0B\"'");
        $isProduction = filter_var(config('midtrans.is_production', false), FILTER_VALIDATE_BOOLEAN);

        if (str_starts_with($serverKey, 'SB-')) {
            $isProduction = false;
        } elseif (str_starts_with($serverKey, 'Mid-server-')) {
            $isProduction = true;
        }

        Config::$serverKey = $serverKey;
        Config::$isProduction = $isProduction;
        Config::$isSanitized = filter_var(config('midtrans.is_sanitized', true), FILTER_VALIDATE_BOOLEAN);
        Config::$is3ds = filter_var(config('midtrans.is_3ds', true), FILTER_VALIDATE_BOOLEAN);
        Config::$curlOptions = [];

        try {
            // 2. Tangkap data notifikasi dari Midtrans
            $notif = new Notification();
            $orderId           = $notif->order_id;
            $transactionStatus = $notif->transaction_status;
            $fraudStatus       = $notif->fraud_status;

            // 3. Cari pesanan di database
            $order = Order::where('invoice_number', $orderId)->first();

            if (!$order) {
                return response()->json(['message' => 'Pesanan tidak ditemukan.'], 404);
            }

            // 4. Update status pesanan berdasarkan notifikasi
            if ($transactionStatus == 'capture') {
                if ($fraudStatus == 'accept') {
                    $order->update(['status' => 'Lunas']);
                }
            } elseif ($transactionStatus == 'settlement') {
                $order->update(['status' => 'Lunas']); 
            } elseif ($transactionStatus == 'pending') {
                $order->update(['status' => 'Belum Dibayar']);
            } elseif (in_array($transactionStatus, ['deny', 'cancel'])) {
                $order->update(['status' => 'Dibatalkan']);
            } elseif ($transactionStatus == 'expire') {
                $order->update(['status' => 'Kadaluarsa']);
            }

            // 5. Respon sukses ke Midtrans
            return response()->json(['status' => 'success', 'message' => 'Webhook diproses.'], 200);

        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 500);
        }
    }
}
