<?php include 'layout/header.php'; ?>

<div class="page-header">
    <div>
        <h1 class="premium-title">Torneos</h1>
        <p class="page-subtitle">Inscríbete en competiciones de tu nivel y demuestra tu talento.</p>
    </div>
</div>

<div id="tournaments-alert" style="margin-bottom: 1.5rem;"></div>

<div class="tournaments-grid" id="tournaments-list">
    <!-- Los torneos se cargarán aquí -->
    <div class="text-center p-5" style="grid-column: 1 / -1;">
        <div class="spinner-border" role="status">
            <span class="visually-hidden">Cargando torneos...</span>
        </div>
    </div>
</div>

<style>
    .tournaments-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
        gap: 1.5rem;
    }

    .tournament-card {
        background: var(--color-surface);
        border-radius: var(--radius-lg);
        overflow: hidden;
        box-shadow: var(--shadow-md);
        transition: transform 0.3s cubic-bezier(0.34, 1.56, 0.64, 1), box-shadow 0.3s;
        border: 1px solid var(--color-border);
        display: flex;
        flex-direction: column;
    }

    .tournament-card:hover {
        transform: translateY(-8px);
        box-shadow: var(--shadow-xl);
        border-color: var(--color-primary);
    }

    .tournament-hero {
        height: 140px;
        background: linear-gradient(135deg, var(--color-secondary) 0%, #1a365d 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        position: relative;
    }

    .tournament-hero::after {
        content: '';
        position: absolute;
        top: 0; left: 0; right: 0; bottom: 0;
        background: url('https://www.transparenttextures.com/patterns/carbon-fibre.png');
        opacity: 0.1;
    }

    .tournament-trophy {
        font-size: 3.5rem;
        filter: drop-shadow(0 4px 12px rgba(0,0,0,0.5));
        z-index: 2;
    }

    .tournament-badge {
        position: absolute;
        top: 12px;
        right: 12px;
        z-index: 3;
    }

    .tournament-content {
        padding: 1.5rem;
        flex-grow: 1;
        display: flex;
        flex-direction: column;
    }

    .tournament-title {
        font-size: 1.25rem;
        font-weight: 700;
        margin-bottom: 0.5rem;
        color: var(--color-secondary);
    }

    .tournament-info-row {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        color: var(--color-text-muted);
        font-size: 0.875rem;
        margin-bottom: 0.5rem;
    }

    .level-tag {
        display: inline-block;
        background: var(--color-primary-soft);
        color: #4d7c0f;
        padding: 0.2rem 0.75rem;
        border-radius: var(--radius-full);
        font-weight: 600;
        font-size: 0.75rem;
        margin-bottom: 1rem;
    }

    .tournament-footer {
        margin-top: auto;
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 0.75rem;
        padding-top: 1rem;
    }
</style>

<script>
async function loadTournaments() {
    const list = document.getElementById('tournaments-list');
    try {
        const response = await API.get('/tournaments');
        if (response.success) {
            if (response.data.length === 0) {
                list.innerHTML = '<div class="empty-tournaments"><h3>No hay torneos disponibles</h3></div>';
                return;
            }

            list.innerHTML = response.data.map(t => {
                const statusLabel = t.estado === 'registro' ? 'Abierto' : (t.estado === 'en_curso' ? 'En curso' : 'Finalizado');
                return `
                <div class="tournament-card">
                    <div class="tournament-hero">
                        <div class="tournament-badge"><span class="status-badge status-${t.estado}">${statusLabel}</span></div>
                        <span class="tournament-trophy"></span>
                    </div>
                    <div class="tournament-content">
                        <div class="level-tag">Nivel ${parseFloat(t.nivel_min).toFixed(1)} – ${parseFloat(t.nivel_max).toFixed(1)}</div>
                        <h3 class="tournament-title">${t.nombre}</h3>
                        <div class="tournament-info-row">${t.pista_nombre} (${t.ciudad})</div>
                        <div class="tournament-info-row">${t.inscritos}/16 jugadores</div>
                        
                        <div class="tournament-footer">
                            <a href="/tournaments/${t.id}" class="btn btn-outline-primary">Ver Cuadro</a>
                            ${t.estado === 'registro' 
                                ? (t.is_registered > 0 
                                    ? `<button class="btn btn-success" disabled>Ya inscrito</button>` 
                                    : `<button onclick="inscribirse(${t.id})" class="btn btn-primary">Inscribirse</button>`)
                                : ''}
                        </div>
                    </div>
                </div>`;
            }).join('');
        }
    } catch (e) {
        console.error("Error cargando torneos:", e);
    }
}

async function inscribirse(id) {
    console.log("Iniciando inscripción para torneo ID:", id);
    // Hemos quitado el confirm() porque parece que algunos navegadores lo están bloqueando
    
    try {
        const response = await API.post('/tournaments/register', { tournament_id: id });
        console.log("Respuesta servidor:", response);
        
        if (response.success) {
            UI.showAlert('success', '¡Inscripción realizada con éxito!', 'tournaments-alert');
            loadTournaments();
        }
    } catch (e) {
        console.error("Error en inscripción:", e);
        UI.showAlert('danger', e.message || 'Error al inscribirse', 'tournaments-alert');
    }
}

document.addEventListener('DOMContentLoaded', loadTournaments);
</script>

<?php include 'layout/footer.php'; ?>
