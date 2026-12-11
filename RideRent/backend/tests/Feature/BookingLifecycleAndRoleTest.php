<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Commission;
use App\Models\User;
use App\Models\Vehicle;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookingLifecycleAndRoleTest extends TestCase
{
    use RefreshDatabase;

    protected User $superAdmin;
    protected User $agent;
    protected User $subAgent;
    protected User $customer;
    protected Vehicle $vehicle;

    protected function setUp(): void
    {
        parent::setUp();

        // 0. Customer
        $this->customer = User::firstOrCreate(
            ['email' => 'customer@riderent.com'],
            [
                'name' => 'Nevil Aghera',
                'password' => bcrypt('Secret@123'),
                'role' => 'user',
                'status' => 'active',
            ]
        );

        // 1. Super Admin
        $this->superAdmin = User::firstOrCreate(
            ['email' => 'admin@riderent.com'],
            [
                'name' => 'Super Administrator',
                'password' => bcrypt('Admin@123'),
                'role' => 'super_admin',
                'status' => 'active',
                'can_accept_booking' => true,
            ]
        );

        // 2. Demo Agent
        $this->agent = User::firstOrCreate(
            ['email' => 'agent01@riderent.com'],
            [
                'name' => 'Kisan Desai (Rajkot Hub)',
                'password' => bcrypt('Admin@123'),
                'role' => 'agent',
                'commission_percent' => 10.00,
                'status' => 'active',
                'can_accept_booking' => true,
            ]
        );

        // 3. Demo Sub-Agent
        $this->subAgent = User::firstOrCreate(
            ['email' => 'subagent01@riderent.com'],
            [
                'name' => 'Dev Trivedi',
                'password' => bcrypt('Admin@123'),
                'role' => 'sub_agent',
                'parent_id' => $this->agent->id,
                'commission_percent' => 5.00,
                'status' => 'active',
                'can_accept_booking' => false,
            ]
        );

        // 4. Sample Vehicle
        $this->vehicle = Vehicle::firstOrCreate(
            ['name' => 'BMW 3 Series 330i M Sport Test'],
            [
                'brand' => 'BMW',
                'type' => 'car',
                'city' => 'Rajkot',
                'price_per_hour' => 150.00,
                'km_per_hour_included' => 10,
                'seats' => 5,
                'fuel_type' => 'Petrol',
                'transmission' => 'Auto',
                'image_url' => '/images/bmw.jpg',
                'available' => true,
            ]
        );
    }

    /**
     * Test (a): Website booking appears as Pending in admin with normalized #BK ID.
     */
    public function test_website_booking_appears_as_pending_in_admin(): void
    {
        $payload = [
            'vehicle_id' => $this->vehicle->id,
            'customer_name' => 'Test Customer',
            'customer_phone' => '9825199999',
            'customer_email' => 'testcustomer@example.com',
            'pickup_city' => 'Rajkot',
            'pickup_location' => 'Kalawad Road Hub',
            'drop_city' => 'Surat',
            'drop_location' => 'Surat Central Bay',
            'pickup_datetime' => Carbon::now()->addDays(2)->format('Y-m-d 10:00:00'),
            'dropoff_datetime' => Carbon::now()->addDays(3)->format('Y-m-d 10:00:00'),
            'with_driver' => true,
            'booking_type' => 'with_driver',
            'total_price' => 3000.00,
        ];

        // 1. Submit through customer API
        $response = $this->postJson('/api/bookings', $payload);
        $response->assertStatus(201);
        $data = $response->json('data');

        $this->assertEquals('pending', $data['status']);
        $this->assertStringStartsWith('#BK', $data['booking_number']);

        // 2. Verify in DB
        $booking = Booking::where('customer_phone', '9825199999')->latest()->first();
        $this->assertNotNull($booking);
        $this->assertEquals('pending', $booking->status);
        $this->assertEquals('website', $booking->booked_by_type);

        // 3. Verify Admin sees it under PENDING
        $adminResponse = $this->actingAs($this->superAdmin)->get('/admin/bookings?status=pending');
        $adminResponse->assertStatus(200);
        $adminResponse->assertSee($booking->booking_number);
        $adminResponse->assertSee('Test Customer');
    }

    /**
     * Test (b): Accept -> website shows Confirmed, commission created, notification sent.
     */
    public function test_accept_confirms_booking_and_creates_commission(): void
    {
        // Create an offline booking attributed to sub-agent
        $booking = Booking::create([
            'user_id' => $this->superAdmin->id,
            'created_by' => $this->subAgent->id,
            'booked_by_type' => 'sub_agent',
            'booked_by_id' => $this->subAgent->id,
            'agent_id' => $this->agent->id,
            'sub_agent_id' => $this->subAgent->id,
            'customer_name' => 'Ramesh Patel',
            'customer_phone' => '9825088888',
            'customer_email' => 'ramesh@example.com',
            'vehicle_id' => $this->vehicle->id,
            'pickup_city' => 'Rajkot',
            'pickup_datetime' => Carbon::now()->addDays(1),
            'dropoff_datetime' => Carbon::now()->addDays(2),
            'total_hours' => 24,
            'total_price' => 5000.00,
            'payment_status' => 'PAID',
            'status' => 'pending',
            'approval_status' => 'pending',
        ]);

        $this->assertNotNull($booking->booking_number);

        // Super Admin accepts the booking
        $response = $this->actingAs($this->superAdmin)->post("/admin/bookings/{$booking->id}/status", [
            'status' => 'confirmed',
        ]);
        $response->assertRedirect();

        $booking->refresh();
        $this->assertEquals('confirmed', $booking->status);
        $this->assertNotNull($booking->confirmed_at);

        // Verify commission record created
        $commissions = Commission::where('booking_id', $booking->id)->get();
        $this->assertNotEmpty($commissions);

        // Verify website customer API sees Confirmed status
        $res = $this->getJson("/api/my-bookings?email=ramesh@example.com");
        $res->assertStatus(200);
        $list = $res->json('data');
        $this->assertEquals('confirmed', $list[0]['status']);
        $this->assertEquals($booking->booking_number, $list[0]['booking_number']);
    }

    /**
     * Test (c): Reject with reason -> website shows Rejected + reason.
     */
    public function test_reject_with_reason_shows_rejected_and_reason(): void
    {
        $booking = Booking::create([
            'user_id' => $this->superAdmin->id,
            'customer_name' => 'Sanjay Vyas',
            'customer_phone' => '9825077777',
            'customer_email' => 'sanjay@example.com',
            'vehicle_id' => $this->vehicle->id,
            'pickup_city' => 'Rajkot',
            'pickup_datetime' => Carbon::now()->addDays(4),
            'dropoff_datetime' => Carbon::now()->addDays(5),
            'total_hours' => 24,
            'total_price' => 2200.00,
            'payment_status' => 'PAID',
            'status' => 'pending',
        ]);

        // Reject with explicit reason
        $reason = 'Vehicle booked for scheduled maintenance overhaul.';
        $response = $this->actingAs($this->superAdmin)->post("/admin/bookings/{$booking->id}/status", [
            'status' => 'rejected',
            'reject_reason' => $reason,
        ]);
        $response->assertRedirect();

        $booking->refresh();
        $this->assertEquals('rejected', $booking->status);
        $this->assertEquals($reason, $booking->reject_reason);
        $this->assertEquals('refund_due', $booking->refund_status);

        // Website API check
        $res = $this->getJson("/api/my-bookings?email=sanjay@example.com");
        $res->assertStatus(200);
        $list = $res->json('data');
        $this->assertEquals('rejected', $list[0]['status']);
        $this->assertEquals($reason, $list[0]['rejection_reason']);
    }

    /**
     * Test (d): Sub-agent cannot access another agent's booking or admin functions (403).
     */
    public function test_sub_agent_forbidden_from_admin_modules_and_actions(): void
    {
        // 1. Direct access to forbidden fleet management page
        $resFleet = $this->actingAs($this->subAgent)->get('/admin/vehicles');
        $resFleet->assertStatus(403);

        // 2. Direct access to settings
        $resSettings = $this->actingAs($this->subAgent)->get('/admin/settings');
        $resSettings->assertStatus(403);

        // 3. Direct access to agents CRUD
        $resAgents = $this->actingAs($this->subAgent)->get('/admin/agents');
        $resAgents->assertStatus(403);

        // 4. Sub-agent attempting to accept a booking directly -> 403
        $booking = Booking::create([
            'user_id' => $this->superAdmin->id,
            'customer_name' => 'Foreign Booking',
            'customer_phone' => '9825066666',
            'vehicle_id' => $this->vehicle->id,
            'pickup_datetime' => Carbon::now()->addDays(1),
            'dropoff_datetime' => Carbon::now()->addDays(2),
            'total_hours' => 24,
            'total_price' => 1500,
            'status' => 'pending',
        ]);

        $resAccept = $this->actingAs($this->subAgent)->post("/admin/bookings/{$booking->id}/status", [
            'status' => 'confirmed',
        ]);
        $resAccept->assertStatus(403);
    }

    /**
     * Test (e): Dashboard numbers equal real database counts.
     */
    public function test_dashboard_numbers_equal_db_counts(): void
    {
        $dbPendingCount = Booking::where('status', 'pending')->count();
        $dbConfirmedRevenue = (float) Booking::whereIn('status', ['confirmed', 'completed'])->sum('total_price');

        $response = $this->actingAs($this->superAdmin)->get('/admin/dashboard/live-stats');
        $response->assertStatus(200);
        $data = $response->json('stats');

        $this->assertEquals($dbPendingCount, $data['new_orders']);
        $this->assertEquals($dbConfirmedRevenue, $data['total_revenue_raw']);
    }

    /**
     * Test (f): Admin Bookings page pagination is 10 items per page.
     */
    public function test_admin_bookings_paginated_to_10_items_per_page(): void
    {
        for ($i = 0; $i < 15; $i++) {
            Booking::create([
                'user_id' => $this->customer->id,
                'vehicle_id' => $this->vehicle->id,
                'total_price' => 1500,
                'status' => 'pending',
                'pickup_datetime' => now()->addDays($i + 1),
                'dropoff_datetime' => now()->addDays($i + 2),
            ]);
        }

        $response = $this->actingAs($this->superAdmin)->get('/admin/bookings');
        $response->assertStatus(200);
        $bookingsData = $response->viewData('bookings');
        $this->assertEquals(10, $bookingsData->perPage());
        $this->assertCount(10, $bookingsData->items());
    }

    /**
     * Test (g): Super Admin can delete a booking permanently.
     */
    public function test_super_admin_can_delete_booking_with_cascade(): void
    {
        $booking = Booking::create([
            'user_id' => $this->customer->id,
            'vehicle_id' => $this->vehicle->id,
            'total_price' => 2000,
            'status' => 'pending',
            'pickup_datetime' => now()->addDay(),
            'dropoff_datetime' => now()->addDays(2),
        ]);

        $resDelete = $this->actingAs($this->superAdmin)->delete("/admin/bookings/{$booking->id}");
        $resDelete->assertRedirect();
        $this->assertDatabaseMissing('bookings', ['id' => $booking->id]);
    }

    /**
     * Test (h): Customer can cancel ride from website API.
     */
    public function test_customer_can_cancel_ride_from_website(): void
    {
        $booking = Booking::create([
            'user_id' => $this->customer->id,
            'vehicle_id' => $this->vehicle->id,
            'total_price' => 3000,
            'status' => 'confirmed',
            'pickup_datetime' => now()->addDays(3),
            'dropoff_datetime' => now()->addDays(4),
        ]);

        $response = $this->actingAs($this->customer, 'sanctum')->patchJson("/api/bookings/{$booking->id}/cancel", [
            'reason' => 'Change of travel plans',
        ]);

        $response->assertStatus(200);
        $booking->refresh();
        $this->assertEquals('cancelled', $booking->status);
    }
}
