# Disseny del sistema: MergeYGol

## 1. Introducció

MergeYGol és una aplicació web de seguiment de futbol. Permet consultar partits agrupats per jornada, resultats, alineacions, estadístiques disponibles i esdeveniments. Els usuaris autenticats poden votar i comentar; els administradors poden registrar esdeveniments als partits.

L'aplicació es basa en Laravel i segueix el patró MVC. La configuració local predeterminada utilitza SQLite, amb dades relacionals gestionades per Eloquent.

## 2. Arquitectura

### 2.1. Capa de presentació

- Les vistes Blade de `resources/views/` renderitzen la pàgina inicial, el detall del partit i els formularis d'autenticació i interacció.
- Les vistes Blade carreguen els recursos de `resources/css/app.css` i `resources/js/app.js` amb la directiva `@vite`. Vite 8 compila el CSS amb Tailwind CSS 4 i empaqueta el JavaScript de la interfície.
- La interfície incorpora regles CSS per adaptar-se a diferents amplades de pantalla.

### 2.2. Capa d'aplicació

- `routes/web.php` declara les rutes HTTP i associa cada ruta amb una acció de controlador.
- `app/Http/Controllers/` conté els controladors de la pàgina inicial, partits, autenticació, prediccions, comentaris i registre d'esdeveniments.
- `app/Http/Middleware/EnsureAdmin.php` comprova el camp `is_admin` a la ruta administrativa.
- `app/Models/` conté els models Eloquent i les relacions amb les taules.
- `bootstrap/app.php` registra l'àlies `admin` del middleware.

### 2.3. Capa de persistència

- `database/migrations/` defineix l'esquema relacional; `database/seeders/` carrega les dades de demostració i de LaLiga.
- `.env.example` configura SQLite com a connexió local predeterminada.
- Eloquent gestiona les claus foranes i les relacions. Les alineacions i estadístiques específiques d'un partit s'emmagatzemen en camps JSON de `matches`.
- La classificació no es desa en una taula pròpia: `HomeController` la calcula a partir dels partits finalitzats.

### 2.4. Seguretat

- L'autenticació de Laravel gestiona les sessions i les credencials; el model `User` aplica el càsting `hashed` a les contrasenyes.
- El camp booleà `is_admin`, fals per defecte, diferencia els comptes administratius dels comptes ordinaris.
- Els middleware `guest`, `auth` i `admin` restringeixen l'accés a les rutes segons la sessió i els permisos.
- Els formularis web incorporen protecció CSRF.

### 2.5. Estructura del projecte

```text
mergeygol-app/
├── app/
│   ├── Http/Controllers/
│   ├── Http/Middleware/
│   └── Models/
├── bootstrap/
├── database/
│   ├── migrations/
│   └── seeders/
├── public/
├── resources/views/
├── routes/web.php
└── tests/
    ├── Feature/
    └── Unit/
```

## 3. Diagrama d'arquitectura

```mermaid
flowchart LR
    U[Convidat o usuari autenticat] --> V[Vistes Blade]
    V --> R[Rutes web.php]
    R --> MW[Middleware guest auth admin]
    MW --> C[Controladors Laravel]
    C --> E[Eloquent i models]
    E --> DB[(SQLite local)]
    C --> V
```

## 4. Diagrama entitat-relació

El diagrama representa les entitats de domini i les claus foranes definides a les migracions. Les taules d'infraestructura de Laravel, com sessions, cache i cues, no s'hi inclouen.

```mermaid
erDiagram
    USERS {
        bigint id PK
        string name
        string email UK
        string password
        boolean is_admin
        timestamp email_verified_at
        string remember_token
        timestamp created_at
        timestamp updated_at
    }

    LEAGUES {
        bigint id PK
        string name UK
        timestamp created_at
        timestamp updated_at
    }

    TEAMS {
        bigint id PK
        bigint league_id FK
        string name
        string code
        string stadium
        string logo_url
        timestamp created_at
        timestamp updated_at
    }

    PLAYERS {
        bigint id PK
        bigint team_id FK
        string name
        string position
        smallint dorsal
        integer goals
        integer assists
        integer yellow_cards
        integer red_cards
        timestamp created_at
        timestamp updated_at
    }

    MATCHES {
        bigint id PK
        bigint league_id FK
        bigint local_team_id FK
        bigint away_team_id FK
        smallint matchday
        string status
        timestamp start_at
        smallint minute
        smallint local_goals
        smallint away_goals
        json lineups
        json statistics
        timestamp created_at
        timestamp updated_at
    }

    EVENTS {
        bigint id PK
        bigint match_id FK
        bigint team_id FK
        bigint player_id FK
        bigint related_player_id FK
        string type
        boolean is_penalty
        boolean is_own_goal
        smallint minute
        string minute_label
        string description
        timestamp created_at
        timestamp updated_at
    }

    PREDICTIONS {
        bigint id PK
        bigint user_id FK
        bigint match_id FK
        string choice
        timestamp created_at
        timestamp updated_at
    }

    COMMENTS {
        bigint id PK
        bigint user_id FK
        bigint match_id FK
        text content
        timestamp created_at
        timestamp updated_at
    }

    LEAGUES ||--o{ TEAMS : agrupa
    LEAGUES ||--o{ MATCHES : organitza
    TEAMS o|--o{ PLAYERS : adscriu
    TEAMS ||--o{ MATCHES : local
    TEAMS ||--o{ MATCHES : visitant
    MATCHES ||--o{ EVENTS : registra
    TEAMS ||--o{ EVENTS : implica
    PLAYERS o|--o{ EVENTS : jugador
    PLAYERS o|--o{ EVENTS : relacionat
    USERS ||--o{ PREDICTIONS : realitza
    MATCHES ||--o{ PREDICTIONS : rep
    USERS ||--o{ COMMENTS : escriu
    MATCHES ||--o{ COMMENTS : conte
```

