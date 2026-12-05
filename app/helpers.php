<?php

use App\Models\Setting;

if (! function_exists('setting')) {
    function setting(string $key, ?string $default = ''): string
    {
        return (string) (Setting::values()[$key] ?? $default);
    }
}

if (! function_exists('icon')) {
    function icon(string $name, string $class = 'h-5 w-5'): string
    {
        static $cache = [];
        $file = dirname(__DIR__).'/resources/icons/'.basename($name).'.svg';
        $svg = $cache[$name] ??= is_file($file) ? file_get_contents($file) : '';
        if ($svg === '') {
            return '';
        }
        // Drop the packaged class/size attributes so Tailwind controls the size.
        $svg = preg_replace('/\s(class|width|height)="[^"]*"/', '', $svg);
        $fill = str_starts_with($name, 'whatsapp') || str_starts_with($name, 'brand-') ? ' fill="currentColor"' : '';

        return preg_replace('/<svg/', '<svg class="'.$class.' shrink-0" aria-hidden="true"'.$fill, $svg, 1);
    }
}

if (! function_exists('media')) {
    function media(?string $path, string $fallback = 'images/placeholder.svg'): string
    {
        // Empty, or a local file that has gone missing, uses the fallback.
        if (! $path || (! str_starts_with($path, 'http') && ! is_file(public_path($path)))) {
            $path = $fallback;
        }

        return str_starts_with($path, 'http') ? $path : asset($path);
    }
}

if (! function_exists('money')) {
    function money(float|int|string|null $amount): string
    {
        if ($amount === null || $amount === '' || (float) $amount <= 0) {
            return 'Price on request';
        }

        return 'R '.number_format((float) $amount, 2, '.', ' ');
    }
}

if (! function_exists('whatsapp_url')) {
    function whatsapp_url(?string $message = null): string
    {
        $number = preg_replace('/\D/', '', setting('whatsapp_number'));

        return 'https://wa.me/'.$number.'?text='.rawurlencode($message ?: setting('whatsapp_message'));
    }
}
