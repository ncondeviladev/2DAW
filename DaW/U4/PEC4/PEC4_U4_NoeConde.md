<style>
@page {
  size: A4;
  margin: 12mm 14mm 14mm 14mm;
  @top-left {
    content: "PEC4_U4_NoeConde.md";
    font: 8pt Arial, Helvetica, sans-serif;
    color: #57606a;
  }
  @top-right {
    content: "2026-12-14";
    font: 8pt Arial, Helvetica, sans-serif;
    color: #57606a;
  }
  @bottom-center {
    content: counter(page) " / " counter(pages);
    font: 8pt Arial, Helvetica, sans-serif;
    color: #57606a;
  }
}

body {
  font-family: Arial, Helvetica, sans-serif;
  line-height: 1.4;
  color: #f5f5f5;
  max-width: 760px;
  margin: 0 auto;
}

img {
  max-width: 92%;
  height: auto;
  object-fit: contain;
  display: block;
  margin: 8px auto 12px auto;
  border: 1px solid #d0d7de;
  border-radius: 4px;
  page-break-inside: avoid;
  break-inside: avoid;
}

pre, blockquote {
  page-break-inside: avoid;
  break-inside: avoid;
}

h1, h2, h3, h4, h5 {
  page-break-after: avoid;
  break-after: avoid;
}

blockquote {
  background-color: #161b22;
  border-left: 4px solid #0969da;
  padding: 6px 12px;
  margin: 8px 0 12px 0;
  color: #c9d1d9;
}

.page-break {
  display: none !important;
}

@media print {
  body {
    color: #24292f;
    background: #ffffff;
    font-size: 9.5pt;
    line-height: 1.32;
    max-width: 660px;
    margin: 0 auto !important;
    padding: 0 !important;
  }
  h1, h2, h3 {
    text-align: center;
  }
  h1 {
    font-size: 18pt;
    margin: 12px 0 8px 0;
  }
  h2 {
    font-size: 15pt;
    margin: 10px 0 6px 0;
  }
  h3 {
    font-size: 13.5pt;
    margin: 10px 0 6px 0;
    color: #1e3a8a;
  }
  h4 {
    font-size: 12pt;
    margin: 9px 0 5px 0;
    color: #1f4e79;
    border-bottom: 1px solid #d0d7de;
    padding-bottom: 2px;
  }
  h5 {
    font-size: 10.5pt;
    margin: 7px 0 4px 0;
    color: #374151;
  }
  p {
    margin: 4px 0 5px 0;
    orphans: 2;
    widows: 2;
  }
  p:has(> img) {
    text-align: center;
  }
  /* Mantiene el texto explicativo pegado a la imagen de abajo sin crear huecos gigantes */
  p:has(+ p > img),
  p:has(+ img) {
    page-break-after: avoid;
    break-after: avoid;
  }
  img {
    max-width: 92%;
    max-height: 500px;
    margin: 6px auto 12px auto;
  }
  pre {
    font-size: 7.5pt;
    line-height: 1.15;
    white-space: pre-wrap;
    overflow-wrap: anywhere;
    margin: 4px 0 8px 0;
    padding: 6px;
    background-color: #f6f8fa;
    border: 1px solid #d0d7de;
  }
  blockquote {
    background-color: #f6f8fa;
    color: #333333;
    margin: 6px 0 10px 0;
  }
  hr {
    margin: 10px 0;
    border: none;
    border-top: 1px solid #d0d7de;
  }
}
</style>

# DAW — Unidad 4: PEC 4

**Alumno:** Noé Conde Vila  
**Curso:** 2.º DAW — IES Maria Enríquez  
**Asignatura:** Despliegue de Aplicaciones Web  
**Profesor:** Juanra Collado

---

## Enunciado general

**DAW – PEC4 Juanra Collado**  
**Unidad 4 – Práctica Evaluación Continua 4**

- Una vez finalizada, entrega la actividad en formato PDF en la tarea de Aules. Recuerda que los enunciados también deben aparecer en el PDF.
- En esta actividad se trabaja el RA4.

---

# Enunciado — Parte 1: AWS (Bloque 1 — 60%)

