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

.evidence-page {
    box-sizing: border-box;
    page-break-before: always;
    page-break-inside: avoid;
}

.evidence-page > h1 {
    border-bottom: 2px solid #6366f1;
    color: #0f172a;
    font-size: 20pt;
    margin: 0 0 8px;
    padding-bottom: 8px;
}

.evidence-page > p {
    color: #475569;
    margin: 0 0 12px;
}

.evidence-grid {
    border-collapse: collapse;
    table-layout: fixed;
    width: 100%;
}

.evidence-grid,
.evidence-grid tbody,
.evidence-grid tr,
.evidence-grid td {
    border: 0 !important;
}

.evidence-grid td {
    vertical-align: top;
    width: 50%;
}

.evidence-grid td:first-child {
    padding-right: 4mm;
}

.evidence-grid td:last-child {
    padding-left: 4mm;
}

.evidence-card h2 {
    color: #334155;
    font-size: 14pt;
    margin: 0 0 5px;
}

.evidence-card p {
    color: #475569;
    font-size: 9.5pt;
    margin: 0 0 8px;
}

.evidence-card figure {
    margin: 0;
    page-break-inside: avoid;
    text-align: center;
}

.evidence-card img {
    border: 1px solid #e2e8f0;
    display: block;
    margin: 0 auto;
    max-height: 155mm;
    max-width: 100%;
    object-fit: contain;
}

.evidence-card figcaption {
    color: #64748b;
    font-size: 8.5pt;
    margin-top: 4px;
}

.evidence-stack .evidence-card + .evidence-card {
    margin-top: 3mm;
}

.evidence-stack .database img {
    max-height: 115mm;
}

.evidence-stack .routes img {
    max-height: 38mm;
}
</style>

<div class="cover">
<p class="eyebrow">Desenvolupament Web en Entorn Servidor · 2n DAW</p>
<h1>Unitat 5 · Laravel i Sail</h1>
<h2>Pràctica U5_P1 · Introducció i posada en marxa de l'entorn</h2>
<div class="metadata">
<div><strong>Alumne:</strong> Noé Conde Vila</div>
<div><strong>Mòdul:</strong> DWES · IES Maria Enríquez</div>
<div><strong>Curs acadèmic:</strong> 2026 / 2027</div>
</div>
</div>

<section class="evidence-page">
<h1>Evidències de l'entorn</h1>
<p>Comprovació de l'aplicació i del servei de correu local, ambdós executats dins de l'entorn Laravel Sail.</p>
<table class="evidence-grid">
<tbody><tr>
<td class="evidence-card">
<h2>1. Aplicació Laravel</h2>
<p>Pàgina de benvinguda accessible a <code>http://localhost</code>.</p>
<figure>
<img src="capturasBloc1/laravel.png" alt="Pàgina de benvinguda de Laravel 13">
<figcaption>Aplicació Laravel 13.45.0 servida mitjançant Laravel Sail.</figcaption>
</figure>
</td>
<td class="evidence-card">
<h2>2. Mailpit</h2>
<p>Bústia local de proves accessible a <code>http://localhost:8025</code>.</p>
<figure>
<img src="capturasBloc1/mailpit.png" alt="Bústia local de Mailpit">
<figcaption>Mailpit en funcionament; la bústia encara no conté missatges.</figcaption>
</figure>
</td>
</tr></tbody>
</table>
</section>

<section class="evidence-page evidence-stack">
<h1>Base de dades i rutes</h1>
<p>Comprovació de les taules inicials de MySQL i de les rutes registrades per Laravel.</p>
<article class="evidence-card database">
<h2>3. phpMyAdmin</h2>
<p>Base de dades del projecte accessible a <code>http://localhost:8080</code>.</p>
<figure>
<img src="capturasBloc1/phpmyadmin.png" alt="Taules inicials de Laravel a phpMyAdmin">
<figcaption>Base de dades <code>laravel</code> amb les taules inicials creades per les migracions.</figcaption>
</figure>
</article>
<article class="evidence-card routes">
<h2>4. Rutes registrades</h2>
<p>Resultat de l'ordre <code>sail artisan route:list</code>.</p>
<figure>
<img src="capturasBloc1/routelist.png" alt="Resultat de sail artisan route:list">
<figcaption>Laravel registra quatre rutes en el projecte inicial.</figcaption>
</figure>
</article>
</section>
