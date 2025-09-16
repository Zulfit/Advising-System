<?php

namespace App\Http\Controllers;

use App\Models\Lecturer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfileLecturerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('profile.profile_lecturer');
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
        $lecturer = Lecturer::where('id', $id)->first();
        return view('profile.profile_lecturer', compact('lecturer'));
    }

    public function profile()
    {
        $user = Auth::user()->user_id;
        $lecturer = Lecturer::where('lecturer_id', $user)->firstOrFail();
        return view('profile.view_lecturer', compact('lecturer'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $lecturer = Lecturer::findOrFail($id);

        return view('profile.edit_lecturer', compact('lecturer'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'lecturer_name' => 'required|string|max:255',
            'lecturer_email' => 'required|email|max:255',
            'room_num' => 'nullable|string|max:50',
            'contact_num' => 'nullable|string|max:20',
            'profile_picture' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $lecturer = Lecturer::findOrFail($id);
        $user = $lecturer->user; // assuming you have relation: Lecturer belongsTo User

        // Handle profile picture
        if ($request->hasFile('profile_picture')) {
            $file = $request->file('profile_picture');
            $filename = $file->getClientOriginalName();
            $file->move(public_path('images'), $filename);

            // Optionally delete old image
            if ($lecturer->profile_picture && file_exists(public_path('images/' . $lecturer->profile_picture))) {
                unlink(public_path('images/' . $lecturer->profile_picture));
            }

            $lecturer->profile_picture = $filename;
            if ($user) {
                $user->profile_picture = $filename;
            }
        }

        // Update lecturer fields
        $lecturer->lecturer_name = $request->lecturer_name;
        $lecturer->lecturer_email = $request->lecturer_email;
        $lecturer->room_num = $request->room_num;
        $lecturer->contact_num = $request->contact_num;
        $lecturer->save();

        // Update user fields
        if ($user) {
            $user->name = $request->lecturer_name;
            $user->email = $request->lecturer_email;
            $user->save();
        }

        return redirect()->route('lecturer.profile')->with('success', 'Profile updated successfully.');
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
