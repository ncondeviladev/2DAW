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
    width: 210px;
    height: 210px;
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
  code {
    font-family: 'Consolas', monospace;
    background-color: #f1f5f9;
    padding: 1px 5px;
    border-radius: 4px;
    font-size: 0.88em;
    color: #0369a1;
  }
  a {
    color: #0369a1 !important;
    font-weight: 600;
  }
  @media print {
    body { max-width: 100%; }
    .portada-a4 {
      height: 297mm;
      -webkit-print-color-adjust: exact !important;
      print-color-adjust: exact !important;
    }
    th, .indice-box {
      -webkit-print-color-adjust: exact !important;
      print-color-adjust: exact !important;
    }
  }
</style>

<!-- ==================== PÁGINA 1: PORTADA ==================== -->
<div class="portada-a4">
  <svg class="wave-top-sun" viewBox="0 0 800 260" preserveAspectRatio="none">
    <path d="M0,0 L560,0 C480,45 410,30 330,85 C250,140 160,115 95,180 C50,225 20,235 0,250 Z" fill="#FEF3C7" opacity="0.9"/>
    <path d="M0,0 L420,0 C350,30 290,25 230,65 C170,105 90,95 45,145 C20,175 10,185 0,195 Z" fill="#FDE68A" opacity="0.55"/>
  </svg>

  <div class="portada-content">
    <div class="portada-logo">
      <img src="../multimedia/logo_seaspot_transparente.svg" alt="Logo SeaSpot">
    </div>
    <h1 class="portada-titulo">
      SeaSpot
      <span class="portada-titulo-doc">Modelo de Datos y Arquitectura</span>
    </h1>
    <div class="linea-fina"></div>
    <p class="portada-subtitulo">Sprint 1 – Reto 4 (DWES): Paso a tablas y decisión de arquitectura</p>
    <div class="linea-fina"></div>
  </div>

  <div class="portada-meta-bottom">
    <strong>Alumno:</strong> Noé Conde Vila &nbsp;&bull;&nbsp; <strong>Ciclo:</strong> 2º DAW Semipresencial<br>
    <strong>Módulos:</strong> Projecte Intermodular (PIM) &amp; Desenvolupament Web en Entorn Servidor (DWES)<br>
    <strong>Centro:</strong> IES Maria Enríquez (Gandia) &nbsp;&bull;&nbsp; <strong>Noviembre 2026</strong>
  </div>

  <svg class="wave-bottom-sea" viewBox="0 0 800 310" preserveAspectRatio="none">
    <defs>
      <filter id="softShadow" x="-10%" y="-10%" width="120%" height="130%">
        <feDropShadow dx="0" dy="-3" stdDeviation="4" flood-color="#0f172a" flood-opacity="0.12"/>
      </filter>
    </defs>
    <path d="M0,255 C160,245 260,185 400,205 C540,225 650,115 800,95 L800,310 L0,310 Z" fill="#60A5FA" filter="url(#softShadow)"/>
    <path d="M0,210 C130,175 210,255 370,235 C520,215 660,175 800,155 L800,310 L0,310 Z" fill="#7DD3FC" filter="url(#softShadow)"/>
    <path d="M0,195 C110,165 180,275 340,260 C500,245 640,210 800,225 L800,310 L0,310 Z" fill="#6EE7B7" opacity="0.92" filter="url(#softShadow)"/>
    <path d="M0,285 C150,245 270,270 430,250 C590,230 690,205 800,235 L800,310 L0,310 Z" fill="#0284C7" filter="url(#softShadow)"/>
  </svg>
</div>

