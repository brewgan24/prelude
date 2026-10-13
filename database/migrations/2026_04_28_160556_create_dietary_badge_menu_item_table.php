<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDietaryBadgeMenuItemTable extends Migration
{
    public function up()
    {
        Schema::create('dietary_badge_menu_item', function (Blueprint $table) {
            $table->id();
            $table->foreignId('menu_item_id')->constrained()->onDelete('cascade');
            $table->foreignId('dietary_badge_id')->constrained()->onDelete('cascade');
            $table->timestamps();
            $table->unique(['menu_item_id', 'dietary_badge_id']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('dietary_badge_menu_item');
    }
}
