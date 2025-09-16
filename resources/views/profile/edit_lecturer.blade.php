@extends('layouts.layout')

@section('content')
@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

@if ($errors->any())
    <div class="alert alert-danger">
        <strong>There were some problems with your input:</strong>
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="container mt-4">
    <h5>Edit Profile</h5>

    <div class="container mt-4">
        <div class="profile-container shadow bg-white rounded p-4">
            <form action="{{ route('profile_lecturer.update', $lecturer->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="row align-items-center">
                    <!-- Profile Image Upload -->
                    <div class="col-md-4 text-center">
                        <img src="{{ asset('images/' . ($lecturer->profile_picture ?? 'avatar.webp')) }}" class="profile-img rounded img-fluid mb-3">
                        <input type="file" name="profile_picture" class="form-control">
                    </div>

                    <!-- Editable Profile Fields -->
                    <div class="col-md-8">
                        <div class="row gy-3">
                            <div class="col-md-4 text-muted">Name</div>
                            <div class="col-md-8">
                                <input type="text" name="lecturer_name" class="form-control" value="{{ $lecturer->lecturer_name }}">
                            </div>

                            <div class="col-md-4 text-muted">Email</div>
                            <div class="col-md-8">
                                <input type="email" name="lecturer_email" class="form-control" value="{{ $lecturer->lecturer_email }}">
                            </div>

                            <div class="col-md-4 text-muted">Room Number</div>
                            <div class="col-md-8">
                                <input type="text" name="room_num" class="form-control" value="{{ $lecturer->room_num }}">
                            </div>

                            <div class="col-md-4 text-muted">Contact Number</div>
                            <div class="col-md-8">
                                <input type="text" name="contact_num" class="form-control" value="{{ $lecturer->contact_num }}">
                            </div>
                        </div>

                        <div class="text-end mt-4">
                            <a href="{{ route('lecturer.profile') }}" class="btn btn-secondary">Cancel</a>
                            <button type="submit" class="btn btn-primary px-4">Save Changes</button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
