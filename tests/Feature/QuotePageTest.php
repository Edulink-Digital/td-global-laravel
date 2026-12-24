<?php

namespace Tests\Feature;

use App\Mail\PlainMessage;
use App\Models\ContentOverride;
use App\Support\Content;
use App\Support\Theme;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/** Get Quote replaced the cost calculator, and container prices are for staff only. */
class QuotePageTest extends TestCase
{
    use RefreshDatabase;

    protected function tearDown(): void
    {
        Content::flush();
        parent::tearDown();
    }

    /** Fails if any container price or the detention fee is anywhere in the page, in any of the ways it could be written. */
    private function assertNoPrices(string $html, string $where): void
    {
        $prices = [(int) content('containers.detentionPerNight')];
        foreach (content('containers.sizes') as $size) {
            array_push($prices, ...array_map('intval', array_column($size['bands'], 'price')));
        }
        foreach ($prices as $price) {
            $indian = $price >= 100000 ? intdiv($price, 100000).','.substr((string) $price, -5, 2).','.substr((string) $price, -3) : number_format($price);
            foreach (['Nu. '.number_format($price), $indian, '"price":'.$price, 'Nu. '.$price] as $written) {
                $this->assertStringNotContainsString($written, $html, "{$written} on {$where}");
            }
        }
        $this->assertStringNotContainsString('priceRange', $html, $where);
        $this->assertStringNotContainsString('detentionPerNight', $html, $where);
    }

    public function test_no_public_page_shows_a_container_price_or_links_to_the_calculator(): void
    {
        $urls = ['/', '/services', '/pricing', '/quote', '/quote?container=20', '/clearing-agent-gelephu', '/about', '/contact', '/blog', '/search?q=price', '/sitemap.xml'];
        foreach (Content::services() as $s) {
            $urls[] = '/services/'.$s['slug'];
        }
        foreach (Content::articles() as $a) {
            $urls[] = '/blog/'.$a['slug'];
        }
        foreach (['haul', 'classic'] as $theme) {
            foreach ($urls as $url) {
                $html = $this->withUnencryptedCookie(Theme::COOKIE, $theme)->get($url)->assertOk()->getContent();
                $this->assertNoPrices($html, "{$theme} {$url}");
                $this->assertStringNotContainsString('/calculator', $html, "{$theme} {$url}");
                $this->assertStringNotContainsString('Cost calculator', $html, "{$theme} {$url}");
            }
        }
    }

    public function test_the_old_calculator_address_leads_to_get_quote(): void
    {
        $this->get('/calculator')->assertStatus(301)->assertRedirect('/quote');
        $this->get('/')->assertSee('Get Quote');
    }

    public function test_links_fill_in_the_form(): void
    {
        $this->get('/quote?container=40')->assertOk()->assertSee('<option value="40 ft container" selected', false);
        $this->get('/quote?container=99')->assertOk()->assertDontSee('ft container" selected', false);
        $this->get('/quote?container[]=20')->assertOk();
        $this->get('/quote?from=Siliguri&to=Gelephu&load=truck&kg=5000')->assertOk()
            ->assertSee('value="Siliguri"', false)->assertSee('value="Gelephu"', false)->assertSee('value="5"', false);
    }

    public function test_the_new_fields_reach_the_company_and_survive_a_mistake(): void
    {
        config(['mail.default' => 'smtp', 'td.form_webhook_url' => null]);
        Mail::fake();
        $form = ['name' => 'Tashi', 'email' => 'tashi@example.com', 'phone' => '+975 17000000', 'direction' => 'import', 'mode' => 'road',
            'origin' => 'Kolkata port', 'destination' => 'Gelephu', 'container' => '20 ft container', 'weight' => '18', 'goods' => 'Tiles'];

        $this->post('/quote', ['goods' => ''] + $form, ['X-Enhance' => '1'])
            ->assertSee('value="Kolkata port"', false)->assertSee('<option value="20 ft container" selected', false);
        Mail::assertNothingSent();

        $this->post('/quote', $form, ['X-Enhance' => '1']);
        Mail::assertSent(PlainMessage::class, function (PlainMessage $m) {
            $body = $m->render();

            return str_contains($body, 'phone: +975 17000000') && str_contains($body, 'origin: Kolkata port') && str_contains($body, 'destination: Gelephu')
                && str_contains($body, 'container: 20 ft container') && str_contains($body, 'weight: 18');
        });
    }

