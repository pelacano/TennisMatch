<?php include 'layout/header.php'; ?>

<div class="page-header">
    <div>
        <h1 class="premium-title">Subir resultados</h1>
        <p class="page-subtitle">Registra el marcador de tus partidos finalizados para actualizar tu nivel.</p>
    </div>
</div>

<div id="results-alert"></div>

<div id="pending-matches-list">
    <!-- Los partidos se cargarán aquí -->
</div>

<!-- Modal para subir resultado -->
<div id="result-modal" class="modal-overlay" style="display: none;">
    <div class="card modal-content">
        <h3 style="margin-bottom: 0.25rem;">Registrar marcador</h3>
        <p id="modal-match-info" class="text-muted small mb-4"></p>

        <form id="submit-result-form">
            <input type="hidden" name="partido_id" id="modal-partido-id">

            <div class="score-grid">
                <div class="score-header"></div>
                <div class="score-header">TÚ</div>
                <div class="score-header" id="modal-oponente-name">OPONENTE</div>

                <div class="score-label">Set 1</div>
                <input type="number" name="set1_local" class="form-control" min="0" max="7" required>
                <input type="number" name="set1_visitante" class="form-control" min="0" max="7" required>

                <div class="score-label">Set 2</div>
                <input type="number" name="set2_local" class="form-control" min="0" max="7" required>
                <input type="number" name="set2_visitante" class="form-control" min="0" max="7" required>

                <div class="score-label">Set 3 <span style="color: var(--color-text-soft); font-weight: 400;">(opc.)</span></div>
                <input type="number" name="set3_local" class="form-control" min="0" max="7">
                <input type="number" name="set3_visitante" class="form-control" min="0" max="7">
            </div>

            <div class="form-group mt-3">
                <label for="ganador_id">Ganador del partido</label>
                <select name="ganador_id" id="ganador_id" class="form-control" required>
                    <option value="">— Selecciona el ganador —</option>
                    <option value="<?php echo $_SESSION['user_id']; ?>">Yo mismo</option>
                    <option value="" id="modal-oponente-option">Oponente</option>
                </select>
            </div>

            <div class="form-actions">
                <button type="button" class="btn btn-outline-primary flex-1" onclick="closeModal()">Cancelar</button>
                <button type="submit" class="btn btn-primary flex-1">Guardar resultado</button>
            </div>
        </form>
    </div>
</div>

<style>
    .empty-results {
        text-align: center;
        padding: 4rem 2rem;
        background: var(--color-surface);
        border: 1px dashed var(--color-border-strong);
        border-radius: var(--radius-lg);
    }
    .empty-results-icon {
        font-size: 2.5rem;
        display: block;
        margin-bottom: 0.75rem;
        opacity: 0.6;
    }
    .empty-results h3 {
        color: var(--color-secondary);
        font-size: 1.25rem;
        margin-bottom: 0.5rem;
    }
    .empty-results p {
        color: var(--color-text-muted);
        margin-bottom: 1.5rem;
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', () => {
    loadPendingMatches();

    const form = document.getElementById('submit-result-form');
    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        const formData = new FormData(form);

        try {
            const response = await fetch('/api/results', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: formData
            });
            const result = await response.json();
            if (result.success) {
                UI.showAlert('success', 'Resultado guardado con éxito.', 'results-alert');
                closeModal();
                loadPendingMatches();
            } else {
                alert('Error: ' + result.message);
            }
        } catch (error) {
            alert('Error al conectar con el servidor.');
        }
    });
});

async function loadPendingMatches() {
    const list = document.getElementById('pending-matches-list');
    try {
        const response = await fetch('/api/matches/pending-results');
        const result = await response.json();

        if (result.success) {
            if (result.data.length === 0) {
                list.innerHTML = `
                    <div class="empty-results">
                        <span class="empty-results-icon"></span>
                        <h3>Estás al día</h3>
                        <p>No tienes partidos pendientes de registrar resultado.</p>
                        <a href="/matches" class="btn btn-primary">Organizar un partido</a>
                    </div>`;
                return;
            }

            list.innerHTML = result.data.map(match => `
                <div class="match-item">
                    <div class="match-info">
                        <h4>${match.ubicacion_nombre}</h4>
                        <p>${match.fecha} · ${match.hora}</p>
                        <p>Rival: <strong>${match.oponente_id ? `<a href="/player/${match.oponente_id}" class="text-link">${match.oponente_nombre}</a>` : 'Pendiente'}</strong></p>
                    </div>
                    <div>
                        <button class="btn btn-primary" style="min-width: 180px;" onclick='openModal(${JSON.stringify(match)})' ${!match.oponente_id ? 'disabled' : ''}>
                            ${match.oponente_id ? 'Subir resultado' : 'Esperando rival'}
                        </button>
                    </div>
                </div>
            `).join('');
        }
    } catch (error) {
        list.innerHTML = '<p class="text-center p-5 text-muted">Error al cargar los partidos.</p>';
    }
}

function openModal(match) {
    document.getElementById('modal-partido-id').value = match.id;
    document.getElementById('modal-match-info').textContent = `${match.ubicacion_nombre} · ${match.fecha}`;
    document.getElementById('modal-oponente-name').textContent = (match.oponente_nombre || 'Oponente').toUpperCase();
    document.getElementById('modal-oponente-option').value = match.oponente_id;
    document.getElementById('modal-oponente-option').textContent = match.oponente_nombre;

    document.getElementById('result-modal').style.display = 'flex';
}

function closeModal() {
    document.getElementById('result-modal').style.display = 'none';
    document.getElementById('submit-result-form').reset();
}
</script>

<?php include 'layout/footer.php'; ?>
