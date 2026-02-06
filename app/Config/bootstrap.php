<?php
/**
 * Configuration de base de l'application
 */

// Charger les variables d'environnement
if (file_exists(BASE_PATH . '/.env')) {
    $envFile = file_get_contents(BASE_PATH . '/.env');
    $lines = explode("\n", $envFile);
    foreach ($lines as $line) {
        $line = trim($line);
        // Ignorer les lignes vides et les commentaires
        if (empty($line) || strpos($line, '#') === 0) {
            continue;
        }
        // Parser les lignes KEY=VALUE
        if (strpos($line, '=') !== false) {
            list($key, $value) = explode('=', $line, 2);
            $key = trim($key);
            $value = trim($value);
            // Enlever les guillemets si présents
            if ((substr($value, 0, 1) === '"' && substr($value, -1) === '"') || 
                (substr($value, 0, 1) === "'" && substr($value, -1) === "'")) {
                $value = substr($value, 1, -1);
            }
            $_ENV[$key] = $value;
        }
    }
}

// Configuration de base
define('APP_NAME', 'Prompt Generator');
define('APP_URL', $_ENV['APP_URL'] ?? 'http://localhost/php/Projet%200/prompt-generator');
define('APP_ENV', $_ENV['APP_ENV'] ?? 'development');

// Configuration des erreurs
if (APP_ENV === 'production') {
    error_reporting(0);
    ini_set('display_errors', 0);
} else {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
}

// Configuration du fuseau horaire
date_default_timezone_set($_ENV['TIMEZONE'] ?? 'Europe/Paris');

// Configuration de la base de données (pour plus tard)
define('DB_HOST', $_ENV['DB_HOST'] ?? 'localhost');
define('DB_USER', $_ENV['DB_USER'] ?? 'root');
define('DB_PASS', $_ENV['DB_PASS'] ?? '');
define('DB_NAME', $_ENV['DB_NAME'] ?? 'prompt_generator');

// Clés API
define('OPENAI_API_KEY', $_ENV['OPENAI_API_KEY'] ?? '');

// Générer un nonce pour CSP
if (!isset($_SESSION['csp_nonce'])) {
    $_SESSION['csp_nonce'] = base64_encode(random_bytes(16));
}

// Définir les en-têtes de sécurité
if (!headers_sent()) {
    $nonce = $_SESSION['csp_nonce'];
    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: DENY');
    header('Referrer-Policy: same-origin');
    header("Content-Security-Policy: default-src 'self'; style-src 'self' 'unsafe-inline'; script-src 'self' 'nonce-{$nonce}'; img-src 'self' data:; base-uri 'self'; form-action 'self'");
}

