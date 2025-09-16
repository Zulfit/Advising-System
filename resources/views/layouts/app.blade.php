<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title')</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <div class="container">
        <header>
            @isset($header)
                <h1>{{ $header }}</h1>
            @endisset
        </header>

        <!-- Page Content -->
        <main>
            @yield('content')
        </main>
    </div>
</body>
</html>