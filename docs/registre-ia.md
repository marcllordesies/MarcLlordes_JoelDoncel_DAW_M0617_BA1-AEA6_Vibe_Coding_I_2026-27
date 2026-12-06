# Registre d'IA

Aquest fitxer recull els prompts que s'han utilitzat per generar els apartats de documentació que ja tenen contingut real.

## 01-proposta.md

Prompt utilitzat per a la proposta inicial del projecte:

"Crea la proposta de projecte per a una aplicació web de seguiment de futbol anomenada Merge&Gol. La documentació ha d'estar escrita en català i ha de tenir una estructura clara amb: descripció general, objectius del projecte, arquitectura tecnológica (stack), i una secció d'estratègia d'ús de la intel·ligència artificial. El projecte ha d'estar inspirat en Sofascore i en el concepte de Vibe Coding. Fes servir un estil acadèmic, professional i orientat a un projecte universitari."

## 02-requisits.md

Prompt utilitzat per als requisits del sistema:

"Genera un document de requisits del sistema per a Merge&Gol. Ha d'incloure rols d'usuari (visitant, registrat i administrador), històries d'usuari amb criteris d'acceptació, i una descripció detallada de les funcionalitats principals: llista de jornades, fitxa de partit, taules de classificació, rànquings, prediccions 1X2, comentaris, panell d'administració i telemetria en directe. Escriu-ho en català, amb un format professional i centrant-se en fets de producte i requisits funcionals."

## 03-disseny.md

Prompt utilitzat per al document de disseny:

"Crea el document de disseny del sistema de Merge&Gol. El contingut ha d'incloure una introducció, arquitectura general dividida en capa de presentació, capa d'aplicació, capa de persistència i capa de seguretat, un diagrama d'arquitectura en Mermaid, i una documentació inicial de l'API amb endpoints públics, d'usuari autenticat i d'administrador. L'estil ha de ser tècnic, net i coherent amb Laravel + Blade + Tailwind + MySQL."

## Desenvolupament i ajustos de Merge&Gol

Peticions fetes durant la conversa per activar i completar el lloc web:

1. "activa el sitio"

2. "Clasificalo por jornadas, añade también los partidos que aún no se han jugado. La parte de estado 'Estat: ...' Ponlo en catalan 'Finalitzat', i els que no s'han jugat un altre cosa. Pon tambien estadisticas de los equipos i jugadores en general."

3. "Muestra las jornadas en desplegables, cerradas inicialmente, para no mostrar todos los partidos a la vez en la página principal."

4. "Organiza los bloques de las jornadas en una barra horizontal y haz que sean más compactos."

5. "Mantén el diseño actual, pero evita usar un elemento nav y asegúrate de que cada jornada despliegue sus partidos."

6. "Dentro de cada partido, muestra las tarjetas amarillas y rojas, las asistencias y los goles con el nombre de cada jugador. Para una asistencia, usa el formato «minuto - asistencia [asistente] - gol (goleador) - equipo»."

7. "El resultado no coincide con el formato solicitado. Muestra el minuto, el asistente, el goleador y el equipo en cada evento, y comprueba los nombres exactos de los jugadores con fuentes fiables."

8. "haz un commit, el .user 'Joel Doncel', el .email [correu indicat per l'usuari]"

9. "¿Podrías explicar por qué todavía no se ha creado el commit?"

10. "Puedes hacer el push; me había confundido."

11. "enciende el sitio"

12. "En las alineaciones hay jugadores que tienen las posiciones cambiadas revisalo todo"

13. "Podrias actualizar las jornadas J14? Que ya se acabó, y actualiza tambien la clasificacion"

14. "Si pero faltan las estadisticas, las estadisticas de los partidos de esa jornada y toda la parte de las alineaciones"

15. "Me ha gustado mucho lo que has puesto nuevo dentro de estos partidos nuevos en la J14, lo de 'Estadístiques del partit', podrias hacerlo en todos los partidos de todas las jornadas? La J15 y la J16 no las toques, ya que no se han jugado"

16. "dale un poco de color al asunto, en general. Y crea un logo para la pagina/aplicacion web"

17. "Hay un bug, cuando le doy clic a una jornada desaparece y aparece los partidos, que puede ser?"

18. "Si hay que actualizar estadisticas en el apartado 'Estadístiques generals dels jugadors' hazlo, sino, dime que no"

