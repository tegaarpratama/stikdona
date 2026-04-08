<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    /** @use HasFactory<\Database\Factories\AttendanceFactory> */
    use HasFactory;

    protected $fillable = [
        'user_id',
        'shift_id',
        'location_id',
        'date',
        'checkin_time',
        'checkin_lat',
        'checkin_lng',
        'checkin_accuracy',
        'checkout_time',
        'checkout_lat',
        'checkout_lng',
        'checkout_accuracy',
        'status',
        'work_duration_minutes',
        'auto_flagged',
        'notes',
    ];
}
