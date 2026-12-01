<?php

namespace Tests\Feature;

use App\Http\Middleware\CloudflareClientIp;
use Illuminate\Http\Request;
use Tests\TestCase;

class CloudflareClientIpTest extends TestCase
{
    private function ipAfter(string $peer, ?string $header): string
    {
        $request = Request::create('/', 'GET', [], [], [], ['REMOTE_ADDR' => $peer]);
        if ($header) {
            $request->headers->set('CF-Connecting-IP', $header);
        }
        (new CloudflareClientIp)->handle($request, fn ($r) => response('ok'));

        return $request->ip();
    }

    public function test_the_real_address_is_used_when_the_connection_comes_from_cloudflare(): void
    {
        $this->assertSame('203.0.113.9', $this->ipAfter('172.67.1.1', '203.0.113.9'));
        $this->assertSame('203.0.113.9', $this->ipAfter('2606:4700::1', '203.0.113.9'));
    }

    public function test_the_header_is_ignored_on_a_direct_connection(): void
    {
        $this->assertSame('198.51.100.7', $this->ipAfter('198.51.100.7', '203.0.113.9'));
    }

    public function test_a_junk_header_is_ignored(): void
    {
        $this->assertSame('172.67.1.1', $this->ipAfter('172.67.1.1', 'not-an-ip'));
    }
}
