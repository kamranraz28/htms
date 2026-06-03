<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RoomSeeder extends Seeder
{
    public function run(): void
    {
        $propertyId = DB::table('properties')->first()->id;
        $buildings = DB::table('buildings')->get();
        $mainBuilding = $buildings->where('code', 'MB')->first();
        $seaViewWing = $buildings->where('code', 'SVW')->first();
        $gardenVilla = $buildings->where('code', 'GV')->first();

        $mainFloors = DB::table('floors')->where('building_id', $mainBuilding->id)->orderBy('number')->get();
        $seaViewFloors = DB::table('floors')->where('building_id', $seaViewWing->id)->orderBy('number')->get();
        $gardenFloor = DB::table('floors')->where('building_id', $gardenVilla->id)->first();

        // --- Room Categories ---
        $categories = [
            ['name' => 'Standard', 'slug' => 'standard', 'description' => 'Comfortable and affordable standard rooms', 'is_active' => true, 'sort_order' => 1],
            ['name' => 'Deluxe', 'slug' => 'deluxe', 'description' => 'Spacious deluxe rooms with premium amenities', 'is_active' => true, 'sort_order' => 2],
            ['name' => 'Suite', 'slug' => 'suite', 'description' => 'Luxurious suites with separate living areas', 'is_active' => true, 'sort_order' => 3],
            ['name' => 'Executive Suite', 'slug' => 'executive-suite', 'description' => 'Top-tier executive suites for business travelers', 'is_active' => true, 'sort_order' => 4],
            ['name' => 'Presidential Suite', 'slug' => 'presidential-suite', 'description' => 'The ultimate luxury experience', 'is_active' => true, 'sort_order' => 5],
        ];

        $categoryIds = [];
        foreach ($categories as $cat) {
            $categoryIds[$cat['slug']] = DB::table('room_categories')->insertGetId(array_merge($cat, [
                'property_id' => $propertyId,
                'created_at' => now(), 'updated_at' => now(),
            ]));
        }

        // --- Room Types ---
        $roomTypesData = [
            ['category_slug' => 'standard', 'name' => 'Standard Single', 'code' => 'STD-S', 'max_guests' => 1, 'max_adults' => 1, 'max_children' => 0, 'bed_configuration' => '1 Single Bed', 'size_sqft' => 220, 'base_price' => 3500, 'weekday_price' => 3500, 'weekend_price' => 4200, 'amenities' => json_encode(['WiFi', 'TV', 'AC', 'Attached Bathroom', 'Closet']), 'is_smoking' => false],
            ['category_slug' => 'standard', 'name' => 'Standard Double', 'code' => 'STD-D', 'max_guests' => 2, 'max_adults' => 2, 'max_children' => 1, 'bed_configuration' => '1 Double Bed', 'size_sqft' => 280, 'base_price' => 4500, 'weekday_price' => 4500, 'weekend_price' => 5200, 'amenities' => json_encode(['WiFi', 'TV', 'AC', 'Attached Bathroom', 'Closet', 'Desk']), 'is_smoking' => false],
            ['category_slug' => 'standard', 'name' => 'Standard Twin', 'code' => 'STD-T', 'max_guests' => 2, 'max_adults' => 2, 'max_children' => 1, 'bed_configuration' => '2 Single Beds', 'size_sqft' => 290, 'base_price' => 4800, 'weekday_price' => 4800, 'weekend_price' => 5500, 'amenities' => json_encode(['WiFi', 'TV', 'AC', 'Attached Bathroom', 'Closet']), 'is_smoking' => false],
            ['category_slug' => 'deluxe', 'name' => 'Deluxe King', 'code' => 'DLX-K', 'max_guests' => 2, 'max_adults' => 2, 'max_children' => 1, 'bed_configuration' => '1 King Bed', 'size_sqft' => 350, 'base_price' => 6500, 'weekday_price' => 6500, 'weekend_price' => 7500, 'amenities' => json_encode(['WiFi', 'TV', 'AC', 'Mini Bar', 'Safe', 'Tea/Coffee Maker', 'Ocean View']), 'is_smoking' => false],
            ['category_slug' => 'deluxe', 'name' => 'Deluxe Twin', 'code' => 'DLX-T', 'max_guests' => 2, 'max_adults' => 2, 'max_children' => 2, 'bed_configuration' => '2 Double Beds', 'size_sqft' => 370, 'base_price' => 7000, 'weekday_price' => 7000, 'weekend_price' => 8000, 'amenities' => json_encode(['WiFi', 'TV', 'AC', 'Mini Bar', 'Safe', 'Tea/Coffee Maker', 'Garden View']), 'is_smoking' => false],
            ['category_slug' => 'deluxe', 'name' => 'Deluxe Family', 'code' => 'DLX-F', 'max_guests' => 4, 'max_adults' => 3, 'max_children' => 2, 'bed_configuration' => '1 King + 1 Single', 'size_sqft' => 420, 'base_price' => 8500, 'weekday_price' => 8500, 'weekend_price' => 9500, 'amenities' => json_encode(['WiFi', 'TV', 'AC', 'Mini Bar', 'Safe', 'Tea/Coffee Maker', 'Living Area']), 'is_smoking' => false],
            ['category_slug' => 'suite', 'name' => 'Junior Suite', 'code' => 'STE-J', 'max_guests' => 2, 'max_adults' => 2, 'max_children' => 1, 'bed_configuration' => '1 King Bed', 'size_sqft' => 500, 'base_price' => 12000, 'weekday_price' => 12000, 'weekend_price' => 14000, 'amenities' => json_encode(['WiFi', 'TV', 'AC', 'Mini Bar', 'Safe', 'Living Room', 'Dining Area', 'Bathtub', 'Ocean View']), 'is_smoking' => false],
            ['category_slug' => 'suite', 'name' => 'One Bedroom Suite', 'code' => 'STE-1B', 'max_guests' => 3, 'max_adults' => 2, 'max_children' => 2, 'bed_configuration' => '1 King Bed', 'size_sqft' => 650, 'base_price' => 18000, 'weekday_price' => 18000, 'weekend_price' => 22000, 'amenities' => json_encode(['WiFi', 'TV', 'AC', 'Full Kitchen', 'Living Room', 'Dining Room', 'Jacuzzi', 'Ocean View', 'Balcony']), 'is_smoking' => false],
            ['category_slug' => 'executive-suite', 'name' => 'Executive Suite', 'code' => 'EXE-S', 'max_guests' => 2, 'max_adults' => 2, 'max_children' => 1, 'bed_configuration' => '1 King Bed', 'size_sqft' => 800, 'base_price' => 25000, 'weekday_price' => 25000, 'weekend_price' => 30000, 'amenities' => json_encode(['WiFi', 'TV', 'AC', 'Butler Service', 'Business Desk', 'Meeting Room Access', 'Lounge Access', 'Jacuzzi', 'Ocean View', 'Balcony']), 'is_smoking' => false],
            ['category_slug' => 'presidential-suite', 'name' => 'Presidential Suite', 'code' => 'PRS-S', 'max_guests' => 4, 'max_adults' => 4, 'max_children' => 2, 'bed_configuration' => '1 King + 1 Queen', 'size_sqft' => 1500, 'base_price' => 55000, 'weekday_price' => 55000, 'weekend_price' => 65000, 'amenities' => json_encode(['WiFi', 'TV', 'AC', 'Personal Butler', 'Private Pool', 'Full Kitchen', 'Living Room', 'Dining Room', 'Study', 'Jacuzzi', 'Panoramic View', 'Private Terrace']), 'is_smoking' => false],
        ];

        $roomTypeIds = [];
        foreach ($roomTypesData as $rt) {
            $roomTypeIds[$rt['code']] = DB::table('room_types')->insertGetId([
                'property_id' => $propertyId,
                'category_id' => $categoryIds[$rt['category_slug']],
                'name' => $rt['name'],
                'slug' => str()->slug($rt['name']),
                'code' => $rt['code'],
                'description' => "{$rt['name']} - {$rt['bed_configuration']}, {$rt['size_sqft']} sqft",
                'max_guests' => $rt['max_guests'],
                'max_adults' => $rt['max_adults'],
                'max_children' => $rt['max_children'],
                'bed_configuration' => $rt['bed_configuration'],
                'size_sqft' => $rt['size_sqft'],
                'base_price' => $rt['base_price'],
                'weekday_price' => $rt['weekday_price'],
                'weekend_price' => $rt['weekend_price'],
                'amenities' => $rt['amenities'],
                'is_smoking' => $rt['is_smoking'],
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // --- Bed Types ---
        $bedTypes = [
            ['name' => 'Single Bed', 'code' => 'SGL', 'description' => 'Standard single bed (3ft x 6.5ft)', 'capacity' => 1, 'sort_order' => 1],
            ['name' => 'Double Bed', 'code' => 'DBL', 'description' => 'Standard double bed (4.5ft x 6.5ft)', 'capacity' => 2, 'sort_order' => 2],
            ['name' => 'Queen Bed', 'code' => 'QN', 'description' => 'Queen size bed (5ft x 6.5ft)', 'capacity' => 2, 'sort_order' => 3],
            ['name' => 'King Bed', 'code' => 'KG', 'description' => 'King size bed (6ft x 6.5ft)', 'capacity' => 2, 'sort_order' => 4],
            ['name' => 'Twin Beds', 'code' => 'TW', 'description' => 'Two single beds', 'capacity' => 2, 'sort_order' => 5],
        ];

        foreach ($bedTypes as $bt) {
            DB::table('bed_types')->insert(array_merge($bt, [
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]));
        }

        // --- Rooms ---
        $roomNumber = 101;
        $rooms = [];

        // Main Building - Ground Floor (no guest rooms typically, but we'll skip for rooms)
        // Main Building - Floors 1-5 (rooms)
        $mainRoomTypes = ['STD-S', 'STD-D', 'STD-T', 'DLX-K', 'DLX-T'];
        $floorRoomCount = [0 => 0, 1 => 12, 2 => 12, 3 => 10, 4 => 8, 5 => 4];
        foreach ($mainFloors as $floor) {
            $count = $floorRoomCount[$floor->number] ?? 0;
            for ($i = 0; $i < $count; $i++) {
                $roomTypeCode = $mainRoomTypes[array_rand($mainRoomTypes)];
                $rooms[] = [
                    'property_id' => $propertyId,
                    'building_id' => $mainBuilding->id,
                    'floor_id' => $floor->id,
                    'room_type_id' => $roomTypeIds[$roomTypeCode],
                    'room_number' => (string)$roomNumber,
                    'room_name' => null,
                    'status' => 'available',
                    'housekeeping_status' => 'clean',
                    'is_blocked' => false,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
                $roomNumber++;
            }
        }

        // Sea View Wing - Floors 1-3 (premium rooms)
        $seaViewRoomTypes = ['DLX-K', 'DLX-T', 'DLX-F', 'STE-J'];
        foreach ($seaViewFloors as $floor) {
            for ($i = 0; $i < 8; $i++) {
                $roomTypeCode = $seaViewRoomTypes[array_rand($seaViewRoomTypes)];
                $rooms[] = [
                    'property_id' => $propertyId,
                    'building_id' => $seaViewWing->id,
                    'floor_id' => $floor->id,
                    'room_type_id' => $roomTypeIds[$roomTypeCode],
                    'room_number' => (string)$roomNumber,
                    'room_name' => null,
                    'status' => 'available',
                    'housekeeping_status' => 'clean',
                    'is_blocked' => false,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
                $roomNumber++;
            }
        }

        // Garden Villas - 5 villas
        $villaTypes = ['STE-1B', 'EXE-S', 'PRS-S'];
        for ($i = 0; $i < 5; $i++) {
            $roomTypeCode = $villaTypes[array_rand($villaTypes)];
            $rooms[] = [
                'property_id' => $propertyId,
                'building_id' => $gardenVilla->id,
                'floor_id' => $gardenFloor->id,
                'room_type_id' => $roomTypeIds[$roomTypeCode],
                'room_number' => (string)$roomNumber,
                'room_name' => "Villa " . chr(65 + $i),
                'status' => 'available',
                'housekeeping_status' => 'clean',
                'is_blocked' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ];
            $roomNumber++;
        }

        DB::table('rooms')->insert($rooms);
    }
}
