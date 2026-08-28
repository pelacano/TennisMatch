<?php
require_once '../config/config.php';

// Autocarga de clases (PSR-4 simplificado)
spl_autoload_register(function ($class) {
    $prefix = 'App\\';
    $base_dir = APP_ROOT . '/';

    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) {
        return;
    }

    $relative_class = substr($class, $len);
    $file = $base_dir . str_replace('\\', '/', $relative_class) . '.php';

    if (file_exists($file)) {
        require $file;
    }
});

// Inicializar el Router
$router = new \App\Core\Router();

// Rutas de Vistas
$router->get('/', 'ViewController@home');
$router->get('/login', 'ViewController@login');
$router->get('/register', 'ViewController@register');
$router->get('/matches', 'ViewController@matches');
$router->get('/profile', 'ViewController@profile');
$router->get('/results', 'ViewController@results');
$router->get('/tournaments', 'ViewController@tournaments');
$router->get('/tournaments/{id}', 'ViewController@tournamentDetail');
$router->get('/admin', 'ViewController@admin');

// Rutas de API
$router->post('/api/register', 'AuthController@register');
$router->post('/api/login', 'AuthController@login');
$router->post('/api/logout', 'AuthController@logout');

$router->get('/api/profile', 'UserController@profile');
$router->post('/api/profile', 'UserController@updateProfile');
$router->post('/api/profile/photo', 'UserController@uploadPhoto');
$router->post('/api/stats', 'UserController@updateStats');
$router->post('/api/profile/password', 'UserController@changePassword');

$router->get('/api/matches', 'MatchController@index');
$router->get('/api/matches/pending-results', 'MatchController@pendingResults');
$router->get('/api/matches/{id}', 'MatchController@get');
$router->post('/api/matches', 'MatchController@create');
$router->post('/api/matches/join', 'MatchController@join');

$router->post('/api/results', 'ResultController@submit');
$router->get('/api/results/history', 'ResultController@history');

$router->get('/api/tournaments', 'TournamentController@index');
$router->get('/api/tournaments/{id}', 'TournamentController@get');
$router->post('/api/tournaments/register', 'TournamentController@register');

// Chat de partidos
$router->get('/api/matches/{id}/chat', 'ChatController@getMessages');
$router->post('/api/matches/{id}/chat', 'ChatController@sendMessage');
// Soporte y Chat IA
$router->post('/api/support/chat', 'SupportController@chat');

// Rutas de API para Administración
$router->get('/api/admin/users', 'AdminController@getUsers');
$router->post('/api/admin/users/{id}/delete', 'AdminController@deleteUser'); // Usamos POST para delete
$router->get('/api/admin/tournaments', 'AdminController@getTournaments');
$router->post('/api/admin/tournaments', 'AdminController@createTournament');
$router->get('/api/admin/matches', 'AdminController@getMatches');
$router->post('/api/admin/matches/{id}/delete', 'AdminController@deleteMatch'); // Usamos POST para delete

// Feed de actividad
$router->get('/activity', 'ViewController@activity');
$router->get('/api/activity', 'ActivityController@feed');

// Perfil público y Ranking
$router->get('/player/{id}', 'ViewController@player');
$router->get('/ranking', 'ViewController@ranking');
$router->get('/api/player/{id}', 'PlayerController@getProfile');
$router->get('/api/ranking', 'PlayerController@ranking');

// Despachar la ruta actual
$router->dispatch($_SERVER['REQUEST_URI'], $_SERVER['REQUEST_METHOD']);
