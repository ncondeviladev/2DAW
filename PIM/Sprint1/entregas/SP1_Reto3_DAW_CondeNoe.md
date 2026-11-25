<style>
  @page {
    size: A4 portrait;
    margin: 14mm 15mm 14mm 15mm;
  }
  @page :first {
    margin: 0 !important;
  }
  * {
    box-sizing: border-box;
  }
  html, body, .markdown-body {
    font-family: 'Segoe UI', 'Inter', Arial, Helvetica, sans-serif;
    line-height: 1.5;
    color: #0f172a;
    width: 100% !important;
    max-width: 100% !important;
    margin: 0 !important;
    padding: 0 !important;
    background-color: #ffffff;
    overflow-x: hidden;
  }
  .contenido-wrap {
    max-width: 850px;
    margin: 0 auto;
    padding: 18px 28px;
  }

  /* === PORTADA ESTILO PAPER-CUT PASTEL SEASPOT === */
  .portada-a4 {
    position: relative;
    width: 100%;
    height: 297mm;
    background-color: #ebf7fc;
    overflow: hidden;
    text-align: center !important;
    page-break-after: always;
    break-after: page;
    page-break-inside: avoid;
    break-inside: avoid;
  }
  .wave-top-sun {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 250px;
    z-index: 1;
    pointer-events: none;
  }
  .wave-bottom-sea {
    position: absolute;
    bottom: 0;
    left: 0;
    width: 100%;
    height: 300px;
    z-index: 1;
    pointer-events: none;
  }
  .portada-content {
    position: absolute;
    top: 140px;
    left: 0;
    right: 0;
    width: 80%;
    margin: 0 auto !important;
    z-index: 2;
    display: flex;
    flex-direction: column;
    align-items: center;
    text-align: center !important;
  }
  .portada-logo {
    width: 250px;
    height: 250px;
    margin: 0 auto 20px auto;
    display: flex;
    align-items: center;
    justify-content: center;
  }
  .portada-logo img {
    width: 100%;
    height: 100%;
    object-fit: contain;
    filter: drop-shadow(0 6px 14px rgba(15, 23, 42, 0.1));
  }
  .portada-titulo {
    font-size: 2.5em;
    font-weight: 800;
    color: #0f172a;
    letter-spacing: -0.02em;
    line-height: 1.18;
    margin: 0 auto !important;
    text-align: center !important;
    width: 100%;
  }
  .portada-titulo-doc {
    display: block;
    font-size: 0.72em;
    font-weight: 700;
    color: #1e293b;
    margin-top: 8px;
    letter-spacing: -0.01em;
    text-align: center !important;
  }
  .linea-fina {
    width: 75%;
    height: 1.5px;
    background-color: #0369a1;
    opacity: 0.45;
    margin: 18px auto !important;
  }
  .portada-subtitulo {
    font-size: 1.18em;
    font-weight: 500;
    font-style: italic;
    color: #0369a1;
    margin: 0 auto !important;
    line-height: 1.35;
    text-align: center !important;
    width: 100%;
  }
  .portada-meta-bottom {
    position: absolute;
    bottom: 245px;
    left: 0;
    right: 0;
    width: 82%;
    margin: 0 auto !important;
    z-index: 2;
    font-size: 0.92em;
    color: #334155;
    line-height: 1.65;
    text-align: center !important;
  }
  .portada-meta-bottom strong {
    color: #0f172a;
  }

  /* === PÁGINA 2: ÍNDICE === */
  .indice-pagina {
    page-break-after: always;
    break-after: page;
    padding-top: 4px;
  }
  .bloque-paso {
    page-break-inside: avoid;
    break-inside: avoid;
    margin-bottom: 14px;
  }
  .indice-box {
    background-color: #f0f9ff;
    border: 1px solid #bae6fd;
    border-left: 5px solid #0284c7;
    border-radius: 8px;
    padding: 16px 22px;
    margin-top: 8px;
  }
  .indice-box h2 {
    margin-top: 0;
    border-bottom: none;
    color: #0369a1;
    font-size: 1.3em;
  }
  .indice-lista {
    list-style: none;
    padding: 0;
    margin: 10px 0 0 0;
  }
  .indice-lista li {
    margin: 7px 0;
    font-size: 0.96em;
    border-bottom: 1px dashed #cbd5e1;
    padding-bottom: 4px;
  }
  .indice-lista a {
    color: #0f172a;
    text-decoration: none;
    font-weight: 600;
    display: block;
  }
  .indice-lista a:hover {
    color: #0284c7;
  }

  /* === CONTENIDO === */
  h2 {
    color: #0369a1;
    border-bottom: 2px solid #0284c7;
    padding-bottom: 5px;
    margin-top: 26px;
    font-size: 1.3em;
    page-break-after: avoid;
  }
  h3 {
    color: #0f172a;
    margin-top: 16px;
    font-size: 1.08em;
    page-break-after: avoid;
  }
  p, li {
    font-size: 0.94em;
    color: #1e293b;
  }
  table {
    width: 100%;
    border-collapse: collapse;
    margin: 14px 0;
    font-size: 0.87em;
    page-break-inside: avoid;
  }
  th, td {
    border: 1px solid #cbd5e1;
    padding: 8px 10px;
    text-align: left;
    vertical-align: top;
  }
  th {
    background-color: #e0f2fe;
    color: #0369a1;
    font-weight: 700;
  }
  tr:nth-child(even) {
    background-color: #f8fafc;
  }
  .captura-item {
    margin: 16px 0;
    text-align: center;
    page-break-inside: avoid;
  }
  .captura-item img {
    max-width: 98%;
    max-height: 580px;
    width: auto;
    border: 1px solid #cbd5e1;
    border-radius: 8px;
    box-shadow: 0 4px 10px rgba(15, 23, 42, 0.08);
  }
  .captura-pie {
    font-size: 0.84em;
    color: #475569;
    font-style: italic;
    margin-top: 6px;
  }
  code {
    font-family: 'Consolas', monospace;
    background-color: #f1f5f9;
    padding: 1px 5px;
    border-radius: 4px;
    font-size: 0.88em;
    color: #0369a1;
  }
  pre {
    background-color: #0f172a;
    color: #f8fafc;
    padding: 12px 14px;
    border-radius: 8px;
    font-size: 0.82em;
    overflow-x: auto;
    page-break-inside: avoid;
  }
  .destacado {
    background-color: #f0fdf4;
    border-left: 4px solid #10b981;
    padding: 12px 16px;
    border-radius: 0 8px 8px 0;
    margin: 12px 0;
    font-size: 0.92em;
  }
  a, .destacado a {
    color: #0369a1 !important;
    font-weight: 700;
    text-decoration: underline;
  }
  @media print {
    body { max-width: 100%; }
    .portada-a4 {
      height: 297mm;
      -webkit-print-color-adjust: exact !important;
      print-color-adjust: exact !important;
    }
    th, .indice-box, .destacado {
      -webkit-print-color-adjust: exact !important;
      print-color-adjust: exact !important;
    }
  }
