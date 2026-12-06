# Proves, Golden Test i Resultats

## 1. Introducció i estratègia de proves

El projecte utilitza PHPUnit `^12.5.12` amb el llançador de proves de Laravel (`php artisan test`). `phpunit.xml` separa els tests en les suites `Unit` i `Feature`. Les proves funcionals cobreixen rutes, autenticació, interaccions comunitàries, esdeveniments de partit, alineacions, estadístiques i seeders. La configuració de proves utilitza SQLite en memòria (`DB_DATABASE=:memory:`).

No hi ha cap test automatitzat que recorri de cap a cap la consulta d'un partit, el vot i el comentari, el registre d'un gol i el recàlcul de la classificació. Aquest flux es defineix a continuació com a Golden Test manual pendent.

## 2. Com s'executen les proves

Executa la bateria completa des de `mergeygol-app`:

```bash
cd mergeygol-app
composer test
```

L'script `test` de `composer.json` neteja la memòria cau de configuració i executa `php artisan test`.

Per executar un fitxer concret:

```bash
cd mergeygol-app
php artisan test tests/Feature/CommunityInteractionsTest.php
```

Per demanar cobertura, Laravel exposa l'opció `--coverage`:

```bash
cd mergeygol-app
php artisan test --coverage
```

La cobertura no es pot generar amb l'entorn actual: no hi ha cap controlador Xdebug ni PCOV instal·lat. `phpunit.xml` tampoc no defineix llindars ni una configuració pròpia de cobertura.

## 3. Golden Test (cas de prova de referència)

Executa aquest escenari manual només sobre una base de dades de prova que es pugui restaurar. Afegir un gol modifica el marcador i les dades del jugador; no és un test automatitzat de la suite actual.

Dades d'entrada: compte administrador de demostració `admin@mergeygol.local` / `Admin12345!`; partit de la jornada 1 Alavés–Getafe, amb marcador inicial 3–0 a les dades demo; jugador golejador «Denis Suárez»; minut `91`; tipus «Gol», sense penal, sense autogol i sense assistència; comentari «Prova funcional.».

| Pas | Acció / Dades d'entrada | Resultat esperat | Estat |
|---|---|---|---|
| 1 | Inicia sessió amb el compte administrador i obre el partit Alavés–Getafe de la jornada 1. | Es mostra el detall del partit amb el marcador inicial 3–0 i el formulari «Admin: afegir esdeveniment». | Pendent |
| 2 | A «Predicció 1X2», selecciona «Empate». | Apareix «Predicció desada.» i queda una única predicció de l'administrador per a aquest partit, amb l'opció «Empate». | Pendent |
| 3 | A «Comentaris», publica «Prova funcional.». | Apareix «Comentari publicat.» i el text es mostra a la llista del partit. | Pendent |
| 4 | Al formulari d'administració, selecciona «Alavés» a «Equip implicat», «Denis Suárez» a «Jugador», introdueix `91` a «Minut», deixa les opcions de penal i autogol desmarcades, mantén «Sense assistència» i selecciona «Gol» i «Registrar». | Apareix «Esdeveniment registrat.» i el gol de Denis Suárez al minut 91 es mostra a «Timeline». | Pendent |
| 5 | Torna a consultar el partit i la «Classificació i estadístiques dels equips». | El marcador passa a 4–0. Com que el partit continua sent una victòria finalitzada, els gols a favor i la diferència de gols de l'Alavés augmenten en 1; els punts no canvien. | Pendent |

El Golden Test complet encara no s'ha executat; per tant, tots els passos consten com a pendents i no es presenten com a aprovats.

## 4. Resum de la bateria de proves existents

| Fitxer | Què valida |
|---|---|
| `tests/Unit/ExampleTest.php` | Test unitari de plantilla: comprova que `true` és cert. |
| `tests/Feature/ExampleTest.php` | Comprova que una petició `GET /` retorna l'estat HTTP 200 i utilitza `RefreshDatabase` per preparar l'esquema SQLite en memòria. |
| `tests/Feature/CommunityInteractionsTest.php` | Tres tests: accés de convidats als enllaços de votació i comentaris; actualització del vot i publicació d'un comentari per un usuari autenticat; registre, inici i tancament de sessió sense obtenir privilegis d'administrador. |
| `tests/Feature/MatchEventDisplayTest.php` | Sis tests: registre de gols de penal i autogols amb marcador correcte; escuts als partits i a la classificació; visualització d'alineacions, suplents, entrenadors, estadístiques i substitucions; distribució de jugadors segons el rol; icones accessibles de targetes grogues i vermelles. |
| `tests/Feature/LaLigaPlayerStatsSeederTest.php` | Aplica les estadístiques oficials del seeder, comprova totals i àlies de jugadors i verifica l'ordre dels principals golejadors a la pàgina inicial. |

## 5. Resultats de l'execució

S'ha executat `composer test` des de `mergeygol-app`. Els 12 tests han passat, amb 124 assercions. Aquesta és la sortida de la terminal:

```text
 INFO Configuration cache cleared successfully.

{"tool":"phpunit","result":"passed","tests":12,"passed":12,"assertions":124,"duration_ms":4657}
```

Resum: 12 tests executats, 12 aprovats i cap fallit. La suite d'un sol fitxer `CommunityInteractionsTest.php` també s'ha executat: 3 tests aprovats i 38 assercions.
