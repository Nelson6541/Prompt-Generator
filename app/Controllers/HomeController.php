<?php
namespace App\Controllers;

/**
 * Contrôleur pour la page d'accueil
 */
class HomeController extends BaseController {
    public function index() {
        $this->view->render('home/index', [
            'title' => 'Générateur de Prompts IA',
            'nonce' => $this->getNonce()
        ]);
    }

    public function about() {
        $this->view->render('home/about', [
            'title' => 'À propos - Prompt Generator',
            'nonce' => $this->getNonce()
        ]);
    }
}

