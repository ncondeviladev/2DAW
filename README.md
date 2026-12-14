# 2º DAW — Desarrollo de Aplicaciones Web
**Alumno:** Noé Conde Vila · **Centro:** IES Maria Enríquez (Gandia) · **Curso:** 2026–2027 (Semipresencial)

Repositorio de apuntes, prácticas, proyectos y seguimiento del segundo curso del ciclo superior de **Desarrollo de Aplicaciones Web (2º DAW)**.

---

## Asignaturas y tecnologías del curso

### 🐘 DWES — Desarrollo Web en Entorno Servidor
- **1ª Evaluación (PHP puro y acceso a datos):** PHP orientado a objetos, Composer y autoload PSR-4, gestión de sesiones y cookies, arquitectura en capas (Modelos y DAOs), consultas preparadas con **PDO**, patrón PRG (*Post-Redirect-Get*) y entorno **Docker** (Apache + PHP + MySQL + phpMyAdmin). Proyecto práctico: *TechLeads*.
- **2ª Evaluación (Frameworks):** **Laravel 13**, **Laravel Sail** (WSL2 + Docker + MySQL + Mailpit), Artisan, rutas, vistas y componentes **Blade**, Vite, controladores, migraciones, **Eloquent ORM**, factories y seeders. Proyecto práctico: *Etiquetes d'aliments*.

### ⚡ DWEC — Desarrollo Web en Entorno Cliente
- **1ª Evaluación (JavaScript ES6+):** Tipos, cadenas, fechas, expresiones regulares, programación funcional con arrays (`map`, `filter`, `reduce`, `sort`), POO moderna (clases con campos privados `#`, herencia) y JSDoc.
- **2ª Evaluación (Interactividad y asincronía):** Manipulación del **DOM**, gestión de eventos y validación de formularios, **JSON**, comunicación asíncrona (**AJAX** / **`fetch`**) e introducción a frameworks (**AngularJS**).

### 🎨 DIW — Diseño de Interfaces Web
- **Maquetación y estándares:** **HTML5** semántico, formularios accesibles y validación W3C.
- **Estilos y diseño:** **CSS3** (variables en `:root`, `@font-face`, transformaciones y transiciones, **Flexbox**, **CSS Grid**, diseño *Mobile First* y *Responsive Web Design*) y micro-frameworks como **Pico.css** / **Tailwind CSS**.

### 🚢 DaW — Despliegue de Aplicaciones Web
- **1ª Evaluación (Servidores y contenedores):** Administración Linux básica, SSH, configuración de **Apache** y **Nginx** (VirtualHosts), creación de imágenes con **Docker** (`Dockerfile`), entornos multicontenedor con **Docker Compose** y orquestación básica en **Kubernetes**.
- **2ª Evaluación (Cloud IaaS / PaaS):** Despliegue en la nube con **AWS Academy** (instancias EC2 Linux/Windows IIS, bases de datos RDS MySQL) y plataformas PaaS (**Render**).

### 🚀 PIM — Proyecto Intermodular (*SeaSpot*)
- Proyecto integrador de previsión marítima para deportes acuáticos: toma de requisitos (SRS), diseño de marca y prototipado UI/UX (wireframes y mockups móvil/PC), modelado entidad-relación, pruebas de hosting (InfinityFree) y desarrollo web con **Laravel**, consumo de APIs meteorológicas (**Open-Meteo**) e integración de **IA**.

---

## Estructura del repositorio

```text
2DAW/
├── README.md        ← Descripción general del curso y tecnologías
├── DIARIO.md        ← Cuadro de mando general y resumen de sesiones
├── gestion/         ← Seguimiento detallado por asignatura, normas y registro de tiempo
├── DWES/            ← Desarrollo Web en Entorno Servidor
├── DWEC/            ← Desarrollo Web en Entorno Cliente
├── DIW/             ← Diseño de Interfaces Web
├── DaW/             ← Despliegue de Aplicaciones Web
└── PIM/             ← Proyecto Intermodular (SeaSpot)
```
