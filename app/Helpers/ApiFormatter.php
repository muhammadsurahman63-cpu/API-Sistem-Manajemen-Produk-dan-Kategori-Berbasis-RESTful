<?php

namespace App\Helpers;

class ApiFormatter
{
    protected static $response = [
        'code'      => null,
        'message'   => null,
        'data'      => [],
    ];

    /**
     * Filter data sensitif untuk keperluan logging.
     * (Tidak digunakan untuk API response)
     */
    public static function filterSensitiveData(array $data = []): array
    {
        // Data sensitif untuk logging
        $sensitiveFields = [
            'password',
            'password_confirmation',
            'api_key',
            'secret',
            // 'token' sengaja TIDAK dicantumkan agar token tampil di response
        ];

        foreach ($sensitiveFields as $field) {
            if (array_key_exists($field, $data)) {
                $data[$field] = '[FILTERED]';
            }
        }

        return $data;
    }

    /**
     * Format JSON untuk API response
     * (Tidak difilter agar token tidak ikut ter-FILTER)
     */
    public static function createJson($code, $message, $data = [])
    {
        self::$response['code']    = $code;
        self::$response['message'] = $message;
        self::$response['data']    = $data; // <-- Tidak difilter

        return response()->json(self::$response, self::$response['code']);
    }
}
