# 🚢 DaW — Desplegament d'Aplicacions Web

> **Professor:** Juan Ramón Collado Esteve (`jr.colladoesteve@edu.gva.es`)  
> **Tutories:** Dimecres vesprada (setmanes imparells) / Dijous matí (setmanes parells).

---

## 🎯 1. Estat de les Tasques de la Unitat

| Tasca | Contingut Clau | Estat | Data Límit / Nota |
| :--- | :--- | :---: | :---: |
| `PEC1 (U1)` | Arquitectura C-S, Apache, Nginx, SSH | ✅ **Entregat** | **8,00 / 10,00** |
| `PEC2 (U2)` | Introducció a Docker i desplegaments en local | ✅ **Entregat** | 25/10/2026 23:59 |
| `PEC3 (U3)` | Docker avançat: Compose + Kubernetes (3 rèpliques) | ✅ **Qualificat** | **9,50 / 10,00** |
| `Material Examen 1a Eval` | 32 pàgs (PECs 1-3) + Chuleta Markdown | 📝 **Llest (16/11)** | Dossier imprès proporcionat per Juanra + `DaW/CHULETA_RAPIDA_DaW.md` |
| `Examen 1a Avaluació` | Prova pràctica presencial (19/11) | ✅ **Qualificat** | **8,00 / 10,00** (24/11) |
| `Nota Final 1a Avaluació` | Mitjana final 1r trimestre | ✅ **Superat** | **8,15 / 10,00** (24/11) |
| `U4 - Desplegaments en el núvol` | Temari d'IIS i Render completat; PEC4 documentada | ✅ **Temari completat** | Guia personalitzada U4 disponible |
| `PEC4 (U4)` | AWS Linux, Windows Server/IIS i Render | ✅ **Entregada** | PDF lliurat a Aules el **14/12/2026** · Data límit original: 10/01/2027 23:59 |
| `UD5 - Automatització i control de versions` | Contingut de la unitat següent | 🔒 **No disponible** | Sense data |

---

## 💡 2. Punts de Millora i Repàs per a l'Examen Presencial

