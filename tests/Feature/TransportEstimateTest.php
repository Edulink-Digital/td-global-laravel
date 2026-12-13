<?php

namespace Tests\Feature;

use App\Models\ContentOverride;
use App\Support\Content;
use App\Support\Transport;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TransportEstimateTest extends TestCase
{
    use RefreshDatabase;

    protected function tearDown(): void
    {
        Content::flush();
        parent::tearDown();
    }

    private function rates(array $load = []): void
    {
        ContentOverride::updateOrCreate(['name' => 'transport'], ['data' => ['loads' => [
            $load + ['key' => 'truck', 'name' => 'Truck', 'base' => 1000, 'hillRate' => 8, 'plainRate' => 5, 'maxKg' => 10000],
        ]]]);
        Content::flush();
    }

    public function test_every_place_reaches_every_other_place(): void
    {
        $routes = Transport::routes();
        foreach (content('transport.places') as $from) {
            foreach (content('transport.places') as $to) {
                if ($from !== $to) {
                    $this->assertArrayHasKey("{$from}|{$to}", $routes);
                }
            }
        }
    }

    public function test_distances_take_the_shortest_road(): void
    {
        $routes = Transport::routes();
        $this->assertSame([246, 0], $routes['Thimphu|Gelephu']);
        $this->assertSame([0, 204], $routes['Gelephu|Phuentsholing']);
        $this->assertSame([0, 344], $routes['Siliguri|Gelephu']);
        $this->assertArrayNotHasKey('Gelephu|Siliguri', $routes);
    }

    public function test_estimate_is_a_range_around_the_formula(): void
    {
        $this->rates();
        // Thimphu to Gelephu: 1000 + 5 t x 246 km x 8 = 10,840, then 15% either side, to the nearest 100.
        $this->assertSame(['low' => 9200, 'high' => 12500, 'hill' => 246, 'plain' => 0], Transport::estimate('truck', 'Thimphu', 'Gelephu', 5000));
        // Indian road uses the plain rate: 1000 + 5 x 344 x 5 = 9,600.
        $this->assertSame(['low' => 8200, 'high' => 11000, 'hill' => 0, 'plain' => 344], Transport::estimate('truck', 'Siliguri', 'Gelephu', 5000));
    }

    public function test_no_figure_without_rates_or_outside_the_limits(): void
    {
        $this->assertNull(Transport::estimate('truck', 'Thimphu', 'Gelephu', 5000), 'rates ship blank');
        $this->rates(['hillRate' => '']);
        $this->assertNull(Transport::estimate('truck', 'Thimphu', 'Gelephu', 5000));
        $this->assertNotNull(Transport::estimate('truck', 'Siliguri', 'Gelephu', 5000), 'the hill rate is not needed on a plain road');
        $this->rates();
        $this->assertNull(Transport::estimate('truck', 'Thimphu', 'Gelephu', 10001));
        $this->assertNull(Transport::estimate('truck', 'Thimphu', 'Gelephu', 0));
        $this->assertNull(Transport::estimate('truck', 'Thimphu', 'Thimphu', 500));
        $this->assertNull(Transport::estimate('boat', 'Thimphu', 'Gelephu', 500));
    }

    public function test_calculator_page_offers_the_places_and_routes(): void
    {
        $this->get('/calculator')->assertOk()
            ->assertSee('data-transport', false)
            ->assertSee('Trashi Yangtse')
            ->assertSee('Siliguri');
    }

    public function test_quote_link_carries_only_a_known_route(): void
    {
        $this->get('/quote?from=Siliguri&to=Gelephu&load=truck&kg=5000')->assertOk()->assertSee('Transport: Siliguri to Gelephu, Truck, 5000 kg');
        $this->get('/quote?from=Mars&to=Gelephu&load=truck&kg=5000')->assertOk()->assertDontSee('Mars');
        $this->get('/quote?from[]=x&to=Gelephu&load=truck&kg=5')->assertOk();
    }
}