<!-- ==================== PÁGINA 2: ÍNDICE ==================== -->
<div class="contenido-wrap">
<div class="indice-pagina">
  <div class="indice-box">
    <h2>Índice de Contenidos</h2>
    <ul class="indice-lista">
      <li><a href="#sec-1">1. Paso a Tablas Definitivo y Restricciones</a></li>
      <li><a href="#sec-1-1" style="padding-left: 18px; font-weight: 400; font-size: 0.94em;">1.1. Evolución respecto al Sprint 0 y limpieza del modelo</a></li>
      <li><a href="#sec-1-2" style="padding-left: 18px; font-weight: 400; font-size: 0.94em;">1.2. Definición de tablas, campos y restricciones (MySQL 8)</a></li>
      <li><a href="#sec-1-3" style="padding-left: 18px; font-weight: 400; font-size: 0.94em;">1.3. Diagrama Entidad-Relación Definitivo</a></li>
      <li><a href="#sec-2">2. Decisión de Arquitectura: Laravel Blade</a></li>
      <li><a href="#sec-2-1" style="padding-left: 18px; font-weight: 400; font-size: 0.94em;">2.1. Comparativa de alternativas</a></li>
      <li><a href="#sec-2-2" style="padding-left: 18px; font-weight: 400; font-size: 0.94em;">2.2. Justificación de la elección</a></li>
    </ul>
  </div>
</div>

<!-- ==================== CONTENIDO ==================== -->
<h2 id="sec-1">1. Paso a Tablas Definitivo y Restricciones</h2>

<h3 id="sec-1-1">1.1. Evolución respecto al Sprint 0 y limpieza del modelo</h3>
<p>Partiendo del diagrama E/R original del Sprint 0 (<code>SPOT</code>, <code>DEPORTE</code>, <code>USUARIO</code>, <code>MEDICION_TIEMPO_REAL</code>, <code>PREDICCION_VIABILIDAD</code> y <code>USUARIO_SPOT_FAVORITO</code>), vamos revisando tabla por tabla para conservar únicamente lo que la aplicación necesita en producción con Laravel 13 y MySQL 8.</p>
<p><em>Nota técnica sobre Laravel:</em> las tablas detalladas aquí corresponden a las tablas de dominio de SeaSpot; adicionalmente, Laravel generará sus tablas internas de infraestructura (<code>migrations</code>, <code>sessions</code>, <code>cache</code>, <code>jobs</code>, <code>password_reset_tokens</code>).</p>

<h3 id="sec-1-2">1.2. Definición de tablas, campos y restricciones (MySQL 8)</h3>
<p>Todas las claves primarias y foráneas se unifican a <code>BIGINT UNSIGNED</code> para mantener compatibilidad directa con <code>$table->id()</code> y <code>foreignId()</code> en las migraciones de Laravel 13, usando nombres físicos en minúsculas (<code>snake_case</code>).</p>

<div style="page-break-inside: avoid; break-inside: avoid;">
<h4>1. <code>SPOT</code></h4>
<p>Catálogo fijo de playas disponibles en la aplicación con sus coordenadas GPS y acceso a webcam.</p>
<table>
  <thead>
    <tr><th>Campo</th><th>Tipo MySQL</th><th>Restricciones</th><th>Descripción</th></tr>
  </thead>
  <tbody>
    <tr><td><code>id_spot</code></td><td><code>BIGINT UNSIGNED</code></td><td><code>PK, AUTO_INCREMENT</code></td><td>Identificador único de la playa.</td></tr>
    <tr><td><code>nombre</code></td><td><code>VARCHAR(100)</code></td><td><code>NOT NULL</code></td><td>Nombre oficial del spot (ej. Playa de Gandia).</td></tr>
    <tr><td><code>slug</code></td><td><code>VARCHAR(100)</code></td><td><code>NOT NULL, UNIQUE</code></td><td>Identificador corto para URLs limpias (<code>/spot/gandia</code>).</td></tr>
    <tr><td><code>municipio</code></td><td><code>VARCHAR(100)</code></td><td><code>NOT NULL</code></td><td>Municipio al que pertenece el spot.</td></tr>
    <tr><td><code>latitud</code></td><td><code>DECIMAL(9,6)</code></td><td><code>NOT NULL, CHECK (latitud BETWEEN -90 AND 90)</code></td><td>Coordenada de latitud GPS.</td></tr>
    <tr><td><code>longitud</code></td><td><code>DECIMAL(9,6)</code></td><td><code>NOT NULL, CHECK (longitud BETWEEN -180 AND 180)</code></td><td>Coordenada de longitud GPS.</td></tr>
    <tr><td><code>url_webcam</code></td><td><code>VARCHAR(255)</code></td><td><code>NULL</code></td><td>Enlace a la webcam en directo del spot (opcional si alguna playa no dispone de cámara).</td></tr>
  </tbody>
