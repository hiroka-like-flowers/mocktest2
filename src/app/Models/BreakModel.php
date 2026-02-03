<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BreakModel extends Model
{
    use HasFactory;
    protected $fillable = [
        'attendance_id',
        'break_start',
        'break_end',
    ];

    protected $casts = [
        'break_start' => 'datetime',
        'break_end' => 'datetime',
    ];

    protected $table = 'breaks';

    public function attendance()
    {
        return $this->belongsTo(Attendance::class);
    }

    public function histories()
    {
        return $this->hasMany(BreakHistory::class, 'break_id');
    }
}