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
      <li><a href="#sec-1">1. [Apartado 1 — Paso a Tablas y Restricciones]</a></li>
      <li><a href="#sec-2">2. [Apartado 2 — Decisión de Arquitectura]</a></li>
    </ul>
  </div>
</div>

<!-- ==================== CONTENIDO ==================== -->
<h2 id="sec-1">1. [Apartado 1 — Paso a Tablas y Restricciones]</h2>
<p><em>(Pendiente de completar tras revisar el esquema E/R)</em></p>

<h2 id="sec-2">2. [Apartado 2 — Decisión de Arquitectura]</h2>
<p><em>(Pendiente de completar tras decidir arquitectura)</em></p>

</div>
