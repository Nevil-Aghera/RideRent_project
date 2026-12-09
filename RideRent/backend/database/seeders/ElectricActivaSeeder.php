<?php

namespace Database\Seeders;

use App\Models\City;
use App\Models\PickupHub;
use App\Models\Vehicle;
use App\Models\VehicleBatteryDetail;
use App\Models\VehicleCityAvailability;
use App\Models\VehicleImage;
use Illuminate\Database\Seeder;

class ElectricActivaSeeder extends Seeder
{
    public function run(): void
    {
        $allCities = [
            'Rajkot',
            'Ahmedabad',
            'Gandhinagar',
            'Surat',
            'Vadodara',
            'Morbi',
            'Delhi',
            'Gurgaon',
            'Leh',
            'Mumbai',
            'Manali',
            'Noida',
        ];

        $hubsMap = [
            'Rajkot' => [
                'Kalawad Road Hub (Near Crystal Mall)',
                '150 Feet Ring Road Hub',
                'Rajkot Junction Railway Station Hub',
                'Hirasar Airport Terminal Hub',
            ],
            'Ahmedabad' => [
                'SG Highway Hub (Bodakdev)',
                'Airport Terminal Bay (SVPIA)',
                'Kalupur Railway Station Bay',
            ],
            'Gandhinagar' => [
                'Infocity Hub (Sector 11)',
                'Gift City Boulevard Point',
                'Kudasan Central Bay',
            ],
            'Surat' => [
                'Adajan Prime Hub',
                'Vesu VIP Road Bay',
                'Surat International Airport Bay',
            ],
            'Vadodara' => [
                'Alkapuri Hub',
                'Sayajigunj Station Point',
                'Vadodara Airport Hub',
            ],
            'Morbi' => [
                'Sanala Road Central Hub',
                'Ravapar Road Point',
                'National Highway 8A Bay',
            ],
            'Delhi' => [
                'Connaught Place Hub',
                'IGI Airport Terminal 3 Bay',
                'Saket Central Metro Bay',
            ],
            'Gurgaon' => [
                'Cyber Hub Central Bay',
                'MG Road Metro Station Bay',
                'Golf Course Road Hub',
            ],
            'Noida' => [
                'Sector 18 Market Bay',
                'Noida Electronic City Metro Hub',
                'Expressway Service Point',
            ],
            'Leh' => [
                'Main Bazaar Hub (Fort Road)',
                'Kushok Bakula Rimpochee Airport Bay',
                'Changspa Road Pickup Hub',
            ],
            'Manali' => [
                'Mall Road Hub (Near Circuit House)',
                'Old Manali Bridge Bay',
                'Solang Valley Pickup Hub',
            ],
            'Mumbai' => [
                'Bandra West Hub (Near Linking Road)',
                'Andheri East Metro Hub',
                'Chhatrapati Shivaji Terminal Bay (CSMT)',
            ],
        ];

        // 1. Ensure cities & pickup_hubs exist
        foreach ($allCities as $cityName) {
            $city = City::firstOrCreate(
                ['name' => $cityName],
                ['state' => 'Gujarat', 'status' => 'active']
            );

            $hubs = $hubsMap[$cityName] ?? ['Central City Bay'];
            foreach ($hubs as $hubName) {
                PickupHub::firstOrCreate(
                    [
                        'city' => $cityName,
                        'name' => $hubName,
                    ],
                    [
                        'city_id' => $city->id,
                        'address' => $hubName . ', ' . $cityName,
                        'status'  => 'active',
                    ]
                );
            }
        }

        // 2. Define the 4 Electric Activa Scooter Models with realistic specs
        $models = [
            [
                'name'                    => 'Electric Activa – Standard',
                'brand'                   => 'RideRent EV',
                'model_variant'           => 'Standard 2.2',
                'category'                => 'Electric Scooter',
                'type'                    => 'bike',
                'fuel_type'               => 'Electric',
                'transmission'            => 'Auto',
                'seats'                   => 2,
                'price_per_hour'          => 35.00,
                'daily_price'             => 250.00,
                'security_deposit'        => 1000.00,
                'km_per_hour_included'    => 10,
                'battery_capacity'        => '2.2 kWh',
                'battery_type'            => 'Lithium-ion',
                'battery_voltage'         => '48V',
                'charging_time'           => '4.5 hours',
                'range_per_charge'        => 75,
                'charging_connector_type' => 'Normal 5A / 15A Home Socket',
                'top_speed'               => '60 km/h',
                'motor_power'             => '3.5 kW',
                'colour'                  => 'Pearl White',
                'manufacturing_year'      => 2026,
                'registration_number'     => 'GJ03 EV 2026',
                'folder'                  => 'electric-activa-standard',
                'description'             => 'Reliable and eco-friendly city commuter electric scooter with 2.2 kWh lithium-ion battery, smooth acceleration, and zero carbon emissions.',
            ],
            [
                'name'                    => 'Electric Activa – Smart',
                'brand'                   => 'RideRent EV',
                'model_variant'           => 'Smart 3.0',
                'category'                => 'Electric Scooter',
                'type'                    => 'bike',
                'fuel_type'               => 'Electric',
                'transmission'            => 'Auto',
                'seats'                   => 2,
                'price_per_hour'          => 45.00,
                'daily_price'             => 320.00,
                'security_deposit'        => 1000.00,
                'km_per_hour_included'    => 10,
                'battery_capacity'        => '3.0 kWh',
                'battery_type'            => 'LFP (Lithium Iron Phosphate)',
                'battery_voltage'         => '60V',
                'charging_time'           => '4.0 hours',
                'range_per_charge'        => 105,
                'charging_connector_type' => 'Fast Charge AC Socket',
                'top_speed'               => '70 km/h',
                'motor_power'             => '4.5 kW',
                'colour'                  => 'Cosmic Blue',
                'manufacturing_year'      => 2026,
                'registration_number'     => 'GJ01 EV 3044',
                'folder'                  => 'electric-activa-smart',
                'description'             => 'Smart connected electric scooter featuring Bluetooth digital console, 105 km range, regenerative braking, and responsive 4.5 kW powertrain.',
            ],
            [
                'name'                    => 'Electric Activa – Premium',
                'brand'                   => 'RideRent EV',
                'model_variant'           => 'Premium 3.8',
                'category'                => 'Electric Scooter',
                'type'                    => 'bike',
                'fuel_type'               => 'Electric',
                'transmission'            => 'Auto',
                'seats'                   => 2,
                'price_per_hour'          => 55.00,
                'daily_price'             => 400.00,
                'security_deposit'        => 1000.00,
                'km_per_hour_included'    => 10,
                'battery_capacity'        => '3.8 kWh',
                'battery_type'            => 'Lithium-ion NMC',
                'battery_voltage'         => '72V',
                'charging_time'           => '3.5 hours',
                'range_per_charge'        => 135,
                'charging_connector_type' => 'Type 2 Fast Charging Port',
                'top_speed'               => '80 km/h',
                'motor_power'             => '6.0 kW',
                'colour'                  => 'Crimson Red',
                'manufacturing_year'      => 2026,
                'registration_number'     => 'GJ05 EV 7812',
                'folder'                  => 'electric-activa-premium',
                'description'             => 'Premium high-power electric scooter delivering 80 km/h top speed, 135 km range, combi-braking, and fast charging capability.',
            ],
            [
                'name'                    => 'Electric Activa – Long Range',
                'brand'                   => 'RideRent EV',
                'model_variant'           => 'Long Range 4.5',
                'category'                => 'Electric Scooter',
                'type'                    => 'bike',
                'fuel_type'               => 'Electric',
                'transmission'            => 'Auto',
                'seats'                   => 2,
                'price_per_hour'          => 65.00,
                'daily_price'             => 480.00,
                'security_deposit'        => 1000.00,
                'km_per_hour_included'    => 10,
                'battery_capacity'        => '4.5 kWh',
                'battery_type'            => 'Dual Swappable Lithium-ion',
                'battery_voltage'         => '72V',
                'charging_time'           => '3.0 hours',
                'range_per_charge'        => 165,
                'charging_connector_type' => 'Dual Port Fast / Swappable',
                'top_speed'               => '85 km/h',
                'motor_power'             => '7.0 kW',
                'colour'                  => 'Arctic White & Cyan',
                'manufacturing_year'      => 2026,
                'registration_number'     => 'GJ06 EV 9920',
                'folder'                  => 'electric-activa-long-range',
                'description'             => 'Flagship long-range electric scooter engineered for uninterrupted long journeys with 165 km real range, dual swappable battery packs, and rapid charging.',
            ],
        ];

        // Seed each model in each city
        foreach ($allCities as $cityIndex => $cityName) {
            foreach ($models as $mIndex => $spec) {
                $folder = $spec['folder'];
                $mainImg      = "/images/vehicles/{$folder}/1-main.jpg";
                $frontImg     = "/images/vehicles/{$folder}/2-front.jpg";
                $sideImg      = "/images/vehicles/{$folder}/3-side.jpg";
                $rearImg      = "/images/vehicles/{$folder}/4-rear.jpg";
                $dashImg      = "/images/vehicles/{$folder}/5-dashboard.jpg";
                $batteryImg   = "/images/vehicles/{$folder}/6-battery.jpg";
                $portImg      = "/images/vehicles/{$folder}/7-charging-port.jpg";
                $chargingImg  = "/images/vehicles/{$folder}/8-charging.jpg";

                $vehicle = Vehicle::updateOrCreate(
                    [
                        'name' => $spec['name'],
                        'city' => $cityName,
                    ],
                    [
                        'brand'                   => $spec['brand'],
                        'model_variant'           => $spec['model_variant'],
                        'category'                => $spec['category'],
                        'type'                    => $spec['type'],
                        'fuel_type'               => $spec['fuel_type'],
                        'transmission'            => $spec['transmission'],
                        'seats'                   => $spec['seats'],
                        'price_per_hour'          => $spec['price_per_hour'],
                        'daily_price'             => $spec['daily_price'],
                        'security_deposit'        => $spec['security_deposit'],
                        'km_per_hour_included'    => $spec['km_per_hour_included'],
                        'battery_capacity'        => $spec['battery_capacity'],
                        'battery_type'            => $spec['battery_type'],
                        'battery_voltage'         => $spec['battery_voltage'],
                        'charging_time'           => $spec['charging_time'],
                        'range_per_charge'        => $spec['range_per_charge'],
                        'charging_connector_type' => $spec['charging_connector_type'],
                        'top_speed'               => $spec['top_speed'],
                        'motor_power'             => $spec['motor_power'],
                        'colour'                  => $spec['colour'],
                        'manufacturing_year'      => $spec['manufacturing_year'],
                        'registration_number'     => $spec['registration_number'],
                        'main_image'              => $mainImg,
                        'front_image'             => $frontImg,
                        'side_image'              => $sideImg,
                        'rear_image'              => $rearImg,
                        'interior_image'          => $dashImg,
                        'dashboard_image'         => $dashImg,
                        'battery_image'           => $batteryImg,
                        'charging_port_image'     => $portImg,
                        'charging_image'          => $chargingImg,
                        'image_url'               => $mainImg,
                        'images'                  => [
                            $mainImg,
                            $frontImg,
                            $sideImg,
                            $rearImg,
                            $dashImg,
                            $batteryImg,
                            $portImg,
                            $chargingImg,
                        ],
                        'description'             => $spec['description'],
                        'is_featured'             => ($cityName === 'Rajkot' || $cityName === 'Ahmedabad'),
                        'available'               => true,
                        'approval_status'         => 'approved',
                    ]
                );

                // Battery Details table
                VehicleBatteryDetail::updateOrCreate(
                    ['vehicle_id' => $vehicle->id],
                    [
                        'battery_capacity' => $spec['battery_capacity'],
                        'battery_type'     => $spec['battery_type'],
                        'battery_voltage'  => $spec['battery_voltage'],
                        'charging_time'    => $spec['charging_time'],
                        'estimated_range'  => $spec['range_per_charge'],
                        'connector_type'   => $spec['charging_connector_type'],
                        'top_speed'        => $spec['top_speed'],
                        'motor_power'      => $spec['motor_power'],
                    ]
                );

                // Vehicle Images table
                $imageSlots = [
                    'main'          => $mainImg,
                    'front'         => $frontImg,
                    'side'          => $sideImg,
                    'rear'          => $rearImg,
                    'dashboard'     => $dashImg,
                    'battery'       => $batteryImg,
                    'charging_port' => $portImg,
                    'charging'      => $chargingImg,
                ];

                VehicleImage::where('vehicle_id', $vehicle->id)->delete();
                $displayOrder = 0;
                foreach ($imageSlots as $type => $url) {
                    VehicleImage::create([
                        'vehicle_id'    => $vehicle->id,
                        'image_url'     => $url,
                        'view_type'     => $type,
                        'is_primary'    => ($type === 'main'),
                        'display_order' => $displayOrder++,
                    ]);
                }

                // City Availability table
                VehicleCityAvailability::updateOrCreate(
                    [
                        'vehicle_id' => $vehicle->id,
                        'city'       => $cityName,
                    ],
                    [
                        'available'        => true,
                        'price_per_hour'   => $spec['price_per_hour'],
                        'daily_price'      => $spec['daily_price'],
                        'security_deposit' => $spec['security_deposit'],
                        'pickup_hub'       => $hubsMap[$cityName][0] ?? 'Central City Hub',
                    ]
                );
            }
        }
    }
}
