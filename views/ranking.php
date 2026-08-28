<?php include 'layout/header.php'; ?>

<div class="page-header">
    <div>
        <h2>Ranking Global</h2>
        <p class="page-subtitle">Los mejores jugadores de la comunidad TennisMatch.</p>
    </div>
</div>

<div id="ranking-alert"></div>

<div class="ranking-container" id="ranking-container">
    <div class="text-center p-5">
        <div class="spinner-border" role="status"><span class="visually-hidden">Cargando...</span></div>
    </div>
</div>

<style>
    .ranking-container { max-width: 900px; margin: 0 auto; }

    .ranking-table-wrapper {
        background: var(--color-surface);
        border: 1px solid var(--color-border);
        border-radius: var(--radius-xl);
        overflow: hidden;
        box-shadow: var(--shadow-md);
    }

    .ranking-table {
        width: 100%;
        border-collapse: collapse;
    }

    .ranking-table thead {
        background: var(--color-secondary);
        color: rgba(255,255,255,0.85);
    }

    .ranking-table th {
        padding: 0.875rem 1.25rem;
        font-size: 0.6875rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.1em;
        text-align: left;
        border-bottom: 1px solid rgba(255,255,255,0.06);
    }

    .ranking-table th:first-child { width: 60px; text-align: center; }
    .ranking-table th:last-child { text-align: center; }

    .ranking-table tbody tr {
        transition: all var(--t-fast);
        border-bottom: 1px solid var(--color-border);
        cursor: pointer;
    }

    .ranking-table tbody tr:last-child { border-bottom: none; }

    .ranking-table tbody tr:hover {
        background: var(--color-surface-alt);
        transform: scale(1.005);
    }

    .ranking-table td {
        padding: 0.875rem 1.25rem;
        vertical-align: middle;
    }

    .rank-cell {
        text-align: center;
        font-weight: 800;
        font-family: var(--font-heading);
        font-size: 1.125rem;
    }

    .rank-1 { color: #F59E0B; }
    .rank-2 { color: #94A3B8; }
    .rank-3 { color: #D97706; }

    .rank-medal {
        font-size: 1.375rem;
    }

    .player-cell {
        display: flex;
        align-items: center;
        gap: 0.875rem;
    }

    .player-avatar-sm {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        object-fit: cover;
        border: 2px solid var(--color-border);
        flex-shrink: 0;
    }

    .player-avatar-placeholder-sm {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: linear-gradient(135deg, var(--color-secondary) 0%, var(--color-secondary-soft) 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.875rem;
        font-weight: 700;
        color: var(--color-primary);
        flex-shrink: 0;
        border: 2px solid var(--color-border);
    }

    .player-name {
        font-weight: 700;
        color: var(--color-secondary);
        font-size: 0.9375rem;
    }

    .player-city {
        font-size: 0.75rem;
        color: var(--color-text-muted);
    }

    .level-pill {
        background: var(--color-primary-soft);
        color: #4d7800;
        padding: 0.25rem 0.75rem;
        border-radius: var(--radius-full);
        font-size: 0.8125rem;
        font-weight: 700;
        font-family: var(--font-heading);
    }

    .stat-wins {
        color: var(--color-success);
        font-weight: 700;
    }

    .stat-losses {
        color: var(--color-danger);
        font-weight: 700;
    }

    .stat-sep {
        color: var(--color-text-soft);
        margin: 0 0.25rem;
    }

    .winrate-bar-container {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        justify-content: center;
    }

    .winrate-bar {
        width: 60px;
        height: 6px;
        background: var(--color-border);
        border-radius: var(--radius-full);
        overflow: hidden;
    }

    .winrate-bar-fill {
        height: 100%;
        border-radius: var(--radius-full);
        background: var(--color-primary);
        transition: width 0.5s ease;
    }

    .winrate-label {
        font-size: 0.8125rem;
        font-weight: 700;
        color: var(--color-secondary);
        min-width: 36px;
        text-align: right;
        font-family: var(--font-heading);
    }

    .ranking-empty {
        text-align: center;
        padding: 4rem 2rem;
        color: var(--color-text-muted);
    }

    .ranking-empty-icon { font-size: 2.5rem; display: block; margin-bottom: 0.75rem; opacity: 0.6; }
    .ranking-empty-title { font-weight: 700; font-size: 1.125rem; color: var(--color-secondary); margin-bottom: 0.5rem; }

    @media (max-width: 768px) {
        .ranking-table th, .ranking-table td { padding: 0.625rem 0.75rem; font-size: 0.8125rem; }
        .player-avatar-sm, .player-avatar-placeholder-sm { width: 32px; height: 32px; font-size: 0.75rem; }
        .player-cell { gap: 0.5rem; }
        .winrate-bar { display: none; }
        .hide-mobile { display: none; }
    }
</style>

<script>
async function loadRanking() {
    try {
        const response = await API.get('/ranking');
        const players = response.data;
        const container = document.getElementById('ranking-container');

        if (players.length === 0) {
            container.innerHTML = `
                <div class="ranking-empty">
                    <span class="ranking-empty-icon"></span>
                    <div class="ranking-empty-title">Sin jugadores aún</div>
                    <p>Cuando los jugadores se registren, el ranking aparecerá aquí.</p>
                </div>`;
            return;
        }

        let rows = '';
        players.forEach((p, index) => {
            const rank = index + 1;
            const medals = ['1º', '2º', '3º'];
            const rankDisplay = rank <= 3
                ? `<span class="rank-medal">${medals[rank-1]}</span>`
                : `<span class="rank-${rank}">${rank}</span>`;

            const avatar = p.foto_perfil
                ? `<img class="player-avatar-sm" src="${p.foto_perfil}" alt="${p.nombre}">`
                : `<div class="player-avatar-placeholder-sm">${p.nombre.charAt(0).toUpperCase()}</div>`;

            const totalPlayed = p.partidos_jugados || 0;
            const winRate = totalPlayed > 0 ? Math.round((p.victorias / totalPlayed) * 100) : 0;

            rows += `
                <tr onclick="window.location.href='/player/${p.id}'">
                    <td class="rank-cell">${rankDisplay}</td>
                    <td>
                        <div class="player-cell">
                            ${avatar}
                            <div>
                                <div class="player-name">${p.nombre}</div>
                                <div class="player-city">${p.ciudad}</div>
                            </div>
                        </div>
                    </td>
                    <td><span class="level-pill">${parseFloat(p.nivel).toFixed(1)}</span></td>
                    <td class="hide-mobile"><span class="stat-wins">${p.victorias}</span><span class="stat-sep">·</span><span class="stat-losses">${p.derrotas}</span></td>
                    <td>
                        <div class="winrate-bar-container">
                            <div class="winrate-bar"><div class="winrate-bar-fill" style="width: ${winRate}%"></div></div>
                            <span class="winrate-label">${winRate}%</span>
                        </div>
                    </td>
                </tr>
            `;
        });

        container.innerHTML = `
            <div class="ranking-table-wrapper">
                <table class="ranking-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Jugador</th>
                            <th>Nivel</th>
                            <th class="hide-mobile">V · D</th>
                            <th>Win Rate</th>
                        </tr>
                    </thead>
                    <tbody>${rows}</tbody>
                </table>
            </div>
        `;
    } catch (error) {
        UI.showAlert('danger', error.message, 'ranking-alert');
    }
}

document.addEventListener('DOMContentLoaded', loadRanking);
</script>

<?php include 'layout/footer.php'; ?>
