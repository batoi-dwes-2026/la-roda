# La Roda

Reconstrucció en Laravel 13 del banc del temps de l'R2. El projecte oferix una
presentació pròpia, catàleg server-rendered, publicació de servicis, cicle
transaccional dels intercanvis, autenticació de sessió i autorització de
l'oferent.

## Arrencada amb Laravel Sail

Necessites Docker en marxa amb el complement Compose i Bash (Linux, macOS o
Windows amb WSL2). No cal instal·lar PHP, Composer ni Node en l'ordinador.
Els estils es publiquen directament des de `public/`, sense compilar assets.

En Linux, si tens Docker Desktop i Docker Engine local instal·lats, comprova
el context abans d'instal·lar les dependències:

```bash
docker context show
docker --context default info
```

Si la segona ordre confirma que Docker Engine local està disponible, usa'l
també per a Composer i Sail:

```bash
docker context use default
```

Esta és també la configuració recomanada per
[Sail amb Docker Desktop en Linux](https://laravel.com/framework/docs/sail#installation-and-setup).
Si amb `desktop-linux` apareixen els errors `detected dubious ownership` i
`vendor does not exist and could not be created`, el canvi al motor local pot
resoldre el mapatge de permisos del volum. Afegir només `safe.directory` no
resol la falta de permisos per crear `vendor`.

Els dos motors tenen contenidors, imatges i volums separats: en canviar de
context no es traslladen les dades. Si `docker --context default info` falla,
cal arrancar o configurar Docker Engine local abans d'usar eixe context.
Esta indicació és específica de Linux; en macOS i Windows continua amb Docker
Desktop.

```bash
git clone https://github.com/batoi-dwes-2026/la-roda.git
cd la-roda
cp .env.example .env
```

La primera vegada, instal·la les dependències (inclòs Sail) amb Composer dins
d'un contenidor PHP 8.4. Executa l'ordre des de la carpeta del projecte:

```bash
docker run --rm \
    --user "$(id -u):$(id -g)" \
    -e COMPOSER_HOME=/tmp/composer \
    -v "$(pwd):/var/www/html" \
    -w /var/www/html \
    laravelsail/php84-composer:latest \
    composer install --no-interaction
```

Després arranca Sail i prepara l'aplicació:

```bash
./vendor/bin/sail up -d --build --wait
docker compose exec --user root laravel.test chown -R sail:sail storage bootstrap/cache
./vendor/bin/sail artisan key:generate --no-interaction
./vendor/bin/sail artisan migrate --seed --no-interaction
```

El pas `chown` dona a l'usuari `sail`, que executa PHP dins del contenidor,
permís per escriure en `storage` i `bootstrap/cache`. Executa'l abans de les
ordres Artisan i d'obrir l'aplicació, especialment si el volum apareix com a
propietat de `root` amb Docker Desktop. Evita així l'error
`tempnam(): file created in the system's temporary directory` en compilar les
vistes. Si l'error reapareix després de recrear els contenidors o restaurar
fitxers, torna a executar este pas amb Sail en marxa.

Genera la clau només en la instal·lació inicial; conserva-la entre arrencades.
Si ja tens PHP 8.4 i Composer locals, pots substituir el contenidor inicial per
`composer install --no-interaction`.

Aplicació: <http://localhost:8086/>. La presentació està en
<http://localhost:8086/projecte> i el recorregut tècnic en
<http://localhost:8086/recorregut?nom=Aina>.

Per a les arrencades següents, consultar els registres i parar els contenidors:

```bash
./vendor/bin/sail up -d
./vendor/bin/sail logs -f laravel.test
./vendor/bin/sail down
```

La configuració usa [Laravel Sail](https://laravel.com/framework/docs/sail),
PHP 8.4, MySQL 8.4 i Mailpit. El servici Laravel espera que MySQL estiga
preparat abans d'arrancar. El volum `sail-mysql` conserva les dades;
`./vendor/bin/sail down --volumes` també les elimina.

Pots ajustar `APP_PORT`, `FORWARD_DB_PORT`, `FORWARD_MAILPIT_PORT` i
`FORWARD_MAILPIT_DASHBOARD_PORT` en `.env` si hi ha ports ocupats. Dins de
Docker, mantín `DB_HOST=mysql`, `DB_PORT=3306` i `MAIL_HOST=mailpit`.
Les credencials d'exemple són només per a desenvolupament local.

## Instal·lació local alternativa

Requerix PHP 8.4, Composer, MySQL 8.4 i l'extensió `pdo_mysql`.

```bash
cp .env.example .env
composer install --no-interaction
php artisan key:generate --no-interaction
# Configura DB_HOST=127.0.0.1 en .env i crea les bases la_roda i testing.
# Assigna a DB_USERNAME i DB_PASSWORD un usuari amb permisos sobre les dos.
php artisan migrate --seed --no-interaction
php artisan serve --host=127.0.0.1 --port=8086
```

## Correu de desenvolupament amb Mailpit

Docker Compose inclou Mailpit. Laravel envia per SMTP a `mailpit:1025`, sense
usuari ni contrasenya. Pots revisar els correus en <http://localhost:8025>.
En completar un intercanvi, l’avís per a la persona sol·licitant apareix en
esta bústia de desenvolupament.

Si ja tens un `.env` anterior, actualitza estes variables i buida la configuració:

```dotenv
MAIL_MAILER=smtp
MAIL_SCHEME=null
MAIL_HOST=mailpit
MAIL_PORT=1025
MAIL_USERNAME=null
MAIL_PASSWORD=null
```

```bash
./vendor/bin/sail up -d mailpit
./vendor/bin/sail artisan config:clear
```

Per executar PHP fora de Docker, usa `MAIL_HOST=127.0.0.1` i el port local
`FORWARD_MAILPIT_PORT` (1025 per defecte). `FORWARD_MAILPIT_DASHBOARD_PORT`
permet canviar el port web si el 8025 està ocupat. Els correus capturats no
s’envien als destinataris reals. Les proves continuen usant el transport `array`.

## Portada del producte

`ProjecteController` renderitza `/projecte` sense consultar dades ni simular
funcionalitat. La pantalla explica el propòsit de La Roda, el sistema de tokens,
els dos casos d'ús, el pas de PHP base a capes Laravel i el full de ruta inicial.
El seu botó tècnic enllaça amb `/recorregut`.

## Usuaris demo

`./vendor/bin/sail artisan migrate --seed --no-interaction` crea els comptes demo
en una base inicial:

| Nom | Correu | Contrasenya | Saldo inicial |
| --- | --- | --- | --- |
| Aina | `aina@example.test` | `demo-password` | 3 |
| Biel | `biel@example.test` | `demo-password` | 2 |
| Carla | `carla@example.test` | `demo-password` | 1 |

Són dades didàctiques, no secrets ni comptes personals.

## Casos d'ús

### Publicar un servici

Inicia sessió, obri `/serveis/nou` i envia títol, descripció, categoria i
duració. `StoreServeiRequest` valida, `CalculadoraCostServei` assigna el cost i
Eloquent guarda el servici de la persona autenticada. Una duració de 241 minuts
permet comprovar l'error visible.

### Gestionar un intercanvi

Sol·licita un servici d'una altra persona. La petició queda pendent sense moure
tokens. L'oferent inicia sessió i el completa; `GestionaIntercanvis` transferix
els tokens i canvia l'estat dins d'una transacció. Un altre membre rep 403 per
la policy.

## Mapa del codi

| Capa | Peces principals | Responsabilitat |
| --- | --- | --- |
| Rutes | `routes/web.php` | URLs, noms i middleware `guest`/`auth` |
| HTTP | `app/Http/Controllers/` | coordinar entrada, operació i resposta |
| Validació | `app/Http/Requests/StoreServeiRequest.php` | regles i missatges del formulari |
| Domini | `app/Services/` | cost i cicle transaccional de l'intercanvi |
| Autorització | `app/Policies/IntercanviPolicy.php` | només l'oferent pot completar |
| Persistència | `app/Models/`, `database/migrations/` | relacions, esquema i consultes Eloquent |
| Dades demo | `database/seeders/`, `database/factories/` | escenari reproduïble i dades de prova |
| Presentació | `resources/views/` | HTML Blade escapat i formularis CSRF |
| Verificació | `tests/Feature/`, `tests/Unit/` | fluxos, errors, seguretat i regressió |

## Proves i format

Amb els contenidors de Sail en marxa:

```bash
./vendor/bin/sail test --compact
./vendor/bin/sail pint --dirty --format agent
```

PHPUnit usa MySQL amb la base separada `testing`, creada automàticament en
la primera arrencada del volum de Sail. Les proves reconstruïxen només
`testing`; no modifiquen `la_roda`. En una instal·lació local sense Sail,
crea també `testing`, dona permisos al mateix usuari de `.env` i executa
`php artisan test --compact`.

## Demo, decisions i continuïtat

El [tancament R3M7](https://github.com/batoi-dwes-2026/microreptes-c-igomis/blob/0c9f06dbdcb201ff755e55226c4a1c938b219b7e/docs/r3m7.md) conté el guió complet, les decisions,
l'estat migrat/pendent i el backlog d'R4. El primer recurs candidat per a R4 és
`GET /api/v1/serveis`; encara no està implementat.

La ruta `/recorregut` es conserva com a evidència inicial d'R3M1 i no participa
en els dos casos d'ús finals.
