<?php
// Configuration de base
define('SITE_NAME', 'Prompt Generator');
define('SITE_URL', 'http://localhost/prompt-generator');

// Charger .env (si présent)
require_once __DIR__ . '/env.php';
loadEnvFile(dirname(__DIR__) . DIRECTORY_SEPARATOR . '.env');

// Configuration de la base de données (à utiliser plus tard)
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'prompt_generator');

// Configuration des erreurs
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Configuration des sessions
session_start();

// Configuration du fuseau horaire
date_default_timezone_set('Europe/Paris'); 

// En-têtes de sécurité de base (adaptés à un site simple côté serveur)
if (!headers_sent()) {
    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: DENY');
    header('Referrer-Policy: same-origin');
    // CSP minimaliste — autorise temporairement les scripts inline pour les pages actuelles
    header("Content-Security-Policy: default-src 'self'; style-src 'self'; script-src 'self' 'unsafe-inline'; img-src 'self' data:; base-uri 'self'; form-action 'self'");
} 

// Clés API depuis l'environnement
define('OPENAI_API_KEY', getenv('OPENAI_API_KEY') ?: '');