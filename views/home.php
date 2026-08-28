<?php include 'layout/header.php'; ?>

<div class="hero-fullscreen">
    <div class="hero-overlay"></div>
    <div class="hero-content">
        <span class="hero-eyebrow">
            <span class="eyebrow-dot"></span>
            Comunidad de tenis #1 en España
        </span>
        <h1>
            Encuentra tu rival.<br>
            <span class="hero-accent">Domina la pista.</span>
        </h1>
        <p>Conecta con jugadores de tu nivel, organiza partidos en pistas cercanas y compite en torneos. Todo en un solo lugar.</p>
        <div class="hero-actions">
            <?php if(!isset($_SESSION['user_id'])): ?>
                <a href="/register" class="btn btn-primary btn-lg">
                    Únete gratis
                    <span class="btn-arrow">→</span>
                </a>
                <a href="/login" class="btn btn-ghost btn-lg">Inicia sesión</a>
            <?php else: ?>
                <a href="/matches" class="btn btn-primary btn-lg">
                    Ver partidos disponibles
                    <span class="btn-arrow">→</span>
                </a>
                <a href="/tournaments" class="btn btn-ghost btn-lg">Explorar torneos</a>
            <?php endif; ?>
        </div>

        <div class="hero-stats">
            <div class="hero-stat">
                <span class="stat-value">2.4k+</span>
                <span class="stat-label">Jugadores activos</span>
            </div>
            <div class="hero-stat-divider"></div>
            <div class="hero-stat">
                <span class="stat-value">180+</span>
                <span class="stat-label">Pistas asociadas</span>
            </div>
            <div class="hero-stat-divider"></div>
            <div class="hero-stat">
                <span class="stat-value">15k+</span>
                <span class="stat-label">Partidos jugados</span>
            </div>
        </div>
    </div>

    <div class="hero-scroll-hint">
        <span>Descubre más</span>
        <span class="scroll-arrow">↓</span>
    </div>
</div>

<section class="features-section">
    <div class="features-container">
        <div class="features-header">
            <span class="section-eyebrow">Cómo funciona</span>
            <h2>Tres pasos para tu próximo partido</h2>
            <p class="section-subtitle">Empezar es tan sencillo como sacar a la pista.</p>
        </div>

        <div class="features-grid">
            <div class="feature-card">
                <div class="feature-icon feature-icon-1">
                    <span>01</span>
                </div>
                <h3>Crea tu perfil</h3>
                <p>Define tu nivel, ubicación y golpes favoritos. Cuanto más completo, mejores rivales encontrarás.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon feature-icon-2">
                    <span>02</span>
                </div>
                <h3>Encuentra rivales</h3>
                <p>Explora partidos abiertos en tu zona o crea el tuyo y deja que otros jugadores se apunten.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon feature-icon-3">
                    <span>03</span>
                </div>
                <h3>Compite y mejora</h3>
                <p>Registra resultados, sube de nivel y participa en torneos de eliminación directa.</p>
            </div>
        </div>
    </div>
</section>

