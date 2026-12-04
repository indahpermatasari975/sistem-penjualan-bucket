<?php

$serverKey = trim((string) env('MIDTRANS_SERVER_KEY', 'SB-Mid-server-XXXXX'), " \t\n\r\0\x0B\"'");
$clientKey = trim((string) env('MIDTRANS_CLIENT_KEY', 'SB-Mid-client-XXXXX'), " \t\n\r\0\x0B\"'");
$isProduction = filter_var(env('MIDTRANS_IS_PRODUCTION', false), FILTER_VALIDATE_BOOLEAN);

// Otomatis sesuaikan mode Sandbox/Production berdasarkan awalan Server Key agar tidak error 401 Unauthorized
if (str_starts_with($serverKey, 'SB-')) {
    $isProduction = false;
} elseif (str_starts_with($serverKey, 'Mid-server-')) {
    $isProduction = true;
}

return [
    // Server Key dari Dashboard Midtrans
    'server_key' => $serverKey,

    // Client Key dari Dashboard Midtrans
    'client_key' => $clientKey,

    // Mode Sandbox (false) atau Production (true)
    'is_production' => $isProduction,

    // Keamanan
    'is_sanitized' => filter_var(env('MIDTRANS_IS_SANITIZED', true), FILTER_VALIDATE_BOOLEAN),
    'is_3ds' => filter_var(env('MIDTRANS_IS_3DS', true), FILTER_VALIDATE_BOOLEAN),
];
