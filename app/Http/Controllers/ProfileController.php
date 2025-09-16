<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use App\Models\Student;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function index()
    {
        $user = Auth::user()->user_id;
        $student_id = Student::where('student_id', $user)->value('id');
        $student = Student::findOrFail($student_id);

        return view('profile.index', compact('student'));
    }

    public function lecturer()
    {
        return view('profile.profile_lecturer');
    }

    public function edit(string $id): View
    {
        $student = Student::findOrFail($id);

        return view('profile.edit', compact('student'));
    }

    /**
     * Update the user's profile information.
     */
    public function update(Request $request, $id)
    {
        $student = Student::findOrFail($id);
        $user_id = User::where('user_id',$student->student_id)->value('id'); 
        $user = User::findOrFail($user_id);

        $validated = $request->validate([
            'student_name' => 'required|string|max:255',
            'student_email' => 'required|email|max:255',
            'program' => 'nullable|string|max:255',
            'advisor' => 'nullable|string|max:255',
            'contact_num' => 'nullable|string|max:20',
            'profile_picture' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        // Handle profile picture upload
        if ($request->hasFile('profile_picture')) {
            $file = $request->file('profile_picture');
            $filename = $file->getClientOriginalName();
            $file->move(public_path('images'), $filename);

            // Delete old image if exists
            if ($student->profile_picture && File::exists(public_path('images/' . $student->profile_picture))) {
                File::delete(public_path('images/' . $student->profile_picture));
            }

            $student->profile_picture = $filename;
            if ($user) {
                $user->profile_picture = $filename;
            }
        }

        // Update student fields
        $student->student_name = $validated['student_name'];
        $student->student_email = $validated['student_email'];
        $student->program = $validated['program'];
        $student->advisor = $validated['advisor'];
        $student->contact_num = $validated['contact_num'];

        // Update user fields
        if ($user) {
            $user->name = $validated['student_name'];
            $user->email = $validated['student_email'];
            $user->save();
        }

        $student->save();

        return redirect()->route('profile.index')->with('success', 'Profile updated successfully.');
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}
