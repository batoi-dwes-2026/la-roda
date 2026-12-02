<!doctype html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ __('Recorregut d\'una petició Laravel') }}</title>
    <style>
        body { font-family: system-ui, sans-serif; line-height: 1.6; margin: 2rem auto; max-width: 48rem; padding: 0 1rem; }
        code { background: #f1f1f1; padding: 0.15rem 0.35rem; }
        li { margin-block: 0.6rem; }
    </style>
</head>
<body>
    <x-selector-idioma />
    <main>
        <h1>{{ __('Recorregut d\'una petició Laravel') }}</h1>
        <ol>
            <li><strong>{{ __('Petició:') }}</strong> {{ __('el navegador envia') }} <code>GET /recorregut?nom=Aina</code>.</li>
            <li><strong>{{ __('Ruta:') }}</strong> <code>routes/web.php</code> {{ __('associa l\'URL al controlador.') }}</li>
            <li><strong>{{ __('Controlador:') }}</strong> {{ __('valida el paràmetre i coordina la resposta.') }}</li>
            <li><strong>{{ __('Servei:') }}</strong> <code>RecorregutService</code> {{ __('prepara les dades sense consultar cap base de dades.') }}</li>
            <li><strong>{{ __('Vista:') }}</strong> {{ __('Blade transforma les dades en HTML.') }}</li>
            <li><strong>{{ __('Resposta:') }}</strong> {{ __('Laravel retorna esta pàgina amb HTTP 200.') }}</li>
        </ol>

        <h2>{{ __('Resposta generada') }}</h2>
        <p>{{ $resposta['missatge'] }}</p>
        <p>{{ __('Nom rebut:') }} <strong>{{ $resposta['nom'] }}</strong></p>

        <p><a href="{{ route('recorregut', ['nom' => 'Aina']) }}">{{ __("Repetir l'exemple amb Aina") }}</a></p>
    </main>
</body>
</html>
