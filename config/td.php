<?php

return [
    /* Send the Strict-Transport-Security header (only once the real domain serves HTTPS; browsers then refuse plain HTTP for a year). */
    'hsts' => (bool) env('TD_HSTS', false),

    /*
     * Telegram bot (optional: without it the system sends email only). Create the bot with @BotFather and set these in .env.
     */
    'telegram' => [
        'bot_token' => env('TELEGRAM_BOT_TOKEN', ''),
        'bot_username' => ltrim((string) env('TELEGRAM_BOT_USERNAME', ''), '@'),
        'webhook_secret' => env('TELEGRAM_WEBHOOK_SECRET', ''),
        // Chat (usually a group) where staff alerts go, e.g. -1001234567890. Find it by sending /chatid to the bot there.
        'staff_chat_id' => env('TELEGRAM_STAFF_CHAT_ID', ''),
        'api_base' => env('TELEGRAM_API_BASE', 'https://api.telegram.org'),
        'link_ttl_hours' => 48,
    ],

    /*
     * Cloudflare Turnstile (bot check on the contact and quote forms). Create a widget in the Cloudflare dashboard
     * (Turnstile -> Add widget) for the site's domain and paste both keys in .env. With no keys the check is off.
     */
    // Read here, not with env() in code: once the deploy runs config:cache, env() outside config files returns null.
    'form_webhook_url' => env('FORM_WEBHOOK_URL', ''),
    'site_url' => env('SITE_URL', ''),
    'google_site_verification' => env('GOOGLE_SITE_VERIFICATION', ''),
    'bing_site_verification' => env('BING_SITE_VERIFICATION', ''),

    'turnstile' => [
        'site_key' => env('TURNSTILE_SITE_KEY', ''),
        'secret_key' => env('TURNSTILE_SECRET_KEY', ''),
        'verify_url' => 'https://challenges.cloudflare.com/turnstile/v0/siteverify',
    ],

    // Public lookups and reminders are rate limited per visitor (see App\Http\Controllers\TrackController).
    'limits' => [
        'track' => ['max' => 30, 'seconds' => 600],
        'forms' => ['max' => 5, 'seconds' => 600],
        'remind_visitor' => ['max' => 5, 'seconds' => 3600],
        'remind_contact' => ['max' => 3, 'seconds' => 3600],
    ],
];
