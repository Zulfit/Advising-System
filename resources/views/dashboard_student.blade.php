@extends('layouts.layout')

@section('content')
    <div class="container mt-4">
        <!-- Greeting Section -->
        <h3 class="fw-bold">Hello, {{ $authUser->name }}!</h3>

        <!-- Dashboard Metrics -->
        <div class="dashboard-metrics d-flex">
            <div class="metric-card">
                <h1>{{ $totalBooked }}</h1>
                <p>Meetings booked</p>
            </div>
            <div class="metric-card">
                <h1>{{ $cancelled }}</h1>
                <p>Cancelled</p>
            </div>
            <div class="metric-card">
                <h1>{{ $totalTime }}</h1>
                <p>Total Time</p>
            </div>
        </div>

        <div class="d-flex align-items-center justify-content-between mt-4">
            <h4 class="mb-0">Appointment</h4>
            <div class="tabs">
                <a href="{{ route('student.dashboard', ['view' => 'upcoming']) }}">
                    <button class="tab-btn {{ $view === 'upcoming' ? 'active' : '' }}">Upcoming</button>
                </a>
                <a href="{{ route('student.dashboard', ['view' => 'past']) }}">
                    <button class="tab-btn {{ $view === 'past' ? 'active' : '' }}">Past</button>
                </a>
            </div>
        </div>

        <!-- Appointment Table -->
        <div class="appointment-table">
            <table class="table">
                <thead>
                    <tr class="text-center">
                        <th>Name</th>
                        <th>Date</th>
                        <th>Time</th>
                        <th>Status</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($appointments as $appointment)
                        <tr>
                            <td>
                                <img src="{{ asset('images/' . ($appointment->lecturer->profile_picture ?? 'avatar.webp')) }}"
                                    class="profile-img-dashboard">
                                {{ $appointment->lecturer->lecturer_name }}
                            </td>
                            <td>{{ \Carbon\Carbon::parse($appointment->date)->format('l, F jS, Y') }}</td>
                            <td>{{ $appointment->time }}</td>
                            <td>
                                <span class="status {{ strtolower($appointment->status) }}">
                                    {{ ucfirst($appointment->status) }}
                                </span>
                            </td>
                            <td class="position-relative text-center">
                                <div class="custom-dropdown">
                                    <button class="custom-dropdown-toggle" onclick="toggleDropdown(this)">⋮</button>
                                    <div class="custom-dropdown-menu">
                                        <a href="{{ route('book_appointment.show', $appointment->id) }}">
                                            <i class="fas fa-info-circle me-2"></i> Details
                                        </a>
                                        @if ($appointment->status != 'cancelled')
                                            <a href="{{ route('book_appointment.edit', $appointment->id) }}">
                                                <i class="fas fa-times-circle me-2"></i> Cancel
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center">No appointments found.</td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

    </div>
    <script>
        function toggleDropdown(button) {
            const menu = button.nextElementSibling;
            document.querySelectorAll('.custom-dropdown-menu').forEach(m => {
                if (m !== menu) m.style.display = 'none';
            });
            menu.style.display = (menu.style.display === 'block') ? 'none' : 'block';
        }

        // Hide dropdown if clicked outside
        document.addEventListener('click', function(e) {
            if (!e.target.closest('.custom-dropdown')) {
                document.querySelectorAll('.custom-dropdown-menu').forEach(m => m.style.display = 'none');
            }
        });
    </script>
@endsection
