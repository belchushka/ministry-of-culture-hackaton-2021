<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::post("/reg",[\App\Http\Controllers\RegistrationController::class,"create"]);
Route::post("/login",[\App\Http\Controllers\LoginController::class,"login"]);
Route::get("/events/latest",[\App\Http\Controllers\EventController::class,"get_latest"]);
Route::get("/spectacles/all",[\App\Http\Controllers\SpectacleController::class,"get_all"]);
Route::get("/spectacles/available",[\App\Http\Controllers\SpectacleController::class,"get_available"]);
Route::post("/search",[\App\Http\Controllers\SearchEngine::class,"search"]);

Route::middleware('auth:api')->group(function() {
    Route::get("/logout",[\App\Http\Controllers\LoginController::class,"logout"]);
    Route::get("/user/get",[\App\Http\Controllers\UserController::class,"get"]);
    Route::post("/comment/leave",[\App\Http\Controllers\CommentController::class,"leave"]);
    Route::post("/rating/rate",[\App\Http\Controllers\RatingController::class,"rate"]);
    Route::get("/rating/get_avg",[\App\Http\Controllers\RatingController::class,"get_avg_rating"]);
    Route::post("/event/create",[\App\Http\Controllers\EventController::class,"create"]);
    Route::post("/spectacle/create",[\App\Http\Controllers\SpectacleController::class,"create"]);
    Route::post("/category/create",[\App\Http\Controllers\CategoryController::class,"create"]);
    Route::get("/category/get_all",[\App\Http\Controllers\CategoryController::class,"get_all"]);
    Route::post("/schedule/create",[\App\Http\Controllers\ScheduleController::class,"create"]);



});
