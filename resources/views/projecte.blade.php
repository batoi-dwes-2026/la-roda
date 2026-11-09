<!doctype html>
<html lang="ca">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Presentació de La Roda, el banc del temps que es reconstruirà amb Laravel durant el Repte 3.">
    <title>La Roda · Inici del projecte Laravel</title>
    <link rel="stylesheet" href="{{ asset('projecte.css') }}">
</head>
<body>
    <header class="capcalera">
        <a class="marca" href="{{ route('projecte') }}" aria-label="Presentació de La Roda">
            <span class="marca-icona" aria-hidden="true">↻</span>
            <span><strong>La Roda</strong><small>Banc del Temps</small></span>
        </a>
        <nav aria-label="Navegació principal">
            <a href="#producte">El producte</a>
            <a href="#abast">Abast d’R3</a>
            <a href="#arquitectura">Arquitectura</a>
        </nav>
    </header>

    <main>
        <section id="producte" class="hero">
            <div>
                <p class="etiqueta">R3M1 · Laravel arrancat</p>
                <h1>Compartim temps,<br><em>multipliquem habilitats.</em></h1>
                <p class="introduccio">La Roda és una comunitat on les persones oferixen allò que saben fer i usen tokens per demanar ajuda a altres membres.</p>
                <div class="accions">
                    <a class="boto boto-primari" href="#abast">Descobrir l’abast</a>
                    <a class="boto boto-secundari" href="{{ route('recorregut', ['nom' => 'Aina']) }}">Seguir una petició Laravel</a>
                </div>
            </div>

            <aside class="targeta-tokens" aria-labelledby="titol-tokens">
                <p class="etiqueta">Una economia de temps</p>
                <h2 id="titol-tokens">Com funciona?</h2>
                <ol>
                    <li><span>1</span> Oferixes una habilitat.</li>
                    <li><span>2</span> Una altra persona la sol·licita.</li>
                    <li><span>3</span> En completar-la, els tokens es transferixen.</li>
                </ol>
                <p class="nota">Els tokens representen temps compartit, no diners.</p>
            </aside>
        </section>

        <section id="abast" class="seccio">
            <div class="titol-seccio">
                <div>
                    <p class="etiqueta">Dos fluxos, un producte</p>
                    <h2>Què reconstruirem en R3?</h2>
                </div>
                <p>Partim de la versió PHP de l’R2 i migrem només dos casos d’ús acotats.</p>
            </div>

            <div class="graella-fluxos">
                <article>
                    <span class="numero">01</span>
                    <p class="fase">R3M3 · Server-rendered</p>
                    <h3>Publicar un servici</h3>
                    <p>Formulari, validació, regla de cost, persistència i resposta Blade.</p>
                    <small>Origen R2: <code>serveis/guardar.php</code></small>
                </article>
                <article>
                    <span class="numero">02</span>
                    <p class="fase">R3M4 · Canvi d’estat</p>
                    <h3>Gestionar un intercanvi</h3>
                    <p>Sol·licitud, finalització i transferència segura de tokens.</p>
                    <small>Origen R2: <code>intercanvis/*.php</code></small>
                </article>
            </div>

            <p class="limit-abast"><strong>Límit d’esta fita:</strong> R3M1 presenta el producte i el recorregut HTTP. Encara no simula catàlegs, formularis, BBDD ni autenticació.</p>
        </section>

        <section id="arquitectura" class="seccio seccio-fosca">
            <div class="titol-seccio">
                <div>
                    <p class="etiqueta">De PHP base a framework</p>
                    <h2>El mateix producte, responsabilitats més clares</h2>
                </div>
            </div>

            <div class="recorregut">
                <div><strong>Petició</strong><span>URL i dades</span></div>
                <span aria-hidden="true">→</span>
                <div><strong>Ruta</strong><span>decidix el controlador</span></div>
                <span aria-hidden="true">→</span>
                <div><strong>Controlador</strong><span>coordina el cas</span></div>
                <span aria-hidden="true">→</span>
                <div><strong>Domini i dades</strong><span>regles i persistència</span></div>
                <span aria-hidden="true">→</span>
                <div><strong>Blade</strong><span>genera l’HTML</span></div>
            </div>
        </section>

        <section class="seccio">
            <div class="titol-seccio">
                <div>
                    <p class="etiqueta">Full de ruta immediat</p>
                    <h2>Una base preparada per créixer</h2>
                </div>
            </div>
            <ol class="full-ruta">
                <li class="fet"><strong>R3M1</strong><span>Arrencada, producte i recorregut</span></li>
                <li><strong>R3M2</strong><span>Migracions, models i dades inicials</span></li>
                <li><strong>R3M3</strong><span>Publicació completa d’un servici</span></li>
                <li><strong>R3M4</strong><span>Cicle complet de l’intercanvi</span></li>
            </ol>
        </section>
    </main>

    <footer>
        <p><strong>La Roda</strong> · Inici de la reconstrucció Laravel del Repte 3</p>
        <a href="{{ route('recorregut') }}">Veure l’evidència tècnica del recorregut HTTP</a>
    </footer>
</body>
</html>
