# Guía viva de desarrollo — SeaSpot

> **Propósito:** mantener en un único sitio las decisiones de producto, arquitectura y funcionamiento que deben guiar el desarrollo del Sprint 2 y siguientes. Actualizarla cuando el equipo o el profesorado confirme cambios; no sustituye los entregables oficiales ni el Gantt.
>
> **Última actualización:** 16/12/2026, después de la reunión de inicio del Sprint 2.

## Cómo interpretar esta guía

- **Acordado / base aprobada:** procede de los entregables presentados de Sprint 0 y Sprint 1.
- **Indicación de reunión:** requisito o dirección comunicada en la reunión del 16/12.
- **Pendiente de concretar:** propuesta que requiere decisión, prueba de viabilidad o definición de criterios antes de implementarse.
- Si una decisión posterior contradice la base aprobada, actualizar esta guía y anotar qué cambió y por qué.

## 1. Producto y alcance

### Base aprobada

- SeaSpot es una aplicación web **mobile-first** para consultar condiciones costeras y orientar la práctica de deportes náuticos.
- Los tres spots iniciales son **Piles, Gandia y Dénia**. No ampliar el catálogo inicial sin revisar alcance e hitos del Gantt.
- La pantalla principal permite seleccionar spot, deporte y franja temporal: **Ahora, +4 h, +8 h y +24 h**.
- La información meteorológica y marítima se presenta de forma legible —incluido el semáforo **Ideal / Precaución / No apto** y su porcentaje—, junto con los datos que lo contextualizan.
- Los deportes contemplados son kitesurf, windsurf, surf, paddle surf y natación en aguas abiertas.
- Se mantienen las pantallas previstas en Sprint 1: página principal dinámica, acceso/perfil y política legal.

### Funciones exigidas para el desarrollo

- La valoración de las condiciones debe incorporar IA; no basta con dejar el cálculo anterior basado únicamente en reglas internas.
- La aplicación debe incluir un chatbot con IA.
- Debe existir una zona de administración para gestionar spots y usuarios.
- La experiencia debe contemplar conectividad intermitente y mostrar al usuario cuándo se actualizaron los datos disponibles.

## 2. Arquitectura y modelo de datos

### Base aprobada en Sprint 1

- **Backend y vistas:** Laravel 13 con Blade; mantener JavaScript puntual para interacciones dinámicas, evitando separar el proyecto en una SPA/API sin una necesidad aprobada.
- **Persistencia:** MySQL 8. El servidor centraliza las consultas externas para evitar que cada navegador llame directamente a las fuentes.
- **Tablas de dominio aprobadas:** `spot`, `deporte`, `usuario` y `prevision_spot`, además de las tablas de infraestructura que requiera Laravel.
- `spot` guarda nombre, slug, municipio, latitud, longitud y URL de webcam opcional.
- `deporte` contiene los límites de condiciones definidos para cada modalidad.
- `usuario` conserva perfil y preferencias de spot y deporte.
- `prevision_spot` almacena datos por spot y hora, con `obtenido_en` para conocer la antigüedad de la captura.
- La previsión horaria se consulta en UTC y se presenta en la zona horaria elegida por la aplicación.

## 3. Fuentes meteorológicas y limpieza de datos

### Situación anterior

Sprint 1 definió Open-Meteo Weather y Marine como fuentes y decidió centralizar las peticiones en el servidor. La reunión del 16/12 indicó estudiar **fuentes adicionales**.

### Criterios para incorporar otra fuente

No añadir fuentes solo para aumentar su número. Antes de integrar cada una, documentar:

1. Qué variable concreta aporta y qué función de SeaSpot la necesita.
2. Cobertura geográfica y temporal para los spots seleccionados.
3. Formato, unidades, frecuencia, límites de uso, atribución y condiciones de licencia.
4. Cómo se normaliza y relaciona con el spot y la hora de `prevision_spot`.
5. Qué ocurre si la fuente falta, discrepa con otra o no responde.

**Pendiente:** identificar fuentes candidatas y acordar cuáles se integrarán. Hasta entonces, Open-Meteo sigue siendo la base existente; no se presupone que una fuente adicional ya esté seleccionada.

### Limpieza previa al uso por IA

- El backend obtiene las respuestas de las APIs, valida su estructura y normaliza nombres de campos, unidades, fechas y valores ausentes.
- Se envía a la IA únicamente el subconjunto limpio y pertinente para la consulta; no el JSON bruto completo ni datos personales del usuario.
- Conservar la procedencia y la hora de obtención de los datos para poder explicar qué información se usó.
- Tratar campos ausentes o inválidos explícitamente; no convertirlos en valores meteorológicos inventados.

## 4. Valoración de condiciones mediante IA

### Requisito de funcionamiento

- La IA participa en la evaluación para el **spot, deporte y franja temporal** seleccionados.
- El servidor construye un prompt para cada consulta de valoración e incluye el contexto necesario y los datos meteorológicos normalizados.
- La respuesta debe ajustarse a los campos que consume SeaSpot: porcentaje o puntuación, estado del semáforo (**Ideal / Precaución / No apto**) y una explicación breve, si así se confirma en el contrato de salida.
- El backend valida y adapta la respuesta al formato interno antes de mostrarla; no se inserta texto arbitrario de la IA directamente en la interfaz.
- Las mediciones originales siguen visibles por separado para que el usuario pueda contrastar la valoración.
- La valoración es orientativa, no una garantía de seguridad. Mantener el descargo náutico definido en Sprint 0.

**Pendiente de concretar:** esquema exacto de entrada y salida, reglas de validación, límites de longitud, cómo mostrar respuestas inválidas y criterios para verificar coherencia entre porcentaje y semáforo.

