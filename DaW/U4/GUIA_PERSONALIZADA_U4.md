# Guía Maestra — U4: Despliegues en la nube (AWS, IIS y PaaS)
*Apuntes operativos de trabajo para prácticas y examen (2.º DAW).*

> **Regla de oro:** Antes de ejecutar cualquier bloque, revisa la sección de **VARIABLES A EDITAR** en la cabecera de ese bloque. El resto del código está preparado para copiar y pegar directamente.

---

## 1. Mapa rápido de conceptos y arquitectura

* **IaaS (AWS EC2):** Administras el sistema operativo, parches, servidor web y runtime.
* **PaaS (Render):** La plataforma gestiona la infraestructura; tú entregas el código/Dockerfile y las variables de entorno.
* **VPC y Subredes:** Red privada virtual. La VPC por defecto de AWS Academy usa el rango **`172.31.0.0/16`** (no asumas `10.0.0.0/16` de prácticas antiguas).
* **Security Group (SG):** Cortafuegos con estado asociado a la instancia/servicio.
  * **EC2 Web:** Abre `TCP/22` solo desde **My IP** y el puerto web (`TCP/80` o `TCP/<PUERTO_WEB>`) desde `0.0.0.0/0` (o tu IP).
  * **RDS / EC2 BD:** Abre `TCP/3306` (MySQL) o `TCP/27017` (MongoDB) teniendo como **Origen el Security Group de la instancia Web**, nunca `0.0.0.0/0` y nunca puerto `22` en RDS.
* **Bastión:** EC2 pública puente para saltar a instancias privadas usando reenvío de agente (`ssh -A`), sin copiar nunca el archivo `.pem` al servidor.
* **EBS:** Disco persistente ligado a una Zona de Disponibilidad (AZ). Un *snapshot* permite clonar o restaurar volúmenes.
* **S3 / Lambda / DynamoDB:** S3 aloja objetos y webs estáticas (`s3:GetObject` público, escritura siempre privada); Lambda ejecuta código ante eventos (ej. subida a S3); DynamoDB es NoSQL clave-valor (`Partition Key` obligatoria + `Sort Key` opcional).

---

## 2. Entorno local (Windows), claves SSH y conexión

| Entorno remoto (AMI) | Usuario SSH | Gestor de paquetes | Permisos clave local |
| :--- | :--- | :--- | :--- |
| **Ubuntu Server** | `ubuntu` | `apt` / `apt-get` | ACL NTFS (`icacls`) en Windows / `chmod 400` en WSL |
| **Amazon Linux** | `ec2-user` | `dnf` / `yum` | ACL NTFS (`icacls`) en Windows / `chmod 400` en WSL |
| **Windows Server** | `Administrator` | GUI / PowerShell | Descifrar clave en consola EC2 y entrar por **RDP (3389)** |

### Gestión de claves `.pem` en Windows (PowerShell)
Guarda siempre `labsuser.pem` en una carpeta local fuera de OneDrive/repositorios (ej. `C:\claves\labsuser.pem`).

* **Restringir permisos (si OpenSSH da `UNPROTECTED PRIVATE KEY FILE`):**
  ```powershell
  icacls "C:\claves\labsuser.pem" /inheritance:r
  icacls "C:\claves\labsuser.pem" /grant:r "$($env:USERNAME):(R)"
  ```
* **Desbloquear y borrar un `.pem` antiguo tras reiniciar el laboratorio (PowerShell Admin):**
  ```powershell
  takeown /f "C:\claves\labsuser.pem"
  icacls "C:\claves\labsuser.pem" /reset
  Remove-Item -Path "C:\claves\labsuser.pem" -Force
  ```
* **Conexión directa por SSH:**
  ```powershell
  ssh -i "C:\claves\labsuser.pem" ubuntu@<IP_PUBLICA_EC2>
  ```
