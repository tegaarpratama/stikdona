<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'employee_id',
        'shift_id',
        'name',
        'email',
        'password',
        'department',
        'position',
        'photo_url',
        'is_active',
        'must_change_password',
        'gaji_pokok',
        'tunjangan',
    ];

    public function shift()
    {
        return $this->belongsTo(Shift::class);
    }

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'is_active' => 'boolean',
            'must_change_password' => 'boolean',
        ];
    }

    public static function generateEmployeeId(): string
    {
        do {
            $number = mt_rand(100000, 999999);
            $employeeId = 'TSEL' . $number;
        } while (self::where('employee_id', $employeeId)->exists());

        return $employeeId;
    }

    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }

    public function permissions()
    {
        return $this->hasMany(Permission::class);
    }

    public function notifications()
    {
        return $this->hasMany(Notification::class);
    }
}
