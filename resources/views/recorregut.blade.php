<!doctype html>
<html lang="ca">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Recorregut d'una petició Laravel</title>
    <style>
        body { font-family: system-ui, sans-serif; line-height: 1.6; margin: 2rem auto; max-width: 48rem; padding: 0 1rem; }
        code { background: #f1f1f1; padding: 0.15rem 0.35rem; }
        li { margin-block: 0.6rem; }
    </style>
</head>
<body>
    <main>
        <h1>Recorregut d'una petició Laravel</h1>
        <ol>
            <li><strong>Petició:</strong> el navegador envia <code>GET /recorregut?nom=Aina</code>.</li>
            <li><strong>Ruta:</strong> <code>routes/web.php</code> associa l'URL al controlador.</li>
            <li><strong>Controlador:</strong> valida el paràmetre i coordina la resposta.</li>
            <li><strong>Servei:</strong> <code>RecorregutService</code> prepara les dades sense consultar cap base de dades.</li>
            <li><strong>Vista:</strong> Blade transforma les dades en HTML.</li>
            <li><strong>Resposta:</strong> Laravel retorna esta pàgina amb HTTP 200.</li>
        </ol>

        <h2>Resposta generada</h2>
        <p>{{ $resposta['missatge'] }}</p>
        <p>Nom rebut: <strong>{{ $resposta['nom'] }}</strong></p>

        <p><a href="{{ route('recorregut', ['nom' => 'Aina']) }}">Repetir l'exemple amb Aina</a></p>
    </main>
</body>
</html>
