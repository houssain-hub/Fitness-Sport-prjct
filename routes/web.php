<?php

use App\Http\Controllers\CoachesController;
use App\Http\Controllers\CoachingController;
use App\Http\Controllers\ExerciceController;
use App\Http\Controllers\MealsController;
use App\Http\Controllers\SupportController;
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

Route::get('/', function () {
    return view('welcome');
})->name('/home');

Auth::routes();

Route::get('/home',[App\Http\Controllers\HomeController::class, 'index'])->name('home');
//execices

Route::get('exercice/{categorie?}',[ExerciceController::class,'index'])->name('exercice.index');
Route::get('/create',[ExerciceController::class,'create'])->name('exercice.create');
Route::post('/exercice/store',[ExerciceController::class,'store'])->name('exercice.store');
Route::get('/exercice/show/{exercice}',[ExerciceController::class,'show'])->name('exercice.show');

//meals
Route::resource('meals',MealsController::class);
//coaches
Route::resource('coaches',CoachesController::class);
//support
Route::resource('support',SupportController::class);
//calories
Route::get('/calculator', function () {
    return view('calculator.calories');
})->name('/calculator');
//coaching
Route::resource('coaching',CoachingController::class);



