<?php

if (!function_exists('base_public_url')) {

    function base_public_url($path = '')
    {
        return url('/public') . '/' . ltrim($path, '/');
    }

}

if (!function_exists('setting')) {
    function setting(string $key, mixed $default = null): mixed
    {
        return \App\Models\Setting::where('key', $key)->value('value') ?? $default;
    }
}

if (!function_exists('money')) {
    function money(float $amount): string
    {
        return setting('currency_symbol', '₹') . number_format($amount, 2);
    }
}

// if (!function_exists('storage_url')) {
//     function storage_url(?string $path, string $default = ''): string
//     {
//         if (!$path) {
//             return $default;
//         }

//         if (app()->environment('local')) {
//             return asset('public/storage/' . ltrim($path, '/'));
//         }

//         return Storage::disk('public')->url($path);
//     }
// }

if (!function_exists('storage_url')) {
    function storage_url(?string $path, string $default = ''): string
    {
        if (empty($path)) {
            return $default;
        }

        // Handle full URLs
        if (filter_var($path, FILTER_VALIDATE_URL)) {
            $path = parse_url($path, PHP_URL_PATH) ?? $path;
        }

        // Remove existing prefixes
        $path = preg_replace('#^/?public/storage/#', '', $path);
        $path = preg_replace('#^/?storage/#', '', $path);
        $path = preg_replace('#^/?public/#', '', $path);

        return url('/public/storage/' . ltrim($path, '/'));
    }
}


