<?php
namespace App\Controllers;

use App\Support\Response;

/**
 * Contrôleur API pour les fonctionnalités AJAX
 */
class ApiController extends BaseController {
    public function getHistory() {
        // Pour l'instant, l'historique est géré côté client avec localStorage
        // On peut ajouter une sauvegarde serveur plus tard
        Response::json(['history' => []]);
    }

    public function saveHistory() {
        // Sauvegarde côté serveur (pour plus tard avec base de données)
        Response::json(['success' => true]);
    }
}

