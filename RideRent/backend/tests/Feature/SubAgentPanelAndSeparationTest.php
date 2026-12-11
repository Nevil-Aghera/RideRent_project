<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\BookingStatusHistory;
use App\Models\User;
use App\Models\Vehicle;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SubAgentPanelAndSeparationTest extends TestCase
{
    use RefreshDatabase;

    protected User $superAdmin;
    protected User $subAgentAhmedabad;
    protected User $subAgentSurat;
    protected Vehicle $vehicleAhmedabad;
    protected Vehicle $vehicleSurat;

    protected function setUp(): void
    {
        parent::setUp();

        // 1. Super Admin
        $this->superAdmin = User::create([
            'name' => 'Super Administrator',
            'email' => 'admin@riderent.com',
            'password' => bcrypt('Admin@123'),
            'role' => 'super_admin',
            'status' => 'active',
        ]);

        // 2. Sub-Agent Ahmedabad
        $this->subAgentAhmedabad = User::create([
            'name' => 'Ahmedabad SubAgent',
            'email' => 'subagent.amd@riderent.com',
            'password' => bcrypt('Admin@123'),
            'role' => 'sub_agent',
            'city' => 'Ahmedabad',
            'commission_percent' => 5.00,
            'status' => 'active',
        ]);

        // 3. Sub-Agent Surat
        $this->subAgentSurat = User::create([
            'name' => 'Surat SubAgent',
            'email' => 'subagent.surat@riderent.com',
            'password' => bcrypt('Admin@123'),
            'role' => 'sub_agent',
            'city' => 'Surat',
            'commission_percent' => 5.00,
            'status' => 'active',
        ]);

        // 4. Vehicles
        $this->vehicleAhmedabad = Vehicle::create([
            'name' => 'Toyota Corolla Ahmedabad',
            'brand' => 'Toyota',
            'type' => 'car',
            'city' => 'Ahmedabad',
            'daily_price' => 2600.00,
            'price_per_hour' => 150.00,
            'km_per_hour_included' => 10,
            'seats' => 5,
            'fuel_type' => 'Petrol',
            'transmission' => 'Manual',
            'image_url' => '/images/corolla.png',
            'available' => true,
            'status' => 'active',
        ]);

        $this->vehicleSurat = Vehicle::create([
            'name' => 'Hyundai Creta Surat',
            'brand' => 'Hyundai',
            'type' => 'car',
            'city' => 'Surat',
            'daily_price' => 3200.00,
            'price_per_hour' => 200.00,
            'km_per_hour_included' => 10,
            'seats' => 5,
            'fuel_type' => 'Petrol',
            'transmission' => 'Manual',
            'image_url' => '/images/creta.png',
            'available' => true,
            'status' => 'active',
        ]);
    }

    /**
     * Test /agent/login loads with Sub-Agent branding.
     */
    public function test_agent_login_page_renders_successfully(): void
    {
        $response = $this->get('/agent/login');
        $response->assertStatus(200);
        $response->assertSee('Sub-Agent');
        $response->assertSee('RideRent');
    }

    /**
     * Test /agent/login/ renders without 404.
     */
    public function test_agent_login_with_trailing_slash_works(): void
    {
        $response = $this->get('/agent/login/');
        $response->assertOk();
        $response->assertSee('Sub-Agent');
    }

    /**
     * Test Guest redirected to /agent/login when accessing /agent/dashboard.
     */
    public function test_guest_redirected_to_agent_login(): void
    {
        $response = $this->get('/agent/dashboard');
        $response->assertRedirect('/agent/login');
    }

    /**
     * Test Super Admin cannot open /agent pages and is redirected to /agent/login.
     */
    public function test_super_admin_redirected_from_agent_pages(): void
    {
        $response = $this->actingAs($this->superAdmin)->get('/agent/dashboard');
        $response->assertRedirect(route('agent.login'));
    }

    /**
     * Test Sub-Agent cannot open /admin pages and receives 403 Forbidden.
     */
    public function test_sub_agent_redirected_from_admin_pages(): void
    {
        $response = $this->actingAs($this->subAgentAhmedabad)->get('/admin/bookings');
        $response->assertStatus(403);
    }

    /**
     * Test Sub-Agent can log in via /agent/login.
     */
    public function test_sub_agent_can_login_via_agent_portal(): void
    {
        $response = $this->post('/agent/login', [
            'login' => 'subagent.amd@riderent.com',
            'password' => 'Admin@123',
        ]);

        $response->assertRedirect(route('agent.dashboard'));
        $this->assertAuthenticatedAs($this->subAgentAhmedabad);
    }

    /**
     * Test Sub-Agent sees only their city data on dashboard.
     */
    public function test_sub_agent_sees_only_city_data(): void
    {
        // Booking 1 for Ahmedabad
        $bookingAmd = Booking::create([
            'customer_name' => 'Rahul Sharma',
            'customer_phone' => '9825011111',
            'pickup_city' => 'Ahmedabad',
            'vehicle_id' => $this->vehicleAhmedabad->id,
            'total_price' => 2600.00,
            'status' => 'pending',
            'pickup_datetime' => Carbon::now()->addDay(),
            'dropoff_datetime' => Carbon::now()->addDays(2),
        ]);

        // Booking 2 for Surat
        $bookingSurat = Booking::create([
            'customer_name' => 'Priya Mehta',
            'customer_phone' => '9825022222',
            'pickup_city' => 'Surat',
            'vehicle_id' => $this->vehicleSurat->id,
            'total_price' => 3200.00,
            'status' => 'pending',
            'pickup_datetime' => Carbon::now()->addDay(),
            'dropoff_datetime' => Carbon::now()->addDays(2),
        ]);

        $response = $this->actingAs($this->subAgentAhmedabad)->get('/agent/dashboard');
        $response->assertStatus(200);
        $response->assertSee('Ahmedabad');
        $response->assertSee('Rahul Sharma');
        // Must NOT see Surat booking on Ahmedabad dashboard
        $response->assertDontSee('Priya Mehta');
    }

    /**
     * Test Sub-Agent can approve pending booking and status updates to confirmed.
     */
    public function test_sub_agent_can_approve_city_booking(): void
    {
        $booking = Booking::create([
            'customer_name' => 'Rahul Sharma',
            'customer_phone' => '9825011111',
            'pickup_city' => 'Ahmedabad',
            'vehicle_id' => $this->vehicleAhmedabad->id,
            'total_price' => 2600.00,
            'status' => 'pending',
            'pickup_datetime' => Carbon::now()->addDay(),
            'dropoff_datetime' => Carbon::now()->addDays(2),
        ]);

        $response = $this->actingAs($this->subAgentAhmedabad)->post(route('agent.bookings.approve', $booking->id));
        $response->assertRedirect();

        $booking->refresh();
        $this->assertEquals('confirmed', $booking->status);
        $this->assertNotNull($booking->confirmed_at);

        // Verify Status History logged
        $history = BookingStatusHistory::where('booking_id', $booking->id)->first();
        $this->assertNotNull($history);
        $this->assertEquals('confirmed', $history->to_status);
        $this->assertEquals('sub_agent', $history->changed_by_role);
    }

    /**
     * Test Sub-Agent can reject pending booking with reason.
     */
    public function test_sub_agent_can_reject_city_booking(): void
    {
        $booking = Booking::create([
            'customer_name' => 'Rahul Sharma',
            'customer_phone' => '9825011111',
            'pickup_city' => 'Ahmedabad',
            'vehicle_id' => $this->vehicleAhmedabad->id,
            'total_price' => 2600.00,
            'status' => 'pending',
            'pickup_datetime' => Carbon::now()->addDay(),
            'dropoff_datetime' => Carbon::now()->addDays(2),
        ]);

        $response = $this->actingAs($this->subAgentAhmedabad)->post(route('agent.bookings.reject', $booking->id), [
            'reject_reason' => 'Vehicle in maintenance',
        ]);
        $response->assertRedirect();

        $booking->refresh();
        $this->assertEquals('rejected', $booking->status);
        $this->assertEquals('Vehicle in maintenance', $booking->reject_reason);

        // Verify Status History logged
        $history = BookingStatusHistory::where('booking_id', $booking->id)->first();
        $this->assertNotNull($history);
        $this->assertEquals('rejected', $history->to_status);
    }
}
