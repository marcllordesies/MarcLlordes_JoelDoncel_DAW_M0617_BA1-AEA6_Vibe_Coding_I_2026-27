# Requisits del sistema: MergeYGol

**Autors:** Marc Llordes i Joel Doncel  
**Referència de disseny:** concepte MVP inspirat en Sofascore

---

## 1. Rols d'usuari

### A. Convidat

Usuari sense sessió iniciada. Pot consultar la pàgina inicial, els partits, les classificacions i les estadístiques, però no pot votar ni publicar comentaris.

### B. Usuari registrat

Compte autenticat amb `is_admin=false`. Pot fer les consultes de convidat, enviar i canviar una predicció per partit i publicar comentaris.

### C. Administrador

Compte autenticat amb `is_admin=true`. Pot fer les accions d'un usuari registrat i, a més, registrar esdeveniments des del detall d'un partit. No hi ha cap panell per gestionar lligues, equips, jugadors o usuaris.

## 2. Històries d'usuari i criteris d'acceptació

### H01. Consulta de jornades

**Com a convidat, vull consultar els partits agrupats per jornada per conèixer-ne els horaris, els estats i els resultats.**

**Criteris d'acceptació:**

- La pàgina inicial agrupa els partits per jornada i mostra equips, data/hora si està disponible, marcador i estat («No iniciat», «En joc» o «Finalitzat»).
- Cada jornada es pot desplegar per consultar-ne els partits.
- Si no hi ha partits disponibles, es mostra l'estat buit corresponent.

### H02. Detall d'un partit

**Com a convidat, vull obrir el detall d'un partit per consultar-ne la informació esportiva i les interaccions de la comunitat.**

**Criteris d'acceptació:**

- El detall pot mostrar el marcador, l'estat, les estadístiques del partit quan n'hi ha, l'alineació quan s'ha publicat, la timeline i els comentaris.
- La timeline ordena els esdeveniments per minut i mostra els tipus presents a les dades, com ara gols, penals fallats, targetes i substitucions.
- La pàgina mostra percentatges agregats de prediccions. Als convidats se'ls ofereix iniciar sessió o registrar-se per votar o comentar.

### H03. Classificació i estadístiques generals

**Com a convidat, vull consultar la classificació dels equips i les estadístiques dels jugadors per seguir-ne el rendiment.**

**Criteris d'acceptació:**

- La classificació utilitza els partits amb estat `finished` i mostra posició, equip, partits jugats, victòries, empats, derrotes, gols a favor, gols en contra, diferència de gols i punts.
- Els equips s'ordenen per punts, diferència de gols i gols a favor; en cas d'empat en aquests criteris, s'ordenen pel nom.
- Les estadístiques generals dels jugadors mostren equip, posició, gols, assistències i targetes grogues i vermelles.
- La classificació es calcula a la pàgina inicial; no hi ha una taula o ruta independent de classificació.

### H04. Registre i autenticació

**Com a visitant, vull crear un compte i iniciar sessió per poder participar en les prediccions i els comentaris.**

**Criteris d'acceptació:**

- El registre exigeix nom (màxim 255 caràcters), correu electrònic vàlid i únic, contrasenya d'almenys 8 caràcters i confirmació coincident.
- Després del registre, la sessió s'inicia automàticament i el compte rep `is_admin=false`; el formulari públic no permet assignar privilegis d'administrador.
- L'inici de sessió valida correu i contrasenya, permet «Mantén la sessió iniciada» i limita les peticions a 6 per minut.
- El tancament de sessió invalida la sessió actual i torna a la pàgina inicial.

### H05. Predicció 1X2

**Com a usuari registrat, vull votar el resultat d'un partit i poder corregir el meu vot per comparar-lo amb les prediccions de la comunitat.**

**Criteris d'acceptació:**

- Només els usuaris autenticats poden enviar una predicció; les opcions vàlides són `1`, `X` i `2` (local, empat o visitant).
- Es desa com a màxim una predicció per usuari i partit. Si l'usuari vota de nou, s'actualitza la predicció existent.
- La interfície mostra l'opció seleccionada per l'usuari, el nombre de vots i els percentatges agregats.
- El codi no restringeix la votació segons l'estat del partit.

### H06. Comentaris

**Com a usuari registrat, vull publicar una opinió al detall d'un partit per compartir-la amb la comunitat.**

**Criteris d'acceptació:**

- Només els usuaris autenticats poden publicar comentaris; els convidats veuen els enllaços per iniciar sessió o registrar-se.
- El text és obligatori, ha de tenir entre 2 i 500 caràcters i es desa associat al partit i a l'usuari.
- La llista mostra el nom de l'autor, el text i el temps transcorregut des de la publicació; els comentaris més recents apareixen primer.
- No hi ha opcions per editar o eliminar comentaris a la interfície.

### H07. Autorització d'administrador

**Com a administrador, vull que les accions administratives quedin restringides al meu compte per evitar escriptures no autoritzades.**

**Criteris d'acceptació:**

- La ruta administrativa exigeix autenticació i el middleware `admin` comprova `is_admin`.
- Un usuari no autenticat no supera el middleware `auth`; un usuari autenticat sense `is_admin` rep una resposta HTTP 403.
- La ruta administrativa disponible registra esdeveniments en partits; no hi ha un panell general ni operacions CRUD per a lligues, equips, jugadors o partits.

### H08. Registre d'esdeveniments de partit

**Com a administrador, vull afegir un esdeveniment al detall d'un partit per actualitzar-ne la cronologia i les dades associades.**

**Criteris d'acceptació:**

- Els tipus que permet el formulari són gol, penal fallat, targeta groga i targeta vermella; el minut ha de ser un enter entre 1 i 130.
- L'equip ha de ser el local o el visitant del partit. El jugador seleccionat ha de pertànyer a l'equip corresponent.
- En un gol es poden indicar penal, autogol i un jugador assistent diferent del golejador; aquests camps no s'apliquen a la resta de tipus.
- Un gol incrementa el marcador de l'equip indicat; també actualitza els gols i, si escau, les assistències del jugador. Les targetes actualitzen el comptador corresponent. Un penal fallat no incrementa el marcador.
- El nou esdeveniment apareix a la timeline i la resposta confirma «Esdeveniment registrat.».

## 3. Requisits no funcionals

- **Seguretat:** Les contrasenyes s'emmagatzemen amb el càsting `hashed` de Laravel; les rutes d'escriptura requereixen els permisos corresponents i els formularis web utilitzen protecció CSRF.
- **Integritat de dades:** El correu és únic; també ho és la parella usuari-partit de les prediccions. Les claus foranes defineixen les relacions i les accions d'esborrament o nul·labilitat corresponents.
- **Validació:** Les dades de registre, inici de sessió, votacions, comentaris i esdeveniments es validen abans de desar-se.
- **Usabilitat:** Les vistes s'adapten a amplades de pantalla diferents i mostren missatges d'error o confirmació als formularis.
- **Mantenibilitat:** La separació entre rutes, controladors, models i vistes segueix el patró MVC de Laravel.
