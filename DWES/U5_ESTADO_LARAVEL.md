# Estat U5 Laravel — traspàs de tutoria

**Actualitzat:** 08/12/2026  
**Projecte Laravel:** `/home/nconde/projects/etiquetes` dins Ubuntu WSL  
**Estat actual:** Bloc 4 principal complet i U5_P1, U5_P2, U5_P3 i U5_P4 lliurats a Aules. L'annex opcional s'ha retirat seguint A1.5 i les migracions base s'han restaurat amb `sail artisan migrate --seed`. El detall ara mostra autor i data de publicació; proves i comprovació HTTP superades. DWES queda en pausa. En DIW, l'examen final d'OpenWebinars s'ha completat amb resultats 65 i 75 (suficient per a l'exercici); Noé vol repetir demà per millorar. Estat del certificat no confirmat.

## Estil de treball de l'alumne

- Actua com a **tutor, no com a programador**: explica el codi que ja hi ha, no facis la tasca per ell.
- Prefereix explicacions curtes, pas a pas i en llenguatge natural. Si una sintaxi el bloqueja, explica què significa cada part.
- Usa el mínim de comandos i eines necessaris; evita obrir temes que no ha preguntat i no l'atabales amb massa conceptes alhora.
- Entén les explicacions guiades, però li costa imaginar com trobar la primera peça quan ha de resoldre un exercici sense guia. Ajuda'l a identificar primer què vol aconseguir, després el fitxer/classe implicats i finalment el patró que ja ha vist.
- Manté constància, però pot sentir-se endarrerit quan apareixen moltes peces noves. Acompanya amb calma, sense equiparar hores de videojocs amb hores d'estudi ni suggerir jornades de 8–10 hores d'estudi concentrat.

## Progrés i estat

- U5_P1, U5_P2, U5_P3 i U5_P4 estan lliurats a Aules, segons confirmació de l'alumne del 08/12/2026.
- U5_P4: `DWES/U5/entregables/U5_P4_Bloc4_CondeNoe.pdf`, 10 pàgines i sense pàgines en blanc.
- La sessió del 06/12 va començar a les 10:02 i va acabar aproximadament a les 13:14 (3 h 12 min). Es va parar per saturació i fred als peus, després de completar el punt 7 del Bloc 4.
- Venciment conegut pendent: PEC4 de DaW, 10/01/2027. U5_P1–P4 ja estan lliurats; el calendari consultat no conté dates confirmades dels exàmens de la segona avaluació.
- A `routes/web.php` hi ha sis rutes i no hi ha ús directe de `SampleLabels`. L'estat real del codi és la font de veritat si difereix alguna captura antiga.

## Conceptes ja treballats i punts que han costat

### Tinker i persistència

- Tinker és PsySH, una consola interactiva de PHP amb Laravel carregat; no és una base de dades a part ni un entorn aïllat.
- Les variables de la sessió s'inspeccionen escrivint `ls` o el nom concret, per exemple `$categoria`. Després d'eixir de Tinker desapareixen.
- `new Category` crea un objecte en memòria; `save()` el persisteix. `create([...])` crea i persisteix. `Model::all()` només retorna registres que ja són a la base de dades.
- `$model->exists` permet comprovar si el model Eloquent ja està persistit.
- La taula `categories` no és la classe: el model és `App\Models\Category`. En Tinker, si no s'ha importat, cal usar el nom complet, per exemple `App\Models\Category::all()` o `::count()`.
- Un error “Attempt to assign property ... on null” vol dir que la variable no conté un objecte, sovint perquè una cerca com `find()`/`first()` no ha trobat cap fila.

### Factories

- En `LabelFactory`, `CATALOG` és una llista fixa de combinacions categoria → producte → varietat; no crea registres.
- `definition()` descriu **una** etiqueta. `fake()` tria valors; les tries de categoria, producte i varietat depenen les unes de les altres per mantindre combinacions coherents.
- El nombre de registres el decideix qui invoca la factory: una crida sense `count()` crea un; `count(N)->create()` en crea N.
- La factory de Label busca una categoria existent amb `firstOrFail()`, així que les categories s'han de seedar abans.

### Seeders, imports i traits

- `DatabaseSeeder` coordina l'ordre: primer `CategorySeeder`; després un usuari de prova i dos usuaris de factory; finalment 15 etiquetes que reutilitzen usuaris amb `recycle(User::all())`.
- `create()` desa els registres. `count(15)` determina la quantitat; `recycle(...)` reutilitza models existents per a les relacions.
- Ha costat distingir els dos usos de `use` en PHP:
  - fora de la classe, `use App\Models\User;` importa una classe;
  - dins de la classe, `use HasFactory;` incorpora un trait.
- Importar `HasFactory` al principi del fitxer **no** activa la factory del model: el trait també ha d'estar dins de la classe. El mateix s'aplica a `User` i `Label`.
- La crida correcta és `User::factory()` (amb parèntesis). En Tinker, els noms curts com `Category::create()` no sempre estan importats.
- En l'última inspecció, `DatabaseSeeder`, `User` i `Label` ja tenien els imports/usos de `HasFactory` col·locats correctament; l'alumne va donar el punt 6 per completat i comprovat.
- `AppServiceProvider` usa `Model::preventLazyLoading(...)`; cal importar `Illuminate\Database\Eloquent\Model` al principi del fitxer. Ja s'ha afegit.
- L'optimització de consultes és un principi important per a futurs exercicis, examen i projecte: detectar N+1 i carregar només les relacions necessàries amb `with()`. En l'exemple de la portada, baixa de 14 consultes a 4.
- En Tinker, `$labels` és un paginador amb models `Label`, no un array de dades. `with(['user', 'category'])` recupera les relacions en grup i les associa a cada model; el bucle després les llig sense noves consultes.
- La taula nutricional i les taules d'al·lèrgens apareixen en l'Annex 1 com a ampliació opcional; no formen part del checklist principal. L'alumne va començar l'annex però després va optar per revertir-lo conforme a A1.5.
- El 08/12 s'han desfet els dos lots de migracions de l'annex i s'han eliminat les tres migracions opcionals, els models `NutritionFact` i `Allergen`, el seeder `AllergenSeeder` i els mètodes/imports de l'annex a `Label`. Un rollback manual posterior va revertir també el lot base; es va restaurar amb `sail artisan migrate --seed`. Les dades de mostra s'han recreat amb les factories: es mantenen els totals (4 categories, 3 usuaris, 15 etiquetes), però els valors aleatoris poden ser diferents dels que hi havia abans del rollback.
- Verificacions de l'estat final (08/12): les sis migracions base estan en `Ran`, la portada respon HTTP 200, `Label.php` passa la comprovació de sintaxi i no queden referències a l'annex en `app`, `database`, `routes` o `resources`. El MySQL de proves `testing` s'ha migrat per separat i `sail artisan test` passa (2 proves, 2 assertions). Després d'aturar Sail, l'alumne no podia obrir localhost; s'ha reiniciat amb `sail up -d` i la portada torna a respondre HTTP 200. Ara els contenidors queden en marxa.
- Actualització final del detall (08/12): `resources/views/labels/show.blade.php` mostra ara l'autor (`$label->user->name`) i la data de publicació (`created_at`, format `d/m/Y`) a més del pes i la data d'envasat. La ruta `/etiquetes/1` va respondre HTTP 200 i es va comprovar que el nom i la data apareixen en la pàgina.
- En la comprovació del 08/12, els serveis Sail estaven actius i `http://localhost` responia HTTP 200. `sail artisan test`: 2 proves i 2 assertions superades.

## Evidències Bloc 4 — lliurament tancat

- `DWES/U5/entregables/U5_P4_Bloc4_CondeNoe.pdf`: 10 pàgines, sense pàgines en blanc, lliurat a Aules el 08/12/2026.
- U5_P1, U5_P2 i U5_P3 també estan lliurats a Aules. No queda cap exercici de la U5 pendent de lliurament.
- L'ampliació opcional de nutrició i al·lèrgens no forma part de l'estat final; el projecte queda amb les migracions i funcionalitats principals del Bloc 4.

## Continuïtat

1. DWES queda tancat per ara; no avançar al Bloc 5 ni reprendre l'ampliació opcional.
2. DIW: curs OpenWebinars Flexbox + CSS Grid; examen final 65 i 75, suficient per a l'exercici. Vol repetir demà per millorar la nota; certificat per confirmar.
3. Si es reprén DWES més endavant, explicar una sola peça cada vegada i relacionar-la amb el que ja coneix: model, relació, consulta, ruta i vista.
4. Si apareix un error, traduir-lo primer a llenguatge natural i localitzar si és de classe/namespace, objecte nul, persistència o dades de la BD.
