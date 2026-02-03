<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BreakHistory extends Model
{
    use HasFactory;
    protected $fillable = [
        'break_id',
        'attendance_id',
        'before_break_start',
        'after_break_start',
        'before_break_end',
        'after_break_end',
        'actor_id',
        'actor_type',
        'note',
    ];

    protected $casts = [
        'before_break_start' => 'datetime',
        'after_break_start' => 'datetime',
        'before_break_end' => 'datetime',
        'after_break_end' => 'datetime',
    ];

    public function break()
    {
        return $this->belongsTo(BreakTime::class, 'break_id');
    }
}
