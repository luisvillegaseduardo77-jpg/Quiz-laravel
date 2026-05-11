<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Soldier;
class Service extends Model
{
    public function soldiers()
    {
        return $this->belongsToMany(Soldier::class, 'soldier_services');
    }
}
