<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddModelFilesToMenuItemsTable extends Migration
{
    public function up(): void
    {
        Schema::table('menu_items', function (Blueprint $table) {
            // Tambahkan kolom untuk file model 3D
            $table->text('model_glb')->nullable()->after('nutrition'); // File .glb (Android/Web AR)
            $table->text('model_usdz')->nullable()->after('model_glb'); // File .usdz (iOS AR)
        });
    }

    public function down(): void
    {
        Schema::table('menu_items', function (Blueprint $table) {
            $table->dropColumn(['model_glb', 'model_usdz']);
        });
    }
}
