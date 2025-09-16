@extends('layouts.layout')

@section('content')
    <div class="container mt-5">
        <div class="booking-container shadow bg-white rounded p-4">
            <h4 class="mb-3">Book</h4>

            @php
                $formattedDate = \Carbon\Carbon::parse($data['date'])->format('l, F j, Y');
            @endphp

            <div class="bg-secondary-subtle p-3 rounded">
                <p class="mb-1 pb-1"><i class="bi bi-person me-2"></i> {{ $lecturer->lecturer_name }}</p>
                <p class="mb-1 pb-1"><i class="bi bi-calendar-event me-2"></i> {{ $formattedDate }}</p>
                <p class="mb-1 pb-1">
                    <i class="bi bi-clock me-2"></i>
                    {{ $data['duration'] }} minutes • {{ $data['time'] }}
                </p>
                <p class="mb-0 pb-1"><i class="bi bi-geo-alt me-2"></i> {{ $lecturer->room_num }}</p>
            </div>


            <!-- Email Section -->
            <div class="card mt-4">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <div>
                        <i class="bi bi-envelope"></i> <strong>Email</strong>
                    </div>
                    {{-- <a href="#" class="text-decoration-none">Edit</a> --}}
                </div>
                <div class="card-body">
                    <div class="mb-2 pt-4">
                        <label class="form-label fw-semibold">From name</label>
                        <input type="text" class="form-control text-secondary" value="{{ $authUser->name }}" readonly>
                    </div>
                    <div class="mb-2">
                        <label class="form-label fw-semibold">From email</label>
                        <input type="text" class="form-control text-secondary" value="{{ $authUser->email }}" readonly>
                    </div>
                    <div class="mb-2">
                        <label class="form-label fw-semibold">To</label>
                        <input type="text" class="form-control text-secondary" value="{{ $lecturer->lecturer_email }}"
                            readonly>
                    </div>
                    <div class="mb-2">
                        <label class="form-label fw-semibold">Email subject</label>
                        <input type="text" class="form-control text-secondary" value="Meeting with {{ $authUser->name }}"
                            readonly>
                    </div>
                    <div class="mb-2">
                        @php
                            $cleaned = preg_replace(
                                '/\b(bin|binti|ts|dr|ir|mr|mrs|ms|madam)\b/i',
                                '',
                                $lecturer->lecturer_name,
                            );
                            $cleaned_name = preg_replace('/\s+/', ' ', trim($cleaned));
                            $parts = explode(' ', strtolower($cleaned_name)); // Convert to lowercase first

                            $first_name = isset($parts[0]) ? Str::ucfirst($parts[0]) : '';

                            $name = strtolower($lecturer->lecturer_name);

                            if (str_contains($name, 'binti')) {
                                $salutation = 'Madam';
                            } elseif (str_contains($name, 'bin')) {
                                $salutation = 'Sir';
                            } else {
                                $salutation = 'Lecturer'; // Fallback if gender can't be determined
                            }
                        @endphp

                        <label class="form-label fw-semibold">Email content</label>
                        <textarea class="form-control text-secondary" rows="6" readonly>

Hello, {{ $salutation }} {{ $first_name }},

I have successfully scheduled a meeting with you on {{ $data['time'] }}.

Thank you.
                    </textarea>
                    </div>
                </div>
            </div>

            <!-- Confirm Button -->
            <div class="text-center mt-4">
                <form action="{{ route('book_appointment.store') }}" method="POST" class="text-center mt-4">
                    @csrf
                    <input type="hidden" name="purpose" value="{{ $data['purpose'] }}">
                    <input type="hidden" name="size" value="{{ $data['size'] }}">
                    <input type="hidden" name="duration" value="{{ $data['duration'] }}">
                    <input type="hidden" name="date" value="{{ $data['date'] }}">
                    <input type="hidden" name="time" value="{{ $data['time'] }}">
                    <input type="hidden" name="lecturer_id" value="{{ $lecturer->id }}">

                    @if (isset($data['appointment_id']))
                        <input type="hidden" name="appointment_id" value="{{ $data['appointment_id'] }}">
                    @endif

                    <button type="submit" class="btn btn-primary btn-booking">Confirm Booking</button>
                </form>

            </div>
        </div>
    </div>
@endsection
