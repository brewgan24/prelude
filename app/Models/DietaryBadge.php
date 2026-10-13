<?php

namespace App\Models;

use App\Models\Concerns\FlushesMenuCache;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DietaryBadge extends Model
{
    use FlushesMenuCache, HasFactory;

    protected $fillable = ['name', 'code', 'color'];

    public function menuItems()
    {
        return $this->belongsToMany(MenuItem::class, 'dietary_badge_menu_item');
    }
}
