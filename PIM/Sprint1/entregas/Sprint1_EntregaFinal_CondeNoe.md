<style>
  @import url('https://fonts.googleapis.com/css2?family=Lobster+Two:wght@700&display=swap');
  @page {
    size: A4 portrait;
    margin: 14mm 15mm 16mm 15mm;
    @bottom-left {
      content: "SeaSpot — Estudio de Aplicación (Sprint 1)";
      font-family: 'Segoe UI', Arial, sans-serif;
      font-size: 8pt;
      color: #64748b;
    }
    @bottom-right {
      content: "Página " counter(page) " de " counter(pages);
      font-family: 'Segoe UI', Arial, sans-serif;
      font-size: 8pt;
      color: #475569;
      font-weight: 600;
    }
  }
  @page :first {
    margin: 0 !important;
    @bottom-left { content: none; }
    @bottom-right { content: none; }
  }
  @page landscapePage {
    size: A4 landscape;
    margin: 12mm 14mm 15mm 14mm;
    @bottom-left {
      content: "SeaSpot — Estudio de Aplicación (Sprint 1)";
      font-family: 'Segoe UI', Arial, sans-serif;
      font-size: 8pt;
      color: #64748b;
    }
    @bottom-right {
      content: "Página " counter(page) " de " counter(pages);
      font-family: 'Segoe UI', Arial, sans-serif;
      font-size: 8pt;
      color: #475569;
      font-weight: 600;
    }
  }
  * {
    box-sizing: border-box;
  }
  html, body {
    font-family: 'Segoe UI', 'Inter', Arial, Helvetica, sans-serif;
    line-height: 1.5;
    color: #0f172a;
    margin: 0;
    padding: 0;
    background-color: #ffffff;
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
    top: 90px;
    left: 9%;
    width: 82%;
    z-index: 2;
    display: flex;
    flex-direction: column;
    align-items: center;
  }
  .portada-logo {
    width: 265px;
    height: 265px;
    margin-bottom: 14px;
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
    font-family: 'Lobster Two', 'Segoe UI', cursive, sans-serif;
    font-size: 2.8em;
    font-weight: 700;
    color: #0f172a;
    letter-spacing: 0.01em;
    line-height: 1.15;
    margin: 0;
  }
  .portada-titulo-doc {
    display: block;
    font-family: 'Segoe UI', 'Inter', Arial, Helvetica, sans-serif;
    font-size: 0.62em;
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
    padding: 16px 24px;
    margin-top: 6px;
  }
  .indice-box h2 {
    margin-top: 0;
    margin-bottom: 8px;
    border-bottom: none;
    color: #0369a1;
    font-size: 1.32em;
  }
  .indice-lista {
    list-style: none;
    padding: 0;
    margin: 6px 0 0 0;
  }
  .indice-lista li {
    margin: 3px 0;
    font-size: 0.86em;
    border-bottom: 1px dashed #cbd5e1;
    padding-bottom: 2px;
  }
  .indice-lista li.sub {
    padding-left: 18px;
    font-size: 0.81em;
    border-bottom: 1px dotted #e2e8f0;
  }
  .indice-lista li.sub a {
    font-weight: 400;
    color: #334155;
  }
  .indice-lista a {
    color: #0f172a;
    text-decoration: none;
    font-weight: 600;
    display: flex;
    justify-content: space-between;
    align-items: baseline;
  }
  .indice-lista .pag {
    color: #0369a1;
    font-weight: 600;
    margin-left: 12px;
    white-space: nowrap;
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
  thead {
    display: table-header-group;
  }
  p, li {
    orphans: 3;
    widows: 3;
  }
  p, li, blockquote {
    page-break-inside: avoid;
    break-inside: avoid;
  }
  .no-break {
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
    width: 100%;
    max-width: 100%;
    padding: 0;
    box-sizing: border-box;
  }
  .mapa-grid-apaisado {
    display: flex;
    gap: 16px;
    align-items: flex-start;
    width: 100%;
    margin-top: 10px;
  }
  .mapa-col-texto {
    flex: 0 0 32%;
    min-width: 0;
    font-size: 0.88em;
  }
  .mapa-col-texto ul {
    padding-left: 18px;
    margin: 0;
  }
  .mapa-col-texto li {
    margin-bottom: 8px;
    line-height: 1.45;
  }
  .mapa-col-img {
    flex: 1 1 68%;
    min-width: 0;
    text-align: center;
  }
  .mapa-col-img img {
    max-width: 100%;
    height: auto;
    max-height: 138mm;
    object-fit: contain;
    border: 1px solid #cbd5e1;
    border-radius: 8px;
    display: block;
  }
  .diagrama-contenedor {
    text-align: center;
    margin: 12px 0;
    width: 100%;
    max-width: 100%;
    page-break-inside: avoid;
    break-inside: avoid;
  }
  .diagrama-contenedor img {
    max-width: 100%;
    height: auto;
    max-height: 140mm;
    object-fit: contain;
    border: 1px solid #cbd5e1;
    border-radius: 8px;
    display: block;
    margin: 0 auto;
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
    html, body { width: auto; max-width: none; overflow: visible; }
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
      <span class="portada-titulo-doc">Estudio Completo de la Aplicación</span>
    </h1>
    <div class="linea-fina"></div>
    <p class="portada-subtitulo">Sprint 1 – Entregable Final<br>Especificaciones, Propuesta Visual, Planificación, Presupuesto y Anexos</p>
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
      <li><a href="#sec-1"><span>1. Introducción y Público Objetivo</span><span class="pag">3</span></a></li>
      <li><a href="#sec-2"><span>2. Listado de Especificaciones (Funcionales, Técnicas y Legales)</span><span class="pag">4</span></a></li>
      <li class="sub"><a href="#sec-2"><span>2.1. Requisitos Funcionales (RF) y 2.2. Requisitos Visuales (RV)</span><span class="pag">4</span></a></li>
      <li class="sub"><a href="#sec-2"><span>2.3. Requisitos Técnicos (RT)</span><span class="pag">5</span></a></li>
      <li class="sub"><a href="#sec-2"><span>2.4. Requisitos Legales (RL) y 2.5. Matriz de Priorización (MoSCoW)</span><span class="pag">6</span></a></li>
      <li><a href="#sec-3"><span>3. Diseño Previo Esquemático (Mapa Web y Wireframes)</span><span class="pag">7</span></a></li>
      <li class="sub"><a href="#sec-3"><span>3.1. Mapa Web y Navegación</span><span class="pag">7</span></a></li>
      <li class="sub"><a href="#sec-3"><span>3.2. Wireframes Esquemáticos (Móvil y PC)</span><span class="pag">8</span></a></li>
      <li><a href="#sec-4"><span>4. Propuesta Visual (Paleta, Tipografía, Logo y Mockups)</span><span class="pag">10</span></a></li>
      <li class="sub"><a href="#sec-4"><span>4.1. Referencias e Inspiración Visual y 4.2. Paleta de Colores</span><span class="pag">10</span></a></li>
      <li class="sub"><a href="#sec-4"><span>4.3. Tipografías e Iconografía y 4.4. Estudio del Logotipo</span><span class="pag">11</span></a></li>
      <li class="sub"><a href="#sec-4"><span>4.4.1. Mockups Finales a Color (Móvil Mobile First y Escritorio)</span><span class="pag">12</span></a></li>
      <li><a href="#sec-5"><span>5. Estimación Temporal (Diagrama de Gantt)</span><span class="pag">13</span></a></li>
      <li><a href="#sec-6"><span>6. Presupuesto (Desarrollo Inicial y Gastos Recurrentes)</span><span class="pag">14</span></a></li>
      <li class="sub"><a href="#sec-6"><span>6.1. Presupuesto 1 — Desarrollo y Setup Inicial (Pago único)</span><span class="pag">14</span></a></li>
      <li class="sub"><a href="#sec-6"><span>6.2. Presupuesto 2 — Gastos Recurrentes Anuales y Condiciones</span><span class="pag">15</span></a></li>
      <li><a href="#anexo"><span>Anexo. Documentación de Retos Técnicos y Referencias</span><span class="pag">16</span></a></li>
      <li class="sub"><a href="#anexo-1"><span>A1. Preparación de Entrevista y Sitios de Referencia</span><span class="pag">17</span></a></li>
      <li class="sub"><a href="#anexo-2"><span>A2. Repositorio Git: Enlace y Estructura</span><span class="pag">18</span></a></li>
      <li class="sub"><a href="#anexo-3"><span>A3. Hosting y Despliegue de Prueba</span><span class="pag">19</span></a></li>
      <li class="sub"><a href="#anexo-4"><span>A4. Fuentes de Datos, Modelo ER y Arquitectura</span><span class="pag">20</span></a></li>
      <li class="sub" style="padding-left: 34px;"><a href="#anexo-4"><span>A4.1. Análisis de Fuentes de Datos y Formatos (Open-Meteo JSON)</span><span class="pag">20</span></a></li>
      <li class="sub" style="padding-left: 34px;"><a href="#anexo-4"><span>A4.2. Modelo Entidad-Relación y Paso a Tablas (MySQL 8)</span><span class="pag">21</span></a></li>
      <li class="sub" style="padding-left: 34px;"><a href="#anexo-4"><span>A4.3. Decisión de Arquitectura: Laravel 13 con Vistas Blade</span><span class="pag">25</span></a></li>
      <li class="sub"><a href="#anexo-5"><span>A5. Análisis de Vistas e Interacciones de Usuario</span><span class="pag">26</span></a></li>
      <li class="sub"><a href="#anexo-6"><span>A6. Software Utilizado y Bibliografía</span><span class="pag">27</span></a></li>
      <li class="sub"><a href="#anexo-7"><span>A7. Política de Privacidad, Aviso Legal y Cookies</span><span class="pag">28</span></a></li>
    </ul>
  </div>
</div>

<!-- ==================== CONTENIDO ==================== -->
<h2 id="sec-1">1. Introducción y Público Objetivo</h2>
<p>Quien practica deportes náuticos en la costa de la Safor y la Marina Alta (kitesurf, windsurf, surf, paddle surf o natación en aguas abiertas) depende totalmente del viento y del estado del mar. Hoy en día, para decidir si salir al agua, hay que consultar varias webs por separado (Windy, Windguru, AEMET) llenas de tablas numéricas complicadas de leer en la playa a pleno sol.</p>
<p>Por encargo de <strong>Quique Savall</strong> (<em>Dunes Kite Piles / Gandia Surf</em>), planteamos <strong>SeaSpot</strong>. Es una aplicación web pensada primero para móvil (<em>Mobile First</em>) que junta los datos meteorológicos y marítimos de Open-Meteo (Weather &amp; Marine API) y los resume en un <strong>semáforo visual (Ideal, Precaución, No apto)</strong> con un gráfico circular porcentual («quesito»). De salida cubrirá los spots de <strong>Platja de Piles, Gandia y Dénia</strong>.</p>
<p><strong>Sobre la navegación y el nombre:</strong> SeaSpot funciona en una <strong>única pantalla principal dinámica</strong> donde los datos cambian al vuelo según la playa, el deporte y la hora que elijas. Aparte de esa vista, solo tiene las pantallas de Acceso/Perfil de usuario y la de Política Legal. En cuanto a la marca, durante la búsqueda previa vimos que ya existe en Brasil una app llamada <em>SeaSpot</em>, aunque no opera en España. Para el proyecto académico mantenemos el nombre, teniendo claro que en un lanzamiento comercial habría que registrar un dominio propio.</p>
<p><strong>Público objetivo:</strong></p>
<ul>
  <li><strong>Deportistas náuticos:</strong> gente que quiere saber en pocos segundos si merece la pena bajar a la playa y montar el equipo.</li>
  <li><strong>Escuelas y monitores:</strong> instructores que organizan clases y necesitan revisar ventanas seguras a 4h, 8h y 24h vista.</li>
  <li><strong>Bañistas y usuarios de playa:</strong> personas que simplemente quieren mirar la temperatura del agua y del aire, el oleaje o la webcam en directo.</li>
</ul>

<h2 id="sec-2" style="page-break-before: always; break-before: page;">2. Listado de Especificaciones (Funcionales, Técnicas y Legales)</h2>

<h3>2.1. Requisitos Funcionales (RF)</h3>
<div class="req-box"><span class="req-id">RF-01: Selección del spot costero</span><br>El usuario puede elegir entre las playas disponibles (Platja de Piles, Gandia y Dénia) para cargar sus datos y previsiones en pantalla.</div>
<div class="req-box"><span class="req-id">RF-02: Consulta de condiciones actuales (viento y mar)</span><br>Muestra al momento la velocidad del viento en nudos, dirección, rachas máximas, altura de ola, período en segundos y temperatura del agua y del aire usando Open-Meteo.</div>
<div class="req-box"><span class="req-id">RF-03: Previsión meteorológica por franjas horarias (Ahora, +4h, +8h y +24h)</span><br>Permite cambiar la franja horaria para ver cómo evolucionan el viento y el oleaje a 4, 8 y 24 horas vista sin recargar toda la web.</div>
<div class="req-box"><span class="req-id">RF-04: Semáforo de viabilidad por modalidad deportiva</span><br>Gráfico circular (de 0% a 100%) que resume el estado en tres niveles (<em>Ideal</em>, <em>Precaución</em> y <em>No apto</em>) comparando los datos actuales con los límites de cada deporte.</div>
<div class="req-box"><span class="req-id">RF-05: Visualización de webcams en directo</span><br>Cada playa incluye acceso directo a su webcam para comprobar cómo está el mar de verdad antes de salir de casa.</div>
<div class="req-box"><span class="req-id">RF-06: Guardado de perfil, deporte y spot preferido</span><br>Los usuarios registrados pueden editar su perfil (nombre, foto opcional y contraseña) y dejar guardados su deporte y playa favoritos para que salgan por defecto al entrar.</div>
<div class="req-box"><span class="req-id">RF-07: Filtro rápido por modalidad deportiva</span><br>Botones visibles en la parte superior para cambiar entre Kitesurf, Windsurf, Surf, Paddle Surf y Natación en aguas abiertas, recalculando el semáforo al momento.</div>
<div class="req-box"><span class="req-id">RF-08: Asistente conversacional (Chatbot)</span><br>Botón de consulta rápida para preguntar dudas sencillas sobre la previsión de ese día y recibir una respuesta basada en los datos del spot activo.</div>

<h3>2.2. Requisitos Visuales (RV)</h3>
<div class="req-box"><span class="req-id">RV-01: Diseño Mobile First en una columna</span><br>Diseño vertical pensado para manejarlo con una mano desde el móvil, con botones grandes (mínimo 48 px) y scroll limpio hacia la webcam y el pie de página.</div>
<div class="req-box"><span class="req-id">RV-02: Gráficos circulares en lugar de tablas densas</span><br>En vez de tablas llenas de números, usamos un indicador circular («quesito») y tarjetas individuales fáciles de leer.</div>
<div class="req-box"><span class="req-id">RV-03: Alta legibilidad bajo luz solar directa</span><br>Letras grandes, números marcados en negrita y buen contraste sobre fondos claros para que la pantalla se lea bien al sol en la arena.</div>
<div class="req-box"><span class="req-id">RV-04: Código de color semafórico universal</span><br>Colores claros que todo el mundo entiende: verde (<em>Ideal</em>), ámbar (<em>Precaución</em>) y rojo (<em>No apto</em> o avisos en directo).</div>

<h3>2.3. Requisitos Técnicos (RT)</h3>
<div class="req-box"><span class="req-id">RT-01: Aplicación web adaptable sin instalación</span><br>Se abre directamente desde el navegador del móvil o del ordenador, sin tener que instalar nada desde tiendas de apps.</div>
<div class="req-box"><span class="req-id">RT-02: Conexión con APIs gratuitas (Open-Meteo)</span><br>El servidor consulta los endpoints abiertos Weather API y Marine API sin necesitar licencias ni claves de pago.</div>
<div class="req-box"><span class="req-id">RT-03: Caché en base de datos MySQL</span><br>Las previsiones se guardan en MySQL y se refrescan si pasan más de 30 minutos. Así la web carga más rápido y sigue funcionando si la API externa falla un momento.</div>
<div class="req-box"><span class="req-id">RT-04: Arquitectura MVC en servidor (Laravel 13)</span><br>El cálculo del semáforo y las sesiones se gestionan en el servidor con PHP (Laravel 13) y vistas Blade, usando JavaScript solo para hacer más fluida la interfaz.</div>
<div class="req-box"><span class="req-id">RT-05: Tiempo de respuesta optimizado</span><br>La pantalla principal debe cargar en menos de 3 segundos con conexión móvil 4G gracias a la caché guardada en la base de datos.</div>
<div class="req-box"><span class="req-id">RT-06: Compatibilidad y resolución mínima</span><br>Funcionamiento correcto en las últimas versiones de Chrome, Safari y Firefox, adaptado desde móviles de 360 px de ancho hasta pantallas de escritorio.</div>

<h3>2.4. Requisitos Legales (RL)</h3>
<div class="req-box"><span class="req-id">RL-01: Descargo de responsabilidad náutica</span><br>Aviso visible en el botón de ayuda <strong>[?]</strong> y en el pie de página indicando que las previsiones son orientativas y la seguridad en el mar depende siempre del usuario.</div>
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

<div style="page-break-before: always; break-before: page; page-break-inside: avoid; break-inside: avoid;">
<h2 id="sec-3" style="margin-top: 0;">3. Diseño Previo Esquemático (Mapa Web y Wireframes)</h2>

<h3>3.1. Mapa Web y Navegación</h3>
<p>El mapa de navegación de SeaSpot, generado con <strong>Mermaid</strong>, parte de una sola pantalla principal dinámica donde la información cambia según la playa, el deporte y la hora elegida, agilizando el uso en móvil.</p>
<div style="display: flex; gap: 16px; align-items: flex-start; width: 100%; margin-top: 8px;">
  <div style="flex: 0 0 44%; min-width: 0; font-size: 0.88em; line-height: 1.45;">
    <ul style="padding-left: 16px; margin: 0;">
      <li style="margin-bottom: 10px;"><strong>Cabecera (Header):</strong> barra superior fija con el logo <strong>SeaSpot</strong>, botón del Chatbot, botón de ayuda <strong>[?]</strong> con el aviso marítimo y acceso al perfil (login, registro y preferencias favoritas de deporte y playa).</li>
      <li style="margin-bottom: 10px;"><strong>Bloque Principal (Spot Activo):</strong> concentra los datos de Open-Meteo (cacheados en MySQL): selector de deporte, gráfico circular («quesito»), franjas horarias (<em>Ahora, +4h, +8h, +24h</em>), selector de playa y seis tarjetas (viento, rachas, ola, período, aire y agua).</li>
      <li><strong>Zona Inferior con Scroll (Webcam, Otras Playas y Footer):</strong> la <strong>webcam en directo</strong> queda bajo las tarjetas para no saturar la vista inicial, seguida de tarjetas rápidas de otras playas (Gandia, Dénia) y del <strong>pie de página (footer)</strong> con copyright, Política Legal y redes sociales.</li>
    </ul>
  </div>
  <div style="flex: 1 1 56%; min-width: 0; text-align: center;">
    <img src="../multimedia/DiagramaMapa_vertical.png" alt="Mapa de Navegación de SeaSpot" style="max-width: 100%; max-height: 158mm; width: auto; height: auto; display: block; margin: 0 auto; border: 1px solid #cbd5e1; border-radius: 8px;">
  </div>
</div>
</div>

<div style="page-break-before: always; break-before: page; page-break-inside: avoid; break-inside: avoid;">
<h3>3.2. Wireframes Esquemáticos (Móvil y PC)</h3>
<p>Estos esquemas muestran la estructura básica de SeaSpot antes de meter colores ni diseño gráfico. Se han planteado primero para móvil (<em>Mobile First</em>): botones táctiles amplios (mínimo 48 px), lectura vertical con una sola mano y cifras grandes para verlas bien al sol. Las vistas secundarias de acceso (login/registro) y perfil de usuario se plantean en esta fase como formularios simples, ampliables en versiones posteriores. Después se adaptó a escritorio en dos columnas para evitar scroll innecesario.</p>

<div style="display: flex; gap: 20px; align-items: flex-start; padding: 8px 0;">
  <!-- Columna izquierda: Wireframe Móvil -->
  <div style="flex: 0 0 34%; min-width: 0; text-align: center;">
    <h4 style="text-align: center; margin-top: 0; margin-bottom: 6px; font-size: 0.9em; color: #0369a1;">Wireframe — Vista Móvil</h4>
    <img src="../multimedia/wireframe_mobile_sprint1.jpg"
         alt="Wireframe vista móvil SeaSpot"
         style="max-width: 100%; max-height: 192mm; width: auto; height: auto; border: 1px solid #cbd5e1; border-radius: 6px; box-shadow: 0 2px 6px rgba(0,0,0,0.08); display: block; margin: 0 auto;" />
  </div>

  <!-- Columna derecha: Tabla de componentes móvil -->
  <div style="flex: 1 1 66%; min-width: 0;">
    <h4 style="margin-top: 0; margin-bottom: 6px; font-size: 0.9em; color: #0369a1;">Estructura de Componentes (Vista Móvil)</h4>
    <p style="font-size: 0.84em; margin-top: 0; margin-bottom: 8px;">Disposición vertical pensada para consulta rápida a pie de playa con una sola mano:</p>
    <table style="margin-top: 4px; font-size: 0.8em; width: 100%; border-collapse: collapse;">
      <thead>
        <tr>
          <th style="width: 30%;">Zona / Bloque</th>
          <th>Elementos y Función</th>
        </tr>
      </thead>
      <tbody>
        <tr><td><strong>Cabecera (AppBar)</strong></td><td>Logotipo + marca <em>SeaSpot</em> y accesos rápidos a ajustes y perfil de usuario.</td></tr>
        <tr><td><strong>Selector de modalidad</strong></td><td>Pestañas táctiles horizontales (<em>Kitesurf, Windsurf, Surf</em>) para recalcular el semáforo.</td></tr>
        <tr><td><strong>Panel de estado actual</strong></td><td>Indicador circular de viabilidad en tiempo real para el spot activo (<em>Platja de Piles</em>).</td></tr>
        <tr><td><strong>Selector horario y spot</strong></td><td>Filtro temporal (<em>Ahora, +4h, +8h, +24h</em>) y desplegable para cambiar de playa.</td></tr>
        <tr><td><strong>Rejilla de 6 métricas</strong></td><td>Tarjetas 2×3 con Viento, Rachas, Altura de Olas, Periodo, Temp. Aire y Temp. Agua.</td></tr>
        <tr><td><strong>Webcam en directo</strong></td><td>Contenedor multimedia con etiqueta ● EN DIRECTO para comprobación visual del mar.</td></tr>
        <tr><td><strong>Otras playas</strong></td><td>Listado compacto de spots cercanos (Gandia, Dénia, Oliva) con su porcentaje de viabilidad.</td></tr>
        <tr><td><strong>Pie de página (Footer)</strong></td><td>Copyright, Aviso Legal, Política de Privacidad y enlaces a redes sociales.</td></tr>
      </tbody>
    </table>
  </div>
</div>
</div>

<div style="page-break-before: always; break-before: page; page-break-inside: avoid; break-inside: avoid;">
  <h4 style="text-align: center; margin-top: 0; margin-bottom: 8px; font-size: 0.95em; color: #0369a1;">Wireframe — Vista Desktop (16:9)</h4>
  <img src="../multimedia/wireframe_pc_sprint1.jpg"
       alt="Wireframe vista desktop SeaSpot"
       style="max-width: 100%; max-height: 112mm; width: auto; height: auto; border: 1px solid #cbd5e1; border-radius: 6px; box-shadow: 0 2px 6px rgba(0,0,0,0.08); display: block; margin: 0 auto;" />

  <h4 style="margin-top: 14px; margin-bottom: 6px; font-size: 0.9em; color: #0369a1;">Estructura de Componentes y Decisiones de Diseño (Vista Desktop)</h4>
  <table style="margin-top: 4px; font-size: 0.8em; width: 100%; border-collapse: collapse;">
    <thead>
      <tr>
        <th style="width: 24%;">Zona / Bloque</th>
        <th style="width: 38%;">Elementos incluidos</th>
        <th style="width: 38%;">Decisión de diseño</th>
      </tr>
    </thead>
    <tbody>
      <tr><td><strong>AppBar superior</strong></td><td>Logo, selector de spot (<em>Platja de Piles</em>), pills de modalidad y botones de usuario.</td><td>Navegación fija en una sola barra para aprovechar el ancho de pantalla.</td></tr>
      <tr><td><strong>Columna izquierda</strong></td><td>Semáforo circular, selector horario (<em>Ahora/+4h/+8h/+24h</em>) y 6 tarjetas de métricas.</td><td>Concentra el diagnóstico principal y los datos técnicos sin necesidad de scroll.</td></tr>
      <tr><td><strong>Columna derecha (sup.)</strong></td><td>Contenedor ancho para webcam o mapa interactivo en tiempo real.</td><td>Validación visual inmediata en paralelo a las métricas numéricas.</td></tr>
      <tr><td><strong>Columna derecha (inf.)</strong></td><td>Tarjetas de <em>Otras playas monitorizadas</em> (Gandia, Dénia) con botón <em>Ver spot →</em>.</td><td>Comparativa rápida entre spots cercanos con porcentaje y estado de viabilidad.</td></tr>
      <tr><td><strong>Pie de página (Footer)</strong></td><td>Copyright <em>SeaSpot — Previsión marítima</em>, enlaces legales y redes sociales.</td><td>Cierre limpio alineado en los extremos izquierdo y derecho.</td></tr>
    </tbody>
  </table>
</div>

<h2 id="sec-4" style="page-break-before: always; break-before: page;">4. Propuesta Visual (Paleta, Tipografía, Logo y Mockups)</h2>

<h3>4.1. Referencias e Inspiración Visual</h3>
<ul>
  <li><strong>Windy.com:</strong> referencia para indicar la dirección del viento de forma clara y rápida con flechas e iconos.</li>
  <li><strong>Apple Weather / tarjetas limpias:</strong> uso de tarjetas separadas y con bordes redondeados para no mezclar datos y que se lean fácil al sol.</li>
  <li><strong>Open-Meteo y Puertos del Estado:</strong> referencia para mantener unidades reales que entienden los deportistas (nudos, altura de ola en metros y período en segundos).</li>
</ul>

<h3>4.2. Paleta de Colores y Muestras</h3>
<p style="font-size: 0.9em; margin: 4px 0 8px 0;">Se combinan varios tonos azules y turquesa relacionados con el mar (para fondos suaves, cabeceras, olas y acentos) con los colores objetivos de señalización del semáforo para decidir en segundos:</p>
<table style="font-size: 0.85em; margin: 8px 0;">
  <thead>
    <tr><th style="width: 14%; text-align: center; padding: 5px 8px;">Muestra</th><th style="width: 24%; padding: 5px 8px;">Color / Tono</th><th style="width: 20%; padding: 5px 8px;">Código HEX</th><th style="padding: 5px 8px;">Función y Uso en SeaSpot</th></tr>
  </thead>
  <tbody>
    <tr><td style="text-align: center; padding: 5px 8px;"><span class="color-swatch" style="background-color: #0284C7;"></span></td><td style="padding: 5px 8px;"><strong>Azul Océano</strong></td><td style="padding: 5px 8px;"><code>#0284C7</code></td><td style="padding: 5px 8px;">Color principal de marca: botones activos, filtros seleccionados y enlaces.</td></tr>
    <tr><td style="text-align: center; padding: 5px 8px;"><span class="color-swatch" style="background-color: #0369A1;"></span></td><td style="padding: 5px 8px;"><strong>Azul Profundo</strong></td><td style="padding: 5px 8px;"><code>#0369A1</code></td><td style="padding: 5px 8px;">Titulares de sección, iconos de cabecera y estados activos/hover.</td></tr>
    <tr><td style="text-align: center; padding: 5px 8px;"><span class="color-swatch" style="background-color: #7DD3FC;"></span></td><td style="padding: 5px 8px;"><strong>Azul Cielo / Agua</strong></td><td style="padding: 5px 8px;"><code>#7DD3FC</code> / <code>#60A5FA</code></td><td style="padding: 5px 8px;">Bordes suaves de tarjetas, gráficas de fondo y elementos decorativos.</td></tr>
    <tr><td style="text-align: center; padding: 5px 8px;"><span class="color-swatch" style="background-color: #6EE7B7;"></span></td><td style="padding: 5px 8px;"><strong>Turquesa / Mint Aqua</strong></td><td style="padding: 5px 8px;"><code>#6EE7B7</code></td><td style="padding: 5px 8px;">Acento fresco costero en detalles gráficos, ondas y distintivos de agua.</td></tr>
    <tr><td style="text-align: center; padding: 5px 8px;"><span class="color-swatch" style="background-color: #0F172A;"></span></td><td style="padding: 5px 8px;"><strong>Azul Marino Oscuro</strong></td><td style="padding: 5px 8px;"><code>#0F172A</code></td><td style="padding: 5px 8px;">Textos principales y cifras clave con alto contraste al sol.</td></tr>
    <tr><td style="text-align: center; padding: 5px 8px;"><span class="color-swatch" style="background-color: #EBF7FC;"></span></td><td style="padding: 5px 8px;"><strong>Celeste Niebla / Blanco</strong></td><td style="padding: 5px 8px;"><code>#EBF7FC</code> / <code>#FFFFFF</code></td><td style="padding: 5px 8px;">Fondos claros y tarjetas limpias pensadas para lectura en exteriores.</td></tr>
    <tr>
      <td style="text-align: center; padding: 5px 8px; white-space: nowrap;">
        <span class="color-swatch" style="background-color: #10B981; width: 16px;"></span>
        <span class="color-swatch" style="background-color: #F59E0B; width: 16px;"></span>
        <span class="color-swatch" style="background-color: #EF4444; width: 16px;"></span>
      </td>
      <td style="padding: 5px 8px;"><strong>Semáforo de Viabilidad</strong></td>
      <td style="padding: 5px 8px;"><code>#10B981</code> / <code>#F59E0B</code> / <code>#EF4444</code></td>
      <td style="padding: 5px 8px;">Señalización objetiva: Verde (<em>Ideal</em>), Ámbar (<em>Precaución</em>) y Rojo (<em>No apto</em> / En directo).</td></tr>
  </tbody>
</table>

<div class="no-break">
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
</div>

<h3>4.4. Estudio del Logotipo y Mockups a Color</h3>
<p>Respecto a la primera versión, hemos limpiado el logotipo quitando las marcas pequeñas de graduación para que no se empaste en pantallas pequeñas; combina una ola con la rosa de los vientos para reflejar mar y orientación en un vistazo. En la lámina se ven el isotipo, la versión vertical con <strong>SeaSpot</strong>, la versión apaisada para la cabecera (AppBar), el icono de app, el favicon (32x32), la versión B/N y la paleta:</p>
<div class="diagrama-contenedor">
  <img src="../multimedia/logo_seaspot_variantes.jpg" alt="Estudio y Variaciones del Logotipo SeaSpot" style="max-width: 100%; max-height: 120mm; width: auto; border: 1px solid #cbd5e1; border-radius: 8px;">
</div>
<div style="page-break-before: always; break-before: page; page-break-inside: avoid; break-inside: avoid;">
<h3>4.4.1. Mockups Finales a Color (Móvil Mobile First y Escritorio)</h3>
<p>A la izquierda se ve cómo queda la versión móvil siguiendo el diseño <em>Mobile First</em> (una columna con el semáforo, selector horario, las 6 tarjetas de datos, webcam en directo, otras playas y pie de página). A la derecha está la adaptación a escritorio en dos columnas, aprovechando el ancho de pantalla para mostrar datos y webcam a la vez:</p>
<div style="display: flex; gap: 16px; align-items: flex-start; width: 100%; margin-top: 8px;">
  <div style="flex: 0 0 38%; min-width: 0; text-align: center;">
    <img src="../multimedia/mockup_mobile_largo_v2.png" alt="Mockup Móvil SeaSpot" style="max-width: 100%; max-height: 225mm; width: auto; height: auto; border: 1px solid #cbd5e1; border-radius: 8px; display: block; margin: 0 auto;">
  </div>
  <div style="flex: 1 1 62%; min-width: 0; text-align: center;">
    <img src="../multimedia/mockup_pc_sprint1_girado.jpg" alt="Mockup Escritorio SeaSpot" style="max-width: 100%; max-height: 225mm; width: auto; height: auto; border: 1px solid #cbd5e1; border-radius: 8px; display: block; margin: 0 auto;">
  </div>
</div>
</div>

<div style="page-break-before: always; break-before: page; page-break-after: always; break-after: page; page-break-inside: avoid; break-inside: avoid;">
<h2 id="sec-5" style="margin-top: 0;">5. Estimación Temporal (Diagrama de Gantt)</h2>
<p>Planificación por semanas del proyecto <strong>SeaSpot</strong> cubriendo desde la fase de estudio previo (Sprint 0 y Sprint 1) hasta el desarrollo técnico, pruebas y despliegue final:</p>
<div class="diagrama-contenedor">
  <img src="../multimedia/diagramaGantt_girado.png" alt="Diagrama de Gantt del Proyecto SeaSpot" style="max-width: 100%; max-height: 225mm; width: auto; height: auto; border: 1px solid #cbd5e1; border-radius: 8px;">
</div>
</div>

<h2 id="sec-6">6. Presupuesto (Desarrollo Inicial y Gastos Recurrentes)</h2>

<div class="no-break" style="background-color: #f8fafc; border: 1px solid #cbd5e1; border-radius: 6px; padding: 10px 14px; margin-bottom: 12px; font-size: 0.88em;">
  <strong>Presupuesto N.º:</strong> SP-2026-001 &nbsp;|&nbsp; <strong>Fecha:</strong> 27/11/2026 &nbsp;|&nbsp; <strong>Validez:</strong> 30 días naturales<br>
  <strong>Emisor:</strong> Noé Conde Vila (Desarrollo Web Full-Stack — NIF: 00000000X, Gandia, Valencia)<br>
  <strong>Cliente:</strong> Enrique Savall Seguí — <em>Dunes Kite Piles / Gandia Surf</em> (NIF: B00000000, Piles, Valencia)
</div>

<h3>6.1. Presupuesto 1 — Desarrollo y Setup Inicial (Pago único)</h3>
<p>Tarifa aplicada: <strong>35 €/h</strong> para desarrollo técnico y <strong>30 €/h</strong> para análisis, gestión, QA y despliegue —perfil junior/medio acorde a una pyme local. El estudio previo de interfaz y marca queda bonificado al 100&nbsp;%.</p>

<table style="font-size: 0.83em; margin: 8px 0;">
  <thead>
    <tr>
      <th style="padding: 5px 8px;">Bloque / Concepto</th>
      <th style="width: 9%; text-align: center; padding: 5px 8px;">Horas</th>
      <th style="width: 11%; text-align: right; padding: 5px 8px;">€/h</th>
      <th style="width: 18%; text-align: right; padding: 5px 8px;">Importe (sin IVA)</th>
    </tr>
  </thead>
  <tbody>
    <tr style="background-color:#f0f9ff;"><td colspan="4"><strong>Análisis y diseño previo</strong></td></tr>
    <tr><td style="padding-left: 16px;">Reuniones con el cliente y recogida de requisitos</td><td style="text-align: center;">5</td><td style="text-align: right;">30,00 €</td><td style="text-align: right;">150,00 €</td></tr>
    <tr><td style="padding-left: 16px;">Estudio UI/UX, wireframes, mockups y logotipo <em>(valor ref. 420,00 € — bonificado 100&nbsp;%)</em></td><td style="text-align: center;">—</td><td style="text-align: right;">—</td><td style="text-align: right;"><strong>0,00 €</strong></td></tr>
    <tr><td style="padding-left: 16px;">Diseño de base de datos MySQL (4 tablas, migraciones y seeders)</td><td style="text-align: center;">6</td><td style="text-align: right;">35,00 €</td><td style="text-align: right;">210,00 €</td></tr>
    <tr style="background-color:#f0f9ff;"><td colspan="4"><strong>Backend</strong></td></tr>
    <tr><td style="padding-left: 16px;">Integración APIs Open-Meteo (meteorología y oleaje), caché en MySQL y refresco automático</td><td style="text-align: center;">14</td><td style="text-align: right;">35,00 €</td><td style="text-align: right;">490,00 €</td></tr>
    <tr><td style="padding-left: 16px;">Motor de evaluación de idoneidad y semáforo por deporte y franja horaria</td><td style="text-align: center;">10</td><td style="text-align: right;">35,00 €</td><td style="text-align: right;">350,00 €</td></tr>
    <tr><td style="padding-left: 16px;">Sistema de usuarios: registro, login, perfil y preferencias guardadas</td><td style="text-align: center;">10</td><td style="text-align: right;">35,00 €</td><td style="text-align: right;">350,00 €</td></tr>
    <tr><td style="padding-left: 16px;">Chatbot de consulta rápida sobre condiciones del spot <em>(módulo opcional)</em></td><td style="text-align: center;">8</td><td style="text-align: right;">35,00 €</td><td style="text-align: right;">280,00 €</td></tr>
    <tr style="background-color:#f0f9ff;"><td colspan="4"><strong>Frontend</strong></td></tr>
    <tr><td style="padding-left: 16px;">Vistas Blade Mobile First: pantalla principal, semáforo, selector de spot y webcams</td><td style="text-align: center;">22</td><td style="text-align: right;">35,00 €</td><td style="text-align: right;">770,00 €</td></tr>
    <tr style="background-color:#f0f9ff;"><td colspan="4"><strong>Legal, calidad y despliegue</strong></td></tr>
    <tr><td style="padding-left: 16px;">Aviso legal, política de privacidad y cookies (RGPD / LSSI)</td><td style="text-align: center;">4</td><td style="text-align: right;">30,00 €</td><td style="text-align: right;">120,00 €</td></tr>
    <tr><td style="padding-left: 16px;">Pruebas funcionales, responsive y corrección de errores</td><td style="text-align: center;">8</td><td style="text-align: right;">30,00 €</td><td style="text-align: right;">240,00 €</td></tr>
    <tr><td style="padding-left: 16px;">Despliegue: hosting, dominio, SSL, cron y puesta en marcha</td><td style="text-align: center;">6</td><td style="text-align: right;">30,00 €</td><td style="text-align: right;">180,00 €</td></tr>
    <tr><td style="padding-left: 16px;">Formación al cliente y manual básico de uso</td><td style="text-align: center;">3</td><td style="text-align: right;">30,00 €</td><td style="text-align: right;">90,00 €</td></tr>
    <tr><td style="padding-left: 16px;">Licencias de software y APIs (Laravel 13, MySQL, Open-Meteo y capa gratuita IA)</td><td style="text-align: center;">—</td><td style="text-align: right;">—</td><td style="text-align: right;"><strong>0,00 €</strong></td></tr>
    <tr><td colspan="3" style="text-align: right;"><strong>Base Imponible (96 horas)</strong></td><td style="text-align: right;"><strong>3.230,00 €</strong></td></tr>
    <tr><td colspan="3" style="text-align: right;">IVA (21 %)</td><td style="text-align: right;">678,30 €</td></tr>
    <tr style="background-color: #e0f2fe;"><td colspan="3" style="text-align: right;"><strong>TOTAL PRESUPUESTO 1 (IVA incluido)</strong></td><td style="text-align: right;"><strong>3.908,30 €</strong></td></tr>
  </tbody>
</table>

<h3>6.2. Presupuesto 2 — Gastos Recurrentes Anuales</h3>
<table style="font-size: 0.84em; margin: 8px 0;">
  <thead>
    <tr>
      <th>Concepto</th>
      <th>Detalle / Alcance</th>
      <th style="width: 18%; text-align: right;">Importe anual</th>
    </tr>
  </thead>
  <tbody>
    <tr><td>Reserva de dominio (.es / .com)</td><td>Registro y renovación anual a nombre del cliente</td><td style="text-align: right;">15,00 €</td></tr>
    <tr><td>Hosting compartido / VPS básico con SSL</td><td>Alojamiento PHP 8.5 + MySQL (a coste según proveedor comercial)</td><td style="text-align: right;">90,00 €</td></tr>
    <tr><td>Posicionamiento SEO local básico</td><td>Revisión trimestral (1 h/trimestre), metadatos y Search Console</td><td style="text-align: right;">120,00 €</td></tr>
    <tr><td>Mantenimiento técnico básico</td><td>Actualizaciones de seguridad, copias y vigilancia de APIs (0,5 h/mes)</td><td style="text-align: right;">180,00 €</td></tr>
    <tr><td colspan="2" style="text-align: right;"><strong>Base Imponible Anual</strong></td><td style="text-align: right;"><strong>405,00 €</strong></td></tr>
    <tr><td colspan="2" style="text-align: right;">IVA (21 %)</td><td style="text-align: right;">85,05 €</td></tr>
    <tr style="background-color: #e0f2fe;"><td colspan="2" style="text-align: right;"><strong>TOTAL ANUAL (IVA incluido)</strong></td><td style="text-align: right;"><strong>490,05 €/año</strong></td></tr>
  </tbody>
</table>

<div class="no-break" style="font-size: 0.84em; line-height: 1.38;">
<p style="color: #334155; margin: 6px 0 4px 0;"><strong>Condiciones y notas:</strong></p>
<ul style="color: #334155; margin: 0;">
  <li><strong>Forma de pago y garantía:</strong> 50 % al aceptar el presupuesto y 50 % al entregar la web. Incluye 3 meses de garantía frente a fallos y la propiedad total del código, dominio y hosting para el cliente.</li>
  <li><strong>Opciones y cambios:</strong> el módulo de Chatbot es opcional (−280,00 € de base si se deja para más adelante). Cualquier tarea extra fuera de este presupuesto se facturará a 35,00 €/h.</li>
  <li><strong>Servicios externos:</strong> el plan gratuito de Open-Meteo es para uso no comercial; si la web pasa a explotación comercial habrá que contratar su plan correspondiente. Las webcams dependerán de fuentes propias del cliente o enlaces con permiso de inserción.</li>
</ul>
</div>

<!-- ==================== SEMI-PORTADA DE ANEXOS ==================== -->
<div style="page-break-before: always; break-before: page; page-break-after: always; break-after: page; height: 255mm; display: flex; flex-direction: column; justify-content: center; align-items: center; text-align: center;">
  <div style="width: 82%; border-top: 2px solid #0284c7; border-bottom: 2px solid #0284c7; padding: 36px 20px;">
    <p style="font-size: 0.95em; font-weight: 700; letter-spacing: 0.14em; text-transform: uppercase; color: #0369a1; margin: 0 0 10px 0;">SeaSpot — Sprint 1</p>
    <h2 id="anexo" style="font-size: 2.1em; color: #0f172a; border-bottom: none; margin: 0 0 12px 0; padding: 0;">ANEXO</h2>
    <p style="font-size: 1.08em; color: #334155; margin: 0 0 22px 0;">Documentación de Retos Técnicos, Fuentes de Datos y Referencias</p>
    <div style="text-align: left; display: inline-block; font-size: 0.92em; color: #334155; line-height: 1.7;">
      <strong>A1.</strong> Preparación de Entrevista y Sitios de Referencia<br>
      <strong>A2.</strong> Repositorio Git: Enlace y Estructura<br>
      <strong>A3.</strong> Hosting y Despliegue de Prueba<br>
      <strong>A4.</strong> Fuentes de Datos, Modelo ER y Arquitectura<br>
      <strong>A5.</strong> Análisis de Vistas e Interacciones de Usuario<br>
      <strong>A6.</strong> Software Utilizado y Bibliografía<br>
      <strong>A7.</strong> Política de Privacidad, Aviso Legal y Cookies
    </div>
  </div>
</div>

<h3 id="anexo-1">A1. Preparación de Entrevista y Sitios de Referencia</h3>

<h4>A1.1. Guion y Preparación de la Entrevista</h4>
<p>Antes de la reunión con el cliente (<strong>Quique Savall</strong>, <em>Dunes Kite Piles / Gandia Surf</em>, celebrada el 14 de octubre de 2026 por Teams), preparamos un guion en cinco bloques para concretar qué necesitaba la aplicación y evitar suposiciones:</p>
<ul>
  <li><strong>Perfil de usuarios:</strong> qué plataformas consultan hoy en día (Windy, Windguru), qué les resulta incómodo y si saben leer tablas de nudos y períodos o prefieren un resumen visual directo.</li>
  <li><strong>Variables críticas:</strong> qué datos deciden si merece la pena bajar a la playa (viento, rachas, altura de ola, período) y qué franjas horarias son útiles (Ahora, +4h, +8h, +24h).</li>
  <li><strong>Lectura en exteriores:</strong> cómo asegurar que la pantalla se vea bien al sol en la arena (contraste alto, cifras grandes y código de color semafórico).</li>
  <li><strong>Acceso y personalización:</strong> qué funciones deben ser abiertas sin registro y qué ventajas aporta tener cuenta (guardar deporte y playa favoritos).</li>
  <li><strong>Cálculo de viabilidad y Chatbot:</strong> cómo traducir los datos meteorológicos a un porcentaje de viabilidad (0 % a 100 %) y qué dudas rápidas podría resolver un asistente en pantalla.</li>
</ul>

<h4>A1.2. Sitios Web de Referencia</h4>
<p>Para definir el enfoque visual y los datos técnicos de SeaSpot, revisamos cuatro plataformas reales del sector:</p>
<table>
  <thead>
    <tr>
      <th style="width: 22%;">Web de referencia</th>
      <th style="width: 38%;">Qué tomamos como referencia</th>
      <th style="width: 40%;">Qué mejoramos en SeaSpot</th>
    </tr>
  </thead>
  <tbody>
    <tr>
      <td><strong>Windy.com</strong><br><a href="https://www.windy.com" target="_blank">windy.com</a></td>
      <td>Claridad de iconos, flechas de dirección del viento y lectura rápida por colores.</td>
      <td>Quitamos la sobrecarga de mapas y capas avanzadas para ir directo al diagnóstico por deporte.</td>
    </tr>
    <tr>
      <td><strong>Windguru</strong><br><a href="https://www.windguru.cz" target="_blank">windguru.cz</a></td>
      <td>Precisión en unidades náuticas (nudos, rachas, período de ola en segundos).</td>
      <td>Sustituimos las tablas numéricas densas por un semáforo circular y tarjetas grandes fáciles de leer al sol.</td>
    </tr>
    <tr>
      <td><strong>Puertos del Estado</strong><br><a href="https://portus.puertos.es" target="_blank">portus.puertos.es</a></td>
      <td>Referencia técnica en variables marinas (altura significativa de ola y temperatura del agua).</td>
      <td>Interfaz adaptada al móvil (<em>Mobile First</em>) en lugar de un visor pensado para escritorio.</td>
    </tr>
    <tr>
      <td><strong>AEMET</strong><br><a href="https://www.aemet.es" target="_blank">aemet.es</a></td>
      <td>Criterios de avisos por viento y fenómenos costeros en la Comunidad Valenciana.</td>
      <td>Enfoque práctico centrado en spots concretos (Piles, Gandia, Dénia) y deportes náuticos.</td>
    </tr>
  </tbody>
</table>

<h3 id="anexo-2">A2. Repositorio Git: Enlace y Estructura</h3>
<p>Para el control de versiones y el seguimiento de las entregas por fases se utiliza un repositorio privado en GitHub independiente de los apuntes de clase, siguiendo la estructura indicada en el proyecto:</p>
<div class="req-box">
  <span class="req-id">Ficha del Repositorio del Proyecto</span><br>
  &bull; <strong>Enlace GitHub:</strong> <a href="https://github.com/ncondeviladev/Proyecto2DAW_NoeConde.git" target="_blank">https://github.com/ncondeviladev/Proyecto2DAW_NoeConde.git</a><br>
  &bull; <strong>Colaborador docente:</strong> Juanra Collado (jr.colladoesteve@edu.gva.es)<br>
  &bull; <strong>Ramas configuradas:</strong> main (rama estable principal), Sprint0, Sprint1 y Sprint2.<br>
  &bull; <strong>Flujo de trabajo:</strong> cada fase se desarrolla en su rama correspondiente (Sprint0, Sprint1, Sprint2) y se integra en main al cerrar el sprint.
</div>

<p>La estructura de directorios en la raíz del repositorio separa la documentación y el código de cada etapa:</p>
<ul>
  <li><strong>README.md:</strong> presentación del proyecto, descripción de ramas y listado de entregas.</li>
  <li><strong>S0/:</strong> documentos generados durante el Sprint 0 (preparación de entrevista, especificaciones, diseño previo y memoria final).</li>
  <li><strong>S1/:</strong> entregables del Sprint 1 (estudio completo de SeaSpot, modelo de datos, comparativa de hosting y anexos).</li>
  <li><strong>S2/:</strong> carpeta reservada para el desarrollo técnico del Sprint 2.</li>
</ul>

<div style="page-break-before: always; break-before: page; page-break-inside: avoid; break-inside: avoid;">
<h3 id="anexo-3" style="margin-top: 0;">A3. Hosting y Despliegue de Prueba</h3>
<p style="font-size: 0.9em; margin-bottom: 6px;">Antes de elegir dónde alojar <strong>SeaSpot</strong>, comparamos cuatro opciones reales del mercado cubriendo hosting compartido gratuito, VPS económico y nube profesional:</p>

<table style="font-size: 0.78em; margin: 6px 0;">
  <thead>
    <tr>
      <th style="width: 18%; padding: 4px 6px;">Proveedor</th>
      <th style="width: 15%; padding: 4px 6px;">Tipo</th>
      <th style="width: 14%; padding: 4px 6px;">Precio</th>
      <th style="width: 27%; padding: 4px 6px;">Ventajas</th>
      <th style="width: 26%; padding: 4px 6px;">Inconvenientes</th>
    </tr>
  </thead>
  <tbody>
    <tr>
      <td style="padding: 4px 6px;"><strong>InfinityFree</strong></td>
      <td style="padding: 4px 6px;">Compartido gratuito</td>
      <td style="padding: 4px 6px;"><strong>0 €/mes</strong> (Sin tarjeta)</td>
      <td style="padding: 4px 6px;">PHP y MySQL inmediatos, phpMyAdmin, sin publicidad y subdominio gratis.</td>
      <td style="padding: 4px 6px;">Sin SSH ni terminal; no admite Docker ni Composer; subida por FTP/web.</td>
    </tr>
    <tr>
      <td style="padding: 4px 6px;"><strong>IONOS (VPS XS)</strong></td>
      <td style="padding: 4px 6px;">VPS Linux</td>
      <td style="padding: 4px 6px;"><strong>~1–2 €/mes</strong></td>
      <td style="padding: 4px 6px;">Control total (root por SSH); permite Docker, Composer, Git y Laravel.</td>
      <td style="padding: 4px 6px;">Pago desde el alta y administración manual del servidor Linux.</td>
    </tr>
    <tr>
      <td style="padding: 4px 6px;"><strong>AWS (EC2 + RDS)</strong></td>
      <td style="padding: 4px 6px;">Cloud IaaS</td>
      <td style="padding: 4px 6px;"><strong>0 € (12 meses)</strong></td>
      <td style="padding: 4px 6px;">Máxima escalabilidad, control de red y BD gestionada separada.</td>
      <td style="padding: 4px 6px;">Exige tarjeta; la capa gratuita caduca al año y hay riesgo de sobrecostes.</td>
    </tr>
    <tr>
      <td style="padding: 4px 6px;"><strong>Hostinger</strong></td>
      <td style="padding: 4px 6px;">Compartido / VPS</td>
      <td style="padding: 4px 6px;"><strong>~2,99–4,99 €/mes</strong></td>
      <td style="padding: 4px 6px;">Buen rendimiento, hPanel con Git/Composer y SSL gratuito.</td>
      <td style="padding: 4px 6px;">Pago anual por adelantado y renovación posterior más cara.</td>
    </tr>
  </tbody>
</table>

<p style="font-size: 0.88em; margin: 6px 0;">Para esta fase inicial de pruebas hemos optado por <strong>InfinityFree</strong> (<a href="http://seaspot.infinityfreeapp.com" target="_blank">http://seaspot.infinityfreeapp.com</a>) para no pagar suscripción antes de arrancar Laravel; en producción se migrará a un VPS (IONOS o AWS) con SSH, HTTPS y Composer. Se dio de alta el subdominio (cuenta if0_43530840, MySQL sql211.infinityfree.com), se crearon las tablas y se subió una página PHP con PDO para simular la lectura desde MySQL:</p>

<div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin: 8px 0;">
  <div style="text-align: center;">
    <img src="../capturas/reto3_daw/05_panel_overview_dominio.png" alt="Panel general del dominio en InfinityFree" style="max-width: 100%; max-height: 44mm; width: auto; border: 1px solid #cbd5e1; border-radius: 6px;">
    <div style="font-size: 0.74em; color: #475569; margin-top: 2px;"><em>1. Panel del dominio e IP asignada</em></div>
  </div>
  <div style="text-align: center;">
    <img src="../capturas/reto3_daw/08_phpmyadmin_sql_tablas.png" alt="Creación de tablas en phpMyAdmin" style="max-width: 100%; max-height: 44mm; width: auto; border: 1px solid #cbd5e1; border-radius: 6px;">
    <div style="font-size: 0.74em; color: #475569; margin-top: 2px;"><em>2. Tablas creadas en phpMyAdmin (MySQL remoto)</em></div>
  </div>
  <div style="text-align: center;">
    <img src="../capturas/reto3_daw/09_file_manager_index_php.png" alt="Subida de archivos en File Manager" style="max-width: 100%; max-height: 44mm; width: auto; border: 1px solid #cbd5e1; border-radius: 6px;">
    <div style="font-size: 0.74em; color: #475569; margin-top: 2px;"><em>3. Subida de archivos y script PHP en htdocs/</em></div>
  </div>
  <div style="text-align: center;">
    <img src="../capturas/reto3_daw/10_web_publica_funcionando.png" alt="Web pública SeaSpot funcionando" style="max-width: 100%; max-height: 44mm; width: auto; border: 1px solid #cbd5e1; border-radius: 6px;">
    <div style="font-size: 0.74em; color: #475569; margin-top: 2px;"><em>4. Web pública de prueba conectada vía PHP + PDO</em></div>
  </div>
</div>

<p style="font-size: 0.88em; margin: 4px 0 0 0;">En menos de media hora la prueba quedó operativa en Internet leyendo datos de ejemplo desde MySQL, confirmando que en producción será necesario un VPS con SSH, HTTPS y Composer.</p>
</div>

<h3 id="anexo-4">A4. Fuentes de Datos, Modelo ER y Arquitectura</h3>

<h4>A4.1. Análisis de Fuentes de Datos y Formatos</h4>
<p>La aplicación no inventa ni estima datos por su cuenta: el servidor consulta fuentes externas abiertas en formato <strong>JSON</strong> mediante peticiones HTTP GET (REST) y guarda la respuesta en caché en MySQL para servirla rápido:</p>

<table>
  <thead>
    <tr>
      <th style="width: 24%;">Fuente de datos</th>
      <th style="width: 18%;">Protocolo / Formato</th>
      <th style="width: 30%;">Variables exactas que leemos</th>
      <th style="width: 28%;">Uso en SeaSpot</th>
    </tr>
  </thead>
  <tbody>
    <tr>
      <td><strong>Open-Meteo Weather API</strong><br>(api.open-meteo.com/v1/forecast)</td>
      <td>API REST (GET)<br><strong>JSON</strong> (sin API Key)</td>
      <td>wind_speed_10m, wind_gusts_10m, wind_direction_10m, temperature_2m (con wind_speed_unit=kn)</td>
      <td>Velocidad del viento en nudos, rachas, dirección en grados y temperatura del aire (Ahora, +4h, +8h, +24h).</td>
    </tr>
    <tr>
      <td><strong>Open-Meteo Marine API</strong><br>(marine-api.open-meteo.com/v1/marine)</td>
      <td>API REST (GET)<br><strong>JSON</strong> (sin API Key)</td>
      <td>wave_height, wave_period, sea_surface_temperature</td>
      <td>Altura significativa de ola (m), período (s) y temperatura del agua (°C). Si algún punto costero devuelve null, se guarda como nulo.</td>
    </tr>
    <tr>
      <td><strong>Webcams locales</strong><br>(GVA / Oceania / ayuntamientos)</td>
      <td>Embebido Web<br><strong>HTML / Stream vídeo</strong></td>
      <td>URL pública de la cámara de cada playa (campo url_webcam)</td>
      <td>Comprobación visual en directo del estado real del mar y la orilla debajo de las tarjetas métricas.</td>
    </tr>
    <tr>
      <td><strong>API IA para Chatbot</strong><br>(p. ej. Google Gemini API capa gratuita)</td>
      <td>API REST (POST)<br><strong>JSON</strong></td>
      <td>Pregunta del usuario + resumen del parte activo del spot</td>
      <td>Módulo opcional para responder dudas en lenguaje natural apoyándose en la previsión guardada en MySQL.</td>
    </tr>
  </tbody>
</table>

<p>Ambas APIs de Open-Meteo devuelven un objeto JSON con arrays horarios paralelos (hourly.time junto a cada variable), que nuestro servidor en Laravel recorre e inserta en la tabla prevision_spot en zona horaria UTC. Por ejemplo, la respuesta del endpoint Weather tiene esta estructura:</p>

<pre style="background-color: #f8fafc; color: #0f172a; border: 1px solid #cbd5e1; border-radius: 6px; padding: 10px 12px; font-size: 0.8em; line-height: 1.4; page-break-inside: avoid; break-inside: avoid;">{
  "latitude": 38.94, "longitude": -0.13,
  "hourly_units": { "wind_speed_10m": "kn", "wind_gusts_10m": "kn", "temperature_2m": "°C" },
  "hourly": {
    "time": ["2026-11-28T12:00", "2026-11-28T16:00", "..."],
    "wind_speed_10m": [16.4, 18.2], "wind_gusts_10m": [20.1, 22.5], "wind_direction_10m": [45, 50]
  }
}</pre>

<h4>A4.2. Modelo Entidad-Relación y Paso a Tablas (MySQL 8)</h4>
<p>El modelo de datos definitivo se ha simplificado a <strong>4 tablas de dominio</strong> en MySQL 8 (claves primarias y foráneas BIGINT UNSIGNED, convenciones snake_case y horas en UTC), además de las tablas internas propias de Laravel (sessions, cache, migrations):</p>

<div style="page-break-inside: avoid; break-inside: avoid;">
<p><strong>1. Tabla SPOT:</strong> catálogo de playas disponibles con coordenadas GPS y enlace a su webcam.</p>
<table>
  <thead><tr><th>Campo</th><th>Tipo MySQL</th><th>Restricciones</th><th>Descripción</th></tr></thead>
  <tbody>
    <tr><td>id_spot</td><td>BIGINT UNSIGNED</td><td>PK, AUTO_INCREMENT</td><td>Identificador único de la playa.</td></tr>
    <tr><td>nombre</td><td>VARCHAR(100)</td><td>NOT NULL</td><td>Nombre visible del spot (p. ej. Platja de Piles).</td></tr>
    <tr><td>slug</td><td>VARCHAR(100)</td><td>NOT NULL, UNIQUE</td><td>Identificador corto para URLs limpias (/spot/piles).</td></tr>
    <tr><td>municipio</td><td>VARCHAR(100)</td><td>NOT NULL</td><td>Municipio al que pertenece el spot.</td></tr>
    <tr><td>latitud</td><td>DECIMAL(9,6)</td><td>NOT NULL, CHECK (-90..90)</td><td>Latitud GPS para consultar Open-Meteo.</td></tr>
    <tr><td>longitud</td><td>DECIMAL(9,6)</td><td>NOT NULL, CHECK (-180..180)</td><td>Longitud GPS para consultar Open-Meteo.</td></tr>
    <tr><td>url_webcam</td><td>VARCHAR(255)</td><td>NULL</td><td>Enlace a la webcam en directo (opcional).</td></tr>
  </tbody>
</table>
</div>

<div style="page-break-inside: avoid; break-inside: avoid;">
<p><strong>2. Tabla DEPORTE:</strong> rangos ideales de viento, ola y período para cada modalidad (Kitesurf, Windsurf, Surf, Paddle Surf, Natación).</p>
<table>
  <thead><tr><th>Campo</th><th>Tipo MySQL</th><th>Restricciones</th><th>Descripción</th></tr></thead>
  <tbody>
    <tr><td>id_deporte</td><td>BIGINT UNSIGNED</td><td>PK, AUTO_INCREMENT</td><td>Identificador único del deporte.</td></tr>
    <tr><td>nombre</td><td>VARCHAR(50)</td><td>NOT NULL, UNIQUE</td><td>Nombre visible de la disciplina deportiva.</td></tr>
    <tr><td>viento_min_nudos</td><td>DECIMAL(4,1)</td><td>NOT NULL, CHECK (&gt;= 0)</td><td>Viento mínimo ideal en nudos.</td></tr>
    <tr><td>viento_max_nudos</td><td>DECIMAL(4,1)</td><td>NOT NULL, CHECK (&gt;= min)</td><td>Viento máximo ideal en nudos.</td></tr>
    <tr><td>ola_min_metros</td><td>DECIMAL(4,2)</td><td>NOT NULL, CHECK (&gt;= 0)</td><td>Altura mínima ideal de ola (0,00 m en mar plano).</td></tr>
    <tr><td>ola_max_metros</td><td>DECIMAL(4,2)</td><td>NOT NULL, CHECK (&gt;= min)</td><td>Altura máxima ideal de ola en metros.</td></tr>
    <tr><td>periodo_min_seg</td><td>DECIMAL(4,1)</td><td>NOT NULL, CHECK (&gt;= 0)</td><td>Período mínimo de ola en segundos.</td></tr>
  </tbody>
</table>
</div>

<div style="page-break-inside: avoid; break-inside: avoid;">
<p><strong>3. Tabla USUARIO:</strong> gestión de cuentas, perfil y preferencias por defecto al abrir la app.</p>
<table>
  <thead><tr><th>Campo</th><th>Tipo MySQL</th><th>Restricciones</th><th>Descripción</th></tr></thead>
  <tbody>
    <tr><td>id_usuario</td><td>BIGINT UNSIGNED</td><td>PK, AUTO_INCREMENT</td><td>Identificador único del usuario.</td></tr>
    <tr><td>nombre</td><td>VARCHAR(100)</td><td>NOT NULL</td><td>Nombre o alias visible del usuario.</td></tr>
    <tr><td>email</td><td>VARCHAR(150)</td><td>NOT NULL, UNIQUE</td><td>Correo electrónico de acceso.</td></tr>
    <tr><td>password</td><td>VARCHAR(255)</td><td>NOT NULL</td><td>Contraseña cifrada con Bcrypt/Argon2.</td></tr>
    <tr><td>foto_perfil</td><td>VARCHAR(255)</td><td>NULL</td><td>Ruta de la imagen de perfil subida al servidor.</td></tr>
    <tr><td>id_deporte_preferido</td><td>BIGINT UNSIGNED</td><td>NULL, FK -&gt; deporte(id_deporte)</td><td>Deporte cargado por defecto al iniciar sesión.</td></tr>
    <tr><td>id_spot_preferido</td><td>BIGINT UNSIGNED</td><td>NULL, FK -&gt; spot(id_spot)</td><td>Playa cargada por defecto al iniciar sesión.</td></tr>
    <tr><td>created_at / updated_at</td><td>TIMESTAMP</td><td>NULL</td><td>Fechas de alta y modificación en UTC.</td></tr>
  </tbody>
</table>
</div>

<div style="page-break-inside: avoid; break-inside: avoid;">
<p><strong>4. Tabla PREVISION_SPOT:</strong> caché horaria de datos meteorológicos y marítimos para Ahora, +4h, +8h y +24h.</p>
<table>
  <thead><tr><th>Campo</th><th>Tipo MySQL</th><th>Restricciones</th><th>Descripción</th></tr></thead>
  <tbody>
    <tr><td>id_prevision</td><td>BIGINT UNSIGNED</td><td>PK, AUTO_INCREMENT</td><td>Identificador único del registro horario.</td></tr>
    <tr><td>id_spot</td><td>BIGINT UNSIGNED</td><td>NOT NULL, FK -&gt; spot(id_spot)</td><td>Playa a la que corresponde el parte (ON DELETE CASCADE).</td></tr>
    <tr><td>fecha_hora</td><td>DATETIME</td><td>NOT NULL, UNIQUE (id_spot, fecha_hora)</td><td>Fecha y hora exacta de la previsión (UTC).</td></tr>
    <tr><td>viento_nudos</td><td>DECIMAL(4,1)</td><td>NOT NULL, CHECK (&gt;= 0)</td><td>Velocidad del viento en nudos.</td></tr>
    <tr><td>racha_viento_nudos</td><td>DECIMAL(4,1)</td><td>NULL, CHECK (&gt;= 0)</td><td>Racha máxima en nudos (informativo).</td></tr>
    <tr><td>direccion_viento_grados</td><td>SMALLINT UNSIGNED</td><td>NOT NULL, CHECK (0..359)</td><td>Dirección del viento en grados.</td></tr>
    <tr><td>altura_ola_metros</td><td>DECIMAL(4,2)</td><td>NULL, CHECK (&gt;= 0)</td><td>Altura significativa de ola en metros.</td></tr>
    <tr><td>periodo_ola_seg</td><td>DECIMAL(4,1)</td><td>NULL, CHECK (&gt;= 0)</td><td>Período de ola en segundos.</td></tr>
    <tr><td>temperatura_agua / aire</td><td>DECIMAL(4,1)</td><td>NULL</td><td>Temperaturas del agua y del aire en °C.</td></tr>
    <tr><td>obtenido_en</td><td>DATETIME</td><td>NOT NULL</td><td>Momento de descarga para refrescar si supera 30 min.</td></tr>
  </tbody>
</table>
</div>

<div class="diagrama-contenedor">
  <img src="../multimedia/DiagramaER_Sprint1.png" alt="Diagrama Entidad-Relación definitivo de SeaSpot" style="max-width: 95%; max-height: 125mm; width: auto; border: 1px solid #cbd5e1; border-radius: 8px;">
</div>

<h4>A4.3. Decisión de Arquitectura: Laravel 13 con Vistas Blade</h4>
<p>Para implementar SeaSpot se ha elegido trabajar con <strong>Laravel 13 renderizando las vistas en el servidor con Blade</strong>, apoyado con JavaScript puntual en el navegador:</p>
<table>
  <thead>
    <tr><th>Criterio</th><th>API REST + Cliente React/Vue</th><th>Servidor con Laravel Blade (Elegida)</th></tr>
  </thead>
  <tbody>
    <tr><td><strong>Estructura del proyecto</strong></td><td>Dos proyectos separados (API en servidor + SPA en cliente).</td><td>Un único proyecto en Laravel con lógica, BBDD y vistas juntas.</td></tr>
    <tr><td><strong>Login y sesiones</strong></td><td>Requiere autenticación por tokens entre cliente y servidor.</td><td>Usa las sesiones y formularios seguros nativos de Laravel.</td></tr>
    <tr><td><strong>Cálculo del semáforo</strong></td><td>Obliga a coordinar lógica entre servidor y cliente.</td><td>Todo el cálculo de idoneidad se ejecuta en PHP en el servidor.</td></tr>
    <tr><td><strong>Despliegue</strong></td><td>Requiere compilar y desplegar frontend y backend aparte.</td><td>Despliegue directo sobre un servidor PHP 8.5 + MySQL estándar.</td></tr>
  </tbody>
</table>
<p>Elegimos esta arquitectura por cinco motivos prácticos:</p>
<ul>
  <li><strong>Un proyecto más limpio:</strong> evitamos mantener dos aplicaciones separadas (API + cliente SPA) cuando el alcance de SeaSpot no lo necesita.</li>
  <li><strong>Lógica centralizada en PHP:</strong> el cálculo del semáforo (Ideal, Precaución, No apto) frente a los umbrales de cada deporte se ejecuta siempre en el servidor, sin duplicar reglas en el navegador.</li>
  <li><strong>Caché compartida en MySQL:</strong> el servidor consulta Open-Meteo y guarda los datos en prevision_spot; así todos los usuarios leen la misma caché sin saturar la API externa.</li>
  <li><strong>Sesiones nativas y JS puntual:</strong> el registro, login y perfil aprovechan la seguridad propia de Laravel, y las franjas horarias (+4h, +8h, +24h) funcionan con rutas normales o con fetch para evitar recargar toda la página.</li>
  <li><strong>Descarte de Inertia:</strong> aunque Inertia aporta reactividad sin API aparte, obliga a usar Vue o React y compilar un frontend aparte, añadiendo complejidad innecesaria para las pocas interacciones dinámicas de la app.</li>
</ul>

<h3 id="anexo-5">A5. Análisis de Vistas e Interacciones de Usuario</h3>
<p>Tal como se detalla en el mapa de navegación y en los wireframes de la Sección 3, SeaSpot concentra la operativa diaria en una pantalla principal dinámica y se apoya en vistas sencillas para cuenta de usuario, ayuda y texto legal. A continuación se resumen las 5 vistas y las interacciones que realiza el usuario en cada una:</p>

<table>
  <thead>
    <tr>
      <th style="width: 22%;">Vista</th>
      <th style="width: 38%;">Contenido en pantalla</th>
      <th style="width: 40%;">Interacciones del usuario</th>
    </tr>
  </thead>
  <tbody>
    <tr>
      <td><strong>1. Pantalla Principal del Spot (Landing)</strong></td>
      <td>Cabecera fija, selector de modalidad deportiva, gráfico circular de viabilidad, filtro horario (Ahora, +4h, +8h, +24h), desplegable de playa, 6 tarjetas métricas, webcam en directo, otras playas y pie de página.</td>
      <td>
        • Cambiar de deporte para recalcular el semáforo.<br>
        • Cambiar de franja horaria (petición al servidor o actualización dinámica sin recargar toda la web).<br>
        • Elegir otra playa en el selector o en las tarjetas inferiores.<br>
        • Hacer scroll para ver la webcam y el pie de página.
      </td>
    </tr>
    <tr>
      <td><strong>2. Acceso y Registro (Login / Alta)</strong></td>
      <td>Formulario simple con correo electrónico y contraseña para entrar, más pestaña o enlace de registro con nombre, correo y contraseña.</td>
      <td>
        • Enviar credenciales por POST con validación en servidor.<br>
        • Si el acceso es correcto, redirige a la vista principal cargando su deporte y playa favoritos.
      </td>
    </tr>
    <tr>
      <td><strong>3. Perfil de Usuario</strong></td>
      <td>Ficha sencilla con los datos del usuario (nombre, foto de perfil opcional, cambio de contraseña) y desplegables para elegir su deporte y playa por defecto.</td>
      <td>
        • Modificar datos o subir imagen de perfil.<br>
        • Guardar preferencias favoritas en base de datos.<br>
        • Cerrar sesión y volver a la vista principal.
      </td>
    </tr>
    <tr>
      <td><strong>4. Modales de Ayuda [?] y Chatbot</strong></td>
      <td>Ventanas superpuestas dentro de la vista principal: el botón [?] muestra el aviso de seguridad marítima y el botón del Chatbot abre un chat rápido.</td>
      <td>
        • Abrir y cerrar el aviso legal rápido sin cambiar de página.<br>
        • Escribir una pregunta sobre el parte activo del spot y recibir respuesta contextual.
      </td>
    </tr>
    <tr>
      <td><strong>5. Política de Privacidad y Aviso Legal</strong></td>
      <td>Página informativa con los textos legales de SeaSpot (desarrollados en el Anexo A7).</td>
      <td>
        • Acceso directo desde el enlace permanente del pie de página y botón de vuelta a la app.
      </td>
    </tr>
  </tbody>
</table>

<h3 id="anexo-6">A6. Software Utilizado y Bibliografía</h3>

<h4>A6.1. Software y Herramientas Utilizadas</h4>
<table>
  <thead>
    <tr>
      <th style="width: 28%;">Área</th>
      <th>Herramientas empleadas</th>
    </tr>
  </thead>
  <tbody>
    <tr><td><strong>Diagramas (Mapa Web, ER, Gantt)</strong></td><td>Mermaid (generación de diagramas desde texto estructurado).</td></tr>
    <tr><td><strong>Wireframes</strong></td><td>Balsamiq Wireframes (bocetos esquemáticos de móvil y escritorio).</td></tr>
    <tr><td><strong>Mockups a color y Logotipo</strong></td><td>Canva con apoyo puntual de IA (composición visual, variantes de marca y gráficos).</td></tr>
    <tr><td><strong>Documentación y Maquetación</strong></td><td>Visual Studio Code (Markdown + HTML5 / CSS3) y Google Chrome para exportación PDF.</td></tr>
    <tr><td><strong>Control de Versiones y Entorno</strong></td><td>Git, GitHub, InfinityFree (panel web, File Manager, phpMyAdmin), PHP 8 / MySQL y Laravel 13.</td></tr>
  </tbody>
</table>

<h4 style="margin-top: 10px;">A6.2. Bibliografía y Recursos Web</h4>
<ul style="font-size: 0.9em; line-height: 1.4; margin: 6px 0;">
  <li><strong>Open-Meteo Weather &amp; Marine API:</strong> <a href="https://open-meteo.com/en/docs" target="_blank">https://open-meteo.com/en/docs</a> — Documentación oficial de variables meteorológicas y marinas en formato JSON.</li>
  <li><strong>Laravel Documentation:</strong> <a href="https://laravel.com/docs" target="_blank">https://laravel.com/docs</a> — Referencia de rutas, Blade, migraciones, Eloquent y sesiones.</li>
  <li><strong>Windy:</strong> <a href="https://www.windy.com" target="_blank">https://www.windy.com</a> — Referencia visual en dirección del viento e iconografía.</li>
  <li><strong>Windguru:</strong> <a href="https://www.windguru.cz" target="_blank">https://www.windguru.cz</a> — Referencia de unidades náuticas (nudos, rachas, período de ola).</li>
  <li><strong>Puertos del Estado (Portus):</strong> <a href="https://portus.puertos.es" target="_blank">https://portus.puertos.es</a> — Referencia técnica en variables oceanográficas.</li>
  <li><strong>AEMET:</strong> <a href="https://www.aemet.es" target="_blank">https://www.aemet.es</a> — Criterios de avisos meteorológicos costeros.</li>
  <li><strong>Google Fonts:</strong> <a href="https://fonts.google.com" target="_blank">https://fonts.google.com</a> — Tipografías sans-serif de alta legibilidad (Inter / Outfit).</li>
  <li><strong>Mermaid:</strong> <a href="https://mermaid.js.org" target="_blank">https://mermaid.js.org</a> — Sintaxis de diagramas de navegación, entidad-relación y Gantt.</li>
</ul>

<div style="page-break-before: always; break-before: page; page-break-inside: avoid; break-inside: avoid;">
<h3 id="anexo-7" style="margin-top: 0;">A7. Política de Privacidad, Aviso Legal y Cookies</h3>

<p>Textos legales completos adaptados a la normativa española vigente (RGPD 2016/679, LOPDGDD 3/2018 y LSSI-CE 34/2002) para la página legal dedicada de SeaSpot, accesible de forma permanente desde el pie de página:</p>

<div style="background-color: #f8fafc; border: 1px solid #cbd5e1; border-left: 4px solid #0284c7; border-radius: 6px; padding: 10px 15px; font-size: 0.8em; line-height: 1.42;">
  <h4 style="margin-top: 0; color: #0369a1;">1. Aviso Legal e Identificación (LSSI-CE)</h4>
  <p>En cumplimiento de la Ley 34/2002, de 11 de julio, de Servicios de la Sociedad de la Información y de Comercio Electrónico (LSSI-CE), se informa que la aplicación web <strong>SeaSpot</strong> (entorno de pruebas: seaspot.infinityfreeapp.com) corresponde a un proyecto académico desarrollado por <strong>Noé Conde Vila</strong> (2º DAW, IES Maria Enríquez, Gandia, Valencia) para la entidad cliente <strong>Dunes Kite Piles / Gandia Surf</strong> (Piles, Valencia). Correo de contacto: info@seaspot.es.</p>

  <h4 style="color: #0369a1;">2. Condiciones de Uso y Descargo de Responsabilidad Náutica</h4>
  <p>El acceso y la consulta de previsiones en SeaSpot son libres y gratuitos. El usuario se compromete a hacer un uso adecuado de la plataforma conforme a la ley. Los datos meteorológicos y marítimos (viento, rachas, altura de ola, período y temperatura) proceden de modelos abiertos externos (Open-Meteo Weather &amp; Marine API) y el semáforo porcentual de viabilidad tiene carácter meramente orientativo. Estas estimaciones no sustituyen en ningún caso a los avisos oficiales de AEMET, Salvamento Marítimo ni a la señalización vigente en cada playa. La decisión de acceder al mar y las medidas de seguridad adoptadas son responsabilidad exclusiva del usuario.</p>

  <h4 style="color: #0369a1;">3. Política de Privacidad (RGPD y LOPDGDD)</h4>
  <ul style="margin: 6px 0; padding-left: 18px;">
    <li><strong>Responsable del tratamiento:</strong> Noé Conde Vila / Dunes Kite Piles (proyecto SeaSpot), con correo de contacto info@seaspot.es.</li>
    <li><strong>Datos recogidos y finalidad:</strong> La navegación general no requiere registro. Si el usuario crea una cuenta voluntariamente, se recogen únicamente los datos mínimos necesarios para gestionar su acceso y preferencias: nombre o alias, correo electrónico, contraseña (cifrada mediante Bcrypt/Argon2), fotografía de perfil opcional y la selección de deporte y playa favoritos.</li>
    <li><strong>Base jurídica (legitimación):</strong> Consentimiento expreso del usuario al registrarse y ejecución del servicio solicitado (art. 6.1.a y 6.1.b del RGPD).</li>
    <li><strong>Conservación y destinatarios:</strong> Los datos se conservan mientras la cuenta permanezca activa y no se ceden a terceros, salvo obligación legal, ni se utilizan para publicidad o elaboración de perfiles comerciales.</li>
    <li><strong>Derechos del usuario:</strong> El interesado puede ejercer en cualquier momento sus derechos de acceso, rectificación, supresión, limitación, portabilidad y oposición escribiendo a info@seaspot.es o eliminando su cuenta desde el perfil, así como presentar reclamación ante la Agencia Española de Protección de Datos (aepd.es).</li>
  </ul>

  <h4 style="color: #0369a1;">4. Política de Cookies</h4>
  <p style="margin-bottom: 0;">SeaSpot utiliza exclusivamente <strong>cookies técnicas estrictamente necesarias</strong> para su funcionamiento: cookie de sesión de usuario (para recordar el inicio de sesión) y cookie de seguridad anti-CSRF en el envío de formularios. Al tratarse de cookies técnicas exentas según el artículo 22.2 de la LSSI-CE, no requieren consentimiento previo mediante banner publicitario. SeaSpot no instala cookies analíticas, de seguimiento ni de publicidad de terceros.</p>
</div>
</div>

</div>
