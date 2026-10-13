<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Price variants per menu item, e.g. Regular / Large or Single / Triple.
     * Shape: [{"label": ?string, "label_id": ?string, "price": int}, ...]
     * The existing `price` column keeps the first variant's price.
     */
    public function up(): void
    {
        Schema::table('menu_items', function (Blueprint $table) {
            $table->json('prices')->nullable()->after('price');
        });

        DB::table('menu_items')
            ->select(['id', 'price'])
            ->orderBy('id')
            ->chunkById(200, function ($rows) {
                foreach ($rows as $row) {
                    DB::table('menu_items')->where('id', $row->id)->update([
                        'prices' => json_encode([
                            ['label' => null, 'label_id' => null, 'price' => (int) $row->price],
                        ]),
                    ]);
                }
            });
    }

    public function down(): void
    {
        Schema::table('menu_items', function (Blueprint $table) {
            $table->dropColumn('prices');
        });
    }
};
