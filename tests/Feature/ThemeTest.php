<?php

namespace Tests\Feature;

use App\Models\ContentOverride;
use App\Support\Content;
use App\Support\Theme;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Support\MakesStaff;
use Tests\TestCase;

class ThemeTest extends TestCase
{
    use MakesStaff, RefreshDatabase;

    protected function tearDown(): void
    {
        Theme::use('classic');
        Content::flush();
        parent::tearDown();
    }

    public function test_theme_two_is_the_default(): void
    {
        $this->get('/')->assertOk()->assertSee('theme-haul')->assertSee('data-haul-slider', false);
        $this->get('/services')->assertOk()->assertSee('theme-haul');
    }

    public function test_the_original_theme_can_be_chosen_in_the_admin_panel(): void
    {
        ContentOverride::create(['name' => 'site', 'data' => ['site' => ['theme' => 'classic']]]);
        Content::flush();

        $this->get('/')->assertOk()->assertDontSee('theme-haul');
        $this->get('/services')->assertOk()->assertDontSee('theme-haul');
    }

    public function test_a_theme_can_be_previewed_and_the_preview_cleared(): void
    {
        $this->get('/?theme=classic')->assertOk()->assertDontSee('theme-haul')->assertCookie(Theme::COOKIE, 'classic', false);
        $this->withUnencryptedCookie(Theme::COOKIE, 'classic')->get('/pricing')->assertOk()->assertDontSee('theme-haul');
        $this->get('/?theme=live')->assertOk()->assertSee('theme-haul');
    }

    public function test_an_unknown_theme_in_a_preview_link_is_ignored(): void
    {
        $this->get('/?theme=nope')->assertOk()->assertSee('theme-haul');
    }

    public function test_tracking_results_show_in_theme_two(): void
    {
        $s = $this->shipment();
        $this->get('/track?n='.$s->tracking_number)
            ->assertOk()->assertSee('theme-haul')->assertSee($s->tracking_number)->assertSee('Declaration Submitted');
    }

    public function test_staff_area_keeps_its_own_look_whatever_the_theme(): void
    {
        $s = $this->shipment();

        $this->get('/staff/login')->assertOk()->assertDontSee('theme-haul');
        $this->actingAs($this->staff())->get('/staff')->assertOk()->assertDontSee('theme-haul');
        $this->actingAs($this->staff())->get('/staff/shipments/'.$s->tracking_number)->assertOk()->assertDontSee('theme-haul');
    }

    public function test_turnstile_is_on_the_theme_two_forms_when_keys_are_set(): void
    {
        // Cloudflare's published always-pass test keys.
        config(['td.turnstile.site_key' => '1x00000000000000000000AA', 'td.turnstile.secret_key' => '1x0000000000000000000000000000000AA']);

        foreach (['/', '/contact', '/quote'] as $url) {
            $this->get($url)->assertOk()->assertSee('theme-haul')
                ->assertSee('challenges.cloudflare.com/turnstile/v0/api.js', false)
                ->assertSee('data-turnstile', false)
                ->assertSee('1x00000000000000000000AA', false);
        }
    }
}
