<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddModelFilesToMenuItemsTable extends Migration
{
    public function up(): void
    {
        // Kolom bisa sudah ada pada database yang dibuat sebelum migrasi ini tercatat.
        if (! Schema::hasColumn('menu_items', 'model_glb')) {
            Schema::table('menu_items', function (Blueprint $table) {
                $table->text('model_glb')->nullable()->after('nutrition'); // File .glb (Android/Web AR)
            });
        }

        if (! Schema::hasColumn('menu_items', 'model_usdz')) {
            Schema::table('menu_items', function (Blueprint $table) {
                $table->text('model_usdz')->nullable()->after('model_glb'); // File .usdz (iOS AR)
            });
        }
    }

    public function down(): void
    {
        $columns = array_values(array_filter(
            ['model_glb', 'model_usdz'],
            fn (string $column): bool => Schema::hasColumn('menu_items', $column),
        ));

        if ($columns === []) {
            return;
        }

        Schema::table('menu_items', function (Blueprint $table) use ($columns) {
            $table->dropColumn($columns);
        });
    }
}
