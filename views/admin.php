<?php require_once 'layout/header.php'; ?>

<main class="page-content">
    <div class="page-header">
        <h1>Panel de Administración</h1>
        <p>Bienvenido al panel de control para administradores.</p>
    </div>
    
    <div class="admin-tabs" style="display: flex; gap: 1rem; margin-bottom: 2rem; border-bottom: 1px solid var(--gray-700); padding-bottom: 1rem;">
        <button class="btn btn-primary active" id="tab-users" onclick="showTab('users')">Usuarios</button>
        <button class="btn btn-outline" id="tab-tournaments" onclick="showTab('tournaments')">Torneos</button>
        <button class="btn btn-outline" id="tab-matches" onclick="showTab('matches')">Partidos</button>
    </div>

    <!-- Pestaña Usuarios -->
    <div id="section-users" class="admin-section">
        <div class="card p-4">
            <h2>Gestión de Usuarios</h2>
            <div class="table-responsive mt-3">
                <table class="table" style="width: 100%; border-collapse: collapse;">
                    <thead>
                        <tr style="border-bottom: 1px solid var(--gray-700); text-align: left;">
                            <th>ID</th>
                            <th>Nombre</th>
                            <th>Email</th>
                            <th>Rol</th>
                        </tr>
                    </thead>
                    <tbody id="users-table-body">
                        <!-- Llenado por JS -->
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Pestaña Torneos -->
    <div id="section-tournaments" class="admin-section" style="display: none;">
        <div class="card p-4 mb-4">
            <h2>Crear Nuevo Torneo</h2>
            <form id="create-tournament-form" class="mt-3">
                <div class="form-group mb-3">
                    <label>Nombre del Torneo</label>
                    <input type="text" id="t-nombre" class="form-control" required>
                </div>
                <div class="form-row" style="display: flex; gap: 1rem; margin-bottom: 1rem;">
                    <div class="form-group" style="flex: 1;">
                        <label>Nivel Mínimo</label>
                        <input type="number" id="t-nivel-min" class="form-control" step="0.5" min="1.0" max="10.0" required>
                    </div>
                    <div class="form-group" style="flex: 1;">
                        <label>Nivel Máximo</label>
                        <input type="number" id="t-nivel-max" class="form-control" step="0.5" min="1.0" max="10.0" required>
                    </div>
                </div>
                <div class="form-row" style="display: flex; gap: 1rem; margin-bottom: 1rem;">
                    <div class="form-group" style="flex: 1;">
                        <label>ID de la Pista (1-8)</label>
                        <input type="number" id="t-pista" class="form-control" min="1" max="8" required>
                    </div>
                    <div class="form-group" style="flex: 1;">
                        <label>Fecha de Inicio</label>
                        <input type="date" id="t-fecha" class="form-control" required>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary">Crear Torneo</button>
            </form>
        </div>
        
        <div class="card p-4">
            <h2>Torneos Actuales</h2>
            <div class="table-responsive mt-3">
                <table class="table" style="width: 100%; border-collapse: collapse;">
                    <thead>
                        <tr style="border-bottom: 1px solid var(--gray-700); text-align: left;">
                            <th>ID</th>
                            <th>Nombre</th>
                            <th>Pista</th>
                            <th>Fecha</th>
                            <th>Estado</th>
                        </tr>
                    </thead>
                    <tbody id="tournaments-table-body">
                        <!-- Llenado por JS -->
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Pestaña Partidos -->
    <div id="section-matches" class="admin-section" style="display: none;">
        <div class="card p-4">
            <h2>Moderación de Partidos</h2>
            <div class="table-responsive mt-3">
                <table class="table" style="width: 100%; border-collapse: collapse;">
                    <thead>
                        <tr style="border-bottom: 1px solid var(--gray-700); text-align: left;">
                            <th>ID</th>
                            <th>Creador</th>
                            <th>Fecha y Hora</th>
                            <th>Estado</th>
                        </tr>
                    </thead>
                    <tbody id="matches-table-body">
                        <!-- Llenado por JS -->
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</main>

<script src="/js/admin.js"></script>
<?php require_once 'layout/footer.php'; ?>
