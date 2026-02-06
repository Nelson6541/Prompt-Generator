<?php
namespace App\Support;

/**
 * Classe utilitaire pour les réponses HTTP
 */
class Response {
    public static function json($data, $statusCode = 200) {
        http_response_code($statusCode);
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }

    public static function redirect($url, $statusCode = 302) {
        http_response_code($statusCode);
        header("Location: {$url}");
        exit;
    }

    public static function notFound() {
        http_response_code(404);
        $view = new View();
        $view->render('errors/404', ['title' => 'Page non trouvée']);
        exit;
    }
}

