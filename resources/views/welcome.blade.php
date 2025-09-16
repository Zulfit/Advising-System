<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>EduConnect Scheduler</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />
    
    <!-- Styles / Scripts -->
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    @endif

    <style>
        /* Background Image */
        body {
            background: url("{{ asset('background.png') }}") no-repeat center center fixed;
            background-size: cover;
            font-family: 'Instrument Sans', Arial, sans-serif;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            position: relative;
        }

        /* Overlay for Blur Effect */
        .overlay {
            background: rgba(0, 0, 0, 0.5);
            position: absolute;
            width: 100%;
            height: 100%;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        /* Container Box */
        .container {
            background: rgba(255, 255, 255, 0.95);
            padding: 30px;
            text-align: center;
            width: 400px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.3);
        }

        /* Logo */
        .logo {
            width: 150px;
            margin-bottom: 10px;
            display: block;
            margin:0 auto; /* Centers the image */
        }

        /* Headings */
        h1 {
            font-size: 24px;
            font-weight: bold;
            margin-bottom: 5px;
        }

        h2 {
            font-size: 16px;
            color: #3b5998;
            margin-bottom: 20px;
        }

        /* Buttons */
        .role-btn {
            display: block;
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            border: none;
            border-radius: 5px;
            background-color: #2c3e50;
            color: white;
            font-size: 16px;
            cursor: pointer;
            transition: 0.3s;
        }

        .role-btn:hover {
            background-color: #1a252f;
        }

        /* Click to Register */
        p {
            font-size: 12px;
            color: gray;
            margin-top: 10px;
        }
    </style>
</head>
<body>
    <div class="overlay">
        <div class="container">
            <img src="{{ asset('images/uniten-logo.png') }}" alt="UNITEN Logo" class="logo">
            <h1>EDUCONNECT SCHEDULER</h1>
            <h2>ACADEMIC CONSULTATION BOOKING SYSTEM</h2>
            <button class="role-btn" onclick="window.location.href='{{ route('lecturer.login') }}'">LECTURER</button>
            <button class="role-btn" onclick="window.location.href='{{ route('student.login') }}'">STUDENT</button>
            <p>CLICK YOUR ROLE FOR LOGIN / REGISTER</p>
        </div>
    </div>
</body>
</html>