    public function test_sea_freight_can_be_chosen(): void
    {
        config(['mail.default' => 'smtp', 'td.form_webhook_url' => null]);
        Mail::fake();
        $this->get('/quote')->assertSee('<option value="sea"', false)->assertSee('Sea freight');
        $this->post('/quote', ['name' => 'Tashi', 'email' => 'tashi@example.com', 'direction' => 'import', 'mode' => 'sea', 'goods' => 'Tiles'], ['X-Enhance' => '1']);
        Mail::assertSent(PlainMessage::class, fn (PlainMessage $m) => str_contains($m->render(), 'mode: sea'));
    }

    public function test_badges_do_not_promise_insurance_or_round_the_clock_support(): void
    {
        ContentOverride::create(['name' => 'site', 'data' => ['trustBadges' => [['label' => 'Cargo insurance', 'icon' => 'shield'], ['label' => 'Support 24/7', 'icon' => 'headset'], ['label' => 'My badge', 'icon' => 'award']]]]);
        (require database_path('migrations/2026_12_24_000002_correct_saved_trust_badges.php'))->up();
        Content::flush();
        $this->assertSame(['Documents checked early', 'Phone & WhatsApp support', 'My badge'], array_column(content('site.trustBadges'), 'label'));

        ContentOverride::query()->delete();
        Content::flush();
        $this->get('/about')->assertOk()->assertSee('Documents checked early')->assertDontSee('Cargo insurance')->assertDontSee('24/7');
    }

    public function test_saved_admin_edits_lose_the_prices_but_keep_everything_else(): void
    {
        Storage::fake('local');
        $save = fn (string $name, array $data) => ContentOverride::updateOrCreate(['name' => $name], ['data' => $data]);
        $save('site', ['primaryNav' => [['label' => 'Pricing', 'href' => '/pricing'], ['label' => 'Cost calculator', 'href' => '/calculator'], ['label' => 'Our news', 'href' => '/blog']], 'site' => ['tagline' => 'My tagline']]);
        $save('home', ['slides' => [['eyebrow' => 'Mine', 'title' => 'My slide', 'body' => 'x', 'cta' => ['label' => 'Go', 'href' => '/services'], 'photos' => ['heroRoad']], ['eyebrow' => 'Clear pricing', 'title' => 'Old', 'body' => 'x', 'cta' => ['label' => 'Calculate', 'href' => '/calculator'], 'photos' => ['heroAir']]], 'sections' => ['pricing' => ['title' => 'Rates'], 'about' => ['title' => 'My about']]]);
        $save('pages', ['pricing' => ['metaDescription' => 'From {price}'], 'about' => ['title' => 'My page']]);
        $save('containers', ['sizes' => content('containers.sizes'), 'included' => ['Port and customs handling at Kolkata', 'My line'], 'terms' => ['Vehicle detention is charged at Nu. 5,000 per night.', 'My term']]);
        $save('faq', [['question' => 'How much?', 'answer' => 'From Nu. 1,54,000.'], ['question' => 'Mine', 'answer' => 'My answer']]);

        (require database_path('migrations/2026_12_24_000001_hide_container_prices_in_saved_content.php'))->up();
        Content::flush();

        $this->assertSame([['label' => 'What’s included', 'href' => '/pricing'], ['label' => 'Get Quote', 'href' => '/quote'], ['label' => 'Our news', 'href' => '/blog']], content('site.primaryNav'));
        $this->assertSame('My tagline', site('tagline'));
        $this->assertSame(['My slide', 'One clear price for your container'], array_column(content('home.slides'), 'title'));
        $this->assertSame(['heroAir'], content('home.slides.1.photos'));
        $this->assertSame('My about', content('home.sections.about.title'));
        $this->assertSame('My page', page_text('about.title'));
        $this->assertStringNotContainsString('{price}', page_text('pricing.metaDescription'));
        $this->assertSame(['Vehicle detention is charged per night if the vehicle is held.', 'My term'], content('containers.terms'));
        $this->assertSame(['Port and customs handling', 'My line'], content('containers.included'));
        $this->assertSame(154000, content('containers.sizes.0.bands.0.price'), 'staff keep the rates');
        $this->assertSame('My answer', content('faq')[1]['answer']);
        foreach (['/', '/pricing', '/clearing-agent-gelephu'] as $url) {
            $this->assertNoPrices($this->get($url)->assertOk()->getContent(), $url);
        }
        Storage::disk('local')->assertExists('content-before-get-quote.json');
    }
}
