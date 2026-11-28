<?php

namespace App\Support;

use Midtrans\Config;

final class Midtrans
{
    public static function configure(): void
    {
        Config::$serverKey = (string) config('services.midtrans.serverKey');
        Config::$isProduction = (bool) config('services.midtrans.isProduction');
        Config::$isSanitized = (bool) config('services.midtrans.isSanitized');
        Config::$is3ds = (bool) config('services.midtrans.is3ds');
    }

    /**
     * Verify the notification signature: sha512(order_id + status_code + gross_amount + server_key).
     */
    public static function hasValidSignature(array $payload): bool
    {
        $expected = hash('sha512',
            ($payload['order_id'] ?? '').
            ($payload['status_code'] ?? '').
            ($payload['gross_amount'] ?? '').
            config('services.midtrans.serverKey')
        );

        return is_string($payload['signature_key'] ?? null)
            && hash_equals($expected, $payload['signature_key']);
    }
}
