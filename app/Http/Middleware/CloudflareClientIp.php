<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\IpUtils;
use Symfony\Component\HttpFoundation\Response;

/**
 * When the site sits behind Cloudflare, every request reaches the server from a Cloudflare address, so the sign-in,
 * form and tracking rate limits would treat all visitors as one. The visitor's real address is in CF-Connecting-IP,
 * but anyone can send that header, so it is believed only when the connection itself comes from Cloudflare's published
 * ranges (https://www.cloudflare.com/ips/). Direct visits can never set their own address.
 */
class CloudflareClientIp
{
    public const RANGES = [
        '173.245.48.0/20', '103.21.244.0/22', '103.22.200.0/22', '103.31.4.0/22', '141.101.64.0/18', '108.162.192.0/18',
        '190.93.240.0/20', '188.114.96.0/20', '197.234.240.0/22', '198.41.128.0/17', '162.158.0.0/15', '104.16.0.0/13',
        '104.24.0.0/14', '172.64.0.0/13', '131.0.72.0/22',
        '2400:cb00::/32', '2606:4700::/32', '2803:f800::/32', '2405:b500::/32', '2405:8100::/32', '2a06:98c0::/29', '2c0f:f248::/32',
    ];

    public function handle(Request $request, Closure $next): Response
    {
        $client = $request->headers->get('CF-Connecting-IP');
        $peer = $request->server->get('REMOTE_ADDR');
        if (is_string($client) && is_string($peer) && filter_var($client, FILTER_VALIDATE_IP) && IpUtils::checkIp($peer, self::RANGES)) {
            $request->server->set('REMOTE_ADDR', $client);
        }

        return $next($request);
    }
}
