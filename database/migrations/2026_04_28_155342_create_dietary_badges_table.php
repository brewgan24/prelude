<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dietary_badges', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique(); // V, VG, DF, etc.
            $table->string('name');
            $table->text('description')->nullable();
            $table->string('color')->nullable(); // ← TAMBAHKAN INI untuk badge color
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dietary_badges');
    }
};
