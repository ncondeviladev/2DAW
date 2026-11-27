<style>
  @page {
    size: A4 portrait;
    margin: 14mm 15mm 14mm 15mm;
  }
  @page :first {
    margin: 0 !important;
  }
  @page landscapePage {
    size: A4 landscape;
    margin: 12mm 14mm 12mm 14mm;
  }
  * {
    box-sizing: border-box;
  }
  html, body {
    font-family: 'Segoe UI', 'Inter', Arial, Helvetica, sans-serif;
    line-height: 1.5;
    color: #0f172a;
    width: 100%;
    max-width: 100%;
    margin: 0;
    padding: 0;
    background-color: #ffffff;
    overflow-x: hidden;
  }
  .contenido-wrap {
    max-width: 850px;
    margin: 0 auto;
    padding: 18px 28px;
  }

  /* === PÁGINA 1: PORTADA === */
  .portada-a4 {
    position: relative;
    width: 100%;
    height: 297mm;
    background-color: #ebf7fc;
    overflow: hidden;
    text-align: center;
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
    height: 220px;
    z-index: 1;
    pointer-events: none;
  }
  .wave-bottom-sea {
    position: absolute;
    bottom: 0;
    left: 0;
    width: 100%;
    height: 260px;
    z-index: 1;
    pointer-events: none;
  }
  .portada-content {
    position: absolute;
    top: 125px;
    left: 9%;
    width: 82%;
    z-index: 2;
    display: flex;
    flex-direction: column;
    align-items: center;
  }
  .portada-logo {
    width: 210px;
    height: 210px;
    margin-bottom: 18px;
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
    margin: 0;
  }
  .portada-titulo-doc {
    display: block;
    font-size: 0.7em;
    font-weight: 700;
    color: #1e293b;
    margin-top: 8px;
    letter-spacing: -0.01em;
  }
  .linea-fina {
    width: 75%;
    height: 1.5px;
    background-color: #0369a1;
    opacity: 0.45;
    margin: 18px auto;
  }
  .portada-subtitulo {
    font-size: 1.15em;
    font-weight: 500;
    font-style: italic;
    color: #0369a1;
    margin: 0;
    line-height: 1.35;
  }
  .portada-meta-bottom {
    position: absolute;
    bottom: 245px;
    left: 9%;
    width: 82%;
    z-index: 2;
    font-size: 0.92em;
    color: #334155;
    line-height: 1.65;
  }
  .portada-meta-bottom strong {
    color: #0f172a;
  }

  /* === PÁGINA 2: ÍNDICE === */
  .indice-pagina {
    page-break-after: always;
    break-after: page;
    padding-top: 8px;
  }
  .indice-box {
    background-color: #f0f9ff;
    border: 1px solid #bae6fd;
    border-left: 5px solid #0284c7;
    border-radius: 8px;
    padding: 20px 26px;
    margin-top: 12px;
  }
  .indice-box h2 {
    margin-top: 0;
    border-bottom: none;
    color: #0369a1;
    font-size: 1.4em;
  }
  .indice-lista {
    list-style: none;
    padding: 0;
    margin: 12px 0 0 0;
  }
  .indice-lista li {
    margin: 7px 0;
    font-size: 0.98em;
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

  /* === ESTILOS GENERALES DE CONTENIDO === */
  h2 {
    color: #0369a1;
    border-bottom: 2px solid #0284c7;
    padding-bottom: 5px;
    margin-top: 24px;
    font-size: 1.3em;
    page-break-after: avoid;
    break-after: avoid;
  }
  h3 {
    color: #0f172a;
    margin-top: 18px;
    font-size: 1.1em;
    page-break-after: avoid;
    break-after: avoid;
  }
  h4 {
    color: #0369a1;
    margin-top: 14px;
    margin-bottom: 6px;
    font-size: 1.02em;
    page-break-after: avoid;
    break-after: avoid;
  }
  table {
    width: 100%;
    border-collapse: collapse;
    margin: 12px 0;
    font-size: 0.88em;
  }
  th, td {
    border: 1px solid #cbd5e1;
    padding: 7px 9px;
    text-align: left;
  }
  th {
    background-color: #e0f2fe;
    color: #0369a1;
  }
  tr:nth-child(even) {
    background-color: #f8fafc;
  }
  tr {
    page-break-inside: avoid;
    break-inside: avoid;
  }
  a {
    color: #0369a1;
    font-weight: 600;
  }
  .pagina-apaisada {
    page: landscapePage;
    page-break-before: always;
    break-before: page;
    page-break-after: always;
    break-after: page;
  }
  .req-box {
    background-color: #f8fafc;
    border: 1px solid #cbd5e1;
    border-left: 4px solid #0284c7;
    border-radius: 6px;
    padding: 9px 13px;
    margin: 8px 0;
    font-size: 0.9em;
    page-break-inside: avoid;
    break-inside: avoid;
  }
  .req-id {
    font-weight: 700;
    color: #0369a1;
  }
  .badge-must { background-color: #fee2e2; color: #991b1b; padding: 2px 7px; border-radius: 4px; font-weight: 600; font-size: 0.85em; }
  .badge-should { background-color: #fef3c7; color: #92400e; padding: 2px 7px; border-radius: 4px; font-weight: 600; font-size: 0.85em; }
  .badge-could { background-color: #e0f2fe; color: #0369a1; padding: 2px 7px; border-radius: 4px; font-weight: 600; font-size: 0.85em; }
  .badge-wont { background-color: #f1f5f9; color: #475569; padding: 2px 7px; border-radius: 4px; font-weight: 600; font-size: 0.85em; }
  .color-swatch {
    display: inline-block;
    width: 38px;
    height: 22px;
    border-radius: 5px;
    border: 1px solid #94a3b8;
    vertical-align: middle;
  }
  .diagrama-contenedor {
    text-align: center;
    margin: 12px 0;
    page-break-inside: avoid;
    break-inside: avoid;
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
      <span class="portada-titulo-doc">Estudio Completo de la Nueva Aplicación</span>
    </h1>
    <div class="linea-fina"></div>
    <p class="portada-subtitulo">Sprint 1 – Entregable Final: Especificaciones, Propuesta Visual, Planificación, Presupuesto y Anexos</p>
    <div class="linea-fina"></div>
  </div>

  <div class="portada-meta-bottom">
    <strong>Alumno:</strong> Noé Conde Vila &nbsp;&bull;&nbsp; <strong>Ciclo:</strong> 2º DAW Semipresencial<br>
    <strong>Módulo:</strong> Projecte Intermodular (PIM) &nbsp;&bull;&nbsp; <strong>Tutor:</strong> Enrique Savall Seguí<br>
    <strong>Centro:</strong> IES Maria Enríquez (Gandia) &nbsp;&bull;&nbsp; <strong>Diciembre 2026</strong>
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
      <li><a href="#sec-1">1. Introducción y Público Objetivo</a></li>
      <li><a href="#sec-2">2. Listado de Especificaciones (Funcionales, Técnicas y Legales)</a></li>
      <li><a href="#sec-3">3. Diseño Previo Esquemático (Mapa Web y Wireframes)</a></li>
      <li><a href="#sec-4">4. Propuesta Visual (Paleta, Tipografía, Logo y Mockups)</a></li>
      <li><a href="#sec-5">5. Estimación Temporal (Diagrama de Gantt)</a></li>
      <li><a href="#sec-6">6. Presupuesto (Desarrollo Inicial y Gastos Recurrentes)</a></li>
      <li><a href="#anexo">Anexo. Documentación de Retos Técnicos y Referencias</a></li>
      <li><a href="#anexo-1" style="padding-left: 18px; font-weight: 400; font-size: 0.94em;">A1. Preparación de Entrevista y Sitios de Referencia</a></li>
      <li><a href="#anexo-2" style="padding-left: 18px; font-weight: 400; font-size: 0.94em;">A2. Repositorio Git: Enlace y Estructura (DaW)</a></li>
      <li><a href="#anexo-3" style="padding-left: 18px; font-weight: 400; font-size: 0.94em;">A3. Hosting y Despliegue de Prueba (Reto 3 DAW)</a></li>
      <li><a href="#anexo-4" style="padding-left: 18px; font-weight: 400; font-size: 0.94em;">A4. Fuentes de Datos, Modelo ER y Arquitectura (Reto 4 DWES)</a></li>
      <li><a href="#anexo-5" style="padding-left: 18px; font-weight: 400; font-size: 0.94em;">A5. Análisis de Vistas e Interacciones de Usuario</a></li>
      <li><a href="#anexo-6" style="padding-left: 18px; font-weight: 400; font-size: 0.94em;">A6. Software Utilizado y Bibliografía</a></li>
      <li><a href="#anexo-7" style="padding-left: 18px; font-weight: 400; font-size: 0.94em;">A7. Política de Privacidad y Aviso Legal</a></li>
    </ul>
  </div>
</div>

<!-- ==================== CONTENIDO ==================== -->
<h2 id="sec-1">1. Introducción y Público Objetivo</h2>
<p>La práctica de deportes náuticos en la costa de la Safor y la Marina Alta (kitesurf, windsurf, surf, paddle surf o natación en aguas abiertas) depende críticamente de las condiciones del viento y del mar. Actualmente, los deportistas consultan múltiples fuentes independientes (Windy, Windguru, AEMET) con tablas numéricas densas y difíciles de interpretar en la playa bajo la luz del sol.</p>
<p>A petición de <strong>Quique Savall</strong> (<em>Dunes Kite Piles / Gandia Surf</em>), nace <strong>SeaSpot</strong>: una aplicación web diseñada con enfoque <em>Mobile First</em> que centraliza previsiones meteorológicas y marítimas abiertas (Open-Meteo Weather &amp; Marine API), traduciendo las condiciones en un <strong>semáforo visual de viabilidad (Ideal, Precaución, No apto)</strong> representado mediante un indicador circular porcentual («quesito») para los spots iniciales de <strong>Platja de Piles, Gandia y Dénia</strong>.</p>
<p><strong>Aclaración de arquitectura de navegación y estudio de mercado:</strong> SeaSpot funciona como una <strong>aplicación dinámica centrada en una vista principal</strong> donde el contenido se actualiza según la playa, el deporte y la franja horaria elegida (acompañada únicamente de las vistas de Acceso/Perfil de usuario y Política Legal). Por otro lado, durante el estudio previo se comprobó que existe en Brasil una aplicación homónima llamada <em>SeaSpot</em>, sin presencia ni actividad comercial en España; para el ámbito académico del proyecto se mantiene el nombre comercial <strong>SeaSpot</strong>, contemplando el registro de un dominio o denominación propia en una hipotética salida comercial.</p>
<p><strong>Público objetivo prioritario:</strong></p>
<ul>
  <li><strong>Deportistas náuticos individuales:</strong> practicantes que necesitan saber en 3 segundos si las condiciones justifican desplazarse y montar el material.</li>
  <li><strong>Escuelas náuticas y monitores:</strong> instructores que planifican cursos diarios y evalúan ventanas seguras a 4h, 8h y 24h.</li>
  <li><strong>Bañistas y usuarios costeros:</strong> aficionados que desean consultar temperatura del agua/aire, estado del mar y webcams en directo.</li>
</ul>

<h2 id="sec-2">2. Listado de Especificaciones (Funcionales, Técnicas y Legales)</h2>

<h3>2.1. Requisitos Funcionales (RF)</h3>
<div class="req-box"><span class="req-id">RF-01: Selección del spot costero</span><br>El usuario podrá elegir entre los spots disponibles en la costa (Platja de Piles, Gandia y Dénia), cargando al instante sus mediciones y previsiones en pantalla.</div>
<div class="req-box"><span class="req-id">RF-02: Consulta de condiciones actuales (viento y mar)</span><br>Acceso inmediato a velocidad del viento en nudos, dirección cardinal, rachas máximas, altura de ola, período en segundos y temperatura del agua y del aire mediante Open-Meteo.</div>
<div class="req-box"><span class="req-id">RF-03: Previsión meteorológica por franjas horarias (Ahora, +4h, +8h y +24h)</span><br>El usuario podrá consultar la evolución prevista del viento y del oleaje en ventanas de 4, 8 y 24 horas vista con actualización dinámica en pantalla.</div>
<div class="req-box"><span class="req-id">RF-04: Semáforo de viabilidad por modalidad deportiva</span><br>Indicador circular visual (de 0% a 100%) que traduce las condiciones en tres estados (<em>Ideal</em>, <em>Precaución</em> y <em>No apto</em>) comparando los datos frente a los umbrales de cada deporte.</div>
<div class="req-box"><span class="req-id">RF-05: Visualización de webcams en directo</span><br>Cada spot integrará acceso directo a la webcam de la playa para comprobar visualmente el estado real del mar y la orilla antes de desplazarse.</div>
<div class="req-box"><span class="req-id">RF-06: Guardado de perfil, deporte y spot preferido</span><br>Los usuarios registrados podrán editar su perfil (nombre, foto opcional, contraseña) y guardar su deporte y playa preferidos para que carguen por defecto al abrir la aplicación.</div>
<div class="req-box"><span class="req-id">RF-07: Filtro rápido por modalidad deportiva</span><br>Selector visible en cabecera para alternar entre Kitesurf, Windsurf, Surf y Paddle Surf, recalculando la viabilidad al instante.</div>
<div class="req-box"><span class="req-id">RF-08: Asistente conversacional (Chatbot)</span><br>Botón de consulta rápida para que el usuario pueda plantear dudas en lenguaje natural sobre las condiciones previstas del spot y recibir orientación basada en los datos activos.</div>

<h3>2.2. Requisitos Visuales (RV)</h3>
<div class="req-box"><span class="req-id">RV-01: Diseño Mobile First en una columna</span><br>Disposición vertical pensada para usarse con una mano desde el móvil, con botones amplios (mínimo 48 px) y scroll limpio hacia la webcam y el pie de página.</div>
<div class="req-box"><span class="req-id">RV-02: Gráficos circulares en lugar de tablas densas</span><br>Sustitución de tablas numéricas complejas por un indicador circular («quesito») y tarjetas individuales limpias.</div>
<div class="req-box"><span class="req-id">RV-03: Alta legibilidad bajo luz solar directa</span><br>Tipografías grandes, cifras destacadas en negrita y alto contraste sobre fondos claros pastel para lectura en la arena.</div>
<div class="req-box"><span class="req-id">RV-04: Código de color semafórico universal</span><br>Uso consistente de verde esmeralda (<em>Ideal</em>), ámbar (<em>Precaución</em>) y rojo coral (<em>No apto</em> / alertas en directo).</div>

<h3>2.3. Requisitos Técnicos (RT)</h3>
<div class="req-box"><span class="req-id">RT-01: Aplicación web adaptable sin instalación</span><br>Acceso directo desde navegador móvil o escritorio sin descarga en tiendas de aplicaciones.</div>
<div class="req-box"><span class="req-id">RT-02: Integración con APIs públicas abiertas (Open-Meteo)</span><br>Consumo desde servidor de los endpoints gratuitos Weather API y Marine API sin necesidad de licencias ni claves de pago.</div>
<div class="req-box"><span class="req-id">RT-03: Caché persistente en base de datos MySQL</span><br>Almacenamiento horario en MySQL (refresco automático si los datos superan 30 minutos) para acelerar la carga y tolerar cortes temporales de la API externa.</div>
<div class="req-box"><span class="req-id">RT-04: Arquitectura MVC en servidor (Laravel 13)</span><br>Cálculo de idoneidad y gestión de sesiones centralizados en PHP en el servidor, usando vistas Blade con JavaScript puntual para transiciones fluidas.</div>
<div class="req-box"><span class="req-id">RT-05: Tiempo de respuesta optimizado</span><br>Carga inicial de la pantalla principal inferior a 3 segundos en conexión móvil 4G gracias a la caché local en base de datos.</div>
<div class="req-box"><span class="req-id">RT-06: Compatibilidad y resolución mínima</span><br>Soporte completo para las últimas versiones de Chrome, Safari y Firefox, con diseño adaptado desde anchos mínimos de 360 px en móvil hasta escritorio.</div>

<h3>2.4. Requisitos Legales (RL)</h3>
<div class="req-box"><span class="req-id">RL-01: Descargo de responsabilidad náutica</span><br>Aviso visible en el botón de ayuda <code>[?]</code> y en el pie de página indicando que las previsiones son orientativas y la seguridad en el mar depende siempre del usuario.</div>
<div class="req-box"><span class="req-id">RL-02: Protección de datos y seguridad (RGPD)</span><br>Cifrado seguro de contraseñas (Bcrypt/Argon2) y recogida mínima de datos personales.</div>
<div class="req-box"><span class="req-id">RL-03: Página dedicada de Política de Privacidad y Aviso Legal</span><br>Enlace permanente desde el footer hacia una página legal completa detallando el tratamiento de datos, cookies de sesión y responsabilidades (ver Anexo A7).</div>

<h3>2.5. Matriz de Priorización (MoSCoW)</h3>
<table>
  <thead>
    <tr><th style="width: 18%;">Nivel</th><th style="width: 30%;">Requisitos incluidos</th><th>Justificación</th></tr>
  </thead>
  <tbody>
    <tr><td><span class="badge-must">Must Have</span></td><td><strong>RF-01..RF-04, RV-01..RV-04, RT-01..RT-04, RL-01..RL-03</strong></td><td>Núcleo operativo de SeaSpot: consulta de spots, previsión horaria, semáforo visual, caché en servidor y cumplimiento legal básico.</td></tr>
    <tr><td><span class="badge-should">Should Have</span></td><td><strong>RF-05, RF-06, RF-07, RF-08, RT-05, RT-06</strong></td><td>Webcams, perfil con preferencias, filtro de deportes, chatbot de consulta rápida y objetivos de rendimiento/compatibilidad.</td></tr>
    <tr><td><span class="badge-could">Could Have</span></td><td><strong>Modo oscuro, tablón comunitario de avisos</strong></td><td>Mejoras previstas para ampliaciones posteriores tras consolidar el MVP.</td></tr>
    <tr><td><span class="badge-wont">Won't Have</span></td><td><strong>Pasarelas de pago y venta online</strong></td><td>Fuera del alcance de la plataforma gratuita de previsión.</td></tr>
  </tbody>
</table>

<h2 id="sec-3">3. Diseño Previo Esquemático (Mapa Web y Wireframes)</h2>

<h3>3.1. Mapa Web y Navegación</h3>
<p>La arquitectura de navegación de SeaSpot se organiza alrededor de una pantalla principal dinámica, complementada por los accesos en cabecera y pie de página:</p>
<ul>
  <li><strong>Cabecera (Header):</strong> incluye el logotipo y marca <strong>SeaSpot</strong>, botón de acceso al asistente Chatbot, botón de ayuda y descargo marítimo '?', y el botón de Perfil de Usuario (para iniciar sesión, registrarse o editar nombre, foto de perfil y las preferencias de deporte y playa guardadas en el perfil).</li>
  <li><strong>Bloque Principal (Spot Activo):</strong> muestra el selector de deporte, el indicador circular («quesito») de viabilidad, el selector horario (<em>Ahora, +4h, +8h, +24h</em>), el selector de playa y las tarjetas con viento, rachas, altura de ola, período, temperatura del aire y temperatura del agua.</li>
  <li><strong>Zona Inferior con Scroll (Webcam, Otras Playas y Footer):</strong> para no recargar la pantalla inicial en móvil, la <strong>webcam en directo</strong> se ubica inmediatamente debajo de las tarjetas métricas al hacer scroll, seguida de las tarjetas compactas del resto de playas monitorizadas y del <strong>pie de página (footer)</strong> con copyright, enlace a la Política Legal y redes sociales.</li>
</ul>
<p><em>(Pendiente de insertar aquí la imagen definitiva del Mapa Web actualizado).</em></p>

<h3>3.2. Wireframes y Mockups Esquemáticos (Móvil y PC)</h3>
<p><em>(Pendiente de insertar las capturas definitivas de los wireframes/mockups móvil alargado y PC tras el ajuste final, junto con su justificación Mobile First).</em></p>

<h2 id="sec-4">4. Propuesta Visual (Paleta, Tipografía, Logo y Mockups)</h2>

<h3>4.1. Referencias e Inspiración Visual</h3>
<ul>
  <li><strong>Windy.com:</strong> inspiración en la orientación cardinal intuitiva del viento y lectura rápida por iconos.</li>
  <li><strong>Apple Weather / Marine Cards:</strong> diseño modular en tarjetas limpias de esquinas redondeadas para aislar cada magnitud meteorológica bajo luz solar.</li>
  <li><strong>Open-Meteo &amp; Puertos del Estado:</strong> rigor en unidades técnicas (nudos, altura significativa de ola, período en segundos).</li>
</ul>

<h3>4.2. Paleta de Colores y Muestras</h3>
<table>
  <thead>
    <tr><th style="width: 12%; text-align: center;">Muestra</th><th style="width: 22%;">Color / Tono</th><th style="width: 18%;">Código HEX</th><th>Función y Uso en SeaSpot</th></tr>
  </thead>
  <tbody>
    <tr><td style="text-align: center;"><span class="color-swatch" style="background-color: #0284C7;"></span></td><td><strong>Azul Océano</strong></td><td><code>#0284C7</code></td><td>Color principal de marca: botones activos, filtros seleccionados y enlaces.</td></tr>
    <tr><td style="text-align: center;"><span class="color-swatch" style="background-color: #0F172A;"></span></td><td><strong>Azul Marino Oscuro</strong></td><td><code>#0F172A</code></td><td>Textos principales, cifras de datos e iconos de alto contraste.</td></tr>
    <tr><td style="text-align: center;"><span class="color-swatch" style="background-color: #EBF7FC;"></span></td><td><strong>Celeste Niebla / Blanco</strong></td><td><code>#EBF7FC</code> / <code>#FFFFFF</code></td><td>Fondos suaves y tarjetas limpias pensadas para lectura en exteriores.</td></tr>
    <tr><td style="text-align: center;"><span class="color-swatch" style="background-color: #10B981;"></span></td><td><strong>Verde Esmeralda</strong></td><td><code>#10B981</code></td><td>Estado <em>Ideal</em> en el semáforo y puntos de actualización en vivo.</td></tr>
    <tr><td style="text-align: center;"><span class="color-swatch" style="background-color: #F59E0B;"></span></td><td><strong>Ámbar / Arena</strong></td><td><code>#F59E0B</code> / <code>#FED7AA</code></td><td>Estado <em>Precaución</em> en condiciones intermedias.</td></tr>
    <tr><td style="text-align: center;"><span class="color-swatch" style="background-color: #EF4444;"></span></td><td><strong>Rojo Coral</strong></td><td><code>#EF4444</code></td><td>Estado <em>No apto</em>, alertas críticas e indicador <code>● EN DIRECTO</code>.</td></tr>
  </tbody>
</table>

<h3>4.3. Tipografías e Iconografía</h3>
<p>Se emplean fuentes sans-serif geométricas de alta legibilidad (<strong>Inter / Outfit / Segoe UI</strong>) con números bien proporcionados para lectura rápida en exteriores:</p>
<div style="background-color: #f8fafc; border: 1px solid #cbd5e1; border-radius: 8px; padding: 12px 16px; margin: 10px 0;">
  <div style="background-color: #ffffff; border: 1px solid #e2e8f0; border-radius: 6px; padding: 8px 12px; margin-bottom: 8px;">
    <span style="font-size: 1.25em; font-weight: 800; color: #0f172a;">Platja de Piles — 82% Ideal (Kitesurf)</span><br>
    <span style="font-size: 0.76em; color: #64748b;">[Titular principal en Inter / Outfit Bold 700–800]</span>
  </div>
  <div style="background-color: #ffffff; border: 1px solid #e2e8f0; border-radius: 6px; padding: 8px 12px; margin-bottom: 8px; font-family: 'Consolas', 'Segoe UI', monospace; font-size: 1.02em; font-weight: 700; color: #0369a1;">
    18 kts NNE (Rachas 22 kts) &nbsp;|&nbsp; 1.2 m (8 s) &nbsp;|&nbsp; Agua 21 °C &nbsp;|&nbsp; Aire 23 °C<br>
    <span style="font-size: 0.74em; font-family: 'Segoe UI', sans-serif; font-weight: 400; color: #64748b;">[Cifras clave en semibold de alto contraste para lectura bajo el sol]</span>
  </div>
  <div style="background-color: #ffffff; border: 1px solid #e2e8f0; border-radius: 6px; padding: 8px 12px; font-size: 0.88em; color: #334155;">
    <em>«Condiciones óptimas para la navegación. Viento térmico constante sin rachas peligrosas.»</em><br>
    <span style="font-size: 0.76em; color: #64748b;">[Texto de cuerpo en Inter Regular 400]</span>
  </div>
</div>

<h3>4.4. Estudio del Logotipo (4 Variaciones) y Mockups a Color</h3>
<p><em>(Pendiente de insertar las 4 variantes vectoriales del logotipo SeaSpot —apaisado, cuadrado, una tinta B/N y favicon— y los mockups finales a color de móvil y PC).</em></p>

<div class="pagina-apaisada">
<h2 id="sec-5" style="margin-top: 0;">5. Estimación Temporal (Diagrama de Gantt)</h2>
<p>Planificación por semanas del proyecto <strong>SeaSpot</strong> cubriendo desde la fase de estudio previo (Sprint 0 y Sprint 1) hasta el desarrollo técnico, pruebas y despliegue final:</p>
<div class="diagrama-contenedor">
  <img src="../../Sprint0/multimedia/diagramaGantt.png" alt="Diagrama de Gantt del Proyecto SeaSpot" style="max-width: 100%; max-height: 155mm; width: auto; border: 1px solid #cbd5e1; border-radius: 8px;">
</div>
</div>

<h2 id="sec-6">6. Presupuesto (Desarrollo Inicial y Gastos Recurrentes)</h2>
<p><em>(Pendiente de completar: Presupuesto 1 Setup Inicial y Presupuesto 2 Gastos Anuales, con datos emisor/cliente, base imponible y 21% IVA).</em></p>

<h2 id="anexo">Anexo. Documentación de Retos Técnicos y Referencias</h2>

<h3 id="anexo-1">A1. Preparación de Entrevista y Sitios de Referencia</h3>
<p><em>(Pendiente de completar: resumen de preparación de entrevista y webs de referencia del Sprint 0).</em></p>

<h3 id="anexo-2">A2. Repositorio Git: Enlace y Estructura (DaW)</h3>
<p><em>(Pendiente de completar: enlace al repositorio, ramas y estructura de carpetas).</em></p>

<h3 id="anexo-3">A3. Hosting y Despliegue de Prueba (Reto 3 DAW)</h3>
<p><em>(Pendiente de completar: resumen de comparativa, InfinityFree + MySQL y capturas clave del Reto 3).</em></p>

<h3 id="anexo-4">A4. Fuentes de Datos, Modelo ER y Arquitectura (Reto 4 DWES)</h3>
<p><em>(Pendiente de completar: análisis de Open-Meteo, las 4 tablas definitivas, DiagramaER_Sprint1.png y Laravel Blade).</em></p>

<h3 id="anexo-5">A5. Análisis de Vistas e Interacciones de Usuario</h3>
<p><em>(Pendiente de completar: listado de vistas de SeaSpot —Landing, Login/Registro, Perfil, Política Legal, Modal Ayuda/Chatbot— y sus interacciones).</em></p>

<h3 id="anexo-6">A6. Software Utilizado y Bibliografía</h3>
<p><em>(Pendiente de completar: herramientas empleadas y enlaces de inspiración/documentación).</em></p>

<h3 id="anexo-7">A7. Política de Privacidad y Aviso Legal</h3>
<p><em>(Pendiente de completar: texto legal completo de SeaSpot).</em></p>

</div>