</style>

<!-- ==================== PÁGINA 1: PORTADA ==================== -->
<div class="portada-a4">
  <!-- Forma orgánica superior izquierda (Sol pastel) -->
  <svg class="wave-top-sun" viewBox="0 0 800 260" preserveAspectRatio="none">
    <path d="M0,0 L560,0 C480,45 410,30 330,85 C250,140 160,115 95,180 C50,225 20,235 0,250 Z" fill="#FEF3C7" opacity="0.9"/>
    <path d="M0,0 L420,0 C350,30 290,25 230,65 C170,105 90,95 45,145 C20,175 10,185 0,195 Z" fill="#FDE68A" opacity="0.55"/>
  </svg>

  <!-- Bloque central de título y subtítulo -->
  <div class="portada-content">
    <div class="portada-logo">
      <img src="../multimedia/logo_seaspot_transparente.svg" alt="Logo SeaSpot">
    </div>
    <h1 class="portada-titulo">
      SeaSpot
      <span class="portada-titulo-doc">Estudio de Hosting y Despliegue</span>
    </h1>
    <div class="linea-fina"></div>
    <p class="portada-subtitulo">Sprint 1 – Reto 3 – Búsqueda, contratación y configuración de un hosting</p>
    <div class="linea-fina"></div>
  </div>

  <!-- Bloque discreto inferior encima de las olas -->
  <div class="portada-meta-bottom">
    <strong>Alumno:</strong> Noé Conde Vila &nbsp;&bull;&nbsp; <strong>Ciclo:</strong> 2º DAW Semipresencial<br>
    <strong>Módulos:</strong> Projecte Intermodular (PIM) &amp; Desplegament d'Aplicacions Web (DaW)<br>
    <strong>Centro:</strong> IES Maria Enríquez (Gandia) &nbsp;&bull;&nbsp; <strong>Noviembre 2026</strong>
  </div>

  <!-- Capas inferiores onduladas (paper-cut pastel) -->
  <svg class="wave-bottom-sea" viewBox="0 0 800 310" preserveAspectRatio="none">
    <defs>
      <filter id="softShadow" x="-10%" y="-10%" width="120%" height="130%">
        <feDropShadow dx="0" dy="-3" stdDeviation="4" flood-color="#0f172a" flood-opacity="0.12"/>
      </filter>
    </defs>
    <!-- Capa 1 (fondo derecha ascendente - azul medio/índigo suave) -->
    <path d="M0,255 C160,245 260,185 400,205 C540,225 650,115 800,95 L800,310 L0,310 Z" fill="#60A5FA" filter="url(#softShadow)"/>
    <!-- Capa 2 (azul cielo pastel) -->
    <path d="M0,210 C130,175 210,255 370,235 C520,215 660,175 800,155 L800,310 L0,310 Z" fill="#7DD3FC" filter="url(#softShadow)"/>
    <!-- Capa 3 (turquesa / verde esmeralda suave) -->
    <path d="M0,195 C110,165 180,275 340,260 C500,245 640,210 800,225 L800,310 L0,310 Z" fill="#6EE7B7" opacity="0.92" filter="url(#softShadow)"/>
    <!-- Capa 4 (base azul océano principal) -->
    <path d="M0,285 C150,245 270,270 430,250 C590,230 690,205 800,235 L800,310 L0,310 Z" fill="#0284C7" filter="url(#softShadow)"/>
  </svg>
