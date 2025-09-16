@extends('layouts.layout_lecturer')

@section('content')
    <div class="container mt-4">
        <h4 class="fw-bold text-uppercase">Appointment Details & Location</h4>

        @php
            $id = Auth::user()->user_id;
            $user_id = App\Models\Lecturer::where('lecturer_id', $id)->value('id');
            $book = App\Models\Book::where('user_id', $user_id)->first();
            $availability = is_array($book?->availability)
                ? $book->availability
                : json_decode($book?->availability, true) ?? [];
        @endphp

        <form action="{{ $book ? route('create_appointment.update', $book->id) : route('create_appointment.store') }}"
            method="POST">
            @csrf
            @if ($book)
                @method('PUT')
            @endif

            <div class="card shadow-sm p-4 bg-white rounded">

                <!-- Availability Section -->
                <div class="border p-3 mt-2 rounded bg-light">
                    <div class="row text-center fw-bold mb-2">
                        <div class="col-2">Day</div>
                        <div class="col-8">Available Time</div>
                        <div class="col-2">Action</div>
                    </div>

                    @foreach (['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'] as $day)
                        <div class="row align-items-center mb-2">
                            <div class="col-2 d-flex align-items-center">
                                <input type="checkbox" class="form-check-input me-2 day-checkbox" name="days[]"
                                    value="{{ $day }}" id="day-{{ strtolower($day) }}"
                                    {{ isset($availability[$day]) ? 'checked' : '' }}>
                                <label class="fw-semibold text-nowrap"
                                    for="day-{{ strtolower($day) }}">{{ $day }}</label>
                            </div>

                            <div class="col-8 time-slots" id="time-slots-{{ strtolower($day) }}">
                                @php
                                    $times = $availability[$day] ?? [];
                                @endphp
                                @forelse ($times['start'] ?? [] as $index => $startTime)
                                    <div class="d-flex align-items-center mb-2">
                                        <input type="time" name="times[{{ strtolower($day) }}][start][]"
                                            class="form-control text-center mx-1" value="{{ $startTime }}">
                                        <span class="mx-2">-</span>
                                        <input type="time" name="times[{{ strtolower($day) }}][end][]"
                                            class="form-control text-center mx-1"
                                            value="{{ $times['end'][$index] ?? '' }}">
                                        <button class="btn btn-danger btn-sm ms-2 remove-time">×</button>
                                    </div>
                                @empty
                                    <div class="d-flex align-items-center mb-2">
                                        <input type="time" name="times[{{ strtolower($day) }}][start][]"
                                            class="form-control text-center mx-1">
                                        <span class="mx-2">-</span>
                                        <input type="time" name="times[{{ strtolower($day) }}][end][]"
                                            class="form-control text-center mx-1">
                                        <button class="btn btn-danger btn-sm ms-2 remove-time">×</button>
                                    </div>
                                @endforelse
                            </div>

                            <div class="col-2 text-center">
                                <button type="button" class="btn btn-outline-dark btn-sm add-time"
                                    data-day="{{ strtolower($day) }}">+</button>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Meeting Platform Selection -->
                <div class="mb-3">
                    <label class="fw-semibold d-flex align-items-center pt-4">
                        <i class="bi bi-geo-alt-fill text-danger me-2"></i> Which platform do you want to meet?
                    </label>
                    <select class="form-select" name="platform">
                        <option value="">Choose</option>
                        <option value="Google Meet"
                            {{ old('platform', $book?->platform) == 'Google Meet' ? 'selected' : '' }}>Google Meet</option>
                        <option value="Microsoft Teams"
                            {{ old('platform', $book?->platform) == 'Microsoft Teams' ? 'selected' : '' }}>Microsoft Teams
                        </option>
                        <option value="In-person meeting"
                            {{ old('platform', $book?->platform) == 'In-person meeting' ? 'selected' : '' }}>In-person
                            meeting</option>
                    </select>
                </div>

                <!-- Other Settings -->
                <div class="mb-3">
                    <label class="fw-semibold d-flex align-items-center">
                        <i class="bi bi-play-circle text-warning me-2"></i> Start time of each booking
                    </label>
                    <select class="form-select w-50" name="duration">
                        <option value="20" {{ old('duration', $book?->duration) == 20 ? 'selected' : '' }}>Every 20
                            minutes</option>
                        <option value="30" {{ old('duration', $book?->duration) == 30 ? 'selected' : '' }}>Every 30
                            minutes</option>
                        <option value="60" {{ old('duration', $book?->duration) == 60 ? 'selected' : '' }}>Every 1 hour
                        </option>
                    </select>
                </div>

                <!-- Padding Between Bookings -->
                <div class="mb-3">
                    <label class="fw-semibold d-flex align-items-center">
                        <i class="bi bi-plus-circle text-success me-2"></i> Add gapping between bookings
                    </label>
                    <select class="form-select w-50" name="padding">
                        <option value="10" {{ old('padding', $book?->padding) == 10 ? 'selected' : '' }}>Every 10
                            minutes</option>
                        <option value="15" {{ old('padding', $book?->padding) == 15 ? 'selected' : '' }}>Every 15
                            minutes</option>
                        <option value="30" {{ old('padding', $book?->padding) == 30 ? 'selected' : '' }}>Every 30
                            minutes</option>
                    </select>
                </div>

                <!-- Maximum Group Size -->
                <!-- Maximum Group Size -->
                <div class="mb-3">
                    <label class="fw-semibold d-flex align-items-center">
                        <i class="bi bi-people text-primary me-2"></i> Maximum group size
                    </label>
                    <div class="d-flex align-items-center">
                        <input name="size" type="number" class="form-control text-center w-25 mx-2" min="1"
                            max="5" step="1" value="{{ old('size', $book?->size) }}">

                    </div>
                    <small class="text-muted">Allow <b>5</b> booking(s) for each time slot</small>
                </div>

                <div class="text-center mt-4">
                    <button class="btn btn-primary px-5 py-2">{{ $book ? 'Update' : 'Save' }} Appointment</button>
                </div>
            </div>
        </form>
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            document.querySelectorAll(".add-time").forEach(button => {
                button.addEventListener("click", function() {
                    let day = this.getAttribute("data-day");
                    let container = document.getElementById(`time-slots-${day}`);

                    let newTimeSlot = document.createElement("div");
                    newTimeSlot.classList.add("d-flex", "align-items-center", "mb-2");

                    newTimeSlot.innerHTML = `
                        <input type="time" name="times[${day}][start][]" class="form-control text-center mx-1">
                        <span class="mx-2">-</span>
                        <input type="time" name="times[${day}][end][]" class="form-control text-center mx-1">
                        <button class="btn btn-danger btn-sm ms-2 remove-time">×</button>
                    `;

                    container.appendChild(newTimeSlot);
                });
            });

            document.addEventListener("click", function(event) {
                if (event.target.classList.contains("remove-time")) {
                    event.target.parentElement.remove();
                }
            });
        });
    </script>
@endsection
