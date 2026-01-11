<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Task extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'priority',
        'start_date',
        'deadline',
        'assigned_to',
        'status',
        'progress',
    ];

    protected $casts = [
        'progress'   => 'integer',
        'start_date'=> 'date',
        'deadline'  => 'date',
    ];

    // =========================
    // STATUS CONSTANT
    // =========================
    const STATUS_PENDING  = 'pending';
    const STATUS_PROGRESS = 'progress';
    const STATUS_DONE     = 'done';

    // =========================
    // PRIORITY CONSTANT
    // =========================
    const PRIORITY_LOW    = 'low';
    const PRIORITY_MEDIUM = 'medium';
    const PRIORITY_HIGH   = 'high';

    /**
     * Karyawan yang ditugaskan
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    /**
     * Log progress task
     */
    public function logs()
    {
        return $this->hasMany(TaskLog::class)->latest();
    }

    // =========================
    // HELPER
    // =========================

    public function isDone(): bool
    {
        return $this->status === self::STATUS_DONE;
    }

    public function isProgress(): bool
    {
        return $this->status === self::STATUS_PROGRESS;
    }
}
