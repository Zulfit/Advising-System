<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Lecturer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;

class DashboardLecturerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    // Advanced Dashboard Controller with Monthly Stats
    public function index(Request $request)
    {
        $user = Auth::user()->user_id;
        $lecturer_id = Lecturer::where('lecturer_id', $user)->value('id');

        $view = $request->query('view', 'upcoming'); // Default to 'upcoming'
        $selectedMonth = $request->query('month', now()->month);

        // Base query for all appointments of this lecturer
        $baseQuery = Appointment::where('lecturer_id', $lecturer_id);

        // Get monthly statistics for the whole year (for chart)
        $monthlyStats = [];
        for ($i = 1; $i <= 12; $i++) {
            $query = clone $baseQuery;
            $query->whereMonth('date', $i);

            $monthlyStats[$i] = [
                'upcoming' => (clone $query)->where('status', 'upcoming')->count(),
                'past' => (clone $query)->where('status', 'complete')->count(),
                'cancelled' => (clone $query)->where('status', 'cancelled')->count(),
            ];
        }

        // Apply month filter for the main data query if selected
        $appointmentsQuery = clone $baseQuery;
        $monthName = date('F', mktime(0, 0, 0, $selectedMonth, 10));

        if ($selectedMonth) {
            $appointmentsQuery->whereMonth('date', $selectedMonth);

            // Get specific stats for selected month
            $upcomingCount = $monthlyStats[$selectedMonth]['upcoming'];
            $pastCount = $monthlyStats[$selectedMonth]['past'];
            $cancelCount = $monthlyStats[$selectedMonth]['cancelled'];
        } else {
            // Get overall stats if no month selected
            $upcomingCount = $baseQuery->where('status', 'upcoming')->count();
            $pastCount = $baseQuery->where('status', 'complete')->count();
            $cancelCount = $baseQuery->where('status', 'cancelled')->count();
        }

        // Get overall metrics (can be filtered by month or not)
        $totalBooked = $appointmentsQuery->count();
        $cancelled = $appointmentsQuery->where('status', 'cancelled')->count();
        $totalMinutes = Appointment::where('lecturer_id', $lecturer_id)
            ->where('status', 'complete')
            ->sum('duration');
            
        if ($totalMinutes >= 60) {
            $totalTime = number_format($totalMinutes / 60, 1) . ' hr';
        } else {
            $totalTime = $totalMinutes . ' min';
        }

        $totalStudents = $appointmentsQuery->distinct('student_id')->count('student_id');

        // Apply view filter to finalize appointments query
        if ($view === 'past') {
            $appointments = Appointment::where('lecturer_id', $lecturer_id)
                ->whereIn('status', ['cancelled', 'complete'])
                ->orderByDesc('date')
                ->get();
        } else {
            $appointments = Appointment::where('lecturer_id', $lecturer_id)
                ->where('status', 'upcoming')
                ->orderBy('date')
                ->get();
        }


        // Prepare monthly data for chart
        $monthlyLabels = ['JAN', 'FEB', 'MAR', 'APR', 'MAY', 'JUN', 'JUL', 'AUG', 'SEP', 'OCT', 'NOV', 'DEC'];
        $monthlyUpcoming = [];
        $monthlyPast = [];
        $monthlyCancelled = [];

        foreach ($monthlyStats as $month => $stats) {
            $monthlyUpcoming[] = $stats['upcoming'];
            $monthlyPast[] = $stats['past'];
            $monthlyCancelled[] = $stats['cancelled'];
        }

        $monthlyChartData = [
            'labels' => $monthlyLabels,
            'upcoming' => $monthlyUpcoming,
            'past' => $monthlyPast,
            'cancelled' => $monthlyCancelled
        ];

        return view('dashboard_lecturer', compact(
            'appointments',
            'view',
            'totalBooked',
            'cancelled',
            'totalTime',
            'totalStudents',
            'upcomingCount',
            'pastCount',
            'cancelCount',
            'selectedMonth',
            'monthName',
            'monthlyChartData'
        ));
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
        $appointment = Appointment::with('lecturer', 'student')->findOrFail($id);

        return view('book_appointment.details_lecturer', compact('appointment'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $appointment = Appointment::with('lecturer', 'student')->findOrFail($id);

        return view('book_appointment.cancel_lecturer', compact('appointment'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $appointment = Appointment::with('lecturer', 'student')->findOrFail($id);

        $appointment->status = 'cancelled';
        $appointment->save();

        Mail::to($appointment->student->student_email)->send(new \App\Mail\LecturerCancelAppointment($appointment->lecturer, $appointment->student, $appointment->date, $appointment->time));

        return redirect()->route('lecturer.dashboard')->with('success', 'Appointment cancelled successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
