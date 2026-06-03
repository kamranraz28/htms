<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class GuestSeeder extends Seeder
{
    public function run(): void
    {
        $propertyId = DB::table('properties')->first()->id;

        // Guest Categories
        $categories = [
            ['name' => 'Individual', 'slug' => 'individual', 'description' => 'Regular individual guest', 'discount_percentage' => 0, 'is_active' => true],
            ['name' => 'Corporate', 'slug' => 'corporate', 'description' => 'Corporate/business guest', 'discount_percentage' => 10, 'is_active' => true],
            ['name' => 'Travel Agent', 'slug' => 'travel-agent', 'description' => 'Guest booked through travel agent', 'discount_percentage' => 5, 'is_active' => true],
            ['name' => 'VIP', 'slug' => 'vip', 'description' => 'VIP guest', 'discount_percentage' => 15, 'is_active' => true],
        ];

        $categoryIds = [];
        foreach ($categories as $cat) {
            $categoryIds[$cat['slug']] = DB::table('guest_categories')->insertGetId($cat);
        }

        // Guests
        $guests = [
            ['guest_id' => 'GST-00001', 'first_name' => 'Md. Abdur', 'last_name' => 'Rahim', 'email' => 'abdur.rahim@email.com', 'phone' => '+8801711000001', 'gender' => 'male', 'nationality' => 'Bangladeshi', 'address' => '42 Gulshan Avenue', 'city' => 'Dhaka', 'state' => 'Dhaka', 'zip' => '1212', 'country' => 'Bangladesh', 'id_type' => 'NID', 'id_number' => '1234567890', 'category' => 'corporate', 'is_vip' => false],
            ['guest_id' => 'GST-00002', 'first_name' => 'Fatima', 'last_name' => 'Begum', 'email' => 'fatima.b@email.com', 'phone' => '+8801711000002', 'gender' => 'female', 'nationality' => 'Bangladeshi', 'address' => '15 Banani Road', 'city' => 'Dhaka', 'state' => 'Dhaka', 'zip' => '1213', 'country' => 'Bangladesh', 'id_type' => 'NID', 'id_number' => '1234567891', 'category' => 'individual', 'is_vip' => false],
            ['guest_id' => 'GST-00003', 'first_name' => 'John', 'last_name' => 'Smith', 'email' => 'john.smith@example.com', 'phone' => '+8801711000003', 'gender' => 'male', 'nationality' => 'British', 'address' => '10 Downing Street', 'city' => 'London', 'state' => 'England', 'zip' => 'SW1A 2AA', 'country' => 'United Kingdom', 'id_type' => 'Passport', 'id_number' => 'P12345678', 'category' => 'vip', 'is_vip' => true],
            ['guest_id' => 'GST-00004', 'first_name' => 'Sarah', 'last_name' => 'Johnson', 'email' => 'sarah.j@example.com', 'phone' => '+8801711000004', 'gender' => 'female', 'nationality' => 'American', 'address' => '500 Park Avenue', 'city' => 'New York', 'state' => 'NY', 'zip' => '10022', 'country' => 'USA', 'id_type' => 'Passport', 'id_number' => 'P87654321', 'category' => 'individual', 'is_vip' => false],
            ['guest_id' => 'GST-00005', 'first_name' => 'Rajesh', 'last_name' => 'Sharma', 'email' => 'rajesh.s@example.com', 'phone' => '+8801711000005', 'gender' => 'male', 'nationality' => 'Indian', 'address' => 'Marine Drive, 45', 'city' => 'Mumbai', 'state' => 'Maharashtra', 'zip' => '400001', 'country' => 'India', 'id_type' => 'Passport', 'id_number' => 'P23456789', 'category' => 'corporate', 'is_vip' => false],
            ['guest_id' => 'GST-00006', 'first_name' => 'Lisa', 'last_name' => 'Wong', 'email' => 'lisa.w@example.com', 'phone' => '+8801711000006', 'gender' => 'female', 'nationality' => 'Singaporean', 'address' => '88 Orchard Road', 'city' => 'Singapore', 'state' => 'Singapore', 'zip' => '238899', 'country' => 'Singapore', 'id_type' => 'Passport', 'id_number' => 'P34567890', 'category' => 'vip', 'is_vip' => true],
            ['guest_id' => 'GST-00007', 'first_name' => 'Ahmed', 'last_name' => 'Hassan', 'email' => 'ahmed.h@email.com', 'phone' => '+8801711000007', 'gender' => 'male', 'nationality' => 'Bangladeshi', 'address' => '78 Elephant Road', 'city' => 'Dhaka', 'state' => 'Dhaka', 'zip' => '1205', 'country' => 'Bangladesh', 'id_type' => 'NID', 'id_number' => '1234567892', 'category' => 'individual', 'is_vip' => false],
            ['guest_id' => 'GST-00008', 'first_name' => 'Maria', 'last_name' => 'Garcia', 'email' => 'maria.g@example.com', 'phone' => '+8801711000008', 'gender' => 'female', 'nationality' => 'Spanish', 'address' => 'Calle Mayor 15', 'city' => 'Madrid', 'state' => 'Madrid', 'zip' => '28013', 'country' => 'Spain', 'id_type' => 'Passport', 'id_number' => 'P45678901', 'category' => 'individual', 'is_vip' => false],
            ['guest_id' => 'GST-00009', 'first_name' => 'Mohammed', 'last_name' => 'Ali', 'email' => 'mohammed.a@email.com', 'phone' => '+8801711000009', 'gender' => 'male', 'nationality' => 'Bangladeshi', 'address' => '56 Shantinagar', 'city' => 'Dhaka', 'state' => 'Dhaka', 'zip' => '1217', 'country' => 'Bangladesh', 'id_type' => 'NID', 'id_number' => '1234567893', 'category' => 'corporate', 'is_vip' => false],
            ['guest_id' => 'GST-00010', 'first_name' => 'Emily', 'last_name' => 'Brown', 'email' => 'emily.b@example.com', 'phone' => '+8801711000010', 'gender' => 'female', 'nationality' => 'Australian', 'address' => '42 George Street', 'city' => 'Sydney', 'state' => 'NSW', 'zip' => '2000', 'country' => 'Australia', 'id_type' => 'Passport', 'id_number' => 'P56789012', 'category' => 'vip', 'is_vip' => true],
            ['guest_id' => 'GST-00011', 'first_name' => 'Tanvir', 'last_name' => 'Hossain', 'email' => 'tanvir.h@email.com', 'phone' => '+8801711000011', 'gender' => 'male', 'nationality' => 'Bangladeshi', 'address' => '23 Uttara Sector 6', 'city' => 'Dhaka', 'state' => 'Dhaka', 'zip' => '1230', 'country' => 'Bangladesh', 'id_type' => 'NID', 'id_number' => '1234567894', 'category' => 'individual', 'is_vip' => false],
            ['guest_id' => 'GST-00012', 'first_name' => 'Chen', 'last_name' => 'Wei', 'email' => 'chen.w@example.com', 'phone' => '+8801711000012', 'gender' => 'male', 'nationality' => 'Chinese', 'address' => '88 Nanjing Road', 'city' => 'Shanghai', 'state' => 'Shanghai', 'zip' => '200001', 'country' => 'China', 'id_type' => 'Passport', 'id_number' => 'P67890123', 'category' => 'corporate', 'is_vip' => false],
            ['guest_id' => 'GST-00013', 'first_name' => 'Nadia', 'last_name' => 'Sultana', 'email' => 'nadia.s@email.com', 'phone' => '+8801711000013', 'gender' => 'female', 'nationality' => 'Bangladeshi', 'address' => '34 Dhanmondi 15', 'city' => 'Dhaka', 'state' => 'Dhaka', 'zip' => '1209', 'country' => 'Bangladesh', 'id_type' => 'NID', 'id_number' => '1234567895', 'category' => 'individual', 'is_vip' => false],
            ['guest_id' => 'GST-00014', 'first_name' => 'David', 'last_name' => 'Miller', 'email' => 'david.m@example.com', 'phone' => '+8801711000014', 'gender' => 'male', 'nationality' => 'German', 'address' => 'Unter den Linden 12', 'city' => 'Berlin', 'state' => 'Berlin', 'zip' => '10117', 'country' => 'Germany', 'id_type' => 'Passport', 'id_number' => 'P78901234', 'category' => 'vip', 'is_vip' => true],
            ['guest_id' => 'GST-00015', 'first_name' => 'Ayesha', 'last_name' => 'Khatun', 'email' => 'ayesha.k@email.com', 'phone' => '+8801711000015', 'gender' => 'female', 'nationality' => 'Bangladeshi', 'address' => '91 Mirpur Road', 'city' => 'Dhaka', 'state' => 'Dhaka', 'zip' => '1207', 'country' => 'Bangladesh', 'id_type' => 'NID', 'id_number' => '1234567896', 'category' => 'individual', 'is_vip' => false],
            ['guest_id' => 'GST-00016', 'first_name' => 'Yuki', 'last_name' => 'Tanaka', 'email' => 'yuki.t@example.com', 'phone' => '+8801711000016', 'gender' => 'female', 'nationality' => 'Japanese', 'address' => '5-2-1 Shinjuku', 'city' => 'Tokyo', 'state' => 'Tokyo', 'zip' => '160-0022', 'country' => 'Japan', 'id_type' => 'Passport', 'id_number' => 'P89012345', 'category' => 'vip', 'is_vip' => true],
            ['guest_id' => 'GST-00017', 'first_name' => 'Kamal', 'last_name' => 'Uddin', 'email' => 'kamal.u@email.com', 'phone' => '+8801711000017', 'gender' => 'male', 'nationality' => 'Bangladeshi', 'address' => '67 Kakrail', 'city' => 'Dhaka', 'state' => 'Dhaka', 'zip' => '1219', 'country' => 'Bangladesh', 'id_type' => 'NID', 'id_number' => '1234567897', 'category' => 'corporate', 'is_vip' => false],
            ['guest_id' => 'GST-00018', 'first_name' => 'Sophie', 'last_name' => 'Martin', 'email' => 'sophie.m@example.com', 'phone' => '+8801711000018', 'gender' => 'female', 'nationality' => 'French', 'address' => '15 Rue de Rivoli', 'city' => 'Paris', 'state' => 'Ile-de-France', 'zip' => '75001', 'country' => 'France', 'id_type' => 'Passport', 'id_number' => 'P90123456', 'category' => 'individual', 'is_vip' => false],
            ['guest_id' => 'GST-00019', 'first_name' => 'Hasan', 'last_name' => 'Mahmud', 'email' => 'hasan.m@email.com', 'phone' => '+8801711000019', 'gender' => 'male', 'nationality' => 'Bangladeshi', 'address' => '12 Bashundhara R/A', 'city' => 'Dhaka', 'state' => 'Dhaka', 'zip' => '1229', 'country' => 'Bangladesh', 'id_type' => 'NID', 'id_number' => '1234567898', 'category' => 'corporate', 'is_vip' => false],
            ['guest_id' => 'GST-00020', 'first_name' => 'Olivia', 'last_name' => 'Taylor', 'email' => 'olivia.t@example.com', 'phone' => '+8801711000020', 'gender' => 'female', 'nationality' => 'Canadian', 'address' => '100 Queen Street', 'city' => 'Toronto', 'state' => 'Ontario', 'zip' => 'M5H 2N2', 'country' => 'Canada', 'id_type' => 'Passport', 'id_number' => 'P01234567', 'category' => 'vip', 'is_vip' => true],
        ];

        $nationalities = ['Bangladeshi', 'British', 'American', 'Indian', 'Singaporean', 'Spanish', 'Australian', 'Chinese', 'German', 'Japanese', 'French', 'Canadian'];

        foreach ($guests as $g) {
            $categorySlug = $g['category'];
            unset($g['category']);
            DB::table('guests')->insert(array_merge($g, [
                'property_id' => $propertyId,
                'guest_category_id' => $categoryIds[$categorySlug],
                'date_of_birth' => now()->subYears(rand(20, 65))->subDays(rand(0, 365)),
                'is_blacklisted' => false,
                'total_visits' => rand(0, 20),
                'total_spent' => rand(0, 200000),
                'last_visit' => now()->subDays(rand(0, 180)),
                'preferences' => json_encode([
                    'smoking' => (bool)rand(0, 1),
                    'floor_preference' => ['low', 'high'][rand(0, 1)],
                    'bed_type' => ['single', 'double', 'king'][rand(0, 2)],
                ]),
                'created_at' => now()->subDays(rand(0, 365)),
                'updated_at' => now(),
            ]));
        }
    }
}