* **Salto por Bastión sin copiar la clave privada (PowerShell Admin una vez + Normal):**
  ```powershell
  # 1. En PowerShell Administrador (activa el servicio):
  Set-Service -Name ssh-agent -StartupType Automatic
  Start-Service ssh-agent

  # 2. En PowerShell normal (carga clave y salta):
  ssh-add "C:\claves\labsuser.pem"
  ssh -A ubuntu@<IP_PUBLICA_BASTION>
  # Una vez dentro del bastión:
  ssh ubuntu@<IP_PRIVADA_DESTINO>
  ```

---

## 3. Comandos sueltos de diagnóstico y gestión (SSH Ubuntu)

Usa estos comandos rápidos cuando ya estés conectado a la instancia por SSH:

* **Comprobar si el User Data terminó:** `sudo cloud-init status` (debe poner `status: done`; si falló, ver log con `sudo tail -n 80 /var/log/cloud-init-output.log`).
* **Ver qué puertos están escuchando:** `sudo ss -lntp`
* **Probar servidor web en local:** `curl -i http://127.0.0.1:<PUERTO_WEB>/`
* **Estado de servicios (sin bloquear terminal):** `sudo systemctl status nginx --no-pager` (o `apache2`, `mysql`, `mongod`, `php8.3-fpm`).
* **Validar sintaxis antes de recargar:** `sudo nginx -t` (Nginx) o `sudo php -l /var/www/html/archivo.php` (PHP).
* **Logs de error en tiempo real:** `sudo tail -n 30 /var/log/nginx/error.log` (o `/var/log/apache2/error.log`).
* **Permisos seguros para ficheros web:**
  ```bash
  sudo chown root:www-data /var/www/html/<ARCHIVO>.php
  sudo chmod 640 /var/www/html/<ARCHIVO>.php
  ```

---

## 4. Amazon RDS en AWS Academy (Reglas de supervivencia)

Las políticas del laboratorio (`voclabs`) bloquean opciones avanzadas. Usa esta configuración exacta al crear el RDS:
1. **Método de creación:** Creación estándar (*Standard create*) $\rightarrow$ Motor **MySQL**.
2. **Plantilla:** **Capa gratuita** (*Free tier*) o *Sandbox* (Single-AZ).
3. **Configuración:** Usuario maestro `admin`, contraseña autoadministrada.
4. **Clase de instancia:** `db.t3.micro` o `db.t4g.micro`.
5. **Almacenamiento:** `gp2` de **20 GiB**, desmarcar *Habilitar escalado automático de almacenamiento*.
6. **Conectividad:** Accesibilidad pública **No**; asociar un **Security Group dedicado** que acepte `TCP/3306` solo desde el **SG de la EC2 Web**.
7. **Monitorización:** **Desactivar** *Performance Insights* y *Enhanced monitoring* (si se dejan activos, AWS Academy rechaza crear la BD por permisos IAM).

---

## Anexo A — Módulos de User Data apilables para EC2 Ubuntu

Cuando lances una instancia EC2 Ubuntu, ve a **Detalles avanzados $\rightarrow$ Datos de usuario (User data)** y construye tu script pegando los bloques en orden según lo que pida el ejercicio:

* **Si necesitas Nginx + RDS:** Pega `Bloque 0` + `Bloque 1B` + `Bloque 2`.
* **Si necesitas Apache + MySQL en la misma EC2:** Pega `Bloque 0` + `Bloque 1A` + `Bloque 3A`.
* **Si necesitas una EC2 dedicada solo a MySQL Server:** Pega `Bloque 0` + `Bloque 3A`.
* **Si necesitas una EC2 dedicada solo a MongoDB (Ubuntu 22.04):** Pega `Bloque 0` + `Bloque 3B`.

*(Nota: Nunca pegues `1A` y `1B` juntos en la misma instancia porque Apache y Nginx compiten por el servidor web).*

---

### Bloque 0 — Cabecera obligatoria (Siempre va primero, una sola vez)
> **Variables a editar:** Ninguna.

