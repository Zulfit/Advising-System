@extends('layouts.layout')

@section('content')
<div class="container mt-4">
    <h5>Edit Profile</h5>

    <div class="container mt-4">
        <div class="profile-container shadow bg-white rounded p-4">
            <form action="{{ route('profile.update', $student->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="row align-items-center">
                    <!-- Profile Image Upload -->
                    <div class="col-md-4 text-center">
                        <img src="{{ asset('images/' . ($student->profile_picture ?? 'avatar.webp')) }}" class="profile-img rounded img-fluid mb-3">
                        <input type="file" name="profile_picture" class="form-control">
                    </div>

                    <!-- Editable Profile Fields -->
                    <div class="col-md-8">
                        <div class="row gy-3">
                            <div class="col-md-4 text-muted">Name</div>
                            <div class="col-md-8">
                                <input type="text" name="student_name" class="form-control" value="{{ $student->student_name }}">
                            </div>

                            <div class="col-md-4 text-muted">Student ID</div>
                            <div class="col-md-8">
                                <input type="text" name="student_id" class="form-control" value="{{ $student->student_id }}" readonly>
                            </div>

                            <div class="col-md-4 text-muted">Email</div>
                            <div class="col-md-8">
                                <input type="email" name="student_email" class="form-control" value="{{ $student->student_email }}">
                            </div>

                            <div class="col-md-4 text-muted">Program</div>
                            <div class="col-md-8">
                                <input type="text" name="program" class="form-control" value="{{ $student->program }}">
                            </div>

                            <div class="col-md-4 text-muted">Advisor</div>
                            <div class="col-md-8">
                                <input type="text" name="advisor" class="form-control" value="{{ $student->advisor }}">
                            </div>

                            <div class="col-md-4 text-muted">Contact Number</div>
                            <div class="col-md-8">
                                <input type="text" name="contact_num" class="form-control" value="{{ $student->contact_num }}">
                            </div>
                        </div>

                        <div class="text-end mt-4">
                            <a href="{{ route('profile.index') }}" class="btn btn-secondary">Cancel</a>
                            <button type="submit" class="btn btn-primary px-4">Save Changes</button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
