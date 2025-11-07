<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\UserLoginController;
use App\Http\Controllers\API\RegionController;
use App\Http\Controllers\API\BusinessUnitController;
use App\Http\Controllers\API\MenuController;
use App\Http\Controllers\API\PrivilegeController;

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

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// UserLogin routes
Route::resource('user-logins', UserLoginController::class);

// Region routes
Route::resource('regions', RegionController::class);

// BusinessUnit routes
Route::resource('business-units', BusinessUnitController::class);

// Menu routes
Route::resource('menus', MenuController::class);

// Privilege routes
Route::resource('privileges', PrivilegeController::class);
