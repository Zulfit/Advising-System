@extends('layouts.layout')

@section('content')
    <div class="container d-flex justify-content-center align-items-center min-vh-100" style="margin-top: 0px;">
        <div class="card shadow-sm p-4 rounded bg-white text-center w-100" style="max-width: 500px;">
            <!-- Profile Image -->
            <div class="align-items-center">
                <img src="{{ asset('images/' . $appointment->student->profile_picture) }}" alt="Profile Picture"
                    class="rounded-circle mb-3" width="100" height="100">
            </div>

            <!-- Name -->
            <h5 class="fw-bold"> {{ $appointment->student->student_name }} </h5>

            @php
                $formattedDate = \Carbon\Carbon::parse($appointment->date)->format('l, F j, Y');
            @endphp

            <!-- Meeting Details Card -->
            <div class="border rounded p-3 mt-3">
                <div class="d-flex justify-content-center align-items-center mb-2">
                    <i class="bi bi-check-circle fs-4 text-success"></i>
                </div>
                <p class="mb-1 fw-semibold">{{ $formattedDate }}</p>
                <p class="mb-1">{{ $appointment->time }}</p>
                <hr>
                <p class="mb-0"><i class="bi bi-geo-alt-fill"></i> {{ $appointment->lecturer->room_num }} </p>
            </div>

            <!-- Feedback Form -->
            @if ($appointment->status === 'complete')
                <div class="border rounded p-3 mt-3 text-start">
                    <label for="feedback" class="form-label fw-semibold">Feedback</label>
                    <textarea name="feedback" id="feedback" class="form-control" rows="3" disabled>{{ $appointment->feedback }}</textarea>
                </div>

                <div class="pt-4 d-flex justify-content-center gap-2">
                    <a href="{{ route('lecturer.dashboard') }}" class="btn btn-danger px-4 py-2 me-2 btn-booking">Home</a>
                </div>
            @else
                <!-- Show buttons if status is not done -->
                <div class="pt-4 d-flex justify-content-center" id="btnHome">
                    <a href="{{ route('lecturer.dashboard') }}" class="btn btn-danger px-4 py-2 me-2 btn-booking">Home</a>
                    @if ($appointment->status != 'cancelled')
                        <button type="button" class="btn btn-success px-4 py-2 btn-booking" id="toggleFeedbackBtn">Complete</button>
                    @endif
                </div>

                <!-- Hidden feedback form to toggle via JS -->
                <form action="{{ route('book.done', $appointment->id) }}" method="POST" class="mt-3 d-none"
                    id="feedbackForm">
                    @csrf
                    @method('PUT')

                    <div class="border rounded p-3 mt-3 text-start">
                        <label for="feedback" class="form-label fw-semibold">Feedback</label>
                        <textarea name="feedback" id="feedback" class="form-control" rows="3" required></textarea>
                    </div>

                    <div class="pt-4 d-flex justify-content-center gap-2">
                        <button type="submit" class="btn btn-success px-4 py-2 btn-booking">Submit Feedback</button>
                    </div>
                </form>
            @endif
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const toggleBtn = document.getElementById('toggleFeedbackBtn');
            const form = document.getElementById('feedbackForm');
            const btnHome = document.getElementById('btnHome');

            if (toggleBtn) {
                toggleBtn.addEventListener('click', function() {
                    form.classList.toggle('d-none');
                    btnHome.classList.toggle('d-none');
                });
            }
        });
    </script>
@endsection
