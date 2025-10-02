<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class GuardianController extends Controller
{
    public function guardians ()
    {
        $guardians = \App\Models\Guardian::all();
        return view('guardians',  ['title' => "Guardian", "guardians" => $guardians]);
    }
}
