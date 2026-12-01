<?php

return [

    /*
    |--------------------------------------------------------------------------
    | WhatsApp
    |--------------------------------------------------------------------------
    |
    | Nomor WhatsApp utama (format internasional tanpa "+", mis. 62877...).
    | Semua link wa.me di aplikasi dibuat dari nilai ini lewat
    | App\Support\WhatsApp.
    |
    */

    'whatsapp' => env('WHATSAPP_NUMBER', '6287784213202'),

    /*
    |--------------------------------------------------------------------------
    | Admin Emails
    |--------------------------------------------------------------------------
    |
    | Email yang selalu dianggap admin, dipisah koma. User dengan kolom
    | is_admin = true juga dianggap admin.
    |
    */

    'admin_emails' => array_values(array_filter(array_map(
        fn (string $email): string => strtolower(trim($email)),
        explode(',', (string) env('ADMIN_EMAILS', 'yukngodinginaja@gmail.com')),
    ))),

];
