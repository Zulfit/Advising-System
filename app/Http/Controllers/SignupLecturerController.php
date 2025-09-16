<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use App\Models\Lecturer;
use App\Http\Controllers\Controller;
use App\Models\User;

class SignupLecturerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('signup_lecturer');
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
            'lecturer_name' => 'required|string|max:255',
            'lecturer_id' => 'required|string|max:255', 
            'lecturer_email' => 'required|email',
            'password' => ['required','confirmed', Rules\Password::defaults()],
        ]);

        Lecturer::create([
            'lecturer_name' => $validated['lecturer_name'],
            'lecturer_id' => $validated['lecturer_id'],
            'lecturer_email' => $validated['lecturer_email'],
            'password' => Hash::make($validated['password']),
        ]);

        User::create([
            'name' => $validated['lecturer_name'],
            'user_id' => $validated['lecturer_id'],
            'email' => $validated['lecturer_email'],
            'password' => Hash::make($validated['password']),
            'role' => 'Lecturer',
        ]);

        return view('login_lecturer');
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