</div>

<!-- ==================== PÁGINA 2: ÍNDICE ==================== -->
<div class="contenido-wrap">
<div class="indice-pagina">
  <div class="indice-box">
    <h2>Índice de Contenidos</h2>
    <ul class="indice-lista">
      <li><a href="#sec-1">1. Comparativa de Servicios de Hosting</a></li>
      <li><a href="#sec-2">2. Proveedor Elegido y Motivo de la Elección</a></li>
      <li><a href="#sec-3">3. Proceso de Configuración, Despliegue y Evidencias</a>
        <ul style="list-style: none; padding-left: 18px; margin-top: 6px; font-size: 0.9em;">
          <li style="border: none; margin: 3px 0; padding: 0;"><a href="#sec-3-1">3.1. Registro, subdominio y panel general</a></li>
          <li style="border: none; margin: 3px 0; padding: 0;"><a href="#sec-3-2">3.2. Activación del Control Panel y creación de la Base de Datos</a></li>
          <li style="border: none; margin: 3px 0; padding: 0;"><a href="#sec-3-3">3.3. Creación de tablas reales en phpMyAdmin</a></li>
          <li style="border: none; margin: 3px 0; padding: 0;"><a href="#sec-3-4">3.4. Subida de archivos vía File Manager (PHP + PDO)</a></li>
          <li style="border: none; margin: 3px 0; padding: 0;"><a href="#sec-3-5">3.5. Comprobación en URL pública</a></li>
        </ul>
      </li>
      <li><a href="#sec-4">4. Conclusión y Mejoras Futuras</a></li>
    </ul>
  </div>

  <div class="indice-box" style="margin-top: 22px; background-color: #f8fafc; border-color: #cbd5e1; border-left-color: #10b981;">
    <h2 style="color: #0f172a; font-size: 1.15em; margin-bottom: 12px;">Ficha Técnica del Entorno Desplegado</h2>
    <table style="margin: 0; font-size: 0.9em;">
      <tr><th style="width: 32%;">Proyecto</th><td>SeaSpot — Previsión Marítima Inteligente</td></tr>
      <tr><th>Proveedor de Pruebas</th><td>InfinityFree (Plan Gratuito Sin Caducidad)</td></tr>
      <tr><th>URL Pública</th><td><a href="http://seaspot.infinityfreeapp.com" target="_blank">http://seaspot.infinityfreeapp.com</a></td></tr>
      <tr><th>Cuenta / IP Asignada</th><td><code>if0_43530840</code> &nbsp;|&nbsp; IP: <code>185.27.134.149</code></td></tr>
      <tr><th>Servidor MySQL</th><td><code>sql211.infinityfree.com</code> (Puerto <code>3306</code>)</td></tr>
      <tr><th>Base de Datos</th><td><code>if0_43530840_db_seaspot</code> (3 tablas normalizadas)</td></tr>
      <tr><th>Tecnologías</th><td>PHP 8 + PDO + MySQL + SVG Vectorial</td></tr>
    </table>
  </div>
