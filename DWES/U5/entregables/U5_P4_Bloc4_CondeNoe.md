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

.capture-card h2 {
    color: #334155;
    font-size: 14pt;
    margin: 0 0 5px;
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
    padding: 3mm 0;
    vertical-align: top;
}

.capture-stack img {
    max-height: 38mm;
    width: 100%;
}

.terminal-capture img {
    max-height: 145mm;
}

</style>

<div class="cover">
<p class="eyebrow">Desenvolupament Web en Entorn Servidor · 2n DAW</p>
<h1>Unitat 5 · Laravel i Sail</h1>
<h2>Pràctica U5_P4 · Models, Eloquent i consultes</h2>
<div class="metadata">
<div><strong>Alumne:</strong> Noé Conde Vila</div>
<div><strong>Mòdul:</strong> DWES · IES Maria Enríquez</div>
<div><strong>Curs acadèmic:</strong> 2026 / 2027</div>
</div>
</div>

<section class="capture-page">
<h1>1. Migracions</h1>
<p>Execució de les migracions i càrrega de les dades inicials amb Sail.</p>
<article class="capture-card terminal-capture">
<figure>
<img src="capturasBloc4/migrate.png" alt="Resultat de migrate:fresh --seed">
<figcaption><code>sail artisan migrate:fresh --seed</code> acaba sense errors.</figcaption>
</figure>
</article>
</section>

<section class="capture-page">
<h1>2. Dades inicials de la base de dades</h1>
<p>phpMyAdmin mostra les quantitats esperades: 3 usuaris, 15 etiquetes i 4 categories.</p>
<table class="capture-stack">
<tbody>
<tr><td class="capture-card"><figure>
<img src="capturasBloc4/users.png" alt="Taula users amb tres registres">
<figcaption><code>users</code>: 3 registres.</figcaption>
</figure></td></tr>
<tr><td class="capture-card"><figure>
<img src="capturasBloc4/labels.png" alt="Taula labels amb quinze registres">
<figcaption><code>labels</code>: 15 registres.</figcaption>
</figure></td></tr>
<tr><td class="capture-card"><figure>
<img src="capturasBloc4/categories.png" alt="Taula categories amb quatre registres">
<figcaption><code>categories</code>: 4 registres.</figcaption>
</figure></td></tr>
</tbody>
</table>
</section>

<section class="capture-page">
<h1>3. Model Label i comprovacions</h1>
<p>La sortida de <code>model:show</code> mostra la taula, les relacions i els atributs Fillable. Els greps comproven les referències que s'havien de retirar de les vistes.</p>
<article class="capture-card terminal-capture">
<figure>
<img src="capturasBloc4/showLabelGreps.png" alt="Model Label i comprovacions grep en la terminal">
<figcaption><code>id</code> i <code>user_id</code> no són Fillable. Els dos accessos a array detectats es van corregir; en repetir el grep ja no apareixen coincidències.</figcaption>
</figure>
</article>
</section>

<section class="capture-page">
<h1>4–5. Rutes i resposta 404</h1>
<p>La ruta de detall està registrada i una etiqueta inexistent respon amb una pàgina 404.</p>
<article class="capture-card terminal-capture">
<figure>
<img src="capturasBloc4/routelist.png" alt="Llistat de rutes de Laravel">
<figcaption><code>route:list</code> inclou la ruta de detall <code>etiquetes/{label}</code>.</figcaption>
</figure>
</article>
<article class="capture-card">
<figure>
<img src="capturasBloc4/error404.png" alt="Pàgina 404 per a l'URL /etiquetes/9999">
<figcaption><code>/etiquetes/9999</code>: no existeix cap etiqueta amb aquest identificador.</figcaption>
</figure>
</article>
</section>

<section class="capture-page">
<h1>6. Portada i paginació</h1>
<p>La portada mostra sis etiquetes per pàgina i els controls per a navegar per les tres pàgines.</p>
<article class="capture-card">
<figure>
<img src="capturasBloc4/portada.png" alt="Portada amb sis targetes i controls de paginació">
<figcaption>La portada mostra les targetes i la paginació inferior.</figcaption>
</figure>
</article>
</section>

<section class="capture-page">
<h1>7. Llistat del panell</h1>
<p>El panell mostra les etiquetes amb les accions disponibles per a cada targeta.</p>
<article class="capture-card">
<figure>
<img src="capturasBloc4/panell.png" alt="Llistat d'etiquetes del panell">
<figcaption><code>/panell/etiquetes</code>, amb les accions «Veure» i «Editar».</figcaption>
</figure>
</article>
</section>

<section class="capture-page">
<h1>8. Detall d'una etiqueta</h1>
<p>La vista de detall mostra el marcador, la categoria, el producte, la varietat, la descripció, el pes i la data d'envasat.</p>
<article class="capture-card">
<figure>
<img src="capturasBloc4/tarjetaDetall.png" alt="Detall de l'etiqueta Llentia">
<figcaption><code>/etiquetes/15</code>: detall de Llentia, categoria Llegums.</figcaption>
</figure>
</article>
</section>

<section class="capture-page">
<h1>9. Protecció contra el lazy loading</h1>
<p>La protecció està activada en <code>AppServiceProvider</code> durant el desenvolupament.</p>
<article class="capture-card">
<figure>
<img src="capturasBloc4/lazy.png" alt="AppServiceProvider amb preventLazyLoading activat">
<figcaption><code>Model::preventLazyLoading(! $this->app->isProduction())</code> detecta relacions carregades tard.</figcaption>
</figure>
</article>
</section>

<section class="capture-page">
<h1>10. Mesura de consultes amb Tinker</h1>
<p>Tinker registra les consultes SQL generades en reproduir la càrrega de la portada amb eager loading.</p>
<article class="capture-card terminal-capture">
<figure>
<img src="capturasBloc4/tinker.png" alt="Quatre consultes SQL registrades en Tinker">
<figcaption>El registre consultat amb Tinker mostra quatre consultes: recompte per a la paginació, etiquetes, usuaris i categories.</figcaption>
</figure>
</article>
<h2>Explicació de l'optimització de consultes</h2>
<p>Un bucle normal recorre cada etiqueta i consulta per separat les relacions que necessita per a cadascuna. Així, les consultes augmenten a mesura que creix el nombre d'etiquetes. Amb <code>with()</code> al controlador, carreguem en grup les relacions necessàries i les tenim disponibles en memòria, evitant consultes innecessàries i fent que la web siga més àgil.</p>
</section>
