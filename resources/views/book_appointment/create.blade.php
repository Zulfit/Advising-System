@extends('layouts.layout')

@section('content')
    @if (is_null($lecturer) || empty($lecturer->availability) || collect($lecturer->availability)->filter()->isEmpty())
        <div class="container mt-4 text-center">
            <div class="alert alert-warning fw-semibold">
                This lecturer currently has no available time slots.
            </div>
            <p class="text-muted">Redirecting you back in 5 seconds...</p>
            <a href="{{ url()->previous() }}" class="btn btn-secondary mt-3">
                ← Back to previous page
            </a>
        </div>

        <script>
            setTimeout(() => {
                window.location.href = "{{ url()->previous() }}";
            }, 5000);
        </script>
    @else
        <form action="{{ route('book.confirm') }}" method="POST">
            @csrf
            <input type="hidden" name="lecturer_id" value="{{ $lecturer->user_id }}">
            <input type="hidden" name="duration" value="{{ $lecturer->duration }}">
            <input type="hidden" name="date" id="selected-date-input">
            <input type="hidden" name="time" id="selected-time-input">
            @if (isset($appointment))
                <input type="hidden" name="appointment_id" value="{{ old('appointment_id', $appointment->id ?? '') }}">
            @endif

            <div class="container mt-4">
                <h4 class="fw-bold">Book</h4>
                <div class="card shadow-sm p-4 bg-white rounded">

                    <div class="row">
                        <!-- Left -->
                        <div
                            class="col-md-6 border-end d-flex flex-column align-items-center justify-content-center text-center">
                            <div class="d-flex align-items-center mb-3">
                                <i class="bi bi-people fs-5 me-2"></i>
                                <label class="fw-semibold">Group size</label>
                                <select name="size" class="form-select ms-2 w-auto">
                                    @for ($i = 1; $i <= $lecturer->size; $i++)
                                        <option value="{{ $i }}"
                                            {{ old('size', $appointment->size ?? '') == $i ? 'selected' : '' }}>
                                            {{ $i }}</option>
                                    @endfor
                                </select>
                            </div>

                            <div id="calendar"></div>

                            <div class="mt-3">
                                <button class="btn btn-outline-dark" type="button">
                                    <i class="bi bi-clock me-1"></i> {{ $lecturer->duration }} minutes
                                </button>
                            </div>
                        </div>

                        <!-- Right -->
                        <div class="col-md-6 d-flex flex-column align-items-center justify-content-center">
                            <h5 id="selected-date" class="fw-semibold">Select a day from calendar</h5>
                            <div id="time-slot-container" class="d-flex flex-column gap-2 mt-3 w-50">
                                <p class="text-muted">Please choose a day from the calendar.</p>
                            </div>
                        </div>
                    </div>

                    <!-- Purpose -->
                    <div class="mb-4 pt-4">
                        <label for="purpose" class="fw-semibold">Purpose of Appointment</label>
                        <textarea name="purpose" class="form-control @error('purpose') is-invalid @enderror" rows="3"
                            placeholder="Enter the purpose...">{{ old('purpose', $appointment->purpose ?? '') }}</textarea>
                        @error('purpose')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <!-- Continue -->
                    <div class="text-center mt-4">
                        <button type="submit" class="btn btn-primary px-6 py-2 btn-booking" id="continue-btn" disabled>
                            {{ isset($appointment) ? 'Update Booking' : 'Continue' }}
                        </button>                                               
                    </div>
                </div>
            </div>
        </form>

        <script>
            const availability = @json($lecturer->availability);
            const duration = {{ $lecturer->duration }};
            const padding = {{ $lecturer->padding }};
            const bookedSlots = @json($bookedSlots);

            const continueBtn = document.getElementById('continue-btn');
            const dateInput = document.getElementById('selected-date-input');
            const timeInput = document.getElementById('selected-time-input');

            function timeToMinutes(timeStr) {
                const [hrs, mins] = timeStr.split(':').map(Number);
                return hrs * 60 + mins;
            }

            function minutesToTimeString(minutes, formatAMPM = true) {
                const date = new Date(0, 0, 0, Math.floor(minutes / 60), minutes % 60);
                return date.toLocaleTimeString('en-US', {
                    hour: 'numeric',
                    minute: '2-digit',
                    hour12: formatAMPM,
                });
            }

            function generateTimeSlots(start, end, duration, padding) {
                const slots = [];
                let startMin = timeToMinutes(start);
                const endMin = timeToMinutes(end);

                while (startMin + duration <= endMin) {
                    const endMinSlot = startMin + duration;
                    slots.push({
                        start: minutesToTimeString(startMin),
                        end: minutesToTimeString(endMinSlot),
                    });
                    startMin += duration + padding;
                }

                return slots;
            }

            function enableContinueIfReady() {
                continueBtn.disabled = !(dateInput.value && timeInput.value);
            }

            function selectTime(button, timeRange) {
                document.querySelectorAll('.time-slot').forEach(btn => btn.classList.remove('btn-primary'));
                button.classList.add('btn-primary');
                timeInput.value = timeRange;
                enableContinueIfReady();
            }

            function renderTimeSlots(day) {
                const timeSection = document.getElementById('time-slot-container');
                timeSection.innerHTML = '';

                if (!availability[day]) {
                    timeSection.innerHTML = '<p class="text-muted">No availability on this day.</p>';
                    return;
                }

                const starts = availability[day]['start'];
                const ends = availability[day]['end'];
                const dateStr = document.getElementById('selected-date-input').value;
                const bookedForDay = bookedSlots[dateStr] || [];

                for (let i = 0; i < starts.length; i++) {
                    const slots = generateTimeSlots(starts[i], ends[i], duration, padding);
                    slots.forEach(slot => {
                        const label = `${slot.start} - ${slot.end}`;
                        const isBooked = bookedForDay.includes(label);

                        const btn = document.createElement('button');
                        btn.className = 'btn w-100 py-2 time-slot ' + (isBooked ? 'btn-secondary disabled' :
                            'btn-outline-dark');
                        btn.type = 'button';
                        btn.textContent = label;

                        if (!isBooked) {
                            btn.onclick = () => selectTime(btn, label);
                        } else {
                            btn.disabled = true;
                        }

                        timeSection.appendChild(btn);
                    });
                }
            }


            document.addEventListener("DOMContentLoaded", function() {
                flatpickr("#calendar", {
                    inline: true,
                    enableTime: false,
                    dateFormat: "Y-m-d",
                    minDate: "today",
                    onChange: function(selectedDates, dateStr) {
                        const date = new Date(dateStr);
                        const day = date.toLocaleString('en-US', {
                            weekday: 'short'
                        });

                        const dayKey = {
                            'Mon': 'Mon',
                            'Tue': 'Tue',
                            'Wed': 'Wed',
                            'Thu': 'Thu',
                            'Fri': 'Fri',
                            'Sat': 'Sat',
                            'Sun': 'Sun'
                        } [day];

                        dateInput.value = dateStr;
                        enableContinueIfReady();
                        renderTimeSlots(dayKey);

                        const formattedDate = date.toLocaleDateString('en-US', {
                            weekday: 'long',
                            month: 'long',
                            day: 'numeric'
                        });
                        document.getElementById('selected-date').textContent = formattedDate;

                        document.getElementById('time-slot-container').scrollIntoView({
                            behavior: 'smooth'
                        });
                    }
                });
            });
        </script>

        <!-- Flatpickr CDN -->
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
        <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    @endif
@endsection
