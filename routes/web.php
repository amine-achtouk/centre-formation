<?php

use App\Http\Controllers\FiliereController;
use App\Http\Controllers\InscriptionController;
use App\Http\Controllers\StagiaireController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'home')->name('home');
Route::view('/contact', 'contact')->name('contact');

Route::resource('filieres', FiliereController::class);
Route::resource('stagiaires', StagiaireController::class);
Route::resource('inscriptions', InscriptionController::class);