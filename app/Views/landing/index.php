<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Tutor IA | Plataforma académica inteligente</title>
    <meta name="description" content="Tutor IA centraliza seguimiento académico, notas, asistencia y perfil evolutivo para estudiantes, maestros y administración.">
    <link rel="icon" type="image/png" href="<?= base_url('assets/sb-admin-2/img/logo.png') ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&family=DM+Serif+Display:ital@0;1&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg: #f4efe6;
            --surface: #fffaf3;
            --surface-strong: #ffffff;
            --text: #1d2430;
            --muted: #5f6672;
            --accent: #1f6feb;
            --accent-2: #0f9d58;
            --accent-3: #f97316;
            --line: rgba(29, 36, 48, 0.10);
            --shadow: 0 24px 80px rgba(29, 36, 48, 0.14);
        }

        * {
            box-sizing: border-box;
        }

        html, body {
            margin: 0;
            padding: 0;
            background:
                radial-gradient(circle at top left, rgba(31, 111, 235, 0.12), transparent 28%),
                radial-gradient(circle at 85% 12%, rgba(15, 157, 88, 0.12), transparent 22%),
                linear-gradient(180deg, #fffdf8 0%, var(--bg) 100%);
            color: var(--text);
            font-family: 'Inter', sans-serif;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        .page {
            max-width: 1260px;
            margin: 0 auto;
            padding: 24px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            padding: 8px 0 28px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 14px;
            font-weight: 800;
        }

        .brand-mark {
            width: 48px;
            height: 48px;
            border-radius: 16px;
            display: grid;
            place-items: center;
            background: linear-gradient(135deg, #1f6feb 0%, #0f9d58 100%);
            color: #fff;
            box-shadow: 0 14px 30px rgba(31, 111, 235, 0.25);
            flex: 0 0 auto;
        }

        .brand small {
            display: block;
            color: var(--muted);
            font-weight: 600;
            margin-top: 2px;
        }

        .nav-actions {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            min-height: 48px;
            padding: 0 18px;
            border-radius: 999px;
            border: 1px solid transparent;
            font-weight: 700;
            transition: transform 180ms ease, box-shadow 180ms ease, background 180ms ease;
            cursor: pointer;
            white-space: nowrap;
        }

        .btn:hover {
            transform: translateY(-1px);
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--accent) 0%, #315efb 100%);
            color: #fff;
            box-shadow: 0 18px 35px rgba(31, 111, 235, 0.22);
        }

        .btn-ghost {
            background: rgba(255, 255, 255, 0.72);
            color: var(--text);
            border-color: var(--line);
        }

        .hero {
            display: grid;
            grid-template-columns: 1.2fr 0.8fr;
            gap: 28px;
            align-items: stretch;
        }

        .hero-copy,
        .hero-aside,
        .section-card,
        .story-card {
            background: rgba(255, 250, 243, 0.82);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(29, 36, 48, 0.08);
            box-shadow: var(--shadow);
        }

        .hero-copy {
            border-radius: 32px;
            padding: 38px;
            overflow: hidden;
            position: relative;
        }

        .eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 10px 14px;
            border-radius: 999px;
            background: rgba(31, 111, 235, 0.10);
            color: #1650c6;
            font-size: 0.92rem;
            font-weight: 700;
            letter-spacing: 0.01em;
        }

        .hero h1 {
            margin: 18px 0 16px;
            font-family: 'DM Serif Display', serif;
            font-size: clamp(3rem, 7vw, 5.7rem);
            line-height: 0.92;
            letter-spacing: -0.03em;
        }

        .hero p {
            margin: 0;
            max-width: 62ch;
            color: var(--muted);
            font-size: 1.04rem;
            line-height: 1.8;
        }

        .hero-points {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 14px;
            margin-top: 28px;
        }

        .mini-card {
            border: 1px solid var(--line);
            border-radius: 22px;
            background: rgba(255, 255, 255, 0.72);
            padding: 16px;
        }

        .mini-card strong {
            display: block;
            margin-bottom: 6px;
            font-size: 1rem;
        }

        .mini-card span {
            color: var(--muted);
            font-size: 0.93rem;
            line-height: 1.5;
        }

        .hero-actions {
            margin-top: 30px;
            display: flex;
            gap: 14px;
            flex-wrap: wrap;
        }

        .hero-aside {
            border-radius: 32px;
            padding: 24px;
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        .aside-header {
            padding: 18px 18px 0;
        }

        .aside-kicker {
            font-size: 0.78rem;
            font-weight: 800;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            color: var(--accent-3);
        }

        .story-card {
            border-radius: 24px;
            padding: 18px;
        }

        .story-card h3 {
            margin: 0 0 8px;
            font-size: 1.02rem;
        }

        .story-card p {
            margin: 0;
            color: var(--muted);
            line-height: 1.6;
            font-size: 0.95rem;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 16px;
            margin-top: 28px;
        }

        .stat {
            background: var(--surface-strong);
            border: 1px solid var(--line);
            border-radius: 22px;
            padding: 18px;
        }

        .stat b {
            display: block;
            font-size: 2rem;
            line-height: 1;
            letter-spacing: -0.03em;
        }

        .stat span {
            display: block;
            margin-top: 8px;
            color: var(--muted);
            line-height: 1.5;
        }

        .section {
            margin-top: 28px;
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 20px;
        }

        .section-card {
            border-radius: 28px;
            padding: 26px;
        }

        .section-card h2 {
            margin: 0 0 12px;
            font-size: 1.4rem;
            letter-spacing: -0.02em;
        }

        .section-card p,
        .section-card li {
            color: var(--muted);
            line-height: 1.8;
        }

        .section-card ul {
            margin: 14px 0 0;
            padding-left: 20px;
        }

        .timeline {
            margin-top: 28px;
            display: grid;
            gap: 14px;
        }

        .timeline-item {
            display: grid;
            grid-template-columns: 84px 1fr;
            gap: 16px;
            align-items: start;
            padding: 18px 20px;
            border-radius: 22px;
            background: rgba(255, 255, 255, 0.72);
            border: 1px solid var(--line);
        }

        .timeline-item .step {
            font-size: 0.76rem;
            font-weight: 800;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            color: #1650c6;
        }

        .timeline-item h3 {
            margin: 4px 0 6px;
            font-size: 1.08rem;
        }

        .timeline-item p {
            margin: 0;
            color: var(--muted);
            line-height: 1.7;
        }

        .footer-cta {
            margin: 30px 0 12px;
            border-radius: 28px;
            padding: 28px;
            background: linear-gradient(135deg, rgba(31, 111, 235, 0.94), rgba(15, 157, 88, 0.92));
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 18px;
            flex-wrap: wrap;
        }

        .footer-cta p {
            margin: 6px 0 0;
            color: rgba(255, 255, 255, 0.9);
        }

        .footer-cta .btn-ghost {
            background: rgba(255, 255, 255, 0.14);
            color: #fff;
            border-color: rgba(255, 255, 255, 0.24);
        }

        .fineprint {
            text-align: center;
            color: rgba(95, 102, 114, 0.9);
            font-size: 0.92rem;
            padding: 8px 0 22px;
        }

        @media (max-width: 980px) {
            .hero,
            .section {
                grid-template-columns: 1fr;
            }

            .hero-points,
            .stats-grid {
                grid-template-columns: 1fr;
            }

            .timeline-item {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 640px) {
            .page {
                padding: 16px;
            }

            .topbar {
                align-items: flex-start;
                flex-direction: column;
            }

            .hero-copy,
            .hero-aside,
            .section-card,
            .footer-cta {
                border-radius: 24px;
            }

            .hero-copy {
                padding: 26px 20px;
            }

            .hero h1 {
                font-size: clamp(2.5rem, 14vw, 4rem);
            }
        }
    </style>
</head>
<body>
    <main class="page">
        <header class="topbar">
            <a class="brand" href="<?= base_url('/') ?>">
                <span class="brand-mark">IA</span>
                <span>
                    Tutor IA
                    <small>Seguimiento académico con inteligencia artificial</small>
                </span>
            </a>
            <div class="nav-actions">
                <a class="btn btn-ghost" href="<?= base_url('login') ?>">Iniciar sesión</a>
                <a class="btn btn-primary" href="#como-funciona">Ver cómo funciona</a>
            </div>
        </header>

        <section class="hero">
            <div class="hero-copy">
                <span class="eyebrow">Plataforma académica para colegios e institutos</span>
                <h1>Entender el avance de cada estudiante, sin perder el hilo.</h1>
                <p>
                    Tutor IA organiza notas, asistencia, reportes y perfiles evolutivos en un solo lugar.
                    La propuesta está pensada para que administración, docentes y estudiantes trabajen con la misma información,
                    pero con vistas diferentes según su rol.
                </p>

                <div class="hero-actions">
                    <a class="btn btn-primary" href="<?= base_url('login') ?>">Entrar al sistema</a>
                    <a class="btn btn-ghost" href="#que-es">Explorar la propuesta</a>
                </div>

                <div class="hero-points">
                    <div class="mini-card">
                        <strong>Seguimiento claro</strong>
                        <span>Notas, inasistencias y reportes listos para revisar en segundos.</span>
                    </div>
                    <div class="mini-card">
                        <strong>Perfil evolutivo IA</strong>
                        <span>Análisis automático del rendimiento con recomendaciones útiles.</span>
                    </div>
                    <div class="mini-card">
                        <strong>Vistas por rol</strong>
                        <span>Administrador, maestro, empleado y estudiante ven solo lo necesario.</span>
                    </div>
                </div>
            </div>

            <aside class="hero-aside">
                <div class="aside-header">
                    <div class="aside-kicker">Lo que verás dentro</div>
                    <h2 style="margin: 10px 0 0; font-size: 1.8rem; line-height: 1.1; letter-spacing: -0.02em;">Una experiencia ordenada, útil y directa.</h2>
                </div>

                <article class="story-card">
                    <h3>1. Control académico</h3>
                    <p>Registro de estudiantes, cursos, docentes, notas y asistencia sin perder contexto entre módulos.</p>
                </article>
                <article class="story-card">
                    <h3>2. Reportes accionables</h3>
                    <p>Informes PDF y paneles listos para consultar el estado de cada curso y cada estudiante.</p>
                </article>
                <article class="story-card">
                    <h3>3. Recomendaciones útiles</h3>
                    <p>El perfil evolutivo IA resalta fortalezas, debilidades y materiales de refuerzo en español.</p>
                </article>
            </aside>
        </section>

        <section class="stats-grid">
            <div class="stat">
                <b>4</b>
                <span>perfiles de acceso con vistas adaptadas a cada función dentro del sistema.</span>
            </div>
            <div class="stat">
                <b>IA</b>
                <span>análisis evolutivo para convertir calificaciones y asistencia en decisiones claras.</span>
            </div>
            <div class="stat">
                <b>PDF</b>
                <span>reportes descargables para compartir avances o respaldar seguimiento académico.</span>
            </div>
        </section>

        <section id="que-es" class="section">
            <article class="section-card">
                <h2>¿Qué es Tutor IA?</h2>
                <p>
                    Es una plataforma de gestión académica que centraliza la información escolar y la presenta de forma simple.
                    En lugar de saltar entre hojas de cálculo o módulos aislados, cada usuario entra a una vista diseñada para su trabajo.
                </p>
                <ul>
                    <li>Administra estudiantes, cursos y maestros.</li>
                    <li>Consulta notas, inasistencias y reportes por periodo.</li>
                    <li>Genera perfiles evolutivos con seguimiento histórico.</li>
                </ul>
            </article>

            <article class="section-card">
                <h2>¿Para quién está hecha?</h2>
                <p>
                    Para instituciones que necesitan orden operativo y para usuarios que necesitan claridad.
                    La administración controla la estructura, el maestro gestiona su carga y el estudiante revisa su progreso sin ruido.
                </p>
                <ul>
                    <li><strong>Administración:</strong> control y configuración.</li>
                    <li><strong>Docencia:</strong> cursos, notas e inasistencias.</li>
                    <li><strong>Estudiantes:</strong> consulta de información y orientación académica.</li>
                </ul>
            </article>
        </section>

        <section id="como-funciona" class="timeline">
            <div class="timeline-item">
                <div class="step">Paso 01</div>
                <div>
                    <h3>Ingreso con rol definido</h3>
                    <p>El usuario entra con su perfil y el sistema carga solo los módulos que le corresponden.</p>
                </div>
            </div>
            <div class="timeline-item">
                <div class="step">Paso 02</div>
                <div>
                    <h3>Consulta rápida de datos</h3>
                    <p>Se revisan estudiantes, cursos, asistencia, reportes e indicadores académicos desde paneles específicos.</p>
                </div>
            </div>
            <div class="timeline-item">
                <div class="step">Paso 03</div>
                <div>
                    <h3>Perfil evolutivo IA</h3>
                    <p>La aplicación analiza el progreso, destaca patrones y propone material de apoyo útil en español.</p>
                </div>
            </div>
        </section>

        <section class="footer-cta">
            <div>
                <strong style="font-size: 1.35rem;">Listo para entrar al sistema.</strong>
                <p>Accede al panel y revisa la información según tu rol.</p>
            </div>
            <a class="btn btn-ghost" href="<?= base_url('login') ?>">Iniciar sesión ahora</a>
        </section>

        <div class="fineprint">Tutor IA · Gestión académica, reportes y seguimiento evolutivo en una sola plataforma.</div>
    </main>
</body>
</html>
