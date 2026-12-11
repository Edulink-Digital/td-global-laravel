<?php

namespace App\Http\Middleware;

use App\Support\Theme;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Cookie;
use Symfony\Component\HttpFoundation\Response;

/** Chooses the public-site theme (App\Support\Theme). Global, so not-found pages are themed too; staff and admin never are. */
class ApplyTheme
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->is('staff', 'staff/*', 'admin', 'admin/*', 'livewire/*', 'api/*', 'up')) {
            return $next($request);
        }
        $remember = Theme::resolve($request);
        $response = $next($request);
        if ($remember !== null) {
            $response->headers->setCookie($remember === ''
                ? Cookie::create(Theme::COOKIE)->withExpires(1)
                : Cookie::create(Theme::COOKIE, $remember, now()->addDays(30))->withSameSite('lax'));
        }

        return $response;
    }
}
