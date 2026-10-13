<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ChangeIsRecommendedToEnumInMenuItemsTable extends Migration
{
    public function up(): void
    {
        Schema::table('menu_items', function (Blueprint $table) {
            if (Schema::hasColumn('menu_items', 'is_recommended')) {
                $table->string('is_recommended')->nullable()->default(null)->change();
            } else {
                $table->string('is_recommended')->nullable()->after('is_available');
            }
        });
    }

    public function down(): void
    {
        Schema::table('menu_items', function (Blueprint $table) {
            $table->dropColumn('is_recommended');
            $table->boolean('is_recommended')->default(false)->after('is_available');
        });
    }
}
