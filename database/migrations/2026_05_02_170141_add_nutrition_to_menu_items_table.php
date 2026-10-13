<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddNutritionToMenuItemsTable extends Migration
{
    public function up(): void
    {
        Schema::table('menu_items', function (Blueprint $table) {
            // Tambahkan kolom nutrition dengan tipe TEXT (karena SQLite tidak mendukung JSON)
            $table->text('nutrition')->nullable()->after('is_active');
        });
    }

    public function down(): void
    {
        Schema::table('menu_items', function (Blueprint $table) {
            $table->dropColumn('nutrition');
        });
    }
}
