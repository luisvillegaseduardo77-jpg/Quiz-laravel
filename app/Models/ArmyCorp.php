<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Soldier;

class ArmyCorp extends Model
{
    public function soldiers()
    {
        return $this->hasMany(Soldier::class);
    }
}
