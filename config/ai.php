<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Pengaturan AI Generator Soal CBT (Fallback .env)
    |--------------------------------------------------------------------------
    |
    | Pengaturan utama dikelola terpusat oleh Admin melalui menu
    | Portal Admin -> Pengaturan Sistem -> Pengaturan AI (CBT).
    | Nilai di bawah berfungsi sebagai default / fallback apabila
    | pengaturan database belum diisi.
    |
    */

    'enabled' => filter_var(env('AI_ENABLED', false), FILTER_VALIDATE_BOOL),

    // Pilihan provider: gemini | openai | openai_compatible
    'provider' => env('AI_PROVIDER', 'gemini'),

    // Contoh model: gemini-2.5-flash | gemini-2.5-pro | gpt-4o-mini | llama-3.3-70b-versatile
    'model' => env('AI_MODEL', 'gemini-2.5-flash'),

    'api_key' => env('AI_API_KEY'),

    // Diisi khusus untuk provider openai_compatible (mis. Groq / OpenRouter / DeepSeek)
    'base_url' => env('AI_BASE_URL'),

    // Batas maksimal generate sukses per guru per hari (WIB)
    'daily_quota_per_teacher' => (int) env('AI_DAILY_QUOTA_PER_TEACHER', 15),

    // Batas maksimal jumlah soal yang dapat di-generate dalam 1 permintaan
    'max_questions_per_request' => (int) env('AI_MAX_QUESTIONS_PER_REQUEST', 40),

    // Timeout per panggilan API (detik)
    'timeout_seconds' => (int) env('AI_TIMEOUT_SECONDS', 90),

    // Verifikasi sertifikat SSL saat memanggil API penyedia AI
    'verify_ssl' => filter_var(env('AI_VERIFY_SSL', true), FILTER_VALIDATE_BOOL),

    // Ukuran batch otomatis agar permintaan soal banyak tidak terpotong batas token
    'batch_size' => (int) env('AI_BATCH_SIZE', 15),
];
