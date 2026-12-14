<?php

namespace Tests\Feature;

use App\Models\Client;
use App\Models\NotificationLog;
use App\Models\Shipment;
use App\Models\ShipmentEvent;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Support\MakesStaff;
use Tests\TestCase;

/** Super admins can delete a shipment, and remove a client once they have no shipments. Each asks for confirmation first. */
class DeleteRecordsTest extends TestCase
{
    use MakesStaff, RefreshDatabase;

    public function test_a_super_admin_deletes_a_shipment_with_its_history_and_the_tracking_number_stops_working(): void
    {
        $s = $this->shipment();
        ShipmentEvent::create(['shipment_id' => $s->id, 'status' => $s->status ?? 'received', 'track' => 'customs']);
        $number = $s->tracking_number;

        $this->actingAs($this->admin());
        $this->get("/staff/shipments/{$number}")->assertOk()
            ->assertSee('data-confirm="Delete shipment '.$number, false)->assertSee('Delete shipment');

        $this->delete("/staff/shipments/{$number}")->assertRedirect('/staff');
        $this->get('/staff')->assertSee("Shipment {$number} is deleted.");
        $this->assertDatabaseMissing('shipments', ['id' => $s->id]);
        $this->assertSame(0, ShipmentEvent::where('shipment_id', $s->id)->count());
        $this->get("/staff/shipments/{$number}")->assertNotFound();
        $this->delete("/staff/shipments/{$number}")->assertNotFound();
    }

    public function test_staff_see_no_delete_buttons_and_cannot_delete(): void
    {
        $s = $this->shipment();
        $this->actingAs($this->staff());
        $this->get("/staff/shipments/{$s->tracking_number}")->assertOk()->assertDontSee('Delete shipment');
        $this->get("/staff/clients/{$s->client_id}?tab=details")->assertOk()->assertDontSee('Remove this client');

        $this->delete("/staff/shipments/{$s->tracking_number}")->assertRedirect('/staff');
        $this->delete("/staff/clients/{$s->client_id}")->assertRedirect('/staff');
        $this->assertDatabaseHas('shipments', ['id' => $s->id]);
        $this->assertDatabaseHas('clients', ['id' => $s->client_id]);
    }

    public function test_a_client_with_shipments_cannot_be_removed_until_they_are_deleted(): void
    {
        $client = $this->client(['full_name' => 'Karma Wangmo']);
        $a = $this->shipment($client);
        $b = $this->shipment($client);
        $this->actingAs($this->admin());

        $this->get("/staff/clients/{$client->id}?tab=details")->assertOk()
            ->assertSee('Karma Wangmo has 2 shipments')->assertDontSee('Remove client</button>', false);
        $this->delete("/staff/clients/{$client->id}")->assertRedirect("/staff/clients/{$client->id}?tab=details");
        $this->get("/staff/clients/{$client->id}?tab=details")->assertSee('still has 2 shipments');
        $this->assertDatabaseHas('clients', ['id' => $client->id]);

        $this->delete("/staff/shipments/{$a->tracking_number}");
        $this->delete("/staff/shipments/{$b->tracking_number}");
        $this->get("/staff/clients/{$client->id}?tab=details")
            ->assertSee('data-confirm="Remove Karma Wangmo for good?', false)->assertSee('Remove client</button>', false);
        $log = NotificationLog::create(['client_id' => $client->id, 'audience' => 'client', 'channel' => 'email', 'kind' => 'test', 'status' => 'sent']);

        $this->delete("/staff/clients/{$client->id}")->assertRedirect('/staff/clients');
        $this->get('/staff/clients')->assertSee('Karma Wangmo is removed from your clients.');
        $this->assertNull(Client::find($client->id));
        $this->assertSame(0, Shipment::count());
        $this->assertNull($log->fresh()->client_id, 'past message log rows are kept without the client');
    }
}
