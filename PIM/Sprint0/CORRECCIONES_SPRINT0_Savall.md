# 📋 Correcciones del Sprint 0 — Revisión de Savall (23/11/2026)

> **Sesión:** Tutoría presencial individual del lunes 23 de noviembre de 2026.  
> **Objetivo:** Mejoras del documento Sprint 0 de cara a la elaboración del Sprint 1.  
> **Aviso:** Estas son correcciones y mejoras, NO implica que el doc estuviera mal hecho. Algunas son cambios de criterio del cliente (Savall).

---

## ✅ Correcciones Reales (hay que cambiar)

### 1. Portada con identidad visual propia
- **Problema:** La portada actual (`div.portada` con gradiente azul y grid de metadatos) grita "generada por IA". Funcional pero sin personalidad.
- **Solución:** Crear una portada completa con el logo definitivo de la app, el nombre oficial, imagen de fondo o elemento gráfico náutico. Estilo "portada de proyecto profesional", no "ficha técnica".
- **Dónde:** Primera página del documento Sprint 1 (y del Sprint 0 revisado si se reentrega).

### 2. Reestructuración de la numeración de bloques
- **Problema:** El índice actual usa `PARTE 1 → 1.1, 1.2, 1.3.1...` y `PARTE 2 → 2.1, 2.1.1...`. Savall quiere bloques grandes independientes.
- **Solución:** Renumerar como bloques principales: `1. Introducción`, `2. Especificaciones`, `3. Arquitectura`, `4. Propuesta Visual`, `5. Planificación`. El Anexo como bloque separado con `A1`, `A2`, `A3` en lugar de `2.1`, `2.2`, `2.3`.
- **Referencia:** Consultar `Sprint1 - Entregables Finales de Este Sprint.pdf` de Aules para ver si hay plantilla de estructura.

### 3. Especificaciones RF en tabla/lista (sección resumen 1.2)
- **Problema:** En la sección `1.2 Listado de Especificaciones` del Entregable Final, los requisitos RF-01 a RF-07 están escritos en un único párrafo de texto corrido dentro de una celda de tabla resumen.
- **Solución:** Expandir esa tabla o sustituirla por bloques individuales uno por uno (como sí están en el Reto 1C), o al menos convertirlos en lista con viñetas visibles.
- **Nota:** El Reto 1C (`Sprint 0_Reto_1C_CondeNoe.md`) SÍ tenía cada requisito en bloque `.req-box` individual. El problema es solo en el resumen del Entregable Final.

### 4. Añadir chatbot a requisitos principales
- **Problema:** En la entrevista Savall dijo que el chatbot era para versiones futuras → lo pusimos en sección 6 "Requisitos Futuras Versiones" (RF-F01). Ahora ha cambiado de criterio.
- **Solución:** Mover `RF-F01: Asistente conversacional` a los requisitos funcionales principales como `RF-08`, marcado como `Should Have` en la matriz MoSCoW.

### 5. Requisitos Técnicos (RT) — faltan algunos
- **Problema:** Savall menciona que faltan RT en comparación con alguna carpeta de recursos de Aules (no especificó cuál).
- **Acción pendiente:** Revisar la carpeta `otros recursos adicionales a entrevista...` de Aules PIM → Sprint 0 Reto 1B, y el PDF `RETO1C: Documento Spec` para ver si hay una lista de RT estándar de referencia.
- **Posibles RT que faltan:** Tiempo máximo de carga (ej. < 3 seg en 4G), compatibilidad de navegadores (Chrome/Safari/Firefox últimas 2 versiones), resolución mínima soportada.

### 6. Página dedicada a Política Legal (RL)
- **Problema:** Solo hay 2 RL en el doc; falta una página completa de política de privacidad/aviso legal.
- **Solución:** Usar un generador web de política legal (introduciendo qué hace la app y qué datos recoge) y añadir la página generada como sección `RL-03` o como Anexo `A4`.
- **Herramientas sugeridas:** iubenda.com, termsfeed.com, legalspace.app, o similares.

### 7. Eliminar referencia técnica `USUARIO.id_deporte_preferido` de la sección de Arquitectura
- **Problema:** En el punto del Header/Perfil de Usuario (sección 1.3 Arquitectura), aparece el nombre de campo de base de datos `USUARIO.id_deporte_preferido`, que no debería estar en la descripción de la interfaz de usuario.
- **Solución:** Sustituir por descripción en lenguaje natural: *"preferencia de deporte guardada en el perfil"*.

