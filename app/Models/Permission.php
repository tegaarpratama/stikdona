<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Permission extends Model
{
    protected $fillable = [
        'user_id', 'leave_date', 'end_date', 'leave_type', 
        'reason', 'attachment_url', 'status', 'reviewed_by', 
        'reviewed_at', 'rejection_reason'
    ];

    protected $casts = [
        'leave_date' => 'date',
        'end_date' => 'date',
        'reviewed_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
