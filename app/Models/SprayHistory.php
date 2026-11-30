<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class SprayHistory extends Model
{
    protected $fillable = [
        'type',
        'trigger_mode',
        'triggered_by',
        'duration_seconds',
        'status',
        'leaf_condition',
        'soil_moisture',
        'notes',
        'sprayed_at',
    ];

    protected $casts = [
        'duration_seconds' => 'integer',
        'soil_moisture' => 'float',
        'sprayed_at' => 'datetime',
    ];

    protected static function booted(): void
    {
        $invalidate = static function (): void {
            Cache::forget('esp32_queued_sprays_snapshot');
            Cache::forget('esp32_pending_spray_counts');
            Cache::forget('pesticide_schedule_eval_snapshot');
            Cache::forget('dashboard_state_db_snapshot');
        };

        static::saved($invalidate);
        static::deleted($invalidate);
    }
}
