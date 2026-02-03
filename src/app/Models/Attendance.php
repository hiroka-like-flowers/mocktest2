<?php

namespace App\Models;

use Carbon\CarbonInterval;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\BreakModel;

class Attendance extends Model
{
    use HasFactory;
    protected $fillable = [
        'user_id',
        'work_date',
        'clock_in',
        'clock_out',
        'note',
        'status',
    ];

    protected $casts = [
        'clock_in' => 'datetime',
        'clock_out' => 'datetime',
        'work_date' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function breaks()
    {
        return $this->hasMany(BreakModel::class);
    }

    public function totalBreakMinutes()
    {
        return $this->breaks->whereNotNull('break_end')->sum(fn ($break) => $break->break_end->diffInMinutes($break->break_start));
    }

    public function actualWorkMinutes()
    {
        if (!$this->clock_in || !$this->clock_out) {
            return 0;
        }

        return $this->clock_out->diffInMinutes($this->clock_in) - $this->totalBreakMinutes();
    }

    public function getWorkTimeAttribute()
    {
        return CarbonInterval::minutes($this->actualWorkMinutes())->format('%H:%I');
    }

    public function getBreakTimeAttribute()
    {
        return CarbonInterval::minutes($this->totalBreakMinutes())->format('%H:%I');
    }

    public function histories()
    {
        return $this->hasMany(AttendanceHistory::class);
    }

    public function requests()
    {
        return $this->hasMany(AttendanceRequest::class);
    }
}
