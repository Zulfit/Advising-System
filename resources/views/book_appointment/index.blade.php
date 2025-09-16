@extends('layouts.layout')

@section('content')
    <div class="container mt-4">
        <!-- Page Title -->
        <h3 class="fw-bold">Book Appointment</h3>

        <div class="mb-4">
            <form action="{{ route('book_appointment.index') }}" method="GET" class="d-flex">
                <input type="text" name="search" class="form-control me-2" placeholder="Search lecturer by name" value="{{ request('search') }}">
                <button type="submit" class="btn btn-primary">Search</button>
            </form>
        </div>

        <!-- Lecturer Cards (Hardcoded) -->
        <div class="row row-cols-1 row-cols-md-3 g-4">
            @foreach ($lecturers as $lecturer)
                <div class="col-md-4 mb-4">
                    <div class="card_appointment shadow position-relative">
                        <img src="{{ asset('images/' . ($lecturer->profile_picture ?? 'default-avatar.png')) }}" class="card-img-top">
                        <div class="card-body-appointment position-absolute text-center bottom-0">
                            <h6 class="fw-bold">
                                <i class="bi bi-person-circle"></i> {{ $lecturer->lecturer_name }}
                            </h6>
                            <div class="mt-auto d-flex justify-content-between">
                                <a href="{{ route('profile_lecturer.show',$lecturer->id) }}" class="btn btn-outline-secondary">View Profile</a>
                                <a href="{{ route('book.create',$lecturer->id) }}" class="btn btn-danger">Book</a>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div> <!-- End Row -->
    </div> <!-- End Container -->
@endsection
