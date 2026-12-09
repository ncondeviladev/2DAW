<style>
@page {
    size: A4;
    margin: 18mm;
}

body {
    color: #0f172a;
    font-family: Arial, Helvetica, sans-serif;
    font-size: 11pt;
    line-height: 1.55;
    margin: 0;
    max-width: none;
    padding: 0;
}

.cover {
    box-sizing: border-box;
    min-height: 255mm;
    display: flex;
    flex-direction: column;
    justify-content: center;
    text-align: center;
}

.eyebrow {
    color: #6366f1;
    font-size: 10pt;
    font-weight: bold;
    letter-spacing: 2px;
    text-transform: uppercase;
}

.cover h1 {
    color: #0f172a;
    font-size: 29pt;
    line-height: 1.2;
    margin: 12px 0 8px;
}

.cover h2 {
    color: #475569;
    font-size: 16pt;
    font-weight: normal;
    margin: 0 0 32px;
}

.metadata {
    align-self: center;
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    color: #334155;
    line-height: 1.9;
    padding: 14px 24px;
    text-align: left;
}

.capture-page {
    box-sizing: border-box;
    page-break-before: always;
    page-break-inside: avoid;
}

.capture-page > h1 {
    border-bottom: 2px solid #6366f1;
    color: #0f172a;
    font-size: 20pt;
    margin: 0 0 8px;
    padding-bottom: 8px;
}

.capture-page > p {
    color: #475569;
    margin: 0 0 12px;
}

.capture-grid {
    border-collapse: collapse;
    table-layout: fixed;
    width: 100%;
}

.capture-grid,
.capture-grid tbody,
.capture-grid tr,
.capture-grid td {
    border: 0 !important;
}

.capture-grid td {
    vertical-align: top;
    width: 50%;
}

.capture-grid td:first-child {
    padding-right: 4mm;
}

.capture-grid td:last-child {
    padding-left: 4mm;
}

.capture-card h2 {
    color: #334155;
    font-size: 14pt;
    margin: 0 0 5px;
}

.capture-card p {
    color: #475569;
    font-size: 9.5pt;
    margin: 0 0 8px;
}

.capture-card figure {
    margin: 0;
    page-break-inside: avoid;
    text-align: center;
}

.capture-card img {
    border: 1px solid #e2e8f0;
    display: block;
    margin: 0 auto;
    max-height: 145mm;
    max-width: 100%;
    object-fit: contain;
}

.capture-card figcaption {
    color: #64748b;
    font-size: 8.5pt;
    margin-top: 4px;
}

.capture-grid.pages img {
    max-height: 70mm;
    width: 100%;
}
</style>

<div class="cover">
<p class="eyebrow">Desenvolupament Web en Entorn Servidor · 2n DAW</p>
<h1>Unitat 5 · Laravel i Sail</h1>
<h2>Pràctica U5_P3 · Controladors</h2>
<div class="metadata">
<div><strong>Alumne:</strong> Noé Conde Vila</div>
<div><strong>Mòdul:</strong> DWES · IES Maria Enríquez</div>
<div><strong>Curs acadèmic:</strong> 2026 / 2027</div>
</div>
</div>

<section class="capture-page">
<h1>Rutes registrades</h1>
<p>Comprovació de route:list.</p>
<article class="capture-card">
<figure>
<img src="capturasBloc3/routelist.png" alt="Llistat de les sis rutes de l'aplicació">
<figcaption>Les sis rutes esperades: portada, detall, accés, registre i panell.</figcaption>
</figure>
</article>
</section>

<section class="capture-page">
<h1>Pàgines de l'aplicació</h1>
<p>Detall, accés, registre i resposta 404 per a una etiqueta inexistent.</p>
<table class="capture-grid pages">
<tbody>
<tr>
<td class="capture-card">
<h2>Detall de l'etiqueta</h2>
<figure>
<img src="capturasBloc3/detall.png" alt="Detall d'una etiqueta">
<figcaption><code>/etiquetes/1</code></figcaption>
</figure>
</td>
<td class="capture-card">
<h2>Accés</h2>
<figure>
<img src="capturasBloc3/accedir.png" alt="Pàgina d'accés">
<figcaption><code>/accedir</code></figcaption>
</figure>
</td>
</tr>
<tr>
<td class="capture-card">
<h2>Registre</h2>
<figure>
<img src="capturasBloc3/registre.png" alt="Pàgina de registre">
<figcaption><code>/registre</code></figcaption>
</figure>
</td>
<td class="capture-card">
<h2>Etiqueta inexistent</h2>
<figure>
<img src="capturasBloc3/error.png" alt="Resposta 404 per a una etiqueta inexistent">
<figcaption><code>/etiquetes/99</code></figcaption>
</figure>
</td>
</tr>
</tbody>
</table>
</section>

<section class="capture-page">
<h1>Imports i rutes a <code>web.php</code></h1>
<p>El fitxer importa els controladors i declara les rutes; no utilitza directament <code>SampleLabels</code>.</p>
<article class="capture-card">
<figure>
<img src="capturasBloc3/web.png" alt="Contingut de routes/web.php">
<figcaption><code>routes/web.php</code>: imports i definició de rutes.</figcaption>
</figure>
</article>
</section>

<section class="capture-page">
<h1>Controladors i les seues accions</h1>
<p>La llista de rutes mostra el controlador associat a cada ruta; ací es veuen les accions corresponents: <code>__invoke</code>, <code>show</code> i <code>index</code>.</p>
<article class="capture-card">
<figure>
<img src="capturasBloc3/controllers.png" alt="Controladors de l'aplicació">
<figcaption><code>show</code>, <code>__invoke</code> i <code>index</code>; namespace correcte, <code>SampleLabels</code> només als controladors i cap <code>dd()</code> ni <code>Request</code> de prova.</figcaption>
</figure>
</article>
</section>
