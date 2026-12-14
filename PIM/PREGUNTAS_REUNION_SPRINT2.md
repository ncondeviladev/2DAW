# Preguntas para la reunión de arranque del Sprint 2

**Proyecto:** SeaSpot  
**Reunión:** Miércoles 16/12/2026, 15:15  
**Objetivo:** concretar cómo integrar la IA y el chatbot en la aplicación sin duplicar datos ni añadir fuentes innecesarias.

## Contexto acordado

- La IA debe intervenir en la valoración de las condiciones; no se hará únicamente el cálculo interno por reglas programadas.
- La aplicación debe incluir también un chatbot.
- Se mantienen los tres spots iniciales definidos para el proyecto.
- La planificación e hitos están recogidos en el Gantt de Sprint 1.
- Actualmente se plantea recoger datos de Open-Meteo Weather y Marine.

## Preguntas prioritarias sobre la valoración con IA

1. **¿Qué debe devolver exactamente la IA para cada deporte y franja horaria?**  
   ¿Un porcentaje o puntuación, el estado del semáforo (Ideal, Precaución o No apto) y una explicación breve? ¿Se espera un formato estructurado para que la aplicación pueda mostrar esos campos?

2. **¿La IA debe repetir las mediciones que ya aparecen en pantalla o interpretarlas?**  
   Los valores de viento, oleaje y temperatura ya se muestran. Parece más útil que la IA devuelva la valoración y explique brevemente cómo influyen esos valores, en vez de volver a enumerarlos. ¿Es ese el resultado esperado?

3. **¿Qué contexto recibirá la IA para hacer la valoración?**  
   ¿Debe recibir el spot seleccionado, el deporte, la franja temporal y las mediciones correspondientes? ¿La respuesta tiene que ser específica para cada combinación de deporte y horario?

## Preguntas prioritarias sobre el chatbot

4. **¿Qué temas debe poder responder y cuáles debe rechazar?**  
   ¿Lo limitamos a SeaSpot, las mediciones, las previsiones, los deportes y la interpretación de la valoración? ¿Debe rechazar preguntas no relacionadas con la aplicación? ¿Se espera que responda también sobre seguridad o salvamento marítimo?

5. **¿Podemos ofrecer una pregunta contextual desde la ventana del agente?**  
   Por ejemplo, un botón «Explícame las mediciones actuales» que envíe al chatbot la información del spot y la franja seleccionados. ¿Ese tipo de ayuda sería un uso adecuado del chatbot?

## Datos de entrada y fuentes

6. **¿Son suficientes las variables actuales para la valoración?**  
   La propuesta incluye velocidad, dirección y rachas del viento; altura y período de ola; y temperaturas del agua y del aire. ¿Consideráis que bastan para el alcance académico de SeaSpot?

7. **¿Se espera añadir alguna variable o fuente diferente?**  
   Se mencionó recoger datos de más sitios. Si es necesario, ¿qué fuente y qué variable concreta aportarían valor? Por ejemplo, ¿tendría sentido incorporar radiación solar o índice UV para información de playa, aunque no sea una variable central para valorar viento y oleaje? La idea sería evitar duplicar datos o agregar información sin un uso definido.

## Comportamiento ante errores

8. **¿Qué debe ver el usuario si la IA no responde o devuelve una respuesta inválida?**  
   ¿Mostramos un aviso indicando que la valoración no está disponible, conservamos temporalmente la última respuesta válida con su fecha, o se espera otra alternativa? Conviene definirlo expresamente para que la aplicación no presente como actual una respuesta antigua.

## Cierre de la conversación

9. **¿Qué demostración consideráis suficiente para validar estas dos funciones?**  
   Por ejemplo: una valoración generada para varios deportes, una explicación contextual del chatbot, el rechazo de una pregunta ajena a SeaSpot y un mensaje claro cuando el servicio de IA falla.