</table>
<p><em>Cambios respecto al Sprint 0:</em> se elimina <code>codigo_boya_externa</code> porque la integración meteorológica se realizará exclusivamente mediante la API REST de Open-Meteo usando directamente <code>latitud</code> y <code>longitud</code> (sin consultar boyas externas de Puertos del Estado). Se mantiene <code>url_webcam</code> porque cada spot mostrará su cámara, se añade <code>slug</code> para las rutas internas de Laravel.</p>
</div>

<div style="page-break-inside: avoid; break-inside: avoid;">
<h4>2. <code>DEPORTE</code></h4>
<p>Define los rangos ideales de viento, altura de ola y periodo para cada disciplina deportiva (Surf, Windsurf, Kitesurf, Paddle Surf, etc.).</p>
<table>
  <thead>
    <tr><th>Campo</th><th>Tipo MySQL</th><th>Restricciones</th><th>Descripción</th></tr>
  </thead>
  <tbody>
    <tr><td><code>id_deporte</code></td><td><code>BIGINT UNSIGNED</code></td><td><code>PK, AUTO_INCREMENT</code></td><td>Identificador único del deporte.</td></tr>
    <tr><td><code>nombre</code></td><td><code>VARCHAR(50)</code></td><td><code>NOT NULL, UNIQUE</code></td><td>Nombre visible de la disciplina deportiva.</td></tr>
    <tr><td><code>viento_min_nudos</code></td><td><code>DECIMAL(4,1)</code></td><td><code>NOT NULL, CHECK (&gt;= 0)</code></td><td>Viento mínimo ideal en nudos.</td></tr>
    <tr><td><code>viento_max_nudos</code></td><td><code>DECIMAL(4,1)</code></td><td><code>NOT NULL, CHECK (viento_max_nudos &gt;= viento_min_nudos)</code></td><td>Viento máximo ideal en nudos.</td></tr>
    <tr><td><code>ola_min_metros</code></td><td><code>DECIMAL(4,2)</code></td><td><code>NOT NULL, CHECK (&gt;= 0)</code></td><td>Altura mínima ideal de ola (0,00 m en deportes de mar plano).</td></tr>
    <tr><td><code>ola_max_metros</code></td><td><code>DECIMAL(4,2)</code></td><td><code>NOT NULL, CHECK (ola_max_metros &gt;= ola_min_metros)</code></td><td>Altura máxima ideal de ola en metros.</td></tr>
    <tr><td><code>periodo_min_seg</code></td><td><code>DECIMAL(4,1)</code></td><td><code>NOT NULL, CHECK (&gt;= 0)</code></td><td>Periodo mínimo de ola en segundos.</td></tr>
  </tbody>
</table>
<p><em>Cambios respecto al Sprint 0:</em> se mantiene la estructura original de <code>DEPORTE</code> y se añade únicamente <code>ola_min_metros</code>. El motivo es diferenciar correctamente deportes que necesitan un mínimo de oleaje (como el Surf, donde 0,0 m de ola no es apto) de disciplinas que prefieren mar plano (como el Paddle Surf, con mínimo 0,00 m), aplicando exactamente la misma lógica <code>min..max</code> que en el viento sin complicar el cálculo ni añadir umbrales innecesarios de racha o temperatura del agua. Estos límites definen el estado <em>Ideal</em>; al evaluar el parte en PHP se aplicará un margen de tolerancia alrededor para marcar <em>Precaución</em> y el resto pasará a <em>No apto</em>.</p>
</div>

