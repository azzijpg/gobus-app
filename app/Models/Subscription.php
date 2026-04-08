<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Subscription extends Model
{
    protected $fillable = [
        'user_id',
        'bus_route_id',
        'bus_company_id',
        'type',
        'price',
        'status',
        'origin_stop',
        'destination_stop',
        'purchased_at',
        'expires_at',
    ];

    protected function casts(): array
    {
        return [
            'purchased_at' => 'datetime',
            'expires_at' => 'datetime',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function busRoute()
    {
        return $this->belongsTo(BusRoute::class);
    }

    public function busCompany()
    {
        return $this->belongsTo(BusCompany::class);
    }

    public function payment()
    {
        return $this->hasOne(Payment::class);
    }

    public function qrPass()
    {
        return $this->hasOne(QrPass::class);
    }

    public function isExpired(): bool
    {
        return $this->expires_at && $this->expires_at->isPast();
    }

    public function getTypeLabelAttribute(): string
    {
        return match ($this->type) {
            'one_time' => 'One Time Pass',
            'one_day' => 'One Day Unlimited',
            'three_day' => 'Three Day Unlimited',
            default => $this->type,
        };
    }
}
