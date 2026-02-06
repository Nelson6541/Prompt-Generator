<?php
/**
 * Autoloader simple pour charger les classes automatiquement
 */
class Autoloader {
    public static function register() {
        spl_autoload_register([__CLASS__, 'load']);
    }

    private static function load($class) {
        // Convertir le namespace en chemin de fichier
        $class = str_replace('App\\', '', $class);
        $class = str_replace('\\', DIRECTORY_SEPARATOR, $class);
        
        $file = BASE_PATH . '/app/' . $class . '.php';
        
        if (file_exists($file)) {
            require_once $file;
        }
    }
}

