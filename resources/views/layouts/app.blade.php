<!doctype html>
<html lang="ca">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'La Roda · Banc del Temps')</title>
    <link rel="stylesheet" href="{{ asset('styles.css') }}">
</head>
<body>
    <header class="capcalera">
        <a class="marca" href="{{ route('cataleg') }}">
            <span aria-hidden="true">↻</span>
            <span><strong>La Roda</strong><small>Banc del Temps</small></span>
        </a>
    </header>

    <main>
        @yield('content')
    </main>

    <footer>
        <p>La Roda · reconstrucció Laravel del projecte R2</p>
    </footer>
</body>
</html>
