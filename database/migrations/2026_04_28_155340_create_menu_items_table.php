<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('menu_items', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->integer('price');

            // Nutrition info
            $table->integer('calories')->nullable();
            $table->integer('protein')->nullable();
            $table->integer('carbs')->nullable();

            // Status flags
            $table->boolean('is_active')->default(true);
            $table->boolean('is_available')->default(true);

            // Features (Sesuai Seeder: tanpa prefix 'is_')
            $table->boolean('chef_recommended')->default(false);
            $table->boolean('member_choice')->default(false);

            // Relation
            $table->foreignId('category_id')->nullable()->constrained('categories')->nullOnDelete();
            $table->enum('type', ['food', 'drink'])->default('food');

            // ⚠️ PENTING: Tambahkan ini untuk Soft Deletes
            $table->softDeletes();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('menu_items');
    }
};
