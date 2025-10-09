<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SubjectController extends Controller
{
    public function subject()
    {
         $subjects = \App\Models\Subject::all();
        return view('subject', ['title' => "Subject",'subjects' => $subjects]);
    }
    
}
