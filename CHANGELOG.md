# Registre de canvis

Tots els canvis destacats de MergeYGol es documenten en aquest fitxer.

## [v0.1.0] - 2026-11-23

### Afegit

- Estructura inicial de Laravel i configuració de dependències, entorn local, rutes i proves.
- MVP de MergeYGol amb models i migracions per a lligues, equips, jugadors, partits, esdeveniments, prediccions i comentaris.
- Seeders de demostració i d'administrador, pàgina de jornades, detall de partit i vistes inicials d'esdeveniments.
- Documentació inicial de proposta, requisits, disseny i integració de l'aplicació.

### Canviat

- Incorporades les dades i els esdeveniments oficials de LaLiga 2026/27 al seeder i a les vistes dels partits.

### Corregit

- Corregida una errada en el nom del projecte al README.

## [v1.0.0] - 2026-12-06

### Afegit

- Registre, inici i tancament de sessió; votacions 1X2 actualitzables per usuari i partit, i comentaris per a usuaris autenticats.
- Formulari d'administració per registrar gols, penals, autogols i targetes, amb actualització del marcador i de les estadístiques corresponents.
- Alineacions, suplents, entrenadors, substitucions, estadístiques dels partits i classificació i estadístiques generals d'equips i jugadors.
- Dades oficials de LaLiga 2026/27 i estadístiques actuals dels principals jugadors, amb tractament dels seus àlies.
- Guies d'instal·lació, ús per rols i proves; registre d'ús de la IA i deu captures reals a `docs/img/manual/`.
- Suite de proves PHPUnit amb tests unitaris i funcionals per a interaccions comunitàries, esdeveniments, alineacions i estadístiques.
- Entrades de CSS i JavaScript de Vite integrades a la plantilla Blade per compilar i servir els recursos frontend.

### Canviat

- Actualitzada la guia d'instal·lació perquè reflecteixi la configuració real amb SQLite, els requisits i els scripts del projecte.
- Actualitzats els lockfiles de dependències durant la preparació de l'entorn local, inclosa la resolució de Composer compatible amb PHP `^8.3`.

### Corregit

- Afegit `RefreshDatabase` a `tests/Feature/ExampleTest.php` perquè la prova de la pàgina inicial prepari l'esquema SQLite en memòria.
- Verificada la suite completa: `composer test` finalitza amb 12 tests aprovats i 124 assercions.
