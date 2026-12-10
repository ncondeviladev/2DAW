# Guía personalizada — U4: Despliegues en la nube

> Apuntes propios de trabajo, revisados el 10/12/2026. Complementan el [tema U4](<U4 - Despliegues en la nube. PasS vs IaaS.pdf>) y la [PEC4](<PEC4.pdf>); no sustituyen sus requisitos. Los valores entre `<...>` son marcadores que hay que sustituir.

## 1. Mapa rápido de conceptos

- **IaaS:** AWS ofrece infraestructura; en EC2 se administran el sistema operativo, el servidor web y la aplicación.
- **PaaS:** la plataforma administra más piezas del despliegue. En la PEC4, Render es el bloque PaaS.
- **EC2:** máquina virtual. Una instancia en subred pública puede recibir conexiones desde Internet si su ruta y su grupo de seguridad lo permiten.
- **VPC y subredes:** red privada virtual y sus segmentos. La VPC por defecto observada en esta sesión usa `172.31.0.0/16`; no asumir que coincide con los rangos de ejercicios anteriores.
- **Security Group (SG):** cortafuegos con estado asociado a la instancia o servicio. Permitir solo los puertos y orígenes necesarios; para MySQL, preferir como origen el SG de la aplicación o una IP privada `/32`.
- **Bastión:** EC2 pública controlada desde la que se accede a otra instancia privada por su IP privada. No es necesario copiar la clave privada al bastión.
- **RDS:** base de datos administrada. No necesita una regla SSH; el acceso de la aplicación se controla con red, SG y credenciales MySQL.
- **EBS:** disco persistente asociado a una zona de disponibilidad. Un snapshot permite conservar y recrear el volumen.
- **S3:** almacenamiento de objetos; puede alojar una web estática si el ejercicio configura el acceso público requerido.
- **DynamoDB:** base de datos NoSQL clave-valor/documental; el diseño de la clave de partición determina las consultas eficientes.

## 2. Preparar el entorno: Windows, Ubuntu y claves SSH

### Diferencias de terminal y sistema operativo

El guion `4.1. SSH intern EC2-EC2` está escrito para Bash y Amazon Linux. Los comandos no son intercambiables:

| Entorno | Usuario habitual | Gestor de paquetes | Permisos de clave |
| --- | --- | --- | --- |
| Ubuntu en EC2 | `ubuntu` | `apt` | `chmod 400` en Linux/WSL |
| Amazon Linux en EC2 | `ec2-user` | `dnf` o `yum` | `chmod 400` en Linux/WSL |
| Windows PowerShell | depende de la AMI remota | comandos de PowerShell localmente | ACL de NTFS con `icacls` |

Comprueba siempre qué AMI se lanzó antes de elegir el usuario. En la práctica actual se usan instancias Ubuntu; `ec2-user` corresponde a Amazon Linux.

Guarda los ficheros `.pem`/`.ppk` fuera del repositorio y, si es posible, fuera de carpetas sincronizadas. No los incluyas en capturas, entregas ni commits. Las claves locales están cubiertas por `.gitignore`.

### Permisos NTFS de `.pem` en PowerShell

Si OpenSSH muestra `WARNING: UNPROTECTED PRIVATE KEY FILE` o `bad permissions`, limita el acceso a la clave:

```powershell
icacls .\labsuser.pem /inheritance:r
icacls .\labsuser.pem /grant:r "$($env:USERNAME):(R)"
```

En Windows, `chmod 400` y `eval $(ssh-agent)` son sintaxis de Bash, no de PowerShell. Git Bash puede servir como alternativa, pero si OpenSSH sigue rechazando la clave, corrige las ACL de NTFS o usa una clave en el sistema de archivos Linux de WSL.

### Agente SSH de Windows y salto por bastión

Repite esta configuración en el portátil cuando prepares allí el entorno. En Windows, `ssh-agent` es un servicio:

1. Abre PowerShell **como administrador**:

   ```powershell
   Set-Service -Name ssh-agent -StartupType Automatic
   Start-Service ssh-agent
   ```

2. En PowerShell normal, desde la carpeta que contiene la clave:

   ```powershell
   ssh-add .\labsuser.pem
   ssh-add -l
   ```

   Si `ssh-add -l` no muestra una identidad, vuelve a cargar la clave y revisa que el servicio esté iniciado.

3. Conéctate al bastión público de confianza y reenvía el agente:

   ```powershell
   ssh -A ubuntu@<IP_PUBLICA_BASTION>
   ```

4. Desde el bastión, conecta a la instancia privada:

   ```bash
   ssh ubuntu@<IP_PRIVADA_DESTINO>
   ```

