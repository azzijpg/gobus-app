<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QrPass extends Model
{
    protected $fillable = ['user_id', 'subscription_id', 'pass_code', 'is_active'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function subscription()
    {
        return $this->belongsTo(Subscription::class);
    }

    public function scanLogs()
    {
        return $this->hasMany(ScanLog::class);
    }
}
