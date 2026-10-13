<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * - calories / protein / carbs  → replaced by the `nutrition` JSON column
     * - chef_recommended / member_choice → replaced by `is_recommended`
     */
    public function up(): void
    {
        Schema::table('menu_items', function (Blueprint $table) {
            $table->dropColumn(['calories', 'protein', 'carbs', 'chef_recommended', 'member_choice']);
        });
    }

    public function down(): void
    {
        Schema::table('menu_items', function (Blueprint $table) {
            $table->integer('calories')->nullable();
            $table->integer('protein')->nullable();
            $table->integer('carbs')->nullable();
            $table->boolean('chef_recommended')->default(false);
            $table->boolean('member_choice')->default(false);
        });
    }
};
