<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index(){
        $name = 'Eren';
        $course = 'Laravel';
        $marks = 90;
        return view('students.index',compact('name','course','marks'));
    }
}
