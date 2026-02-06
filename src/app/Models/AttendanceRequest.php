<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AttendanceRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'attendance_id',
        'user_id',
        'requested_clock_in',
        'requested_clock_out',
        'status',
        'reason',
    ];

    public function attendance()
    {
        return $this->belongsTo(Attendance::class);
    }

    public function breaks()
    {
        return $this->hasMany(AttendanceRequestBreak::class);
    }

    public function requestBreaks()
    {
        return $this->hasMany(AttendanceRequestBreak::class, 'attendance_request_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
