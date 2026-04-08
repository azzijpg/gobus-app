<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable implements MustVerifyEmail
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'phone',
        'age',
        'gender',
        'assigned_route_id',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function isPassenger(): bool
    {
        return $this->role === 'passenger';
    }

    public function isConductor(): bool
    {
        return $this->role === 'conductor';
    }

    public function subscriptions()
    {
        return $this->hasMany(Subscription::class);
    }

    public function activeSubscription()
    {
        return $this->hasOne(Subscription::class)->where('status', 'active')->latest();
    }

    public function assignedRoute()
    {
        return $this->belongsTo(BusRoute::class, 'assigned_route_id');
    }

    public function scanLogs()
    {
        return $this->hasMany(ScanLog::class, 'conductor_id');
    }

    public function qrPasses()
    {
        return $this->hasMany(QrPass::class);
    }
}
