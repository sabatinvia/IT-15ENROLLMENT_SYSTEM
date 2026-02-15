<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\CourseController;


Route::get('/', function () {
    return view('welcome');
});


Route::get('/students', [StudentController::class, 'index']); 
Route::get('/students/{id}', [StudentController::class, 'show']); 


Route::get('/courses', [CourseController::class, 'index']); 
Route::get('/courses/{id}', [CourseController::class, 'show']); 
