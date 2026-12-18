# Guía viva de desarrollo — SeaSpot

> **Propósito:** mantener en un único sitio las decisiones de producto, arquitectura y funcionamiento que deben guiar el desarrollo del Sprint 2 y siguientes. Actualizarla cuando el equipo o el profesorado confirme cambios; no sustituye los entregables oficiales ni el Gantt.
>
> **Última actualización:** 18/12/2026, tras el correo aclaratorio del profesor sobre el kick-off.

## Cómo interpretar esta guía

- **Acordado / base aprobada:** procede de los entregables presentados de Sprint 0 y Sprint 1.
- **Indicación de reunión:** requisito o dirección comunicada en la reunión del 16/12.
- **Aclaración del 18/12:** indicaciones del correo del profesor; prevalecen sobre las notas iniciales cuando las concreta.
- **Pendiente de concretar:** propuesta que requiere decisión, prueba de viabilidad o definición de criterios antes de implementarse.
- Si una decisión posterior contradice la base aprobada, actualizar esta guía y anotar qué cambió y por qué.

> **Alcance de Sprint 2:** el correo del 18/12 indica que la entrega será una Alfa limitada a un par de funcionalidades y que el profesor concretará el encargo. Los requisitos y opciones descritos en esta guía son el contexto del proyecto; no significan que todos deban entrar en la Alfa.

## 1. Producto y alcance

### Base aprobada

- SeaSpot es una aplicación web **mobile-first** para consultar condiciones costeras y orientar la práctica de deportes náuticos.
- Los tres spots iniciales son **Piles, Gandia y Dénia**. No ampliar el catálogo inicial sin revisar alcance e hitos del Gantt.
- La pantalla principal permite seleccionar spot, deporte y franja temporal: **Ahora, +4 h, +8 h y +24 h**.
- La información meteorológica y marítima se presenta de forma legible —incluido el semáforo **Ideal / Precaución / No apto** y su porcentaje—, junto con los datos que lo contextualizan.
- Los deportes contemplados son kitesurf, windsurf, surf, paddle surf y natación en aguas abiertas.
- Se mantienen las pantallas previstas en Sprint 1: página principal dinámica, acceso/perfil y política legal.

### Requisitos del proyecto y puntos tratados

- La valoración de las condiciones debe incorporar IA; no basta con dejar el cálculo anterior basado únicamente en reglas internas.
- La aplicación debe incluir un chatbot con IA.
- Debe existir una zona de administración para gestionar spots y usuarios.
- La experiencia debe contemplar conectividad intermitente y mostrar al usuario cuándo se actualizaron los datos disponibles.
- El correo del 18/12 no confirma cuáles de estos elementos formarán parte de la Alfa. Esperar la especificación concreta antes de priorizar o implementar el alcance del Sprint.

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

### Requisito actualizado

Sprint 1 definió Open-Meteo Weather y Marine como fuentes y decidió centralizar las peticiones en el servidor. El correo del profesor del 18/12 indica estudiar y utilizar **al menos dos fuentes meteorológicas**. Falta elegir y justificar la fuente adicional.

### Flujo indicado por el profesor

1. Consultar las API de las fuentes.
2. Recoger, validar y normalizar los datos.
3. Almacenar los datos normalizados.
4. Preparar la entrada de la IA con los datos meteorológicos y, si resulta pertinente, parte del histórico.
5. Solicitar y guardar la predicción.

La fuente adicional concreta, las variables a conservar y el formato de normalización siguen pendientes.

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
- Se puede incluir una parte del histórico de previsiones si aporta valor a la predicción; el alcance y ventana del histórico están por definir.
- Conservar la procedencia y la hora de obtención de los datos para poder explicar qué información se usó.
- Tratar campos ausentes o inválidos explícitamente; no convertirlos en valores meteorológicos inventados.

## 4. Valoración de condiciones mediante IA

### Requisito de funcionamiento

- La IA participa en la evaluación para el **spot, deporte y franja temporal** seleccionados.
- Reutilizar un **prompt base fijo** en las valoraciones, incorporando en cada llamada los valores variables necesarios (spot, deporte, franja y datos meteorológicos normalizados). No redactar un prompt distinto desde cero para cada consulta.
- Para la predicción se prefiere estudiar un modelo **Gemini Plus rápido y que no sea el modelo top/más costoso**. El modelo y su disponibilidad, coste y latencia deben comprobarse antes de seleccionarlo; el correo no fija una versión concreta.
- Para diseñar o mejorar el prompt base, el profesor sugiere pedir ayuda a un modelo más potente, como Claude Sonnet o Gemini 4 si se dispone de acceso, y guardar el contexto del proyecto en un archivo Markdown.
- La respuesta debe ajustarse a los campos que consume SeaSpot: porcentaje o puntuación, estado del semáforo (**Ideal / Precaución / No apto**) y una explicación breve, si así se confirma en el contrato de salida.
- El backend valida y adapta la respuesta al formato interno antes de mostrarla; no se inserta texto arbitrario de la IA directamente en la interfaz.
- Las mediciones originales siguen visibles por separado para que el usuario pueda contrastar la valoración.
- La valoración es orientativa, no una garantía de seguridad. Mantener el descargo náutico definido en Sprint 0.

