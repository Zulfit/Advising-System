<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Book;
use App\Models\Lecturer;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;

class BookAppointmentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Lecturer::query();

        if ($request->has('search') && $request->search != '') {
            $query->where('lecturer_name', 'like', '%' . $request->search . '%');
        }

        $lecturers = $query->get();

        return view('book_appointment.index', compact('lecturers'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('book_appointment.create');
    }

    public function confirm(Request $request)
    {
        $data = $request->validate([
            'purpose' => 'required|string',
            'size' => 'required|integer',
            'date' => 'required|date',
            'time' => 'required|string',
            'duration' => 'required|integer',
            'lecturer_id' => 'required|integer|exists:books,user_id', 
        ]);

        if ($request->has('appointment_id')) {
            $data['appointment_id'] = $request->appointment_id;
        }
        
        $lecturerId = $data['lecturer_id'];
        $lecturer = Lecturer::where('id', $lecturerId)->first();

        return view('book_appointment.confirm_booking', compact('data', 'lecturer'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'purpose' => 'required|string',
            'size' => 'required|integer',
            'duration' => 'required|integer',
            'date' => 'required|date',
            'time' => 'required|string',
            'lecturer_id' => 'required|integer|exists:lecturers,id',
            'appointment_id' => 'nullable|integer|exists:appointments,id',
        ]);

        $id = Auth::user()->user_id;
        $student_id = Student::where('student_id', $id)->value('id');
        $lecturer_id = $validated['lecturer_id'];

        if ($request->has('appointment_id')) {
            $appointment = Appointment::findOrFail($request->appointment_id);
    
            $appointment->update([
                'purpose' => $validated['purpose'],
                'size' => $validated['size'],
                'duration' => $validated['duration'],
                'date' => $validated['date'],
                'time' => $validated['time'],
            ]);
        } else {
            $appointment = Appointment::create([
                'student_id' => $student_id,
                'lecturer_id' => $lecturer_id,
                'purpose' => $validated['purpose'],
                'size' => $validated['size'],
                'duration' => $validated['duration'],
                'date' => $validated['date'],
                'time' => $validated['time'],
                'status' => 'upcoming',
            ]);
        }

        $lecturer = Lecturer::findOrFail($lecturer_id);
        $student = Student::findOrFail($student_id);
        Mail::to($lecturer->lecturer_email)->send(new \App\Mail\MakeAppointment($lecturer, $student, $validated['date'], $validated['time']));

        return redirect()->route('book.success', $appointment->id)->with('success', 'Appointment booked successfully');
    }


    public function success($id)
    {
        $appointment = Appointment::with('lecturer', 'student')->findOrFail($id);
        return view('book_appointment.success', compact('appointment'));
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $appointment = Appointment::with('lecturer', 'student')->findOrFail($id);

        return view('book_appointment.details', compact('appointment'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $appointment = Appointment::with('lecturer', 'student')->findOrFail($id);

        return view('book_appointment.cancel', compact('appointment'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $appointment = Appointment::with('lecturer', 'student')->findOrFail($id);

        $appointment->status = 'cancelled';
        $appointment->save();

        Mail::to($appointment->lecturer->lecturer_email)->send(new \App\Mail\StudentCancelAppointment($appointment->lecturer, $appointment->student, $appointment->date, $appointment->time));

        return redirect()->route('student.dashboard')->with('success', 'Appointment cancelled successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $appointment = Appointment::with('lecturer', 'student')->findOrFail($id);

        Mail::to($appointment->lecturer->lecturer_email)->send(new \App\Mail\MakeAppointment($appointment->lecturer, $appointment->student, $appointment->date, $appointment->time));
        $appointment->delete();

        return redirect()->route('student.dashboard')->with('success', 'Appointment cancelled successfully.');
    }

    public function book(string $id)
    {
        $lecturer = Book::where('user_id', $id)->first();

        if (!$lecturer) {
            return view('book_appointment.create', ['lecturer' => null]);
        }

        $lecturer->availability = json_decode($lecturer->availability, true);

        // Get all appointments for this lecturer that are not in the past
        $appointments = Appointment::where('lecturer_id', $id)
            ->where('status', 'upcoming')
            ->whereDate('date', '>=', now()->toDateString())
            ->get(['date', 'time']);

        $bookedSlots = [];

        foreach ($appointments as $appointment) {
            $bookedSlots[$appointment->date][] = $appointment->time;
        }

        return view('book_appointment.create', compact('lecturer', 'bookedSlots'));
    }

    public function done(Request $request,$id)
    {
        $validated = $request->validate([
            'feedback' => 'required|string',
        ]);

        $appointment = Appointment::findOrFail($id);
        $appointment->status = 'complete';
        $appointment->feedback = $validated['feedback'];
        $appointment->save();

        return redirect()->route('lecturer.dashboard')->with('success', 'Appointment marked as complete.');
    }

    public function editBooking($id)
    {
        $appointment = Appointment::with('lecturer')->findOrFail($id);
        $lecturer = Book::where('user_id', $appointment->lecturer_id)->first();

        if (!$lecturer) {
            return view('book_appointment.create', ['lecturer' => null]);
        }

        $lecturer->availability = json_decode($lecturer->availability, true);

        // Booked slots to avoid double booking
        $appointments = Appointment::where('lecturer_id', $lecturer->id)
            ->where('status', 'upcoming')
            ->whereDate('date', '>=', now()->toDateString())
            ->where('id', '!=', $appointment->id) // exclude current appointment
            ->get(['date', 'time']);

        $bookedSlots = [];

        foreach ($appointments as $app) {
            $bookedSlots[$app->date][] = $app->time;
        }

        return view('book_appointment.create', compact('lecturer', 'bookedSlots', 'appointment'));
    }


}
