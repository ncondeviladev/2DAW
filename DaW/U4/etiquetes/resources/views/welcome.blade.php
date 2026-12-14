<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#10233f">
    <title>Noé Conde Vila | Despliegue Laravel</title>
    <style>
        :root {
            color-scheme: dark;
            font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            background: #0b1425;
            color: #f4f7fb;
        }

        * {
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            margin: 0;
            display: grid;
            place-items: center;
            padding: 2rem;
            background: radial-gradient(ellipse at 50% 0, #1d4167 0, #0b1425 65%);
        }

        main {
            width: min(100%, 48rem);
            padding: clamp(2rem, 7vw, 4.5rem);
            border: 1px solid #ffffff24;
            border-radius: 1.5rem;
            background: #111f34e8;
            box-shadow: 0 2rem 5rem #0005;
        }

        .eyebrow {
            margin: 0 0 1rem;
            color: #8dd8ff;
            font-size: 0.8rem;
            font-weight: 700;
            letter-spacing: 0.16em;
            text-transform: uppercase;
        }

        h1 {
            margin: 0;
            font-size: clamp(2.5rem, 8vw, 5rem);
            letter-spacing: -0.06em;
            line-height: 1;
        }

        .description {
            margin: 1.5rem 0 0;
            color: #cfdae8;
            font-size: clamp(1.1rem, 3vw, 1.4rem);
            line-height: 1.6;
        }

        .badge {
            display: inline-block;
            margin-top: 2rem;
            padding: 0.6rem 0.9rem;
            border: 1px solid #8dd8ff55;
            border-radius: 999px;
            color: #b6e8ff;
            font-size: 0.9rem;
        }
    </style>
</head>
<body>
    <main>
        <p class="eyebrow">2.º DAW · Despliegue de aplicaciones web</p>
        <h1>Noé Conde Vila</h1>
        <p class="description">Aplicación Laravel de demostración para la PEC4.</p>
        <span class="badge">Despliegue web · Render</span>
    </main>
</body>
</html>
