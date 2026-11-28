<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Subscription;
use App\Support\Midtrans;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Midtrans\Notification;

class MidtransController extends Controller
{
    public function callback(Request $request): JsonResponse
    {
        if (! Midtrans::hasValidSignature($request->all())) {
            abort(403, 'Invalid signature');
        }

        Midtrans::configure();

        // Notification mengambil ulang status transaksi langsung dari API Midtrans.
        $notification = new Notification();

        $status = $notification->transaction_status;
        $type = $notification->payment_type;
        $fraud = $notification->fraud_status ?? null;

        $subscription = Subscription::findOrFail($notification->order_id);

        if ((int) round((float) $notification->gross_amount) !== (int) $subscription->payment_total) {
            abort(422, 'Amount mismatch');
        }

        $subscription->payment_status = match ($status) {
            'capture' => ($type === 'credit_card' && $fraud === 'challenge') ? 'PENDING' : 'SUCCESS',
            'settlement' => 'SUCCESS',
            'pending' => 'PENDING',
            'deny', 'expire', 'cancel' => 'CANCELLED',
            default => $subscription->payment_status,
        };
        $subscription->save();

        $message = match (true) {
            $status === 'capture' && $fraud === 'challenge' => 'Midtrans Payment Challenge',
            in_array($status, ['capture', 'settlement'], true) => 'Midtrans Notification Success',
            default => 'Midtrans Payment not Settlement',
        };

        return response()->json(['meta' => ['code' => 200, 'message' => $message]]);
    }
}
