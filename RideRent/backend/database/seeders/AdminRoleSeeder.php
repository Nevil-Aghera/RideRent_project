<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminRoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Super Admin
        $superAdmin = User::updateOrCreate(
            ['email' => 'admin@riderent.com'],
            [
                'name' => 'Super Administrator',
                'password' => Hash::make('Admin@123'),
                'role' => 'super_admin',
                'status' => 'active',
                'city' => 'Ahmedabad',
                'commission_percent' => 0.00,
                'can_accept_booking' => true,
                'can_create_booking' => true,
                'can_view_reports' => true,
                'is_blocked' => false,
            ]
        );

        // Also ensure user with email 'admin' works if user logs in with username
        User::where('email', 'admin')->delete();

        // 2. Demo Agent (Parent Agent)
        $agent = User::updateOrCreate(
            ['email' => 'agent01@riderent.com'],
            [
                'name' => 'Kisan Desai (Rajkot Hub)',
                'password' => Hash::make('Admin@123'),
                'role' => 'agent',
                'parent_id' => null,
                'phone' => '9825001122',
                'city' => 'Rajkot',
                'commission_percent' => 10.00,
                'status' => 'active',
                'can_accept_booking' => true,
                'can_create_booking' => true,
                'can_view_reports' => true,
                'is_blocked' => false,
            ]
        );

        // 3. Demo Sub-Agent (Assigned to Demo Agent)
        $subAgent = User::updateOrCreate(
            ['email' => 'subagent01@riderent.com'],
            [
                'name' => 'Dev Trivedi (Sub-Agent)',
                'password' => Hash::make('Admin@123'),
                'role' => 'sub_agent',
                'parent_id' => $agent->id,
                'phone' => '9825003344',
                'city' => 'Rajkot',
                'commission_percent' => 5.00, // Taken from agent share
                'status' => 'active',
                'can_accept_booking' => false,
                'can_create_booking' => true,
                'can_view_reports' => false,
                'is_blocked' => false,
            ]
        );

        $this->command->info("AdminRoleSeeder executed successfully:");
        $this->command->info("1. Super Admin: admin@riderent.com (Password: Admin@123)");
        $this->command->info("2. Demo Agent:  agent01@riderent.com (Password: Admin@123)");
        $this->command->info("3. Demo Sub-Agent: subagent01@riderent.com (Password: Admin@123)");
    }
}