## 5. Diccionari de dades

| Taula | Camps i regles principals |
|---|---|
| `users` | `id`; `name`; `email` únic; `password`; `is_admin` booleà amb valor inicial fals; `email_verified_at` nullable; `remember_token`; `created_at`; `updated_at`. |
| `leagues` | `id`; `name` únic; timestamps. |
| `teams` | `id`; `league_id` FK; `name`; `code` nullable; `stadium` nullable; `logo_url` nullable; timestamps. `name` és únic dins de la lliga. |
| `players` | `id`; `team_id` FK nullable; `name`; `position` nullable; `dorsal` nullable; `goals`, `assists`, `yellow_cards` i `red_cards` amb valor inicial 0; timestamps. Si s'elimina l'equip, `team_id` passa a `null`. |
| `matches` | `id`; `league_id`, `local_team_id` i `away_team_id` FK; `matchday` nullable; `status` (`scheduled`, `live` o `finished`); `start_at` nullable; `minute`, `local_goals` i `away_goals`; `lineups` i `statistics` JSON nullable; timestamps. |
| `events` | `id`; `match_id` i `team_id` FK; `player_id` i `related_player_id` FK nullable; `type`; `is_penalty` i `is_own_goal` booleans amb valor inicial fals; `minute`; `minute_label` i `description` nullable; timestamps. |
| `predictions` | `id`; `user_id` i `match_id` FK; `choice` amb els valors `1`, `X` o `2`; timestamps. La parella `user_id` + `match_id` és única. |
| `comments` | `id`; `user_id` i `match_id` FK; `content`; timestamps. |

Les claus foranes defineixen les accions d'eliminació en cascada o de nul·labilitat de cada relació. No hi ha una taula `standings`: els punts i les estadístiques de classificació es calculen des dels partits finalitzats.

## 6. Fluxos principals

### 6.1. Consulta

`HomeController` obté els partits i les dades associades, els agrupa per jornada i calcula la classificació a partir dels partits finalitzats. `MatchController` prepara el detall del partit amb alineacions, estadístiques, timeline, comentaris i percentatges de predicció.

### 6.2. Autenticació i comunitat

`AuthController` gestiona el registre, l'inici i el tancament de sessió. `PredictionController` desa o actualitza la predicció de l'usuari per partit. `CommentController` valida i publica el comentari associat al partit i a l'usuari autenticat.

### 6.3. Registre d'esdeveniments

El middleware `admin` protegeix la ruta d'esdeveniments. `MatchEventController` valida l'equip, el jugador, el tipus i el minut; quan es registra un gol, incrementa el marcador i els comptadors de jugador que corresponguin.

## 7. Rutes i endpoints web

Les rutes següents són les declarades a `routes/web.php`. L'aplicació no defineix una API REST.

| Mètode HTTP | URI | Controlador | Rol requerit | Descripció |
|---|---|---|---|---|
| GET | `/` | `HomeController@index` | Públic | Mostra jornades, partits, classificació i estadístiques generals. |
| GET | `/matches/{match}` | `MatchController@show` | Públic | Mostra el detall d'un partit. |
| GET | `/login` | `AuthController@createLogin` | Convidat (`guest`) | Mostra el formulari d'inici de sessió. |
| POST | `/login` | `AuthController@login` | Convidat (`guest`), amb límit de 6 peticions per minut | Valida credencials i inicia la sessió. |
| GET | `/register` | `AuthController@createRegistration` | Convidat (`guest`) | Mostra el formulari de registre. |
| POST | `/register` | `AuthController@register` | Convidat (`guest`) | Valida i crea un compte d'usuari estàndard. |
| POST | `/logout` | `AuthController@logout` | Usuari autenticat (`auth`) | Tanca i invalida la sessió. |
| POST | `/matches/{match}/predict` | `PredictionController@store` | Usuari autenticat (`auth`) | Desa o actualitza la predicció 1X2. |
| POST | `/matches/{match}/comments` | `CommentController@store` | Usuari autenticat (`auth`) | Publica un comentari al partit. |
| POST | `/admin/matches/{match}/events` | `Admin\MatchEventController@store` | Administrador (`auth` + `admin`) | Registra un esdeveniment del partit. |

## 8. Decisions de disseny

- L'aplicació utilitza rutes web i vistes Blade; no pressuposa endpoints JSON ni operacions CRUD que no existeixen.
- Les relacions entre lliga, equips, partits, jugadors, esdeveniments, prediccions i comentaris es defineixen amb claus foranes i Eloquent.
- Les alineacions i estadístiques específiques del partit es desen com a JSON a `matches`; els totals per jugador es desen a `players`.
- La classificació es calcula a partir dels partits finalitzats a cada petició de la pàgina inicial; no hi ha una taula persistent de classificació.
- `is_admin` diferencia els comptes administratius dels comptes registrats ordinaris.

## 9. Conclusió

MergeYGol segueix una arquitectura MVC de Laravel que separa les vistes, les rutes, els controladors i els models. Aquest disseny cobreix les funcions actuals de consulta de partits, prediccions, comentaris i registre administratiu d'esdeveniments, amb SQLite com a configuració local predeterminada.