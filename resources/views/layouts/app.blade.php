{{-- Estructura comuna: les pàgines filles omplin title i content amb @section.
    @auth adapta la navegació a la sessió; route() genera URL i __() traduïx textos. --}}
<!doctype html>
@php($idiomaFormulari = app()->getLocale())
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title lang="{{ $idiomaFormulari }}">@yield('title', __('La Roda · Banc del Temps'))</title>
    <link rel="stylesheet" href="{{ asset('styles.css') }}">
</head>
<body>
    <header class="capcalera">
        <a class="marca" href="{{ route('cataleg') }}">
            <span aria-hidden="true">↻</span>
            <span><strong>La Roda</strong><small>{{ __('Banc del Temps') }}</small></span>
        </a>
        <nav>
            <a href="{{ route('cataleg') }}">{{ __('Catàleg') }}</a>
            @auth
                <a href="{{ route('serveis.create') }}">{{ __('Oferir un servici') }}</a>
                <form method="post" action="{{ route('logout') }}">
                    @csrf
                    <button class="enllac-boto" type="submit">{{ __('Tancar sessió') }}</button>
                </form>
            @else
                <a href="{{ route('login') }}">{{ __('Iniciar sessió') }}</a>
            @endauth
            <x-selector-idioma />
        </nav>
    </header>

    <main>
        @if (session('status'))
            <p class="missatge missatge-correcte" role="status" lang="{{ app()->getLocale() }}">{{ session('status') }}</p>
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
        <p>{{ __('La Roda · reconstrucció Laravel del projecte R2') }}</p>
    </footer>
</body>
</html>
