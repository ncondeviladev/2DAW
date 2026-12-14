<style>
  body {
    font-family: Arial, Helvetica, sans-serif;
    line-height: 1.45;
    color: #24292f;
  }
  p {
    orphans: 3;
    widows: 3;
  }
  pre, pre code, img, blockquote {
    page-break-inside: avoid;
    break-inside: avoid;
  }
  img {
    max-width: 90%;
    max-height: 480px;
    object-fit: contain;
    display: block;
    margin: 8px auto 4px auto;
    border: 1px solid #d0d7de;
    border-radius: 4px;
  }
  small {
    display: block;
    text-align: center;
    color: #57606a;
    margin-bottom: 12px;
    font-size: 0.85em;
    page-break-before: avoid;
    break-before: avoid;
  }
  h1, h2, h3, h4 {
    page-break-after: avoid;
    break-after: avoid;
  }
  blockquote {
    background-color: #f6f8fa;
    border-left: 4px solid #0969da;
    padding: 6px 12px;
    margin: 8px 0 12px 0;
    color: #57606a;
  }
  .resp {
    color: #1e3a8a;
  }
  @media print {
    .resp {
      color: #1e3a8a !important;
      -webkit-print-color-adjust: exact;
      print-color-adjust: exact;
    }
    pre, img, small, blockquote, h1, h2, h3, h4 {
      page-break-inside: avoid;
      break-inside: avoid;
    }
  }
</style>

# DAW — Unidad 4: PEC 4

**Alumno:** Noé Conde Vila  
**Curso:** 2.º DAW — IES Maria Enríquez  
**Asignatura:** Despliegue de Aplicaciones Web  
**Profesor:** Juanra Collado

---

# Parte 1 — AWS: EC2, RDS y aplicación PHP

**Estado (12/12/2026):** despliegue funcional y verificado. Antes de entregar, corregir las capturas con credenciales visibles y restringir SSH/22 a My IP.

## Objetivo

EC2 Ubuntu con Nginx/PHP en el puerto 8888 conectada a MySQL RDS.

## 1. Recursos EC2 y RDS

EC2 en ejecución y RDS disponible.

![Instancia EC2 en ejecución](capturas/parte1/isntancias.png)
<small>Instancia UbuntuWeb en ejecución en la consola de EC2.</small>

![Instancia MySQL RDS](capturas/parte1/rds.png)
<small>Instancia pec4-rds disponible y motor MySQL Community en la consola de RDS.</small>

## 2. Grupos de seguridad

### Servidor web

El grupo web permite TCP/8888. **Pendiente:** limitar SSH/22 a My IP; ahora acepta cualquier IP (`0.0.0.0/0`).

![Grupo de seguridad web](capturas/parte1/grupoweb.png)
<small>Captura actual del grupo web. Pendiente de actualizar tras restringir la regla SSH a My IP.</small>

### Base de datos

RDS permite TCP/3306 desde el servidor web; no tiene acceso público.

![Grupo de seguridad RDS](capturas/parte1/grupords.png)
<small>Regla de entrada de RDS para MySQL limitada al servidor web.</small>

## 3. Nginx configurado en el puerto 8888

Nginx escucha en TCP/8888 y envía PHP a PHP-FPM.

![Configuración de Nginx](capturas/parte1/sitesenabled.png)
<small>Configuración del sitio por defecto: escucha en 8888 y utiliza el socket PHP-FPM.</small>

## 4. Conexión SSH y base de datos

Conexión a Ubuntu y, desde EC2, al cliente MySQL de RDS.

![Conexión SSH a la instancia web](capturas/parte1/ssh.png)
<small>Sesión SSH iniciada en Ubuntu.</small>

### Cargar la PEM en Windows y conectar mediante bastión

Iniciar `ssh-agent` desde PowerShell **como administrador**:

```powershell
Set-Service -Name ssh-agent -StartupType Automatic
Start-Service ssh-agent
```

En PowerShell normal, desde la carpeta de la clave:

```powershell
cd "F:\OneDrive - Conselleria d'Educació\2DAW\DaW"
icacls .\labsuser.pem /inheritance:r
icacls .\labsuser.pem /grant:r "$($env:USERNAME):(R)"
ssh-add .\labsuser.pem
ssh-add -l
```

Conexión directa a la EC2 web:

```bash
ssh ubuntu@<IP_PUBLICA_EC2_WEB>
```

Para usar un bastión y saltar a una EC2 privada, añadir `-A` al primer salto:

```bash
ssh -A ubuntu@<IP_PUBLICA_BASTION>
ssh ubuntu@<IP_PRIVADA_DESTINO>
```

RDS no admite SSH; a RDS se conecta con el cliente MySQL.

