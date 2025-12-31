<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FiliereController;
use App\Http\Controllers\EnseignantController;
use App\Http\Controllers\AdministrateurController;
use App\Http\Controllers\EtudiantController;
use App\Http\Controllers\ModuleController;

Route::apiResource('filieres', FiliereController::class);
Route::apiResource('enseignants', EnseignantController::class);
Route::apiResource('administrateurs', AdministrateurController::class);
Route::apiResource('etudiants', EtudiantController::class);
Route::apiResource('modules', ModuleController::class);