<div style="page-break-inside: avoid; break-inside: avoid;">
<h4>3. <code>USUARIO</code></h4>
<p>Gestiona el registro, inicio de sesión, perfil del usuario y sus preferencias por defecto al abrir la aplicación.</p>
<table>
  <thead>
    <tr><th>Campo</th><th>Tipo MySQL</th><th>Restricciones</th><th>Descripción</th></tr>
  </thead>
  <tbody>
    <tr><td><code>id_usuario</code></td><td><code>BIGINT UNSIGNED</code></td><td><code>PK, AUTO_INCREMENT</code></td><td>Identificador único del usuario.</td></tr>
    <tr><td><code>nombre</code></td><td><code>VARCHAR(100)</code></td><td><code>NOT NULL</code></td><td>Nombre o alias visible del usuario.</td></tr>
    <tr><td><code>email</code></td><td><code>VARCHAR(150)</code></td><td><code>NOT NULL, UNIQUE</code></td><td>Correo electrónico de acceso (único en el sistema).</td></tr>
    <tr><td><code>password</code></td><td><code>VARCHAR(255)</code></td><td><code>NOT NULL</code></td><td>Contraseña cifrada con Bcrypt/Argon2 (estándar Laravel Auth).</td></tr>
    <tr><td><code>foto_perfil</code></td><td><code>VARCHAR(255)</code></td><td><code>NULL</code></td><td>Ruta relativa de la imagen subida al servidor (<code>storage/app/public</code>).</td></tr>
    <tr><td><code>id_deporte_preferido</code></td><td><code>BIGINT UNSIGNED</code></td><td><code>NULL, FK -&gt; deporte(id_deporte) ON DELETE SET NULL ON UPDATE CASCADE</code></td><td>Deporte cargado por defecto al iniciar sesión.</td></tr>
    <tr><td><code>id_spot_preferido</code></td><td><code>BIGINT UNSIGNED</code></td><td><code>NULL, FK -&gt; spot(id_spot) ON DELETE SET NULL ON UPDATE CASCADE</code></td><td>Playa cargada por defecto al iniciar sesión.</td></tr>
    <tr><td><code>created_at</code></td><td><code>TIMESTAMP</code></td><td><code>NULL</code></td><td>Fecha de registro (gestionada en UTC por Laravel).</td></tr>
    <tr><td><code>updated_at</code></td><td><code>TIMESTAMP</code></td><td><code>NULL</code></td><td>Última actualización del perfil (gestionada en UTC por Laravel).</td></tr>
  </tbody>
</table>
<p><em>Cambios respecto al Sprint 0:</em> se elimina la tabla puente <code>USUARIO_SPOT_FAVORITO</code> (relación N:M) y se sustituye por la clave foránea directa <code>id_spot_preferido</code> en <code>USUARIO</code>, ya que en un MVP con 3–4 playas disponibles basta con recordar el spot principal del usuario al abrir la app sin añadir gestión innecesaria de múltiples favoritos. Además, se añade <code>foto_perfil</code> para la página de perfil, y se adaptan <code>password_hash</code> y <code>fecha_registro</code> a las convenciones nativas de Laravel (<code>password</code> y <code>timestamps()</code>).</p>
</div>

