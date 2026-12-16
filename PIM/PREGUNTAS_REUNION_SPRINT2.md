# Preparación técnica: reunión kick-off Sprint 2

**Proyecto:** SeaSpot  
**Reunión:** Miércoles 16/12/2026, 15:15 — Aula 202  
**Enfoque:** decisiones técnicas, integración de datos e IA. No repetir el diseño visual del Sprint 1.

## 1. Arquitectura cliente-servidor

**Ya está decidido en el entregable y la presentación:**

- Laravel 13 + Blade en servidor, PHP 8.5 y MySQL.
- El cálculo del semáforo y las sesiones se ejecutan en el servidor.
- JavaScript nativo se usa solo para evitar recargas innecesarias en cambios de playa, deporte o franja.
- No se ha elegido React/Vue ni Inertia: mantendremos una aplicación monolítica Laravel.
- La pantalla principal será dinámica y cacheará previsiones en MySQL durante 30 minutos.

**Argumento preparado:**  
El navegador debería encargarse de mostrar datos e interacciones. El servidor debe consultar APIs externas, validar y normalizar respuestas, controlar caché y llamar a la IA. Las claves y llamadas externas no deben quedar expuestas al cliente.

**Preguntas al profesor:**

1. ¿Aceptáis Laravel como única aplicación y Blade como motor principal del Sprint 2?
2. ¿Qué cambios de franja o deporte deben hacerse con `fetch` y cuáles mediante una recarga completa?
3. ¿Debemos añadir endpoints propios bajo `/api/` para previsiones y valoración o usar rutas Blade primero?
4. ¿Qué parte de la validación debe hacerse en PHP y qué puede delegarse al navegador?

## 2. Fuentes de datos meteorológicos y marítimos

**Ya está decidido:**

- Open-Meteo Weather API: viento, rachas, dirección y temperatura del aire.
- Open-Meteo Marine API: altura de ola, período y temperatura del agua.
- Datos en JSON mediante REST GET, sin API Key.
- Caché horaria en la tabla `prevision_spot` y refresco si pasan más de 30 minutos.
- Variables en nudos, metros, segundos y grados, guardando `null` cuando falten datos.
- Puertos del Estado y AEMET están documentados como referencias técnicas; webcams como enlaces externos.

**Argumento preparado:**  
Open-Meteo permite una primera integración rápida y gratuita. Para el alcance académico no necesitamos incorporar todavía boyas, radares o webcams reales si no conseguimos una estrategia clara de formato, frecuencia y errores.

**Preguntas al profesor:**

5. ¿Open-Meteo Weather + Marine se considera suficiente para demostrar el Sprint 2?
6. ¿Debemos integrar una fuente real de boyas, como Puertos del Estado/Portus, o dejarla como ampliación posterior?
7. ¿Qué variables son imprescindibles y cuáles son informativas: viento, rachas, dirección, ola, período y temperaturas?
8. ¿Cómo debe reflejar la aplicación un dato nulo: “No disponible”, valor anterior o campo omitido?
9. ¿Qué periodicidad deben tener las mediciones: 30 minutos, una hora o otra?
10. ¿Las horas se almacenan en UTC y se convierten a hora local al mostrarlas?

**Propuesta concreta:**  
Usar Open-Meteo como fuente base y reservar Puertos del Estado como fuente secundaria futura. Una variable solo se incorpora si tiene unidad, uso en la valoración y comportamiento definido ante errores.

## 3. Diseño del semáforo valorado por IA

**Ya está decidido:**

- Debe haber una valoración por deporte y franja horaria.
- Cada valoración tendrá carácter orientativo y un aviso de responsabilidad.
- Los estados previstos son `Ideal`, `Precaución` y `No apto`.
- Los datos están asociados a un spot, una hora y cinco modalidades: Kitesurf, Windsurf, Surf, Paddle Surf y Natación.
- La defensa del Sprint 1 confirmó que la IA debe participar, no solo la lógica interna.

**Argumento preparado:**  
La IA no debería repetir las mediciones que ya aparecen en pantalla. Puede interpretar la combinación de viento, rachas, oleaje, período y temperaturas y explicar brevemente por qué asigna un estado.

**Formato propuesto:**

```json
{
  "score": 82,
  "status": "Ideal",
  "reason": "Viento y oleaje adecuados para este deporte",
  "confidence": "high"
}
```

**Preguntas al profesor:**

