<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    public function login(LoginRequest $request)
    {
        $user = User::where("login",$request->get("login"))->first();
        if (Hash::check($request->get("password"),$user->password)) {
            $token = $user->createToken($request->get("agent"))->accessToken;
            $user = collect($user)->except(["created_at", "updated_at"])->toArray();
            return response()->json([
                "user" => $user,
                "token" => $token
            ],200);
        } else {
            return response()->json(['error'=>"auth.error"],418);
        }
    }

    public function logout(Request $request)
    {
        $token = $request->bearerToken();
        User::revokeAccessAndRefreshTokens($token);

        return response()->json([
            "status" => "ok"
        ]);
    }
}
