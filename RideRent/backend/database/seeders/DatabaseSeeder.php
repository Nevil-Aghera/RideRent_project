<?php

namespace Database\Seeders;

use App\Models\Area;
use App\Models\Booking;
use App\Models\City;
use App\Models\ContactMessage;
use App\Models\Setting;
use App\Models\User;
use App\Models\Vehicle;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Seed Users
        $admin = User::updateOrCreate(
            ['email' => 'admin@riderent.com'],
            [
                'name' => 'RideRent Admin',
                'phone' => '9876543210',
                'password' => Hash::make('Admin@123'),
                'role' => 'admin',
                'is_blocked' => false,
            ]
        );

        $customer = User::updateOrCreate(
            ['email' => 'user@riderent.com'],
            [
                'name' => 'RideRent Customer',
                'phone' => '9812345678',
                'password' => Hash::make('user123'),
                'role' => 'customer',
                'is_blocked' => false,
            ]
        );

        // 2. Seed Gujarat & Metro Cities (7 Cities, Exactly 5 Areas each)
        $citiesData = [
            [
                'name' => 'Ahmedabad',
                'state' => 'Gujarat',
                'areas' => [
                    ['name' => 'SG Highway Hub', 'pincode' => '380054', 'pickup_point' => 'Opposite Iscon Mega Mall'],
                    ['name' => 'Sardar Vallabhbhai Patel Airport T1/T2', 'pincode' => '380003', 'pickup_point' => 'Arrival Exit Gate 3'],
                    ['name' => 'Kalupur Central Railway Station', 'pincode' => '380002', 'pickup_point' => 'Platform 1 Parking Bay'],
                    ['name' => 'Maninagar Branch', 'pincode' => '380008', 'pickup_point' => 'Near Kankaria Gate 4'],
                    ['name' => 'Bopal Ring Road Hub', 'pincode' => '380058', 'pickup_point' => 'South Bopal Cross Road'],
                ],
            ],
            [
                'name' => 'Gandhinagar',
                'state' => 'Gujarat',
                'areas' => [
                    ['name' => 'Sector 11 Central Vista', 'pincode' => '382011', 'pickup_point' => 'Near GH Road Circle'],
                    ['name' => 'Infocity IT Hub', 'pincode' => '382007', 'pickup_point' => 'Infocity Gate 1 Plaza'],
                    ['name' => 'Kudasan Commercial Hub', 'pincode' => '382421', 'pickup_point' => 'Kudasan Cross Road'],
                    ['name' => 'Gift City Terminal', 'pincode' => '382355', 'pickup_point' => 'GIFT One Tower Parking'],
                    ['name' => 'Sector 21 Shopping Plaza', 'pincode' => '382021', 'pickup_point' => 'Near Civil Hospital Gate'],
                ],
            ],
            [
                'name' => 'Morbi',
                'state' => 'Gujarat',
                'areas' => [
                    ['name' => 'Morbi Railway Station', 'pincode' => '363641', 'pickup_point' => 'Main Station Gate Bay'],
                    ['name' => 'Nehru Gate Center', 'pincode' => '363641', 'pickup_point' => 'Near Nehru Gate Chowk'],
                    ['name' => 'Ravapar Road Hub', 'pincode' => '363641', 'pickup_point' => 'Near Ravapar Road Circle'],
                    ['name' => 'Sanala Road Center', 'pincode' => '363641', 'pickup_point' => 'Near GIDC Sanala Circle'],
                    ['name' => 'Trajpar Ceramic Zone Hub', 'pincode' => '363642', 'pickup_point' => '8-A National Highway Crossing'],
                ],
            ],
            [
                'name' => 'Mumbai',
                'state' => 'Maharashtra',
                'areas' => [
                    ['name' => 'CSMT Station Terminus', 'pincode' => '400001', 'pickup_point' => 'Taxi Stand Gate 2'],
                    ['name' => 'Bandra Kurla Complex (BKC)', 'pincode' => '400051', 'pickup_point' => 'G Block Connector'],
                    ['name' => 'CSMIA International Airport T2', 'pincode' => '400099', 'pickup_point' => 'P4 Car Parking Bay'],
                    ['name' => 'Andheri West Link Road', 'pincode' => '400053', 'pickup_point' => 'Near Metro Pillar 124'],
                    ['name' => 'Dadar TT Circle Hub', 'pincode' => '400014', 'pickup_point' => 'Near Dadar Central Bridge'],
                ],
            ],
            [
                'name' => 'Rajkot',
                'state' => 'Gujarat',
                'areas' => [
                    ['name' => 'Yagnik Road Hub', 'pincode' => '360001', 'pickup_point' => 'Opposite Imperial Palace'],
                    ['name' => 'Rajkot Airport Hub', 'pincode' => '360006', 'pickup_point' => 'Main Taxi Dropoff'],
                    ['name' => 'Kalawad Road Point', 'pincode' => '360005', 'pickup_point' => 'Kotecha Chowk Crossing'],
                    ['name' => 'Bhakti Nagar Branch', 'pincode' => '360002', 'pickup_point' => 'Station Road Entrance'],
                    ['name' => '150 Feet Ring Road Hub', 'pincode' => '360005', 'pickup_point' => 'Indira Circle Crossing'],
                ],
            ],
            [
                'name' => 'Surat',
                'state' => 'Gujarat',
                'areas' => [
                    ['name' => 'Surat Central Railway Station', 'pincode' => '395003', 'pickup_point' => 'Main Parking Area'],
                    ['name' => 'Dumas Road Hub', 'pincode' => '395007', 'pickup_point' => 'Near VR Mall Entrance'],
                    ['name' => 'Adajan Branch', 'pincode' => '395009', 'pickup_point' => 'Prime Arcade Circle'],
                    ['name' => 'Varachha Hub', 'pincode' => '395006', 'pickup_point' => 'Diamond Market Plaza'],
                    ['name' => 'Surat Airport Counter', 'pincode' => '394550', 'pickup_point' => 'Magdalla Terminal Exit Gate'],
                ],
            ],
            [
                'name' => 'Vadodara',
                'state' => 'Gujarat',
                'areas' => [
                    ['name' => 'Alkapuri Hub', 'pincode' => '390007', 'pickup_point' => 'Near RC Dutt Road Corner'],
                    ['name' => 'Vadodara Junction Station', 'pincode' => '390002', 'pickup_point' => 'Platform 1 Gate'],
                    ['name' => 'Sayajigunj Point', 'pincode' => '390020', 'pickup_point' => 'Dairy Den Circle'],
                    ['name' => 'Harni Airport Road', 'pincode' => '390022', 'pickup_point' => 'Near Airport Terminal Gate'],
                    ['name' => 'Manjalpur Hub', 'pincode' => '390011', 'pickup_point' => 'Tulsidham Cross Road'],
                ],
            ],
            [
                'name' => 'Delhi',
                'state' => 'Delhi',
                'areas' => [
                    ['name' => 'Connaught Place Hub', 'pincode' => '110001', 'pickup_point' => 'Inner Circle Rajiv Chowk'],
                    ['name' => 'IGI Airport Terminal 3 Bay', 'pincode' => '110037', 'pickup_point' => 'T3 Arrival Pillar 10'],
                    ['name' => 'Saket Central Metro Bay', 'pincode' => '110017', 'pickup_point' => 'Near Select Citywalk Gate'],
                    ['name' => 'Karol Bagh Hub', 'pincode' => '110005', 'pickup_point' => 'Pusa Road Metro Station'],
                    ['name' => 'South Extension Hub', 'pincode' => '110049', 'pickup_point' => 'South Ex Part 2 Ring Road'],
                ],
            ],
            [
                'name' => 'Gurgaon',
                'state' => 'Haryana',
                'areas' => [
                    ['name' => 'Cyber Hub Central Bay', 'pincode' => '122002', 'pickup_point' => 'DLF Cyber City Gate 2'],
                    ['name' => 'MG Road Metro Station Bay', 'pincode' => '122002', 'pickup_point' => 'Pillar 118 Metro Exit'],
                    ['name' => 'Golf Course Road Hub', 'pincode' => '122003', 'pickup_point' => 'Sector 54 Chowk'],
                    ['name' => 'Sector 39 Hub', 'pincode' => '122001', 'pickup_point' => 'Near Medanta Hospital Gate'],
                    ['name' => 'Sohna Road Terminal', 'pincode' => '122018', 'pickup_point' => 'Subhash Chowk Flyover'],
                ],
            ],
            [
                'name' => 'Noida',
                'state' => 'Uttar Pradesh',
                'areas' => [
                    ['name' => 'Sector 18 Central Bay', 'pincode' => '201301', 'pickup_point' => 'Near Atta Market Metro Gate'],
                    ['name' => 'Botanical Garden Metro Hub', 'pincode' => '201301', 'pickup_point' => 'Bus Bay 3'],
                    ['name' => 'Sector 62 IT Bay', 'pincode' => '201309', 'pickup_point' => 'Electronic City Metro Terminal'],
                    ['name' => 'Expressway Zone Hub', 'pincode' => '201304', 'pickup_point' => 'Sector 137 Metro Bay'],
                    ['name' => 'Gaur City Terminal', 'pincode' => '201009', 'pickup_point' => 'Gaur Chowk Crossing'],
                ],
            ],
            [
                'name' => 'Leh',
                'state' => 'Ladakh',
                'areas' => [
                    ['name' => 'Leh Main Bazaar Hub', 'pincode' => '194101', 'pickup_point' => 'Old Road Taxi Stand'],
                    ['name' => 'Kushok Bakula Airport Bay', 'pincode' => '194101', 'pickup_point' => 'Airport Arrival Parking'],
                    ['name' => 'Changspa Road Bay', 'pincode' => '194101', 'pickup_point' => 'Shanti Stupa Road Junction'],
                    ['name' => 'Fort Road Hub', 'pincode' => '194101', 'pickup_point' => 'Near Polo Ground'],
                    ['name' => 'Choglamsar Bay', 'pincode' => '194104', 'pickup_point' => 'Indus River Bridge Junction'],
                ],
            ],
            [
                'name' => 'Manali',
                'state' => 'Himachal Pradesh',
                'areas' => [
                    ['name' => 'Mall Road Bus Stand Hub', 'pincode' => '175131', 'pickup_point' => 'Private Bus Parking'],
                    ['name' => 'Old Manali Bridge Terminal', 'pincode' => '175131', 'pickup_point' => 'Club House Road'],
                    ['name' => 'Aleo Service Hub', 'pincode' => '175131', 'pickup_point' => 'Near Left Bank Highway'],
                    ['name' => 'Vashisht Road Point', 'pincode' => '175135', 'pickup_point' => 'Hot Springs Parking'],
                    ['name' => 'Solang Valley Bay', 'pincode' => '175103', 'pickup_point' => 'Adventure Valley Point'],
                ],
            ],
        ];

        foreach ($citiesData as $cityItem) {
            $city = City::updateOrCreate(
                ['name' => $cityItem['name']],
                ['state' => $cityItem['state'], 'status' => 'active']
            );

            foreach ($cityItem['areas'] as $areaItem) {
                Area::updateOrCreate(
                    ['city_id' => $city->id, 'name' => $areaItem['name']],
                    [
                        'pincode' => $areaItem['pincode'],
                        'pickup_point' => $areaItem['pickup_point'],
                    ]
                );
            }
        }

        // 3. Settings
        Setting::set('min_booking_hours', '2');
        Setting::set('security_deposit', '1000');
        Setting::set('driver_charge_per_day', '500');
        Setting::set('driver_charge_per_hour', '60');
        Setting::set('late_fee_multiplier', '1.5');
        Setting::set('support_phone', '+91 98765 43210');
        Setting::set('support_email', 'support@riderent.com');
        Setting::set('currency_symbol', '₹');

        // 4. Seed Vehicles (8 Cars + 8 Bikes)
        $vehicles = [
            // --- 8 SAMPLE CARS ---
            [
                'name' => 'Toyota Corolla',
                'brand' => 'Toyota',
                'type' => 'car',
                'city' => 'Ahmedabad',
                'price_per_hour' => 1200.00,
                'km_per_hour_included' => 10,
                'seats' => 5,
                'fuel_type' => 'Petrol',
                'transmission' => 'Auto',
                'image_url' => '/images/vehicles/toyota-corolla.jpg',
                'description' => 'Comfortable and reliable sedan with smooth automatic drive, ideal for city travels and family road trips.',
                'is_featured' => true,
                'available' => true,
                'approval_status' => 'approved',
            ],
            [
                'name' => 'Mahindra XUV700',
                'brand' => 'Mahindra',
                'type' => 'car',
                'city' => 'Surat',
                'price_per_hour' => 1800.00,
                'km_per_hour_included' => 10,
                'seats' => 7,
                'fuel_type' => 'Diesel',
                'transmission' => 'Auto',
                'image_url' => '/images/vehicles/mahindra-xuv700.jpg',
                'description' => 'Premium 7-seater luxury SUV featuring advanced driver assistance, panoramic sunroof, and unmatched power.',
                'is_featured' => true,
                'available' => true,
                'approval_status' => 'approved',
            ],
            [
                'name' => 'Hyundai Creta',
                'brand' => 'Hyundai',
                'type' => 'car',
                'city' => 'Vadodara',
                'price_per_hour' => 1500.00,
                'km_per_hour_included' => 10,
                'seats' => 5,
                'fuel_type' => 'Petrol',
                'transmission' => 'Manual',
                'image_url' => '/images/vehicles/hyundai-creta.jpg',
                'description' => 'Top-selling mid-size SUV combining modern tech, comfortable cabin, and responsive performance.',
                'is_featured' => true,
                'available' => true,
                'approval_status' => 'approved',
            ],
            [
                'name' => 'Maruti Suzuki Swift',
                'brand' => 'Maruti Suzuki',
                'type' => 'car',
                'city' => 'Rajkot',
                'price_per_hour' => 1000.00,
                'km_per_hour_included' => 10,
                'seats' => 5,
                'fuel_type' => 'Petrol',
                'transmission' => 'Manual',
                'image_url' => '/images/vehicles/maruti-swift.jpg',
                'description' => 'Agile, economical, and fun-to-drive hatchback that zips effortlessly through traffic with high mileage.',
                'is_featured' => true,
                'available' => true,
                'approval_status' => 'approved',
            ],
            [
                'name' => 'Tata Nexon',
                'brand' => 'Tata',
                'type' => 'car',
                'city' => 'Gandhinagar',
                'price_per_hour' => 1300.00,
                'km_per_hour_included' => 10,
                'seats' => 5,
                'fuel_type' => 'Petrol',
                'transmission' => 'Manual',
                'image_url' => '/images/vehicles/tata-nexon.jpg',
                'description' => '5-star safety rated compact SUV with spacious cabin, commanding driving position, and robust road presence.',
                'is_featured' => true,
                'available' => true,
                'approval_status' => 'approved',
            ],
            [
                'name' => 'Kia Seltos',
                'brand' => 'Kia',
                'type' => 'car',
                'city' => 'Ahmedabad',
                'price_per_hour' => 1600.00,
                'km_per_hour_included' => 10,
                'seats' => 5,
                'fuel_type' => 'Petrol',
                'transmission' => 'Auto',
                'image_url' => '/images/vehicles/kia-seltos.jpg',
                'description' => 'Bold and stylish SUV with connected car tech, Bose audio, ventilated seats, and premium comfort.',
                'is_featured' => true,
                'available' => true,
                'approval_status' => 'approved',
            ],
            [
                'name' => 'Toyota Innova Crysta',
                'brand' => 'Toyota',
                'type' => 'car',
                'city' => 'Surat',
                'price_per_hour' => 2000.00,
                'km_per_hour_included' => 10,
                'seats' => 7,
                'fuel_type' => 'Diesel',
                'transmission' => 'Auto',
                'image_url' => '/images/vehicles/toyota-innova-crysta.jpg',
                'description' => 'The ultimate king of long-distance family travel. Unrivalled ride comfort, captain seats, and bulletproof reliability.',
                'is_featured' => true,
                'available' => true,
                'approval_status' => 'approved',
            ],
            [
                'name' => 'Mahindra Thar',
                'brand' => 'Mahindra',
                'type' => 'car',
                'city' => 'Rajkot',
                'price_per_hour' => 1700.00,
                'km_per_hour_included' => 10,
                'seats' => 4,
                'fuel_type' => 'Diesel',
                'transmission' => 'Manual',
                'image_url' => '/images/vehicles/mahindra-thar.jpg',
                'description' => 'Legendary 4x4 off-road SUV. Rugged looks, convertible/hardtop styling, and raw adventure ready for any terrain.',
                'is_featured' => true,
                'available' => true,
                'approval_status' => 'approved',
            ],

            // --- 8 SAMPLE BIKES ---
            [
                'name' => 'Yamaha R15',
                'brand' => 'Yamaha',
                'type' => 'bike',
                'city' => 'Ahmedabad',
                'price_per_hour' => 450.00,
                'km_per_hour_included' => 10,
                'seats' => 2,
                'fuel_type' => 'Petrol',
                'transmission' => 'Manual',
                'image_url' => '/images/vehicles/yamaha-r15.jpg',
                'description' => 'Aerodynamic racing-inspired sportbike with quick acceleration and responsive handling for thrills on two wheels.',
                'is_featured' => true,
                'available' => true,
                'approval_status' => 'approved',
            ],
            [
                'name' => 'Royal Enfield Classic 350',
                'brand' => 'Royal Enfield',
                'type' => 'bike',
                'city' => 'Surat',
                'price_per_hour' => 500.00,
                'km_per_hour_included' => 10,
                'seats' => 2,
                'fuel_type' => 'Petrol',
                'transmission' => 'Manual',
                'image_url' => '/images/vehicles/royal-enfield-classic-350.jpg',
                'description' => 'Iconic vintage cruiser featuring signature thump, cushioned riding posture, and effortless highway cruising.',
                'is_featured' => true,
                'available' => true,
                'approval_status' => 'approved',
            ],
            [
                'name' => 'Royal Enfield Hunter 350',
                'brand' => 'Royal Enfield',
                'type' => 'bike',
                'city' => 'Vadodara',
                'price_per_hour' => 480.00,
                'km_per_hour_included' => 10,
                'seats' => 2,
                'fuel_type' => 'Petrol',
                'transmission' => 'Manual',
                'image_url' => '/images/vehicles/royal-enfield-hunter-350.jpg',
                'description' => 'Compact and nimble roadster built for city streets with an easy-going upright posture and punchy 350cc engine.',
                'is_featured' => true,
                'available' => true,
                'approval_status' => 'approved',
            ],
            [
                'name' => 'Honda Activa',
                'brand' => 'Honda',
                'type' => 'bike',
                'city' => 'Gandhinagar',
                'price_per_hour' => 250.00,
                'km_per_hour_included' => 8,
                'seats' => 2,
                'fuel_type' => 'Petrol',
                'transmission' => 'Auto',
                'image_url' => '/images/vehicles/honda-activa.jpg',
                'description' => 'The most dependable automatic scooter in India. Easy to ride, super fuel-efficient, perfect for city commutes.',
                'is_featured' => true,
                'available' => true,
                'approval_status' => 'approved',
            ],
            [
                'name' => 'TVS Jupiter',
                'brand' => 'TVS',
                'type' => 'bike',
                'city' => 'Ahmedabad',
                'price_per_hour' => 240.00,
                'km_per_hour_included' => 8,
                'seats' => 2,
                'fuel_type' => 'Petrol',
                'transmission' => 'Auto',
                'image_url' => '/images/vehicles/tvs-jupiter.jpg',
                'description' => 'Comfortable and fuel-efficient family scooter with large underseat storage, USB charger, and plush seating.',
                'is_featured' => true,
                'available' => true,
                'approval_status' => 'approved',
            ],
            [
                'name' => 'KTM Duke 200',
                'brand' => 'KTM',
                'type' => 'bike',
                'city' => 'Rajkot',
                'price_per_hour' => 550.00,
                'km_per_hour_included' => 10,
                'seats' => 2,
                'fuel_type' => 'Petrol',
                'transmission' => 'Manual',
                'image_url' => '/images/vehicles/ktm-duke-200.jpg',
                'description' => 'Lightweight streetfighter with razor-sharp handling, punchy 200cc DOHC motor, and upside-down front forks.',
                'is_featured' => true,
                'available' => true,
                'approval_status' => 'approved',
            ],
            [
                'name' => 'Bajaj Pulsar NS200',
                'brand' => 'Bajaj',
                'type' => 'bike',
                'city' => 'Surat',
                'price_per_hour' => 400.00,
                'km_per_hour_included' => 10,
                'seats' => 2,
                'fuel_type' => 'Petrol',
                'transmission' => 'Manual',
                'image_url' => '/images/vehicles/bajaj-pulsar-ns200.jpg',
                'description' => 'Perimeter frame, triple spark liquid-cooled engine, and muscular street presence designed for high speed and control.',
                'is_featured' => true,
                'available' => true,
                'approval_status' => 'approved',
            ],
            [
                'name' => 'Yamaha MT-15',
                'brand' => 'Yamaha',
                'type' => 'bike',
                'city' => 'Vadodara',
                'price_per_hour' => 470.00,
                'km_per_hour_included' => 10,
                'seats' => 2,
                'fuel_type' => 'Petrol',
                'transmission' => 'Manual',
                'image_url' => '/images/vehicles/yamaha-mt-15.jpg',
                'description' => 'Dark Side of Japan styling, inverted front forks, VVA performance, and hyper-responsive agile handling.',
                'is_featured' => true,
                'available' => true,
                'approval_status' => 'approved',
            ],
        ];

        $slugMap = [
            'toyota corolla' => 'toyota-corolla',
            'mahindra xuv700' => 'mahindra-xuv700',
            'hyundai creta' => 'hyundai-creta',
            'maruti suzuki swift' => 'maruti-suzuki-swift',
            'maruti swift' => 'maruti-suzuki-swift',
            'swift' => 'maruti-suzuki-swift',
            'tata nexon' => 'tata-nexon',
            'kia seltos' => 'kia-seltos',
            'toyota innova crysta' => 'toyota-innova-crysta',
            'mahindra thar' => 'mahindra-thar',
            'honda city' => 'honda-city',
            'maruti ertiga' => 'maruti-ertiga',
            'hyundai i20' => 'hyundai-i20',
            'tata punch' => 'tata-punch',
            'yamaha r15' => 'yamaha-r15',
            'royal enfield classic 350' => 'royal-enfield-classic-350',
            'royal enfield hunter 350' => 'royal-enfield-hunter-350',
            'honda activa' => 'honda-activa',
            'tvs jupiter' => 'tvs-jupiter',
            'bajaj pulsar 150' => 'bajaj-pulsar-150',
            'bajaj pulsar ns200' => 'bajaj-pulsar-150',
            'pulsar' => 'bajaj-pulsar-150',
            'yamaha mt-15' => 'yamaha-mt-15',
            'mt-15' => 'yamaha-mt-15',
            'ktm duke 200' => 'ktm-duke-200',
            'honda shine' => 'honda-shine',
            'hero splendor' => 'hero-splendor',
            'tvs apache rtr 160' => 'tvs-apache-rtr-160',
            'bajaj dominar 400' => 'bajaj-dominar-400',
            'suzuki access 125' => 'suzuki-access-125',
        ];

        foreach ($vehicles as $v) {
            $nameLower = strtolower($v['name']);
            $folder = null;
            foreach ($slugMap as $k => $s) {
                if (str_contains($nameLower, $k)) {
                    $folder = $s;
                    break;
                }
            }
            if ($folder) {
                if ($v['type'] === 'bike') {
                    $v['image_url'] = "/images/vehicles/{$folder}/1-side.jpg";
                    $v['images'] = [
                        "/images/vehicles/{$folder}/1-side.jpg",
                        "/images/vehicles/{$folder}/2-front.jpg",
                        "/images/vehicles/{$folder}/3-rear.jpg",
                        "/images/vehicles/{$folder}/4-detail.jpg",
                    ];
                } else {
                    $v['image_url'] = "/images/vehicles/{$folder}/1-front.jpg";
                    $v['images'] = [
                        "/images/vehicles/{$folder}/1-front.jpg",
                        "/images/vehicles/{$folder}/2-side.jpg",
                        "/images/vehicles/{$folder}/3-rear.jpg",
                        "/images/vehicles/{$folder}/4-interior.jpg",
                    ];
                }
            }
            Vehicle::updateOrCreate(['name' => $v['name']], $v);
        }

        // 5. Sample Booking
        $firstVehicle = Vehicle::where('type', 'car')->first();
        if ($firstVehicle) {
            Booking::updateOrCreate(
                [
                    'user_id' => $customer->id,
                    'vehicle_id' => $firstVehicle->id,
                    'status' => 'confirmed',
                ],
                [
                    'pickup_datetime' => Carbon::now()->addDays(1)->setHour(10)->setMinute(0),
                    'dropoff_datetime' => Carbon::now()->addDays(2)->setHour(10)->setMinute(0),
                    'total_hours' => 24,
                    'total_price' => 28800.00,
                ]
            );
        }

        // 6. Contact Messages
        ContactMessage::updateOrCreate(
            ['email' => 'rahul.patel@gmail.com'],
            [
                'name' => 'Rahul Patel',
                'phone' => '9825012345',
                'message' => 'Corporate Fleet Inquiry: We need 3 luxury cars with drivers for a 4-day convention at Mahatma Mandir Gandhinagar.',
                'is_read' => false,
            ]
        );
    }
}
