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
        $serverKey = (string) config('services.midtrans.serverKey');

        // Without a server key anyone could compute the signature, so fail closed.
        if ($serverKey === '') {
            return false;
        }

        $expected = hash('sha512',
            ((string) ($payload['order_id'] ?? '')).
            ((string) ($payload['status_code'] ?? '')).
            ((string) ($payload['gross_amount'] ?? '')).
            $serverKey
        );

        return is_string($payload['signature_key'] ?? null)
            && hash_equals($expected, $payload['signature_key']);
    }
}
