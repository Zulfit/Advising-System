<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Academic Consultation Booking System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        /* Background image */
        body {
            background: url("{{ asset('background.png') }}") no-repeat center center fixed;
            background-size: cover;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        /* Login container */
        .login-box {
            background: rgba(255, 255, 255, 0.9);
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            width: 400px;
            text-align: center;
        }

        /* Input fields */
        .form-control {
            border-radius: 5px;
        }

        /* Buttons */
        .btn-primary {
            width: 100%;
            font-weight: bold;
        }

        /* Links */
        .text-muted {
            font-size: 0.9rem;
        }
    </style>
</head>
<body>

    <div class="login-box">
        <h4 class="fw-bold">HI, WELCOME TO UNITEN</h4>
        <p class="mb-4">ACADEMIC CONSULTATION BOOKING SYSTEM</p>

        <form action="{{ route('lecturer.login') }}" method="POST">
            @csrf
            <div class="mb-3">
                <input type="text" name="lecturer_id" class="form-control" placeholder="Lecturer ID" required>
            </div>
            <div class="mb-3">
                <input type="password" name="password" class="form-control" placeholder="Password" required>
            </div>
            <button type="submit" class="btn btn-primary">LOG IN</button>
        </form>

        <div class="mt-3">
            <a href="{{ route('signup_lecturer.index') }}" class="text-muted">Sign up if you’re a new user</a>
        </div>
    </div>

</body>
</html>
