<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lecturer Signup - Academic Consultation Booking</title>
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

        /* Signup container */
        .signup-box {
            background: rgba(255, 255, 255, 0.9);
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            width: 450px;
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

        /* Logo */
        .logo {
            width: 150px;
            margin-bottom: 10px;
        }

        /* Links */
        .text-muted {
            font-size: 0.9rem;
        }
    </style>
</head>
<body>

    <div class="signup-box">
        <img src="{{ asset('images/uniten-logo.png') }}" alt="UNITEN Logo" class="logo">
    

        <form action="{{ route('signup_lecturer.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <input type="text" name="lecturer_name" class="form-control" placeholder="Full Name" required>
            </div>
            <div class="mb-3">
                <input type="text" name="lecturer_id" class="form-control" placeholder="Lecturer ID" required>
            </div>
            <div class="mb-3">
                <input type="email" name="lecturer_email" class="form-control" placeholder="Email" required>
            </div>
            <div class="mb-3">
                <input type="password" name="password" class="form-control" placeholder="Password" required>
            </div>
            <div class="mb-3">
                <input type="password" name="password_confirmation" class="form-control" placeholder="Confirm Password" required>
            </div>
            <button type="submit" class="btn btn-primary">REGISTER</button>
        </form>

        <div class="mt-3">
            <span class="text-muted">Already registered?</span>
            <a href="{{ route('lecturer.login') }}" class="fw-bold">Login here</a>
        </div>
    </div>

</body>
</html>

