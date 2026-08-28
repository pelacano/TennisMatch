<?php include 'layout/header.php'; ?>

<div class="page-header">
    <div>
        <h1 class="premium-title">Mi cuenta</h1>
        <p class="page-subtitle">Gestiona tu perfil, estadísticas y resultados.</p>
    </div>
</div>

<div class="profile-layout">
    <!-- Sidebar -->
    <div class="profile-sidebar">
        <div class="card text-center">
            <div class="profile-image-wrapper">
                <img id="profile-img" src="/images/default-avatar.png" alt="Foto de perfil">
                <button type="button" class="btn-camera-toggle" onclick="document.getElementById('foto_perfil').click()" aria-label="Cambiar foto">+</button>
            </div>

            <form id="photo-form">
                <input type="file" name="foto_perfil" id="foto_perfil" accept="image/jpeg, image/png, image/webp" style="display: none;">
                <button type="submit" class="btn btn-primary w-100" id="upload-btn" style="display: none;">Guardar nueva foto</button>
            </form>

            <h3 id="display-name">Cargando...</h3>
            <p id="display-email">...</p>

            <div class="profile-nav">
                <button class="nav-item active" data-tab="info">Información básica</button>
                <button class="nav-item" data-tab="stats">Estadísticas</button>
                <button class="nav-item" data-tab="history">Mis resultados</button>
                <button class="nav-item" data-tab="security">Seguridad</button>
                <button class="nav-item" data-tab="support">Contacto y Soporte</button>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="profile-main">
        <div id="profile-alert"></div>

        <!-- Tab: Info -->
        <div id="tab-info" class="tab-content active">
            <div class="card">
                <h2>Información del perfil</h2>
                <p class="text-muted small mb-4">Actualiza tus datos personales y tu ubicación.</p>
                <form id="profile-form">
                    <div class="form-group">
                        <label>Nivel general</label>
                        <div class="level-display">
                            <input type="text" id="nivel" class="form-control" readonly>
                            <span class="help-text">Calculado automáticamente en base a tus partidos jugados.</span>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="nombre">Nombre completo</label>
                        <input type="text" id="nombre" name="nombre" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Correo electrónico <span style="color: var(--color-text-soft); font-weight: 400; font-size: 0.75rem;">(no editable)</span></label>
                        <input type="email" id="email" class="form-control" readonly>
                    </div>
                    <div class="form-group">
                        <label for="ciudad">Ciudad / localidad</label>
                        <input type="text" id="ciudad" name="ciudad" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-primary">Guardar cambios</button>
                </form>
            </div>
        </div>

        <!-- Tab: Stats -->
        <div id="tab-stats" class="tab-content">
            <div class="card">
                <h2>Mis estadísticas de juego</h2>
                <p class="text-muted small mb-4">Define tu nivel en cada golpe para que otros conozcan tu estilo de juego.</p>

                <form id="stats-form">
                    <?php
                    $strokes = [
                        'forehand' => 'Forehand (drive)',
                        'backhand' => 'Backhand (revés)',
                        'dropshot' => 'Dropshot (dejada)',
                        'volley' => 'Volley (volea)',
                        'smash' => 'Smash (remate)'
                    ];
                    foreach ($strokes as $id => $label): ?>
                        <div class="stat-group">
                            <label for="<?php echo $id; ?>"><?php echo $label; ?></label>
                            <div class="range-wrapper">
                                <input type="range" id="<?php echo $id; ?>" name="<?php echo $id; ?>" min="0" max="100" value="50">
                                <span class="stat-badge" id="val-<?php echo $id; ?>">50</span>
                            </div>
                        </div>
                    <?php endforeach; ?>

                    <button type="submit" class="btn btn-primary mt-3">Actualizar estadísticas</button>
                </form>
            </div>
        </div>

        <!-- Tab: History -->
        <div id="tab-history" class="tab-content">
            <div class="card">
                <h2>Historial de partidos</h2>
                <p class="text-muted small mb-4">Aquí puedes ver tus victorias y derrotas registradas.</p>

                <div id="history-list">
                    <p class="text-center p-4 text-muted">Cargando historial...</p>
                </div>
            </div>
        </div>

        <!-- Tab: Security -->
        <div id="tab-security" class="tab-content">
            <div class="card">
                <h2>Seguridad de la cuenta</h2>
                <p class="text-muted small mb-4">Cambia tu contraseña para mantener tu cuenta segura.</p>
 
                <form id="password-form">
                    <div class="form-group">
                        <label for="old_password">Contraseña actual</label>
                        <input type="password" id="old_password" name="old_password" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="new_password">Nueva contraseña</label>
                        <input type="password" id="new_password" name="new_password" class="form-control" required minlength="6">
                        <small class="text-muted" style="font-size: 0.8125rem;">Mínimo 6 caracteres.</small>
                    </div>
                    <div class="form-group">
                        <label for="confirm_password">Confirmar nueva contraseña</label>
                        <input type="password" id="confirm_password" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-primary">Actualizar contraseña</button>
                </form>
            </div>
        </div>

        <!-- Tab: Support -->
        <div id="tab-support" class="tab-content">
            <div class="card">
                <h2>Contacto y Soporte</h2>
                <p class="text-muted small mb-4">¿Tienes alguna incidencia? Estamos aquí para ayudarte.</p>
                
                <div class="contact-info-box">
                    <div class="contact-item">
                        <span class="contact-icon"></span>
                        <div>
                            <strong>Atención al Cliente</strong>
                            <p class="premium-number">635 788 410</p>
                        </div>
                    </div>
                </div>

                <div class="ai-support-section">
                    <h3>Chat con Asistente IA</h3>
                    <p class="text-muted small mb-3">Resuelve tus dudas e incidencias al instante con nuestra IA.</p>
                    
                    <div class="ai-chat-container">
                        <div id="ai-chat-messages" class="ai-chat-messages">
                            <div class="ai-message bot">
                                <div class="message-content">
                                    ¡Hola! Soy tu asistente inteligente de TennisMatch. ¿En qué puedo ayudarte hoy?
                                </div>
                            </div>
                        </div>
                        <form id="ai-chat-form" class="ai-chat-input">
                            <input type="text" id="ai-chat-input" class="form-control" placeholder="Escribe tu duda o incidencia..." required>
                            <button type="submit" class="btn btn-primary">Enviar</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .contact-info-box {
        background: var(--color-bg);
        border-radius: var(--radius-lg);
        padding: 1.25rem;
        margin-bottom: 2rem;
        border: 1px solid var(--color-border);
    }
    .contact-item {
        display: flex;
        align-items: center;
        gap: 1rem;
    }
    .contact-icon {
        font-size: 1.5rem;
        background: var(--color-secondary-soft);
        padding: 0.75rem;
        border-radius: var(--radius-md);
    }
    .premium-number {
        font-size: 1.25rem;
        font-weight: 700;
        color: var(--color-secondary);
        letter-spacing: 1px;
    }
    .ai-support-section h3 {
        font-size: 1.125rem;
        margin-bottom: 0.5rem;
    }
    .ai-chat-container {
        border: 1px solid var(--color-border);
        border-radius: var(--radius-lg);
        overflow: hidden;
        background: var(--color-surface);
    }
    .ai-chat-messages {
        height: 300px;
        overflow-y: auto;
        padding: 1rem;
        display: flex;
        flex-direction: column;
        gap: 0.75rem;
        background: rgba(0,0,0,0.02);
    }
    .ai-message {
        max-width: 85%;
        display: flex;
    }
    .ai-message.bot { align-self: flex-start; }
    .ai-message.user { align-self: flex-end; }
    
    .ai-message .message-content {
        padding: 0.625rem 0.875rem;
        border-radius: var(--radius-lg);
        font-size: 0.875rem;
        line-height: 1.5;
    }
    .ai-message.bot .message-content {
        background: var(--color-bg);
        border: 1px solid var(--color-border);
        border-bottom-left-radius: 2px;
    }
    .ai-message.user .message-content {
        background: var(--color-secondary);
        color: white;
        border-bottom-right-radius: 2px;
    }
    .ai-chat-input {
        padding: 0.75rem;
        display: flex;
        gap: 0.5rem;
        border-top: 1px solid var(--color-border);
    }
    .typing-indicator {
        font-style: italic;
        font-size: 0.75rem;
        color: var(--color-text-soft);
        margin-top: 0.25rem;
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', async () => {
    const profileForm = document.getElementById('profile-form');
    const photoForm = document.getElementById('photo-form');
    const statsForm = document.getElementById('stats-form');
    const passwordForm = document.getElementById('password-form');
    const sliders = statsForm.querySelectorAll('input[type="range"]');

    // Manejo de pestañas
    document.querySelectorAll('.nav-item').forEach(btn => {
        btn.addEventListener('click', () => {
            const tabId = btn.getAttribute('data-tab');
            document.querySelectorAll('.nav-item').forEach(b => b.classList.remove('active'));
            document.querySelectorAll('.tab-content').forEach(t => t.classList.remove('active'));
            btn.classList.add('active');
            document.getElementById(`tab-${tabId}`).classList.add('active');
        });
    });

    // Cargar datos del perfil y estadísticas
    async function loadData() {
        try {
            const response = await fetch('/api/profile');
            const result = await response.json();
            if (result.success) {
                const user = result.data;

                document.getElementById('display-name').textContent = user.nombre;
                document.getElementById('display-email').textContent = user.email;
                document.getElementById('nombre').value = user.nombre;
                document.getElementById('email').value = user.email;
                document.getElementById('ciudad').value = user.ciudad;
                document.getElementById('nivel').value = user.nivel;
                if (user.foto_perfil) document.getElementById('profile-img').src = user.foto_perfil;

                const stats = ['forehand', 'backhand', 'dropshot', 'volley', 'smash'];
                stats.forEach(key => {
                    const val = user[`stat_${key}`] || 50;
                    document.getElementById(key).value = val;
                    document.getElementById(`val-${key}`).textContent = val;
                });
            }
        } catch (error) {
            UI.showAlert('danger', 'Error al conectar con el servidor.', 'profile-alert');
        }
    }

    sliders.forEach(slider => {
        slider.addEventListener('input', (e) => {
            document.getElementById(`val-${e.target.id}`).textContent = e.target.value;
        });
    });

    profileForm.addEventListener('submit', async (e) => {
        e.preventDefault();
        const formData = new FormData(profileForm);
        try {
            const result = await API.post('/profile', formData);
            if (result.success) {
                UI.showAlert('success', 'Perfil actualizado correctamente.', 'profile-alert');
                document.getElementById('display-name').textContent = formData.get('nombre');
            }
        } catch (error) {
            UI.showAlert('danger', error.message || 'Error al guardar.', 'profile-alert');
        }
    });

    statsForm.addEventListener('submit', async (e) => {
        e.preventDefault();
        const formData = new FormData(statsForm);
        try {
            const result = await API.post('/stats', formData);
            if (result.success) {
                UI.showAlert('success', 'Estadísticas guardadas con éxito.', 'profile-alert');
            }
        } catch (error) {
            UI.showAlert('danger', error.message || 'Error de conexión.', 'profile-alert');
        }
    });

    document.getElementById('foto_perfil').addEventListener('change', (e) => {
        if (e.target.files.length > 0) {
            document.getElementById('upload-btn').style.display = 'block';
            const reader = new FileReader();
            reader.onload = (e) => document.getElementById('profile-img').src = e.target.result;
            reader.readAsDataURL(e.target.files[0]);
        }
    });

    photoForm.addEventListener('submit', async (e) => {
        e.preventDefault();
        const formData = new FormData(photoForm);
        try {
            const result = await API.post('/profile/photo', formData);
            if (result.success) {
                UI.showAlert('success', 'Foto actualizada.', 'profile-alert');
                document.getElementById('upload-btn').style.display = 'none';
            }
        } catch (error) {
            UI.showAlert('danger', error.message || 'Error al subir foto.', 'profile-alert');
        }
    });

    passwordForm.addEventListener('submit', async (e) => {
        e.preventDefault();
        const oldPass = document.getElementById('old_password').value;
        const newPass = document.getElementById('new_password').value;
        const confirmPass = document.getElementById('confirm_password').value;

        if (newPass !== confirmPass) {
            UI.showAlert('danger', 'Las contraseñas nuevas no coinciden.', 'profile-alert');
            return;
        }

        const formData = new FormData(passwordForm);
        try {
            const result = await API.post('/profile/password', formData);
            if (result.success) {
                UI.showAlert('success', 'Contraseña actualizada con éxito.', 'profile-alert');
                passwordForm.reset();
            }
        } catch (error) {
            UI.showAlert('danger', error.message || 'Error al cambiar la contraseña.', 'profile-alert');
        }
    });

    async function loadHistory() {
        const historyList = document.getElementById('history-list');
        try {
            const response = await fetch('/api/results/history');
            const result = await response.json();
            if (result.success) {
                if (result.data.length === 0) {
                    historyList.innerHTML = '<p class="text-center p-4 text-muted">Aún no tienes resultados registrados.</p>';
                    return;
                }

                historyList.innerHTML = result.data.map(r => {
                    const isWinner = r.ganador_id == <?php echo $_SESSION['user_id']; ?>;
                    const date = new Date(r.fecha).toLocaleDateString();
                    const score = `${r.set1_local}-${r.set1_visitante}, ${r.set2_local}-${r.set2_visitante}${r.set3_local ? ', ' + r.set3_local + '-' + r.set3_visitante : ''}`;

                    return `
                        <div class="history-item ${isWinner ? 'win' : 'loss'}">
                            <div class="history-main">
                                <div class="history-status">${isWinner ? 'VICTORIA' : 'DERROTA'}</div>
                                <div class="history-info">
                                    <strong>${r.ubicacion_nombre}</strong><br>
                                    <span class="small text-muted">${date} · vs ${r.oponente_nombre || 'Oponente'}</span>
                                </div>
                            </div>
                            <div class="history-score">${score}</div>
                        </div>
                    `;
                }).join('');
            }
        } catch (error) {
            historyList.innerHTML = '<p class="text-center p-4 text-danger">Error al cargar el historial.</p>';
        }
    }

    loadData();
    loadHistory();

    // AI Chat Support
    const chatForm = document.getElementById('ai-chat-form');
    const chatInput = document.getElementById('ai-chat-input');
    const chatMessages = document.getElementById('ai-chat-messages');

    chatForm.addEventListener('submit', async (e) => {
        e.preventDefault();
        const msg = chatInput.value.trim();
        if (!msg) return;

        // User message
        appendChatMessage('user', msg);
        chatInput.value = '';

        // Bot typing
        const botMsgId = 'bot-' + Date.now();
        appendChatMessage('bot', '...', botMsgId);
        
        try {
            const response = await fetch('/api/support/chat', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ message: msg })
            });
            const result = await response.json();
            
            // Simulate typing delay
            setTimeout(() => {
                const botMsgEl = document.getElementById(botMsgId);
                botMsgEl.querySelector('.message-content').textContent = result.reply;
                chatMessages.scrollTop = chatMessages.scrollHeight;
            }, 600);

        } catch (error) {
            document.getElementById(botMsgId).querySelector('.message-content').textContent = "Lo siento, tengo problemas para conectarme ahora mismo.";
        }
    });

    function appendChatMessage(role, text, id = null) {
        const div = document.createElement('div');
        div.className = `ai-message ${role}`;
        if (id) div.id = id;
        div.innerHTML = `<div class="message-content">${text}</div>`;
        chatMessages.appendChild(div);
        chatMessages.scrollTop = chatMessages.scrollHeight;
    }
});
</script>

<?php include 'layout/footer.php'; ?>