<div style="page-break-before: always; break-before: page; page-break-inside: avoid; break-inside: avoid; font-size: 0.88em; line-height: 1.32;">
<h4>4. <code>PREVISION_SPOT</code></h4>
<p style="margin-bottom: 6px;">Almacena los datos meteorológicos y marítimos hora a hora obtenidos desde Open-Meteo (Weather API + Marine API), cubriendo tanto la hora actual ("Ahora") como las franjas futuras (+4h, +8h y +24h).</p>
<table style="font-size: 0.86em; line-height: 1.25;">
  <thead>
    <tr><th>Campo</th><th>Tipo MySQL</th><th>Restricciones</th><th>Descripción</th></tr>
  </thead>
  <tbody>
    <tr><td style="padding: 4px 6px;"><code>id_prevision</code></td><td style="padding: 4px 6px;"><code>BIGINT UNSIGNED</code></td><td style="padding: 4px 6px;"><code>PK, AUTO_INCREMENT</code></td><td style="padding: 4px 6px;">Identificador único del registro horario.</td></tr>
    <tr><td style="padding: 4px 6px;"><code>id_spot</code></td><td style="padding: 4px 6px;"><code>BIGINT UNSIGNED</code></td><td style="padding: 4px 6px;"><code>NOT NULL, FK -&gt; spot(id_spot) ON DELETE CASCADE ON UPDATE CASCADE</code></td><td style="padding: 4px 6px;">Playa a la que corresponde el parte horario.</td></tr>
    <tr><td style="padding: 4px 6px;"><code>fecha_hora</code></td><td style="padding: 4px 6px;"><code>DATETIME</code></td><td style="padding: 4px 6px;"><code>NOT NULL, UNIQUE (id_spot, fecha_hora)</code></td><td style="padding: 4px 6px;">Fecha y hora exacta de la previsión (en UTC).</td></tr>
    <tr><td style="padding: 4px 6px;"><code>viento_nudos</code></td><td style="padding: 4px 6px;"><code>DECIMAL(4,1)</code></td><td style="padding: 4px 6px;"><code>NOT NULL, CHECK (&gt;= 0)</code></td><td style="padding: 4px 6px;">Velocidad del viento en nudos.</td></tr>
    <tr><td style="padding: 4px 6px;"><code>racha_viento_nudos</code></td><td style="padding: 4px 6px;"><code>DECIMAL(4,1)</code></td><td style="padding: 4px 6px;"><code>NULL, CHECK (&gt;= 0)</code></td><td style="padding: 4px 6px;">Racha máxima de viento en nudos (dato informativo).</td></tr>
    <tr><td style="padding: 4px 6px;"><code>direccion_viento_grados</code></td><td style="padding: 4px 6px;"><code>SMALLINT UNSIGNED</code></td><td style="padding: 4px 6px;"><code>NOT NULL, CHECK (0..359)</code></td><td style="padding: 4px 6px;">Dirección del viento en grados para orientación visual en pantalla.</td></tr>
    <tr><td style="padding: 4px 6px;"><code>altura_ola_metros</code></td><td style="padding: 4px 6px;"><code>DECIMAL(4,2)</code></td><td style="padding: 4px 6px;"><code>NULL, CHECK (&gt;= 0)</code></td><td style="padding: 4px 6px;">Altura significativa de ola en metros (puede llegar <code>NULL</code> en costa).</td></tr>
    <tr><td style="padding: 4px 6px;"><code>periodo_ola_seg</code></td><td style="padding: 4px 6px;"><code>DECIMAL(4,1)</code></td><td style="padding: 4px 6px;"><code>NULL, CHECK (&gt;= 0)</code></td><td style="padding: 4px 6px;">Periodo de ola en segundos.</td></tr>
    <tr><td style="padding: 4px 6px;"><code>temperatura_agua</code></td><td style="padding: 4px 6px;"><code>DECIMAL(4,1)</code></td><td style="padding: 4px 6px;"><code>NULL</code></td><td style="padding: 4px 6px;">Temperatura superficial del mar (°C, informativa).</td></tr>
    <tr><td style="padding: 4px 6px;"><code>temperatura_aire</code></td><td style="padding: 4px 6px;"><code>DECIMAL(4,1)</code></td><td style="padding: 4px 6px;"><code>NULL</code></td><td style="padding: 4px 6px;">Temperatura ambiente del aire (°C, informativa).</td></tr>
    <tr><td style="padding: 4px 6px;"><code>obtenido_en</code></td><td style="padding: 4px 6px;"><code>DATETIME</code></td><td style="padding: 4px 6px;"><code>NOT NULL</code></td><td style="padding: 4px 6px;">Momento (UTC) de descarga desde Open-Meteo para controlar la caché.</td></tr>
  </tbody>
</table>
<p style="margin-top: 6px;"><em>Cambios respecto al Sprint 0:</em> se unifican <code>MEDICION_TIEMPO_REAL</code> y <code>PREDICCION_VIABILIDAD</code> en una sola tabla (<code>PREVISION_SPOT</code>), ya que Open-Meteo devuelve hora actual y previsión horaria en la misma respuesta y el semáforo se calcula en PHP al vuelo sin guardarlo en BBDD. Además, se elimina <code>fuente</code> al trabajar únicamente con Open-Meteo, se añade <code>temperatura_aire</code> como dato informativo y se añade <code>obtenido_en</code> para saber cuándo refrescar la previsión.</p>
</div>

<div style="page-break-inside: avoid; break-inside: avoid;">
<h3 id="sec-1-3">1.3. Diagrama Entidad-Relación Definitivo</h3>
<p>El siguiente diagrama recoge el modelo final simplificado a 4 tablas de dominio y sus relaciones <code>1:N</code>:</p>
<div style="text-align: center; margin: 14px 0 18px 0;">
  <img src="../multimedia/DiagramaER_Sprint1.png" alt="Diagrama Entidad-Relación definitivo de SeaSpot (Sprint 1)" style="max-width: 95%; max-height: 520px; width: auto; border: 1px solid #cbd5e1; border-radius: 8px;">
