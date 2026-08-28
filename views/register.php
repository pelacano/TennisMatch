<?php include 'layout/header.php'; ?>

<div class="auth-wrapper">
    <div class="auth-card" style="max-width: 520px;">
        <div class="auth-header">
            <div class="auth-logo-mark">
                <span class="logo-circle"></span>
            </div>
            <h2>Crea tu cuenta</h2>
            <p>Únete a la comunidad y empieza a jugar hoy mismo</p>
        </div>

        <div id="register-alert"></div>

        <form id="register-form">
            <div class="form-group">
                <label for="nombre">Nombre completo</label>
                <input type="text" id="nombre" name="nombre" class="form-control" placeholder="Tu nombre" required>
            </div>
            <div class="form-group">
                <label for="email">Correo electrónico</label>
                <input type="email" id="email" name="email" class="form-control" placeholder="tucorreo@ejemplo.com" required>
            </div>
            <div class="form-group">
                <label for="password">Contraseña</label>
                <input type="password" id="password" name="password" class="form-control" placeholder="Mínimo 6 caracteres" required>
            </div>
            <div class="form-row">
                <div class="form-group flex-1">
                    <label for="ciudad">Ciudad</label>
                    <input type="text" id="ciudad" name="ciudad" class="form-control" placeholder="Madrid" required>
                </div>
                <div class="form-group flex-1">
                    <label for="nivel">Nivel <span class="form-hint">(1.0 - 10.0)</span></label>
                    <input type="number" id="nivel" name="nivel" class="form-control" step="0.1" min="1.0" max="10.0" value="1.0" required>
                </div>
            </div>
            <button type="submit" class="btn btn-primary w-100">Crear cuenta</button>
        </form>

        <div class="auth-footer">
            ¿Ya tienes cuenta? <a href="/login">Inicia sesión</a>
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
    .form-hint {
        color: var(--color-text-soft);
        font-weight: 400;
        font-size: 0.75rem;
        margin-left: 0.25rem;
    }
</style>

<script>
document.getElementById('register-form').addEventListener('submit', async (e) => {
    e.preventDefault();
    const formData = new FormData(e.target);

    try {
        const response = await API.post('/register', formData);
        if(response.success) {
            UI.showAlert('success', response.message, 'register-alert');
            setTimeout(() => {
                window.location.href = '/matches';
            }, 1000);
        }
    } catch (error) {
        UI.showAlert('danger', error.message, 'register-alert');
    }
});
</script>

<?php include 'layout/footer.php'; ?>