<style>
    /* Reset layout padding for home only */
    body:has(.hero-fullscreen) .container {
        max-width: none;
        padding: 0;
        margin: 0;
    }

    body:has(.hero-fullscreen) {
        background: #050B12;
    }

    .hero-fullscreen {
        min-height: 100vh;
        width: 100%;
        background-image: 
            linear-gradient(180deg, rgba(5, 11, 18, 0.4) 0%, rgba(5, 11, 18, 0.65) 60%, rgba(5, 11, 18, 0.95) 100%),
            url('/images/hero.png');
        background-size: cover;
        background-position: center;
        background-attachment: fixed;
        display: flex;
        align-items: center;
        justify-content: center;
        position: relative;
        margin-top: calc(var(--nav-height) * -1);
        padding: calc(var(--nav-height) + 2rem) 2rem 4rem;
    }

    .hero-overlay {
        position: absolute;
        inset: 0;
        background: 
            radial-gradient(ellipse at top left, rgba(198, 255, 74, 0.08) 0%, transparent 50%),
            radial-gradient(ellipse at bottom right, rgba(11, 27, 43, 0.7) 0%, transparent 50%);
        pointer-events: none;
    }

    .hero-content {
        position: relative;
        z-index: 1;
        text-align: left;
        color: white;
        max-width: 720px;
        width: 100%;
    }

    .hero-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        background: rgba(255, 255, 255, 0.08);
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.12);
        padding: 0.5rem 1rem;
        border-radius: 999px;
        font-size: 0.8125rem;
        font-weight: 500;
        color: rgba(255, 255, 255, 0.9);
        margin-bottom: 1.5rem;
        letter-spacing: 0.01em;
    }

    .eyebrow-dot {
        width: 8px;
        height: 8px;
        background: var(--color-primary);
        border-radius: 50%;
        box-shadow: 0 0 12px var(--color-primary);
        animation: pulse 2s infinite;
    }

    @keyframes pulse {
        0%, 100% { opacity: 1; transform: scale(1); }
        50% { opacity: 0.7; transform: scale(1.15); }
    }

    .hero-content h1 {
        color: white;
        font-family: 'Space Grotesk', sans-serif;
        font-size: clamp(2.5rem, 6.5vw, 4.5rem);
        font-weight: 700;
        line-height: 1.05;
        letter-spacing: -0.04em;
        margin-bottom: 1.5rem;
    }

    .hero-accent {
        background: linear-gradient(135deg, var(--color-primary) 0%, #9FE619 100%);
        -webkit-background-clip: text;
        background-clip: text;
        -webkit-text-fill-color: transparent;
        display: inline-block;
    }

    .hero-content p {
        font-size: clamp(1rem, 1.8vw, 1.1875rem);
        line-height: 1.6;
        margin-bottom: 2.25rem;
        color: rgba(255, 255, 255, 0.78);
        max-width: 560px;
    }

    .hero-actions {
        display: flex;
        gap: 0.875rem;
        flex-wrap: wrap;
        margin-bottom: 3.5rem;
    }

    .btn-lg {
        padding: 1rem 1.75rem;
        font-size: 1rem;
        border-radius: 12px;
    }

    .btn-arrow {
        transition: transform 220ms ease;
        display: inline-block;
    }

    .btn-primary:hover .btn-arrow {
        transform: translateX(4px);
    }

    .btn-ghost {
        background: rgba(255, 255, 255, 0.08);
        color: white;
        border: 1px solid rgba(255, 255, 255, 0.18);
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
        font-weight: 600;
        font-size: 1rem;
        padding: 1rem 1.75rem;
        border-radius: 12px;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: all 220ms ease;
    }

    .btn-ghost:hover {
        background: rgba(255, 255, 255, 0.14);
        border-color: rgba(255, 255, 255, 0.3);
        transform: translateY(-1px);
    }

    .hero-stats {
        display: flex;
        align-items: center;
        gap: 0;
        padding-top: 2rem;
        border-top: 1px solid rgba(255, 255, 255, 0.12);
    }

    .hero-stat {
        display: flex;
        flex-direction: column;
        gap: 0.25rem;
        flex: 1;
    }

    .hero-stat .stat-value {
        font-family: 'Space Grotesk', sans-serif;
        font-size: clamp(1.5rem, 3vw, 2rem);
        font-weight: 700;
        color: white;
        letter-spacing: -0.02em;
        line-height: 1;
    }

    .hero-stat .stat-label {
        font-size: 0.8125rem;
        color: rgba(255, 255, 255, 0.55);
        font-weight: 500;
    }

    .hero-stat-divider {
        width: 1px;
        height: 36px;
        background: rgba(255, 255, 255, 0.15);
        margin: 0 1.5rem;
    }

    .hero-scroll-hint {
        position: absolute;
        bottom: 1.5rem;
        left: 50%;
        transform: translateX(-50%);
        color: rgba(255, 255, 255, 0.5);
        font-size: 0.75rem;
        font-weight: 500;
        letter-spacing: 0.1em;
        text-transform: uppercase;
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 0.5rem;
        z-index: 1;
    }

    .scroll-arrow {
        animation: bounce 2s infinite;
        font-size: 1rem;
    }

    @keyframes bounce {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(6px); }
    }

    /* Features section */
    .features-section {
        background: #050B12;
        padding: 6rem 2rem;
        position: relative;
        overflow: hidden;
    }

    .features-section::before {
        content: '';
        position: absolute;
        top: -200px;
        right: -100px;
        width: 600px;
        height: 600px;
        background: radial-gradient(circle, rgba(198, 255, 74, 0.05) 0%, transparent 70%);
        pointer-events: none;
    }

    .features-container {
        max-width: 1200px;
        margin: 0 auto;
        position: relative;
    }

    .features-header {
        text-align: center;
        margin-bottom: 4rem;
        max-width: 600px;
        margin-left: auto;
        margin-right: auto;
    }

    .section-eyebrow {
        display: inline-block;
        font-size: 0.8125rem;
        font-weight: 600;
        color: var(--color-primary);
        text-transform: uppercase;
        letter-spacing: 0.12em;
        margin-bottom: 1rem;
    }

    .features-header h2 {
        color: white;
        font-size: clamp(1.875rem, 4vw, 2.75rem);
        margin-bottom: 1rem;
        letter-spacing: -0.03em;
    }

    .section-subtitle {
        color: rgba(255, 255, 255, 0.6);
        font-size: 1.0625rem;
    }

    .features-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 1.25rem;
    }

    .feature-card {
        background: rgba(255, 255, 255, 0.03);
        border: 1px solid rgba(255, 255, 255, 0.08);
        border-radius: 16px;
        padding: 2rem;
        transition: all 320ms cubic-bezier(0.4, 0, 0.2, 1);
        position: relative;
        overflow: hidden;
    }

    .feature-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 1px;
        background: linear-gradient(90deg, transparent, rgba(198, 255, 74, 0.3), transparent);
        opacity: 0;
        transition: opacity 320ms;
    }

    .feature-card:hover {
        background: rgba(255, 255, 255, 0.05);
        border-color: rgba(198, 255, 74, 0.2);
        transform: translateY(-4px);
    }

    .feature-card:hover::before { opacity: 1; }

    .feature-icon {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-family: 'Space Grotesk', sans-serif;
        font-weight: 700;
        font-size: 1rem;
        margin-bottom: 1.25rem;
        background: rgba(198, 255, 74, 0.1);
        color: var(--color-primary);
        border: 1px solid rgba(198, 255, 74, 0.2);
    }

    .feature-card h3 {
        color: white;
        font-size: 1.25rem;
        margin-bottom: 0.625rem;
        letter-spacing: -0.01em;
    }

    .feature-card p {
        color: rgba(255, 255, 255, 0.6);
        font-size: 0.9375rem;
        line-height: 1.6;
        margin: 0;
    }

    @media (max-width: 768px) {
        .hero-fullscreen {
            background-attachment: scroll;
            padding: calc(var(--nav-height) + 1.5rem) 1.5rem 5rem;
            min-height: 90vh;
        }
        .hero-content {
            text-align: left;
        }
        .hero-actions {
            flex-direction: column;
            align-items: stretch;
            margin-bottom: 2.5rem;
        }
        .btn-lg, .btn-ghost {
            width: 100%;
        }
        .hero-stats {
            flex-direction: column;
            align-items: flex-start;
            gap: 1.25rem;
        }
        .hero-stat-divider { display: none; }
        .hero-scroll-hint { display: none; }
        .features-section { padding: 4rem 1.5rem; }
        .features-grid { grid-template-columns: 1fr; }
        .features-header { margin-bottom: 2.5rem; }
    }

    @media (max-width: 480px) {
        .hero-eyebrow { font-size: 0.75rem; padding: 0.375rem 0.875rem; }
    }
</style>

<?php include 'layout/footer.php'; ?>
