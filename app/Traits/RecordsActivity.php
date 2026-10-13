<?php

namespace App\Traits;

use App\Models\ActivityLog;
use Illuminate\Support\Facades\Auth;

trait RecordsActivity
{
    // Fungsi ini akan otomatis berjalan saat model dipanggil
    protected static function bootRecordsActivity()
    {
        // Mencatat saat data baru dibuat
        static::created(function ($model) {
            $model->logActivity('created');
        });

        // Mencatat saat data diubah
        static::updated(function ($model) {
            $model->logActivity('updated');
        });

        // Mencatat saat data dihapus
        static::deleted(function ($model) {
            $model->logActivity('deleted');
        });
    }

    // Logika penyimpanan ke database
    protected function logActivity(string $action)
    {
        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => $action,
            'model_type' => class_basename($this),
            'model_id' => $this->id,
            // Opsional: Kamu bisa mengambil nama menu untuk ditaruh di details
            'details' => $this->name ?? null,
        ]);
    }
}
