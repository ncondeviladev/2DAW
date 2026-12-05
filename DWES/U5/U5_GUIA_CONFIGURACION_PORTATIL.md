# Guia per a configurar Laravel Sail en el portàtil

> **Basada en la configuració comprovada el 03/12/2026.**  
> Projecte: Laravel 13 `etiquetes` · Ubuntu/WSL2 · Docker Desktop · Laravel Sail.

## 1. Què es recrea en el segon ordinador

El projecte actual està a `~/projects/etiquetes` dins del disc local d'Ubuntu. **No està dins de OneDrive ni se sincronitza amb la carpeta `2DAW`**. La base de dades també és local al volum de Docker d'aquest ordinador.

En l'estat actual, l'aplicació encara és l'esquelet inicial de Laravel i la personalització pròpia principal és el servei phpMyAdmin. Per tant, en el portàtil es pot recrear el mateix entorn i tornar a afegir eixe servei. Les dades de MySQL no es traslladaran amb aquests passos.

> No copies credencials ni el fitxer `.env` entre equips. Cada instal·lació ha de tindre la seua configuració local.

## 2. Instal·lar WSL2 i Ubuntu

1. En PowerShell de Windows, instal·la Ubuntu si encara no està disponible:

   ```powershell
   wsl --install -d Ubuntu
   ```

2. Completa la configuració inicial d'Ubuntu i crea un usuari Linux.
3. Comprova que Ubuntu usa WSL2:

   ```powershell
   wsl --list --verbose
   ```

   La columna `VERSION` ha d'indicar `2`.

4. Instal·la i inicia Docker Desktop. En *Settings → Resources → WSL Integration*, activa la integració amb `Ubuntu`.
5. Des de la terminal d'Ubuntu comprova:

   ```bash
   docker --version
   docker ps
   ```

   Les dues ordres han de funcionar sense errors de connexió al daemon.

## 3. Crear el projecte Laravel dins d'Ubuntu

Des de la terminal Ubuntu (no des de PowerShell):

```bash
mkdir -p ~/projects
cd ~/projects
curl -s "https://laravel.build/etiquetes?with=mysql,mailpit" | bash
cd ~/projects/etiquetes
```

La primera descàrrega pot tardar i pot demanar la contrasenya de l'usuari Linux. El projecte queda a `/home/<usuari-linux>/projects/etiquetes`, no a `/mnt/c` ni a la carpeta `2DAW`.

### Crear l'àlies `sail` (una sola vegada)

```bash
echo "alias sail='sh \$([ -f sail ] && echo sail || echo vendor/bin/sail)'" >> ~/.bashrc
source ~/.bashrc
```

`echo` escriu la definició de l'àlies al final de `~/.bashrc`; `\$` evita que Bash execute la substitució en guardar-la. Quan després s'escriu `sail`, l'àlies tria l'script `sail` de l'arrel si existeix o, altrament, `vendor/bin/sail`. Cal executar les ordres des de l'arrel del projecte. No repetisques la línia d'`echo` si l'àlies ja està guardat.

## 4. Afegir phpMyAdmin

Obri `compose.yaml` i afegeix aquest servei dins de `services:`, al mateix nivell que `laravel.test`, `mysql` i `mailpit`:

```yaml
    phpmyadmin:
        image: "phpmyadmin:5"
        ports:
            - "8080:80"
        environment:
            PMA_HOST: mysql
        depends_on:
            - mysql
        networks:
            - sail
```

`PMA_HOST: mysql` apunta al nom del servei MySQL dins de la xarxa Docker `sail`. El port del portàtil `8080` es redirigeix al port web `80` del contenidor.

Abans d'arrancar, comprova que els ports `80`, `3306` i `8080` no estiguen ocupats per altres contenidors o servidors.

## 5. Ajustos de l'aplicació i Vite

En `.env`, el nom de l'aplicació està configurat com:

