<?php

namespace Tests\Feature;

use App\Filament\Pages\FaqPage;
use App\Filament\Pages\PageText;
use App\Filament\Pages\ServicesPage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

/** Services, FAQ answers and the clearing agent introduction use the rich editor; what it saves is shown, cleaned. */
class RichTextPagesTest extends TestCase
{
    use RefreshDatabase;

    private const RICH = '<h2>Our yard</h2><p>See <a href="/track">tracking</a>.</p><img src="/media/uploads/yard.jpg" alt="Yard"><script>alert(1)</script>';

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs(User::create(['name' => 'A', 'username' => 'adm', 'email' => 'a@example.com', 'password' => 'a-long-password-1', 'role' => 'admin', 'active' => true, 'must_change_password' => false]));
    }

    private function assertRich(string $html): void
    {
        foreach (['<h2>Our yard</h2>', 'href="/track"', 'src="/media/uploads/yard.jpg"'] as $bit) {
            $this->assertStringContainsString($bit, $html);
        }
        $this->assertStringNotContainsString('<script>alert(1)', $html);
    }

    public function test_a_service_page_shows_rich_text(): void
    {
        $page = Livewire::test(ServicesPage::class);
        $d = $page->get('data');
        $k = array_key_first($d['services']['list']);
        $slug = $d['services']['list'][$k]['slug'];
        $this->assertStringContainsString('We prepare and lodge your import declaration', json_encode($d['services']['list'][$k]['content']), 'old paragraphs open in the editor');
        $d['services']['list'][$k]['content'] = self::RICH;
        $page->set('data', $d)->call('save')->assertHasNoFormErrors();
        $this->assertRich($this->get("/services/{$slug}")->assertOk()->getContent());
    }

    public function test_a_faq_answer_shows_rich_text(): void
    {
        $page = Livewire::test(FaqPage::class);
        $d = $page->get('data');
        $d['faq']['list'][array_key_first($d['faq']['list'])]['answer'] = self::RICH;
        $page->set('data', $d)->call('save')->assertHasNoFormErrors();
        $html = $this->get('/clearing-agent-gelephu')->assertOk()->getContent();
        $this->assertRich($html);
        $this->assertStringContainsString('"text":"Our yard See tracking."', $html, 'Google gets the answer as plain text');
    }

    public function test_the_clearing_agent_introduction_shows_rich_text_with_tokens(): void
    {
        $page = Livewire::test(PageText::class);
        $d = $page->get('data');
        $this->assertStringContainsString('{area}', json_encode($d['pages']['agent']['introText']), 'old paragraphs open in the editor');
        $d['pages']['agent']['introText'] = self::RICH.'<p>Based in {area}.</p>';
        $page->set('data', $d)->call('save')->assertHasNoFormErrors();
        $html = $this->get('/clearing-agent-gelephu')->assertOk()->getContent();
        $this->assertRich($html);
        $this->assertStringContainsString('Based in '.e(site('seo.area')).'.', $html);
    }
}