El reenvío del agente no copia el fichero `.pem` al bastión. Úsalo solo con equipos de confianza y mientras dure la sesión: un servidor comprometido al que se reenvía el agente podría intentar utilizarlo.

### Diagnóstico rápido de SSH

- `Identity file ... not accessible`: ruta/nombre incorrecto o la clave no está en la carpeta actual; no indica bloqueo de IP.
- `Permission denied (publickey)`: se alcanzó el servidor, pero no coincide la clave, el usuario o el par de claves de la instancia.
- Tiempo de espera agotado: comprobar IP pública actual, estado de EC2, ruta y entrada TCP/22 del SG desde la IP propia.
- Aceptar el aviso de huella añade el host a `known_hosts`; no soluciona una clave o usuario incorrectos.

## 3. EC2: comandos de instalación y servicios

Para comprobar un servicio sin quedarse dentro del paginador:

```bash
sudo systemctl status mysql --no-pager
sudo systemctl is-active mysql
```

`systemctl status` sin `--no-pager` puede abrir `less`; dentro de un bloque pegado parece que la terminal se ha quedado congelada. Los comandos interactivos como `sudo mysql` y editores como `sudo nano` tampoco son adecuados para pegar un bloque automatizado.

Para instalar los paquetes PHP usados en la sesión, sin el error tipográfico `composerx`:

```bash
sudo apt update && sudo apt install -y php libapache2-mod-php php-mysql php-cli php-curl php-zip php-xml php-gd php-mbstring php-intl php-mongodb composer
```

- El paquete correcto es `composer`, no `composerx`.
- `php-mysql` proporciona los controladores MySQL de PHP (mysqli/PDO); no hace falta buscar `php-mysqli` como paquete aparte.
- `libapache2-mod-php` es para Apache. Si se usa Nginx, configurar PHP-FPM en lugar de instalar el módulo de Apache.
- Si `apt` informa de un paquete no disponible, revisar el nombre y la versión de Ubuntu antes de encadenar más comandos.

## 4. MySQL en EC2 y conexiones entre instancias

### Configurar MySQL de forma no interactiva

`sudo mysql -e "..."` ejecuta SQL sin abrir el prompt interactivo. Sustituye la contraseña de ejemplo antes de ejecutar:

```bash
sudo mysql -e "CREATE DATABASE appdb; CREATE USER 'appuser'@'172.31.%' IDENTIFIED BY 'PON_UNA_CONTRASENA_SEGURA'; GRANT ALL PRIVILEGES ON appdb.* TO 'appuser'@'172.31.%'; FLUSH PRIVILEGES;"
```

MySQL identifica una cuenta por el par `'usuario'@'origen'`. El patrón `'appuser'@'10.0.%'` del guion presupone una VPC propia `10.0.0.0/16`; en la VPC por defecto usada hoy el origen era `172.31.x.x`. Esa discrepancia causa `ERROR 1130: Host ... is not allowed to connect` antes de que MySQL compruebe la contraseña. Ajusta el origen a la red real; en producción, limita el origen y los privilegios tanto como sea posible.

Para que MySQL escuche por la interfaz de red de la instancia:

```bash
sudo sed -i 's/^bind-address\s*=.*/bind-address = 0.0.0.0/' /etc/mysql/mysql.conf.d/mysqld.cnf
sudo systemctl restart mysql
```

`0.0.0.0` hace que MySQL escuche en todas las interfaces; **no** significa que haya que abrir el puerto al público. Limita la entrada TCP/3306 del SG al servidor web/SG de la aplicación y usa una cuenta MySQL restringida. Comprueba el servicio y el SG si continúa sin conectar.

### Separar los controles de acceso

Para EC2 → EC2 (o EC2 → RDS) deben coincidir ambos controles:

1. La red debe permitir el tráfico hacia la IP/endpoint y el puerto.
2. El SG de la base de datos debe aceptar TCP/3306 desde el SG de la aplicación o desde su IP privada autorizada.
3. MySQL debe permitir el par correcto `'usuario'@'origen'`.
4. La aplicación debe usar el usuario y la contraseña de base de datos correctos.

Una conexión rechazada por MySQL con `ERROR 1130` normalmente apunta al origen autorizado en MySQL; un timeout suele apuntar a red/SG/servicio. No abras MySQL ni SSH a `0.0.0.0/0` para “probar”.

## 5. Amazon RDS en AWS Academy

### Configuración que funcionó en el laboratorio

Las políticas `voclabs`/`Pvoclabs2` rechazan algunas opciones que parecen válidas en los asistentes genéricos. La combinación verificada en esta sesión fue:

