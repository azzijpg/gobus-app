<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BusCompany extends Model
{
    protected $fillable = ['name', 'code', 'description'];

    public function routes()
    {
        return $this->belongsToMany(BusRoute::class, 'bus_company_route');
    }
}
