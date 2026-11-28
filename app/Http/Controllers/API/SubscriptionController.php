<?php

namespace App\Http\Controllers\API;

use App\Helpers\ResponseFormatter;
use App\Http\Controllers\Controller;
use App\Models\Subscription;
use App\Support\Midtrans;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Midtrans\Snap;
use Throwable;

class SubscriptionController extends Controller
{
    public function checkout(Request $request): JsonResponse
    {
        $user = $request->user();

        // Harga & status ditentukan server, tidak pernah dari input client.
        $subscription = Subscription::create([
            'users_id' => $user->id,
            'start_date' => now(),
            'end_date' => now()->addMonth(),
            'payment_total' => (int) config('services.midtrans.subscriptionPrice'),
            'payment_status' => 'PENDING',
        ]);

        Midtrans::configure();

        try {
            $subscription->payment_url = Snap::createTransaction([
                'transaction_details' => [
                    'order_id' => (string) $subscription->id,
                    'gross_amount' => (int) $subscription->payment_total,
                ],
                'customer_details' => [
                    'first_name' => $user->name,
                    'email' => $user->email,
                ],
                'enabled_payments' => ['gopay', 'bank_transfer'],
            ])->redirect_url;
            $subscription->save();

            return ResponseFormatter::success($subscription, 'Transaksi berhasil');
        } catch (Throwable $e) {
            Log::error('Midtrans checkout failed', ['subscription' => $subscription->id, 'error' => $e->getMessage()]);
            $subscription->update(['payment_status' => 'FAILED']);

            return ResponseFormatter::error(null, 'Transaksi Gagal', 502);
        }
    }
}
