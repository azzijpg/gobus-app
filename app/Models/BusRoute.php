<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BusRoute extends Model
{
    protected $fillable = ['name', 'origin', 'destination', 'base_price'];

    public function stops()
    {
        return $this->hasMany(RouteStop::class)->orderBy('stop_order');
    }

    public function companies()
    {
        return $this->belongsToMany(BusCompany::class, 'bus_company_route');
    }

    public function subscriptions()
    {
        return $this->hasMany(Subscription::class);
    }
}
