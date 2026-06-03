<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PropertySeeder extends Seeder
{
    public function run(): void
    {
        // Property
        $propertyId = DB::table('properties')->insertGetId([
            'name' => 'SKS INN Resort & Spa',
            'slug' => 'sks-inn-resort-spa',
            'email' => 'info@sksinn.com',
            'phone' => '+880-2-1234567',
            'address' => '123 Cox\'s Bazar Beach Road',
            'city' => 'Cox\'s Bazar',
            'state' => 'Chittagong',
            'zip' => '4700',
            'country' => 'Bangladesh',
            'logo' => null,
            'timezone' => 'Asia/Dhaka',
            'currency' => 'BDT',
            'date_format' => 'd/m/Y',
            'status' => true,
            'settings' => json_encode([
                'check_in_time' => '14:00',
                'check_out_time' => '12:00',
                'max_adults_per_room' => 4,
                'max_children_per_room' => 2,
                'default_booking_source' => 'direct',
                'tax_inclusive' => false,
            ]),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Branch
        $branchId = DB::table('branches')->insertGetId([
            'property_id' => $propertyId,
            'name' => 'Main Branch',
            'code' => 'MAIN',
            'email' => 'main@sksinn.com',
            'phone' => '+880-2-1234567',
            'address' => '123 Cox\'s Bazar Beach Road, Cox\'s Bazar',
            'manager_name' => 'General Manager',
            'status' => true,
            'settings' => null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Buildings
        $mainBuildingId = DB::table('buildings')->insertGetId([
            'property_id' => $propertyId,
            'branch_id' => $branchId,
            'name' => 'Main Building',
            'code' => 'MB',
            'description' => 'Main hotel building with lobby, restaurants, and guest rooms',
            'floors_count' => 6,
            'status' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $seaViewWingId = DB::table('buildings')->insertGetId([
            'property_id' => $propertyId,
            'branch_id' => $branchId,
            'name' => 'Sea View Wing',
            'code' => 'SVW',
            'description' => 'Ocean-facing wing with premium rooms and suites',
            'floors_count' => 3,
            'status' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $gardenVillaId = DB::table('buildings')->insertGetId([
            'property_id' => $propertyId,
            'branch_id' => $branchId,
            'name' => 'Garden Villas',
            'code' => 'GV',
            'description' => 'Independent villas set in tropical gardens',
            'floors_count' => 1,
            'status' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Main Building Floors (Ground + 5 floors)
        $floorData = [
            ['building_id' => $mainBuildingId, 'name' => 'Ground Floor', 'number' => 0, 'description' => 'Lobby, Reception, Main Restaurant, Pool Bar'],
            ['building_id' => $mainBuildingId, 'name' => 'First Floor', 'number' => 1, 'description' => 'Standard Rooms & Deluxe Rooms'],
            ['building_id' => $mainBuildingId, 'name' => 'Second Floor', 'number' => 2, 'description' => 'Standard Rooms & Deluxe Rooms'],
            ['building_id' => $mainBuildingId, 'name' => 'Third Floor', 'number' => 3, 'description' => 'Deluxe Rooms & Junior Suites'],
            ['building_id' => $mainBuildingId, 'name' => 'Fourth Floor', 'number' => 4, 'description' => 'Executive Suites & Business Center'],
            ['building_id' => $mainBuildingId, 'name' => 'Fifth Floor', 'number' => 5, 'description' => 'Presidential Suite & Rooftop Lounge'],
        ];

        $mainFloorIds = [];
        foreach ($floorData as $floor) {
            $mainFloorIds[] = DB::table('floors')->insertGetId(array_merge($floor, [
                'property_id' => $propertyId,
                'branch_id' => $branchId,
                'status' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]));
        }

        // Sea View Wing Floors
        $seaViewFloors = [];
        foreach (range(1, 3) as $i) {
            $seaViewFloors[] = DB::table('floors')->insertGetId([
                'property_id' => $propertyId,
                'branch_id' => $branchId,
                'building_id' => $seaViewWingId,
                'name' => "Sea View Floor {$i}",
                'number' => $i,
                'description' => "Sea View Wing - Level {$i}",
                'status' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // Garden Villa (single floor / ground level)
        $gardenFloorId = DB::table('floors')->insertGetId([
            'property_id' => $propertyId,
            'branch_id' => $branchId,
            'building_id' => $gardenVillaId,
            'name' => 'Garden Level',
            'number' => 0,
            'description' => 'Garden Villa standalone units',
            'status' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
