# Guia d'ús amb captures per a cada rol

## 1. Introducció i accés al sistema

MergeYGol permet consultar els partits de la temporada, les estadístiques i els comentaris. Els usuaris registrats també poden votar i comentar; els administradors poden afegir esdeveniments als partits.

Quan el servidor local estigui en marxa, obre [http://127.0.0.1:8000](http://127.0.0.1:8000).

![Pàgina inicial de MergeYGol](img/manual/inici-mergeygol.png)

Si encara no tens compte, selecciona «Registra't». A «Crea el teu compte», emplena «Nom», «Correu electrònic», «Contrasenya (mínim 8 caràcters)» i «Repeteix la contrasenya»; després selecciona «Crea el compte». El registre inicia la sessió automàticament.

![Formulari de registre](img/manual/registre.png)

Per entrar amb un compte existent, selecciona «Inicia sessió», emplena «Correu electrònic» i «Contrasenya» i, si escau, marca «Mantén la sessió iniciada». Confirma amb «Inicia sessió».

![Formulari d'inici de sessió](img/manual/inici-sessio.png)

Amb les dades de demostració carregades, l'administrador és `admin@mergeygol.local` i la contrasenya és `Admin12345!`. El registre públic no mostra cap selector de rol.

## 2. Resum de rols i permisos

| Rol | Consultar partits i estadístiques | Votar i canviar el vot | Publicar comentaris | Afegir esdeveniments |
|---|---|---|---|---|
| Convidat, sense iniciar sessió | Sí | No | No | No |
| Usuari registrat, sense permisos d'administrador | Sí | Sí, un vot per partit que es pot canviar | Sí | No |
| Administrador (`is_admin`) | Sí | Sí | Sí | Sí, als partits |

El codi defineix els permisos d'administrador amb el camp `is_admin`. No hi ha cap rol addicional de moderador ni cap pantalla per gestionar comptes. Els comentaris i els esdeveniments es poden crear, però la interfície no ofereix accions per editar-los o eliminar-los.

## 3. Guia d'ús per rol

## Convidat

1. A «Partits per jornades», selecciona una jornada, identificada com «J1», «J2» i així successivament. Consulta els marcadors, l'estat i els esdeveniments disponibles. Més avall trobaràs «Classificació i estadístiques dels equips» i «Estadístiques generals dels jugadors».

![Partits i estadístiques com a convidat](img/manual/convidat-partits.png)

2. Selecciona l'enllaç del partit per obrir-ne el detall. La pantalla pot mostrar «Estadístiques del partit», «Alineació», suplents, «Timeline», les prediccions agregades i «Comentaris». Si encara no hi ha dades d'alineació, apareix «Alineacions pendents de publicació».

![Detall del partit com a convidat](img/manual/convidat-detall-partit.png)

3. Per votar o participar als comentaris, segueix l'enllaç «Inicia sessió» o «registra't» que apareix a la secció corresponent. Com a convidat pots consultar les prediccions i els comentaris, però no enviar-ne.

## Usuari registrat

1. Inicia sessió amb «Inicia sessió» a la capçalera, o crea el compte amb «Registra't». Un cop autenticat, la capçalera mostra el nom del compte i «Tanca sessió».

![Capçalera d'usuari registrat](img/manual/usuari-capcalera.png)

2. Per votar, obre un partit des de la pàgina inicial o des del detall i, a «Predicció 1X2», selecciona «Local», «Empate» o «Visitant». El sistema desa un vot per usuari i partit i mostra «Predicció desada.». Si ja havies votat, la pantalla indica «La teva predicció actual» i pots seleccionar una altra opció per canviar-la.

![Votació 1X2](img/manual/usuari-prediccio.png)

3. Per comentar, obre el detall del partit i ves a «Comentaris». Escriu el text a «Comparteix la teva opinió» i selecciona «Publica el comentari». El comentari ha de tenir entre 2 i 500 caràcters; després de publicar-lo, apareix «Comentari publicat.» i es mostra a la llista.

![Formulari de comentaris](img/manual/usuari-comentari.png)

La interfície no permet editar ni eliminar els comentaris publicats.

## Administrador

L'administrador té les mateixes opcions que un usuari registrat. Inicia sessió amb el compte administrador de demostració indicat a l'apartat d'accés, si s'han carregat les dades demo.

1. Obre el detall del partit on vols registrar una acció. A sota dels comentaris apareix el formulari «Admin: afegir esdeveniment».

2. A «Equip implicat», selecciona un dels dos equips; a «Jugador», selecciona el jugador corresponent. A continuació, selecciona el tipus d'esdeveniment: «Gol», «Penal fallat», «Targeta groga» o «Targeta vermella». Introdueix el «Minut» (de l'1 al 130) i selecciona «Registrar».

3. Per a un «Gol», també pots marcar «Gol de penalti» o «Autogol (l’equip seleccionat rep el gol)» i seleccionar un jugador a «Sense assistència» si hi ha una assistència. Aquestes opcions només s'apliquen als gols. Després de desar, el sistema mostra «Esdeveniment registrat.»; el nou element apareix a «Timeline». Els gols actualitzen el marcador i les estadístiques corresponents.

![Formulari d'administració d'esdeveniments](img/manual/admin-esdeveniment.png)

El permís d'administrador només afegeix aquest formulari. No hi ha una pantalla d'administració per editar o eliminar esdeveniments, gestionar partits o administrar usuaris.

## 4. Tancament de sessió i gestió del perfil

Per tancar la sessió, selecciona «Tanca sessió» a la capçalera. Tornaràs a la pàgina inicial i veuràs «Sessió tancada.».

![Tancament de sessió](img/manual/tanca-sessio.png)

El projecte no ofereix una pantalla per editar el nom o el correu, canviar la contrasenya ni recuperar-la. Per tant, aquestes accions no es poden fer des de la interfície d'usuari.
