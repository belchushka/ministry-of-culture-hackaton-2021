<?php

namespace App\Http\Controllers;

use App\Http\Requests\AvgRatingRequest;
use App\Http\Requests\CommentRequest;
use App\Http\Requests\RatingRequest;
use App\Models\Rating;
use App\Models\Spectacle;
use App\Models\User;
use Illuminate\Console\Scheduling\Event;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class RatingController extends Controller
{
    public function rate(RatingRequest $request)
    {

        $user = $request->user();
        if($request->get("ratingable_type")=="actor"){
            $us =  User::find($request->get("ratingable_id"));
            if($us->ratings()->where("user_id",$user->id)->exists()){
               $rt =  $us->ratings()->where("user_id",$user->id)->first();
               $rt->rating = $request->get("rating");
               $rt->save();
            }else{
                $us->ratings()->save(new Rating([
                    "user_id"=>$user->id,
                    "rating"=>$request->get("rating"),
                ]));
            }

        }elseif ($request->get("ratingable_type")=="spectacle"){
            $sp = Spectacle::find($request->get("ratingable_id"));

            if($sp->ratings()->where("user_id",$user->id)->exists()){
                $rt =  $sp->ratings()->where("user_id",$user->id)->first();
                $rt->rating = $request->get("rating");
                $rt->save();
            }else{
                $sp->ratings()->save(new Rating([
                    "user_id"=>$user->id,
                    "rating"=>$request->get("rating"),
                ]));
            }

        }

        return response()->json(["status"=>"ok"],200);
    }

    public function get_avg_rating(AvgRatingRequest $request)
    {
        if($request->get("ratingable_type")=="actor"){
            $rating = User::find($request->get("ratingable_id"))->ratings()->avg("rating");
        }elseif ($request->get("ratingable_type")=="spectacle"){
            $rating = Spectacle::find($request->get("ratingable_id"))->ratings()->avg("rating");
        }

        return response()->json(["status"=>"ok", "avg_rating"=>$rating],200);

    }

}
