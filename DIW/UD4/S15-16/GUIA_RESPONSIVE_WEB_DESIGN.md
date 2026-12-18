# Guía práctica de Responsive Web Design

> **Propósito:** reunir los conceptos del curso de OpenWebinars y convertirlos en criterios reutilizables para las prácticas de DIW y futuros proyectos web.
>
> **Estado:** guía acumulativa. Actualizada el 17/12/2026 con las transcripciones compartidas por Noé: teoría responsive, proyecto práctico y 19 preguntas del test final (la pregunta 14 no estaba en el texto recibido).

## Índice

1. [Viewport](#1-viewport)
2. [Tipos de layout y fluidez](#2-tipos-de-layout-y-fluidez)
3. [Breakpoints](#3-breakpoints)
4. [Media queries](#4-media-queries)
5. [Mobile First y patrones responsive](#5-mobile-first-y-patrones-responsive)
6. [Imágenes responsive](#6-imágenes-responsive)
7. [Tablas responsive](#7-tablas-responsive)
8. [Texto responsive](#8-texto-responsive)
9. [Aplicación en el proyecto práctico](#9-aplicación-en-el-proyecto-práctico)
10. [Criterios prácticos para proyectos](#10-criterios-prácticos-para-proyectos)
11. [Temas pendientes del curso](#11-temas-pendientes-del-curso)
12. [Test final: preguntas y razonamientos](#12-test-final-preguntas-y-razonamientos)

## 1. Viewport

El **viewport** es el área disponible en la que el navegador muestra la página. En un ordenador suele coincidir con el área de contenido de la ventana del navegador. En móviles, la anchura usada para maquetar puede diferir del área que se ve físicamente, y el zoom puede cambiar el viewport visual sin cambiar el layout.

Conviene distinguir:

- **Layout viewport:** referencia que utiliza el navegador para calcular el diseño.
- **Visual viewport:** parte de la página que se ve en ese momento; puede cambiar al hacer zoom.
- **Píxeles físicos:** puntos reales de la pantalla.
- **Píxeles CSS o independientes del dispositivo:** unidades lógicas que utiliza el navegador.
- **DPR (device pixel ratio):** relación entre píxeles físicos y píxeles CSS.

Para que el navegador adapte el layout a la anchura real del dispositivo, incluir en el `<head>`:

```html
<meta name="viewport" content="width=device-width, initial-scale=1.0">
```

`width=device-width` ajusta el viewport de maquetación al ancho del dispositivo y `initial-scale=1.0` establece el zoom inicial. Sin esta configuración, una página diseñada para escritorio puede aparecer reducida en móvil y obligar a ampliar con zoom.

## 2. Tipos de layout y fluidez

| Tipo | Unidad habitual | Comportamiento | Consideración |
|---|---|---|---|
| **Fixed** | `px` | Mantiene dimensiones concretas. | Puede desbordarse en una pantalla estrecha. Útil solo cuando el tamaño realmente debe permanecer fijo. |
| **Elastic** | `em` o `rem` | Escala en relación con el tamaño de letra. | Respeta el escalado tipográfico, pero no se adapta necesariamente al ancho disponible. |
| **Fluid / liquid / relative** | `%` y otras unidades flexibles | Ajusta dimensiones al espacio disponible. | Es una base habitual del diseño responsive, pero por sí sola no garantiza una buena composición. |

Un diseño responsive combina **fluidez** —aprovechar el espacio disponible— con **cambios de composición** cuando el contenido deja de funcionar bien. No basta con reducir todo proporcionalmente: también puede ser necesario apilar, reorganizar u ocultar elementos secundarios.

## 3. Breakpoints

Un **breakpoint** es el umbral en el que cambia la presentación porque la composición actual deja de funcionar bien. Los breakpoints deben responder al contenido y al diseño, no únicamente a una lista de modelos de dispositivos.

El curso cita como referencia rangos habituales de Bootstrap:

- Menos de `576px`: pantallas pequeñas.
- Desde `576px`: móviles apaisados o pantallas pequeñas.
- Desde `768px`: tablets.
- Desde `992px`: escritorio.
- Desde `1200px`: pantallas grandes.

Son **referencias de un framework, no valores universales ni obligatorios**. Antes de fijar un breakpoint, conviene probar el diseño en anchuras intermedias y elegir el punto donde el contenido necesita realmente cambiar.

En un enfoque Mobile First suelen expresarse como anchuras mínimas:

```css
/* Estilos base para pantallas pequeñas */

@media screen and (min-width: 48rem) {
  /* Ajustes cuando hay espacio suficiente */
}
```

Los valores anteriores son ejemplos: deben decidirse según el contenido del proyecto.

## 4. Media queries

Las **media queries** permiten aplicar reglas CSS según características del dispositivo o del viewport, como anchura, altura, orientación, relación de aspecto o capacidades de color.

Forma general:

```css
@media tipo-de-medio and (condición) {
  /* Reglas que se aplican cuando coincide la condición */
}
```

Ejemplos:

```css
/* Pantallas de hasta 36rem */
@media screen and (max-width: 36rem) {
  .navegacion {
    /* Ajustes para el espacio reducido */
  }
}

/* Pantallas amplias en orientación apaisada */
@media screen and (min-width: 62rem) and (orientation: landscape) {
  .contenido {
    /* Ajustes para esta composición */
  }
}

/* Presentación impresa */
@media print {
  .navegacion,
  .boton {
    display: none;
  }
}
```

Tipos de medio más útiles en la práctica:

- `screen`: pantallas.
- `print`: impresión.
- `all`: todos los medios; es el comportamiento predeterminado si no se indica un tipo.

Las condiciones se pueden combinar con `and`; también existen operadores lógicos como `not` y `only`. Las media queries se pueden escribir en CSS —lo habitual para mantener una hoja de estilos cohesionada— o en el atributo `media` de un `<link>` cuando interesa cargar hojas distintas según el medio.

## 5. Mobile First y patrones responsive

### Mobile First

Empezar por la pantalla pequeña ayuda a priorizar el contenido y las funciones esenciales. Después se amplía o reorganiza la interfaz en los breakpoints donde el espacio adicional lo justifique.

Secuencia recomendada:

1. Definir el contenido y las acciones imprescindibles.
2. Construir una versión legible y funcional en una pantalla estrecha.
3. Comprobar cuándo el diseño base deja de funcionar.
4. Añadir breakpoints y cambios de composición necesarios.
5. Verificar de nuevo el resultado en distintos anchos, no solo en dos tamaños prefijados.

### Patrones comunes

- **Column Drop:** las columnas se apilan progresivamente al reducirse el espacio. Es un patrón sencillo para pasar de varias columnas a una.
- **Mostly Fluid:** una cuadrícula flexible cambia de tamaño y, en ciertos breakpoints, reorganiza o apila columnas.
- **Layout Shifter:** la disposición cambia de forma significativa entre tamaños; no se limita a estrechar los mismos elementos.
- **Off Canvas:** contenido secundario se mantiene fuera del área visible en pantallas pequeñas y se muestra mediante una interacción, normalmente un menú.
- **Tiny Tweaks:** pequeños ajustes —espaciado, tamaño de texto o alineación— conservan esencialmente la misma estructura.
- **Híbrido:** combina varios patrones según la sección de la página.

El patrón se elige por el contenido y la tarea del usuario. No se debe ocultar información necesaria solo para que una composición quepa.

## 6. Imágenes responsive

Las imágenes pueden representar una parte importante del peso de una página. El reto es equilibrar calidad visual, rendimiento y encuadre para cada tamaño de pantalla.

Al elegir recursos, tener en cuenta:

- El tamaño al que se mostrará la imagen en el diseño.
- El ancho del viewport y el espacio que ocupa la imagen.
- La densidad de píxeles de la pantalla (DPR): una pantalla 2x necesita aproximadamente el doble de píxeles físicos que el tamaño CSS mostrado para conservar nitidez.
- El coste de descargar un archivo mayor del necesario.

### Ajuste fluido con CSS

Para evitar que una imagen exceda el ancho de su contenedor:

```css
img {
  display: block;
  max-width: 100%;
  height: auto;
}
```

`max-width: 100%` permite reducirla si el contenedor es más estrecho; `height: auto` conserva la proporción. Si se establece además un ancho de diseño, puede usarse `width: 100%` con un `max-width` adecuado. SVG es especialmente útil para iconos, logotipos e ilustraciones vectoriales porque escala sin pixelarse; no suele ser el formato apropiado para fotografías.

### Variantes de resolución con `srcset`

Cuando la imagen ocupa una anchura CSS conocida y se ofrecen variantes para distintas densidades, se pueden usar descriptores `x`:

```html
<img
  src="img/foto-800.jpg"
  srcset="img/foto-800.jpg 1x, img/foto-1600.jpg 2x"
  alt="Descripción de la fotografía">
```

Para ofrecer varios anchos de archivo, se usan descriptores `w` junto con `sizes`:

```html
<img
  src="img/foto-800.jpg"
  srcset="img/foto-400.jpg 400w,
          img/foto-800.jpg 800w,
          img/foto-1600.jpg 1600w"
  sizes="(min-width: 60rem) 50vw, 100vw"
  alt="Descripción de la fotografía">
```

`srcset` enumera las fuentes disponibles. `sizes` informa al navegador de cuánto espacio ocupará la imagen en el layout; el navegador combina esa información con el viewport y la densidad de pantalla para elegir una fuente. Los descriptores `x` y `w` son alternativas distintas y no se mezclan dentro del mismo `srcset`.

### Dirección de arte con `<picture>`

Cuando no basta con cambiar la resolución y se necesita un encuadre o una imagen diferente según el espacio —por ejemplo, una fotografía apaisada en escritorio y un recorte centrado en móvil—, se puede usar `<picture>`:

```html
<picture>
  <source media="(min-width: 36rem)" srcset="img/paisaje-amplio.jpg">
  <img src="img/paisaje-vertical.jpg" alt="Descripción del paisaje">
</picture>
```

El navegador evalúa los `<source>` y usa el `<img>` como alternativa y como elemento que aporta el texto `alt`. Conviene ordenar las fuentes desde la condición más específica. Esta técnica se conoce como **art direction**: permite cambiar el recorte o la composición, no solo el tamaño del mismo archivo.

En un proyecto real pueden combinarse dirección de arte y variantes de resolución. Hay que comprobar la apariencia en pantallas de densidad normal y alta, y evitar descargar imágenes sobredimensionadas sin necesidad.

## 7. Tablas responsive

Las tablas anchas pueden provocar scroll horizontal en toda la página. No existe una solución universal; la elección depende de la importancia de los datos y de la comparación que el usuario necesite hacer.

### Ocultar columnas secundarias

Puede ser razonable ocultar columnas prescindibles en pantallas estrechas. Se prioriza la información, pero se pierde contenido en ese tamaño; no se deben ocultar datos esenciales ni depender solo del cambio visual para comunicar información importante.

```css
@media screen and (max-width: 36rem) {
  .tabla .columna-secundaria {
    display: none;
  }
}
```

Las clases se aplicarían tanto a las celdas `<th>` como a las `<td>` de esa columna. En tablas HTML semánticas hay que conservar encabezados claros y comprobar que la información restante sigue teniendo sentido.

### Reorganizar cada fila como una ficha

En algunos casos cada fila puede presentarse como una lista o ficha apilada. Así se conserva la información, pero se pierde parte de la comparación directa entre filas y la tabla puede ocupar mucho más espacio vertical. Si se cambia la presentación, cada valor debe seguir asociado de forma comprensible a su encabezado; no basta con ocultar el `<thead>` y mostrar celdas sin contexto.

### Limitar el scroll a la tabla

Si es importante conservar todas las columnas y compararlas, se puede permitir scroll horizontal únicamente en un contenedor:

```html
<div class="tabla-scroll" tabindex="0" role="region" aria-label="Datos comparativos">
  <table>
    <!-- Tabla con caption, encabezados y datos -->
  </table>
</div>
```

```css
.tabla-scroll {
  max-width: 100%;
  overflow-x: auto;
}
```

Esta alternativa conserva los datos y la estructura tabular, aunque el usuario debe desplazarse horizontalmente dentro de la tabla. El contenedor enfocable permite acceder al desplazamiento con teclado; el nombre accesible ayuda a entender qué región se desplaza. Se deben mantener los encabezados, el `<caption>` y el marcado semántico requerido por la práctica.

## 8. Texto responsive

El texto también debe adaptarse. Un tamaño demasiado pequeño dificulta la lectura; líneas excesivamente largas o muy cortas pueden hacer que el seguimiento visual sea incómodo. Como orientación, el curso propone líneas de alrededor de **60–80 caracteres**, no como una regla rígida para todos los componentes.

Un contenedor de lectura puede limitar su ancho con `ch`, unidad aproximada al ancho del carácter `0` de la fuente:

```css
.texto {
  max-width: 65ch;
  line-height: 1.5;
}
```

Las unidades relativas al viewport son:

- `vw`: porcentaje del ancho del viewport.
- `vh`: porcentaje de su altura.
- `vmin`: porcentaje de la dimensión menor entre ancho y alto.
- `vmax`: porcentaje de la dimensión mayor entre ancho y alto.

Por ejemplo, `1vw` equivale al 1% del ancho del viewport. Estas unidades permiten escalar, pero un tamaño definido solo con `vw` puede quedar demasiado pequeño en móviles o demasiado grande en pantallas amplias. Es preferible limitarlo entre valores legibles:

```css
.titulo {
  font-size: clamp(1.5rem, 1.1rem + 1.5vw, 2.5rem);
}
```

`clamp(mínimo, valor preferido, máximo)` permite una escala fluida sin superar límites. También se puede resolver con `calc()` y media queries cuando el diseño lo requiera. Priorizar legibilidad en móviles y tablets; no es necesario impedir que el texto haga *reflow* al cambiar el ancho.

## 9. Aplicación en el proyecto práctico

El miniproyecto del vídeo ya se ha realizado siguiendo los pasos mostrados; sus archivos se han descargado junto con el certificado del curso. Noé entiende la mayor parte del resultado, pero iniciar una solución propia y traducir una idea a pasos de código sigue siendo un objetivo de práctica. Está previsto repasar el proyecto y entregar la actividad el 18/12/2026.

Mientras tanto, esta lista sirve como revisión general, no como sustituto del enunciado:

1. Añadir la configuración del viewport y empezar por la presentación móvil.
2. Comprobar qué partes necesitan una composición diferente y definir breakpoints según el contenido.
3. Revisar imágenes: dimensiones, variantes, `alt` y encuadre.
4. Probar tablas con la estrategia adecuada y conservar el contexto de sus encabezados.
5. Comprobar tamaño de texto, longitud de línea y reflujo.
6. Probar anchos estrechos, intermedios y amplios; verificar que no aparece scroll horizontal en toda la página.

## 10. Criterios prácticos para proyectos

- Incluir siempre la etiqueta `viewport` en el `<head>`.
- Aplicar Mobile First y añadir únicamente los breakpoints que resuelvan problemas observables.
- Evitar anchos fijos que provoquen scroll horizontal; limitar el ancho de líneas o contenedores en pantallas grandes cuando mejore la lectura.
- Revisar navegación, formularios, tablas, imágenes y controles en anchuras estrechas e intermedias.
- Mantener contenido y funciones esenciales disponibles en todos los tamaños.
- Comprobar el resultado con zoom y con diferentes anchos de ventana.
- En las prácticas de DIW, conservar HTML semántico, formularios etiquetados y los criterios de validación descritos en [NORMAS_ENTREGA.md](../../../gestion/NORMAS_ENTREGA.md).

## 11. Temas pendientes del curso

Contenido de la sección «Diseño responsive» ya resumido en esta guía: viewport, tipos de layout y breakpoints, media queries, patrones responsive, imágenes, tablas y texto.

Pendiente de revisar y añadir:

- Proyecto práctico: documentar los requisitos y pasos concretos a partir del vídeo y de los archivos descargados.
- Contenido adicional y criterios relevantes para el examen.

## 12. Test final: preguntas y razonamientos

Resumen de las preguntas compartidas, expresado como guía de estudio y no como transcripción literal. Se conservan el número, el concepto evaluado, la respuesta esperada y el razonamiento. El material recibido contiene las preguntas 1–13 y 15–20; **no incluye la pregunta 14**. «Multirrespuesta» indica que el test permite marcar más de una opción.

1. **Layout Shifter.** Respuesta: el diseño global cambia de forma significativa en los breakpoints. No es simplemente apilar columnas (Column Drop), sacar contenido del viewport (Off Canvas) ni combinar patrones distintos (Híbrido).
2. **Tabla envuelta en un contenedor con `overflow-x: auto`.** Respuesta: scroll horizontal controlado para la tabla; el desplazamiento queda en su contenedor, no en toda la página.
3. **Qué puede consultar una media query.** Respuesta: todas las opciones —orientación, dimensiones/proporciones y capacidades de color— son características consultables.
4. **Definición de viewport.** Respuesta: el área donde el navegador renderiza la página. No equivale necesariamente a toda la pantalla física.
5. **Viewports en móvil y tablet.** Respuesta: se distinguen layout viewport y visual viewport. El primero sirve de referencia para maquetar; el segundo es la parte que ve el usuario y puede cambiar al hacer zoom.
6. **Inconveniente de un layout Elastic.** Respuesta: puede ser difícil calcular sus dimensiones. `em`/`rem` escalan con el tamaño tipográfico, pero no hacen que el layout se adapte por sí solo al ancho del viewport; en la clasificación del curso, el tipo fluido es la base responsive.
7. **Off Canvas.** Respuesta: algunos elementos quedan fuera del área visible en ciertos tamaños y se muestran mediante una interacción.
8. **Breakpoint.** Respuesta: anchura en la que se aplica un cambio de diseño. Se elige para adaptar la composición; no significa que se espere a que la página se rompa.
9. **Longitud de línea orientativa.** Respuesta: entre 60 y 80 caracteres, como referencia de legibilidad y no como regla inflexible.
10. **Media queries que aplican `display: none` a celdas `th`/`td`.** Respuesta: ocultar columnas según el ancho de pantalla. Con los umbrales del ejemplo, al bajar de 768 px se oculta la columna secundaria y por debajo de 576 px se ocultan también las celdas de la primera; las condiciones se solapan.
11. **Viewport en desktop/laptop.** Respuesta: el área de contenido de la ventana del navegador, no necesariamente todo el monitor.
12. **Tipo de layout más adecuado como base responsive.** Respuesta: Fluid, porque sus dimensiones se ajustan al espacio disponible.
13. **Párrafo azul con una regla roja bajo `min-width: 576px`, en una pantalla de 400 px.** Respuesta: azul. La media query no coincide, así que permanece el estilo base.
14. **No incluida en el texto recibido.** No se infiere ni se inventa la pregunta o su respuesta.
15. **Función del layout viewport en móvil/tablet.** Respuesta: es el área que el navegador toma como referencia para aplicar estilos y calcular el layout; no es la zona visual.
16. **Layout Fixed (multirrespuesta).** Respuestas: ofrece control sobre dimensiones; puede tener sentido si ciertas proporciones no deben cambiar; puede causar scroll horizontal en pantallas pequeñas. `em` corresponde al layout Elastic, no al Fixed.
17. **Por qué importa el diseño responsive (multirrespuesta según la aclaración del test).** Respuestas esperadas: los usuarios acceden desde dispositivos variados y la compatibilidad móvil puede influir en la visibilidad en buscadores. La primera es la razón de diseño central. La frase «Google penaliza» es una simplificación: no debe interpretarse como que toda página no responsive recibe automáticamente una penalización universal.
18. **Unidades para texto responsive.** Respuesta esperada por el curso: unidades relativas al viewport (`vw`, `vh`, `vmin`, `vmax`) permiten escalar con la pantalla. En código real, conviene limitar el resultado con `clamp()` para mantener legibilidad.
19. **Art direction en imágenes.** Respuesta: mostrar una imagen o un encuadre alternativo según las características del viewport, normalmente con `<picture>` y `<source>`. No es solo servir otra resolución del mismo recurso (`srcset`/`sizes`).
20. **Problemas habituales del texto responsive.** Respuesta: todas las opciones —texto demasiado pequeño y líneas demasiado cortas o demasiado largas pueden perjudicar la lectura.
