<?php

namespace App\Http\Controllers;

use App\Http\Requests\ScheduleRequest;
use App\Models\Schedule;
use Illuminate\Http\Request;

class ScheduleController extends Controller
{
    public function create(ScheduleRequest $request)
    {
        if($request->user()->type==2){
        Schedule::create($request);

        return response()->json(["status"=>"ok"],200);
        }else{
            return response()->json(["error"=>"no.permissions"],400);
        }

    }
}
