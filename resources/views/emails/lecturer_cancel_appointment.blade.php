<!DOCTYPE html>
<html>

<head>
    <title>Cancelled Meeting with {{ $lecturer->lecturer_name }}</title>
</head>

@php
    $cleaned = preg_replace('/\b(bin|binti)\b/i', '', $student->student_name);
    $cleaned_name = preg_replace('/\s+/', ' ', trim($cleaned));
    $parts = explode(' ', $cleaned_name);

    if (count($parts) > 2) {
        $middle = implode(' ', array_slice($parts, 1, -1)); // Get everything between first and last
    } else {
        $middle = null; // No middle name if only two parts
    }
@endphp

<body>
    <p>Hello {{ $middle }},</p>

    <p>I hope this message finds you well.</p>

    <p>I would like to inform you that I have to cancel our scheduled meeting on <strong>{{ $date }}</strong> at
        <strong>{{ $time }}</strong>.</p>

    <p>I apologize for any inconvenience this may cause and truly appreciate your time and understanding.</p>

    <p>Thank you.</p>

    <p>Best regards,<br>
        {{ $lecturer->lecturer_name }}</p>
</body>

</html>
