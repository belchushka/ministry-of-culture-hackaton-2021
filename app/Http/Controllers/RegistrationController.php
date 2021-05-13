<?php

namespace App\Http\Controllers;

use App\Http\Requests\RegistrationRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class RegistrationController extends Controller
{
    public function create(RegistrationRequest $request)
    {
        $request->merge(["password"=>Hash::make($request->get("password"))]);;
       $user = User::create($request->toArray());
       $token = $user->createToken("Auth")->accessToken;
       return response()->json([
           "status"=>"ok",
           "user"=>$user,
           "token"=>$token,
       ],200);
    }
}
