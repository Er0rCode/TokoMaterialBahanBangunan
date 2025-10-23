<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aplikasi Kasir - @yield('title')</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <div class="container">
        <nav class="navbar">
            <h1 class="navbar-brand">Aplikasi Kasir</h1>
            <div class="nav-links">
                <a href="{{ route('users.index') }}" class="nav-link">Manajemen User</a>
                <a href="{{ route('kasir.index') }}" class="nav-link">Kasir</a>
            </div>
        </nav>

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-error">
                {{ session('error') }}
            </div>
        @endif

        <main>
            @yield('content')
        </main>
    </div>
</body>
</html>