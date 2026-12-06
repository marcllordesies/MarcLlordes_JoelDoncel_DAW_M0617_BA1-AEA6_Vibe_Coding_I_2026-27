# MergeYGol

MergeYGol és una aplicació web per seguir els partits de futbol per jornades, consultar resultats, alineacions, classificacions i estadístiques, i participar en la comunitat. Els convidats poden consultar la informació; els usuaris registrats poden votar les prediccions 1X2 i publicar comentaris, i els administradors poden registrar esdeveniments dels partits.

## URL de desplegament

**[URL pendent de desplegament]** · Entorn local: [http://127.0.0.1:8000](http://127.0.0.1:8000). No hi ha cap URL pública de producció configurada al repositori.

## Captures de pantalla

**Inici i jornades**

![Pàgina inicial de MergeYGol amb partits per jornades](docs/img/manual/inici-mergeygol.png)

**Detall d'un partit**

![Detall d'un partit amb alineacions, timeline i comentaris](docs/img/manual/convidat-detall-partit.png)

**Predicció 1X2**

![Predicció de partit desada per un usuari](docs/img/manual/usuari-prediccio.png)

## Tecnologies utilitzades

- **Backend:** PHP `^8.3`, Laravel `^13.17` i Composer.
- **Interfície:** vistes Blade i CSS; `package.json` declara Vite 8 i Tailwind CSS 4.
- **Dades:** SQLite per defecte, amb migracions i seeders de Laravel.
- **Eines de desenvolupament:** Node.js compatible amb Vite 8 (`^20.19.0` o `>=22.12.0`), npm i PHPUnit `^12.5.12`.

La configuració de Vite encara apunta a `resources/css/app.css` i `resources/js/app.js`, que no són presents al repositori; per això no s'inclou cap ordre de compilació frontend en aquest inici ràpid.

## Inici ràpid

Executa aquestes ordres des d'un terminal Bash:

```bash
git clone https://github.com/marcllordesies/MarcLlordes_JoelDoncel_DAW_M0617_BA1-AEA6_Vibe_Coding_I_2026-27.git
cd MarcLlordes_JoelDoncel_DAW_M0617_BA1-AEA6_Vibe_Coding_I_2026-27/mergeygol-app
cp .env.example .env && touch database/database.sqlite
composer install && npm install && php artisan key:generate && php artisan migrate --seed
php artisan serve --host=127.0.0.1 --port=8000
```

Consulta la [guia completa d'instal·lació](docs/04-installacio.md) per als requisits i els detalls de configuració.

## Documentació del projecte

- [Proposta](docs/01-proposta.md)
- [Requisits](docs/02-requisits.md)
- [Disseny](docs/03-disseny.md)
- [Instal·lació en local](docs/04-installacio.md)
- [Manual d'usuari](docs/05-manual-usuari.md)
- [Proves i resultats](docs/06-proves.md)
- [Registre d'ús de la IA](docs/registre-ia.md)
- [Registre de canvis](CHANGELOG.md)
- [README d'integració de l'aplicació](mergeygol-app/README.md)

## Eines d'IA utilitzades

GitHub Copilot ha donat suport al desenvolupament i a la documentació d'aquesta versió. La proposta del projecte també esmenta ChatGPT i Claude com a eines d'IA previstes; consulta el [registre complet d'ús de la IA](docs/registre-ia.md) per veure les peticions i els resultats documentats.

## Autors

- Marc Llordes (`marcllordes` i `marcllordesies` al registre de Git)
- Joel Doncel

