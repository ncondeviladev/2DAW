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
    max-height: 155mm;
    max-width: 100%;
    object-fit: contain;
}

.capture-card figcaption {
    color: #64748b;
    font-size: 8.5pt;
    margin-top: 4px;
}

.capture-page.url-error img {
    max-height: 205mm;
    width: 100%;
}

.capture-grid.details img {
    max-height: 145mm;
}

.capture-grid.small-pages img {
    max-height: 48mm;
    width: 100%;
}

.pending {
    background: #fff7ed;
    border: 1px dashed #fb923c;
    border-radius: 8px;
    color: #9a3412;
    margin: 10px 0;
    padding: 12px 16px;
}

.terminal-capture img {
    max-height: 100mm;
}
</style>

<div class="cover">
<p class="eyebrow">Desenvolupament Web en Entorn Servidor · 2n DAW</p>
<h1>Unitat 5 · Laravel i Sail</h1>
<h2>Pràctica U5_P2 · Rutes, vistes, components Blade i controladors</h2>
<div class="metadata">
<div><strong>Alumne:</strong> Noé Conde Vila</div>
<div><strong>Mòdul:</strong> DWES · IES Maria Enríquez</div>
<div><strong>Curs acadèmic:</strong> 2026 / 2027</div>
</div>
</div>

<section class="capture-page">
<h1>1. Rutes registrades</h1>
<p>Comprovació amb <code>sail artisan route:list</code> dels noms de ruta del bloc.</p>
<article class="capture-card">
<figure>
<img src="capturasBloc2/part1/routelist.png" alt="Llistat de rutes de Laravel amb els noms de ruta del bloc">
<figcaption><code>route:list</code> mostra les rutes de la portada, el detall, l'accés, el registre i el panell.</figcaption>
</figure>
</article>
</section>

<section class="capture-page">
<h1>2–3. Detall d'una etiqueta</h1>
<p>La vista de detall mostra les dades de cada etiqueta. En el cas de l'Ametla, no es mostra una varietat perquè no en té.</p>
<table class="capture-grid details">
<tbody><tr>
<td class="capture-card">
<h2>2. Detall de Taronja</h2>
<p>Accés a <code>/etiquetes/1</code> des del nom del producte de la portada.</p>
<figure>
<img src="capturasBloc2/part1/etiqueta1.png" alt="Vista de detall de l'etiqueta Taronja">
<figcaption>Detall complet amb categoria, producte, varietat, descripció, autora i data.</figcaption>
</figure>
</td>
<td class="capture-card">
<h2>3. Detall d'Ametla</h2>
<p>Accés a <code>/etiquetes/3</code>.</p>
<figure>
<img src="capturasBloc2/part1/ametla.png" alt="Vista de detall de l'etiqueta Ametla sense varietat">
<figcaption>La varietat no apareix perquè el valor és nul.</figcaption>
</figure>
</td>
</tr></tbody>
</table>
</section>

<section class="capture-page url-error">
<h1>4. Comprovació d'URL incorrectes</h1>
<p>Identificador inexistent: <code>/etiquetes/99</code></p>
<article class="capture-card">
<figure>
<img src="capturasBloc2/part1/etiqueta99.png" alt="Error 404 per a una etiqueta inexistent">
<figcaption>No hi ha cap etiqueta amb l'identificador 99.</figcaption>
</figure>
</article>
</section>

<section class="capture-page url-error">
<h1>4. Comprovació d'URL incorrectes</h1>
<p>Identificador no numèric: <code>/etiquetes/abc</code></p>
<article class="capture-card">
<figure>
<img src="capturasBloc2/part1/etiquetaabc.png" alt="Error 404 per a un identificador no numèric">
<figcaption>La ruta només accepta identificadors numèrics.</figcaption>
</figure>
</article>
</section>

<section class="capture-page">
<h1>5. Rutes provisionals de navegació</h1>
<p>Comprovació de les pàgines provisionals d'accés i registre, i de les dues rutes del panell.</p>
<table class="capture-grid small-pages">
<tbody>
<tr><td class="capture-card" colspan="2">
<figure>
<img src="capturasBloc2/part1/accedir.png" alt="Ruta provisional d'accés">
<figcaption><code>/accedir</code></figcaption>
</figure>
</td>
</tr><tr><td class="capture-card" colspan="2">
<figure>
<img src="capturasBloc2/part1/registre.png" alt="Ruta provisional de registre">
<figcaption><code>/registre</code></figcaption>
</figure>
</td>
</tr><tr><td class="capture-card" colspan="2">
<figure>
<img src="capturasBloc2/part1/panell.png" alt="Ruta provisional de l'inici del panell">
<figcaption><code>/panell</code></figcaption>
</figure>
</td>
</tr><tr><td class="capture-card" colspan="2">
<figure>
<img src="capturasBloc2/part1/etiquetes.png" alt="Ruta provisional de les etiquetes del panell">
<figcaption><code>/panell/etiquetes</code></figcaption>
</figure>
</td></tr>
</tbody>
</table>
</section>

