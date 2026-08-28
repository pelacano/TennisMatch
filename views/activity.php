<?php include 'layout/header.php'; ?>

<div class="page-header">
    <div>
        <h2>Actividad reciente</h2>
        <p class="page-subtitle">Lo que está pasando en la comunidad de TennisMatch.</p>
    </div>
</div>

<div id="activity-alert"></div>

<div class="activity-feed" id="activity-feed">
    <div class="text-center p-5">
        <div class="spinner-border" role="status">
            <span class="visually-hidden">Cargando...</span>
        </div>
    </div>
</div>

<div class="text-center mt-4" id="load-more-container" style="display:none;">
    <button class="btn btn-outline-primary" id="load-more-btn" onclick="loadMore()">Cargar más actividad</button>
</div>

<style>
    .activity-feed {
        max-width: 720px;
        margin: 0 auto;
    }

    .activity-timeline {
        position: relative;
        padding-left: 3rem;
    }

    .activity-timeline::before {
        content: '';
        position: absolute;
        left: 15px;
        top: 0;
        bottom: 0;
        width: 2px;
        background: linear-gradient(to bottom, var(--color-primary), var(--color-border) 90%);
        border-radius: 2px;
    }

    .activity-item {
        position: relative;
        padding: 1.25rem 1.5rem;
        background: var(--color-surface);
        border: 1px solid var(--color-border);
        border-radius: var(--radius-lg);
        margin-bottom: 1rem;
        transition: all var(--t-base);
        animation: fadeInUp 0.35s ease-out both;
    }

    .activity-item:hover {
        border-color: var(--color-border-strong);
        box-shadow: var(--shadow-md);
        transform: translateX(4px);
    }

    .activity-item::before {
        content: '';
        position: absolute;
        left: -2.25rem;
        top: 1.5rem;
        width: 12px;
        height: 12px;
        border-radius: 50%;
        border: 2px solid var(--color-surface);
        box-shadow: 0 0 0 2px var(--color-primary);
        z-index: 2;
    }

    .activity-item.type-partido_creado::before { background: var(--color-primary); }
    .activity-item.type-partido_unido::before { background: #3B82F6; box-shadow: 0 0 0 2px #3B82F6; }
    .activity-item.type-resultado_subido::before { background: var(--color-warning); box-shadow: 0 0 0 2px var(--color-warning); }
    .activity-item.type-torneo_inscrito::before { background: #8B5CF6; box-shadow: 0 0 0 2px #8B5CF6; }

    .activity-item-header {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        margin-bottom: 0.5rem;
    }

    .activity-avatar {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        object-fit: cover;
        background: var(--color-secondary);
        flex-shrink: 0;
        border: 2px solid var(--color-border);
    }

    .activity-avatar-placeholder {
        width: 36px;
        height: 36px;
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

    .activity-user-name {
        font-weight: 700;
        color: var(--color-secondary);
        font-size: 0.9375rem;
    }

    .activity-type-badge {
        font-size: 0.6875rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        padding: 0.2rem 0.5rem;
        border-radius: var(--radius-full);
        margin-left: auto;
    }

    .badge-partido_creado {
        background: var(--color-primary-soft);
        color: #4d7800;
    }

    .badge-partido_unido {
        background: #DBEAFE;
        color: #1E40AF;
    }

    .badge-resultado_subido {
        background: var(--color-warning-soft);
        color: var(--color-warning);
    }

    .badge-torneo_inscrito {
        background: #EDE9FE;
        color: #6D28D9;
    }

    .activity-description {
        font-size: 0.9375rem;
        color: var(--color-text);
        line-height: 1.5;
    }

    .activity-description strong {
        color: var(--color-secondary);
    }

    .activity-meta {
        font-size: 0.8125rem;
        color: var(--color-text-soft);
        margin-top: 0.5rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .activity-meta-icon {
        opacity: 0.6;
    }

    .activity-empty {
        text-align: center;
        padding: 4rem 2rem;
        background: var(--color-surface);
        border: 1px dashed var(--color-border-strong);
        border-radius: var(--radius-lg);
        color: var(--color-text-muted);
    }

    .activity-empty-icon {
        font-size: 2.5rem;
        margin-bottom: 0.75rem;
        display: block;
        opacity: 0.6;
    }

    .activity-empty-title {
        color: var(--color-secondary);
        font-weight: 700;
        font-size: 1.125rem;
        margin-bottom: 0.5rem;
    }

    @media (max-width: 768px) {
        .activity-timeline { padding-left: 2.25rem; }
        .activity-item::before { left: -1.5rem; }
        .activity-timeline::before { left: 11px; }
        .activity-item { padding: 1rem 1.125rem; }
    }
</style>

<script>
let currentOffset = 0;
const LIMIT = 30;

function getTypeInfo(tipo) {
    const map = {
        'partido_creado': { icon: '', label: 'Nuevo Partido', verb: 'ha creado un partido' },
        'partido_unido': { icon: '', label: 'Se ha unido', verb: 'se ha unido a un partido' },
        'resultado_subido': { icon: '', label: 'Resultado', verb: 'ha registrado un resultado' },
        'torneo_inscrito': { icon: '', label: 'Torneo', verb: 'se ha inscrito en un torneo' }
    };
    return map[tipo] || { icon: '', label: tipo, verb: 'realizó una acción' };
}

function timeAgo(dateStr) {
    const now = new Date();
    const date = new Date(dateStr);
    const seconds = Math.floor((now - date) / 1000);

    if (seconds < 60) return 'Hace un momento';
    if (seconds < 3600) return `Hace ${Math.floor(seconds / 60)} min`;
    if (seconds < 86400) return `Hace ${Math.floor(seconds / 3600)} h`;
    if (seconds < 604800) return `Hace ${Math.floor(seconds / 86400)} día${Math.floor(seconds / 86400) > 1 ? 's' : ''}`;
    return date.toLocaleDateString('es-ES', { day: 'numeric', month: 'short', year: 'numeric' });
}

function buildDescription(item) {
    const info = getTypeInfo(item.tipo);
    let extra = '';
    let datos = null;

    try {
        datos = item.datos_extra ? JSON.parse(item.datos_extra) : null;
    } catch(e) { datos = null; }

    if (datos) {
        if (item.tipo === 'partido_creado' && datos.ubicacion) {
            const fecha = datos.fecha ? new Date(datos.fecha).toLocaleDateString('es-ES', { weekday: 'short', day: 'numeric', month: 'short' }) : '';
            const hora = datos.hora ? datos.hora.substring(0, 5) : '';
            extra = ` en <strong>${datos.ubicacion}</strong>`;
            if (fecha) extra += ` para el ${fecha}`;
            if (hora) extra += ` a las ${hora}`;
        } else if (item.tipo === 'partido_unido' && datos.ubicacion) {
            extra = ` en <strong>${datos.ubicacion}</strong>`;
        } else if (item.tipo === 'resultado_subido' && datos.ubicacion) {
            extra = ` en <strong>${datos.ubicacion}</strong>`;
        }
    }

    return `${info.verb}${extra}`;
}

function renderItem(item, index) {
    const info = getTypeInfo(item.tipo);
    const avatar = item.foto_perfil
        ? `<img class="activity-avatar" src="${item.foto_perfil}" alt="${item.usuario_nombre}">`
        : `<div class="activity-avatar-placeholder">${item.usuario_nombre.charAt(0).toUpperCase()}</div>`;

    return `
        <div class="activity-item type-${item.tipo}" style="animation-delay: ${index * 0.05}s">
            <div class="activity-item-header">
                ${avatar}
                <a href="/player/${item.usuario_id}" class="activity-user-name">${item.usuario_nombre}</a>
                <span class="activity-type-badge badge-${item.tipo}">${info.icon} ${info.label}</span>
            </div>
            <div class="activity-description">
                ${buildDescription(item)}
            </div>
            <div class="activity-meta">
                <span class="activity-meta-icon"></span>
                ${timeAgo(item.creado_en)}
            </div>
        </div>
    `;
}

async function loadFeed(append = false) {
    try {
        const response = await API.get(`/activity?limit=${LIMIT}&offset=${currentOffset}`);
        const items = response.data;
        const container = document.getElementById('activity-feed');

        if (!append) container.innerHTML = '';

        if (items.length === 0 && !append) {
            container.innerHTML = `
                <div class="activity-empty">
                    <span class="activity-empty-icon"></span>
                    <div class="activity-empty-title">Sin actividad aún</div>
                    <p>Cuando se creen partidos y se unan jugadores, la actividad aparecerá aquí.</p>
                </div>`;
            document.getElementById('load-more-container').style.display = 'none';
            return;
        }

        // Wrap in timeline if first load
        if (!append) {
            const timeline = document.createElement('div');
            timeline.className = 'activity-timeline';
            timeline.id = 'activity-timeline';
            container.appendChild(timeline);
        }

        const timeline = document.getElementById('activity-timeline');
        items.forEach((item, i) => {
            timeline.innerHTML += renderItem(item, i);
        });

        // Show/hide load more
        if (items.length >= LIMIT) {
            document.getElementById('load-more-container').style.display = 'block';
        } else {
            document.getElementById('load-more-container').style.display = 'none';
        }
    } catch (error) {
        UI.showAlert('danger', error.message, 'activity-alert');
    }
}

function loadMore() {
    currentOffset += LIMIT;
    loadFeed(true);
}

document.addEventListener('DOMContentLoaded', () => loadFeed());
</script>

<?php include 'layout/footer.php'; ?>
