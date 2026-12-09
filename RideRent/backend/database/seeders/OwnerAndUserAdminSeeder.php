<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class OwnerAndUserAdminSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Super Admin Account
        $superAdmin = User::firstOrCreate(
            ['email' => 'superadmin@riderent.com'],
            [
                'name' => 'Chief Super Admin',
                'password' => Hash::make('admin123'),
                'role' => 'super_admin',
                'status' => 'active',
                'phone' => '9999988888',
                'city' => 'Ahmedabad',
                'is_blocked' => false,
                'can_accept_booking' => true,
                'can_create_booking' => true,
                'can_view_reports' => true,
            ]
        );
        $superAdmin->update([
            'role' => 'super_admin',
            'status' => 'active',
            'is_blocked' => false,
            'password' => Hash::make('admin123'),
        ]);

        // 2. User Admin Account - Permanently disabled / removed per specification
        // Only Super Admin and Owners exist in this project.

        // 3. Create Owners 1, 2, 3
        $ownersData = [
            [
                'email' => 'owner1@riderent.com',
                'name' => 'Owner 1 (Rajesh Shah)',
                'phone' => '9825011221',
                'city' => 'Ahmedabad',
                'address' => 'SG Highway Terminal, Bodakdev, Ahmedabad',
                'status' => 'active',
            ],
            [
                'email' => 'owner2@riderent.com',
                'name' => 'Owner 2 (Kiran Patel)',
                'phone' => '9898033442',
                'city' => 'Surat',
                'address' => 'Ring Road Mobility Terminal, Majura Gate, Surat',
                'status' => 'active',
            ],
            [
                'email' => 'owner3@riderent.com',
                'name' => 'Owner 3 (Vikram Desai)',
                'phone' => '9876543213',
                'city' => 'Vadodara',
                'address' => 'Alkapuri Fleet Terminal, Race Course Rd, Vadodara',
                'status' => 'active',
            ],
        ];

        $createdOwners = [];

        foreach ($ownersData as $idx => $data) {
            $user = User::firstOrCreate(
                ['email' => $data['email']],
                [
                    'name' => $data['name'],
                    'password' => Hash::make('owner123'),
                    'role' => 'owner',
                    'status' => 'active',
                    'phone' => $data['phone'],
                    'city' => $data['city'],
                    'is_blocked' => false,
                ]
            );
            $user->update([
                'role' => 'owner',
                'status' => 'active',
                'is_blocked' => false,
                'password' => Hash::make('owner123'),
            ]);

            $owner = DB::table('owners')->where('email', $data['email'])->first();
            if (!$owner) {
                $ownerId = DB::table('owners')->insertGetId([
                    'user_id' => $user->id,
                    'name' => $data['name'],
                    'email' => $data['email'],
                    'phone' => $data['phone'],
                    'city' => $data['city'],
                    'address' => $data['address'],
                    'status' => $data['status'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            } else {
                $ownerId = $owner->id;
                DB::table('owners')->where('id', $ownerId)->update([
                    'user_id' => $user->id,
                    'name' => $data['name'],
                    'phone' => $data['phone'],
                    'city' => $data['city'],
                    'address' => $data['address'],
                    'status' => $data['status'],
                    'updated_at' => now(),
                ]);
            }

            $createdOwners[$idx + 1] = $ownerId;
        }

        // 4. Batch distribute vehicles among Owner 1, Owner 2, and Owner 3
        $vehicleIds = DB::table('vehicles')->orderBy('id')->pluck('id')->toArray();
        $owner1Vehicles = [];
        $owner2Vehicles = [];
        $owner3Vehicles = [];

        foreach ($vehicleIds as $idx => $vid) {
            $slot = $idx % 3;
            if ($slot === 0) $owner1Vehicles[] = $vid;
            elseif ($slot === 1) $owner2Vehicles[] = $vid;
            else $owner3Vehicles[] = $vid;
        }

        if (!empty($owner1Vehicles)) {
            DB::table('vehicles')->whereIn('id', $owner1Vehicles)->update([
                'owner_id' => $createdOwners[1],
                'pickup_location' => 'SG Highway Terminal, Ahmedabad',
                'visibility_status' => 'visible',
                'is_visible' => 1,
                'availability_status' => 'available',
                'status' => 'active',
            ]);
        }
        if (!empty($owner2Vehicles)) {
            DB::table('vehicles')->whereIn('id', $owner2Vehicles)->update([
                'owner_id' => $createdOwners[2],
                'pickup_location' => 'Ring Road Terminal, Surat',
                'visibility_status' => 'visible',
                'is_visible' => 1,
                'availability_status' => 'available',
                'status' => 'active',
            ]);
        }
        if (!empty($owner3Vehicles)) {
            DB::table('vehicles')->whereIn('id', $owner3Vehicles)->update([
                'owner_id' => $createdOwners[3],
                'pickup_location' => 'Alkapuri Fleet Terminal, Vadodara',
                'visibility_status' => 'visible',
                'is_visible' => 1,
                'availability_status' => 'available',
                'status' => 'active',
            ]);
        }

        // 5. Update existing Bookings to link vehicle's owner and dates
        $bookings = Booking::with('vehicle')->get();
        foreach ($bookings as $b) {
            $ownerId = ($b->vehicle && $b->vehicle->owner_id) ? $b->vehicle->owner_id : $createdOwners[1];
            $b->owner_id = $ownerId;
            if ($b->pickup_datetime) {
                $b->pickup_date = $b->pickup_datetime->format('Y-m-d');
                $b->pickup_time = $b->pickup_datetime->format('h:i A');
            }
            if ($b->dropoff_datetime) {
                $b->drop_date = $b->dropoff_datetime->format('Y-m-d');
                $b->drop_time = $b->dropoff_datetime->format('h:i A');
            }
            $b->save();

            if (strtolower($b->status) === 'confirmed' && $b->vehicle) {
                DB::table('vehicles')->where('id', $b->vehicle_id)->update([
                    'availability_status' => 'booked',
                    'available' => 0,
                ]);
            }
        }
    }
}
