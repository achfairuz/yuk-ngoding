<?php

namespace App\Support;

class WhatsApp
{
    /**
     * Nomor WhatsApp utama dari config (hanya digit).
     */
    public static function number(): string
    {
        return preg_replace('/\D+/', '', (string) config('yukngoding.whatsapp'));
    }

    /**
     * Buat link wa.me ke nomor utama, opsional dengan pesan awal.
     */
    public static function url(?string $message = null): string
    {
        $url = 'https://wa.me/'.static::number();

        if ($message !== null && $message !== '') {
            $url .= '?text='.rawurlencode($message);
        }

        return $url;
    }
}
