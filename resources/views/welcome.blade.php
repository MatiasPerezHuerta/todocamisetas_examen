<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>TodoCamisetas API</title>
    <style>
        :root {
            --ink: #132017;
            --muted: #607066;
            --grass: #1f8f4d;
            --grass-dark: #136838;
            --lime: #d6ff62;
            --sand: #f7f0df;
            --card: rgba(255, 255, 255, .88);
            --line: rgba(19, 32, 23, .14);
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            color: var(--ink);
            font-family: Georgia, "Times New Roman", serif;
            background:
                radial-gradient(circle at top left, rgba(214, 255, 98, .55), transparent 32rem),
                linear-gradient(135deg, #fef7e6 0%, #e7f5dc 48%, #d2ead4 100%);
        }

        body::before {
            content: "";
            position: fixed;
            inset: 0;
            pointer-events: none;
            background-image:
                linear-gradient(90deg, rgba(31, 143, 77, .08) 1px, transparent 1px),
                linear-gradient(rgba(31, 143, 77, .08) 1px, transparent 1px);
            background-size: 44px 44px;
            mask-image: linear-gradient(to bottom, black, transparent 72%);
        }

        .wrap {
            width: min(1180px, calc(100% - 32px));
            margin: 0 auto;
            padding: 48px 0;
        }

        .hero {
            display: grid;
            grid-template-columns: 1.2fr .8fr;
            gap: 28px;
            align-items: stretch;
        }

        .panel {
            border: 1px solid var(--line);
            border-radius: 32px;
            background: var(--card);
            box-shadow: 0 24px 70px rgba(19, 32, 23, .16);
            backdrop-filter: blur(12px);
        }

        .intro {
            padding: 42px;
            position: relative;
            overflow: hidden;
        }

        .intro::after {
            content: "TC";
            position: absolute;
            right: 24px;
            bottom: -46px;
            color: rgba(31, 143, 77, .10);
            font-size: 180px;
            font-weight: 900;
            line-height: 1;
        }

        .eyebrow {
            display: inline-flex;
            gap: 10px;
            align-items: center;
            padding: 8px 14px;
            border-radius: 999px;
            color: var(--grass-dark);
            background: rgba(214, 255, 98, .55);
            font: 700 13px Verdana, sans-serif;
            letter-spacing: .08em;
            text-transform: uppercase;
        }

        h1 {
            max-width: 760px;
            margin: 24px 0 14px;
            font-size: clamp(44px, 8vw, 88px);
            line-height: .92;
            letter-spacing: -0.06em;
        }

        .lead {
            max-width: 680px;
            margin: 0;
            color: var(--muted);
            font: 18px/1.7 Verdana, sans-serif;
        }

        .actions {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin-top: 30px;
        }

        .button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 46px;
            padding: 0 18px;
            border-radius: 999px;
            color: white;
            background: var(--grass);
            font: 700 14px Verdana, sans-serif;
            text-decoration: none;
            box-shadow: 0 12px 24px rgba(31, 143, 77, .28);
        }

        .button.secondary {
            color: var(--ink);
            background: white;
            box-shadow: inset 0 0 0 1px var(--line);
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 14px;
            padding: 20px;
        }

        .stat {
            min-height: 130px;
            padding: 22px;
            border-radius: 24px;
            background: white;
            border: 1px solid var(--line);
        }

        .stat strong {
            display: block;
            font-size: 42px;
            line-height: 1;
        }

        .stat span {
            display: block;
            margin-top: 10px;
            color: var(--muted);
            font: 700 12px Verdana, sans-serif;
            text-transform: uppercase;
            letter-spacing: .08em;
        }

        .section {
            margin-top: 28px;
            padding: 26px;
        }

        .section h2 {
            margin: 0 0 18px;
            font-size: 30px;
            letter-spacing: -0.03em;
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 16px;
        }

        .card {
            padding: 20px;
            border: 1px solid var(--line);
            border-radius: 24px;
            background: white;
        }

        .card h3 {
            margin: 0 0 8px;
            font-size: 21px;
        }

        .card p,
        .endpoint {
            color: var(--muted);
            font: 14px/1.55 Verdana, sans-serif;
        }

        .endpoint {
            display: block;
            margin-top: 8px;
            padding: 10px 12px;
            border-radius: 14px;
            background: #f4f8ee;
            color: var(--grass-dark);
            text-decoration: none;
            word-break: break-all;
        }

        .jerseys {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 16px;
        }

        .price {
            display: inline-flex;
            margin-top: 12px;
            padding: 8px 12px;
            border-radius: 999px;
            color: var(--grass-dark);
            background: var(--lime);
            font: 800 13px Verdana, sans-serif;
        }

        @media (max-width: 860px) {
            .hero,
            .grid,
            .jerseys {
                grid-template-columns: 1fr;
            }

            .stats {
                grid-template-columns: repeat(2, 1fr);
            }
        }
    </style>
