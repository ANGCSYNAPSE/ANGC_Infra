<?php

// Read-only HTTPS probe: no credentials, order creation, or payment capture.
require dirname(__DIR__) . '/app/Services/GatewayTls.php';
foreach ([false, true] as $useNativeTrust) {
    $handle = curl_init('https://api.razorpay.com/v1/orders');
    curl_setopt_array($handle, [CURLOPT_RETURNTRANSFER => true, CURLOPT_TIMEOUT => 20]);
    if ($useNativeTrust) App\Services\GatewayTls::configure($handle);
    curl_exec($handle);
    $result = ['configured_tls' => $useNativeTrust, 'http' => curl_getinfo($handle, CURLINFO_HTTP_CODE),
        'errno' => curl_errno($handle), 'error' => curl_error($handle)];
    echo json_encode($result) . PHP_EOL;
    if ($useNativeTrust && ($result['errno'] !== 0 || $result['http'] !== 401)) exit(1);
}
