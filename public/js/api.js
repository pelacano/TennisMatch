const API = {
    // Variable global inyectada en las vistas para el CSRF
    csrfToken: document.querySelector('meta[name="csrf-token"]')?.getAttribute('content'),

    init() {
        console.log("API Helper inicializado. Token CSRF:", this.csrfToken ? "Presente" : "Ausente");
    },
    async request(endpoint, method = 'GET', data = null) {
        const options = {
            method,
            headers: {
                'Accept': 'application/json'
            }
        };

        if (data && (method === 'POST' || method === 'PUT')) {
            // Si data es un FormData (subida de archivos o formularios nativos)
            if (data instanceof FormData) {
                // Añadir token CSRF al FormData si no está
                if (!data.has('csrf_token') && this.csrfToken) {
                    data.append('csrf_token', this.csrfToken);
                }
                options.body = data;
            } else {
                // Si es un objeto JSON plano (convertir a form urlencoded para PHP $_POST fácil)
                options.headers['Content-Type'] = 'application/x-www-form-urlencoded';
                data.csrf_token = this.csrfToken;
                options.body = new URLSearchParams(data).toString();
            }
        }

        try {
            const response = await fetch('/api' + endpoint, options);
            const result = await response.json();
            
            if (!response.ok) {
                throw new Error(result.message || 'Error en la petición');
            }
            
            return result;
        } catch (error) {
            console.error('API Error:', error);
            throw error;
        }
    },

    get(endpoint) {
        return this.request(endpoint, 'GET');
    },

    post(endpoint, data) {
        return this.request(endpoint, 'POST', data);
    }
};

// Utilidades de UI
const UI = {
    showAlert(type, message, elementId = 'alert-container') {
        const container = document.getElementById(elementId);
        if (!container) return;

        container.className = `alert alert-${type}`;
        container.innerHTML = message;
        container.style.display = 'block';

        setTimeout(() => {
            container.style.display = 'none';
        }, 5000);
    }
};

// Lógica de cierre de sesión global y menú móvil
document.addEventListener('DOMContentLoaded', () => {
    // Menú móvil
    const menuToggle = document.getElementById('menu-toggle');
    const navbarNav = document.getElementById('navbar-nav');
    
    if (menuToggle && navbarNav) {
        menuToggle.addEventListener('click', () => {
            navbarNav.classList.toggle('active');
            menuToggle.classList.toggle('active');
        });
    }

    const logoutBtn = document.getElementById('logout-btn');
    if (logoutBtn) {
        logoutBtn.addEventListener('click', async (e) => {
            e.preventDefault();
            try {
                await API.post('/logout', {});
                window.location.href = '/login';
            } catch (error) {
                alert('Error al cerrar sesión');
            }
        });
    }
});

// Inicializar y exponer globalmente
API.init();
window.API = API;
window.UI = UI;
