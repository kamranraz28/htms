<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MenuSeeder extends Seeder
{
    public function run(): void
    {
        $propertyId = DB::table('properties')->first()->id;
        $branchId = DB::table('branches')->first()->id;

        // Outlets
        $mainRestId = DB::table('outlets')->insertGetId([
            'property_id' => $propertyId,
            'branch_id' => $branchId,
            'name' => 'The Saffron Restaurant',
            'code' => 'MAIN-REST',
            'type' => 'restaurant',
            'description' => 'Multi-cuisine fine dining restaurant serving breakfast, lunch, and dinner',
            'phone' => '+880-2-1234567 Ext. 101',
            'email' => 'saffron@sksinn.com',
            'floor' => 'Ground Floor',
            'capacity' => 120,
            'is_active' => true,
            'settings' => json_encode(['service_charge_percent' => 10, 'vat_percent' => 5]),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $poolBarId = DB::table('outlets')->insertGetId([
            'property_id' => $propertyId,
            'branch_id' => $branchId,
            'name' => 'Poolside Bar & Grill',
            'code' => 'POOL-BAR',
            'type' => 'bar',
            'description' => 'Casual poolside bar and grill with light snacks and beverages',
            'phone' => '+880-2-1234567 Ext. 102',
            'email' => 'poolbar@sksinn.com',
            'floor' => 'Ground Floor',
            'capacity' => 50,
            'is_active' => true,
            'settings' => json_encode(['service_charge_percent' => 10, 'vat_percent' => 5]),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Tables for Main Restaurant
        $mainRestTables = [];
        for ($i = 1; $i <= 20; $i++) {
            $cap = rand(2, 8);
            $mainRestTables[] = [
                'outlet_id' => $mainRestId,
                'table_number' => (string)$i,
                'name' => "Table {$i}",
                'capacity' => $cap,
                'min_capacity' => 1,
                'section' => ['Indoor', 'Terrace', 'Window'][rand(0, 2)],
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }
        DB::table('tables')->insert($mainRestTables);

        // Tables for Pool Bar
        $poolBarTables = [];
        for ($i = 1; $i <= 8; $i++) {
            $poolBarTables[] = [
                'outlet_id' => $poolBarId,
                'table_number' => "PB{$i}",
                'name' => "Pool Table {$i}",
                'capacity' => 4,
                'min_capacity' => 1,
                'section' => 'Poolside',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }
        DB::table('tables')->insert($poolBarTables);

        // Menu Categories for Main Restaurant
        $restCategories = [
            ['name' => 'Appetizers', 'sort_order' => 1],
            ['name' => 'Soups & Salads', 'sort_order' => 2],
            ['name' => 'Main Course - Bangladeshi', 'sort_order' => 3],
            ['name' => 'Main Course - Indian', 'sort_order' => 4],
            ['name' => 'Main Course - Chinese', 'sort_order' => 5],
            ['name' => 'Main Course - Continental', 'sort_order' => 6],
            ['name' => 'Biryani & Rice Specialties', 'sort_order' => 7],
            ['name' => 'Breads & Tandoor', 'sort_order' => 8],
            ['name' => 'Desserts', 'sort_order' => 9],
            ['name' => 'Beverages', 'sort_order' => 10],
        ];

        $restCatIds = [];
        foreach ($restCategories as $rc) {
            $restCatIds[$rc['name']] = DB::table('menu_categories')->insertGetId([
                'outlet_id' => $mainRestId,
                'property_id' => $propertyId,
                'name' => $rc['name'],
                'slug' => str()->slug($rc['name']),
                'sort_order' => $rc['sort_order'],
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // Menu Categories for Pool Bar
        $barCategories = [
            ['name' => 'Grill & BBQ', 'sort_order' => 1],
            ['name' => 'Light Bites', 'sort_order' => 2],
            ['name' => 'Cocktails & Mocktails', 'sort_order' => 3],
            ['name' => 'Beer & Wine', 'sort_order' => 4],
            ['name' => 'Soft Drinks & Juices', 'sort_order' => 5],
        ];

        $barCatIds = [];
        foreach ($barCategories as $bc) {
            $barCatIds[$bc['name']] = DB::table('menu_categories')->insertGetId([
                'outlet_id' => $poolBarId,
                'property_id' => $propertyId,
                'name' => $bc['name'],
                'slug' => str()->slug($bc['name']),
                'sort_order' => $bc['sort_order'],
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // Menu Items - Main Restaurant
        $restItems = [
            ['cat' => 'Appetizers', 'name' => 'Spring Rolls (Veg)', 'price' => 350, 'cost' => 150, 'veg' => true, 'sig' => false, 'time' => 10],
            ['cat' => 'Appetizers', 'name' => 'Spring Rolls (Chicken)', 'price' => 420, 'cost' => 200, 'veg' => false, 'sig' => false, 'time' => 12],
            ['cat' => 'Appetizers', 'name' => 'Chicken Satay Skewers', 'price' => 550, 'cost' => 250, 'veg' => false, 'sig' => true, 'time' => 15],
            ['cat' => 'Appetizers', 'name' => 'Fish Fingers', 'price' => 480, 'cost' => 220, 'veg' => false, 'sig' => false, 'time' => 12],
            ['cat' => 'Appetizers', 'name' => 'Samosa (Beef)', 'price' => 300, 'cost' => 120, 'veg' => false, 'sig' => false, 'time' => 8],
            ['cat' => 'Appetizers', 'name' => 'Onion Rings', 'price' => 280, 'cost' => 100, 'veg' => true, 'sig' => false, 'time' => 8],
            ['cat' => 'Soups & Salads', 'name' => 'Hot & Sour Soup', 'price' => 350, 'cost' => 120, 'veg' => false, 'sig' => false, 'time' => 10],
            ['cat' => 'Soups & Salads', 'name' => 'Tom Yum Soup', 'price' => 420, 'cost' => 180, 'veg' => false, 'sig' => false, 'time' => 12],
            ['cat' => 'Soups & Salads', 'name' => 'Caesar Salad', 'price' => 450, 'cost' => 180, 'veg' => true, 'sig' => false, 'time' => 8],
            ['cat' => 'Soups & Salads', 'name' => 'Greek Salad', 'price' => 480, 'cost' => 200, 'veg' => true, 'sig' => false, 'time' => 8],
            ['cat' => 'Main Course - Bangladeshi', 'name' => 'Kacchi Biryani', 'price' => 650, 'cost' => 250, 'veg' => false, 'sig' => true, 'time' => 25],
            ['cat' => 'Main Course - Bangladeshi', 'name' => 'Beef Rezala', 'price' => 550, 'cost' => 250, 'veg' => false, 'sig' => false, 'time' => 20],
            ['cat' => 'Main Course - Bangladeshi', 'name' => 'Chicken Korma', 'price' => 500, 'cost' => 220, 'veg' => false, 'sig' => false, 'time' => 20],
            ['cat' => 'Main Course - Bangladeshi', 'name' => 'Ilish Paturi', 'price' => 750, 'cost' => 350, 'veg' => false, 'sig' => true, 'time' => 25],
            ['cat' => 'Main Course - Bangladeshi', 'name' => 'Daal', 'price' => 250, 'cost' => 80, 'veg' => true, 'sig' => false, 'time' => 10],
            ['cat' => 'Main Course - Indian', 'name' => 'Butter Chicken', 'price' => 580, 'cost' => 250, 'veg' => false, 'sig' => false, 'time' => 20],
            ['cat' => 'Main Course - Indian', 'name' => 'Palak Paneer', 'price' => 450, 'cost' => 180, 'veg' => true, 'sig' => false, 'time' => 15],
            ['cat' => 'Main Course - Indian', 'name' => 'Chicken Tikka Masala', 'price' => 600, 'cost' => 260, 'veg' => false, 'sig' => false, 'time' => 20],
            ['cat' => 'Main Course - Chinese', 'name' => 'Kung Pao Chicken', 'price' => 580, 'cost' => 250, 'veg' => false, 'sig' => false, 'time' => 15],
            ['cat' => 'Main Course - Chinese', 'name' => 'Fried Rice (Veg)', 'price' => 380, 'cost' => 140, 'veg' => true, 'sig' => false, 'time' => 12],
            ['cat' => 'Main Course - Chinese', 'name' => 'Chow Mein (Chicken)', 'price' => 450, 'cost' => 190, 'veg' => false, 'sig' => false, 'time' => 12],
            ['cat' => 'Main Course - Continental', 'name' => 'Grilled Salmon', 'price' => 950, 'cost' => 450, 'veg' => false, 'sig' => true, 'time' => 25],
            ['cat' => 'Main Course - Continental', 'name' => 'Beef Steak', 'price' => 850, 'cost' => 400, 'veg' => false, 'sig' => false, 'time' => 22],
            ['cat' => 'Main Course - Continental', 'name' => 'Spaghetti Carbonara', 'price' => 520, 'cost' => 200, 'veg' => false, 'sig' => false, 'time' => 15],
            ['cat' => 'Biryani & Rice', 'name' => 'Chicken Biryani', 'price' => 480, 'cost' => 200, 'veg' => false, 'sig' => false, 'time' => 20],
            ['cat' => 'Breads & Tandoor', 'name' => 'Garlic Naan', 'price' => 120, 'cost' => 30, 'veg' => true, 'sig' => false, 'time' => 8],
            ['cat' => 'Breads & Tandoor', 'name' => 'Tandoori Roti', 'price' => 80, 'cost' => 20, 'veg' => true, 'sig' => false, 'time' => 8],
            ['cat' => 'Desserts', 'name' => 'Gulab Jamun', 'price' => 250, 'cost' => 80, 'veg' => true, 'sig' => false, 'time' => 5],
            ['cat' => 'Desserts', 'name' => 'Firni', 'price' => 200, 'cost' => 60, 'veg' => true, 'sig' => false, 'time' => 5],
            ['cat' => 'Desserts', 'name' => 'Chocolate Brownie', 'price' => 350, 'cost' => 150, 'veg' => true, 'sig' => false, 'time' => 10],
            ['cat' => 'Desserts', 'name' => 'Ice Cream Sundae', 'price' => 300, 'cost' => 100, 'veg' => true, 'sig' => false, 'time' => 5],
            ['cat' => 'Beverages', 'name' => 'Masala Chai', 'price' => 150, 'cost' => 30, 'veg' => true, 'sig' => false, 'time' => 5],
            ['cat' => 'Beverages', 'name' => 'Filter Coffee', 'price' => 200, 'cost' => 50, 'veg' => true, 'sig' => false, 'time' => 5],
            ['cat' => 'Beverages', 'name' => 'Fresh Lime Soda', 'price' => 180, 'cost' => 40, 'veg' => true, 'sig' => false, 'time' => 3],
            ['cat' => 'Beverages', 'name' => 'Mango Lassi', 'price' => 250, 'cost' => 70, 'veg' => true, 'sig' => false, 'time' => 5],
        ];

        foreach ($restItems as $i) {
            $catName = $i['cat'];
            // Find the actual category slug/id from our created categories
            $categoryKey = null;
            foreach ($restCatIds as $key => $id) {
                if (str_contains($key, $catName) || str_contains($catName, $key)) {
                    $categoryKey = $key;
                    break;
                }
            }
            // Fallback: find by partial match
            if (!$categoryKey) {
                foreach ($restCatIds as $key => $id) {
                    if (str_contains($catName, explode(' - ', $key)[0] ?? $key)) {
                        $categoryKey = $key;
                        break;
                    }
                }
            }

            DB::table('menu_items')->insert([
                'outlet_id' => $mainRestId,
                'category_id' => $categoryKey ? $restCatIds[$categoryKey] : $restCatIds['Appetizers'],
                'property_id' => $propertyId,
                'name' => $i['name'],
                'slug' => str()->slug($i['name']),
                'description' => "Delicious {$i['name']} prepared by our expert chefs",
                'short_description' => substr($i['name'], 0, 50),
                'price' => $i['price'],
                'cost_price' => $i['cost'],
                'tax_type' => 'exclusive',
                'tax_percentage' => 5.00,
                'vat_percentage' => 5.00,
                'preparation_time' => $i['time'],
                'is_vegetarian' => $i['veg'],
                'is_vegan' => false,
                'is_spicy' => (bool)rand(0, 1),
                'is_signature' => $i['sig'],
                'is_available' => true,
                'sort_order' => 0,
                'ingredients' => json_encode([$i['name']]),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // Menu Items - Pool Bar
        $barItems = [
            ['cat' => 'Grill & BBQ', 'name' => 'Grilled Chicken Skewers', 'price' => 450, 'cost' => 200, 'veg' => false, 'time' => 15],
            ['cat' => 'Grill & BBQ', 'name' => 'BBQ Ribs', 'price' => 750, 'cost' => 350, 'veg' => false, 'time' => 25],
            ['cat' => 'Grill & BBQ', 'name' => 'Tandoori Chicken', 'price' => 550, 'cost' => 250, 'veg' => false, 'time' => 20],
            ['cat' => 'Grill & BBQ', 'name' => 'Grilled Prawns', 'price' => 850, 'cost' => 400, 'veg' => false, 'time' => 15],
            ['cat' => 'Light Bites', 'name' => 'French Fries', 'price' => 250, 'cost' => 80, 'veg' => true, 'time' => 8],
            ['cat' => 'Light Bites', 'name' => 'Chicken Wings', 'price' => 380, 'cost' => 160, 'veg' => false, 'time' => 12],
            ['cat' => 'Light Bites', 'name' => 'Club Sandwich', 'price' => 350, 'cost' => 140, 'veg' => false, 'time' => 10],
            ['cat' => 'Light Bites', 'name' => 'Nachos with Cheese', 'price' => 320, 'cost' => 120, 'veg' => true, 'time' => 8],
            ['cat' => 'Cocktails & Mocktails', 'name' => 'Mojito', 'price' => 450, 'cost' => 120, 'veg' => true, 'time' => 5],
            ['cat' => 'Cocktails & Mocktails', 'name' => 'Margarita', 'price' => 500, 'cost' => 150, 'veg' => true, 'time' => 5],
            ['cat' => 'Cocktails & Mocktails', 'name' => 'Piña Colada', 'price' => 550, 'cost' => 160, 'veg' => true, 'time' => 5],
            ['cat' => 'Cocktails & Mocktails', 'name' => 'Virgin Mary', 'price' => 350, 'cost' => 80, 'veg' => true, 'time' => 3],
            ['cat' => 'Beer & Wine', 'name' => 'Local Beer (Bottle)', 'price' => 250, 'cost' => 100, 'veg' => true, 'time' => 2],
            ['cat' => 'Beer & Wine', 'name' => 'Imported Beer', 'price' => 450, 'cost' => 200, 'veg' => true, 'time' => 2],
            ['cat' => 'Beer & Wine', 'name' => 'House Wine (Glass)', 'price' => 550, 'cost' => 250, 'veg' => true, 'time' => 2],
            ['cat' => 'Soft Drinks & Juices', 'name' => 'Coca Cola', 'price' => 120, 'cost' => 30, 'veg' => true, 'time' => 1],
            ['cat' => 'Soft Drinks & Juices', 'name' => 'Fresh Orange Juice', 'price' => 250, 'cost' => 80, 'veg' => true, 'time' => 3],
            ['cat' => 'Soft Drinks & Juices', 'name' => 'Coconut Water', 'price' => 200, 'cost' => 60, 'veg' => true, 'time' => 2],
            ['cat' => 'Soft Drinks & Juices', 'name' => 'Mineral Water', 'price' => 80, 'cost' => 20, 'veg' => true, 'time' => 1],
        ];

        foreach ($barItems as $i) {
            DB::table('menu_items')->insert([
                'outlet_id' => $poolBarId,
                'category_id' => $barCatIds[$i['cat']],
                'property_id' => $propertyId,
                'name' => $i['name'],
                'slug' => str()->slug($i['name']),
                'description' => "Refreshing {$i['name']} at the poolside",
                'short_description' => substr($i['name'], 0, 50),
                'price' => $i['price'],
                'cost_price' => $i['cost'],
                'tax_type' => 'exclusive',
                'tax_percentage' => 5.00,
                'vat_percentage' => 5.00,
                'preparation_time' => $i['time'],
                'is_vegetarian' => $i['veg'],
                'is_available' => true,
                'sort_order' => 0,
                'ingredients' => json_encode([$i['name']]),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