</div>
</div>

<div style="page-break-before: always; break-before: page; page-break-inside: avoid; break-inside: avoid; font-size: 0.90em; line-height: 1.34;">
<h2 id="sec-2" style="margin-top: 0;">2. Decisión de Arquitectura: Laravel Blade</h2>

<h3 id="sec-2-1">2.1. Comparativa de alternativas</h3>
<table>
  <thead>
    <tr><th>Criterio</th><th>API REST + Cliente JS/React/Vue</th><th>Servidor con Laravel Blade (Elegida)</th></tr>
  </thead>
  <tbody>
    <tr><td><strong>Estructura del proyecto</strong></td><td>Dos partes separadas (API en servidor y aplicación aparte en cliente).</td><td>Un único proyecto en Laravel que gestiona lógica, base de datos y vistas HTML.</td></tr>
    <tr><td><strong>Login y sesiones</strong></td><td>Hay que montar autenticación por tokens entre cliente y servidor.</td><td>Se aprovechan las sesiones y formularios seguros que Laravel ya trae de serie.</td></tr>
    <tr><td><strong>Cálculo de viabilidad</strong></td><td>Obliga a coordinar validaciones entre PHP y JavaScript.</td><td>Todo el cálculo se hace en PHP en el servidor, en un único sitio.</td></tr>
    <tr><td><strong>Despliegue</strong></td><td>Más complejo (compilar y desplegar frontend y backend por separado).</td><td>Más sencillo y directo sobre un hosting PHP/MySQL estándar.</td></tr>
  </tbody>
</table>

<h3 id="sec-2-2">2.2. Justificación de la elección</h3>
<p>Para el desarrollo de SeaSpot se elige una <strong>arquitectura en Laravel 13 (PHP) renderizando las vistas desde el servidor con Blade</strong>, apoyada puntualmente con JavaScript nativo donde aporte comodidad al usuario:</p>
<ul>
  <li><strong>Un proyecto más limpio y fácil de mantener:</strong> al generar las vistas directamente con Blade dentro de Laravel, evitamos dividir la aplicación en dos proyectos distintos (API + framework SPA en cliente) que no son necesarios para el alcance de esta app.</li>
  <li><strong>Lógica centralizada en el servidor:</strong> el cálculo del semáforo (<em>Ideal / Precaución / No apto</em>) y la comprobación de los límites de cada deporte se ejecutan íntegramente en PHP dentro del servidor, manteniendo el código ordenado y sin exponer esa lógica en el navegador.</li>
  <li><strong>Consultas a Open-Meteo centralizadas y cacheadas:</strong> es el servidor quien pide los datos a Open-Meteo y los guarda en MySQL (<code>prevision_spot</code>). Así todos los usuarios comparten la misma previsión guardada y evitamos que cada navegador haga llamadas repetidas a la API externa.</li>
  <li><strong>Sesiones y formularios listos de fábrica:</strong> para el registro, el login y la página de perfil de usuario resulta mucho más práctico y seguro usar el sistema de sesiones propio de Laravel que montar una API con tokens.</li>
  <li><strong>JavaScript puntual sin complicar la arquitectura:</strong> la navegación entre playas (<code>/spot/{slug}</code>) y el cambio de franja horaria (+4h, +8h, +24h) funcionan con peticiones normales al servidor, y usamos JavaScript puntual (<code>fetch</code>) solo para actualizar los datos en pantalla sin recargar la página entera. Si en el futuro se quisiera hacer una app móvil, la lógica en PHP ya estaría preparada para reutilizarse.</li>
  <li><strong>Por qué se descarta Inertia:</strong> aunque Inertia permite montar una interfaz tipo aplicación de una sola página sin API aparte, obliga a trabajar con Vue o React y a compilar el frontend por separado. Para las pocas interacciones dinámicas de SeaSpot, Blade junto con algo de JavaScript puntual cubre el objetivo sin añadir esa complejidad.</li>
</ul>
</div>

</div>
