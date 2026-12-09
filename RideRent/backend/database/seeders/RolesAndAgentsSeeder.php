<?php

namespace Database\Seeders;

use App\Models\Agent;
use App\Models\AgentPermission;
use App\Models\City;
use App\Models\Role;
use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class RolesAndAgentsSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Seed Roles
        $roles = [
            ['name' => 'super_admin', 'display_name' => 'Super Administrator', 'description' => 'Full access to all system modules, settings, and agent management'],
            ['name' => 'agent', 'display_name' => 'Sub-Agent / Hub Manager', 'description' => 'Restricted module access assigned by Super Admin'],
            ['name' => 'customer', 'display_name' => 'Customer / Renter', 'description' => 'Regular customer reserving vehicles and viewing bookings'],
        ];

        foreach ($roles as $r) {
            Role::updateOrCreate(['name' => $r['name']], $r);
        }

        // 2. Ensure Key Cities exist
        $ahmedabad = City::firstOrCreate(['name' => 'Ahmedabad'], ['state' => 'Gujarat', 'status' => 'active']);
        $gandhinagar = City::firstOrCreate(['name' => 'Gandhinagar'], ['state' => 'Gujarat', 'status' => 'active']);
        $surat = City::firstOrCreate(['name' => 'Surat'], ['state' => 'Gujarat', 'status' => 'active']);

        // Link existing vehicles to city_id
        Vehicle::where('city', 'like', '%ahmedabad%')->update(['city_id' => $ahmedabad->id]);
        Vehicle::where('city', 'like', '%gandhinagar%')->update(['city_id' => $gandhinagar->id]);
        Vehicle::where('city', 'like', '%surat%')->update(['city_id' => $surat->id]);

        // 3. Seed Super Admins
        $superAdmin1 = User::updateOrCreate(
            ['email' => 'superadmin@riderent.com'],
            [
                'name' => 'Chief Super Admin',
                'phone' => '9999900001',
                'password' => Hash::make('admin123'),
                'role' => 'super_admin',
                'status' => 'active',
                'is_blocked' => false,
            ]
        );

        // Also make existing admin@riderent.com a super_admin
        User::updateOrCreate(
            ['email' => 'admin@riderent.com'],
            [
                'name' => 'RideRent Super Admin',
                'phone' => '9876543210',
                'password' => Hash::make('admin123'),
                'role' => 'super_admin',
                'status' => 'active',
                'is_blocked' => false,
            ]
        );

        // 4. Seed Agent 1: Ahmedabad Agent
        $agentUser1 = User::updateOrCreate(
            ['email' => 'ahmedabad.agent@riderent.com'],
            [
                'name' => 'Rajesh Shah',
                'phone' => '9825011223',
                'password' => Hash::make('agent123'),
                'role' => 'agent',
                'city_id' => $ahmedabad->id,
                'status' => 'active',
                'is_blocked' => false,
            ]
        );

        $agent1 = Agent::updateOrCreate(
            ['user_id' => $agentUser1->id],
            [
                'agency_name' => 'Ahmedabad SG Highway Rentals',
                'city_id' => $ahmedabad->id,
                'phone' => '9825011223',
                'address' => 'SG Highway Hub, Bodakdev, Ahmedabad',
                'commission_rate' => 12.50,
                'status' => 'active',
                'created_by' => $superAdmin1->id,
            ]
        );

        // Permissions for Agent 1: Bookings, Rides, Customers
        $modules1 = [
            'dashboard' => ['view' => true, 'add' => false, 'edit' => false, 'delete' => false],
            'bookings'  => ['view' => true, 'add' => true, 'edit' => true, 'delete' => false],
            'rides'     => ['view' => true, 'add' => false, 'edit' => true, 'delete' => false],
            'customers' => ['view' => true, 'add' => false, 'edit' => false, 'delete' => false],
            'vehicles'  => ['view' => true, 'add' => false, 'edit' => false, 'delete' => false],
            'cities'    => ['view' => false, 'add' => false, 'edit' => false, 'delete' => false],
        ];

        foreach ($modules1 as $mod => $p) {
            AgentPermission::updateOrCreate(
                ['agent_id' => $agent1->id, 'module' => $mod],
                [
                    'can_view'   => $p['view'],
                    'can_add'    => $p['add'],
                    'can_edit'   => $p['edit'],
                    'can_delete' => $p['delete'],
                ]
            );
        }

        // 5. Seed Agent 2: Surat Agent
        $agentUser2 = User::updateOrCreate(
            ['email' => 'surat.agent@riderent.com'],
            [
                'name' => 'Kiran Patel',
                'phone' => '9898033445',
                'password' => Hash::make('agent123'),
                'role' => 'agent',
                'city_id' => $surat->id,
                'status' => 'active',
                'is_blocked' => false,
            ]
        );

        $agent2 = Agent::updateOrCreate(
            ['user_id' => $agentUser2->id],
            [
                'agency_name' => 'Surat Star Mobility',
                'city_id' => $surat->id,
                'phone' => '9898033445',
                'address' => 'Ring Road Terminal, Surat',
                'commission_rate' => 10.00,
                'status' => 'active',
                'created_by' => $superAdmin1->id,
            ]
        );

        // Permissions for Agent 2: Dashboard, Bookings, Vehicles
        $modules2 = [
            'dashboard' => ['view' => true, 'add' => false, 'edit' => false, 'delete' => false],
            'bookings'  => ['view' => true, 'add' => true, 'edit' => true, 'delete' => false],
            'rides'     => ['view' => false, 'add' => false, 'edit' => false, 'delete' => false],
            'customers' => ['view' => false, 'add' => false, 'edit' => false, 'delete' => false],
            'vehicles'  => ['view' => true, 'add' => true, 'edit' => true, 'delete' => false],
            'cities'    => ['view' => false, 'add' => false, 'edit' => false, 'delete' => false],
        ];

        foreach ($modules2 as $mod => $p) {
            AgentPermission::updateOrCreate(
                ['agent_id' => $agent2->id, 'module' => $mod],
                [
                    'can_view'   => $p['view'],
                    'can_add'    => $p['add'],
                    'can_edit'   => $p['edit'],
                    'can_delete' => $p['delete'],
                ]
            );
        }

        // 6. Seed Sample Customer
        User::updateOrCreate(
            ['email' => 'customer@riderent.com'],
            [
                'name' => 'Aditya Verma',
                'phone' => '9876500000',
                'password' => Hash::make('customer123'),
                'role' => 'customer',
                'status' => 'active',
                'is_blocked' => false,
            ]
        );

        // Also update existing user@riderent.com to customer role with known password
        User::updateOrCreate(
            ['email' => 'user@riderent.com'],
            [
                'name' => 'Demo Customer',
                'phone' => '9812345678',
                'password' => Hash::make('customer123'),
                'role' => 'customer',
                'status' => 'active',
                'is_blocked' => false,
            ]
        );

        // 7. Ensure brand is clean on all vehicles
        $vehicles = Vehicle::all();
        foreach ($vehicles as $v) {
            if (empty($v->brand)) {
                $name = strtolower($v->name);
                if (str_contains($name, 'mahindra')) $v->brand = 'Mahindra';
                elseif (str_contains($name, 'maruti') || str_contains($name, 'baleno') || str_contains($name, 'swift') || str_contains($name, 'ertiga')) $v->brand = 'Maruti Suzuki';
                elseif (str_contains($name, 'hyundai') || str_contains($name, 'creta') || str_contains($name, 'i20') || str_contains($name, 'venue')) $v->brand = 'Hyundai';
                elseif (str_contains($name, 'tata') || str_contains($name, 'nexon') || str_contains($name, 'punch')) $v->brand = 'Tata';
                elseif (str_contains($name, 'kia') || str_contains($name, 'seltos')) $v->brand = 'Kia';
                elseif (str_contains($name, 'toyota') || str_contains($name, 'innova') || str_contains($name, 'fortuner')) $v->brand = 'Toyota';
                elseif (str_contains($name, 'bmw')) $v->brand = 'BMW';
                elseif (str_contains($name, 'royal enfield') || str_contains($name, 'classic') || str_contains($name, 'himalayan') || str_contains($name, 'hunter')) $v->brand = 'Royal Enfield';
                elseif (str_contains($name, 'yamaha') || str_contains($name, 'mt-15') || str_contains($name, 'r15')) $v->brand = 'Yamaha';
                elseif (str_contains($name, 'honda') || str_contains($name, 'activa') || str_contains($name, 'shine')) $v->brand = 'Honda';
                elseif (str_contains($name, 'bajaj') || str_contains($name, 'pulsar') || str_contains($name, 'dominar')) $v->brand = 'Bajaj';
                elseif (str_contains($name, 'tvs') || str_contains($name, 'apache') || str_contains($name, 'jupiter')) $v->brand = 'TVS';
                elseif (str_contains($name, 'ktm') || str_contains($name, 'duke')) $v->brand = 'KTM';
                elseif (str_contains($name, 'hero') || str_contains($name, 'splendor')) $v->brand = 'Hero';
                else $v->brand = $v->type === 'car' ? 'Toyota' : 'Honda';
                $v->save();
            }
        }
    }
}
