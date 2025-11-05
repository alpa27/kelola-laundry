<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ActivityLog extends Model
{
    protected $fillable = [
        'user_id',
        'activity_type',
        'activity_name',
        'description',
        'model_type',
        'model_id',
        'old_values',
        'new_values',
        'ip_address',
        'user_agent',
        'url',
        'method'
    ];

    protected $casts = [
        'old_values' => 'array',
        'new_values' => 'array',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function scopeRecent($query, $days = 7)
    {
        return $query->where('created_at', '>=', now()->subDays($days));
    }

    public function scopeByType($query, $type)
    {
        return $query->where('activity_type', $type);
    }

    public function scopeByUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    public function getActivityIconAttribute()
    {
        $icons = [
            'login' => 'fas fa-sign-in-alt',
            'logout' => 'fas fa-sign-out-alt',
            'create' => 'fas fa-plus-circle',
            'update' => 'fas fa-edit',
            'delete' => 'fas fa-trash',
            'view' => 'fas fa-eye',
            'export' => 'fas fa-download',
            'import' => 'fas fa-upload',
            'transaksi' => 'fas fa-receipt',
            'member' => 'fas fa-user',
            'paket' => 'fas fa-box',
            'outlet' => 'fas fa-store',
            'report' => 'fas fa-chart-bar',
            'payment' => 'fas fa-credit-card',
            'status' => 'fas fa-sync'
        ];

        return $icons[$this->activity_type] ?? 'fas fa-info-circle';
    }

    public function getActivityColorAttribute()
    {
        $colors = [
            'login' => 'success',
            'logout' => 'warning',
            'create' => 'primary',
            'update' => 'info',
            'delete' => 'danger',
            'view' => 'secondary',
            'export' => 'success',
            'import' => 'primary',
            'transaksi' => 'primary',
            'member' => 'info',
            'paket' => 'warning',
            'outlet' => 'success',
            'report' => 'dark',
            'payment' => 'success',
            'status' => 'info'
        ];

        return $colors[$this->activity_type] ?? 'secondary';
    }
}
