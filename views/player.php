<?php include 'layout/header.php'; ?>

<div id="player-alert"></div>

<div id="player-container">
    <div class="text-center p-5">
        <div class="spinner-border" role="status"><span class="visually-hidden">Cargando...</span></div>
    </div>
</div>

<style>
    .player-profile {
        max-width: 960px;
        margin: 0 auto;
    }

    /* Hero card */
    .player-hero {
        background:
            radial-gradient(ellipse at top right, rgba(198, 255, 74, 0.12) 0%, transparent 50%),
            linear-gradient(135deg, var(--color-secondary) 0%, var(--color-secondary-light) 100%);
        border-radius: var(--radius-xl);
        padding: 2.5rem;
        color: var(--color-white);
        display: flex;
        align-items: center;
        gap: 2rem;
        margin-bottom: 1.5rem;
        position: relative;
        overflow: hidden;
        box-shadow: var(--shadow-xl);
    }

    .player-hero::after {
        content: '';
        position: absolute;
        top: -50%;
        right: -10%;
        width: 300px;
        height: 300px;
        background: radial-gradient(circle, rgba(198, 255, 74, 0.08) 0%, transparent 70%);
        pointer-events: none;
    }

    .player-hero-img {
        width: 120px;
        height: 120px;
        border-radius: 50%;
        object-fit: cover;
        border: 4px solid rgba(255,255,255,0.15);
        box-shadow: 0 0 0 4px var(--color-primary), var(--shadow-lg);
        flex-shrink: 0;
        position: relative;
        z-index: 1;
    }

    .player-hero-placeholder {
        width: 120px;
        height: 120px;
        border-radius: 50%;
        background: linear-gradient(135deg, rgba(198, 255, 74, 0.3), rgba(198, 255, 74, 0.1));
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2.5rem;
        font-weight: 800;
        color: var(--color-primary);
        border: 4px solid rgba(255,255,255,0.15);
        box-shadow: 0 0 0 4px var(--color-primary);
        flex-shrink: 0;
        position: relative;
        z-index: 1;
    }

    .player-hero-info {
        flex: 1;
        position: relative;
        z-index: 1;
    }

    .player-hero-name {
        font-family: var(--font-heading);
        font-size: 2rem;
        font-weight: 700;
        margin-bottom: 0.25rem;
        color: var(--color-white);
        letter-spacing: -0.02em;
    }

    .player-hero-city {
        font-size: 0.9375rem;
        color: rgba(255,255,255,0.6);
        margin-bottom: 0.75rem;
        display: flex;
        align-items: center;
        gap: 0.375rem;
    }

    .player-hero-badges {
        display: flex;
        gap: 0.75rem;
        flex-wrap: wrap;
    }

    .hero-badge {
        padding: 0.375rem 0.875rem;
        border-radius: var(--radius-full);
        font-size: 0.8125rem;
        font-weight: 700;
        background: rgba(255,255,255,0.1);
        backdrop-filter: blur(8px);
        border: 1px solid rgba(255,255,255,0.12);
    }

    .hero-badge-level {
        background: var(--color-primary);
        color: var(--color-secondary);
        border: none;
        font-family: var(--font-heading);
    }

    .hero-badge-date {
        color: rgba(255,255,255,0.65);
        font-weight: 500;
    }

    /* Stats grid */
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 1rem;
        margin-bottom: 1.5rem;
    }

    .stat-card {
        background: var(--color-surface);
        border: 1px solid var(--color-border);
        border-radius: var(--radius-lg);
        padding: 1.25rem;
        text-align: center;
        box-shadow: var(--shadow-sm);
        transition: all var(--t-base);
    }

    .stat-card:hover {
        transform: translateY(-2px);
        box-shadow: var(--shadow-md);
        border-color: var(--color-border-strong);
    }

    .stat-card-value {
        font-family: var(--font-heading);
        font-size: 1.75rem;
        font-weight: 800;
        color: var(--color-secondary);
        line-height: 1;
        margin-bottom: 0.375rem;
    }

    .stat-card-label {
        font-size: 0.6875rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.1em;
        color: var(--color-text-muted);
    }

    .stat-card-value.text-success { color: var(--color-success); }
    .stat-card-value.text-danger { color: var(--color-danger); }
    .stat-card-value.text-primary { color: #4d7800; }

    /* Two column layout */
    .player-content {
        display: grid;
        grid-template-columns: 300px 1fr;
        gap: 1.5rem;
        align-items: start;
    }

    /* Skill chart */
    .skills-card {
        background: var(--color-surface);
        border: 1px solid var(--color-border);
        border-radius: var(--radius-lg);
        padding: 1.5rem;
        box-shadow: var(--shadow-sm);
    }

    .skills-card h3 {
        font-size: 1rem;
        margin-bottom: 1.25rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .skill-item {
        margin-bottom: 1rem;
    }

    .skill-item:last-child { margin-bottom: 0; }

    .skill-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 0.5rem;
    }

    .skill-name {
        font-weight: 600;
        font-size: 0.875rem;
        color: var(--color-secondary);
    }

    .skill-value {
        font-family: var(--font-heading);
        font-weight: 700;
        font-size: 0.875rem;
        color: var(--color-primary-dark);
    }

    .skill-bar {
        width: 100%;
        height: 8px;
        background: var(--color-border);
        border-radius: var(--radius-full);
        overflow: hidden;
    }

    .skill-bar-fill {
        height: 100%;
        border-radius: var(--radius-full);
        transition: width 0.6s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .skill-forehand .skill-bar-fill { background: linear-gradient(90deg, var(--color-primary-dark), var(--color-primary)); }
    .skill-backhand .skill-bar-fill { background: linear-gradient(90deg, #3B82F6, #60A5FA); }
    .skill-dropshot .skill-bar-fill { background: linear-gradient(90deg, #8B5CF6, #A78BFA); }
    .skill-volley .skill-bar-fill { background: linear-gradient(90deg, #F59E0B, #FCD34D); }
    .skill-smash .skill-bar-fill { background: linear-gradient(90deg, #EF4444, #F87171); }

    /* History */
    .history-card {
        background: var(--color-surface);
        border: 1px solid var(--color-border);
        border-radius: var(--radius-lg);
        padding: 1.5rem;
        box-shadow: var(--shadow-sm);
    }

    .history-card h3 {
        font-size: 1rem;
        margin-bottom: 1.25rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .history-empty {
        text-align: center;
        padding: 2rem 1rem;
        color: var(--color-text-muted);
        font-size: 0.9375rem;
    }

    .pp-history-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 0.75rem;
        padding: 0.875rem 1rem;
        border-radius: var(--radius-md);
        margin-bottom: 0.5rem;
        border: 1px solid var(--color-border);
        transition: all var(--t-fast);
    }

    .pp-history-item:last-child { margin-bottom: 0; }

    .pp-history-item:hover {
        border-color: var(--color-border-strong);
        box-shadow: var(--shadow-sm);
    }

    .pp-history-item.pp-win {
        border-left: 3px solid var(--color-success);
        background: linear-gradient(90deg, var(--color-success-soft) 0%, var(--color-surface) 6%);
    }

    .pp-history-item.pp-loss {
        border-left: 3px solid var(--color-danger);
        background: linear-gradient(90deg, var(--color-danger-soft) 0%, var(--color-surface) 6%);
    }

    .pp-history-left {
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    .pp-history-result {
        font-weight: 700;
        font-size: 0.625rem;
        padding: 0.2rem 0.5rem;
        border-radius: var(--radius-full);
        text-transform: uppercase;
        letter-spacing: 0.05em;
        min-width: 55px;
        text-align: center;
    }

    .pp-win .pp-history-result { background: var(--color-success); color: white; }
    .pp-loss .pp-history-result { background: var(--color-danger); color: white; }

    .pp-history-info strong {
        display: block;
        font-size: 0.875rem;
        color: var(--color-secondary);
    }

    .pp-history-info span {
        font-size: 0.75rem;
        color: var(--color-text-muted);
    }

    .pp-history-score {
        font-family: var(--font-heading);
        font-weight: 700;
        font-size: 0.9375rem;
        color: var(--color-secondary);
        background: var(--color-surface-alt);
        padding: 0.25rem 0.625rem;
        border-radius: var(--radius-sm);
        border: 1px solid var(--color-border);
    }

    .streak-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.25rem;
        padding: 0.25rem 0.625rem;
        border-radius: var(--radius-full);
        font-size: 0.75rem;
        font-weight: 700;
    }

    .streak-win { background: var(--color-success-soft); color: var(--color-success); }
    .streak-loss { background: var(--color-danger-soft); color: var(--color-danger); }

    .back-link {
        display: inline-flex;
        align-items: center;
        gap: 0.375rem;
        color: var(--color-text-muted);
        text-decoration: none;
        font-size: 0.875rem;
        font-weight: 500;
        margin-bottom: 1.5rem;
        transition: color var(--t-fast);
    }

    .back-link:hover { color: var(--color-secondary); }

    @media (max-width: 768px) {
        .player-hero {
            flex-direction: column;
            text-align: center;
            padding: 2rem 1.5rem;
        }
        .player-hero-city { justify-content: center; }
        .player-hero-badges { justify-content: center; }
        .stats-grid { grid-template-columns: repeat(2, 1fr); }
        .player-content { grid-template-columns: 1fr; }
        .player-hero-name { font-size: 1.5rem; }
    }

    @media (max-width: 480px) {
        .pp-history-item { flex-direction: column; align-items: flex-start; }
    }
</style>

<script>
const playerId = <?php echo intval($id); ?>;

function formatScore(r) {
    let score = `${r.set1_local}-${r.set1_visitante} ${r.set2_local}-${r.set2_visitante}`;
    if (r.set3_local !== null && r.set3_local !== '') {
        score += ` ${r.set3_local}-${r.set3_visitante}`;
    }
    return score;
}

async function loadPlayer() {
    try {
        const response = await API.get(`/player/${playerId}`);
        const { player, stats, history } = response.data;
        const container = document.getElementById('player-container');

        const avatar = player.foto_perfil
            ? `<img class="player-hero-img" src="${player.foto_perfil}" alt="${player.nombre}">`
            : `<div class="player-hero-placeholder">${player.nombre.charAt(0).toUpperCase()}</div>`;

        const memberSince = new Date(player.fecha_registro).toLocaleDateString('es-ES', { month: 'long', year: 'numeric' });

        // Streak
        let streakHtml = '';
        if (stats.racha > 0 && stats.racha_tipo !== 'none') {
            const isWin = stats.racha_tipo === 'win';
            streakHtml = `<span class="streak-badge ${isWin ? 'streak-win' : 'streak-loss'}">
                ${stats.racha} ${isWin ? (stats.racha > 1 ? 'victorias seguidas' : 'victoria') : (stats.racha > 1 ? 'derrotas seguidas' : 'derrota')}
            </span>`;
        }

        // History rows
        let historyHtml = '';
        if (history.length === 0) {
            historyHtml = `<div class="history-empty">Sin partidos disputados aún.</div>`;
        } else {
            history.forEach(r => {
                const isWin = r.ganador_id == playerId;
                const date = new Date(r.fecha).toLocaleDateString('es-ES', { day: 'numeric', month: 'short' });
                const opponentName = r.oponente_nombre || 'Sin rival';
                const opponentId = r.oponente_id;
                const opponentLink = opponentId ? `<a href="/player/${opponentId}" style="color: inherit; text-decoration: none; border-bottom: 1px dashed var(--color-border-strong);">${opponentName}</a>` : opponentName;

                historyHtml += `
                    <div class="pp-history-item ${isWin ? 'pp-win' : 'pp-loss'}">
                        <div class="pp-history-left">
                            <span class="pp-history-result">${isWin ? 'Victoria' : 'Derrota'}</span>
                            <div class="pp-history-info">
                                <strong>vs ${opponentLink}</strong>
                                <span>${date} · ${r.ubicacion_nombre}</span>
                            </div>
                        </div>
                        <span class="pp-history-score">${formatScore(r)}</span>
                    </div>
                `;
            });
        }

        // Skills
        const skills = [
            { name: 'Derecha', key: 'stat_forehand', cls: 'forehand' },
            { name: 'Revés', key: 'stat_backhand', cls: 'backhand' },
            { name: 'Dejada', key: 'stat_dropshot', cls: 'dropshot' },
            { name: 'Volea', key: 'stat_volley', cls: 'volley' },
            { name: 'Remate', key: 'stat_smash', cls: 'smash' }
        ];

        let skillsHtml = skills.map(s => {
            const val = player[s.key] || 50;
            return `
                <div class="skill-item skill-${s.cls}">
                    <div class="skill-header">
                        <span class="skill-name">${s.name}</span>
                        <span class="skill-value">${val}</span>
                    </div>
                    <div class="skill-bar">
                        <div class="skill-bar-fill" style="width: 0%" data-target="${val}"></div>
                    </div>
                </div>
            `;
        }).join('');

        container.innerHTML = `
            <div class="player-profile">
                <a href="/ranking" class="back-link">← Volver al ranking</a>

                <div class="player-hero">
                    ${avatar}
                    <div class="player-hero-info">
                        <div class="player-hero-name">${player.nombre}</div>
                        <div class="player-hero-city">${player.ciudad}</div>
                        <div class="player-hero-badges">
                            <span class="hero-badge hero-badge-level">Nivel ${parseFloat(player.nivel).toFixed(1)}</span>
                            <span class="hero-badge hero-badge-date">Miembro desde ${memberSince}</span>
                            ${streakHtml}
                        </div>
                    </div>
                </div>

                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-card-value">${stats.partidos_jugados}</div>
                        <div class="stat-card-label">Partidos</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-card-value text-success">${stats.victorias}</div>
                        <div class="stat-card-label">Victorias</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-card-value text-danger">${stats.derrotas}</div>
                        <div class="stat-card-label">Derrotas</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-card-value text-primary">${stats.win_rate}%</div>
                        <div class="stat-card-label">Win Rate</div>
                    </div>
                </div>

                <div class="player-content">
                    <div class="skills-card">
                        <h3>Habilidades</h3>
                        ${skillsHtml}
                    </div>

                    <div class="history-card">
                        <h3>Historial de partidos</h3>
                        ${historyHtml}
                    </div>
                </div>
            </div>
        `;

        // Animate skill bars
        setTimeout(() => {
            document.querySelectorAll('.skill-bar-fill').forEach(bar => {
                bar.style.width = bar.dataset.target + '%';
            });
        }, 100);

    } catch (error) {
        const container = document.getElementById('player-container');
        container.innerHTML = `
            <div class="text-center p-5">
                <p class="text-muted">No se pudo cargar el perfil del jugador.</p>
                <a href="/ranking" class="btn btn-outline-primary mt-3">Volver al ranking</a>
            </div>
        `;
    }
}

document.addEventListener('DOMContentLoaded', loadPlayer);
</script>

<?php include 'layout/footer.php'; ?>
