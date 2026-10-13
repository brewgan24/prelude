<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class ActivityLog extends Model
{
    protected $fillable = ['user_id', 'action', 'model_type', 'model_id', 'details'];

    // Relasi ke tabel users untuk mengambil nama admin
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public static function actionLabel(string $action): string
    {
        $key = 'admin.activity.actions.'.$action;

        return trans()->has($key) ? __($key) : $action;
    }

    public static function modelLabel(string $modelType): string
    {
        $key = 'admin.models.'.Str::snake($modelType);

        return trans()->has($key) ? __($key) : $modelType;
    }
}
