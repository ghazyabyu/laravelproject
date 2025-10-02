<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ClashroomController extends Controller
{
    public function classroom () {
           $clashrooms = \App\Models\Clashroom::all();
        return view('clashrooms',  ['title' => "Clashroom", "clashroom" => $clashrooms]);

    }
   
}
