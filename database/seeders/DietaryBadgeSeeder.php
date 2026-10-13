<?php

namespace Database\Seeders;

use App\Models\DietaryBadge;
use Illuminate\Database\Seeder;

class DietaryBadgeSeeder extends Seeder
{
    public function run(): void
    {
        // Badge yang digunakan di template: V, VG, DF
        $badges = [
            ['code' => 'V', 'name' => 'Vegetarian', 'description' => 'No meat, poultry, or fish', 'color' => '#2E7D32'],
            ['code' => 'VG', 'name' => 'Vegan', 'description' => 'No animal products whatsoever', 'color' => '#1565C0'],
            ['code' => 'DF', 'name' => 'Dairy Free', 'description' => 'No milk, cheese, or dairy derivatives', 'color' => '#E65100'],
            ['code' => 'GF', 'name' => 'Gluten Free', 'description' => 'No wheat, barley, rye, or gluten', 'color' => '#7B1FA2'],
            ['code' => 'NF', 'name' => 'Nut Free', 'description' => 'No nuts or nut derivatives', 'color' => '#C62828'],
            ['code' => 'SF', 'name' => 'Soy Free', 'description' => 'No soy or soy derivatives', 'color' => '#0288D1'],
        ];

        foreach ($badges as $badge) {
            DietaryBadge::firstOrCreate(
                ['code' => $badge['code']], // UNIQUE field
                [
                    'name' => $badge['name'],
                    'description' => $badge['description'],
                    'color' => $badge['color'],
                    'is_active' => true,
                ]
            );
        }
    }
}
