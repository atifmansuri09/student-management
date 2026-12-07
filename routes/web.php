<?php

use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/home',function(){
    return "Welcome to Laravel";
})->name('home');

Route::get('/about',function(){
    return "About Laravel";
})->name('about');

Route::get('/student/{id}',function($id){
    return "Student ID : ".$id;
})->name('student');

Route::get('/student/{id}/{name}',function($id,$name){
    return "Student ID : ".$id . "<br>Name : ".$name;
})->name('student');

Route::get('/students',[StudentController::class,'index']);