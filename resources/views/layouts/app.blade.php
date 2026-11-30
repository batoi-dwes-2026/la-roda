<!doctype html>
@php($idiomaFormulari = request()->routeIs('serveis.create') ? app()->getLocale() : 'ca')
<html lang="ca">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title lang="{{ $idiomaFormulari }}">@yield('title', 'La Roda · Banc del Temps')</title>
    <link rel="stylesheet" href="{{ asset('styles.css') }}">
</head>
<body>
    <header class="capcalera">
        <a class="marca" href="{{ route('cataleg') }}">
            <span aria-hidden="true">↻</span>
            <span><strong>La Roda</strong><small>Banc del Temps</small></span>
        </a>
        <nav>
            <a href="{{ route('cataleg') }}">Catàleg</a>
            @auth
                <a href="{{ route('serveis.create') }}">Oferir un servici</a>
                <form method="post" action="{{ route('logout') }}">
                    @csrf
                    <button class="enllac-boto" type="submit">Tancar sessió</button>
                </form>
            @else
                <a href="{{ route('login') }}">Iniciar sessió</a>
            @endauth
        </nav>
    </header>

    <main>
        @if (session('status'))
            <p class="missatge missatge-correcte" role="status" lang="{{ session('status_locale', 'ca') }}">{{ session('status') }}</p>
        @endif

        @if (session('error'))
            <p class="missatge missatge-error" role="alert">{{ session('error') }}</p>
        @endif

        @if ($errors->any())
            <div class="missatge missatge-error" role="alert" lang="{{ $idiomaFormulari }}">
                <strong>{{ __('serveis.revisa', locale: $idiomaFormulari) }}</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>

    <footer>
        <p>La Roda · reconstrucció Laravel del projecte R2</p>
    </footer>
</body>
</html>
