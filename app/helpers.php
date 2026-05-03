<?php

use App\Support\CurrencyFormatter;
use Illuminate\Support\Facades\Storage;

if (! function_exists('format_currency')) {
    function format_currency(string|int|float|null $amount, string $currencyCode = 'IDR'): string
    {
        if ($amount === null || $amount === '') {
            return '—';
        }

        return app(CurrencyFormatter::class)->formatMoney((string) $amount, $currencyCode);
    }
}

if (! function_exists('format_decimal_display')) {
    function format_decimal_display(string|int|float|null $amount, int $decimals = 2): string
    {
        if ($amount === null || $amount === '') {
            return '—';
        }

        return app(CurrencyFormatter::class)->formatDecimal((string) $amount, $decimals);
    }
}

if (! function_exists('public_storage_url')) {
    /**
     * URL for a file on the public disk. During web requests, use a path relative to the
     * current host (and base path) so it works even when APP_URL does not match the browser.
     */
    function public_storage_url(?string $relativePath): ?string
    {
        if ($relativePath === null || trim($relativePath) === '') {
            return null;
        }

        $path = ltrim(str_replace('\\', '/', $relativePath), '/');

        try {
            $request = request();
            if ($request && $request->hasHeader('Host')) {
                return rtrim($request->getBasePath(), '/').'/storage/'.$path;
            }
        } catch (\Throwable) {
        }

        return Storage::disk('public')->url($path);
    }
}
