<?php

namespace App\Http\Controllers;

use App\Http\Requests\EventRequest;
use App\Models\Category;
use App\Models\Event;
use App\Models\Image;
use App\Models\Schedule;
use App\Models\Spectacle;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class SpectacleController extends Controller
{

    public function create(EventRequest $request)
    {
        $spectacle = Spectacle::create([
            "title"=>$request->get("title"),
            "description"=>$request->get("description"),
            "author"=>$request->get("author")
        ]);

        foreach ($request->get("categories") as $category){
            $category = Category::where("name",$category);
            if($category->exists()){
                $spectacle->categories()->attach($category);
            }
        }

        foreach ($request->files as $file){
            $fileName = time().'.'.$request->file->extension();
            $file->move(public_path('uploads'), $fileName);
            $spectacle->images()->save(new Image([
                "image"=>$fileName
            ]));
        }

        return response()->json(["status"=>"ok"],200);

    }

    public function get_all()
    {
        return response()->json(["status"=>"ok","spectacles"=>Spectacle::all()],200);

    }

    public function get_available()
    {
        $today =Carbon::today();
        $sh = Schedule::whereDate('date', '>=', $today)->get()->pluck("spectacle");
        return response()->json(["status"=>"ok","spectacles"=>$sh],200);

    }
}