```bash
#!/bin/bash
set -euo pipefail
export DEBIAN_FRONTEND=noninteractive
apt-get update
```

---

### Bloque 1A — Servidor Web: Apache + PHP (Puerto configurable)
> **Variables a editar:** `PUERTO_WEB` (por defecto `80`). Recuerda abrir ese mismo puerto en el Security Group de la EC2.

```bash
# === EDITAR VARIABLE ===
PUERTO_WEB="80"
# =======================

apt-get install -y apache2 curl php libapache2-mod-php php-mysql php-cli php-curl php-zip php-xml php-gd php-mbstring php-intl php-mongodb composer

if [ "$PUERTO_WEB" != "80" ]; then
    sed -i "s/^Listen 80$/Listen ${PUERTO_WEB}/" /etc/apache2/ports.conf
    sed -i "s/<VirtualHost \*:80>/<VirtualHost *:${PUERTO_WEB}>/" /etc/apache2/sites-available/000-default.conf
fi

cat > /var/www/html/index.php <<'PHP'
<?php
echo '<h1>Apache + PHP operativos</h1>';
echo '<p>Version PHP: ' . htmlspecialchars(PHP_VERSION, ENT_QUOTES, 'UTF-8') . '</p>';
PHP

chown root:www-data /var/www/html/index.php
chmod 640 /var/www/html/index.php
systemctl enable --now apache2
systemctl restart apache2
```

---

### Bloque 1B — Servidor Web: Nginx + PHP-FPM (Puerto configurable)
> **Variables a editar:** `PUERTO_WEB` (ej. `80` o `8888`). Recuerda abrir ese mismo puerto en el Security Group de la EC2.

```bash
# === EDITAR VARIABLE ===
PUERTO_WEB="8888"
# =======================

apt-get install -y nginx curl php-fpm php-mysql php-cli php-curl php-zip php-xml php-gd php-mbstring php-intl php-mongodb composer

PHP_VERSION=$(php -r 'echo PHP_MAJOR_VERSION . "." . PHP_MINOR_VERSION;')
PHP_FPM_SERVICE="php${PHP_VERSION}-fpm"
systemctl enable --now "$PHP_FPM_SERVICE"

cat > /etc/nginx/sites-available/default <<EOF ${PUERTO_WEB} / /\.ht /var/www/html; EOF [::]:${PUERTO_WEB} \$uri \$uri/="404;" \.php$ _; all; cat default_server; deny fastcgi_pass include index index.htm; index.html index.php listen location root server server_name snippets/fastcgi-php.conf; try_files unix:/run/php/php${PHP_VERSION}-fpm.sock; { } ~> /var/www/html/index.php <<'PHP'
<?php
echo '<h1>Nginx + PHP-FPM operativos</h1>';
echo '<p>Version PHP: ' . htmlspecialchars(PHP_VERSION, ENT_QUOTES, 'UTF-8') . '</p>';
PHP

chown root:www-data /var/www/html/index.php
chmod 640 /var/www/html/index.php
nginx -t
systemctl enable --now nginx
systemctl reload nginx
```

---

### Bloque 2 — Cliente MySQL (Añadir si conectas a RDS o a otra EC2 con BD)
> **Variables a editar:** Ninguna.

```bash
apt-get install -y default-mysql-client
```

---

### Bloque 3A — Base de Datos local: MySQL Server remoto
> **Variables a editar:** `APP_HOST_PATTERN` (rango de red de la VPC, en AWS Academy es `172.31.%`), `DB_NAME` y `DB_USER`. La contraseña se genera sola y se guarda en `/root/db-creds.txt`.

