<?php

namespace App\Http\Controllers;

use App\Http\Requests\EventRequest;
use App\Models\Event;
use App\Models\Image;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class EventController extends Controller
{
    public function create(EventRequest $request)
    {
        if($request->user()->type==2){
            $event = Event::create([
                "title"=>$request->get("title"),
                "description"=>$request->get("description")
            ]);

            $file = $request->file("image");
            $fileName = time().'.'.$file->extension();

            $file->move(public_path('uploads'), $fileName);
            $event->images()->save(new Image([
                "image"=>asset('uploads/' . $fileName)
            ]));


            return response()->json(["status"=>"ok"],200);
        }else{
            return response()->json(["error"=>"no.permissions"],400);
        }


    }

    public function get_latest()
    {
        return response()->json(["status"=>"ok","events"=>Event::orderBy("created_at","desc")->get()],200);
    }

    public function get(Request $request)
    {
        return response()->json([
            "status"=>"ok",
            "event"=>Event::find($request->get("id"))
        ],200);
    }
}
