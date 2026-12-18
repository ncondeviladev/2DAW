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
    min-height: 235mm;
    display: flex;
    flex-direction: column;
    justify-content: center;
    text-align: center;
    page-break-after: always;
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

.capture-card figure {
    margin: 0;
    page-break-inside: avoid;
    text-align: center;
}

.capture-card img {
    border: 1px solid #e2e8f0;
    display: block;
    margin: 0 auto;
    max-height: 170mm;
    max-width: 100%;
    object-fit: contain;
}

.capture-card figcaption {
    color: #64748b;
    font-size: 8.5pt;
    margin-top: 4px;
}

.capture-stack {
    border-collapse: collapse;
    width: 100%;
}

.capture-stack td {
    border: 0;
    padding: 2mm 0;
    vertical-align: top;
}

.capture-stack img {
    max-height: 50mm;
    width: 100%;
}

.registration-stack img {
    max-height: 90mm;
}
</style>

<div class="cover">
<p class="eyebrow">Desenvolupament Web en Entorn Servidor · 2n DAW</p>
<h1>Unitat 5 · Laravel i Sail</h1>
<h2>Pràctica U5_P5 · Formularis</h2>
<div class="metadata">
<div><strong>Alumne:</strong> Noé Conde Vila</div>
<div><strong>Mòdul:</strong> DWES · IES Maria Enríquez</div>
<div><strong>Curs acadèmic:</strong> 2026 / 2027</div>
</div>
</div>

<section class="capture-page">
<h1>1. Rutes del panell</h1>
<p><code>sail artisan route:list --path=panell</code> mostra les sis rutes del recurs, amb noms <code>panel.labels.*</code> i URLs amb <code>nova</code> i <code>editar</code>.</p>
<article class="capture-card">
<figure>
<img src="capturasBloc5/1routelist.png" alt="Llistat de les set rutes de l'aplicació">
</figure>
</article>
</section>

<section class="capture-page">
<h1>2. Vista del formulari de registre</h1>
<p>A <code>resources/views/auth/register.blade.php</code>, canvia l'<code>action</code> del formulari i afig <code>@csrf</code>.</p>
<article class="capture-card">
<figure>
<img src="capturasBloc5/2novaetiqueta.png" alt="Vista Blade del formulari de registre">
</figure>
</article>
</section>

<section class="capture-page">
<h1>3. Validació del formulari</h1>
<p>El formulari mostra els errors de validació en valencià i conserva els valors introduïts (<code>old()</code>).</p>
<article class="capture-card">
<figure>
<img src="capturasBloc5/3formulari.png" alt="Formulari d'etiqueta amb errors de validació">
</figure>
</article>
</section>

<section class="capture-page">
<h1>4. Usuari de prova i camp manipulat</h1>
<p>Guardar crea l'etiqueta amb l'usuari de prova com a autor, i un <code>user_id</code> manipulat s'ignora.</p>
<article class="capture-card">
<figure>
<img src="capturasBloc5/4etiquetamanipulada.png" alt="Codi amb user_id manipulat i fila guardada amb l'usuari de prova">
</figure>
</article>
</section>

<section class="capture-page">
<h1>5. Model i validació</h1>
<p><code>Label</code> té <code>#[Fillable]</code> (sense <code>#[Unguarded]</code>), i <code>store()</code> i <code>update()</code> usen <code>LabelRequest</code> i <code>validated()</code>.</p>
<article class="capture-card">
<figure>
<img src="capturasBloc5/5label.png" alt="Model Label amb Fillable i controlador amb LabelRequest">
</figure>
</article>
</section>

<section class="capture-page">
<h1>6. Edició de l'etiqueta</h1>
<p>Editar mostra les dades precarregades, guarda sobre la mateixa fila i el formulari du <code>_method</code> amb <code>PUT</code>.</p>
<article class="capture-card">
<figure>
<img src="capturasBloc5/6editput.png" alt="Formulari d'edició amb el camp ocult _method PUT">
</figure>
</article>
</section>

<section class="capture-page">
<h1>7. Eliminació de l'etiqueta</h1>
<p>Esborrar demana confirmació i elimina la fila (<code>DELETE</code>).</p>
<article class="capture-card">
<figure>
<img src="capturasBloc5/7delete.png" alt="Diàleg de confirmació abans d'esborrar una etiqueta">
</figure>
</article>
</section>

<section class="capture-page">
<h1>8. Missatges de confirmació</h1>
<p>Guardar, actualitzar i esborrar mostren la barra de confirmació, que desapareix en recarregar.</p>
<table class="capture-stack">
<tbody>
<tr><td class="capture-card"><figure>
<p>Crea una etiqueta: en tornar al llistat apareix a dalt una barra taronja amb «Etiqueta guardada correctament.».</p>
<img src="capturasBloc5/8confirm%20(2).png" alt="Missatge d'etiqueta guardada correctament">
</figure></td></tr>
<tr><td class="capture-card"><figure>
<p>Edita una etiqueta: en tornar al llistat apareix el missatge «Etiqueta actualitzada correctament.».</p>
<img src="capturasBloc5/8confirm.png" alt="Missatge d'etiqueta actualitzada correctament">
</figure></td></tr>
<tr><td class="capture-card"><figure>
<p>Esborra una etiqueta: en tornar al llistat apareix el missatge «Etiqueta esborrada correctament.».</p>
<img src="capturasBloc5/8confirm%20(3).png" alt="Missatge d'etiqueta esborrada correctament">
</figure></td></tr>
</tbody>
</table>
</section>

<section class="capture-page">
<h1>9. Filtre per categoria</h1>
<p>El filtre per categoria funciona a la portada, manté la selecció i la paginació.</p>
<article class="capture-card">
<figure>
<img src="capturasBloc5/9filtre.png" alt="Portada filtrada per categoria">
</figure>
</article>
</section>

<section class="capture-page">
<h1>10. Registre de l'usuari</h1>
<p>Escriu dos contrasenyes diferents: el missatge «Les dos contrasenyes no coincidixen.» ix sota el camp <em>Contrasenya</em>. El nom i el correu es conserven; els camps de contrasenya queden buits.</p>
<table class="capture-stack registration-stack">
<tbody>
<tr><td class="capture-card"><figure>
<img src="capturasBloc5/10contrasenya.png" alt="Error quan les dues contrasenyes no coincideixen">
</figure></td></tr>
<tr><td class="capture-card"><figure>
<p>Escriu dades correctes: et porta a <code>/accedir</code>, amb la barra taronja «Compte creat correctament. Ja pots accedir.».</p>
<img src="capturasBloc5/10redirigix.png" alt="Registre correcte i redirecció a la pàgina d'accés">
</figure></td></tr>
</tbody>
</table>
</section>

<section class="capture-page">
<h1>11. Rutes de l'aplicació</h1>
<p>No hi ha cap enllaç escrit a mà: tots van amb <code>route()</code>.</p>
<article class="capture-card">
<figure>
<img src="capturasBloc5/11web.png" alt="Definició de les rutes de l'aplicació a web.php">
</figure>
</article>
</section>
