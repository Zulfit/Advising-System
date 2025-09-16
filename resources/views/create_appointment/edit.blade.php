@extends('layouts.layout_lecturer')

@section('content')
    <div class="container mt-4">
        <h4 class="fw-bold text-uppercase">Edit Appointment Details & Location</h4>

        <form action="{{ route('create_appointment.update') }}" method="POST">
            @csrf

            <div class="card shadow-sm p-4 bg-white rounded">
                <div class="mb-3">
                    <label class="fw-semibold">Meeting Platform:</label>
                    <select class="form-select" name="platform">
                        <option value="Google Meet" {{ $book->platform == 'Google Meet' ? 'selected' : '' }}>Google Meet</option>
                        <option value="Microsoft Teams" {{ $book->platform == 'Microsoft Teams' ? 'selected' : '' }}>Microsoft Teams</option>
                        <option value="In-person meeting" {{ $book->platform == 'In-person meeting' ? 'selected' : '' }}>In-person meeting</option>
                    </select>
                </div>

                <div class="border p-3 mt-2 rounded bg-light">
                    <div class="row text-center fw-bold mb-2">
                        <div class="col-2">Day</div>
                        <div class="col-8">Available Time</div>
                        <div class="col-2">Action</div>
                    </div>

                    @foreach (['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'] as $day)
                        @php
                            $dayKey = strtolower($day);
                            $slots = $times[$dayKey] ?? [];
                        @endphp

                        <div class="row align-items-center mb-2">
                            <div class="col-2">
                                <label class="fw-semibold">{{ $day }}</label>
                            </div>

                            <div class="col-8 time-slots" id="time-slots-{{ $dayKey }}">
                                @foreach ($slots as $slot)
                                    <div class="d-flex align-items-center mb-2">
                                        <input type="time" name="times[{{ $dayKey }}][start][]" value="{{ $slot['start'] }}" class="form-control text-center mx-1">
                                        <span class="mx-2">-</span>
                                        <input type="time" name="times[{{ $dayKey }}][end][]" value="{{ $slot['end'] }}" class="form-control text-center mx-1">
                                    </div>
                                @endforeach
                            </div>

                            <div class="col-2 text-center">
                                <button type="button" class="btn btn-outline-dark btn-sm add-time" data-day="{{ $dayKey }}">+</button>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="text-center mt-4">
                    <button class="btn btn-primary px-5 py-2">Save Changes</button>
                </div>
            </div>
        </form>
    </div>
@endsection
