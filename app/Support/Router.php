<?php
namespace App\Support;

/**
 * Routeur simple pour gérer les routes de l'application
 */
class Router {
    private $routes = [];

    public function __construct() {
        $this->registerRoutes();
    }

    private function registerRoutes() {
        // Route d'accueil
        $this->routes['GET']['/'] = ['controller' => 'HomeController', 'action' => 'index'];
        $this->routes['GET']['/index.php'] = ['controller' => 'HomeController', 'action' => 'index'];
        
        // Route de sélection d'IA
        $this->routes['GET']['/select-ai'] = ['controller' => 'AISelectController', 'action' => 'index'];
        $this->routes['POST']['/select-ai'] = ['controller' => 'AISelectController', 'action' => 'process'];
        
        // Route du générateur
        $this->routes['GET']['/generator'] = ['controller' => 'GeneratorController', 'action' => 'index'];
        $this->routes['POST']['/generator'] = ['controller' => 'GeneratorController', 'action' => 'generate'];
        $this->routes['POST']['/generator/execute'] = ['controller' => 'GeneratorController', 'action' => 'execute'];
        
        // Route À propos
        $this->routes['GET']['/about'] = ['controller' => 'HomeController', 'action' => 'about'];
        
        // Route API pour l'historique (localStorage côté client, mais on peut ajouter une API)
        $this->routes['GET']['/api/history'] = ['controller' => 'ApiController', 'action' => 'getHistory'];
        $this->routes['POST']['/api/history'] = ['controller' => 'ApiController', 'action' => 'saveHistory'];
    }

    public function dispatch() {
        $method = $_SERVER['REQUEST_METHOD'];
        $uri = $this->getUri();

        // Chercher la route correspondante
        if (isset($this->routes[$method][$uri])) {
            $route = $this->routes[$method][$uri];
            $controllerName = 'App\\Controllers\\' . $route['controller'];
            $action = $route['action'];

            if (class_exists($controllerName)) {
                $controller = new $controllerName();
                if (method_exists($controller, $action)) {
                    $controller->$action();
                    return;
                }
            }
        }

        // Route non trouvée
        http_response_code(404);
        $view = new View();
        $view->render('errors/404', ['title' => 'Page non trouvée']);
    }

    private function getUri() {
        $uri = $_SERVER['REQUEST_URI'];
        $uri = parse_url($uri, PHP_URL_PATH);
        
        // Enlever le chemin de base si nécessaire
        $scriptName = dirname($_SERVER['SCRIPT_NAME']);
        if ($scriptName !== '/' && strpos($uri, $scriptName) === 0) {
            $uri = substr($uri, strlen($scriptName));
        }
        
        // Enlever index.php si présent
        $uri = str_replace('/index.php', '', $uri);
        
        // Normaliser
        $uri = rtrim($uri, '/');
        if (empty($uri)) {
            $uri = '/';
        }
        
        return $uri;
    }
}

