@extends('layouts.layout')

@section('content')
    <div class="container mt-4">
        <h5>View Profile</h5>

        <div class="container mt-5">
            <div class="profile-container shadow bg-white rounded p-4">
                <div class="row align-items-center">
                    <!-- Profile Image (Larger Column) -->
                    <div class="col-md-4 text-center">
                        <img src="{{ asset('images/'.$student->profile_picture) }}" class="profile-img rounded img-fluid">
                    </div>
        
                    <!-- Profile Details (Smaller Column) -->
                    <div class="col-md-8">
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <h5 class="fw-bold m-0">{{ $student->student_name }}</h5>
                            <a href="{{ route('profile.edit',$student->id) }}" class="text-decoration-none">Edit</a>
                        </div>
        
                        <div class="row gy-3"> <!-- Add vertical spacing -->
                            <div class="col-md-4 text-muted">Student ID</div>
                            <div class="col-md-8">{{ $student->student_id }}</div>
        
                            <div class="col-md-4 text-muted">Email</div>
                            <div class="col-md-8">{{ $student->student_email }}</div>
        
                            <div class="col-md-4 text-muted">Program</div>
                            <div class="col-md-8">{{ $student->program }}</div>
        
                            <div class="col-md-4 text-muted">Advisor</div>
                            <div class="col-md-8">{{ $student->advisor }}</div>
        
                            <div class="col-md-4 text-muted">Contact Number</div>
                            <div class="col-md-8">{{ $student->contact_num }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        


    </div>
@endsection
