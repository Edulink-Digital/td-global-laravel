<?php

namespace Tests\Feature;

use Tests\TestCase;

class ViewCacheTest extends TestCase
{
    /** The deploy runs view:cache, which compiles every view (theme folders included) without any theme switched on. */
    public function test_every_view_compiles_for_the_deploy(): void
    {
        try {
            $this->artisan('view:cache')->assertSuccessful();
        } finally {
            $this->artisan('view:clear');
        }
    }
}
