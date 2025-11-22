<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class StudentController extends Controller
{
    /**
     * Display a listing of the resource.
     */ 
    public function index()
    {
        // $students = [
        //     ['id' => 1, 'nama' => 'Rengga','kelas' => '11 PPLG 2', 'email' => 'RegHan@gmail.com', 'alamat' => 'Megawon'],
        //     ['id' => 2, 'nama' => 'Awan','kelas' => '11 PPLG 2', 'email' => 'Mendung@gmail.com', 'alamat' => 'Solo'],
        //     ['id' => 3, 'nama' => 'Egga','kelas' => '11 PPLG 2', 'email' => 'Eggs@gmail.com', 'alamat' => 'Jepara'],
        //     ['id' => 4, 'nama' => 'Dafi','kelas' => '11 PPLG 2', 'email' => 'Paruq@gmail.com', 'alamat' => 'Besito'],
        //     ['id' => 5, 'nama' => 'Danis','kelas' => '11 PPLG 2', 'email' => 'Dns@gmail.com', 'alamat' => 'Megawon'],
        // ];

        $students = \App\Models\Student::all();
        
        return view('student', ['title' => "Student",'students' => $students]);

    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
