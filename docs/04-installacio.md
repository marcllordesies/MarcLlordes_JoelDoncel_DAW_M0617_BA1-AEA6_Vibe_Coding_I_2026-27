# Instal·lació en local pas a pas

## 1. Introducció

Segueix aquesta guia per instal·lar i executar localment MergeYGol, una aplicació Laravel amb dades emmagatzemades a SQLite. El codi de l'aplicació és dins de `mergeygol-app`.

## 2. Requisits previs

- Git, per clonar el repositori. El projecte no fixa cap versió mínima.
- PHP `^8.3` (PHP 8.3 o superior, però inferior a 9.0), segons `composer.json`.
- Laravel `^13.17`, instal·lat per Composer segons `composer.json`.
- Composer. El projecte no fixa cap versió mínima.
- Node.js `^20.19.0` o `>=22.12.0`, requisit de Vite 8.3.8, que fixa `package-lock.json`.
- npm, inclòs amb Node.js. El projecte no fixa cap versió mínima.
- L'extensió PHP `pdo_sqlite`, necessària per a la base de dades SQLite.

El projecte no inclou configuració de Docker ni necessita un servidor MySQL: la configuració d'exemple utilitza SQLite.

## 3. Clonació del repositori

Clona el repositori i entra a la carpeta de l'aplicació:

```bash
git clone https://github.com/marcllordesies/MarcLlordes_JoelDoncel_DAW_M0617_BA1-AEA6_Vibe_Coding_I_2026-27.git
cd MarcLlordes_JoelDoncel_DAW_M0617_BA1-AEA6_Vibe_Coding_I_2026-27/mergeygol-app
```

## 4. Configuració de les variables d'entorn

Crea `.env` a partir de l'exemple i prepara el fitxer buit de SQLite:

```bash
cp .env.example .env
touch database/database.sqlite
```

La configuració d'exemple ja és adequada per a l'entorn local. Comprova aquests valors a `.env`:

- `APP_NAME=Laravel`: canvia'l a `MergeYGol` si vols que l'aplicació mostri el nom del projecte.
- `APP_ENV=local` i `APP_DEBUG=true`: mantenen l'entorn en mode local.
- `APP_URL=http://localhost:8000`: correspon a l'adreça local indicada en aquesta guia.
- `DB_CONNECTION=sqlite`: selecciona SQLite. No cal emplenar les variables MySQL comentades; el camí per defecte de la base de dades és `database/database.sqlite`.
- `APP_KEY`: no l'emplenis manualment; genera-la amb `php artisan key:generate` després d'instal·lar les dependències.

La resta de valors de l'exemple es poden conservar. L'inventari complet de variables que hi apareixen és:

- Aplicació: `APP_NAME`, `APP_ENV`, `APP_KEY`, `APP_DEBUG`, `APP_URL`, `APP_LOCALE`, `APP_FALLBACK_LOCALE`, `APP_FAKER_LOCALE`, `APP_MAINTENANCE_DRIVER`, `APP_MAINTENANCE_STORE` (comentada), `PHP_CLI_SERVER_WORKERS` (comentada) i `BCRYPT_ROUNDS`.
- Registre: `LOG_CHANNEL`, `LOG_STACK`, `LOG_DEPRECATIONS_CHANNEL` i `LOG_LEVEL`.
- Base de dades: `DB_CONNECTION`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME` i `DB_PASSWORD`. Les cinc últimes apareixen comentades; amb `DB_CONNECTION=sqlite` no cal descomentar-les.
- Sessió i serveis: `SESSION_DRIVER`, `SESSION_LIFETIME`, `SESSION_ENCRYPT`, `SESSION_PATH`, `SESSION_DOMAIN`, `BROADCAST_CONNECTION`, `FILESYSTEM_DISK`, `QUEUE_CONNECTION`, `CACHE_STORE`, `CACHE_PREFIX` (comentada), `MEMCACHED_HOST`, `REDIS_CLIENT`, `REDIS_HOST`, `REDIS_PASSWORD` i `REDIS_PORT`.
- Correu: `MAIL_MAILER`, `MAIL_SCHEME`, `MAIL_HOST`, `MAIL_PORT`, `MAIL_USERNAME`, `MAIL_PASSWORD`, `MAIL_FROM_ADDRESS` i `MAIL_FROM_NAME`. El valor local és `MAIL_MAILER=log`; no cal configurar SMTP.
- AWS i Vite: `AWS_ACCESS_KEY_ID`, `AWS_SECRET_ACCESS_KEY`, `AWS_DEFAULT_REGION`, `AWS_BUCKET`, `AWS_USE_PATH_STYLE_ENDPOINT` i `VITE_APP_NAME`. Les credencials AWS de l'exemple són buides i no calen per executar l'aplicació.

La configuració selecciona SQLite per a la base de dades, les sessions, la cua i la memòria cau, i `log` per a correu i difusió. No cal iniciar Redis, Memcached ni cap altre servei per a l'arrencada local.

## 5. Instal·lació de dependències

Instal·la les dependències PHP i JavaScript des de `mergeygol-app`:

```bash
composer install
npm install
```

Genera la clau de l'aplicació:

```bash
php artisan key:generate
```

Els scripts declarats són `composer setup`, `composer dev`, `composer test`, `npm run dev` i `npm run build`. `composer setup` també executa migracions i una compilació de producció; en aquest repositori la compilació falla perquè falten les entrades de Vite descrites a continuació.

## 6. Base de dades i serveis

La base de dades és SQLite local; no cal iniciar Docker ni cap servidor de base de dades. Crea les taules i carrega les dades inicials:

```bash
php artisan migrate --seed
```

El seeder principal carrega l'usuari administrador de demostració, les dades demo i les dades de LaLiga definides a `database/seeders`.

Per mostrar els escuts dels equips, l'aplicació obté imatges des de jsDelivr. La configuració de Vite també declara la font Instrument Sans mitjançant Bunny Fonts. Aquests recursos necessiten accés a Internet, però no requereixen cap clau API ni credencial addicional.

## 7. Execució en local

Inicia el servidor Laravel:

```bash
php artisan serve --host=127.0.0.1 --port=8000
```

Obre [http://127.0.0.1:8000](http://127.0.0.1:8000) per comprovar la pàgina principal. El port `8000` coincideix amb `APP_URL` a `.env.example`; Vite no declara cap port propi a `vite.config.js`.

`composer dev` executa `php artisan dev`; Laravel hi inicia el servidor, el procés de cua i `npm run dev`. Tanmateix, `vite.config.js` apunta a `resources/css/app.css` i `resources/js/app.js`, que no existeixen al repositori actual. Per això, Vite i `composer dev` no poden arrencar correctament fins que s'afegeixin aquestes entrades o se n'actualitzin els camins. Per comprovar ara la pàgina, inicia només Laravel amb la comanda anterior.

## 8. Resolució de problemes comuns

- **Composer indica que la versió de PHP no és compatible:** comprova `php -v` i utilitza PHP que compleixi `^8.3`; després torna a executar `composer install`.
- **SQLite no troba el controlador o el fitxer de base de dades:** habilita `pdo_sqlite`, comprova que existeixi `database/database.sqlite` i torna a executar `php artisan migrate --seed`.
- **Vite no troba `resources/css/app.css` o `resources/js/app.js`:** no és un error de `npm install`; afegeix les entrades que espera `vite.config.js` o corregeix-ne els camins abans d'executar `npm run dev` o `npm run build`.
