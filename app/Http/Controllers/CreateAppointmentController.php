<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Lecturer;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class CreateAppointmentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $id = Auth::user()->user_id; 
        $lecturer_id = Lecturer::where('lecturer_id', $id)->value('id');
        $appointment = Book::where('user_id', $lecturer_id)->first(); // Get the user's appointment
        $availability = $appointment ? json_decode($appointment->availability, true) : [];
        return view('create_appointment.index', compact('appointment', 'availability'));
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
        $user_id = Auth::user()->user_id; 
        $lecturer_id = Lecturer::where('lecturer_id', $user_id)->value('id');

        // Prepare availability JSON
        $availability = [];
        foreach ($request->days as $day) {
            $availability[$day] = [
                'start' => $request->times[strtolower($day)]['start'],
                'end' => $request->times[strtolower($day)]['end']
            ];
        }

        // Create new appointment
        Book::create([
            'user_id' => $lecturer_id,
            'platform' => $request->platform,
            'availability' => json_encode($availability),
            'duration' => $request->duration,
            'padding' => $request->padding,
            'size' => $request->size
        ]);

        return redirect()->route('create_appointment.index')->with('success', 'Appointment slot created successfully.');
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
    public function edit($id)
    {
        // dd($id);
        $appointment = Book::findOrFail($id);
        $availability = json_decode($appointment->availability, true);

        return view('create_appointment.form', compact('appointment', 'availability'));
    }




    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        
        $appointment = Book::findOrFail($id);

        // Prepare new availability JSON
        $availability = [];
        foreach ($request->days as $day) {
            $availability[$day] = [
                'start' => $request->times[strtolower($day)]['start'],
                'end' => $request->times[strtolower($day)]['end']
            ];
        }

        // Update appointment
        $appointment->update([
            'platform' => $request->platform,
            'availability' => json_encode($availability),
            'duration' => $request->duration,
            'padding' => $request->padding,
            'size' => $request->size
        ]);

        return redirect()->route('create_appointment.index')->with('success', 'Appointment slot updated successfully.');
    }







    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
