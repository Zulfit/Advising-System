<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\dashboardstudent;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardstudentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $user = Auth::user()->user_id;
        $student_id = Student::where('student_id', $user)->value('id');

        $view = $request->query('view', 'upcoming'); // Default to 'upcoming'

        if ($view === 'past') {
            $appointments = Appointment::where('student_id', $student_id)
                ->whereIn('status', ['cancelled', 'complete'])
                ->orderByDesc('date')
                ->get();
        } else {
            $appointments = Appointment::where('student_id', $student_id)
                ->where('status', 'upcoming')
                ->orderBy('date')
                ->get();
        }

        $totalBooked = Appointment::where('student_id', $student_id)->count();
        $cancelled = Appointment::where('student_id', $student_id)
            ->where('status', 'cancelled')
            ->count();

        $totalMinutes = Appointment::where('student_id', $student_id)
            ->where('status', 'complete')
            ->sum('duration');

        if ($totalMinutes >= 60) {
            $totalTime = number_format($totalMinutes / 60, 1) . ' hr';
        } else {
            $totalTime = $totalMinutes . ' min';
        }

        return view('dashboard_student', compact('appointments', 'view', 'totalBooked', 'cancelled', 'totalTime'));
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
    public function show(dashboardstudent $dashboardstudent)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(dashboardstudent $dashboardstudent)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, dashboardstudent $dashboardstudent)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(dashboardstudent $dashboardstudent)
    {
        //
    }
}
