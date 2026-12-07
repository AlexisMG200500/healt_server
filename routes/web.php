<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;

/* Route::get('/', function () {
    return view('welcome');
});
 */

Route::get('/',[LoginController::class,'pagina'])->name('/');
Route::get('vistalogin',[LoginController::class,'vistalogin'])->name('vistalogin');