11. ¿Queréis que la salida incluya porcentaje, estado semafórico y explicación, o solo el estado?
12. ¿Qué significado tienen los porcentajes: 0–100, si son una puntuación relativa o una probabilidad?
13. ¿Debe repetirse una valoración por cada combinación de deporte y franja horaria?
14. ¿Debe haber umbrales programados definidos por deporte y que la IA los interprete, o puede fijar libremente el resultado?
15. ¿Qué debe devolver la IA si faltan datos críticos: no valorar, mantener el dato anterior o indicar precaución?

**Propuesta concreta:**  
Mantener rangos mínimos y máximos por deporte en PHP como validación técnica. Pasar a la IA los datos normalizados y esos límites. La IA devuelve únicamente JSON válido con puntuación, estado y explicación corta.

## 4. Integración del chatbot

**Ya está definido:**

- El chatbot es obligatorio en el Sprint 2, no opcional.
- Debe recibir el spot activo, la franja seleccionada y los datos de esa previsión.
- Puede responder desde el modal o ventana de ayuda de la pantalla principal.
- La respuesta debe apoyarse en la previsión cacheada en MySQL.

**Propuesta de ámbito:**  
Solo preguntas sobre SeaSpot, el spot seleccionado, mediciones, franjas, interpretación del semáforo y seguridad básica. Inicialmente no incluirá diagnósticos médicos, rescates reales, recomendaciones profesionales ni información ajena a la aplicación.

**Preguntas al profesor:**

16. ¿Qué temas debe admitir el chatbot y cuáles deben rechazarse claramente?
17. ¿Puede responder sobre AEMET, Salvamento Marítimo o normativa o solo remitir a fuentes oficiales?
18. ¿Debe recordar varias preguntas o basta con una consulta corta con el contexto del spot actual?
19. ¿Es adecuada una acción predefinida como “Explícame las mediciones actuales”?
20. ¿Debe mostrar también el origen y la hora de los datos que utiliza?

**Propuesta concreta:**  
Añadir botones contextuales para explicar el estado y explicar las mediciones actuales. Limitar el prompt al contexto necesario y prohibir que el chatbot confirme que entrar al mar es seguro.

## 5. Metodología de desarrollo con IA

**Propuesta preparada:**

1. Obtener y validar datos externos.
2. Normalizar unidades y registrar valores nulos.
3. Crear el contexto mínimo para la valoración o el chatbot.
4. Solicitar una salida JSON cerrada.
5. Validar campos y rangos en PHP.
6. Mostrar el resultado o un error controlado.
7. Guardar para las pruebas el modelo, prompt, entrada y fecha.

**Preguntas al profesor:**

21. ¿Qué proveedor de IA debemos usar para el prototipo: Gemini u otro disponible sin coste?
22. ¿Aceptáis prompts parametrizados por deporte o preferís un prompt maestro único?
23. ¿La respuesta debe tener una temperatura baja o equivalente que reduzca variabilidad?
24. ¿Qué trazabilidad debemos conservar: prompt, modelo, datos usados y fecha?
25. ¿La clave API debe guardarse solo en el entorno `.env` del servidor y nunca en Git?

**Buenas prácticas preparadas:**  
No enviar datos personales, no permitir que la IA escriba directamente en la base de datos, limitar el contexto, validar antes de guardar y mantener una respuesta secundaria cuando falle el servicio.

## 6. Errores y demostración mínima

**Comportamiento propuesto:**

- Si falla Open-Meteo: mostrar una medición cacheada solo con fecha y origen visible.
- Si faltan variables críticas: no inventar una puntuación.
- Si falla la IA: mostrar mediciones reales y “Valoración no disponible”.
- Si la respuesta IA no cumple el formato: rechazarla y registrar el error.
- No presentar nunca una valoración antigua como si fuera actual.

**Preguntas al profesor:**

26. ¿Se permite conservar una valoración anterior durante un breve periodo o debe mostrarse siempre como obsoleta?
27. ¿Qué datos mínimos son suficientes para generar una valoración?
28. ¿Cuántos reintentos ante un fallo es razonable para una demostración académica?
29. ¿Debe mostrar también el semáforo cuando no pueda generar la explicación de IA?

**Demostración mínima propuesta:**

- Seleccionar Piles, Gandia o Dénia.
- Consultar datos y obtener una valoración IA para varios deportes.
- Cambiar una franja horaria.
- Abrir el chatbot contextual.
- Rechazar una pregunta ajena.
- Simular un fallo de API y comprobar el mensaje de error.

