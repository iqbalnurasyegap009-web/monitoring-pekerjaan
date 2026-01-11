<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PushToken extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'token',
        'device',
        // 'device_id', // kalau nanti kamu tambah di migration
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
