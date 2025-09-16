<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginStudentController extends Controller
{
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'student_id' => 'required|string',
            'password' => 'required'
        ]);

        if (Auth::attempt(['user_id' => $credentials['student_id'], 'password' => $credentials['password']])) {
            $user = Auth::user();

            // Redirect based on role
            if ($user->role === 'Student') {
                return redirect()->route('student.dashboard')->with('success', 'Welcome Student!');
            }
        }

        return back()->withErrors(['student_id' => 'Invalid Student ID or password']);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        return redirect()->route('student.login')->with('success', 'Logged out successfully');
    }
}
