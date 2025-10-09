<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TeacherController extends Controller
{
   public function teacher()
{
    $teachers = \App\Models\Teacher::all();
    return view('teacher', ['title' => "Teacher", 'teachers' => $teachers]);
   

}

}
