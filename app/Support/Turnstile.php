<?php

namespace App\Support;

use Illuminate\Support\Facades\Log;

/**
 * Cloudflare Turnstile on the contact and quote forms. The widget and the server check go together: both are on only
 * when BOTH keys are set. A site key without its secret used to draw the widget while the server skipped siteverify,
 * so forms looked protected but were not (Cloudflare: "Siteverify isn't being called for this widget").
 */
class Turnstile
{
    public static function enabled(): bool
    {
        $site = (string) config('td.turnstile.site_key');
        $secret = (string) config('td.turnstile.secret_key');
        if ($site !== '' && $secret !== '') {
            return true;
        }
        if ($site !== '' || $secret !== '') {
            Log::error('[turnstile] only one of TURNSTILE_SITE_KEY / TURNSTILE_SECRET_KEY is set; the bot check is OFF until both are in .env');
        }

        return false;
    }
}
