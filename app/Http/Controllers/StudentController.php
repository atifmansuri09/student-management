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
    public function students(){
        $students = [
            ['name'=>'John','course'=>'PHP','marks'=>80],
            ['name'=>'Alex','course'=>'Laravel','marks'=>90],
            ['name'=>'Sara','course'=>'Python','marks'=>85]
        ];
        return view('students.students',compact('students'));
    }
}
