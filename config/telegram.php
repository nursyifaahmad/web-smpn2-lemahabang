<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Pengaturan Bot Telegram Notifikasi Pengaduan & Maintenance (Fallback .env)
    |--------------------------------------------------------------------------
    |
    | Pengaturan utama dikelola dari Portal Admin -> Pengaturan Sistem ->
    | Pengaduan & Bot Telegram. Nilai di bawah dipakai sebagai fallback bila
    | pengaturan database belum diisi.
    |
    */

    'enabled' => filter_var(env('TELEGRAM_ENABLED', false), FILTER_VALIDATE_BOOL),
    'bot_token' => env('TELEGRAM_BOT_TOKEN'),
    'chat_id' => env('TELEGRAM_CHAT_ID'),
    'thread_id' => env('TELEGRAM_THREAD_ID'),
    'timeout_seconds' => (int) env('TELEGRAM_TIMEOUT_SECONDS', 15),
    'verify_ssl' => filter_var(env('TELEGRAM_VERIFY_SSL', true), FILTER_VALIDATE_BOOL),
];