19. "Pero revisalo en las estadisticas reales"

20. Criteri escollit per actualitzar les estadístiques generals: `current_laliga`, és a dir, les xifres oficials actuals de LaLiga.

21. "Falta 2 cosas, en las jornadas debes poner para poder votar una prediccion (crea botones pequeños en Local, Empate y Visitant). Tambien, la sección de comentarios, hazla, haber como te queda"

22. "Se ha quedado pegado el 'Ja tens compte? Inicia sessió' con el boton 'Crea el compte'"

23. "Solo es una pregunta, se guardan en tiempo real para siempre cada registro?"

## Resultats del desenvolupament

### Posada en marxa i alineacions

- Es va iniciar el projecte Laravel i Vite i es va comprovar que la pàgina principal responia correctament.
- Es van revisar les alineacions i corregir rols i posicions tàctiques dels jugadors, incorporant les dades de formació i la posició de cada jugador al camp.

### Jornades, resultats i estadístiques dels partits

- Es va completar la J14 amb resultats oficials, alineacions, suplents, entrenadors, esdeveniments i estadístiques dels equips. Els 181 esdeveniments de la jornada concorden amb els marcadors, que sumen 37 gols.
- Es va estendre la secció **«Estadístiques del partit»** a tots els partits finalitzats de J1 a J14: 139 partits amb 28 mètriques per partit. Quan ESPN no publica una dada concreta, es mostra com a no disponible en lloc d'inventar-la.
- Les J15 i J16 es van deixar sense modificar; continuen amb els seus partits programats.

### Interfície

- Es va aplicar una paleta de colors i es va crear el logo SVG de MergeYGol, integrat al lloc web.
- Es va corregir el selector de jornades: l'efecte de moviment en passar el cursor alterava el context del menú desplegable i podia tapar el control.

### Estadístiques generals dels jugadors

