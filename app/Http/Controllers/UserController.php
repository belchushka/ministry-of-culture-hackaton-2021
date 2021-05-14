<?php

namespace App\Http\Controllers;

use App\Http\Requests\SurveyRequest;
use App\Models\Category;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function get(Request $request)
    {
        if (isset($request->user_id)) {
            $user = User::where("id", $request->user_id)->first();
            $types = config("types");
            if (!$types[$user->type] == 1) {
                return response()->json(["error" => "user.not.found"], 400);
            }
        } else {
            $user = $request->user();
        }


        return response()->json([
            "status" => "ok",
            "user" => $user
        ], 200);
    }

    public function get_actors()
    {
        return response()->json([
            "status" => "ok",
            "actors" => User::where("type", 1)->get()
        ], 200);
    }

    public function pass_survey(SurveyRequest $request)
    {
        $user = $request->user();
        foreach ($request->get("categories") as $category) {
            $cat = Category::where("name", $category)->first();
            $user->categories()->attach($cat);
        }
        $user->has_passed_survey = true;
        $user->save();
        return response()->json([
            "status" => "ok"], 200);
    }
}