1. **Creación estándar / configuración completa**, no creación sencilla.
2. Motor **MySQL Community**, no Aurora.
3. Plantilla **Free tier/Sandbox**, para una instancia de una sola AZ.
4. Clase `db.t4g.micro` o `db.t3.micro`.
5. Almacenamiento `gp2`, **20 GiB**, con escalado automático desactivado.
6. Credenciales autoadministradas; usuario maestro `admin`.
7. Desactivar **Performance Insights** y **Enhanced monitoring**.

Aurora, clases mayores, Multi-AZ, almacenamiento `gp3`/`io1` o superior a 20 GiB pueden fallar por denegaciones explícitas. El monitoreo mejorado también puede fallar al intentar crear un rol IAM que el laboratorio no permite. Estos límites son del laboratorio, no una recomendación general para producción.

Si se olvida la contraseña maestra, no se puede recuperar en texto claro: se restablece desde **Modificar → nueva contraseña maestra**, aplicando el cambio según las opciones de la consola.

### Grupo de seguridad y conexión

- Asocia a RDS un SG dedicado; permite TCP/3306 solo desde el SG de la EC2 web o, si el ejercicio lo exige, desde su IP privada `/32`.
- No añadas una regla SSH/22 a RDS. Evita la accesibilidad pública si la PEC no la pide.
- Un asistente de conexión puede crear SG para EC2 y RDS; verifica qué reglas ha generado y conserva solo las necesarias.

Comando del cliente MySQL, sustituyendo el endpoint:

```bash
mysql -h <ENDPOINT_RDS> -P 3306 -u admin -p
```

`-p` solicita la contraseña sin escribirla en la línea de comandos. Si se omite `-u`, el cliente usa por defecto el usuario del sistema (`ubuntu`); si `admin` queda como argumento posicional, puede interpretarse como nombre de base de datos. Esto explica el `ERROR 1045` con el usuario `ubuntu` visto en la sesión.

No se guardan en esta guía endpoints, IP públicas/privadas, IDs de cuenta o IDs de SG del laboratorio.

## 6. S3, Lambda, EBS y DynamoDB

### S3: objetos, web estática y ciclo de vida

- El nombre del bucket debe ser único globalmente y el bucket pertenece a una región.
- El acceso público está bloqueado por defecto. Para una práctica de web estática pública, habilita solo los permisos que exija el ejercicio y concede lectura de objetos (`s3:GetObject`); no concedas escritura pública.
- El endpoint de alojamiento web estático de S3 sirve HTTP. Para HTTPS/domino propio se requiere otro servicio, por ejemplo CloudFront.
- Las reglas de ciclo de vida pueden mover objetos de S3 Standard a Standard-IA tras el plazo indicado en el ejercicio. Considera los períodos mínimos y costes antes de aplicarlo a datos reales.

### Lambda activada por S3

Una notificación de evento (por ejemplo, creación de objeto) puede invocar una función Lambda. Comprueba el prefijo/sufijo del evento para evitar invocaciones no deseadas y que S3 tenga permiso para invocar la función. Revisa los errores en CloudWatch Logs; elimina recursos de prueba al acabar.

### EBS y snapshots

Un volumen EBS debe estar en la misma zona de disponibilidad que la instancia para adjuntarlo. Antes de formatear, identifica el dispositivo:

```bash
lsblk
```

En un volumen **nuevo y vacío**, y solo después de comprobar el dispositivo correcto:

```bash
sudo mkfs -t xfs /dev/<DISPOSITIVO_NUEVO>
sudo mkdir -p /data
sudo mount /dev/<DISPOSITIVO_NUEVO> /data
df -h
```

`mkfs` destruye los datos existentes. Nunca lo ejecutes sobre un volumen que contenga información ni como parte de un script que se vuelva a ejecutar. Un snapshot conserva el estado del volumen y permite crear otro volumen; montar el volumen al arrancar es un paso distinto que, si se necesita, se configura con su UUID en `/etc/fstab`.

### DynamoDB

- La **partition key** es obligatoria; la **sort key** es opcional. Se eligen según las consultas que necesita la aplicación.
- `Query` usa una clave de partición y puede acotar/ordenar por sort key; `Scan` recorre la tabla y puede ser costoso.
- PartiQL ofrece una sintaxis parecida a SQL, pero no equivale a una base de datos relacional: no hay joins generales ni agrupaciones relacionales.

## 7. Troubleshooting de la sesión

