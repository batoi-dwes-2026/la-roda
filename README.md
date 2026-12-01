# La Roda

Reconstrucció en Laravel 13 del banc del temps de l'R2. El projecte oferix una
presentació pròpia, catàleg server-rendered, publicació de servicis, cicle
transaccional dels intercanvis, autenticació de sessió i autorització de
l'oferent.

## Requisits

- PHP 8.3 o superior i Composer, o Docker amb el complement Compose;
- MySQL 8.4 i extensió `pdo_mysql` quan s'executa localment.

No cal instal·lar Node ni compilar assets: els estils didàctics es publiquen des
de `public/`.

## Instal·lació local

```bash
cp .env.example .env
composer install
php artisan key:generate
# Configura DB_HOST=127.0.0.1 en .env i crea les bases la_roda i testing.
# Assigna a DB_USERNAME i DB_PASSWORD un usuari amb permisos sobre les dos.
php artisan migrate --seed --no-interaction
php artisan serve --host=0.0.0.0 --port=8086
```

Aplicació: <http://localhost:8086/>. La portada de producte incorporada en R3M1
es manté en <http://localhost:8086/projecte> i el recorregut tècnic en
<http://localhost:8086/recorregut?nom=Aina>.

## Instal·lació amb Docker

Composer ha d'estar instal·lat abans del build perquè Sail aporta el runtime.
La configuració seguix [Laravel Sail](https://laravel.com/framework/docs/sail#mysql):
MySQL 8.4, host `mysql`, base `la_roda` i base de proves `testing`.

```bash
cp .env.example .env
composer install
php artisan key:generate
docker compose up -d --build --wait
docker compose exec laravel.test php artisan migrate --seed --no-interaction
```

Aplicació: <http://localhost:8086/>. Per parar-la: `docker compose down`.
El volum `sail-mysql` conserva les dades entre arrencades. El servici Laravel
espera que MySQL estiga disponible abans d’arrancar. `FORWARD_DB_PORT` permet
canviar el port local de MySQL si el 3306 ja està ocupat; dins de Docker
`DB_PORT` continua sent 3306. Les credencials d’exemple són només per a ús local.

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
docker compose up -d mailpit
docker compose exec laravel.test php artisan config:clear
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

`php artisan migrate:fresh --seed` recrea estos comptes:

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

```bash
php artisan migrate:fresh --seed
php artisan test --compact
vendor/bin/pint --dirty --format agent
```

PHPUnit usa MySQL amb la base separada `testing`, creada automàticament en
la primera arrencada del volum de Sail. Per executar les proves amb Docker:

```bash
docker compose exec laravel.test php artisan test --compact
```

Les proves reconstruïxen només `testing`; no modifiquen `la_roda`. En una
instal·lació local sense Sail, crea també `testing` i dona permisos al mateix
usuari de `.env`.

## Demo, decisions i continuïtat

El [tancament R3M7](https://github.com/batoi-dwes-2026/microreptes-c-igomis/blob/0c9f06dbdcb201ff755e55226c4a1c938b219b7e/docs/r3m7.md) conté el guió complet, les decisions,
l'estat migrat/pendent i el backlog d'R4. El primer recurs candidat per a R4 és
`GET /api/v1/serveis`; encara no està implementat.

La ruta `/recorregut` es conserva com a evidència inicial d'R3M1 i no participa
en els dos casos d'ús finals.