Les xifres es van contrastar amb el [rànquing oficial de golejadors de LaLiga](https://www.laliga.com/estadisticas/laliga-easports/goleadores/pagina/1) i les fitxes oficials dels jugadors. El top 10 actual queda així; les columnes són gols, assistències, targetes grogues i vermelles:

| Jugador | G | A | TG | TR |
| --- | ---: | ---: | ---: | ---: |
| Raphinha | 21 | 3 | 1 | 0 |
| Mbappé | 14 | 3 | 3 | 0 |
| Zabiri | 12 | 0 | 4 | 0 |
| Lamine Yamal | 12 | 11 | 4 | 0 |
| Budimir | 9 | 0 | 2 | 0 |
| Roberto | 8 | 0 | 1 | 0 |
| Fermín | 8 | 6 | 4 | 1 |
| Camello | 7 | 2 | 5 | 0 |
| Aubameyang | 7 | 2 | 1 | 0 |
| Lucas Boyé | 7 | 1 | 2 | 0 |

Es van unificar els àlies de Raphinha i Lamine Yamal perquè no apareguessin com a jugadors duplicats. Les dades oficials es conserven a `mergeygol-app/database/seeders/data/laliga_2026_27_top_players.json`; el seeder les aplica després de recalcular els totals locals i la pàgina principal respecta l'ordre oficial. La base SQLite activa també s'ha actualitzat només als comptadors dels jugadors.

**Nota sobre el tall:** es va escollir expressament el total oficial actual de LaLiga. Per tant, les estadístiques poden incloure partits que l'aplicació encara mostra com a pendents a la J15; això no ha canviat cap resultat ni fixture de la J15 o la J16.

### Prediccions, comentaris i comptes d'usuari

- Es van afegir a cada partit de la jornada botons compactes per votar **Local**, **Empate** o **Visitant**, el percentatge de vots i un indicador de la predicció pròpia. També es pot votar des de la fitxa del partit.
- Es va completar la secció de comentaris amb formulari validat, autor, data, estat buit i recompte. Després de publicar, la pàgina torna directament a la secció de comentaris.
- Es van afegir les pantalles i rutes de registre, inici i tancament de sessió perquè les prediccions i els comentaris, restringits a usuaris autenticats, es puguin utilitzar. Les contrasenyes es desen amb hash i el registre públic no permet assignar privilegis d'administrador.
- Cada compte i comentari es desa a la base de dades en enviar el formulari. Cada usuari conserva una predicció per partit; si la canvia, s'actualitza la votació anterior en lloc de crear un historial de cada clic. La configuració actual utilitza SQLite, de manera que la persistència depèn de conservar el fitxer de base de dades i tenir-ne còpies de seguretat.
- Es va corregir un solapament al formulari de registre: el marge negatiu del text introductori també afectava l'enllaç inferior «Ja tens compte? Inicia sessió».

### Validació

- La pàgina principal ha respost amb HTTP 200 i mostra el top 10 actualitzat.
- La prova del seeder i alias passa (1 prova, 6 assercions) i les proves de partits passen (6 proves, 78 assercions).
- En executar tota la suite, 8 de 9 proves passen. `ExampleTest` falla perquè la base de dades de prova no té la taula `matches` (`no such table: matches`); no s'ha modificat aquest test ni la seva configuració com a part d'aquestes tasques.
- Després d'afegir prediccions, comentaris i autenticació, les proves enfocades de comunitat i partits passen (9 proves, 116 assercions), i Pint passa.

## Documentació i validació final

### `docs/04-installacio.md`

- Es va auditar la guia contra el remot, els fitxers de dependències, `.env.example` i la configuració de Laravel i Vite. Es van substituir els exemples genèrics de Docker, Sail, MySQL i URL de repositori per les instruccions reals del projecte, amb SQLite i l'adreça local corresponent; també es va documentar que falten les entrades CSS i JavaScript configurades per a Vite.
- La pàgina local es va comprovar amb resposta HTTP 200; la compilació Vite va confirmar l'absència de `resources/css/app.css` i `resources/js/app.js`.

### `docs/05-manual-usuari.md`

- Es va redactar la guia a partir de les rutes, vistes, controladors i middleware reals, diferenciant convidat, usuari registrat i administrador, i excloent funcions de perfil que no existeixen.
- Es van generar amb Playwright deu captures reals a `docs/img/manual/`, es van comprovar els fitxers i es van substituir tots els marcadors de captura pendents pels enllaços a les imatges.

### `docs/06-proves.md` i `tests/Feature/ExampleTest.php`

- Es va documentar PHPUnit, els cinc fitxers de proves existents i un Golden Test manual pendent. La primera execució va revelar que `ExampleTest` consultava `/` sense preparar l'esquema SQLite en memòria.
- Es va activar `RefreshDatabase` a `tests/Feature/ExampleTest.php`; no va caldre carregar dades demo perquè la pàgina inicial respon amb la base migrada encara que no tingui partits.

### Estat actual

- Després de la correcció, `composer test` passa: 12 proves, 12 aprovades i 124 assercions. Aquest resultat actual substitueix els resultats anteriors descrits a l'apartat de validació del desenvolupament.

### `CHANGELOG.md`

- Es va redactar l'historial de versions `v0.1.0` i `v1.0.0` a partir de `git log --oneline --reverse` i dels canvis locals, separant els primers lliuraments del MVP del tancament funcional i documental.
- Es van contrastar les funcionalitats i els canvis pendents amb els commits i `git status` abans d'incloure'ls al registre.

### `README.md`

- Es va renovar el README principal amb la descripció de MergeYGol, l'stack, l'inici ràpid, els enllaços a la documentació i els autors detectats amb Git.
- Es van reutilitzar tres captures existents i es van comprovar les rutes de les imatges i tots els enllaços interns; també es va indicar que no hi ha URL pública de desplegament configurada.

### Revisió final i auditoria del repositori

- Es van revisar `docs/01-proposta.md`, `docs/02-requisits.md` i `docs/03-disseny.md` contra les funcionalitats implementades, les migracions, els models i les rutes; es van completar els apartats pendents i es van retirar les promeses d'API, CRUD i telemetria que no corresponen a l'aplicació.
- Es van comprovar els enllaços interns, les deu captures, els rols, les instruccions locals i l'estat del desplegament als fitxers Markdown. `composer test` va finalitzar amb 12 proves aprovades i 124 assercions; la base SQLite local es va excloure del versionat.

### Correcció posterior dels recursos Vite

- Després de la revisió es van afegir les entrades CSS i JavaScript esperades per Vite i es va integrar `@vite` a la plantilla, traslladant-hi el comportament existent del selector de jornades.
- `npm run build` ha acabat correctament; la pàgina local respon amb HTTP 200 i carrega els dos recursos generats. La suite `composer test` continua passant: 12 proves i 124 assercions.
