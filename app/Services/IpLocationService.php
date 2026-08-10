<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class IpLocationService
{
    public function getLocation(?string $ip): ?array
    {
        if (!$ip) {
            return null;
        }

        /*
        |--------------------------------------------------------------------------
        | Ignore Local / Private IP
        |--------------------------------------------------------------------------
        */

        if (
            $ip === '127.0.0.1' ||
            $ip === '::1' ||
            filter_var(
                $ip,
                FILTER_VALIDATE_IP,
                FILTER_FLAG_NO_PRIV_RANGE |
                FILTER_FLAG_NO_RES_RANGE
            ) === false
        ) {
            return null;
        }

        /*
        |--------------------------------------------------------------------------
        | Cache location for 24 hours
        |--------------------------------------------------------------------------
        */

        $cacheKey = 'ipinfo_location_' . md5($ip);

        return Cache::remember(
            $cacheKey,
            now()->addHours(24),
            function () use ($ip) {

                try {

                    $baseUrl = rtrim(
                        config('services.ipinfo.url'),
                        '/'
                    );

                    $token = config(
                        'services.ipinfo.token'
                    );

                    if (!$token) {

                        Log::warning(
                            'IPinfo token is missing.'
                        );

                        return null;
                    }

                    /*
                    |--------------------------------------------------------------------------
                    | IPinfo API
                    |--------------------------------------------------------------------------
                    */

                    $response = Http::timeout(5)
                        ->acceptJson()
                        ->get(
                            $baseUrl . '/' . $ip . '/json',
                            [
                                'token' => $token,
                            ]
                        );

                    /*
                    |--------------------------------------------------------------------------
                    | API failed
                    |--------------------------------------------------------------------------
                    */

                    if (!$response->successful()) {

                        Log::warning(
                            'IPinfo API request failed',
                            [
                                'ip' => $ip,
                                'status' =>
                                    $response->status(),
                                'response' =>
                                    $response->body(),
                            ]
                        );

                        return null;
                    }

                    $result = $response->json();

                    /*
                    |--------------------------------------------------------------------------
                    | Parse Location
                    |--------------------------------------------------------------------------
                    */

                    $latitude = null;
                    $longitude = null;

                    if (
                        !empty($result['loc'])
                    ) {

                        $coordinates =
                            explode(
                                ',',
                                $result['loc']
                            );

                        if (
                            count($coordinates) === 2
                        ) {

                            $latitude =
                                is_numeric(
                                    $coordinates[0]
                                )
                                    ? (float) $coordinates[0]
                                    : null;

                            $longitude =
                                is_numeric(
                                    $coordinates[1]
                                )
                                    ? (float) $coordinates[1]
                                    : null;
                        }
                    }

                    return [

                        'country' =>
                            $this->getCountryName(
                                $result['country'] ?? null
                            ),

                        'country_code' =>
                            $result['country']
                            ?? null,

                        'state' =>
                            $result['region']
                            ?? null,

                        'city' =>
                            $result['city']
                            ?? null,

                        'latitude' =>
                            $latitude,

                        'longitude' =>
                            $longitude,
                    ];

                } catch (\Throwable $e) {

                    Log::error(
                        'IPinfo location lookup failed',
                        [
                            'ip' => $ip,
                            'error' =>
                                $e->getMessage(),
                        ]
                    );

                    return null;
                }
            }
        );
    }

    private function getCountryName(?string $countryCode): ?string
    {
        $countries = [

            'IN' => 'India',
            'US' => 'United States',
            'GB' => 'United Kingdom',
            'CA' => 'Canada',
            'AU' => 'Australia',
            'DE' => 'Germany',
            'FR' => 'France',
            'SG' => 'Singapore',
            'AE' => 'United Arab Emirates',
            'BD' => 'Bangladesh',
            'NP' => 'Nepal',
            'LK' => 'Sri Lanka',

        ];

        return $countries[$countryCode]
            ?? $countryCode;
    }
}