</div>

<!-- ==================== CONTENIDO ==================== -->
<h2 id="sec-1">1. Comparativa de Servicios de Hosting</h2>
<p>Antes de elegir dónde alojar <strong>SeaSpot</strong> (nuestra aplicación de previsión marítima en PHP/Laravel y MySQL), he comparado cuatro opciones reales del mercado que cubren los tres escenarios principales: hosting gratuito, VPS económico y nube profesional:</p>

<table>
  <thead>
    <tr>
      <th style="width: 17%;">Proveedor</th>
      <th style="width: 15%;">Tipo</th>
      <th style="width: 13%;">Precio</th>
      <th style="width: 28%;">Ventajas</th>
      <th style="width: 27%;">Inconvenientes</th>
    </tr>
  </thead>
  <tbody>
    <tr>
      <td><strong>InfinityFree</strong></td>
      <td>Hosting Compartido Gratuito</td>
      <td><strong>0 €/mes</strong><br><em>(Sin tarjeta ni caducidad)</em></td>
      <td>
        • Soporte inmediato para PHP y MySQL.<br>
        • Panel visual sencillo con phpMyAdmin y gestor web.<br>
        • Sin publicidad y subdominio gratuito incluido.
      </td>
      <td>
        • <strong>Sin acceso SSH</strong> ni terminal.<br>
        • No permite Docker ni Composer (limita Laravel en producción).<br>
        • Subida de archivos solo vía FTP o gestor web.
      </td>
    </tr>
    <tr>
      <td><strong>IONOS (VPS Linux XS)</strong></td>
      <td>VPS (Servidor Virtual Privado)</td>
      <td><strong>~1–2 €/mes</strong></td>
      <td>
        • Control total del sistema operativo (acceso <code>root</code> por SSH).<br>
        • Permite instalar Docker, Composer, Git y Laravel sin límites.<br>
        • Coste muy reducido para entorno real.
      </td>
      <td>
        • Requiere método de pago desde el inicio.<br>
        • Exige administración manual del servidor Linux (Nginx/Apache, firewall, actualizaciones).
      </td>
    </tr>
    <tr>
      <td><strong>AWS (EC2 + RDS Free Tier)</strong></td>
      <td>Cloud IaaS Empresarial</td>
      <td><strong>0 € (12 meses)</strong><br><em>Luego pago por uso</em></td>
      <td>
        • Estándar de la industria y máxima escalabilidad.<br>
        • Control absoluto de infraestructura, redes y Docker.<br>
        • Base de datos gestionada separada (RDS).
      </td>
      <td>
        • Exige tarjeta de crédito obligatoria.<br>
        • La capa gratuita caduca a los 12 meses y existe riesgo de cobros por exceso de uso.
      </td>
    </tr>
    <tr>
      <td><strong>Hostinger (Premium / KVM 1)</strong></td>
      <td>Compartido / VPS Gestionado</td>
      <td><strong>~2,99 – 4,99 €/mes</strong></td>
      <td>
        • Muy buena relación rendimiento/precio.<br>
        • Panel hPanel moderno con soporte Git y Composer.<br>
        • Certificados SSL gratuitos automatizados.
      </td>
      <td>
        • Exige pago anual por adelantado para obtener el precio reducido.<br>
        • Renovación más cara tras el primer periodo.
      </td>
    </tr>
  </tbody>
