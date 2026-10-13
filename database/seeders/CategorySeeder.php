<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        // ✅ Gunakan firstOrCreate: cek dulu, jika ada skip, jika tidak ada baru insert
        Category::firstOrCreate(
            ['slug' => 'food'], // Kondisi pencarian (UNIQUE field)
            [ // Data yang akan di-insert JIKA tidak ditemukan
                'name' => 'Food',
                'is_active' => true,
                'type' => 'food',
            ]
        );

        Category::firstOrCreate(
            ['slug' => 'drinks'],
            [
                'name' => 'Drinks',
                'is_active' => true,
                'type' => 'drink',
            ]
        );

        // 💡 Tambahkan kategori lain sesuai template BWork Bali
        $categories = [
            // Food
            ['name' => 'All Day Breakfast', 'slug' => 'all-day-breakfast', 'type' => 'food'],
            ['name' => 'Smoothie Bowl', 'slug' => 'smoothie-bowl', 'type' => 'food'],
            ['name' => 'Mains', 'slug' => 'mains', 'type' => 'food'],
            ['name' => 'Salad', 'slug' => 'salad', 'type' => 'food'],
            ['name' => 'Sandwiches', 'slug' => 'sandwiches', 'type' => 'food'],
            ['name' => 'Bites', 'slug' => 'bites', 'type' => 'food'],
            ['name' => 'All-day Menu', 'slug' => 'all-day-menu', 'type' => 'food'],
            ['name' => 'MYOB', 'slug' => 'myob', 'type' => 'food'],
            // Drink
            ['name' => 'Signature Coffee', 'slug' => 'signature-coffee', 'type' => 'drink'],
            ['name' => 'Coffee', 'slug' => 'coffee', 'type' => 'drink'],
            ['name' => 'Non-Coffee', 'slug' => 'non-coffee', 'type' => 'drink'],
            ['name' => 'Fresh Juices', 'slug' => 'fresh-juices', 'type' => 'drink'],
            ['name' => 'Others', 'slug' => 'others', 'type' => 'drink'],
            ['name' => 'Desserts', 'slug' => 'desserts', 'type' => 'drink'],
            ['name' => 'Pastry', 'slug' => 'pastry', 'type' => 'drink'],
            ['name' => 'Sweetooth', 'slug' => 'sweetooth', 'type' => 'drink'],
        ];

        foreach ($categories as $cat) {
            Category::firstOrCreate(
                ['slug' => $cat['slug']],
                [
                    'name' => $cat['name'],
                    'type' => $cat['type'],
                    'is_active' => true,
                    'description' => null,
                ]
            );
        }

        // Terjemahan Indonesia (hanya diisi bila masih kosong agar tidak menimpa editan admin)
        $indonesianNames = [
            'food' => 'Makanan',
            'drinks' => 'Minuman',
            'all-day-breakfast' => 'Sarapan Sepanjang Hari',
            'smoothie-bowl' => 'Smoothie Bowl',
            'mains' => 'Hidangan Utama',
            'salad' => 'Salad',
            'sandwiches' => 'Sandwich',
            'bites' => 'Camilan',
            'all-day-menu' => 'Menu Sepanjang Hari',
            'myob' => 'MYOB',
            'signature-coffee' => 'Kopi Signature',
            'coffee' => 'Kopi',
            'non-coffee' => 'Non-Kopi',
            'fresh-juices' => 'Jus Segar',
            'others' => 'Lainnya',
            'desserts' => 'Hidangan Penutup',
            'pastry' => 'Pastri',
            'sweetooth' => 'Manis-manis',
        ];

        foreach ($indonesianNames as $slug => $nameId) {
            Category::where('slug', $slug)
                ->whereNull('name_id')
                ->update(['name_id' => $nameId]);
        }
    }
}