En este ejercicio vas a desplegar tu primera aplicación web completa sobre AWS, conectando un servidor web Nginx instalado en una instancia EC2 con una base de datos MySQL gestionada mediante RDS.

Trabajarás con dos recursos principales:

- Una instancia EC2 con sistema operativo Ubuntu Server, que actuará como servidor web y sobre la que instalarás Nginx y PHP.
- Una base de datos RDS MySQL, accesible únicamente desde la instancia web mediante su dirección privada.

El resultado final será una web servida por Nginx en el puerto 8888, capaz de conectarse al motor MySQL alojado en RDS para mostrar información almacenada en una tabla.

Para probar la infraestructura, te conectarás desde el EC2 del servidor a la base de datos via terminal y crearás una base de datos y una tabla con al menos una fila.

Por otra parte, alojarás un fichero PHP que se conecte a esta base de datos y haga una consulta para mostrar los datos de esta tabla y los muestre por pantalla.

**Entrega capturas de:**

- Consola de AWS mostrando la instancia EC2 y el RDS en ejecución.
- Captura de las reglas de los Security Groups utilizados para los dos recursos.
- Captura de la/s configuración/es modificada para que servir por el puerto 8888.
- Capturas conectándote desde el EC2 del servidor Web al MySQL y creando la base de datos, tabla y registro/s.
- Captura del script PHP utilizado para mostrar los datos de la base de datos en la web.
- Captura del navegador mostrando la web funcional en el puerto 8888.

<div class="page-break"></div>

### Respuesta — Parte 1: AWS — EC2, RDS y aplicación PHP

#### Objetivo

Servir una página PHP en TCP/8888 y mostrar datos consultados desde MySQL RDS.

#### 1. Recursos EC2 y RDS

Se crea UbuntuWeb con Ubuntu y la clave vockey; el grupo específico se asocia después. En los datos de usuario (User Data) se añade este bloque para instalar y configurar automáticamente los servicios necesarios:

```bash
#!/bin/bash
set -euo pipefail
export DEBIAN_FRONTEND=noninteractive

# 1. Actualizar e instalar el stack web (Nginx, PHP-FPM y utilidades)
apt-get update
apt-get install -y nginx curl php-fpm php-mysql php-cli php-curl php-zip php-xml php-gd php-mbstring php-intl default-mysql-client

# 2. Obtener la versión de PHP instalada y habilitar PHP-FPM
PHP_VERSION=$(php -r 'echo PHP_MAJOR_VERSION . "." . PHP_MINOR_VERSION;')
PHP_FPM_SERVICE="php${PHP_VERSION}-fpm"
systemctl enable --now "$PHP_FPM_SERVICE"

# 3. Configurar Nginx en el puerto 8888 con soporte para PHP-FPM
cat > /etc/nginx/sites-available/default <<EOF
server {
    listen 8888 default_server;
    listen [::]:8888 default_server;

    root /var/www/html;
    index index.php index.html index.htm;

    server_name _;

    location / {
        try_files \$uri \$uri/ =404;
    }

    location ~ \.php$ {
        include snippets/fastcgi-php.conf;
        fastcgi_pass unix:/run/php/php${PHP_VERSION}-fpm.sock;
    }
}
EOF

# 4. Validar sintaxis y reiniciar Nginx
nginx -t
systemctl enable --now nginx
systemctl reload nginx
```


Lanzamos la instancia UbuntuWeb y esperamos a que aparezca en estado Running en la consola de EC2.

![Instancia EC2 en ejecución](capturas/parte1/isntancias.png)

Se crea pec4-rds MySQL vinculada a la EC2 con el plan Free y, al estar disponible, obtenemos su endpoint desde los detalles.

![Instancia MySQL RDS](capturas/parte1/rds.png)

#### 2. Grupos de seguridad

##### Servidor web

El grupo de seguridad del servidor web permite SSH por TCP/22 y tráfico web por TCP/8888.

![Grupo de seguridad web](capturas/parte1/grupoweb.png)

##### Base de datos

RDS permite TCP/3306 únicamente desde la IP privada del servidor web y no tiene acceso público.

![Grupo de seguridad RDS](capturas/parte1/grupords.png)

