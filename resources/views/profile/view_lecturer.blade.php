@extends('layouts.layout_lecturer')

@section('content')

    <div class="container mt-4">
        <h5>View Profile</h5>

        <div class="container mt-5">
            <div class="profile-container shadow bg-white rounded p-4">
                <div class="row align-items-center">
                    <!-- Profile Image (Larger Column) -->
                    <div class="col-md-4 text-center">
                        <img src="{{ asset('images/' . $lecturer->profile_picture) }}" class="profile-img rounded img-fluid">
                    </div>

                    <!-- Profile Details (Smaller Column) -->
                    <div class="col-md-8">
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <h5 class="fw-bold m-0">{{ $lecturer->lecturer_name }}</h5>
                            @if (Auth::user()->role === 'Lecturer')
                                <a href="{{ route('profile_lecturer.edit',$lecturer->id) }}" class="text-decoration-none">Edit</a>
                            @endif
                        </div>

                        <div class="row gy-3"> <!-- Add vertical spacing -->
                            <div class="col-md-4 text-muted">Email</div>
                            <div class="col-md-8">{{ $lecturer->lecturer_email }}</div>

                            <div class="col-md-4 text-muted">Room Number</div>
                            <div class="col-md-8">{{ $lecturer->room_num }}</div>

                            <div class="col-md-4 text-muted">Contact Number</div>
                            <div class="col-md-8">{{ $lecturer->contact_num }}</em></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
