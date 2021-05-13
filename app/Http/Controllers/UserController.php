<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function get(Request $request)
    {
        if(isset($request->user_id)){
            $user = User::where("id",$request->user_id)->first();
            $types = config("types");
            if(!$types[$user->type]=="actor"){
                return response()->json(["error"=>"user.not.found"],400);
            }
        }else{
            $user = $request->user();
        }


        return response()->json([
            "status"=>"ok",
            "user"=>$user
        ],200);
    }
}