> **Capturas SQL pendientes de sustituir:** `createtablas.png` muestra una contraseña de base de datos en texto visible. No incluirla en la entrega. Cambiar esa contraseña en RDS, actualizar la configuración de PHP y volver a tomar la captura sin revelar credenciales.

![Consulta de los registros creados](capturas/parte1/tablas.png)
<small>Resultado de la consulta MySQL: aparecen los registros de la tabla.</small>

## 5. Código PHP

El PHP consulta la tabla de RDS.

> **Captura pendiente de sustituir:** `index.png` muestra el endpoint y la contraseña de conexión dentro del código. No incluir esa captura en la entrega hasta reemplazarla por una versión sin credenciales visibles. Si la contraseña mostrada sigue activa, cambiarla en RDS y actualizar el archivo de la aplicación.

## 6. Comprobación en el navegador

La página muestra los registros de RDS en el puerto 8888.

![Aplicación web funcionando](capturas/parte1/nav.png)
<small>Aplicación PHP accesible desde el navegador en el puerto 8888 y datos consultados desde RDS.</small>

## Revisión de evidencias del bloque

- ✅ EC2 en ejecución y RDS disponible.
- ⚠️ Grupo web: restringir SSH a My IP y volver a capturar.
- ✅ Grupo RDS: MySQL permitido desde la instancia web.
- ✅ Configuración de Nginx con puerto 8888 y PHP-FPM.
- ✅ Conexión SSH y resultados de la tabla visibles.
- ⚠️ Sustituir `createtablas.png` e `index.png`: contienen credenciales visibles. Rotar la contraseña antes de entregar.
- ✅ Navegación web y registros mostrados.

---

# Parte 2 — Windows Server e IIS

**Estado (14/12/2026):** IIS y PHP 8.6.0 NTS x64 instalados y verificados desde el servidor y desde el PC.

## 1. Instancia y reglas de seguridad

![Security Group de Windows Server](capturas/parte2/sg.png)
<small>Reglas de entrada para RDP, HTTP y HTTPS.</small>

## 2. Instalación de IIS y CGI

![Selección del rol IIS](capturas/parte2/webserver.png)
![Selección del servicio CGI](capturas/parte2/cgi.png)
![IIS Manager](capturas/parte2/iis.png)
<small>Instalación del rol Web Server (IIS), selección de CGI y apertura de IIS Manager.</small>

## 3. PHP y configuración del sistema

![Descarga de PHP y Visual C++](capturas/parte2/descarga.png)
<small>Paquete PHP NTS x64 y redistribuible de Visual C++.</small>

![Configuración de php.ini](capturas/parte2/phpini.png)
![Permisos de la carpeta PHP](capturas/parte2/permisos.png)
<small>Configuración de `php.ini` para IIS y permisos para `IIS_IUSRS`.</small>

![Versión de PHP en CMD](capturas/parte2/phpversion.png)
<small>Comprobación de PHP 8.6.0 NTS x64 con `php-cgi.exe -v`.</small>

## 4. FastCGI y mapeo PHP en IIS

Se asocia `*.php` con `php-cgi.exe` mediante `FastCgiModule`.

![Mapeo PHP activo](capturas/parte2/phpenabled.png)
<small>Mapeo PHP habilitado en IIS mediante `FastCgiModule`.</small>

## 5. Página de prueba y documento predeterminado

![Código de daw.php](capturas/parte2/dawphp.png)
![daw.php en wwwroot](capturas/parte2/nota.png)
![Configuración de Default Document](capturas/parte2/indexconfig.png)
<small>Creación de `C:\inetpub\wwwroot\daw.php` con `phpinfo()` y configuración como documento predeterminado.</small>

![Reinicio de IIS](capturas/parte2/issreset.png)
<small>Reinicio correcto de los servicios con `iisreset`.</small>

## 6. Verificación

![Prueba local en Windows Server](capturas/parte2/webec2.png)
<small>Prueba de `http://localhost/daw.php` desde la sesión RDP.</small>

![Prueba web desde el PC](capturas/parte2/webpc.png)
<small>Acceso a `daw.php` desde el PC mediante la IP pública de Windows Server.</small>

---

# Parte 3 — Despliegue en Render

**Estado:** planificado; todavía no ejecutado.

1. Hacer fork de `laravel/laravel` en GitHub.
2. Personalizar `resources/views/welcome.blade.php` con el nombre del alumno y el estado de conexión PDO.
3. Crear un Dockerfile con soporte `pdo_pgsql`, Apache apuntando a `/public` y migraciones de Laravel.
4. Crear PostgreSQL y un Web Service Docker en Render, región Frankfurt, plan Free.
5. Configurar las variables de aplicación/base de datos y capturar PostgreSQL disponible, logs de migración, servicio Live y web funcionando.
