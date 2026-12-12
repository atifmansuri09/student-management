<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;
use App\Http\Controllers\StudentController;

//Home
Route::get('/',[StudentController::class,'index'])->name('home');

// Students
Route::get('/students', [StudentController::class, 'index'])
->name('students.index');

// About
Route::get('/about', [PageController::class, 'about'])
->name('about');

// Contact
Route::get('/contact', [PageController::class, 'contact'])
->name('contact');

