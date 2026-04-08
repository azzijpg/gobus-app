<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RouteStop extends Model
{
    protected $fillable = ['bus_route_id', 'stop_name', 'stop_order'];

    public function route()
    {
        return $this->belongsTo(BusRoute::class, 'bus_route_id');
    }
}
