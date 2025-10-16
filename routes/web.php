<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\Api\AdminapiController;
use App\Http\Controllers\Api\RecipeApiController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Route::get('/', function () {
//     return view('welcome');
// });


Route::get('/Chef/register',[AuthController ::class,'RegisterView']);
Route::post('/Chef/register',[AuthController ::class,'Register']);
Route::get('/Chef/login', [AuthController::class, 'LoginView'])->name('chef.login');
Route::post('/Chef/login', [AuthController::class, 'Login']);
Route::post('/Chef/logout', [AuthController::class, 'Logout']);

Route::get('/', [UserController::class, 'index'])->name('chef.index');

Route::get('/Chef', [UserController::class, 'index'])->name('chef.index');

Route::post('/Chef/{id}/favourite', [UserController::class, 'store']) ->name('recipes.favourite')
    ->middleware('auth');
    Route::get('/Chef/favourites', [UserController::class, 'showFavourites']) ->name('recipes.favourites')
    ->middleware('auth');


Route::middleware(['auth', 'admin'])->group(function () {
    Route::resource('/Admin', AdminController::class);
});

Route::get('/Chef/{id}', [UserController::class, 'show'])->middleware('auth');
