<?php include 'layout/header.php'; ?>

<div class="tournament-detail-header">
    <a href="/tournaments" class="back-link">← Volver a torneos</a>
    <div class="detail-title-block">
        <h1 id="tournament-name" class="premium-title">--</h1>
        <p id="tournament-info" class="page-subtitle">--</p>
    </div>
    <div id="registration-notice" style="display:none;" class="alert alert-info">
        El cuadro se generará automáticamente cuando haya 16 jugadores inscritos.
    </div>
</div>

<!-- Bracket Wrapper -->
<div class="bracket-wrapper" id="bracket-container" style="display:none;">
    <div class="bracket-container">
        <div class="round round-16" id="round-16">
            <h3 class="round-title">Dieciseisavos</h3>
            <div class="matches-list"></div>
        </div>
        <div class="round round-8" id="round-8">
            <h3 class="round-title">Octavos</h3>
            <div class="matches-list"></div>
        </div>
        <div class="round round-4" id="round-4">
            <h3 class="round-title">Cuartos</h3>
            <div class="matches-list"></div>
        </div>
        <div class="round round-2" id="round-2">
            <h3 class="round-title">Semifinales</h3>
            <div class="matches-list"></div>
        </div>
        <div class="round round-1" id="round-1">
            <h3 class="round-title">Final</h3>
            <div class="matches-list"></div>
        </div>
    </div>
</div>

<style>
    .tournament-detail-header {
        margin-bottom: 2rem;
    }
    .back-link {
        display: inline-block;
        color: var(--color-text-muted);
        text-decoration: none;
        font-size: 0.875rem;
        font-weight: 500;
        margin-bottom: 1rem;
        transition: color var(--t-fast);
    }
    .back-link:hover {
        color: var(--color-secondary);
    }
    .detail-title-block {
        padding-bottom: 1.5rem;
        border-bottom: 1px solid var(--color-border);
        margin-bottom: 1.5rem;
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', async () => {
    const tournamentId = <?php echo $id; ?>;
    const nameEl = document.getElementById('tournament-name');
    const infoEl = document.getElementById('tournament-info');
    const bracketCont = document.getElementById('bracket-container');
    const notice = document.getElementById('registration-notice');

    try {
        const response = await fetch(`/api/tournaments/${tournamentId}`);
        const result = await response.json();

        if (result.success) {
            const t = result.data.tournament;
            nameEl.textContent = t.nombre;
            infoEl.textContent = `${t.pista_nombre} (${t.ciudad}) · Nivel ${t.nivel_min}–${t.nivel_max}`;

            if (t.estado === 'registro') {
                notice.style.display = 'inline-block';
            } else {
                bracketCont.style.display = 'block';
                renderBracket(result.data.bracket);
            }
        }
    } catch (error) {
        console.error(error);
    }
});

function renderBracket(bracket) {
    const rounds = {
        16: document.querySelector('#round-16 .matches-list'),
        8: document.querySelector('#round-8 .matches-list'),
        4: document.querySelector('#round-4 .matches-list'),
        2: document.querySelector('#round-2 .matches-list'),
        1: document.querySelector('#round-1 .matches-list')
    };

    const groups = bracket.reduce((acc, match) => {
        if (!acc[match.ronda]) acc[match.ronda] = [];
        acc[match.ronda].push(match);
        return acc;
    }, {});

    Object.keys(rounds).forEach(r => {
        if (groups[r]) {
            rounds[r].innerHTML = groups[r].map(m => `
                <div class="match-box">
                    <div class="player ${m.ganador_id && m.ganador_id == m.jugador1_id ? 'winner' : ''}">
                        <span>${m.jugador1_nombre || 'TBD'}</span>
                        ${m.set1_local !== null ? `<span class="score">${m.set1_local}</span>` : ''}
                    </div>
                    <div class="player ${m.ganador_id && m.ganador_id == m.jugador2_id ? 'winner' : ''}">
                        <span>${m.jugador2_nombre || 'TBD'}</span>
                        ${m.set1_visitante !== null ? `<span class="score">${m.set1_visitante}</span>` : ''}
                    </div>
                </div>
            `).join('');
        }
    });
}
</script>

<?php include 'layout/footer.php'; ?>
