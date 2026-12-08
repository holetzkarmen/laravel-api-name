<!DOCTYPE html>
<html lang="hu">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Magyar nevek</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <h1><a href="{{ route('names.index') }}">Magyar nevek</a></h1>

    <main>
    @if (session('error'))
        <p class="error">{{ session('error') }}</p>
    @endif

    @yield('content')
    </main>
</body>
</html>