```bash
# === EDITAR VARIABLES ===
APP_HOST_PATTERN="172.31.%"
DB_NAME="appdb"
DB_USER="appuser"
# ========================

apt-get install -y mysql-server openssl
DB_PASSWORD=$(openssl rand -hex 16)

cat > /etc/mysql/mysql.conf.d/99-remote.cnf <<'MYSQL'
[mysqld]
bind-address = 0.0.0.0
MYSQL

systemctl enable --now mysql
systemctl restart mysql

mysql --protocol=socket <<SQL " "$DB_NAME" "$DB_PASSWORD" "$DB_USER" "DB_NAME="%s\nDB_USER=%s\nDB_PASSWORD=%s\n" '${DB_PASSWORD}'; '${DB_USER}'@'${APP_HOST_PATTERN}' '${DB_USER}'@'${APP_HOST_PATTERN}'; 077 ALL BY CREATE DATABASE EXISTS FLUSH GRANT IDENTIFIED IF NOT ON PRIVILEGES PRIVILEGES; SQL TO USER \`${DB_NAME}\`.* \`${DB_NAME}\`; printf umask> /root/db-creds.txt
unset DB_PASSWORD
```
*(Para ver la contraseña generada una vez dentro por SSH: `sudo cat /root/db-creds.txt`)*.

---

### Bloque 3B — Base de Datos local: MongoDB 7.0 (Solo Ubuntu 22.04 Jammy)
> **Variables a editar:** Ninguna. Deja MongoDB escuchando en local; para conexiones remotas sigue el paso de seguridad de abajo.

```bash
. /etc/os-release
if [ "${VERSION_CODENAME:-}" != "jammy" ]; then
    echo "MongoDB 7.0 requiere Ubuntu 22.04 Jammy" >&2
    exit 1
fi

apt-get install -y gnupg curl
curl -fsSL [https://www.mongodb.org/static/pgp/server-7.0.asc](https://www.mongodb.org/static/pgp/server-7.0.asc) | gpg --dearmor --yes -o /usr/share/keyrings/mongodb-server-7.0.gpg
echo "deb [ arch=amd64,arm64 signed-by=/usr/share/keyrings/mongodb-server-7.0.gpg ] [https://repo.mongodb.org/apt/ubuntu](https://repo.mongodb.org/apt/ubuntu) jammy/mongodb-org/7.0 multiverse" > /etc/apt/sources.list.d/mongodb-org-7.0.list
apt-get update
apt-get install -y mongodb-org
systemctl enable --now mongod
```

---

## Anexo B — Plantillas genéricas de Base de Datos y PHP (Copiar y Pegar)

### B.1 Conectar a MySQL/RDS y crear BD, tabla y filas de prueba
Ejecuta en la terminal SSH de tu EC2 Web:
```bash
# Sustituye <HOST_BD> por el Endpoint de RDS o la IP privada de la EC2 MySQL, y <USUARIO_ADMIN> (ej. admin o root)
mysql -h <HOST_BD> -P 3306 -u <USUARIO_ADMIN> -p
```
Una vez dentro de `mysql>`, pega y adapta estas sentencias:
```sql
CREATE DATABASE IF NOT EXISTS appdb;
CREATE USER IF NOT EXISTS 'webapp'@'%' IDENTIFIED BY 'ClaveSegura_2026!';
GRANT SELECT, INSERT, UPDATE, DELETE ON appdb.* TO 'webapp'@'%';
FLUSH PRIVILEGES;

USE appdb;

CREATE TABLE IF NOT EXISTS registros (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(100) NOT NULL,
    detalle VARCHAR(150) NOT NULL
);

INSERT INTO registros (titulo, detalle) VALUES
('Noé Conde Vila', 'Despliegue DAW operativo'),
('Prueba de conexión', 'Datos leídos correctamente desde MySQL');

SELECT * FROM registros;
EXIT;
```

### B.2 Script PHP genérico de conexión a MySQL / RDS
> **Variables a editar:** Solo las 5 variables del bloque superior (`$dbHost`, `$dbPort`, `$dbName`, `$dbUser`, `$dbPass`) y la consulta SQL si cambias el nombre de la tabla.

Crea el archivo con `sudo nano /var/www/html/index.php` (o `daw.php`):

