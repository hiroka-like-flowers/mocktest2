<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AttendanceHistory extends Model
{
    use HasFactory;
    protected $fillable = [
        'attendance_id',
        'before_clock_in',
        'after_clock_in',
        'before_clock_out',
        'after_clock_out',
        'actor_id',
        'actor_type',
        'note',
    ];

    protected $casts = [
        'before_clock_in' => 'datetime',
        'after_clock_in' => 'datetime',
        'before_clock_out' => 'datetime',
        'after_clock_out' => 'datetime',
    ];

    public function attendance()
    {
        return $this->belongsTo(Attendance::class);
    }
}