**Pendiente de concretar:** esquema exacto de entrada y salida, reglas de validación, límites de longitud, cómo mostrar respuestas inválidas y criterios para verificar coherencia entre porcentaje y semáforo.

## 5. Actualización de datos y caché del servidor

### Indicaciones del correo del 18/12

- Un script del servidor actualizará globalmente las previsiones en un intervalo orientativo de unas **2 horas**. El ciclo incluye consultar las fuentes, almacenar los nuevos datos, incorporar histórico si corresponde y llamar a la IA para generar las predicciones.
- El servidor expondrá una **API** para que la consuma el cliente.
- Como mejora opcional, si llega una petición y han pasado aproximadamente más de **1 hora** desde la última actualización, se puede adelantar el refresco global en lugar de esperar al siguiente ciclo y reiniciar el intervalo.
- Los dos intervalos son aproximados, no valores cerrados. Si el refresco adelantado complica la implementación, se acepta una versión más sencilla.

### Precaución antes de implementarla

La intención general sí está indicada: refresco global automático aproximadamente cada 2 horas; el refresco bajo demanda al superar aproximadamente 1 hora es una mejora, no un requisito imprescindible de la Alfa. Aún hay que concretar el mecanismo técnico: qué ocurre ante peticiones simultáneas, cómo evitar refrescos duplicados y qué pasa si falla una API.

**Pendiente:** implementar el script periódico adecuado al entorno, definir el manejo de errores y confirmar si esta estrategia sustituye la caché MySQL con refresco tras 30 minutos descrita en Sprint 1. En ningún caso cada navegador debe llamar directamente a las fuentes meteorológicas.

## 6. Chatbot

- Incluir un chatbot de IA con contexto limitado a SeaSpot: uso de la aplicación, spots, deportes, mediciones y previsiones disponibles.
- Evitar que el asistente responda como autoridad sobre seguridad marítima; mostrar el descargo correspondiente y derivar a fuentes oficiales para situaciones de riesgo.
- Establecer un **máximo de consultas diarias** por usuario o sesión y comunicar el límite de forma clara.
- El contexto enviado debe limitarse a lo necesario; no enviar credenciales, datos personales ni historial ajeno a la consulta.
- Si no hay datos actuales o el servicio de IA falla, indicarlo claramente en vez de presentar una respuesta antigua como actual.
- Los apuntes del kick-off incluyen el chatbot y sus límites, y el feedback de la defensa de Sprint 1 lo considera requisito del proyecto. El correo del 18/12 no confirma que entre en el alcance de la Alfa; queda pendiente la especificación del profesor.

**Pendiente:** fijar el número de consultas, ventana de reinicio, comportamiento para usuarios sin cuenta y política de conservación del historial.

## 7. Interfaz de cliente y funcionamiento sin conexión

- El cliente consume la API del servidor.
- Si no consigue conectar, muestra la última información guardada en una **variable de sesión del cliente**, indicando que está en modo sin conexión o mostrando la hora de la última actualización.
- La tecnología concreta para conservar y recuperar esa información está por confirmar; el correo no exige explícitamente una PWA ni prescribe una API de almacenamiento determinada.
- Al recuperar la conexión, vuelve a solicitar los datos al servidor según la política de actualización definida.

**Pendiente:** definir cómo se implementa la variable de sesión, qué información almacena y su duración; evitar guardar datos personales innecesarios.

## 8. Administración de usuarios y spots

- Incorporar un panel con operaciones **CRUD** para gestionar usuarios y spots, separado de las acciones disponibles para usuarios normales.
- Para crear un spot se plantea introducir coordenadas, buscar por nombre o seleccionar una ubicación de una fuente de geocodificación.
- La opción de recorrer resultados de Open-Meteo para ofrecer ubicaciones es una **posibilidad por investigar**, no una función confirmada ni garantía de que exista un catálogo de playas.
- Validar nombre, slug, municipio, latitud/longitud y valores duplicados antes de guardar. Revisar qué pasa con previsiones y preferencias vinculadas si un spot se desactiva o elimina.
- Proteger las rutas administrativas con autorización en el servidor; ocultar botones en la interfaz no es suficiente.

**Pendiente:** concretar campos, permisos, validaciones y comportamiento al eliminar o desactivar registros; explorar si Open-Meteo permite apoyar la búsqueda/alta por nombre.

## 9. Seguridad, privacidad y presentación

