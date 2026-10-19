<?php

namespace App\Services;

/** Certificate verification shared by the web and API gateway requests. */
final class GatewayTls
{
    public static function configure(\CurlHandle $handle): void
    {
        curl_setopt_array($handle, [
            CURLOPT_SSL_VERIFYPEER => true,
            CURLOPT_SSL_VERIFYHOST => 2,
        ]);
        // PHP's OpenSSL build does not automatically use Windows' trusted roots.
        // Keep the configured CA bundle too; native roots supplement it.
        if (PHP_OS_FAMILY === 'Windows' && defined('CURLSSLOPT_NATIVE_CA')) {
            curl_setopt($handle, CURLOPT_SSL_OPTIONS, CURLSSLOPT_NATIVE_CA);
        }
    }
}
