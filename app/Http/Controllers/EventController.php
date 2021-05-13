<?php

namespace App\Http\Controllers;

use App\Http\Requests\EventRequest;
use App\Models\Event;
use App\Models\Image;
use Illuminate\Http\Request;

class EventController extends Controller
{
    public function create(EventRequest $request)
    {
        $event = Event::create([
            "title"=>$request->get("title"),
            "description"=>$request->get("description")
        ]);

        foreach ($request->files as $file){
            $fileName = time().'.'.$request->file->extension();
            $file->move(public_path('uploads'), $fileName);
            $event->images()->save(new Image([
                "image"=>$fileName
            ]));
        }

        return response()->json(["status"=>"ok"],200);

    }

    public function get_latest()
    {
        return response()->json(["status"=>"ok","events"=>Event::orderBy("created_at","desc")->get()],200);
    }
}
