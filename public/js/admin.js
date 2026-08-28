document.addEventListener('DOMContentLoaded', () => {
    loadUsers();
    
    document.getElementById('create-tournament-form').addEventListener('submit', async (e) => {
        e.preventDefault();
        const data = {
            nombre: document.getElementById('t-nombre').value,
            nivel_min: document.getElementById('t-nivel-min').value,
            nivel_max: document.getElementById('t-nivel-max').value,
            pista_id: document.getElementById('t-pista').value,
            fecha_inicio: document.getElementById('t-fecha').value
        };

        try {
            const res = await API.post('/admin/tournaments', data);
            if (res.success) {
                showAlert('Torneo creado correctamente', 'success');
                e.target.reset();
                loadTournaments();
            } else {
                showAlert(res.message || 'Error al crear torneo', 'danger');
            }
        } catch (error) {
            showAlert('Error de conexión', 'danger');
        }
    });
});

function showTab(tabName) {
    // Esconder todas
    document.querySelectorAll('.admin-section').forEach(el => el.style.display = 'none');
    document.querySelectorAll('.admin-tabs button').forEach(el => {
        el.classList.remove('btn-primary');
        el.classList.add('btn-outline');
    });
    
    // Mostrar la seleccionada
    document.getElementById(`section-${tabName}`).style.display = 'block';
    document.getElementById(`tab-${tabName}`).classList.remove('btn-outline');
    document.getElementById(`tab-${tabName}`).classList.add('btn-primary');

    // Cargar datos
    if (tabName === 'users') loadUsers();
    if (tabName === 'tournaments') loadTournaments();
    if (tabName === 'matches') loadMatches();
}

async function loadUsers() {
    try {
        const res = await API.get('/admin/users');
        if (res.success) {
            const tbody = document.getElementById('users-table-body');
            tbody.innerHTML = '';
            res.data.forEach(user => {
                const tr = document.createElement('tr');
                tr.style.borderBottom = '1px solid var(--gray-800)';
                tr.innerHTML = `
                    <td style="padding: 10px 0;">${user.id}</td>
                    <td>${user.nombre}</td>
                    <td>${user.email}</td>
                    <td><span class="badge ${user.rol === 'admin' ? 'badge-primary' : 'badge-secondary'}">${user.rol}</span></td>
                `;
                tbody.appendChild(tr);
            });
        }
    } catch (e) {
        console.error(e);
    }
}

async function loadTournaments() {
    try {
        const res = await API.get('/admin/tournaments');
        if (res.success) {
            const tbody = document.getElementById('tournaments-table-body');
            tbody.innerHTML = '';
            res.data.forEach(t => {
                const tr = document.createElement('tr');
                tr.style.borderBottom = '1px solid var(--gray-800)';
                tr.innerHTML = `
                    <td style="padding: 10px 0;">${t.id}</td>
                    <td>${t.nombre}</td>
                    <td>${t.pista_nombre || t.pista_id}</td>
                    <td>${t.fecha_inicio}</td>
                    <td><span class="badge badge-primary">${t.estado}</span></td>
                `;
                tbody.appendChild(tr);
            });
        }
    } catch (e) {
        console.error(e);
    }
}

async function loadMatches() {
    try {
        const res = await API.get('/admin/matches');
        if (res.success) {
            const tbody = document.getElementById('matches-table-body');
            tbody.innerHTML = '';
            res.data.forEach(m => {
                const tr = document.createElement('tr');
                tr.style.borderBottom = '1px solid var(--gray-800)';
                tr.innerHTML = `
                    <td style="padding: 10px 0;">${m.id}</td>
                    <td>${m.creador_nombre}</td>
                    <td>${m.fecha} ${m.hora}</td>
                    <td><span class="badge ${m.estado === 'abierto' ? 'badge-primary' : 'badge-secondary'}">${m.estado}</span></td>
                `;
                tbody.appendChild(tr);
            });
        }
    } catch (e) {
        console.error(e);
    }
}

// Simple alert logic if it doesn't exist globally
function showAlert(message, type) {
    const container = document.getElementById('global-alert-container');
    if (!container) return alert(message);
    
    const alertEl = document.createElement('div');
    alertEl.className = `alert alert-${type}`;
    alertEl.textContent = message;
    
    container.appendChild(alertEl);
    
    setTimeout(() => {
        alertEl.remove();
    }, 3000);
}
