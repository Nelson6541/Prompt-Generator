<?php
/**
 * Front Controller - Point d'entrée unique de l'application
 */

// Définir le chemin de base
define('BASE_PATH', dirname(__DIR__));
define('PUBLIC_PATH', __DIR__);

// Charger l'autoloader
require_once BASE_PATH . '/app/Support/Autoloader.php';
Autoloader::register();

// Charger la configuration
require_once BASE_PATH . '/app/Config/bootstrap.php';

// Démarrer la session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Router la requête
$router = new App\Support\Router();
$router->dispatch();

