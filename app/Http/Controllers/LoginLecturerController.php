<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginLecturerController extends Controller
{
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'lecturer_id' => 'required|string',
            'password' => 'required'
        ]);

        if (Auth::attempt(['user_id' => $credentials['lecturer_id'], 'password' => $credentials['password']])) {
            $user = Auth::user();

            // Redirect based on role
            if ($user->role === 'Lecturer') {
                return redirect()->route('lecturer.dashboard')->with('success', 'Welcome Lecturer!');
            }
        }

        return back()->withErrors(['lecturer_id' => 'Invalid Lecturer ID or password']);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        return redirect()->route('lecturer.login')->with('success', 'Logged out successfully');
    }
}
