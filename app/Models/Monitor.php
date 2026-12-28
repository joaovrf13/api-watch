<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Monitor extends Model
{
    protected $fillable = [
        'api_name',
        'url_api',
    ];

    public function checks()
    {
        return $this->hasMany(MonitorCheck::class);
    }
}
