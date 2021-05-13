<?php

namespace App\Http\Controllers;

use App\Http\Requests\CommentRequest;
use App\Models\Comment;
use App\Models\Spectacle;
use App\Models\User;
use Illuminate\Console\Scheduling\Event;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function leave(CommentRequest $request)
    {
        $user = $request->user();
        if($request->get("commentable_type")=="actor"){
            User::find($request->get("commentable_id"))->comments()->save(new Comment([
                "user_id"=>$user->id,
                "text"=>$request->get("text"),
            ]));
        }elseif ($request->get("commentable_type")=="spectacle"){
            Spectacle::find($request->get("commentable_id"))->comments()->save(new Comment([
                "user_id"=>$user->id,
                "text"=>$request->get("text"),
            ]));
        }elseif ($request->get("commentable_type")=="event"){
            Event::find($request->get("commentable_id"))->comments()->save(new Comment([
                "user_id"=>$user->id,
                "text"=>$request->get("text"),
            ]));
        }

        return response()->json(["status"=>"ok"],200);
    }
}
