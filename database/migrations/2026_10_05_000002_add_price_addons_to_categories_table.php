<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Optional price add-ons that apply to every item in the category,
     * e.g. Coffee: Large +5k. Shape: [{"label": string, "label_id": ?string, "price": int}, ...]
     */
    public function up(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            $table->json('price_addons')->nullable()->after('icon');
        });
    }

    public function down(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            $table->dropColumn('price_addons');
        });
    }
};
