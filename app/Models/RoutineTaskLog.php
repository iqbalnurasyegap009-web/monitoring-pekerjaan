<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RoutineTaskLog extends Model
{
    protected $fillable = [
        'routine_task_id',
        'user_id',
        'activity_date',
        'note',
        'admin_note',
        'admin_id',
    ];

    protected $casts = [
        'activity_date' => 'date',
    ];

    public function routineTask()
    {
        return $this->belongsTo(RoutineTask::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function admin()
    {
        return $this->belongsTo(User::class, 'admin_id');
    }
}
