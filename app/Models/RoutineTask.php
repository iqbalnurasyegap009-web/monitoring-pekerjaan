<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Carbon\Carbon;

class RoutineTask extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'user_id',
        'created_by',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    /*
    |--------------------------------------------------------------------------
    | RELATIONSHIPS
    |--------------------------------------------------------------------------
    */

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function checks()
    {
        return $this->hasMany(RoutineTaskCheck::class);
    }

    // ✅ INI YANG HILANG
    public function logs()
    {
        return $this->hasMany(RoutineTaskLog::class);
    }

    /*
    |--------------------------------------------------------------------------
    | HELPERS
    |--------------------------------------------------------------------------
    */

    public function todayCheck()
    {
        return $this->hasOne(RoutineTaskCheck::class)
            ->whereDate('date', Carbon::today());
    }

    public function isCheckedToday(): bool
    {
        return (bool) $this->todayCheck?->is_checked;
    }
}