#### 3. Nginx configurado en el puerto 8888

Comprobamos que la configuración inicial ha ido bien revisando que Nginx escucha en TCP/8888 y envía las peticiones PHP a PHP-FPM mediante su socket.

![Configuración de Nginx](capturas/parte1/sitesenabled.png)

#### 4. Conexión SSH y base de datos

Desde Windows se inicia ssh-agent, se ajustan los permisos de la PEM y se carga la clave. La conexión SSH usa -A para reenviar el agente y permitir el salto desde la EC2 bastión a instancias privadas.

![Conexión SSH a la instancia web](capturas/parte1/ssh.png)

##### Conexión desde EC2 a RDS MySQL

Desde la EC2 web nos conectamos al endpoint de RDS con el cliente MySQL, creamos la base appdb, el usuario de la aplicación, la tabla registros e insertamos dos filas de prueba.

![Creación de la base de datos y la tabla](capturas/parte1/createtablas.png)

Ejecutamos un SELECT * FROM registros para comprobar que las dos filas se han guardado correctamente en RDS.

![Consulta de los registros creados](capturas/parte1/tablas.png)

#### 5. Código PHP

El código se guarda en /var/www/html/index.php, dentro del directorio web de Nginx. El script se conecta a RDS, consulta los registros y los muestra por pantalla.

![Código PHP de conexión y consulta](capturas/parte1/index.png)

#### 6. Comprobación en el navegador

Accedemos desde el navegador a la IP pública por el puerto 8888 y verificamos que la aplicación PHP muestra los datos consultados desde RDS.

![Aplicación web funcionando](capturas/parte1/nav.png)

---

# Enunciado — Parte 2: Windows Server e IIS (Bloque 1 — 60%)

En prácticas anteriores, has desplegado un sitio web en Windows Server con IIS sirviendo la página estática que viene por defecto en IIS.

Sin embargo, muchas aplicaciones web modernas necesitan ejecutar código PHP, igual que hacías en los servidores Linux con Apache o Nginx.

- Crea una instancia de Windows Server e instala IIS.
  - Añade capturas de las reglas del SG.
- Investiga y documenta los pasos a realizar sobre IIS para que habilite el soporte PHP.
  - Añade un paso a paso con capturas.
- Para verificar el correcto funcionamiento, crea un fichero daw.php que contenga código PHP (da igual el qué) y verifica que funciona conectándote desde la máquina de tu PC.
  - Añade capturas del fichero PHP y del navegador accediendo a la web desplegada en un IIS.
- Por último, investiga como se modifica el fichero que IIS sirve por defecto y modifícalo para que el fichero por defecto que sirve al acceder al servidor sea daw.php.
  - Añade capturas de la configuración.

<div class="page-break"></div>

### Respuesta — Parte 2: Windows Server e IIS

#### 1. Instancia y reglas de seguridad

Se crea una EC2 con Windows Server y en el grupo de seguridad habilitamos los puertos RDP (3389) para escritorio remoto y acceso web por HTTP (80) y HTTPS (443).

![Security Group de Windows Server](capturas/parte2/sg.png)

En «Obtener la contraseña de Windows» cargamos la clave .pem y copiamos la contraseña descifrada. Después descargamos el archivo RDP y nos conectamos a la máquina.

![Acceso RDP a Windows Server](capturas/parte2/acceso.png)

#### 2. Instalación de IIS y CGI

Una vez dentro del Windows Server, desde Server Manager añadimos roles y características e instalamos Web Server (IIS).

![Selección del rol IIS](capturas/parte2/webserver.png)

Dentro de los servicios de rol de IIS marcamos explícitamente CGI, imprescindible para poder ejecutar PHP mediante FastCGI.

![Selección del servicio CGI](capturas/parte2/cgi.png)

Una vez completada la instalación abrimos la herramienta IIS Manager comprobando que el servicio está activo.

![IIS Manager](capturas/parte2/iis.png)

#### 3. PHP y configuración del sistema

Descargamos PHP 8.6.0 NTS x64 e instalamos primero el redistribuible de Visual C++ x64 necesario para ejecutarlo.

