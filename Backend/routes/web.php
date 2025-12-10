<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UserLoginController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\BusinessUnitController;
use App\Http\Controllers\RegionController;
use App\Http\Controllers\PrivilegeController;
use App\Http\Controllers\MasterController;
use App\Http\Controllers\DetailController;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return redirect('/dashboard');
});

Route::get('/dashboard', [DashboardController::class, 'index']);

Route::resource('userlogin', UserLoginController::class);
Route::resource('menu', MenuController::class);
Route::resource('businessunit', BusinessUnitController::class);
Route::resource('region', RegionController::class);
Route::resource('privilege', PrivilegeController::class);
Route::resource('master', MasterController::class);


