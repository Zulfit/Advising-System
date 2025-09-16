<!DOCTYPE html>
<html>
<head>
    <title>Cancelled Meeting with {{ $student->student_name }}</title>
</head>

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

<body>
    <p>Hello {{ $salutation }} {{ $first_name }},</p>

    <p>I hope this message finds you well.</p>

    <p>I would like to inform you that I have to cancel our scheduled meeting on <strong>{{ $date }}</strong> at <strong>{{ $time }}</strong>.</p>

    <p>I apologize for any inconvenience this may cause and truly appreciate your time and understanding.</p>

    <p>Thank you.</p>

    <p>Best regards,<br>
    {{ $student->student_name }}</p>
</body>
</html>