- Aplicar autenticación y autorización del lado del servidor; conservar contraseñas cifradas y recogida mínima de datos personales, como exige la base de Sprint 0.
- Guardar las claves de APIs/modelos en configuración privada del servidor, nunca en Blade, JavaScript, repositorio ni respuestas al navegador.
- Validar datos externos y formularios; limitar y registrar errores sin exponer claves, prompts internos ni información de otros usuarios.
- Mantener diseño **mobile-first**, botones cómodos, contraste y lectura clara bajo luz solar.
- Las previsiones son orientativas. El semáforo y la IA no sustituyen la comprobación de condiciones reales ni las recomendaciones oficiales de seguridad.

## 10. Metodología de desarrollo asistido por IA

La guía de Eloy es una referencia de trabajo, no una lista de requisitos funcionales de SeaSpot. Adaptar sus prácticas al alcance de la Alfa y al proceso de aprendizaje del equipo:

1. Partir de los requisitos conocidos y pedir a un modelo capaz que ayude a detectar dudas antes de generar instrucciones de desarrollo.
2. Preparar contexto versionable en Markdown. En un proyecto pequeño pueden bastar `AGENTS.md`, `context.md` y `tasks.md`; añadir archivos de seguridad, diseño o pruebas solo si aportan valor. Fijar en el contexto las versiones del stack (Laravel/PHP/Sail) y las convenciones del proyecto.
3. Trabajar en modo **plan** antes de **build**: revisar y aprobar los pasos de una tarea antes de implementar. Mantener tareas acotadas y sesiones centradas en una tarea.
4. Al terminar una tarea, revisar los cambios, entender el código generado y comprobarlo con tests y una prueba manual. Si una herramienta inventa APIs o dependencias, verificarlo en documentación oficial; parar y replantear si entra en un bucle.
5. Mantener los archivos de progreso y decisiones al día entre tareas; no compartir `.env`, claves ni credenciales con modelos y limitar los permisos de las herramientas.
6. Para Laravel, el profesor recomienda trabajar con Sail y considerar Laravel Boost. Confirmar compatibilidad y necesidad antes de instalar herramientas.

La guía de Eloy también menciona ramas y commits por tarea y cita DeepSeek V4.1 Flash como modelo eficiente para implementar. Son recomendaciones generales, no decisiones cerradas del proyecto; Noé mantiene el control de Git y se comprobarán los modelos disponibles antes de elegirlos.

## 11. Pendientes para cerrar antes de implementar cada bloque

1. Recibir del profesor la definición de la Alfa y seleccionar solo las funcionalidades que solicita.
2. Elegir y justificar una segunda fuente meteorológica (mínimo dos fuentes) y definir las variables normalizadas que se almacenarán.
3. Cerrar el contrato de entrada/salida de la IA, el uso opcional de históricos, las validaciones y el modelo rápido a utilizar.
4. Preparar el prompt fijo y el archivo Markdown de contexto recomendado.
5. Definir el script de actualización global aproximada de 2 h y el contrato de la API del servidor; tratar el refresco adelantado de aproximadamente 1 h como mejora opcional. Confirmar si la estrategia reemplaza el TTL de 30 min documentado en Sprint 1.
6. Definir cómo el cliente conserva y presenta la última información cuando no hay conexión.
7. Concretar el alcance del chatbot, incluido el límite diario, si entra en la Alfa.
8. Delimitar permisos y operaciones CRUD del panel administrador y verificar la búsqueda de spots por nombre.
9. Reflejar las decisiones aprobadas en el Gantt y en el diseño/modelo afectados.

## Fuentes de esta guía

- [Memoria final de Sprint 0](Sprint0/entregas/Sprint0_EntregaFinal_CondeNoe.md)
- [Memoria final de Sprint 1](Sprint1/entregas/Sprint1_EntregaFinal_CondeNoe.md)
- [Sprint 1 — modelo de datos y arquitectura DWES](Sprint1/entregas/Sprint1_BBDD_DWES_Noe_Conde.md)
- [Notas de la reunión del 16/12/2026](reunion.md)
- Correo de Quique del 18/12/2026 sobre la Alfa del Sprint 2 (resumido en [reunion.md](reunion.md)).
- [Guía de desarrollo con IA de Eloy](https://eloyfpinformatica.github.io/DWES/contenidos/guia-desenvolupament-IA.html)
- [Esquema de arquitectura de Eloy (Excalidraw)](https://excalidraw.com/#json=QeL21jd8HLBCZmfHRI1wD,4HSKiFK0LpzLgvZgE1L9ww)

## Historial de cambios

| Fecha | Cambio |
| :--- | :--- |
| 16/12/2026 | Creación de la guía a partir de las entregas de Sprint 0/1 y las notas del kick-off del Sprint 2. Se separan las decisiones existentes de las propuestas pendientes de confirmar. |
| 17/12/2026 | Aclaración del prompt fijo reutilizable y del refresco global aproximado, que una petición puede adelantar. |
| 18/12/2026 | Incorporadas las precisiones del correo de Quique: Alfa acotada, mínimo dos fuentes, actualización global aproximada cada 2 h y API de servidor; añadido el flujo de cliente, el consejo de Eloy sobre desarrollo con IA y los enlaces compartidos. |
