<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MonitorCheck extends Model
{
    protected $fillable = [
        'status',
        'status_code',
        'response_time',
        'error_message',
        'checked_at',

    ];

    public function monitor()
    {
        return $this->belongsTo(Monitor::class);
    }
}