### 8. Añadir pie de página en los wireframes
- **Problema:** Los wireframes (móvil y PC) no incluyen un bloque `footer` en el diseño.
- **Solución:** Añadir sección de pie de página en los mockups del Sprint 1 con: copyright, enlaces legales, redes sociales.

### 9. Wireframe móvil — texto y botones más grandes
- **Problema:** Los valores meteorológicos y botones (selector de playa/deporte) son demasiado pequeños para usarse cómodamente bajo la luz del sol o en malas condiciones de visibilidad.
- **Solución:** En el rediseño del wireframe mobile para Sprint 1, aumentar significativamente el tamaño de tipografía de datos clave (viento, ola...) y hacer los botones más grandes (mínimo 48px de altura según Material Design).

### 10. Webcam — reconsiderar su posición en el layout
- **Problema:** Savall no quería que todo estuviera en una única pantalla sin corte; prefería que la webcam quedara más abajo o en otra sección.
- **Decisión pendiente:** Elegir entre: (a) mantener en la misma página con largo scroll y `sticky` en el header, o (b) mover la webcam a una sección/pestaña separada. Consultar con Savall en próxima tutoría.

### 11. Diagrama de Gantt — apaisado y legible
- **Problema:** La imagen del Gantt insertada en el doc resulta demasiado pequeña en A4 vertical.
- **Solución:** Regenerar el Gantt como imagen ancha (mínimo 1600px de ancho) con Mermaid o herramienta externa, e insertarlo en una página apaisada (`@page { size: A4 landscape; }`).

### 12. Paleta de colores — añadir muestra visual
- **Problema:** La tabla de colores tiene columnas: Nombre, HEX y Función, pero NO muestra el color real.
- **Solución:** Añadir una columna `Muestra` con un `<span>` o `<div>` con `background-color` del HEX correspondiente. Esto es obligatorio para documentos de identidad visual.
- **Ironía:** Se incluyó y luego se quitó porque "chirriaba". Hay que reponerlo.

### 13. Logo — simplificar diseño
- **Problema:** El logo actual tiene demasiados elementos: círculo exterior, rayitas de la rosa de los vientos, ola y estrella polar.
- **Solución según Savall:** Quitar la circunferencia exterior y las rayitas, quedarse solo con la ola + la circunferencia de estrella polar. Logo más limpio y legible en tamaños pequeños.

---

## ❌ Correcciones que NO eran errores (ya estaba bien hecho)

### A. Especificaciones del Reto 1C
El documento `Sprint 0_Reto_1C_CondeNoe.md` SÍ tenía los requisitos en bloques individuales correctamente. La confusión de Savall fue al mirar el resumen del Entregable Final, no el documento específico de specs.

### B. "¿Hay más páginas secundarias?"
La arquitectura de una sola pantalla dinámica está claramente documentada en la sección 1.3.1 Mapa Web. Savall no lo leyó o no lo recordaba. En el Sprint 1 añadir una nota aclaratoria más prominente al inicio: *"La aplicación funciona como Single Page Application dinámica: el contenido cambia según la selección, no hay páginas separadas adicionales"*.

### C. Chatbot en Futuras Versiones
Se puso ahí porque Savall lo indicó en la entrevista. Ahora ha cambiado de criterio → es un cambio del cliente, no un error.

---

## 📅 Prioridad de implementación para Sprint 1

| Prioridad | Corrección | Documento afectado |
|:---------:|:-----------|:-------------------|
| 🔴 Alta | Portada con identidad visual | Entregable Sprint 1 |
| 🔴 Alta | Especificaciones en bloques individuales | Entregable Sprint 1 |
| 🔴 Alta | Muestra de colores en tabla de paleta | Entregable Sprint 1 |
| 🔴 Alta | Pie de página en wireframes | Reto 2 Sprint 1 (DIW) |
| 🔴 Alta | Wireframes móvil más grandes | Reto 2 Sprint 1 (DIW) |
| 🟡 Media | Logo simplificado | Reto 2 Sprint 1 (DIW) |
| 🟡 Media | Gantt apaisado | Entregable Sprint 1 |
| 🟡 Media | Chatbot → requisito principal RF-08 | Entregable Sprint 1 |
| 🟡 Media | Página Política Legal (RL-03) | Entregable Sprint 1 |
| 🟡 Media | Eliminar `USUARIO.id_deporte_preferido` de Arquitectura | Entregable Sprint 1 |
| 🟢 Baja | Aclaración Single Page App | Entregable Sprint 1 |
| ⏳ Pendiente | RT que faltan (revisar carpeta Aules) | Tras revisar recursos Aules |
| ⏳ Pendiente | Decisión posición webcam en layout | Próxima tutoría con Savall |
