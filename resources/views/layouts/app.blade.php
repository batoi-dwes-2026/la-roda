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
        <nav>
            <a href="{{ route('cataleg') }}">Catàleg</a>
            <a href="{{ route('serveis.create') }}">Oferir un servici</a>
        </nav>
        @isset($usuarisDemo)
            <form class="selector-usuari" method="post" action="{{ route('demo.membres.update', $membreActual) }}" data-demo-user-form>
                @csrf
                <label for="membre_demo">Provar com</label>
                <select id="membre_demo" data-demo-user-select>
                    @foreach ($usuarisDemo as $membreDemo)
                        <option value="{{ route('demo.membres.update', $membreDemo) }}" @selected($membreDemo->is($membreActual))>
                            {{ $membreDemo->name }} · {{ $membreDemo->saldo_tokens }} tokens
                        </option>
                    @endforeach
                </select>
                <button type="submit">Canviar</button>
            </form>
            <script>
                document.querySelector('[data-demo-user-form]').addEventListener('submit', (event) => {
                    event.currentTarget.action = document.querySelector('[data-demo-user-select]').value;
                });
            </script>
        @endisset
    </header>

    <main>
        @if (session('status'))
            <p class="missatge missatge-correcte" role="status">{{ session('status') }}</p>
        @endif

        @if (session('error'))
            <p class="missatge missatge-error" role="alert">{{ session('error') }}</p>
        @endif

        @if ($errors->any())
            <div class="missatge missatge-error" role="alert">
                <strong>Revisa el formulari:</strong>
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