```ini
APP_NAME="Etiquetes"
```

No compartisques el fitxer `.env`: conté també claus i credencials locals.

Perquè el navegador i Vite es comuniquen correctament des de WSL2, comprova que `vite.config.js` incloga dins de `defineConfig` aquesta configuració, sense esborrar els plugins o ajustos que ja hi haja:

```js
server: {
    hmr: {
        host: 'localhost',
    },
},
```

## 6. Arrancar i preparar la base de dades

Des de `~/projects/etiquetes`:

```bash
sail up -d
sail artisan migrate
```

- `sail up -d` arranca els quatre serveis en segon pla.
- El projecte nou ja conté fitxers de migració, però MySQL necessita que Laravel els aplique. `sail artisan migrate` crea les taules inicials i registra les migracions executades.
- Per comprovar-les més endavant, usa `sail artisan migrate:status`.
- `sail down` atura i elimina els contenidors, però conserva el volum de MySQL. **No uses `sail down -v`** si vols conservar les dades.

## 7. Connectar VS Code al projecte WSL

1. En PowerShell de Windows, instal·la l'extensió oficial WSL:

   ```powershell
   code --install-extension ms-vscode-remote.remote-wsl
   ```

2. Des de la terminal Ubuntu:

   ```bash
   cd ~/projects/etiquetes
   code --add --reuse-window .
   ```

   La primera vegada pot instal·lar VS Code Server dins d'Ubuntu. Comprova que l'arrel `etiquetes` es pot expandir i que pots obrir `compose.yaml`.

3. Per a afegir-la a un workspace multi-root de Windows, usa una arrel remota de VS Code (`vscode-remote://wsl+ubuntu/home/<usuari-linux>/projects/etiquetes`), no una ruta UNC interpretada com una carpeta local de Windows.

### Problemes d'IDE observats en aquest ordinador

- La ruta `\\wsl.localhost\Ubuntu\...` pot ser interpretada com a directori UNC de Windows; alguns processos llançats per `CMD.EXE` no poden usar-la com a directori actual.
- Afegir `security.allowedUNCHosts` no va resoldre per si sol la connexió.
- El missatge de Laravel LSP `Initialize request root URI must be a Laravel project` és un error de la integració de l'IDE. Si els fitxers es poden obrir i Sail funciona, no indica que Laravel o Docker estiguen mal configurats.

## 8. Rutina de treball i comprovacions

Cada sessió:

1. Obri Ubuntu (`wsl`) i ves a l'arrel real del projecte:

   ```bash
   cd ~/projects/etiquetes
   ```

   Si `wsl` t'ha deixat en `/mnt/...`, és el directori de Windows heretat per la terminal: no és un error, però canvia a la ruta anterior abans d'usar Sail.

2. Arranca Sail:

   ```bash
   sail up -d
   ```

3. En una altra terminal Ubuntu, arranca Vite i deixa-la oberta:

   ```bash
   cd ~/projects/etiquetes
   sail npm run dev
   ```

   Si Vite avisa que ja hi ha un altre procés, comprova les altres terminals: probablement ja està actiu. No uses `--bypass-lock` ni arranques una segona instància sense comprovar-ho. L'avís opcional sobre el paquet `fontaine` no impedeix que Vite funcione si indica `ready`.

4. Comprova els serveis i les rutes:

   ```bash
   docker ps
   sail artisan route:list
   ```

   Han d'aparéixer `laravel.test`, `mysql`, `mailpit` i `phpmyadmin`. Al projecte inicial, `route:list` mostra quatre rutes.

5. Comprova al navegador:
   - Aplicació Laravel: <http://localhost>
   - Mailpit: <http://localhost:8025>
   - phpMyAdmin: <http://localhost:8080>

Per a entrar a phpMyAdmin, consulta els valors locals `DB_USERNAME` i `DB_PASSWORD` del `.env`; no els guardes en aquesta guia ni en captures.
