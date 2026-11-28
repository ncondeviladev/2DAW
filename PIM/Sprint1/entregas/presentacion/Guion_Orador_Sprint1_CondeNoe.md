# 🎙️ Guion de Orador — Presentación SeaSpot (Sprint 1)

> **Fecha:** Miércoles, 2 de diciembre de 2026 — **13:00** (Aula Ateca)  
> **Duración objetivo:** **8 minutos** (máximo 10 min)  
> **Público:** Reunión de avance con el cliente (Quique Savall) y profesorado (Juanra Collado).  
> **Recordatorio:** Hablar natural, sin leer la pantalla. Usar *"mapa de navegación"*, *"diseño esquemático"* y remarcar el **ciclo de vida en espiral**.

---

## ⏱️ Reparto de Tiempos y Puntos Clave por Diapositiva

### 1. Portada *(0:00 – 0:20)*
- Saludo breve: *"Buenos días, soy Noé Conde y os presento el estudio completo de **SeaSpot**, la web app de previsión marítima para Dunes Kite Piles y Gandia Surf."*

### 2. El Problema, la Solución y Webs de Referencia *(0:20 – 1:10)*
- **Problema:** hoy se consultan Windy, Windguru, AEMET o Puertos por separado, llenas de tablas densas imposibles de leer al sol en la playa.
- **Solución:** SeaSpot resume todo en un **semáforo visual («quesito»)** para saber en 3 segundos si es día ideal, de precaución o no apto en **Piles, Gandia y Dénia**.
- **Referencias:** de *Windy* tomamos la claridad de flechas; de *Windguru*, las unidades reales (nudos, período); de *Puertos/AEMET*, el rigor técnico; de *GVA/Oceania*, las webcams.

### 3. Mapa de Navegación *(1:10 – 1:55)*
- Explicar que funciona como **una pantalla principal dinámica** (sin recargas innecesarias al cambiar de playa, deporte u hora).
- Señalar las 3 zonas en el diagrama: cabecera fija (Chatbot, ayuda `[?]`, perfil), bloque activo (semáforo + 6 tarjetas) y scroll inferior (webcam + otras playas + pie legal).

### 4. Diseño Esquemático — Móvil *(1:55 – 2:40)*
- Enfoque **Mobile First** real: uso con una sola mano en la arena.
- Botones grandes (≥ 48 px), cifras bien legibles al sol y la webcam debajo para no saturar el primer pantallazo.

### 5. Diseño Esquemático — Escritorio *(2:40 – 3:15)*
- En PC aprovechamos el ancho en **dos columnas** para ver a la vez los datos técnicos a la izquierda y la webcam + otras playas a la derecha, sin hacer scroll.

### 6. Propuesta Visual: Colores, Tipografía y Logotipo *(3:15 – 4:10)*
- **Colores:** tonos azules y celestes relacionados con el mar + **colores objetivos de señalización** en el semáforo (verde, ámbar, rojo).
- **Tipografía:** sans-serif limpia con números grandes y marcados para lectura bajo luz solar.
- **Logotipo:** simplificado respecto al Sprint 0 (ola + rosa de los vientos = mar y orientación) con su versión vertical, **versión apaisada para la barra superior**, icono de app, favicon `32x32` y versión en B/N.

### 7. Diseño Final a Color (Mockups) *(4:10 – 4:50)*
- Enseñar cómo queda la aplicación real ya con color, tarjetas redondeadas limpias y el indicador circular protagonista tanto en móvil como en escritorio.

### 8. Modelo de Datos y Arquitectura *(4:50 – 5:45)*
- **Datos:** Open-Meteo Weather & Marine API en **JSON** sin API Key, guardando caché en MySQL (`prevision_spot`) con refresco cada 30 min para cargar en menos de 3 segundos.
- **Base de datos:** 4 tablas limpias (`spot`, `deporte`, `usuario`, `prevision_spot`).
- **Laravel 13 + Blade:** un solo proyecto con la lógica del semáforo y sesiones seguras en el servidor, apoyado con `fetch` puntual para no complicar con React/Vue.

### 9. Hosting y Despliegue de Pruebas *(5:45 – 6:35)* *(clave para JR)*
- Hemos comparado 4 opciones reales: **InfinityFree** (gratis), **IONOS VPS** (~1–2 €/mes), **AWS** (12 meses) y **Hostinger**.
- **Elección:** en esta fase usamos **InfinityFree** (`seaspot.infinityfreeapp.com`) para probar PHP + MySQL a coste 0 € sin pagar meses en vacío; en producción pasaremos a un **VPS (IONOS)** para tener SSH, HTTPS y Composer/Laravel.

### 10. Planificación Temporal — Ciclo en Espiral *(6:35 – 7:15)*
- Recalcar que trabajamos con **ciclo de vida en espiral** (no en cascada): al cerrar cada Sprint validamos con el cliente antes de pasar al siguiente (Sprint 0 → Sprint 1 → Sprint 2 → Entrega Final).

### 11. Presupuesto *(7:15 – 7:50)*
- **Setup inicial (96 h):** 3.230,00 € base + 21 % IVA = **3.908,30 €** (incluyendo estudio UI/UX bonificado al 100 % y licencias/APIs a 0 €).
- **Mantenimiento anual:** 405,00 € base + 21 % IVA = **490,05 €/año** (dominio, VPS/hosting, SEO local y soporte).
- Destacar que todo el código, dominio y hosting son 100 % propiedad del cliente.

### 12. Cierre y Preguntas *(7:50 – 8:00)*
- *"Muchas gracias por vuestra atención. Quedo a vuestra disposición para cualquier duda o ajuste antes de arrancar el desarrollo en el Sprint 2."*
