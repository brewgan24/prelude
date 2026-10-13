<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Urutan penting: badges & categories dulu, baru menu items
        $this->call([
            DietaryBadgeSeeder::class,
            CategorySeeder::class,
            // MenuItemSeeder::class,
        ]);
    }
}
