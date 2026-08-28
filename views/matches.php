<?php include 'layout/header.php'; ?>

<div class="page-header">
    <div>
        <h1 class="premium-title">Partidos disponibles</h1>
        <p class="page-subtitle">Encuentra oponentes de tu nivel y organiza tu próximo encuentro.</p>
    </div>
    <div class="header-actions">
        <div class="filter-group">
            <select id="comunidad-filter" class="form-control" onchange="loadMatches(true)">
                <option value="">Comunidad (Todas)</option>
            </select>
        </div>
        <div class="filter-group">
            <select id="ciudad-filter" class="form-control" onchange="loadMatches()">
                <option value="">Ciudad (Todas)</option>
            </select>
        </div>
        <button class="btn btn-primary" onclick="document.getElementById('createMatchModal').style.display='flex'">
            <span style="font-size: 1.125rem; line-height: 1;">+</span>
            Crear partido
        </button>
    </div>
</div>

<div id="matches-alert"></div>
<div class="matches-grid" id="matches-list">
    <!-- Cargado por JS -->
</div>

<!-- Modal Crear Partido -->
<div id="createMatchModal" class="modal-overlay" style="display:none;">
    <div class="card modal-content">
        <h3 style="margin-bottom: 0.25rem;">Nuevo partido</h3>
        <p class="text-muted small mb-4">Define cuándo, dónde y para qué nivel quieres jugar.</p>
        <div id="modal-alert"></div>
        <form id="create-match-form">
            <div class="form-row">
                <div class="form-group flex-1">
                    <label>Fecha</label>
                    <input type="date" name="fecha" class="form-control" required>
                </div>
                <div class="form-group flex-1">
                    <label>Hora</label>
                    <input type="time" name="hora" class="form-control" required>
                </div>
            </div>
            <div class="form-group">
                <label>Ubicación</label>
                <select name="ubicacion_id" id="ubicacion-select" class="form-control" required></select>
            </div>
            <div class="form-row">
                <div class="form-group flex-1">
                    <label>Nivel mínimo</label>
                    <input type="number" name="nivel_min" class="form-control" step="0.1" min="1.0" max="10.0" value="1.0">
                </div>
                <div class="form-group flex-1">
                    <label>Nivel máximo</label>
                    <input type="number" name="nivel_max" class="form-control" step="0.1" min="1.0" max="10.0" value="10.0">
                </div>
            </div>
            <div class="form-actions">
                <button type="button" class="btn btn-outline-primary" onclick="document.getElementById('createMatchModal').style.display='none'">Cancelar</button>
                <button type="submit" class="btn btn-primary">Crear partido</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Chat -->
<div id="chatModal" class="modal-overlay" style="display:none;">
    <div class="chat-panel">
        <div class="chat-header">
            <div class="chat-header-info">
                <span class="chat-header-icon"></span>
                <div>
                    <h4 id="chat-title">Chat del partido</h4>
                    <p class="chat-header-subtitle" id="chat-subtitle"></p>
                </div>
            </div>
            <button class="chat-close-btn" onclick="closeChat()">✕</button>
        </div>
        <div class="chat-messages" id="chat-messages">
            <div class="chat-empty">
                <span class="chat-empty-icon"></span>
                <p>Aún no hay mensajes. ¡Sé el primero en escribir!</p>
            </div>
        </div>
        <form class="chat-input-area" id="chat-form">
            <input type="text" id="chat-input" class="form-control" placeholder="Escribe un mensaje..." autocomplete="off" maxlength="500">
            <button type="submit" class="btn btn-primary chat-send-btn">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="22" y1="2" x2="11" y2="13"></line><polygon points="22 2 15 22 11 13 2 9 22 2"></polygon></svg>
            </button>
        </form>
    </div>
</div>