</table>

<h2 id="sec-2">2. Proveedor Elegido y Motivo de la Elección</h2>
<div class="destacado">
  <strong>Elección para esta fase de pruebas (Sprint 1):</strong> <code>InfinityFree</code> — <a href="http://seaspot.infinityfreeapp.com" target="_blank">seaspot.infinityfreeapp.com</a>
</div>
<p>He optado por <strong>InfinityFree</strong> para este primer hito por tres motivos prácticos:</p>
<ul>
  <li><strong>No pagar meses en vacío:</strong> Todavía estamos en la fase de diseño y especificaciones (Sprint 1) y el desarrollo real en Laravel arrancará más adelante en el Sprint 2. Empezar una suscripción de pago ahora solo para hacer una prueba de conexión sería un gasto innecesario.</li>
  <li><strong>Sin tarjeta ni caducidad:</strong> A diferencia de AWS (donde ya tengo experiencia previa usando su capa gratuita de 12 meses y sé que exige tarjeta y vigilar consumos), InfinityFree permite tener PHP y MySQL funcionando en minutos a coste 0 €.</li>
  <li><strong>Proyección real en el presupuesto:</strong> Para el despliegue definitivo en producción (cuando necesitemos Composer, Laravel y Docker), en el presupuesto del proyecto ya contemplamos la migración a un <strong>VPS profesional (como IONOS o AWS)</strong>.</li>
</ul>

<h2 id="sec-3" style="page-break-before: always; break-before: page;">3. Proceso de Configuración, Despliegue y Evidencias</h2>
<p>El despliegue de prueba se ha realizado íntegramente desde el panel web sin necesidad de acceso SSH:</p>

<div class="bloque-paso">
<h3 id="sec-3-1">3.1. Registro, subdominio y panel general</h3>
<p>Alta gratuita en InfinityFree creando el subdominio <code>seaspot.infinityfreeapp.com</code> (usuario de cuenta asignado <code>if0_43530840</code>, directorio público <code>htdocs/</code> e IP <code>185.27.134.149</code>).</p>
<div class="captura-item">
  <img src="../capturas/reto3_daw/05_panel_overview_dominio.png" alt="Panel general de dominio en InfinityFree">
  <div class="captura-pie">Captura 1: Panel de control del dominio seaspot.infinityfreeapp.com, cuenta if0_43530840, directorio htdocs e IP asignada.</div>
</div>
</div>

