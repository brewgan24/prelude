<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\DietaryBadge;
use App\Models\MenuItem;
use Illuminate\Database\Seeder;

class MenuItemSeeder extends Seeder
{
    public function run(): void
    {
        // Ambil kategori berdasarkan slug
        $foodCat = Category::firstOrCreate(['slug' => 'all-day-breakfast'], ['name' => 'All Day Breakfast', 'type' => 'food', 'is_active' => true]);
        $drinkCat = Category::firstOrCreate(['slug' => 'signature-coffee'], ['name' => 'Signature Coffee', 'type' => 'drink', 'is_active' => true]);

        // Ambil badge
        $vBadge = DietaryBadge::where('code', 'V')->first();
        $vgBadge = DietaryBadge::where('code', 'VG')->first();
        $dfBadge = DietaryBadge::where('code', 'DF')->first();

        $menuItems = [
            // Contoh data Food
            [
                'name' => 'B-Brekkie', 'slug' => 'b-brekkie',
                'description' => 'Eggs your way, sourdough, hashbrowns, sauteed mushrooms.',
                'price' => 75, 'is_active' => true, 'is_available' => true,
                'category_id' => $foodCat->id, 'type' => 'food',
                'is_recommended' => 'chef_recommendation',
                'diet_badges' => [],
            ],
            // Contoh data Drink
            [
                'name' => 'Americano', 'slug' => 'americano',
                'description' => 'Classic espresso with hot water.',
                'price' => 45, 'is_active' => true, 'is_available' => true,
                'category_id' => $drinkCat->id, 'type' => 'drink',
                'is_recommended' => null,
                'diet_badges' => [$vgBadge?->id, $dfBadge?->id],
            ],
        ];

        foreach ($menuItems as $itemData) {
            $dietBadges = $itemData['diet_badges'] ?? [];
            unset($itemData['diet_badges']); // Hapus dari array utama agar tidak bentrok saat create

            $menuItem = MenuItem::firstOrCreate(['slug' => $itemData['slug']], $itemData);

            if (! empty($dietBadges)) {
                $menuItem->dietaryBadges()->sync($dietBadges);
            }
        }
    }
}
