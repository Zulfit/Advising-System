<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use App\Models\Student;
use App\Http\Controllers\Controller;
use App\Models\User;

class SignupStudentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('signup_student');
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
        $validated = $request->validate([
            'student_name' => 'required|string|max:255',
            'student_id' => 'required|string|max:255', 
            'student_email' => 'required|email',
            'password' => ['required','confirmed', Rules\Password::defaults()],
        ]);

        Student::create([
            'student_name' => $validated['student_name'],
            'student_id' => $validated['student_id'],
            'student_email' => $validated['student_email'],
            'password' => Hash::make($validated['password']),
        ]);

        User::create([
            'name' => $validated['student_name'],
            'user_id' => $validated['student_id'],
            'email' => $validated['student_email'],
            'password' => Hash::make($validated['password']),
            'role' => 'Student',
        ]);

        return view('login_student');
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