<div class="bloque-paso">
<h3 id="sec-3-2">3.2. Activación del Control Panel y creación de la Base de Datos</h3>
<p>Al intentar crear la base de datos por primera vez, el sistema exigió entrar primero en el Control Panel clásico (VistaPanel) para aprobar los permisos iniciales de cuenta. Una vez desbloqueado, creé la base de datos <code>if0_43530840_db_seaspot</code> en el servidor <code>sql211.infinityfree.com</code> (puerto <code>3306</code>).</p>
<div class="captura-item">
  <img src="../capturas/reto3_daw/07_base_datos_creada.png" alt="Base de datos MySQL creada">
  <div class="captura-pie">Captura 2: Base de datos MySQL if0_43530840_db_seaspot creada en el host sql211.infinityfree.com.</div>
</div>
</div>

<div class="bloque-paso">
<h3 id="sec-3-3">3.3. Creación de tablas reales en phpMyAdmin</h3>
<p>Desde el phpMyAdmin del panel ejecuté el script SQL de prueba con tres tablas reales del diseño de SeaSpot (<code>configuracion_deporte</code>, <code>spot_playa</code> y <code>usuario</code>) e inserté datos de ejemplo de Piles, Gandia y Dénia.</p>
<div class="captura-item">
  <img src="../capturas/reto3_daw/08_phpmyadmin_sql_tablas.png" alt="Creación de tablas en phpMyAdmin">
  <div class="captura-pie">Captura 3: Ejecución del script SQL en phpMyAdmin creando las tablas de SeaSpot.</div>
</div>
</div>

<div class="bloque-paso">
<h3 id="sec-3-4">3.4. Subida de archivos vía File Manager (PHP + PDO)</h3>
<p>Entré en el directorio público <code>htdocs/</code> mediante el gestor de archivos web, subí el logotipo vectorial (<code>logo_seaspot_recorte.svg</code>) y creé el archivo <code>index.php</code> con conexión <strong>PDO</strong> para consultar los spots y mostrar los usuarios junto a su deporte preferido mediante un <code>JOIN</code>.</p>
<div class="captura-item">
  <img src="../capturas/reto3_daw/09_file_manager_index_php.png" alt="Edición de index.php en File Manager">
  <div class="captura-pie">Captura 4: Subida y edición del script PHP con conexión PDO dentro de htdocs/.</div>
</div>
</div>

<div class="bloque-paso">
<h3 id="sec-3-5">3.5. Comprobación en URL pública</h3>
<p>Al acceder desde el navegador a <a href="http://seaspot.infinityfreeapp.com" target="_blank">http://seaspot.infinityfreeapp.com</a>, la página cargó correctamente los registros en tiempo real desde la base de datos remota, aplicando ya el estilo visual de SeaSpot.</p>
<div class="captura-item">
  <img src="../capturas/reto3_daw/10_web_publica_funcionando.png" alt="Web pública SeaSpot funcionando">
  <div class="captura-pie">Captura 5: Web pública accesible desde Internet mostrando el logotipo vectorial y los datos reales leídos desde MySQL.</div>
</div>
</div>

<div class="bloque-paso">
<h2 id="sec-4">4. Conclusión y Mejoras Futuras</h2>
<p>La experiencia con InfinityFree ha sido bastante directa y práctica para montar una prueba rápida en PHP + MySQL sin gastar dinero antes de tiempo. En menos de media hora tenía el subdominio activo, las tablas en phpMyAdmin y una página pública leyendo datos reales por PDO.</p>
<p>Eso sí, al trabajar en ello se notan enseguida las limitaciones de un hosting compartido gratuito: no tienes terminal SSH, no puedes usar Composer ni desplegar con Git o Docker, y dependes de subir archivos manualmente desde el gestor web (y la web sale sin certificado HTTPS activo por defecto). Para esta prueba inicial cumple de sobra, pero queda claro que en cuanto empecemos a programar la aplicación real en Laravel necesitaremos pasar a un <strong>VPS (IONOS o AWS)</strong> con control completo del servidor y HTTPS automático.</p>
</div>
</div>
