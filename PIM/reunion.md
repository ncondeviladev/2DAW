# Sprint 2 — kick-off i aclariments

## Apunts del kick-off del 16/12/2026

Apunts personals de la reunió, principalment sobre els punts que eren nous o diferents de la proposta inicial; no són una acta completa.

- **IA i dades meteorològiques:** estudiar fonts addicionals a Open-Meteo. Fer servir un prompt base fix i reutilitzable, omplint en cada crida les dades variables del spot, l'esport i la previsió. Netejar i normalitzar les dades de les API abans d'enviar-les a la IA.
- **Refresc de dades:** es va comentar una actualització periòdica orientativa i avançar-la si arriba una petició quan les dades ja tenen certa antiguitat. Les hores inicials eren exemples; el correu del 18/12 les concreta com a aproximadament 2 h i, opcionalment, més d'1 h per avançar el refresc.
- **Chatbot:** limitar les consultes diàries i restringir el context a l'aplicació.
- **Client sense connexió:** mostrar l'última informació guardada, indicant l'estat sense connexió o l'hora d'actualització.
- **Administració:** usuari administrador per gestionar spots i usuaris. Investigar si es poden afegir spots per coordenades o nom, potser consultant ubicacions d'Open-Meteo.

## Aclariments del correu de Quique del 18/12/2026

- **Abast:** el Sprint 2 no implementarà tot el que es va parlar. El professor concretarà l'encàrrec; l'objectiu serà una **Alfa amb un parell de funcionalitats**. No considerar tots els punts dels apunts com a requisits d'aquesta Alfa.
- **Fonts i flux de dades:** estudiar i utilitzar **almenys dues fonts meteorològiques**. Consultar les API, recollir, normalitzar i emmagatzemar les dades i després cridar la IA per a generar la predicció. Es pot incorporar part de l'històric a l'entrada de la IA.
- **Prompt i model:** mantenir un prompt base fix i completar-lo amb l'esport i les dades meteorològiques (i potser l'històric). Es prefereix un model Gemini Plus ràpid que no siga el model més car/top. Per redactar o millorar el prompt, es pot demanar ajuda a un model més potent com Claude Sonnet o Gemini 4, si hi ha accés; preparar també un fitxer de context en Markdown.
- **Servidor:** un script actualitzarà globalment les previsions en un interval orientatiu d'unes **2 hores**: consultar fonts, incorporar dades/històric i generar la predicció IA. El servidor exposarà una API que consumirà el client.
- **Millora opcional del refresc:** si arriba una petició quan ha passat aproximadament més d'**1 hora** de l'última actualització, avançar el refresc global i reiniciar el cicle. El llindar és orientatiu; si complica la implementació, fer-ho de manera més senzilla.
- **Client sense connexió:** consumir l'API del servidor. Si no hi ha connexió, mostrar l'última informació guardada en una variable de sessió i indicar el mode sense connexió o l'hora de l'última actualització.
- **Panell d'administració:** CRUD d'usuaris i spots. Investigar l'alta de spots per coordenades o nom i si es poden consultar ubicacions d'Open-Meteo.

## Recursos compartits

- [Guía de desarrollo con IA — Eloy](https://eloyfpinformatica.github.io/DWES/contenidos/guia-desenvolupament-IA.html)
- [Esquema de arquitectura compartit per Eloy (Excalidraw)](https://excalidraw.com/#json=QeL21jd8HLBCZmfHRI1wD,4HSKiFK0LpzLgvZgE1L9ww)
