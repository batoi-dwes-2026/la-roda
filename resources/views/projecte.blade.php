<!doctype html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="{{ __('Presentació de La Roda, el banc del temps que es reconstruirà amb Laravel durant el Repte 3.') }}">
    <title>{{ __('La Roda · Inici del projecte Laravel') }}</title>
    <link rel="stylesheet" href="{{ asset('projecte.css') }}">
</head>
<body>
    <header class="capcalera">
        <a class="marca" href="{{ route('projecte') }}" aria-label="{{ __('Presentació de La Roda') }}">
            <span class="marca-icona" aria-hidden="true">↻</span>
            <span><strong>La Roda</strong><small>{{ __('Banc del Temps') }}</small></span>
        </a>
        <nav aria-label="{{ __('Navegació principal') }}">
            <a href="#producte">{{ __('El producte') }}</a>
            <a href="#origen">{{ __('De PHP a Laravel') }}</a>
            <a href="#abast">{{ __('Abast d’R3') }}</a>
            <a href="#arquitectura">{{ __('Arquitectura') }}</a>
            <x-selector-idioma />
        </nav>
    </header>

    <main>
        <section id="producte" class="hero">
            <div>
                <p class="etiqueta">{{ __('R3M1 · Laravel arrancat') }}</p>
                <h1>{{ __('Compartim temps,') }}<br><em>{{ __('multipliquem habilitats.') }}</em></h1>
                <p class="introduccio">{{ __('La Roda és una comunitat on les persones oferixen allò que saben fer i usen tokens per demanar ajuda a altres membres.') }}</p>
                <div class="accions">
                    <a class="boto boto-primari" href="#origen">{{ __('Veure d’on venim') }}</a>
                    <a class="boto boto-secundari" href="{{ route('recorregut', ['nom' => 'Aina']) }}">{{ __('Seguir una petició Laravel') }}</a>
                </div>
            </div>

            <aside class="targeta-tokens" aria-labelledby="titol-tokens">
                <p class="etiqueta">{{ __('Una economia de temps') }}</p>
                <h2 id="titol-tokens">{{ __('Com funciona?') }}</h2>
                <ol>
                    <li><span>1</span> {{ __('Oferixes una habilitat.') }}</li>
                    <li><span>2</span> {{ __('Una altra persona la sol·licita.') }}</li>
                    <li><span>3</span> {{ __('En completar-la, els tokens es transferixen.') }}</li>
                </ol>
                <p class="nota">{{ __('Els tokens representen temps compartit, no diners.') }}</p>
            </aside>
        </section>

        <section id="origen" class="seccio continuitat">
            <div class="titol-seccio">
                <div>
                    <p class="etiqueta">{{ __('R2 → R3 · El mateix projecte') }}</p>
                    <h2>{{ __('D’on venim: La Roda en PHP') }}</h2>
                </div>
                <p>{{ __('No comencem un producte nou: reconstruïm, peça a peça, la pantalla funcional que ja teníem en PHP base.') }}</p>
            </div>

            {{-- Esta miniatura documenta l'origen PHP, però evita controls que aparenten funcionalitat d'R3M2–R3M5. --}}
            <div class="graella-continuitat">
                <figure class="finestra-php">
                    <figcaption>
                        <span>{{ __('Esquema visual de la pantalla PHP') }}</span>
                        <strong>{{ __('No funcional') }}</strong>
                    </figcaption>
                    <div class="php-capcalera">
                        <span><b>↻</b> La Roda</span>
                        <span>{{ __('Provar com') }} <strong>Aina⌄</strong></span>
                    </div>
                    <div class="php-hero">
                        <div>
                            <small>{{ __('PROJECTE DOCENT · PHP') }}</small>
                            <strong>{{ __('Compartim temps,') }}<br>{{ __('multipliquem habilitats.') }}</strong>
                        </div>
                        <div class="php-saldo"><span>{{ __('Saldo d’Aina') }}</span><b>3</b><small>tokens</small></div>
                    </div>
                    <div class="php-contingut">
                        <div class="php-titol"><strong>{{ __('Servicis disponibles') }}</strong><span>{{ __('3 habilitats') }}</span></div>
                        <div class="php-targetes">
                            <div><span>{{ __('TECNOLOGIA · 1 TOKEN') }}</span><strong>{{ __('Posa a punt el teu portàtil') }}</strong><small>{{ __('Oferix Biel · 60 min') }}</small></div>
                            <div><span>{{ __('IDIOMES · 2 TOKENS') }}</span><strong>{{ __('Conversa en anglés') }}</strong><small>{{ __('Oferix Clara · 90 min') }}</small></div>
                        </div>
                        <div class="php-inferior">
                            <div><small>{{ __('LA TEUA APORTACIÓ') }}</small><strong>{{ __('Què pots compartir?') }}</strong><span>{{ __('Títol · Descripció · Categoria') }}</span></div>
                            <div><small>{{ __('SEGUIMENT') }}</small><strong>{{ __('Els teus intercanvis') }}</strong><span>{{ __('Pendent · Marcar completat') }}</span></div>
                        </div>
                    </div>
                </figure>

                <aside class="mapa-migracio" aria-labelledby="titol-mapa-migracio">
                    <p class="etiqueta">{{ __('La pantalla marca el recorregut') }}</p>
                    <h3 id="titol-mapa-migracio">{{ __('Cada zona es convertix en un microrepte') }}</h3>
                    <ol>
                        <li><span>{{ __('Catàleg de servicis') }}</span><strong>{{ __('R3M2 · Dades i relacions') }}</strong></li>
                        <li><span>{{ __('Què pots compartir?') }}</span><strong>{{ __('R3M3 · Publicar un servici') }}</strong></li>
                        <li><span>{{ __('Els teus intercanvis') }}</span><strong>{{ __('R3M4 · Cicle de l’intercanvi') }}</strong></li>
                        <li><span>{{ __('Selector «Provar com»') }}</span><strong>{{ __('R3M5 · Autenticació real') }}</strong></li>
                    </ol>
                    <a class="enllac-php" href="http://localhost:8085/projectes/banc-temps/public/">{{ __('Obrir la versió PHP en el port 8085') }} <span aria-hidden="true">↗</span></a>
                    <p class="avís-prototip">{{ __('La miniatura només explica la continuïtat. Les funcions apareixeran quan corresponga en cada branca.') }}</p>
                </aside>
            </div>
        </section>

        <section id="abast" class="seccio">
            <div class="titol-seccio">
                <div>
                    <p class="etiqueta">{{ __('Dos fluxos, un producte') }}</p>
                    <h2>{{ __('Què reconstruirem en R3?') }}</h2>
                </div>
                <p>{{ __('Partim de la versió PHP de l’R2 i migrem només dos casos d’ús acotats.') }}</p>
            </div>

            <div class="graella-fluxos">
                <article>
                    <span class="numero">01</span>
                    <p class="fase">R3M3 · Server-rendered</p>
                    <h3>{{ __('Publicar un servici') }}</h3>
                    <p>{{ __('Formulari, validació, regla de cost, persistència i resposta Blade.') }}</p>
                    <small>{{ __('Origen R2:') }} <code>serveis/guardar.php</code></small>
                </article>
                <article>
                    <span class="numero">02</span>
                    <p class="fase">{{ __('R3M4 · Canvi d’estat') }}</p>
                    <h3>{{ __('Gestionar un intercanvi') }}</h3>
                    <p>{{ __('Sol·licitud, finalització i transferència segura de tokens.') }}</p>
                    <small>{{ __('Origen R2:') }} <code>intercanvis/*.php</code></small>
                </article>
            </div>

            <p class="limit-abast"><strong>{{ __('Límit d’esta fita:') }}</strong> {{ __('R3M1 presenta el producte i el recorregut HTTP. Encara no simula catàlegs, formularis, BBDD ni autenticació.') }}</p>
        </section>

        <section id="arquitectura" class="seccio seccio-fosca">
            <div class="titol-seccio">
                <div>
                    <p class="etiqueta">{{ __('De PHP base a framework') }}</p>
                    <h2>{{ __('El mateix producte, responsabilitats més clares') }}</h2>
                </div>
            </div>

            <div class="recorregut">
                <div><strong>{{ __('Petició') }}</strong><span>{{ __('URL i dades') }}</span></div>
                <span aria-hidden="true">→</span>
                <div><strong>{{ __('Ruta') }}</strong><span>{{ __('decidix el controlador') }}</span></div>
                <span aria-hidden="true">→</span>
                <div><strong>{{ __('Controlador') }}</strong><span>{{ __('coordina el cas') }}</span></div>
                <span aria-hidden="true">→</span>
                <div><strong>{{ __('Domini i dades') }}</strong><span>{{ __('regles i persistència') }}</span></div>
                <span aria-hidden="true">→</span>
                <div><strong>Blade</strong><span>{{ __('genera l’HTML') }}</span></div>
            </div>
        </section>

        <section class="seccio">
            <div class="titol-seccio">
                <div>
                    <p class="etiqueta">{{ __('Full de ruta immediat') }}</p>
                    <h2>{{ __('Una base preparada per créixer') }}</h2>
                </div>
            </div>
            <ol class="full-ruta">
                <li class="fet"><strong>R3M1</strong><span>{{ __('Arrencada, producte i recorregut') }}</span></li>
                <li><strong>R3M2</strong><span>{{ __('Migracions, models i dades inicials') }}</span></li>
                <li><strong>R3M3</strong><span>{{ __('Publicació completa d’un servici') }}</span></li>
                <li><strong>R3M4</strong><span>{{ __('Cicle complet de l’intercanvi') }}</span></li>
            </ol>
        </section>
    </main>

    <footer>
        <p><strong>La Roda</strong> {{ __('· Inici de la reconstrucció Laravel del Repte 3') }}</p>
        <a href="{{ route('recorregut') }}">{{ __('Veure l’evidència tècnica del recorregut HTTP') }}</a>
    </footer>
</body>
</html>
