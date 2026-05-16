<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\InternshipController;
use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index']);

Route::get('/data-diri', [StudentController::class, 'create']);
Route::post('/data-diri', [StudentController::class, 'store']);

Route::get('/tempat-magang', [InternshipController::class, 'index']);
Route::post('/tempat-magang/{internship}/daftar', [InternshipController::class, 'apply']);
