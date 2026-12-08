<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index(){
        return view('students.index',[
            'name' => 'Erwin',
            'course' => 'Laravel',
            'marks' => 85
        ]);
    }
}
