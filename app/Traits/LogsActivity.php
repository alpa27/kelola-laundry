<?php

namespace App\Traits;

use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

trait LogsActivity
{
    public function logActivity($activityType, $activityName, $description = null, $model = null, $oldValues = null, $newValues = null)
    {
        if (!Auth::check()) {
            return;
        }

        $request = request();
        
        ActivityLog::create([
            'user_id' => Auth::id(),
            'activity_type' => $activityType,
            'activity_name' => $activityName,
            'description' => $description,
            'model_type' => $model ? get_class($model) : null,
            'model_id' => $model ? $model->id : null,
            'old_values' => $oldValues,
            'new_values' => $newValues,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'url' => $request->fullUrl(),
            'method' => $request->method()
        ]);
    }

    public function logLogin()
    {
        $this->logActivity(
            'login',
            'Login',
            'User berhasil login ke sistem'
        );
    }

    public function logLogout()
    {
        $this->logActivity(
            'logout',
            'Logout',
            'User berhasil logout dari sistem'
        );
    }

    public function logCreate($model, $modelName)
    {
        $this->logActivity(
            'create',
            "Tambah {$modelName}",
            "Menambahkan {$modelName} baru",
            $model,
            null,
            $model->toArray()
        );
    }

    public function logUpdate($model, $modelName, $oldValues)
    {
        $this->logActivity(
            'update',
            "Update {$modelName}",
            "Mengupdate data {$modelName}",
            $model,
            $oldValues,
            $model->toArray()
        );
    }

    public function logDelete($model, $modelName)
    {
        $this->logActivity(
            'delete',
            "Hapus {$modelName}",
            "Menghapus {$modelName}",
            $model,
            $model->toArray(),
            null
        );
    }

    public function logView($model, $modelName)
    {
        $this->logActivity(
            'view',
            "Lihat {$modelName}",
            "Melihat detail {$modelName}",
            $model
        );
    }
}