| Síntoma | Causa probable | Comprobación o solución |
| --- | --- | --- |
| `Identity file ... not accessible` | Ruta/nombre de `.pem` incorrecto | Usa la ruta correcta; comprueba el directorio actual. |
| `UNPROTECTED PRIVATE KEY FILE` en PowerShell | ACL NTFS heredadas | Aplica `icacls` en la sección 2. |
| `Permission denied (publickey)` | Usuario, clave o key pair no coincide | Confirma la AMI (`ubuntu`/`ec2-user`) y el key pair de esa EC2. |
| `eval $(ssh-agent)` falla o hay `Access denied` | Sintaxis Bash o servicio Windows sin permisos | Configura el servicio desde PowerShell elevado y usa `ssh-add` desde una consola normal. |
| `systemctl status` parece congelado | Paginador `less` | Pulsa `q` o usa `--no-pager`/`is-active`. |
| `Unable to locate package composerx` | Errata en el nombre del paquete | Usa `composer`; revisa el resto de la lista de paquetes. |
| MySQL `ERROR 1130` | El origen no coincide con `'usuario'@'host'` | Compara el CIDR real de la VPC con el host MySQL y revisa SG/puerto. |
| RDS rechaza el rol de monitorización | AWS Academy no permite `iam:CreateRole` | Desactiva Enhanced monitoring y usa creación estándar. |
| RDS rechaza Aurora, Multi-AZ o el almacenamiento | Límite/denegación de `Pvoclabs2` | Usa MySQL Community, single-AZ, micro y `gp2` de 20 GiB. |
| `ERROR 1045` aparece como usuario `ubuntu` | Se omitió `-u admin` | Usa `mysql -h <ENDPOINT_RDS> -P 3306 -u admin -p`. |

## 8. Contraste con Nubol (2.º DAM)

Las prácticas de Nubol sirven para repasar los conceptos, pero mezclan ejemplos de distribuciones, VPC y herramientas distintas:

| Material anterior | Qué aporta | Qué adaptar en U4 |
| --- | --- | --- |
| [PAC2](../../../2DAM/Nubol/Exercicis/PAC2/PAC2.md) | EC2, acceso remoto y servidor web | Verifica AMI, usuario y método SSH antes de reutilizar comandos. |
| [PAC3](../../../2DAM/Nubol/Exercicis/PAC3/PAC3.md) | VPC, bastión y subredes privada/pública | No reutilices automáticamente su CIDR ni copies una clave privada al servidor. |
| [PAC4](../../../2DAM/Nubol/Exercicis/PAC4/PAC4.md) | EC2 y S3 | Distingue lectura pública de escritura; mantén bloqueado el acceso público salvo requisito expreso. |
| [PAC5](../../../2DAM/Nubol/Exercicis/PAC5/PAC5.md) | RDS, DynamoDB y S3 | Reaplica el diseño de claves y el acceso privado, con las restricciones del laboratorio actual. |
| [PAC6](../../../2DAM/Nubol/Exercicis/PAC6/PAC6.md) | Balanceador, disponibilidad y CloudWatch | Complementa la arquitectura; no implica que la PEC4 exija esos componentes. |

**Diferencias y cautelas:**

- Los materiales antiguos pueden usar Amazon Linux (`ec2-user`, `dnf`), Ubuntu (`ubuntu`, `apt`), PuTTY/`.ppk` o SSH de Linux. Confirma la imagen antes de copiar una orden.
- En Nubol aparecen VPC personalizadas como `10.0.0.0/16`; la VPC por defecto usada en esta sesión era `172.31.0.0/16`. De ahí la diferencia entre `'appuser'@'10.0.%'` y `'appuser'@'172.31.%'`.
- Algunos apuntes antiguos muestran SSH abierto a `0.0.0.0/0` o copian una clave al servidor privado. No repliques esos atajos: restringe SSH a tu IP y usa reenvío de agente hacia un bastión de confianza.
- En guiones de EBS, una orden `mkfs` repetida puede borrar datos. Formatea únicamente un volumen nuevo, identificado y vacío.
- Las configuraciones de S3 público de prácticas sirven para aprender el alojamiento estático; no deben trasladarse a datos privados ni ampliarse a escritura pública.

## 9. PEC4: alcance que queda separado

La PEC4 no es lo mismo que completar las prácticas guiadas. Su bloque AWS incluye Nginx/PHP en Ubuntu/EC2 en el puerto 8888, conexión con MySQL/RDS privado y una prueba de `daw.php`. También pide una instancia **Windows Server con IIS**, habilitar PHP, probar `daw.php` y configurarlo como documento predeterminado. El bloque de Render es un despliegue PaaS separado.

La parte de IIS no forma parte del flujo Linux/SSH de esta guía y queda pendiente de practicar siguiendo el enunciado. Vencimiento indicado en Aules: **10/01/2027, 23:59**.

## 10. Cierre del laboratorio

Antes de terminar, comprueba los recursos creados y elimina los que ya no se necesiten, conforme al laboratorio: instancias EC2, RDS, volúmenes/snapshots temporales, IP elásticas, balanceadores, buckets y objetos, funciones Lambda y tablas de prueba. Detener una instancia no elimina todos los recursos asociados ni garantiza por sí solo que no haya costes.