```php
<?php
// === CONFIGURACIÓN A EDITAR ===
$dbHost = '<ENDPOINT_RDS_O_IP_PRIVADA>';
$dbPort = 3306;
$dbName = 'appdb';
$dbUser = 'webapp';
$dbPass = 'ClaveSegura_2026!';
$tabla  = 'registros';
// ==============================

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $conn = new mysqli($dbHost, $dbUser, $dbPass, $dbName, $dbPort);
    $conn->set_charset('utf8mb4');
    $result = $conn->query("SELECT id, titulo, detalle FROM {$tabla} ORDER BY id");
} catch (mysqli_sql_exception $e) {
    error_log($e->getMessage());
    http_response_code(500);
    exit('Error interno: no se pudo conectar con la base de datos.');
}
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Consulta MySQL / RDS</title>
    <style>
        body { font-family: system-ui, sans-serif; margin: 40px; }
        table { border-collapse: collapse; width: 100%; max-width: 700px; }
        th, td { border: 1px solid #ccc; padding: 10px; text-align: left; }
        th { background: #1e293b; color: #fff; }
    </style>
</head>
<body>
    <h1>Registros obtenidos de la Base de Datos</h1>
    <table>
        <thead>
            <tr><th>ID</th><th>Título</th><th>Detalle</th></tr>
        </thead>
        <tbody>
        <?php while ($fila = $result->fetch_assoc()): ?>
            <tr>
                <td><?= (int) $fila['id'] ?></td>
                <td><?= htmlspecialchars($fila['titulo'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars($fila['detalle'], ENT_QUOTES, 'UTF-8') ?></td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
</body>
</html>
<?php $conn->close(); ?>
```

---

## Anexo C — Windows Server + IIS + PHP

1. **Security Group en AWS:** Abre `RDP (TCP/3389)` desde tu IP y `HTTP (TCP/80)` desde `0.0.0.0/0`.
2. **Conexión RDP:** En consola EC2 $\rightarrow$ *Conectar $\rightarrow$ Cliente RDP $\rightarrow$ Obtener contraseña* subiendo `labsuser.pem`. Entra con usuario `Administrator`. *(Nota: Al probar desde tu PC, escribe siempre `http://<IP_PUBLICA>` para evitar que el navegador fuerce `https://`)*.
3. **Instalar IIS y CGI + PHP en PowerShell (Administrador):**
   ```powershell
   # 1. Instalar IIS y el módulo CGI
   Install-WindowsFeature -Name Web-Server, Web-CGI -IncludeManagementTools

   # 2. Instalar Visual C++ Redistributable y PHP 8.3 NTS x64
   New-Item -Path "C:\PHP" -ItemType Directory -Force
   Invoke-WebRequest -Uri "[https://aka.ms/vs/17/release/vc_redist.x64.exe](https://aka.ms/vs/17/release/vc_redist.x64.exe)" -OutFile "$env:TEMP\vc_redist.x64.exe"
   Start-Process -FilePath "$env:TEMP\vc_redist.x64.exe" -ArgumentList "/install /quiet /norestart" -Wait

   Invoke-WebRequest -Uri "[https://windows.php.net/downloads/releases/latest/php-8.3-nts-Win32-vs16-x64-latest.zip](https://windows.php.net/downloads/releases/latest/php-8.3-nts-Win32-vs16-x64-latest.zip)" -OutFile "$env:TEMP\php.zip"
   Expand-Archive -Path "$env:TEMP\php.zip" -DestinationPath "C:\PHP" -Force
   Copy-Item "C:\PHP\php.ini-production" "C:\PHP\php.ini"

   # 3. Ajustar php.ini para IIS FastCGI
   (Get-Content "C:\PHP\php.ini") `
     -replace ';cgi.force_redirect = 1', 'cgi.force_redirect = 0' `
     -replace ';fastcgi.impersonate = 1', 'fastcgi.impersonate = 1' `
     -replace ';extension_dir = "ext"', 'extension_dir = "C:\PHP\ext"' |
     Set-Content "C:\PHP\php.ini"

   # 4. Registrar Handler Mapping en IIS
   Import-Module WebAdministration
   New-WebHandler -Name "PHP_via_FastCGI" -Path "*.php" -Verb "*" -Modules "FastCgiModule" -ScriptProcessor "C:\PHP\php-cgi.exe" -ResourceType File
   Add-WebConfigurationProperty -pspath 'MACHINE/WEBROOT/APPHOST' -filter "system.webServer/fastCgi" -name "." -value @{fullPath='C:\PHP\php-cgi.exe'}
   ```
4. **Crear página de prueba (`daw.php`):**
   ```powershell
   @'
   <?php
   echo "<h1>IIS + PHP funcionando en Windows Server</h1>";
   echo "<p>Alumno: Noé Conde Vila - PHP " . phpversion() . "</p>";
   ?>
   '@ | Set-Content -Path "C:\inetpub\wwwroot\daw.php" -Encoding UTF8
   ```
5. **Cambiar documento por defecto a `daw.php`:**
   * Abre **IIS Manager** (`inetmgr`) $\rightarrow$ despliega el servidor $\rightarrow$ **Sites $\rightarrow$ Default Web Site**.
   * Abre **Default Document** $\rightarrow$ en el panel derecho pulsa **Add...** $\rightarrow$ escribe `daw.php` $\rightarrow$ **OK** $\rightarrow$ usa **Move Up** para dejarlo el primero de la lista.
   * Ejecuta `iisreset` en PowerShell y accede a `http://<IP_PUBLICA>/` sin ruta adicional.