</head>
<body>
    <main class="wrap">
        <section class="hero">
            <div class="panel intro">
                <span class="eyebrow">API Online · Laravel + MySQL</span>
                <h1>TodoCamisetas API</h1>
                <p class="lead">
                    Backend RESTful para inventario B2B de camisetas de futbol:
                    clientes, tallas, stock, ofertas y calculo de precio final segun categoria del cliente.
                </p>
                <div class="actions">
                    <a class="button" href="/api/documentation">Abrir Swagger</a>
                    <a class="button secondary" href="/swagger.yaml">Ver OpenAPI YAML</a>
                    <a class="button secondary" href="/api/health">Health Check</a>
                </div>
            </div>

            <div class="panel stats" id="stats">
                <div class="stat"><strong>...</strong><span>Camisetas</span></div>
                <div class="stat"><strong>...</strong><span>Stock total</span></div>
                <div class="stat"><strong>...</strong><span>Clientes</span></div>
                <div class="stat"><strong>...</strong><span>Tallas</span></div>
            </div>
        </section>

        <section class="panel section">
            <h2>Endpoints principales</h2>
            <div class="grid">
                <div class="card">
                    <h3>Camisetas</h3>
                    <p>CRUD, filtros por club/pais/tipo/talla y precio final.</p>
                    <a class="endpoint" href="/api/camisetas">GET /api/camisetas</a>
                    <a class="endpoint" href="/api/camisetas">POST /api/camisetas</a>
                </div>
                <div class="card">
                    <h3>Clientes</h3>
                    <p>Clientes B2B con RUT, categoria y porcentaje de oferta.</p>
                    <a class="endpoint" href="/api/clientes">GET /api/clientes</a>
                    <a class="endpoint" href="/api/clientes">POST /api/clientes</a>
                </div>
                <div class="card">
                    <h3>Tallas</h3>
                    <p>Relacion muchos a muchos entre camisetas y tallas.</p>
                    <a class="endpoint" href="/api/tallas">GET /api/tallas</a>
                    <a class="endpoint" href="/api/admin/estadisticas">GET /api/admin/estadisticas</a>
                </div>
            </div>
        </section>

        <section class="panel section">
            <h2>Camisetas cargadas desde la API</h2>
            <div class="jerseys" id="jerseys"></div>
        </section>
    </main>

    <script>
        const peso = new Intl.NumberFormat('es-CL', {
            style: 'currency',
            currency: 'CLP',
            maximumFractionDigits: 0
        });

        async function cargarDashboard() {
            const [estadisticas, camisetas] = await Promise.all([
                fetch('/api/admin/estadisticas').then((r) => r.json()),
                fetch('/api/camisetas').then((r) => r.json())
            ]);

            const data = estadisticas.data;
            document.querySelector('#stats').innerHTML = `
                <div class="stat"><strong>${data.camisetas_activas}</strong><span>Camisetas</span></div>
                <div class="stat"><strong>${data.stock_total}</strong><span>Stock total</span></div>
                <div class="stat"><strong>${data.clientes_activos}</strong><span>Clientes</span></div>
                <div class="stat"><strong>${data.tallas_activas}</strong><span>Tallas</span></div>
            `;

            document.querySelector('#jerseys').innerHTML = camisetas.data.data.map((item) => `
                <article class="card">
                    <h3>${item.titulo}</h3>
                    <p>${item.club} · ${item.pais} · ${item.tipo}</p>
                    <p>Color: ${item.color}. Stock: ${item.stock}. SKU: ${item.codigo_producto}</p>
                    <span class="price">${peso.format(item.precio)}</span>
                </article>
            `).join('');
        }

        cargarDashboard().catch(() => {
            document.querySelector('#jerseys').innerHTML = '<div class="card"><h3>No se pudo cargar la API</h3><p>Verifica que Docker este corriendo.</p></div>';
        });
    </script>
</body>
</html>