## 5. Actualización de datos y caché del servidor

### Propuesta anotada en la reunión

- Considerar una actualización periódica del servidor, por ejemplo cada **4 horas**.
- También se comentó que, al recibir una petición de un cliente, si la última consulta tiene más de **1 hora**, se vuelva a consultar la fuente y se reinicie el ciclo.
- Si esta estrategia resulta compleja, se acepta implementar una política de caché más sencilla.

### Precaución antes de implementarla

La combinación de intervalo de 4 horas y umbral de 1 hora no define todavía una política inequívoca: una petición de usuario podría provocar una actualización horaria, y no está claro si el contador de cuatro horas se reinicia al actualizar. Definir primero el comportamiento esperado, qué ocurre ante peticiones simultáneas y cómo se evita duplicar llamadas.

**Pendiente:** acordar TTL/intervalos, si habrá tarea programada o actualización bajo demanda, y el comportamiento cuando falle la API. Sprint 1 documentaba una caché MySQL con refresco al superar 30 minutos; confirmar expresamente si esa regla queda sustituida. En ningún caso cada navegador debe disparar llamadas externas sin control.

## 6. Chatbot

- Incluir un chatbot de IA con contexto limitado a SeaSpot: uso de la aplicación, spots, deportes, mediciones y previsiones disponibles.
- Evitar que el asistente responda como autoridad sobre seguridad marítima; mostrar el descargo correspondiente y derivar a fuentes oficiales para situaciones de riesgo.
- Establecer un **máximo de consultas diarias** por usuario o sesión y comunicar el límite de forma clara.
- El contexto enviado debe limitarse a lo necesario; no enviar credenciales, datos personales ni historial ajeno a la consulta.
- Si no hay datos actuales o el servicio de IA falla, indicarlo claramente en vez de presentar una respuesta antigua como actual.

**Pendiente:** fijar el número de consultas, ventana de reinicio, comportamiento para usuarios sin cuenta y política de conservación del historial.

## 7. PWA y funcionamiento sin conexión

- La caché del cliente debe permitir consultar la última información disponible aunque se pierda la conexión.
- Mostrar de forma visible la **fecha y hora de la última actualización** y marcar los datos como guardados/offline cuando no sean actuales.
- Sin conexión no se debe simular una actualización ni solicitar valoración nueva al servicio de IA.
- Al recuperar la conexión, actualizar de acuerdo con la política de caché del servidor.

**Pendiente:** alcance exacto de la PWA, datos que se guardan en el dispositivo y duración de esa caché; evitar almacenar datos de perfil sensibles innecesariamente.

## 8. Administración de usuarios y spots

- Incorporar un rol de administrador que permita gestionar usuarios y spots, separado de las acciones disponibles para usuarios normales.
- Para crear un spot se plantea introducir coordenadas, buscar por nombre o seleccionar una ubicación de una fuente de geocodificación.
- La opción de recorrer resultados de Open-Meteo para ofrecer ubicaciones es una **posibilidad por investigar**, no una función confirmada ni garantía de que exista un catálogo de playas.
- Validar nombre, slug, municipio, latitud/longitud y valores duplicados antes de guardar. Revisar qué pasa con previsiones y preferencias vinculadas si un spot se desactiva o elimina.
- Proteger las rutas administrativas con autorización en el servidor; ocultar botones en la interfaz no es suficiente.

**Pendiente:** definir si los administradores podrán crear/editar/eliminar spots, qué campos serán obligatorios y si la gestión de usuarios incluye bloqueo, edición o solo consulta.

## 9. Seguridad, privacidad y presentación

- Aplicar autenticación y autorización del lado del servidor; conservar contraseñas cifradas y recogida mínima de datos personales, como exige la base de Sprint 0.
- Guardar las claves de APIs/modelos en configuración privada del servidor, nunca en Blade, JavaScript, repositorio ni respuestas al navegador.
- Validar datos externos y formularios; limitar y registrar errores sin exponer claves, prompts internos ni información de otros usuarios.
- Mantener diseño **mobile-first**, botones cómodos, contraste y lectura clara bajo luz solar.
- Las previsiones son orientativas. El semáforo y la IA no sustituyen la comprobación de condiciones reales ni las recomendaciones oficiales de seguridad.

## 10. Pendientes para cerrar antes de implementar cada bloque

1. Elegir y justificar fuentes adicionales de datos.
2. Cerrar el contrato de entrada/salida de la IA de valoración y sus validaciones.
3. Definir política de refresco: intervalo de 4 h, umbral de 1 h bajo demanda o alternativa simple; confirmar si reemplaza el TTL de 30 min documentado en Sprint 1.
4. Fijar límite diario y reglas de contexto del chatbot.
5. Delimitar alcance de caché offline/PWA.
6. Definir permisos y operaciones del panel administrador.
7. Reflejar las decisiones aprobadas en el Gantt y en el diseño/modelo afectados.

## Fuentes de esta guía

- [Memoria final de Sprint 0](Sprint0/entregas/Sprint0_EntregaFinal_CondeNoe.md)
- [Memoria final de Sprint 1](Sprint1/entregas/Sprint1_EntregaFinal_CondeNoe.md)
- [Sprint 1 — modelo de datos y arquitectura DWES](Sprint1/entregas/Sprint1_BBDD_DWES_Noe_Conde.md)
- [Notas de la reunión del 16/12/2026](reunion.md)

## Historial de cambios

| Fecha | Cambio |
| :--- | :--- |
| 16/12/2026 | Creación de la guía a partir de las entregas de Sprint 0/1 y las notas del kick-off del Sprint 2. Se separan las decisiones existentes de las propuestas pendientes de confirmar. |
