@extends('layouts.layout')

@section('content')
    <div class="container d-flex justify-content-center align-items-center min-vh-100" style="margin-top: 0px; padding-top: 0;">
        <div class="card shadow-sm p-4 rounded bg-white text-center w-100" style="max-width: 500px;">
            <!-- Profile Image -->
            <div class="align-items-center">
                <img src="{{ asset('images/' . $appointment->lecturer->profile_picture) }}" alt="Profile Picture"
                    class="rounded-circle mb-3" width="100" height="100">
            </div>

            <!-- Name -->
            <h5 class="fw-bold"> {{ $appointment->lecturer->lecturer_name }} </h5>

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

            <div class="pt-4">
                <a href="{{ route('student.dashboard') }}" class="btn btn-danger px-6 py-2">Home</a>
                <a href="{{ route('book.edit.booking', $appointment->id) }}" class="btn btn-warning px-6 py-2">Reschedule</a>
            </div>

        </div>
    </div>
@endsection
