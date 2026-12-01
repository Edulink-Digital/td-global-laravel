<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class TurnstileTest extends TestCase
{
    use RefreshDatabase;

    private array $form = ['name' => 'Tashi', 'email' => 'tashi@example.com', 'message' => 'Hello there'];

    public function test_with_no_keys_the_forms_work_as_before_and_no_widget_is_drawn(): void
    {
        $this->get('/contact')->assertOk()->assertDontSee('data-turnstile', false);
        Http::fake();
        $this->post('/contact', $this->form)->assertRedirect();
        Http::assertNothingSent();
    }

    public function test_with_keys_the_widget_is_drawn_and_a_missing_token_is_refused(): void
    {
        config(['td.turnstile.site_key' => 'site', 'td.turnstile.secret_key' => 'secret']);
        $this->get('/contact')->assertSee('data-turnstile', false)->assertSee('challenges.cloudflare.com/turnstile', false);
        $this->get('/quote')->assertSee('data-turnstile', false);
        $this->withHeader('X-Enhance', '1')->post('/contact', $this->form)->assertSee('could not confirm you are not a robot');
    }

    public function test_cloudflare_is_asked_to_confirm_the_token(): void
    {
        config(['td.turnstile.site_key' => 'site', 'td.turnstile.secret_key' => 'secret']);
        Http::fake(['challenges.cloudflare.com/*' => Http::sequence()->push(['success' => false], 200)->push(['success' => true], 200)]);
        $this->withHeader('X-Enhance', '1')->post('/contact', $this->form + ['cf-turnstile-response' => 'bad'])->assertSee('could not confirm you are not a robot');
        Http::assertSent(fn ($r) => $r['secret'] === 'secret' && $r['response'] === 'bad');

        $this->withHeader('X-Enhance', '1')->post('/contact', $this->form + ['cf-turnstile-response' => 'good'])->assertDontSee('could not confirm you are not a robot');
    }
}
