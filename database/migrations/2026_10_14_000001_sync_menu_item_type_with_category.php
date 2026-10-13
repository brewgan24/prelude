<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * The admin form never saved `menu_items.type`, so every item defaulted to "food".
     * Copy the real type from each item's category.
     */
    public function up(): void
    {
        DB::table('menu_items')
            ->whereExists(fn ($query) => $query->select(DB::raw(1))
                ->from('categories')
                ->whereColumn('categories.id', 'menu_items.category_id'))
            ->update([
                'type' => DB::raw('(select categories.type from categories where categories.id = menu_items.category_id)'),
            ]);
    }

    public function down(): void
    {
        // Data fix only; the previous (wrong) values are not restored.
    }
};
