<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $this->call([
            RolePermissionSeeder::class,
            PropertySeeder::class,
            RoomSeeder::class,
            GuestSeeder::class,
            EmployeeSeeder::class,
            MenuSeeder::class,
            AccountingSeeder::class,
            SettingSeeder::class,
        ]);
    }
}