![Descarga de PHP y Visual C++](capturas/parte2/descarga.png)

Descomprimimos PHP en C:\php, renombramos el archivo de configuración a php.ini y ajustamos la directiva cgi.force_redirect = 0 para que IIS no bloquee las peticiones.

![Configuración de php.ini](capturas/parte2/phpini.png)

Puesto que esto lo ejecuta un usuario interno del sistema, debemos darle permisos de lectura y ejecución sobre la carpeta de PHP al grupo IIS_IUSRS para que pueda ejecutar el código PHP.

![Permisos de la carpeta PHP](capturas/parte2/permisos.png)

Abrimos una consola cmd y ejecutamos php-cgi.exe -v para comprobar que PHP está instalado correctamente y responde sin errores.

![Versión de PHP en CMD](capturas/parte2/phpversion.png)

#### 4. FastCGI y mapeo PHP en IIS

Volvemos a IIS Manager, entramos en Handler Mappings y en el lateral derecho pulsamos Add Module Mapping para mapear todo *.php al ejecutable php-cgi.exe mediante FastCgiModule.

![Mapeo PHP activo](capturas/parte2/phpenabled.png)

#### 5. Página de prueba y documento predeterminado

Editamos daw.php añadiendo un encabezado con mi nombre y la llamada a phpinfo() para verificar la ejecución.

![Código de daw.php](capturas/parte2/dawphp.png)

Vamos a la carpeta raíz del servidor web en C:\inetpub\wwwroot y creamos el archivo daw.php.

![daw.php en wwwroot](capturas/parte2/nota.png)

En IIS Manager entramos en Default Document y añadimos daw.php situándolo el primero de la lista para que sea el fichero que IIS sirva por defecto.

![Configuración de Default Document](capturas/parte2/indexconfig.png)

Abrimos la consola como Administrador y ejecutamos iisreset para reiniciar los servicios de IIS y aplicar toda la configuración.

![Reinicio de IIS](capturas/parte2/issreset.png)

#### 6. Verificación

Comprobamos primero que funciona desde el navegador del propio servidor accediendo a http://localhost/daw.php.

![Prueba local en Windows Server](capturas/parte2/webec2.png)

Finalmente verificamos el acceso desde nuestro PC usando la IP pública de Windows Server, cargando daw.php directamente por defecto.

![Prueba web desde el PC](capturas/parte2/webpc.png)

---

# Enunciado — Parte 3: Render (Bloque 2 — 40%)

Siguiendo el paso a paso de la práctica 13 que hay en la unidad, despliega un proyecto Laravel propio (puede ser cualquier de los que utilizas en la asignatura servidor) que incluya tu nombre en la página principal.

En el caso de no estar cursando la asignatura de servidor, podéis utilizar cualquier proyecto Laravel que encontréis por Github.

Añade capturas y explicaciones paso a paso de los puntos seguidos así como capturas su funcionamiento en el navegador.

<div class="page-break"></div>

### Respuesta — Parte 3: Despliegue en Render

Se reutilizó el proyecto Laravel de DWES, simplificado para mostrar el nombre del alumno sin base de datos. Como funcionaba con Docker Compose, se adaptó con un `Dockerfile` para desplegarlo en Render.

##### Creación y configuración del servicio

Se creó un Web Service conectado al repositorio ncondeviladev/etiquetesDaw, seleccionando la rama main, el entorno Docker y el plan gratuito de $0/month.

![Configuración del Web Service en Render](capturas/parte3/config1.png)

Se configuró la variable de entorno APP_KEY en formato Base64, necesaria para el cifrado y arranque de Laravel.

![Plan y variables de entorno](capturas/parte3/config2.png)

##### Corrección y despliegue automático

El primer despliegue falló porque Composer requería PHP 8.4. Se actualizó el Dockerfile a php:8.4-apache y, tras el git push, Render inició el Auto-Deploy automáticamente.

![Historial de despliegues en Render](capturas/parte3/phpv.png)

##### Verificación

Accedemos a la URL pública https://etiquetesdaw.onrender.com y comprobamos que muestra la portada de demostración con mi nombre.

![Aplicación Laravel desplegada en Render](capturas/parte3/web.png)
