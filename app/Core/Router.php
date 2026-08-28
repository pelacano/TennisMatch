<?php
namespace App\Core;

class Router {
    private $routes = [
        'GET' => [],
        'POST' => []
    ];

    public function get($uri, $controllerAction) {
        $this->routes['GET'][$uri] = $controllerAction;
    }

    public function post($uri, $controllerAction) {
        $this->routes['POST'][$uri] = $controllerAction;
    }

    public function dispatch($uri, $method) {
        // Limpiar URI y parámetros GET
        $uri = strtok($uri, '?');
        $uri = rtrim($uri, '/');
        if ($uri === '') {
            $uri = '/';
        }

        // Encontrar la ruta en nuestro mapa
        foreach ($this->routes[$method] as $route => $controllerAction) {
            // Reemplazar parámetros de la ruta (ej. /matches/{id} -> /matches/(\d+))
            $pattern = preg_replace('/\{([a-zA-Z0-9_]+)\}/', '([a-zA-Z0-9_-]+)', $route);
            $pattern = '@^' . $pattern . '$@D';

            if (preg_match($pattern, $uri, $matches)) {
                array_shift($matches); // Remover la coincidencia completa
                
                list($controllerClass, $methodName) = explode('@', $controllerAction);
                $controllerClass = '\\App\\Controllers\\' . $controllerClass;

                // Instanciar controlador y llamar al método
                if (class_exists($controllerClass)) {
                    $controllerInstance = new $controllerClass();
                    if (method_exists($controllerInstance, $methodName)) {
                        call_user_func_array([$controllerInstance, $methodName], $matches);
                        return;
                    }
                }
            }
        }

        // Si no encuentra ruta, devolver error 404
        if (strpos($uri, '/api/') === 0) {
            header('Content-Type: application/json; charset=utf-8');
            http_response_code(404);
            echo json_encode(['success' => false, 'message' => 'Endpoint no encontrado']);
        } else {
            http_response_code(404);
            echo "404 - Página no encontrada";
        }
    }
}
