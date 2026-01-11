<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class TaskLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'task_id',
        'user_id',
        'progress',
        'note',        // catatan karyawan
        'admin_note',  // catatan admin
        'admin_id',    // admin yang memberi catatan
    ];

    protected $casts = [
        'progress' => 'integer',
    ];

    /**
     * Task yang di-update
     */
    public function task()
    {
        return $this->belongsTo(Task::class);
    }

    /**
     * User (karyawan) yang melakukan update progress
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Admin yang memberi catatan
     */
    public function admin()
    {
        return $this->belongsTo(User::class, 'admin_id');
    }
}
