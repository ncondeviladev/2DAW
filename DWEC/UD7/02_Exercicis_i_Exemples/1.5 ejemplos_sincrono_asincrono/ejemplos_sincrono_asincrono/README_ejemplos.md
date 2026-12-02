# Ejemplos listos para ejecutar
 Ábrelos con doble clic en tu navegador y funcionarán sin necesidad de servidor.

## Lista de archivos

1. `01_estatica.html` — Página estática.
2. `02_dinamica_dom.html` — DOM dinámico sin recargar.
3. `03_form_sincrono.html` — Envío síncrono con formulario (recarga la página).
4. `04_fetch_asincrono.html` — Búsqueda asíncrona con `fetch()`.
5. `05_autocompletado.html` — Sugerencias de autocompletado.
6. `06_filtros_tiempo_real.html` — Filtros en tiempo real por categoría.
7. `07_dashboard_polling.html` — Dashboard con polling cada 5s.
8. `08_chat_websocket.html` — Chat en tiempo real (WebSocket simulado).
9. `09_notificaciones_sse.html` — Notificaciones (SSE simulado).

## Formato de resultados
Cada ejemplo muestra un bloque JSON en un `<pre>` con el siguiente **formato clave**:

```json
{
  "ejemplo": "<nombre>",
  "estado": "ok|error",
  "...": "campos específicos de cada ejemplo",
  "timestamp": "ISO"
}
```

## Notas
- Para que **funcionen sin servidor**, los ejemplos que dependían de `/api/*`, WebSocket y SSE utilizan **simulaciones** incluidas en cada archivo.