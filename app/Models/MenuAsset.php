<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MenuAsset extends Model
{
    use HasFactory;

    protected $fillable = [
        'menu_item_id',
        'file_name',
        'file_path',
        'file_type',
        'file_size',
        'mime_type',
    ];

    public function menuItem()
    {
        return $this->belongsTo(MenuItem::class);
    }
}
