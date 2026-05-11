<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Service;
use App\Models\ArmyCorp;
use App\Models\Quarter;

class Soldier extends Model
{

    public function services()
    {
        return $this->belongsToMany(Service::class, 'soldier_services');
    }



    public function armycorp()
    {
        return $this->belongsTo(ArmyCorp::class, 'armyCorp_id');
    }


    public function quarter()
    {
        return $this->belongsTo(Quarter::class, 'quarter_id');
    }



    public function companie()
    {
        return $this->belongsTo(Companie::class, 'soldier_id');
    }



}
