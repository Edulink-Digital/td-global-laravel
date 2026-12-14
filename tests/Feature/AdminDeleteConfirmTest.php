<?php

namespace Tests\Feature;

use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\TextInput;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** Deleting an item in the website admin (an article, a service, a FAQ, a menu link...) always asks first. */
class AdminDeleteConfirmTest extends TestCase
{
    use RefreshDatabase;

    public function test_every_admin_list_asks_before_deleting_an_item(): void
    {
        foreach ([Repeater::make('articles.list'), Repeater::make('paragraphs')->simple(TextInput::make('text'))] as $repeater) {
            $action = $repeater->getDeleteAction();
            $this->assertTrue($action->isConfirmationRequired(), $repeater->getName().' deletes without asking');
            $this->assertSame('Yes, delete', $action->getModalSubmitActionLabel());
        }
    }

    public function test_the_articles_page_still_opens_for_an_admin(): void
    {
        $admin = \App\Models\User::create(['name' => 'A', 'username' => 'adm', 'email' => 'adm@example.com', 'password' => 'a-long-password-1', 'role' => 'admin', 'active' => true, 'must_change_password' => false]);
        $this->actingAs($admin)->get('/admin/articles')->assertOk()->assertSee('Write a new article');
    }

    public function test_cancel_throws_away_unsaved_edits_and_new_items(): void
    {
        $admin = \App\Models\User::create(['name' => 'B', 'username' => 'adm2', 'email' => 'adm2@example.com', 'password' => 'a-long-password-1', 'role' => 'admin', 'active' => true, 'must_change_password' => false]);
        $this->actingAs($admin);
        $page = \Livewire\Livewire::test(\App\Filament\Pages\ArticlesPage::class);
        $original = $page->get('data');
        $data = $original;
        $first = array_key_first($data['articles']['list']);
        $data['articles']['list'][$first]['title'] = 'Typed by mistake';
        $data['articles']['list'][] = ['title' => 'Half-written new article'];
        $page->set('data', $data)->call('cancelChanges');
        $this->assertSame(array_column($original['articles']['list'], 'title'), array_column($page->get('data')['articles']['list'], 'title'));
        $this->assertSame(0, \App\Models\ContentOverride::count(), 'cancel saves nothing');
    }

    public function test_only_youtube_and_vimeo_links_become_videos(): void
    {
        $embed = fn (string $u) => \App\Filament\Support\VideoBlock::embedUrl($u);
        $this->assertSame('https://www.youtube-nocookie.com/embed/dQw4w9WgXcQ', $embed('https://www.youtube.com/watch?v=dQw4w9WgXcQ'));
        $this->assertSame('https://www.youtube-nocookie.com/embed/dQw4w9WgXcQ', $embed('https://youtu.be/dQw4w9WgXcQ?t=5'));
        $this->assertSame('https://player.vimeo.com/video/76979871', $embed('https://vimeo.com/76979871'));
        foreach (['https://evil.example/watch?v=dQw4w9WgXcQ', 'javascript:alert(1)', 'https://youtube.com.evil.example/watch?v=dQw4w9WgXcQ', ''] as $bad) {
            $this->assertNull($embed($bad), $bad);
        }
    }
}
