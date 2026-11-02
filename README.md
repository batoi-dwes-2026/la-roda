# R3 — recorregut HTTP en Laravel

Este projecte és un exemple funcional per seguir una petició des de l'URL fins
a la resposta. No implementa la persistència de R3M2.

## Provar la ruta

Des d'esta carpeta, arranca el servei Laravel:

```bash
docker compose up -d --build laravel.test
```

Obri `http://localhost:<APP_PORT>/recorregut?nom=Aina`. Si no has definit
`APP_PORT` en `.env`, Compose usa el port 80. El nom és opcional: sense
paràmetre, la resposta saluda `alumnat`.

La prova de la ruta es pot executar dins del contenidor:

```bash
docker compose exec laravel.test php artisan test --compact tests/Feature/RecorregutFlowTest.php
```

També pots executar-la localment des d'esta carpeta amb
`php artisan test --compact tests/Feature/RecorregutFlowTest.php`.

## Mapa del recorregut

| Pas | Laravel en este exemple | Responsabilitat |
| --- | --- | --- |
| Petició | `GET /recorregut?nom=Aina` | El navegador envia la URL i el paràmetre. |
| Ruta | `routes/web.php` | Associa el mètode i la URL amb el controlador. |
| Controlador | `app/Http/Controllers/RecorregutController.php` | Valida l'entrada HTTP i coordina la resposta. |
| Servei | `app/Services/RecorregutService.php` | Genera les dades de resposta; no accedix a cap BBDD. |
| Model | Cap en este flux | No hi ha una entitat persistent ni una consulta Eloquent. `app/Models/User.php` i les migracions de `users` són part de l'esquelet inicial, no del recorregut. |
| Vista i resposta | `resources/views/recorregut.blade.php` | Blade genera HTML i Laravel el retorna amb HTTP 200. |

El contenidor de Laravel resol el servei per injecció de dependències. La vista
no llig la petició ni consulta dades: rep únicament el resultat del controlador.

## Comparació breu amb Express

El flux conceptual és semblant: petició HTTP, middleware, ruta/handler,
lògica d'aplicació i resposta. En Express, per exemple:

```js
app.get('/recorregut', (req, res) => {
  const nom = typeof req.query.nom === 'string' ? req.query.nom : 'alumnat';
  res.status(200).json({ missatge: `Hola, ${nom}!` });
});
```

Express no imposa una estructura de carpetes ni separa necessàriament el handler
en un controlador: el projecte decidix si usa fitxers de rutes, controladors,
serveis o un motor de plantilles. En Laravel, les rutes, els controladors i les
vistes Blade tenen convencions i ubicacions conegudes; això ajuda a orientar-se,
però no obliga altres frameworks a copiar-les. `res.json()` retorna JSON;
l'exemple Laravel retorna HTML amb Blade.

## Llegir acoblaments

En un exercici Flask, seguix també qui registra la ruta, qui carrega el mòdul,
on es preparen les dades i qui renderitza la plantilla. Per exemple, si un menú
importa fitxers pel seu nom i una funció de ruta conté alhora dades i
`render_template`, canviar el menú, el nom del fitxer o la plantilla pot
afectar més d'una responsabilitat. En este exemple Laravel, la ruta només
apunta al controlador, i el controlador delega la preparació de dades al servei.

Preguntes útils per a detectar acoblaments:

- Pot canviar la plantilla sense modificar la regla que prepara les dades?
- Es pot provar el servei sense arrancar un servidor ni una base de dades?
- La ruta coneix detalls interns del servei o només el controlador?
- El controlador barreja validació HTTP, regla de negoci i HTML?
- Un canvi de carpeta o convenció d'un framework s'està assumint com a universal?

## Migracions i càrrega inicial de dades

Laravel ja inclou exemples d'esquema i seeding en
`database/migrations/0001_01_01_000000_create_users_table.php` i
`database/seeders/DatabaseSeeder.php`. La migració declara taules amb el
`Schema Builder`; el seeder crea un usuari de prova amb una factory.

Amb la base de dades de desenvolupament configurada, les ordres són:

```bash
php artisan migrate
php artisan db:seed
```

Són exemples de les convencions de Laravel, no una decisió d'esquema per al
domini de R3M2. La ruta `/recorregut` no usa la base de dades i no s'han afegit
taules, models de domini ni càrregues de dades de reserves.
