<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Sub category for items in the MYOB (Make Your Own Breakfast) category.
     * Values are backed by App\Enums\MyobSubCategory.
     */
    public function up(): void
    {
        Schema::table('menu_items', function (Blueprint $table) {
            $table->string('sub_category', 32)->nullable()->after('category_id')->index();
        });
    }

    public function down(): void
    {
        Schema::table('menu_items', function (Blueprint $table) {
            $table->dropIndex(['sub_category']);
            $table->dropColumn('sub_category');
        });
    }
};