<style>
    .empty-state {
        grid-column: 1 / -1;
        text-align: center;
        padding: 4rem 2rem;
        background: var(--color-surface);
        border: 1px dashed var(--color-border-strong);
        border-radius: var(--radius-lg);
        color: var(--color-text-muted);
    }
    .empty-state-icon {
        font-size: 2.5rem;
        margin-bottom: 0.75rem;
        display: block;
        opacity: 0.6;
    }
    .empty-state-title {
        color: var(--color-secondary);
        font-weight: 700;
        font-size: 1.125rem;
        margin-bottom: 0.5rem;
    }

    /* ===== Chat Styles ===== */
    .chat-panel {
        width: 100%;
        max-width: 480px;
        height: 85vh;
        max-height: 650px;
        background: var(--color-surface);
        border-radius: var(--radius-xl);
        box-shadow: var(--shadow-xl);
        border: 1px solid var(--color-border);
        display: flex;
        flex-direction: column;
        overflow: hidden;
        animation: slideUp 0.25s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .chat-header {
        background: var(--color-secondary);
        color: var(--color-white);
        padding: 1rem 1.25rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.75rem;
        flex-shrink: 0;
    }

    .chat-header-info {
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    .chat-header-icon {
        font-size: 1.5rem;
    }

    .chat-header h4 {
        color: var(--color-white);
        margin: 0;
        font-size: 1rem;
        font-weight: 700;
    }

    .chat-header-subtitle {
        color: rgba(255, 255, 255, 0.6);
        font-size: 0.75rem;
        margin: 0.125rem 0 0;
    }

    .chat-close-btn {
        background: rgba(255, 255, 255, 0.1);
        border: none;
        color: rgba(255, 255, 255, 0.7);
        width: 32px;
        height: 32px;
        border-radius: 50%;
        cursor: pointer;
        font-size: 1rem;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all var(--t-fast);
    }

    .chat-close-btn:hover {
        background: rgba(255, 255, 255, 0.2);
        color: var(--color-white);
    }

    .chat-messages {
        flex: 1;
        overflow-y: auto;
        padding: 1.25rem;
        display: flex;
        flex-direction: column;
        gap: 0.625rem;
        background:
            radial-gradient(circle at 20% 80%, rgba(198, 255, 74, 0.03) 0%, transparent 40%),
            var(--color-bg);
    }

    .chat-messages::-webkit-scrollbar { width: 4px; }
    .chat-messages::-webkit-scrollbar-track { background: transparent; }
    .chat-messages::-webkit-scrollbar-thumb { background: var(--color-border); border-radius: 4px; }

    .chat-empty {
        flex: 1;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        color: var(--color-text-soft);
        text-align: center;
        gap: 0.5rem;
    }

    .chat-empty-icon {
        font-size: 2rem;
        opacity: 0.5;
    }

    .chat-empty p {
        font-size: 0.875rem;
    }

    .chat-bubble {
        max-width: 80%;
        padding: 0.625rem 0.875rem;
        border-radius: var(--radius-lg);
        font-size: 0.875rem;
        line-height: 1.5;
        position: relative;
        animation: fadeInUp 0.2s ease-out;
        word-break: break-word;
    }

    .chat-bubble-other {
        background: var(--color-surface);
        border: 1px solid var(--color-border);
        align-self: flex-start;
        border-bottom-left-radius: 4px;
    }

    .chat-bubble-mine {
        background: var(--color-secondary);
        color: var(--color-white);
        align-self: flex-end;
        border-bottom-right-radius: 4px;
    }

    .chat-bubble-name {
        font-size: 0.6875rem;
        font-weight: 700;
        color: var(--color-primary-dark);
        margin-bottom: 0.125rem;
        display: block;
    }

    .chat-bubble-mine .chat-bubble-name {
        color: var(--color-primary);
    }

    .chat-bubble-time {
        font-size: 0.625rem;
        opacity: 0.55;
        margin-top: 0.25rem;
        display: block;
        text-align: right;
    }

    .chat-input-area {
        padding: 0.875rem 1rem;
        border-top: 1px solid var(--color-border);
        display: flex;
        gap: 0.5rem;
        background: var(--color-surface);
        flex-shrink: 0;
    }

    .chat-input-area .form-control {
        border-radius: var(--radius-full);
        padding: 0.625rem 1rem;
        font-size: 0.875rem;
    }

    .chat-send-btn {
        border-radius: 50%;
        width: 40px;
        height: 40px;
        padding: 0;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .match-card-actions {
        display: flex;
        gap: 0.5rem;
        margin-top: 1rem;
    }

    .match-card-actions .btn { flex: 1; }

    .btn-chat {
        background: var(--color-secondary);
        color: var(--color-white);
        border: 1px solid rgba(255, 255, 255, 0.1);
    }

    .btn-chat:hover:not(:disabled) {
        background: var(--color-secondary-soft);
        transform: translateY(-1px);
    }

    @media (max-width: 480px) {
        .chat-panel {
            max-width: 100%;
            height: 100vh;
            max-height: 100vh;
            border-radius: 0;
        }
    }

    .header-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 0.75rem;
        align-items: center;
    }
    
    .filter-group {
        min-width: 180px;
        flex: 1;
    }

    optgroup {
        font-weight: 700;
        color: var(--color-primary);
        background: var(--color-bg);
        font-size: 0.9rem;
        padding: 0.5rem;
    }

    select option {
        padding: 0.5rem;
        color: var(--color-text);
    }

    /* Estilo para los grupos en el select de ubicación */
    #ubicacion-select optgroup {
        color: var(--color-secondary);
        border-bottom: 1px solid var(--color-border);
    }
</style>

<script>
let chatMatchId = null;
let chatPollingInterval = null;
let lastMessageId = 0;
const currentUserId = <?php echo isset($_SESSION['user_id']) ? $_SESSION['user_id'] : 'null'; ?>;

async function loadMatches(communityChanged = false) {
    try {
        const comunidad = document.getElementById('comunidad-filter').value;
        const ciudad = document.getElementById('ciudad-filter').value;
        
        let url = `/matches?comunidad=${comunidad}`;
        if (!communityChanged) url += `&ciudad=${ciudad}`;
        
        const response = await API.get(url);
        const matches = response.data.matches;
        const courts = response.data.courts;
        const communities = response.data.communities;
        const cities = response.data.cities;

        // Poblamos el filtro de comunidades si está vacío
        const filterSelect = document.getElementById('comunidad-filter');
        if (filterSelect.options.length === 1 && communities) {
            communities.forEach(c => {
                const option = document.createElement('option');
                option.value = c;
                option.textContent = c;
                if (c === comunidad) option.selected = true;
                filterSelect.appendChild(option);
            });
        }

        // Poblamos el filtro de ciudades
        const citySelect = document.getElementById('ciudad-filter');
        if (communityChanged || citySelect.options.length === 1) {
            const currentCity = communityChanged ? '' : citySelect.value;
            citySelect.innerHTML = '<option value="">Todas las ciudades</option>';
            if (cities) {
                cities.forEach(c => {
                    const option = document.createElement('option');
                    option.value = c;
                    option.textContent = c;
                    if (c === currentCity) option.selected = true;
                    citySelect.appendChild(option);
                });
            }
        }

        // Poblamos el select de pistas agrupado por comunidad y ciudad
        const select = document.getElementById('ubicacion-select');
        select.innerHTML = ''; // Siempre limpiamos para aplicar filtros
        
        let currentGroup = null;
        courts.forEach(c => {
            // Solo añadimos si coincide con los filtros (si están puestos)
            if (comunidad && c.comunidad !== comunidad) return;
            if (ciudad && c.ciudad !== ciudad) return;

            const groupLabel = `${c.comunidad} - ${c.ciudad}`;
            if (!currentGroup || currentGroup.label !== groupLabel) {
                currentGroup = document.createElement('optgroup');
                currentGroup.label = groupLabel;
                select.appendChild(currentGroup);
            }
            const option = document.createElement('option');
            option.value = c.id;
            option.textContent = c.nombre;
            currentGroup.appendChild(option);
        });

        // Si no hay pistas con ese filtro, mostramos aviso en el select
        if (select.children.length === 0) {
            const option = document.createElement('option');
            option.textContent = 'No hay pistas disponibles con estos filtros';
            option.disabled = true;
            select.appendChild(option);
        }

        const list = document.getElementById('matches-list');
        list.innerHTML = '';
        if(matches.length === 0) {
            list.innerHTML = `
                <div class="empty-state">
                    <span class="empty-state-icon"></span>
                    <div class="empty-state-title">Aún no hay partidos abiertos</div>
                    <p>Sé el primero en crear uno y encuentra un rival.</p>
                </div>`;
            return;
        }

        matches.forEach(m => {
            const date = new Date(m.fecha).toLocaleDateString();
            let imageHtml = '';
            if (m.ubicacion_imagen) {
                imageHtml = `<div class="match-image-container"><img src="${m.ubicacion_imagen}" alt="${m.ubicacion_nombre}"></div>`;
            }

            // Botón de acción principal
            let actionBtn = '';
            if (m.is_joined > 0) {
                actionBtn = `<button class="btn btn-secondary" disabled>✓ Inscrito</button>`;
            } else if (m.num_inscritos >= 2) {
                actionBtn = `<button class="btn btn-secondary" disabled>Completo</button>`;
            } else {
                actionBtn = `<button class="btn btn-primary" onclick="joinMatch(${m.id})" ${m.estado !== 'abierto' ? 'disabled' : ''}>Unirme</button>`;
            }

            // Botón de chat (solo si el usuario está inscrito)
            let chatBtn = '';
            if (m.is_joined > 0 && currentUserId) {
                chatBtn = `<button class="btn btn-chat" onclick="openChat(${m.id}, '${m.ubicacion_nombre.replace(/'/g, "\\'")}', '${date} · ${m.hora.substring(0,5)}')">Chat</button>`;
            }

            list.innerHTML += `
                <div class="card match-card">
                    ${imageHtml}
                    <div class="match-details">
                        <h4>${date} · ${m.hora.substring(0,5)}</h4>
                        <p><strong>Lugar</strong> <span>${m.ubicacion_nombre}</span></p>
                        <p><strong>Nivel</strong> <span>${m.nivel_min} – ${m.nivel_max}</span></p>
                        <p><strong>Creador</strong> <span><a href="/player/${m.creador_id}" class="text-link">${m.creador_name || m.creador_nombre}</a></span></p>
                        <p><strong>Inscritos</strong> <span>${m.num_inscritos}/2</span></p>
                        <p><strong>Estado</strong> <span class="status-badge status-${m.estado}">${m.estado}</span></p>
                        <div class="match-card-actions">
                            ${actionBtn}
                            ${chatBtn}
                        </div>
                    </div>
                </div>
            `;
        });
    } catch (error) {
        UI.showAlert('danger', error.message, 'matches-alert');
    }
}

async function joinMatch(id) {
    try {
        const response = await API.post('/matches/join', { partido_id: id });
        UI.showAlert('success', response.message, 'matches-alert');
        loadMatches();
    } catch (error) {
        UI.showAlert('danger', error.message, 'matches-alert');
    }
}

// ===== CHAT =====

function openChat(matchId, location, dateTime) {
    chatMatchId = matchId;
    lastMessageId = 0;
    document.getElementById('chat-title').textContent = location;
    document.getElementById('chat-subtitle').textContent = dateTime;
    document.getElementById('chatModal').style.display = 'flex';
    document.getElementById('chat-input').focus();

    loadChatMessages(false);

    // Start polling every 5 seconds
    chatPollingInterval = setInterval(() => loadChatMessages(true), 5000);
}

function closeChat() {
    document.getElementById('chatModal').style.display = 'none';
    chatMatchId = null;
    if (chatPollingInterval) {
        clearInterval(chatPollingInterval);
        chatPollingInterval = null;
    }
}

async function loadChatMessages(polling = false) {
    if (!chatMatchId) return;

    try {
        const url = `/matches/${chatMatchId}/chat${polling && lastMessageId > 0 ? `?since=${lastMessageId}` : ''}`;
        const response = await API.get(url);
        const messages = response.data;

        const container = document.getElementById('chat-messages');

        if (!polling || lastMessageId === 0) {
            // Full load
            if (messages.length === 0) {
                container.innerHTML = `
                    <div class="chat-empty">
                        <span class="chat-empty-icon"></span>
                        <p>Aún no hay mensajes. ¡Sé el primero en escribir!</p>
                    </div>`;
                return;
            }
            container.innerHTML = '';
            messages.forEach(msg => {
                container.innerHTML += renderChatBubble(msg);
                lastMessageId = Math.max(lastMessageId, msg.id);
            });
            scrollChatToBottom();
        } else if (messages.length > 0) {
            // Append new messages only
            const emptyState = container.querySelector('.chat-empty');
            if (emptyState) emptyState.remove();

            messages.forEach(msg => {
                container.innerHTML += renderChatBubble(msg);
                lastMessageId = Math.max(lastMessageId, msg.id);
            });
            scrollChatToBottom();
        }
    } catch (error) {
        console.error('Chat error:', error);
    }
}

function renderChatBubble(msg) {
    const isMine = parseInt(msg.usuario_id) === currentUserId;
    const time = new Date(msg.creado_en).toLocaleTimeString('es-ES', { hour: '2-digit', minute: '2-digit' });
    return `
        <div class="chat-bubble ${isMine ? 'chat-bubble-mine' : 'chat-bubble-other'}">
            <span class="chat-bubble-name">${msg.usuario_nombre}</span>
            ${msg.mensaje}
            <span class="chat-bubble-time">${time}</span>
        </div>
    `;
}

function scrollChatToBottom() {
    const container = document.getElementById('chat-messages');
    container.scrollTop = container.scrollHeight;
}

document.getElementById('chat-form').addEventListener('submit', async (e) => {
    e.preventDefault();
    const input = document.getElementById('chat-input');
    const mensaje = input.value.trim();
    if (!mensaje || !chatMatchId) return;

    input.value = '';

    try {
        await API.post(`/matches/${chatMatchId}/chat`, { mensaje: mensaje });
        loadChatMessages(false);
    } catch (error) {
        console.error('Send error:', error);
        input.value = mensaje;
    }
});

// Close chat on overlay click
document.getElementById('chatModal').addEventListener('click', (e) => {
    if (e.target.id === 'chatModal') closeChat();
});

document.getElementById('create-match-form').addEventListener('submit', async (e) => {
    e.preventDefault();
    const formData = new FormData(e.target);
    try {
        const response = await API.post('/matches', formData);
        if(response.success) {
            document.getElementById('createMatchModal').style.display = 'none';
            UI.showAlert('success', response.message, 'matches-alert');
            loadMatches();
        }
    } catch (error) {
        UI.showAlert('danger', error.message, 'modal-alert');
    }
});

document.addEventListener('DOMContentLoaded', loadMatches);
</script>

<?php include 'layout/footer.php'; ?>