- **Correu i Instruccions Oficials de Juanra Collado (16/11/2026):**
  - **Dossier imprès:** Les dues primeres pàgines de comandaments en brut van ser eliminades per normativa (només es permet un merge literal de les PECs entregades).
  - **Avantatge:** El professor portarà i lliurarà ell mateix el document imprès modificat (32 pàgines) a la taula el dia de l'examen.
  - **Chuleta oficial:** Juanra confirma que a l'examen facilitarà el PDF de la *Docker cheatsheet* oficial d'Aules.
  - **Nova Chuleta Canònica en Markdown:** [**`DaW/CHULETA_RAPIDA_DaW.md`**](file:///f:/OneDrive%20-%20Conselleria%20d'Educaci%C3%B3/2DAW/DaW/CHULETA_RAPIDA_DaW.md) per a consulta ràpida a l'editor (`Ctrl + F`) amb plantilles i localitzador de pàgines.
- **Feedback de la PEC3 (10/11/2026 - Juan Ramón Collado):**
  - **Qualificació:** **9,50 / 10,00**.
  - **Comentari de retroacció:** *"1. La explicación es muy escasa. El enunciado indica que expliques punto por punto y lo haces de forma genérica."*
  - **Nota per a l'examen:** En l'examen presencial, si demanen explicacions de passos o configuracions, detallar explícitament què fa cada directiva o comanda punt per punt, no de forma resumida.
- **Feedback de la PEC1 (Exercici 4 - Vhosts):**
  - El professor va assenyalar optimitzar la configuració de múltiples vhosts basats en nom de domini agrupant-los en **només 2 ports en total**:
    - **Port 80 (Nginx):** `sitio1.daw` i `sitio2.daw` escoltant pel mateix port 80 mitjançant la directiva `server_name`.
    - **Port 8080 (Apache):** `apache1.daw` i `apache2.daw` escoltant pel port 8080 mitjançant la directiva `ServerName`.
- **Competències clau de Docker (PEC2 i PEC3):**
  - Construcció d'imatges pròpies amb `Dockerfile`.
  - Definició de serveis interconnectats amb `docker-compose.yml` (xarxes bridge internes, volums de dades persistents i mapeig de ports).
  - Desplegament de clúster Kubernetes local amb `Deployment` i `Service` (NodePort / ClusterIP) assegurant l'alta disponibilitat amb 3 rèpliques.

---

## 🚀 3. Simulacre d'Examen 1a Avaluació (Sessió 06/11/2026)

- **1a Volta Guiada Completada:**
  - **Exercici 1 (Servidors Web en Contenidor Ubuntu):**
    - Apache en port 8080 (`sitio1.daw` i `sitio2.daw`) + pàgines 404 personalitzades.
    - Nginx en port 80 (`sitio1.daw` i `sitio2.daw`) + pàgines 404 personalitzades + eliminació de `default`.
    - Resolució local única en `/etc/hosts` (`127.0.0.1 sitio1.daw sitio2.daw`) compartida per a ambdós servidors.
  - **Exercici 2 (Dockerfile Propi Alpine):**
    - Empaquetament web amb `nginx:alpine` (`/usr/share/nginx/html`).
    - Domini de sintaxi `COPY` (directe vs amb `WORKDIR`), `EXPOSE 80` i construcció `docker build -t portal-web:2.0 .`.
    - Arranque `docker run -d -p 8888:80 --name mi_portal` i comprovació amb `curl.exe` i `docker exec -it ... sh` (Alpine no té `bash`).
  - **Exercici 3 (Docker Compose Multicontenidor):**
    - `compose.yml` complet amb servei `app` (`php:8.3-apache`), `db` (`mysql:8.0`) i volum persistente nombrat `datos_examen`.
    - Script PHP de connexió provat amb èxit en `http://localhost:8000`.
- **Lliçons i Trampes d'Examen Documentades al Resum (2 Pàgines):**
  - `/etc/hosts` plural i global (no cal duplicar per cada servidor).
  - `service <srv> restart` en comptes de `reload` per a evitar errors si el servei estava aturat.
  - Coincidència de directiva `root` / `DocumentRoot` amb carpetes reals en `/var/www/`.
  - `curl.exe` en Windows PowerShell vs `curl` en Linux.
  - Consola en Alpine: `sh` en comptes de `bash`.
  - `compose.yml`: declaració de volums de nivell superior obligatòriament amb dos punts (`volum:`).
  - Controlador MySQL en PHP Docker: comanda de rescat `docker exec -it <cont> docker-php-ext-install mysqli`.
  - Utilitat de xarxa: rescat `docker exec -it <cont> apt update && apt install -y iputils-ping`.
- **Estat de la Documentació per a l'Examen:**
  - `DaW/cheatsheetNoeConde.html`: Font maquetada amb amplada fixa A4 (198 mm), zero `sudo`, estructura neta i comentaris sense trencaments.
  - `DaW/cheatsheetNoeConde.pdf`: Consolidat oficial definitiu de **34 pàgines** (Cheat Sheet tècnica de 2 pàgines + PEC 1 + PEC 2 + PEC 3), auditat amb traçabilitat 100% oficial de les pràctiques.
- **Sessió del 07/11/2026 (Consolidació de Cheat Sheet i Simulacre v2):**
  - Resolució i comprovació d'arrencada de `compose.yml` amb aplicació PHP y MySQL.
  - Identificació del format de llista per a `depends_on: [db]` i els dos punts obligatoris en `volumes: datos_examen:`.
  - Prova i validació del comandament de rescat `docker exec -it <app> docker-php-ext-install mysqli`.
  - Reorganització lògica de la Cheat Sheet: Fila superior (Linux + Docker CLI), Fila inferior (Apache + Nginx), Dockerfile unificat i recuperació íntegra de tots els flags i comandaments.
- **Sessió del 16/11/2026 (Laboratori Real de Coexistència Apache + Nginx):**
  - Desplegament de laboratori real en contenidor Docker (`labpec1`).
  - Resolució del repte de coexistència multisiti:
    - Nginx (Port 80): `nginxS1.daw` (`/var/www/nginxS1`) i `nginxS2.daw` (`/var/www/nginxS2`). Superat el conflicte de `default_server` i corregits els enllaços simbòlics absoluts `/etc/nginx/sites-available/...`.
    - Apache (Port 8080): `apacheS1.daw` (`/var/www/apacheS1`) i `apacheS2.daw` (`/var/www/apacheS2`). Configurat `ports.conf` a 8080, directiva `ServerName` en ambdós VirtualHosts i deshabilitat `000-default.conf`.
    - Resolució local en `/etc/hosts` i validació reeixida amb peticions `curl`.
  - Neteja de carpetes i fitxers obsolets a `DaW/` i creació de `CHULETA_RAPIDA_DaW.md`.
- **Objectiu Propera Sessió (Portàtil):**
  - Practicar PEC 2 (`Dockerfile` propi amb Apache/Nginx Alpine) i PEC 3 (`compose.yml` amb PHP + MySQL).

---

## 🚨 4. Fites i Horari Oficial d'Examen Presencial
- **Opcions d'Horari Oficial:**
  - **Opció A (Recomanada i Seleccionada):** **Dijous, 19 de novembre de 2026, de 12:00 a 13:50**. Permet fer DaW al matí, descansar o repassar DWES per a la vesprada (18:00), i deixar el divendres 20/11 100% net i enfocat a l'examen llarg de DIW (12:00 a 15:50).
  - **Opció B:** Divendres, 20 de novembre de 2026, de 18:00 a 19:50 (Desaconsellada per sobrecàrrega immediatament després de DIW).
- **Format:** Examen pràctic en ordinador (Apache/Nginx vhosts, Dockerfile, Docker Compose o Kubernetes).
- **Material Autoritzat:** Dossier imprès de fins a 35 pàgines (Juanra lliura el document modificat de 32 pàgines directament a l'aula) + chuleta oficial de Docker d'Aules.
- **Recursos Preparats:**
  - 📄 Dossier oficial imprés (32 pàgs).
  - ⚡ [**`DaW/CHULETA_RAPIDA_DaW.md`**](file:///f:/OneDrive%20-%20Conselleria%20d'Educaci%C3%B3/2DAW/DaW/CHULETA_RAPIDA_DaW.md) (10 seccions en Markdown per a consulta i cerca ràpida).

---

## ☁️ 5. Novetats de la 2a Avaluació (Aules, 06/12/2026)

- **Unitat 4 — Desplegaments en el núvol (IaaS vs PaaS):** el temari ja està disponible. Aules el mostra amb el títol `U4 - Despliegues en la nube. PasS vs IaaS`.
- **Recursos llistats a Aules:**
  - Fitxer del tema U4.
  - `Video - U4` i `Video - U4 - Práctica 8`.
  - Enllaç `AWS Academy`.
  - Recursos optatius: `Web - Optativa Cloud`, `Video - Introducción a la nube` i `Video - Creación de EC2`.
- **PEC4:** oberta, amb venciment el **10/01/2027 a les 23:59**.
- **UD5 — Automatización y control de versiones:** encara apareix com a **No disponible**.

### Actualització del 09/12/2026 — accés i PEC4

- **Accés a AWS Academy:** [https://awsacademy.instructure.com/](https://awsacademy.instructure.com/). L'enllaç d'invitació del correu del centre obri Academy; Noé ha iniciat el Learner Lab i està veient els vídeos de la unitat.
- **Compte/laboratori anterior:** el projecte de l'any passat no s'ha localitzat en EC2, S3 o RDS en les regions consultades. No s'ha confirmat si el Learner Lab actual és el mateix o s'ha reiniciat; els imports de 0 en el gràfic no ho demostren. Comparar l'ID del compte en privat amb captures antigues i consultar el professor si la regió anterior està restringida o el lab s'ha renovat. No guardar l'ID del compte en aquests apunts.
- **PEC4 (10/01/2027, 23:59):** lliurament a Aules en un PDF que incloga els enunciats, els passos i les captures.
  - **Bloc 1 — AWS (60%):** desplegar Nginx/PHP en Ubuntu/EC2 al port 8888, connectat a MySQL/RDS privat; crear una taula i mostrar-ne les dades des de PHP. També crear una instància Windows Server amb IIS, habilitar PHP, provar `daw.php` i configurar-lo com a document per defecte.
  - **Bloc 2 — Render (40%):** desplegar un projecte Laravel propi amb el nom de l'alumne a la pàgina principal, documentant els passos i el funcionament.
- Les pràctiques de la unitat són guies de preparació; la PEC4 és una entrega separada i remet explícitament a la pràctica 13 per al desplegament a Render.

## ☁️ 6. Sessió del 10/12/2026 — pràctiques guiades d'AWS

- **Guia personalitzada U4:** [GUIA_PERSONALIZADA_U4.md](../../DaW/U4/GUIA_PERSONALIZADA_U4.md). Recull els conceptes i les ordres rellevants, el troubleshooting de la sessió i el contrast amb Nubol de 2n DAM.
- **Entorn d'aquesta pràctica:** EC2 Ubuntu i PowerShell natiu; no aplicar-hi directament les ordres Bash d'Amazon Linux (`ec2-user`, `dnf`, `chmod`, `eval $(ssh-agent)`). En PowerShell s'han documentat ACL amb `icacls` i l'ús del servei `ssh-agent`.
- **Resolucions documentades:** instal·lació PHP/Composer (`composer`, no `composerx`), configuració no interactiva de MySQL, error 1130 per la diferència entre la VPC prevista al guió (`10.0.0.0/16`) i la VPC per defecte usada (`172.31.0.0/16`), i accés EC2 → RDS.
- **RDS a AWS Academy:** la combinació verificada és MySQL Community, single-AZ, micro, `gp2` de 20 GiB i monitorització avançada desactivada; connexió amb `-u admin`. No s'han guardat a la guia endpoints, IP ni identificadors reals.
- **Contrast amb Nubol:** revisades les PAC2–PAC6; reutilitzar els conceptes de bastió, VPC, S3, RDS/DynamoDB i alta disponibilitat, però validar AMI, usuari, CIDR i permisos de cada pràctica. No copiar claus al servidor ni repetir `mkfs` sobre volums amb dades.
- **PEC4 continua pendent com a lliurament separat:** inclou Nginx/PHP amb RDS privat, una prova independent amb Windows Server/IIS i PHP, i el desplegament Laravel a Render. IIS no s'ha practicat en aquesta sessió. Venciment: **10/01/2027 23:59**.
- **Següent pas:** continuar les pràctiques/PEC4 des del punt actual, sense donar per completats els blocs d'IIS o Render.

## ☁️ 7. Sessió del 12/12/2026 — PEC4

- **Temari U4:** completat el contingut de Windows Server/IIS i Render; iniciada la resolució pràctica de la PEC4.
- **Bloc 1 — AWS Linux:** completat funcionalment i comprovat amb EC2 Ubuntu, Nginx/PHP-FPM al port 8888 i MySQL RDS; la web consulta i mostra les dades.
- **Evidències Bloc 1:** captures revisades i primera part de [`PEC4_U4_NoeConde.md`](../../DaW/U4/PEC4/PEC4_U4_NoeConde.md) preparada. Abans de lliurar, restringir SSH/22 a My IP i substituir les captures que mostren la contrasenya de RDS; canviar aquesta contrasenya si continua activa.
- **Bloc 2 — Windows Server/IIS:** aproximadament 90% complet. Instal·lats rols IIS/CGI, Visual C++ Redistributable x64 i PHP 8.3 NTS x64; creat el mapeig FastCGI i configurat `daw.php` com a document per defecte. Falta verificar `php.ini` i fer la captura final després de reprendre el Learner Lab.
- **Incidències anotades:** descàrregues de PHP/VC++ fetes amb Edge dins del servidor; per l'error 502, revisar `cgi.force_redirect = 0`, `fastcgi.impersonate = 1`, extensions de fitxer visibles i executar `iisreset`. En reprendre el lab, verificar la IP pública actual i limitar RDP/3389 a My IP.
- **Bloc 3 — Render:** pendent d'execució. Pla: fork de `laravel/laravel`, personalitzar `welcome.blade.php`, afegir Dockerfile amb `pdo_pgsql`, crear PostgreSQL i Web Service Docker a Frankfurt i documentar variables, migracions, estat Live i prova web.
- **Següent pas:** reprendre/verificar IIS després del reinici del lab; després executar el desplegament a Render. Data límit PEC4: **10/01/2027 23:59**.

## ☁️ 8. Sessió del 14/12/2026 — tancament PEC4

- **Sessió de matí:** 10:40–14:20 (**3 h 40 min**, sense pausa).
- **Bloc 1 — AWS Linux:** revisades les captures de EC2, RDS, Nginx/PHP i consulta de dades; incorporades al document.
- **Bloc 2 — Windows Server/IIS:** verificats PHP 8.6.0 NTS x64, FastCGI i les proves local i pública; documentació i captures integrades.
- **Bloc 3 — Render:** desplegada la demo Laravel adaptada des del projecte de DWES, sense BD; corregida la versió PHP del Dockerfile a 8.4, Auto-Deploy completat i portada pública verificada.
- **Documentació del matí:** revisat el contingut i preparat el document per a la revisió final.
- **Sessió de vesprada:** 19:36–21:16 (**aproximadament 1 h 40 min**). Maquetació final del Markdown, exportació del PDF i lliurament de la PEC4 a Aules el 14/12/2026.
- **Estat:** entregada; la data límit original era **10/01/2027 23:59**.
