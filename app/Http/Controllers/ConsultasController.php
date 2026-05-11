<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Soldier;
use App\Models\Quarter;
use App\Models\Companie;



class ConsultasController extends Controller
{
    public function index()
    {
        $soldiers = Soldier::with('services.companies')->get();

        return response()->json($soldiers);
    }


    



}
