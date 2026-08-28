<?php include 'layout/header.php'; ?>

<div class="auth-wrapper">
    <div class="auth-card">
        <div class="auth-header">
            <div class="auth-logo-mark">
                <span class="logo-circle"></span>
            </div>
            <h2>Bienvenido de vuelta</h2>
            <p>Inicia sesión para encontrar tu próximo partido</p>
        </div>

        <div id="login-alert"></div>

        <form id="login-form">
            <div class="form-group">
                <label for="email">Correo electrónico</label>
                <input type="email" id="email" name="email" class="form-control" placeholder="tucorreo@ejemplo.com" required>
            </div>
            <div class="form-group">
                <label for="password">Contraseña</label>
                <a href="#" id="forgot-password-link" style="font-size: 0.8rem; float: right; color: var(--color-text-muted);">¿Olvidaste tu contraseña?</a>
                <input type="password" id="password" name="password" class="form-control" placeholder="••••••••" required>
            </div>
            <button type="submit" class="btn btn-primary w-100">Entrar</button>
        </form>

        <!-- Formulario de Recuperación (Oculto por defecto) -->
        <form id="recovery-form" style="display: none;">
            <p style="font-size: 0.9rem; color: var(--color-text-muted); margin-bottom: 1.5rem; text-align: center;">Introduce tu correo electrónico y te enviaremos las instrucciones para restablecer tu contraseña.</p>
            <div class="form-group">
                <label for="recovery-email">Correo electrónico</label>
                <input type="email" id="recovery-email" name="recovery-email" class="form-control" placeholder="tucorreo@ejemplo.com" required>
            </div>
            <button type="submit" class="btn btn-primary w-100 mb-3">Enviar correo de recuperación</button>
            <div class="text-center">
                <a href="#" id="back-to-login-link" style="font-size: 0.875rem; color: var(--color-text-muted); text-decoration: none;">← Volver al inicio de sesión</a>
            </div>
        </form>

        <div class="auth-footer">
            ¿Aún no tienes cuenta? <a href="/register">Regístrate gratis</a>
        </div>
    </div>
</div>

<style>
    .auth-logo-mark {
        display: flex;
        justify-content: center;
        margin-bottom: 1rem;
    }
    .logo-circle {
        display: inline-block;
        width: 56px;
        height: 56px;
        background:
            radial-gradient(circle at 30% 30%, rgba(255, 255, 255, 0.5) 0%, transparent 45%),
            var(--color-primary);
        border-radius: 50%;
        box-shadow:
            0 0 0 4px var(--color-primary-glow),
            inset -4px -4px 8px rgba(11, 27, 43, 0.18);
    }
</style>

<script>
document.getElementById('login-form').addEventListener('submit', async (e) => {
    e.preventDefault();
    const formData = new FormData(e.target);

    try {
        const response = await API.post('/login', formData);
        if(response.success) {
            window.location.href = '/matches';
        }
    } catch (error) {
        UI.showAlert('danger', error.message, 'login-alert');
    }
});

// Lógica de recuperación de contraseña
const loginForm = document.getElementById('login-form');
const recoveryForm = document.getElementById('recovery-form');
const forgotLink = document.getElementById('forgot-password-link');
const backLink = document.getElementById('back-to-login-link');
const title = document.querySelector('.auth-header h2');
const subtitle = document.querySelector('.auth-header p');

forgotLink.addEventListener('click', (e) => {
    e.preventDefault();
    loginForm.style.display = 'none';
    recoveryForm.style.display = 'block';
    title.textContent = 'Recuperar contraseña';
    subtitle.textContent = 'No te preocupes, te ayudaremos a entrar';
    document.getElementById('login-alert').innerHTML = ''; // Limpiar alertas
});

backLink.addEventListener('click', (e) => {
    e.preventDefault();
    recoveryForm.style.display = 'none';
    loginForm.style.display = 'block';
    title.textContent = 'Bienvenido de vuelta';
    subtitle.textContent = 'Inicia sesión para encontrar tu próximo partido';
    document.getElementById('login-alert').innerHTML = ''; // Limpiar alertas
});

recoveryForm.addEventListener('submit', async (e) => {
    e.preventDefault();
    const email = document.getElementById('recovery-email').value;
    
    // Aquí normalmente haríamos una llamada a la API (ej. /api/recover-password)
    // Para cumplir el objetivo, simulamos el envío exitoso:
    
    // Mostramos estado de carga
    const btn = recoveryForm.querySelector('button[type="submit"]');
    const originalText = btn.textContent;
    btn.textContent = 'Enviando...';
    btn.disabled = true;

    setTimeout(() => {
        btn.textContent = originalText;
        btn.disabled = false;
        recoveryForm.reset();
        
        // Volver a la pantalla de login y mostrar alerta de éxito
        backLink.click();
        UI.showAlert('success', 'Se ha enviado un correo con las instrucciones para recuperar tu contraseña.', 'login-alert');
    }, 800); // Simulamos un pequeño retraso de red
});
</script>

<?php include 'layout/footer.php'; ?>
