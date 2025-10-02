<?php

use App\Http\Controllers\ProfilController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\KontakController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\BerandaController;
use App\Http\Controllers\GuardianController;
use App\Http\Controllers\ClashroomController;



Route::get('/beranda', [BerandaController::class, 'beranda']);
Route::get('/home', [HomeController::class, 'home']);
Route::get('/profil', [ProfilController::class, 'profil']);
Route::get('/kontak', [KontakController::class, 'kontak']);
Route::get('/student', [StudentController::class, 'index']);
Route::get('/guardian', [GuardianController::class, 'guardians']);
Route::get('/clashroom', [ClashroomController::class, 'classroom']);

