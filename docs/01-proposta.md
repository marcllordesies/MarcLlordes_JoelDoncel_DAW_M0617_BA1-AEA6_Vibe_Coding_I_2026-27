# Proposta de projecte: MergeYGol

**Autors:** Marc Llordes i Joel Doncel  

---

## 1. Descripció general

**MergeYGol** és una aplicació web de seguiment de futbol inspirada en serveis de consulta de partits i estadístiques. El projecte s'emmarca en el *Vibe Coding*, és a dir, el desenvolupament assistit per intel·ligència artificial mitjançant instruccions en llenguatge natural. La plataforma permetrà consultar els partits agrupats per jornades, els seus resultats i esdeveniments, les alineacions i les estadístiques disponibles. També oferirà interaccions de comunitat per als usuaris registrats i funcions de registre d'esdeveniments per als administradors. La informació es mostrarà a partir de les dades carregades i registrades a l'aplicació, sense prometre telemetria externa en directe.

## 2. Objectius del Projecte

El públic objectiu són els aficionats que volen consultar la competició i compartir l'opinió sobre els partits, així com les persones administradores que mantenen els esdeveniments registrats.

L'abast de la proposta se centra en la consulta pública, la participació autenticada i el registre administratiu d'esdeveniments. No inclou una API pública, un fòrum separat, la gestió CRUD de lligues/equips/jugadors des d'un panell ni un servei de dades en directe.

* **Consulta de partits:** Agrupar els partits per jornada i mostrar-ne l'estat, el marcador i els esdeveniments disponibles.
* **Informació esportiva:** Presentar el detall dels partits, les alineacions i estadístiques disponibles, la classificació calculada a partir dels partits finalitzats i les estadístiques generals dels jugadors.
* **Participació de la comunitat:** Permetre als usuaris registrats votar una predicció 1X2 per partit i publicar-hi comentaris.
* **Registre d'esdeveniments:** Permetre als administradors afegir gols, penals fallats i targetes als partits, amb l'actualització del marcador i de les estadístiques afectades.
* **Treball documentat:** Utilitzar el control de versions i registrar l'ús significatiu de la intel·ligència artificial a la documentació del projecte.

## 3. Arquitectura tecnològica (stack)

Per assolir aquests objectius, el projecte es basarà en l'entorn següent:

* **Backend:** PHP `^8.3` i Laravel `^13.17`, amb arquitectura MVC, ORM Eloquent, rutes web i middleware d'autenticació i autorització.
* **Interfície:** Vistes Blade i CSS. El projecte declara Vite 8 i Tailwind CSS 4 per a la gestió dels recursos frontend; les entrades de compilació encara s'han de completar.
* **Entorn de desenvolupament:** Visual Studio Code i Composer per a les dependències PHP; Node.js i npm per a les eines frontend.
* **Base de dades:** SQLite com a connexió local predeterminada, amb esquema relacional gestionat mitjançant migracions. Laravel també disposa de configuració per a altres motors, però no cal MySQL per a l'entorn local documentat.
* **Desplegament:** La configuració actual està orientada a l'entorn local (`http://127.0.0.1:8000`). La posada en producció i l'assignació d'una URL pública quedarien com a pas posterior, pendent de configurar.

## 4. Estratègia d'ús de la intel·ligència artificial

Seguint les normes de l'activitat, es farà un ús actiu i responsable d'eines d'intel·ligència artificial, com GitHub Copilot, per donar suport a la planificació, el desenvolupament i la documentació. Les propostes generades es revisaran abans d'incorporar-les al projecte. Es protegirà la privacitat i no s'hi introduiran claus ni dades personals reals. Les peticions significatives i els resultats es recolliran al [registre d'ús de la IA](registre-ia.md).




