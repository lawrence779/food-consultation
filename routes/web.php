<?php

use App\Http\Controllers\HealthController;
use Illuminate\Support\Facades\Route;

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
    return view('welcome');
});
 Route::get('/index',[HealthController::class,'index']);
 Route::get('/about',[HealthController::class,'about']);
 Route::get('/contact',[HealthController::class,'contact']);
 Route::post('/index',[HealthController::class,'store'])->name('store');
 Route::get('/display',[HealthController::class,'Feedback'])->name('display');
 Route::delete('/delete/{id}',[HealthController::class,'destroy'])->name('delete');
 Route::get('/edit/{id}',[HealthController::class,'edit'])->name('edit');
 Route::patch('/update/{id}',[HealthController::class,'update'])->name('update');
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth'])->name('dashboard');

require __DIR__.'/auth.php';
