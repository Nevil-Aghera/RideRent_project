<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class RolePermissionTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test: Sub-Agent cannot view another agent's booking (Strict 403 Forbidden).
     */
    public function test_sub_agent_cannot_view_another_agents_booking(): void
    {
        // 1. Create Agent A and Sub-Agent A
        $agentA = User::factory()->create([
            'role' => 'agent',
            'status' => 'active',
        ]);

        $subAgentA = User::factory()->create([
            'role' => 'sub_agent',
            'parent_id' => $agentA->id,
            'status' => 'active',
        ]);

        // 2. Create Agent B and Sub-Agent B
        $agentB = User::factory()->create([
            'role' => 'agent',
            'status' => 'active',
        ]);

        // 3. Create a booking belonging to Agent B
        $bookingB = Booking::create([
            'customer_name' => 'John Doe',
            'customer_phone' => '9825012345',
            'pickup_city' => 'Ahmedabad',
            'pickup_location' => 'Airport Hub',
            'pickup_datetime' => now()->addDay(),
            'dropoff_datetime' => now()->addDays(2),
            'total_price' => 2500,
            'status' => 'pending',
            'agent_id' => $agentB->id,
        ]);

        // 4. Authenticate as Sub-Agent A and try to access Booking B
        Sanctum::actingAs($subAgentA);

        $response = $this->getJson("/api/admin/bookings/{$bookingB->id}");

        $response->assertStatus(403);
        $response->assertJson([
            'message' => 'Unauthorized. You can only view your own bookings.',
        ]);
    }

    /**
     * Test: Sub-Agent CAN view own booking.
     */
    public function test_sub_agent_can_view_own_booking(): void
    {
        $agentA = User::factory()->create([
            'role' => 'agent',
            'status' => 'active',
        ]);

        $subAgentA = User::factory()->create([
            'role' => 'sub_agent',
            'parent_id' => $agentA->id,
            'status' => 'active',
        ]);

        $bookingA = Booking::create([
            'customer_name' => 'Alice Smith',
            'customer_phone' => '9825012345',
            'pickup_city' => 'Rajkot',
            'pickup_location' => 'Kalawad Road',
            'pickup_datetime' => now()->addDay(),
            'dropoff_datetime' => now()->addDays(2),
            'total_price' => 3000,
            'status' => 'pending',
            'agent_id' => $agentA->id,
            'sub_agent_id' => $subAgentA->id,
        ]);

        Sanctum::actingAs($subAgentA);

        $response = $this->getJson("/api/admin/bookings/{$bookingA->id}");

        $response->assertStatus(200);
        $response->assertJsonPath('data.id', $bookingA->id);
    }

    /**
     * Test: Agent without can_accept_booking permission cannot update status.
     */
    public function test_agent_without_permission_cannot_accept_booking(): void
    {
        $agent = User::factory()->create([
            'role' => 'agent',
            'status' => 'active',
            'can_accept_booking' => false,
        ]);

        $booking = Booking::create([
            'customer_name' => 'Bob Builder',
            'customer_phone' => '9825012345',
            'pickup_city' => 'Ahmedabad',
            'pickup_location' => 'SG Highway',
            'pickup_datetime' => now()->addDay(),
            'dropoff_datetime' => now()->addDays(2),
            'total_price' => 1500,
            'status' => 'pending',
            'agent_id' => $agent->id,
        ]);

        Sanctum::actingAs($agent);

        $response = $this->patchJson("/api/admin/bookings/{$booking->id}/status", [
            'status' => 'confirmed',
        ]);

        $response->assertStatus(403);
    }
}