<section class="capture-page">
<h1>6. Prova del nom de la ruta</h1>
<p>La ruta s'ha provat amb el prefix curt <code>/e/{id}</code>; els enllaços generats amb <code>route()</code> continuen portant al detall correcte.</p>
<article class="capture-card">
<figure>
<img src="capturasBloc2/part1/e.png" alt="Vista de detall d'una etiqueta amb la URL curta /e/2">
<figcaption>El detall de Carxofa carrega correctament amb la URI curta <code>/e/2</code>.</figcaption>
</figure>
</article>
</section>

<section class="capture-page">
<h1>7. Generar una URL amb Tinker</h1>
<p>La funció <code>route()</code> genera l'adreça a partir del nom de la ruta i del seu paràmetre.</p>
<article class="capture-card terminal-capture">
<figure>
<img src="capturasBloc2/part1/tinker.png" alt="Tinker genera la URL de labels.show per a l'identificador 2">
<figcaption><code>route('labels.show', ['id' => 2])</code> retorna una URL acabada en <code>/etiquetes/2</code>.</figcaption>
</figure>
</article>
</section>

<section class="capture-page">
<h1>Part 2 · Llistat de rutes</h1>
<p>Han d'aparéixer <code>login</code>, <code>register</code>, <code>panel.index</code> i <code>panel.labels.index</code>, sense text provisional.</p>
<article class="capture-card terminal-capture">
<figure>
<img src="capturasBloc2/part2/routelist.png" alt="Llistat de rutes amb login, register, panel.index i panel.labels.index">
<figcaption><code>sail artisan route:list</code></figcaption>
</figure>
</article>
</section>

<section class="capture-page">
<h1>Part 2 · Formulari d'accés</h1>
<p>Formulari estret i centrat, dos camps, botó blau a l'ample i halo blau en el camp actiu.</p>
<article class="capture-card">
<figure>
<img src="capturasBloc2/part2/accedir.png" alt="Formulari d'accés amb dos camps, botó ample i camp actiu">
<figcaption><code>/accedir</code></figcaption>
</figure>
</article>
</section>

<section class="capture-page">
<h1>Part 2 · Formulari de registre</h1>
<p>Quatre camps; la contrasenya es mostra amb punts.</p>
<article class="capture-card">
<figure>
<img src="capturasBloc2/part2/registre.png" alt="Formulari de registre amb quatre camps">
<figcaption><code>/registre</code></figcaption>
</figure>
</article>
</section>

<section class="capture-page">
<h1>Part 2 · Panell i detall</h1>
<p><code>/panell</code> redirigix a <code>/panell/etiquetes</code>; les targetes tenen «Veure» i «Editar», i «Veure» obri el detall.</p>
<table class="capture-grid details">
<tbody><tr>
<td class="capture-card">
<h2>Llistat del panell</h2>
<figure>
<img src="capturasBloc2/part2/panelletiquetes.png" alt="Targetes del panell amb els enllaços Veure i Editar">
<figcaption><code>/panell/etiquetes</code></figcaption>
</figure>
</td>
<td class="capture-card">
<h2>Detall de l'etiqueta</h2>
<figure>
<img src="capturasBloc2/part2/detalletiqueta.png" alt="Detall de l'etiqueta oberta des del panell">
<figcaption>«Veure»: <code>/etiquetes/1</code></figcaption>
</figure>
</td>
</tr></tbody>
</table>
</section>

<section class="capture-page">
<h1>Part 2 · Prova del component d'input</h1>
<p>Canviar <code>rounded-xl</code> per <code>rounded-none</code>: els camps de les dos pàgines han de canviar alhora. Restaurar <code>rounded-xl</code>.</p>
<article class="capture-card">
<figure>
<img src="capturasBloc2/part2/accedeixRoundedNone.png" alt="Formulari d'accés amb els camps sense cantonades arrodonides">
<figcaption><code>/accedir</code></figcaption>
</figure>
</article>
</section>