---

## Anexo D — Despliegue PaaS en Render con Laravel (Docker)

1. **Preparar el repositorio en GitHub:**
   * Asegúrate de que la vista principal (`resources/views/welcome.blade.php` o la ruta `/`) muestra tu nombre completo y no requiere conexión a BD si no vas a levantar una externa.
   * Añade un `Dockerfile` en la raíz del proyecto Laravel:
     ```dockerfile
     FROM php:8.3-apache

     RUN apt-get update && apt-get install -y \
         git unzip libzip-dev libpng-dev libonig-dev libxml2-dev \
         && docker-php-ext-install pdo_mysql mbstring zip exif pcntl bcmath gd \
         && a2enmod rewrite

     COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

     WORKDIR /var/www/html
     COPY . .

     RUN composer install --no-dev --optimize-autoloader \
         && chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache

     ENV APACHE_DOCUMENT_ROOT=/var/www/html/public
     RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf \
         && sed -ri -e 's!/var/www/!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/apache2.conf /etc/apache2/conf-available/*.conf

     EXPOSE 80
     ```
2. **Crear el servicio en Render:**
   * En el panel de Render: **New + $\rightarrow$ Web Service** $\rightarrow$ conecta tu repositorio de GitHub.
   * **Runtime:** `Docker` | **Instance Type:** `Free`.
   * **Environment Variables:** Añade las variables clave de tu `.env` local:
     * `APP_NAME` = `ProyectoDAW`
     * `APP_ENV` = `production`
     * `APP_DEBUG` = `false`
     * `APP_KEY` = *(copia el valor `base64:...` generado con `php artisan key:generate --show`)*
     * `APP_URL` = *(la URL `.onrender.com` que te asigna Render)*
   * Pulsa **Deploy Web Service** y espera a que el estado pase a **Live**.

---

## 5. Checklist de limpieza al terminar la sesión
Antes de cerrar el laboratorio de AWS Academy, elimina los recursos para evitar consumo de presupuesto o bloqueos en futuras sesiones:
* [ ] Terminar instancias **EC2** (*Terminar instancia*, no solo detener).
* [ ] Eliminar bases de datos **RDS** (desmarcando *Crear instantánea final* y *Protección contra eliminación*).
* [ ] Borrar volúmenes **EBS** huérfanos, *Snapshots*, IPs elásticas o buckets **S3** de prueba.