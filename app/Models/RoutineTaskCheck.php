<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class RoutineTaskCheck extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $fillable = [
        'routine_task_id',
        'user_id',
        'date',
        'is_checked',
        'checked_at',
    ];

    protected $casts = [
        'date' => 'date',
        'is_checked' => 'boolean',
        'checked_at' => 'datetime',
    ];

    /*
    |--------------------------------------------------------------------------
    | RELATIONSHIPS
    |--------------------------------------------------------------------------
    */

    // Task rutin induk
    public function routineTask()
    {
        return $this->belongsTo(RoutineTask::class);
    }

    // Karyawan yang melakukan checklist
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
