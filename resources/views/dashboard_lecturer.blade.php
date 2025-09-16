@extends('layouts.layout_lecturer')

@section('content')
    <div class="container mt-4">
        <!-- Greeting Section -->
        <h3 class="fw-bold">Hello, {{ $authUser->name }}</h3>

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
            <div class="metric-card">
                <h1>{{ $totalStudents }}</h1>
                <p>Total Students</p>
            </div>
        </div>

        <!-- Month Filter -->
        <div class="d-flex align-items-center justify-content-between mt-4">
            <div>
                <button onclick="location.reload()" class="btn btn-sm btn-outline-secondary me-2">⟳</button>
                <select id="monthSelector" class="form-select d-inline-block w-auto" onchange="filterByMonth(this.value)">
                    <option value="">All Months</option>
                    @foreach (['JAN', 'FEB', 'MAR', 'APR', 'MAY', 'JUN', 'JUL', 'AUG', 'SEP', 'OCT', 'NOV', 'DEC'] as $index => $month)
                        <option value="{{ $index + 1 }}" {{ isset($selectedMonth) && $selectedMonth == $index + 1 ? 'selected' : '' }}>
                            {{ $month }}
                        </option>
                    @endforeach
                </select>
                @if(isset($selectedMonth) && isset($monthName))
                <span class="ms-2 text-muted">Showing data for {{ $monthName }}</span>
                @endif
            </div>
        </div>

        <!-- Chart Section with two charts -->
        <div class="row mt-4">
            <div class="col-md-5">
                <div class="card">
                    <div class="card-header bg-white">
                        <h5 class="mb-0">Appointment Status</h5>
                        @if(isset($selectedMonth) && isset($monthName))
                            <small class="text-muted">{{ $monthName }}</small>
                        @else
                            <small class="text-muted">All time</small>
                        @endif
                    </div>
                    <div class="card-body">
                        <div style="height: 200px;" class="d-flex justify-content-center align-items-center">
                            <canvas id="appointmentDonutChart"></canvas>
                        </div>
                        <div class="d-flex justify-content-around mt-3">
                            <div class="text-center">
                                <span class="d-block fw-bold" style="color: #fcd34d;">{{ $upcomingCount }}</span>
                                <small>Upcoming</small>
                            </div>
                            <div class="text-center">
                                <span class="d-block fw-bold" style="color: #38bdf8;">{{ $pastCount }}</span>
                                <small>Completed</small>
                            </div>
                            <div class="text-center">
                                <span class="d-block fw-bold" style="color: #86efac;">{{ $cancelCount }}</span>
                                <small>Cancelled</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-7">
                <div class="card">
                    <div class="card-header bg-white">
                        <h5 class="mb-0">Monthly Trends</h5>
                        <small class="text-muted">Appointments throughout the year</small>
                    </div>
                    <div class="card-body">
                        <div style="height: 240px;" class="d-flex justify-content-center align-items-center">
                            <canvas id="monthlyChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="d-flex align-items-center justify-content-between mt-4">
            <h4 class="mb-0">Appointment</h4>
            <div class="tabs">
                <a href="{{ route('lecturer.dashboard', ['view' => 'upcoming', 'month' => $selectedMonth ?? '']) }}">
                    <button class="tab-btn {{ $view === 'upcoming' ? 'active' : '' }}">Upcoming</button>
                </a>
                <a href="{{ route('lecturer.dashboard', ['view' => 'past', 'month' => $selectedMonth ?? '']) }}">
                    <button class="tab-btn {{ $view === 'past' ? 'active' : '' }}">Past</button>
                </a>
            </div>
        </div>

        <!-- Appointment Table -->
        <div class="appointment-table mt-3">
            <table class="table">
                <thead>
                    <tr class="text-center">
                        <th>Name</th>
                        <th>Student ID</th>
                        <th>Date</th>
                        <th>Time</th>
                        <th>Pax</th>
                        <th>Status</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($appointments as $appointment)
                        <tr>
                            <td>
                                <img src="{{ asset('images/' . ($appointment->student->profile_picture ?? 'avatar.webp')) }}"
                                    class="profile-img-dashboard">
                                {{ $appointment->student->student_name }}
                            </td>
                            <td>{{ $appointment->student->student_id }}</td>
                            <td>{{ \Carbon\Carbon::parse($appointment->date)->format('l, F jS, Y') }}</td>
                            <td>{{ $appointment->time }}</td>
                            <td>{{ $appointment->size }}</td>
                            <td>
                                <span class="status {{ strtolower($appointment->status) }}">
                                    {{ ucfirst($appointment->status) }}
                                </span>
                            </td>
                            <td class="position-relative text-center">
                                <div class="custom-dropdown">
                                    <button class="custom-dropdown-toggle" onclick="toggleDropdown(this)">⋮</button>
                                    <div class="custom-dropdown-menu">
                                        <a href="{{ route('dashboard_lecturer.show', $appointment->id) }}">
                                            <i class="fas fa-info-circle me-2"></i> Details
                                        </a>
                                        @if($appointment->status == 'upcoming')
                                        <a href="{{ route('dashboard_lecturer.edit', $appointment->id) }}">
                                            <i class="fas fa-times-circle me-2"></i> Cancel
                                        </a>
                                        @endif
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center">No appointments found.</td>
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

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        // Donut Chart
        const ctx = document.getElementById('appointmentDonutChart').getContext('2d');
        const appointmentChart = new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: ['Upcoming', 'Completed', 'Cancelled'],
                datasets: [{
                    data: [{{ $upcomingCount }}, {{ $pastCount }}, {{ $cancelCount }}],
                    backgroundColor: ['#fcd34d', '#38bdf8', '#86efac'], // yellow, blue, green
                    borderWidth: 1
                }]
            },
            options: {
                cutout: '70%',
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                const value = context.raw;
                                return `${context.label}: ${value}`;
                            }
                        }
                    }
                }
            }
        });

        // Monthly Chart
        const monthlyCtx = document.getElementById('monthlyChart').getContext('2d');
        const monthlyChart = new Chart(monthlyCtx, {
            type: 'bar',
            data: {
                labels: {!! json_encode($monthlyChartData['labels']) !!},
                datasets: [
                    {
                        label: 'Upcoming',
                        data: {!! json_encode($monthlyChartData['upcoming']) !!},
                        backgroundColor: '#fcd34d',
                        borderColor: '#fcd34d',
                        borderWidth: 1
                    },
                    {
                        label: 'Completed',
                        data: {!! json_encode($monthlyChartData['past']) !!},
                        backgroundColor: '#38bdf8',
                        borderColor: '#38bdf8',
                        borderWidth: 1
                    },
                    {
                        label: 'Cancelled',
                        data: {!! json_encode($monthlyChartData['cancelled']) !!},
                        backgroundColor: '#86efac',
                        borderColor: '#86efac',
                        borderWidth: 1
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                scales: {
                    x: {
                        stacked: false
                    },
                    y: {
                        stacked: false,
                        beginAtZero: true,
                        ticks: {
                            precision: 0
                        }
                    }
                },
                plugins: {
                    legend: {
                        position: 'top',
                        labels: {
                            boxWidth: 12,
                            padding: 15
                        }
                    }
                }
            }
        });

        function filterByMonth(month) {
            const url = new URL(window.location.href);
            if (month) {
                url.searchParams.set('month', month);
            } else {
                url.searchParams.delete('month');
            }
            window.location.href = url.toString();
        }
    </script>
@endsection