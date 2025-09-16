<?php

use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;
use Old\ProfilController;

Route::get('/', [HomeController::class,'index'])->name('welcome');

/*Route::get('/profil/{name?}', [ProfilController::class, 'index'])->name('profil');*/


/*Route::get('/impressum', function () {
    return view('impressum');
})->name('impressum');*/
