<?php

namespace Tests\Feature;

use App\Support\Seo;
use Tests\TestCase;

class HomeTitleLengthTest extends TestCase
{
    public function test_home_title_is_short_enough_for_search_results(): void
    {
        $this->assertSame('Clearing Agent in Gelephu Mindfulness City | TD Global', Seo::defaultTitle());
        $this->assertLessThanOrEqual(60, mb_strlen(Seo::defaultTitle()));
    }

    public function test_default_description_is_short_enough_for_search_results(): void
    {
        $this->assertLessThanOrEqual(160, mb_strlen((string) site('description')));
    }

    public function test_home_page_uses_the_short_title(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('<title>Clearing Agent in Gelephu Mindfulness City | TD Global</title>', false);
    }
}
