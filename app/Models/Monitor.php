<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Monitor extends Model
{
    public function checks()
    {
        return $this->hasMany(MonitorCheck::class);
    }
}
