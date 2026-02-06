<?php
namespace App\Controllers;

use App\Support\Response;
use App\Services\AISuggestionService;

/**
 * Contrôleur pour la sélection d'IA
 */
class AISelectController extends BaseController {
    private $aiService;

    public function __construct() {
        parent::__construct();
        $this->aiService = new AISuggestionService();
    }

    public function index() {
        $selectedAI = $_GET['ai'] ?? '';
        $needs = $_GET['needs'] ?? '';
        $suggestions = [];

        if ($needs) {
            $suggestions = $this->aiService->suggestScored($needs);
        }

        $this->view->render('ai-select/index', [
            'title' => 'Choisissez votre IA',
            'selectedAI' => $selectedAI,
            'needs' => $needs,
            'suggestions' => $suggestions,
            'error' => $_GET['error'] ?? '',
            'nonce' => $this->getNonce()
        ]);
    }

    public function process() {
        $data = [
            'has_specific_ai' => $this->validator->clean($_POST['has_specific_ai'] ?? ''),
            'ai_name' => $this->validator->clean($_POST['ai_name'] ?? ''),
            'needs' => $this->validator->clean($_POST['needs'] ?? ''),
            'type' => $this->validator->clean($_POST['type'] ?? ''),
            'context' => $this->validator->clean($_POST['context'] ?? ''),
            'tone' => $this->validator->clean($_POST['tone'] ?? ''),
            'length' => $this->validator->clean($_POST['length'] ?? ''),
            'objectives' => $this->validator->clean($_POST['objectives'] ?? ''),
            'constraints' => $this->validator->clean($_POST['constraints'] ?? ''),
            'audience' => $this->validator->clean($_POST['audience'] ?? ''),
            'format' => $this->validator->clean($_POST['format'] ?? '')
        ];

        // Validation
        if ($data['has_specific_ai'] === 'yes' && empty($data['ai_name'])) {
            Response::redirect('/select-ai?error=' . urlencode("Veuillez spécifier le nom de l'IA."));
        }

        if ($data['has_specific_ai'] === 'no' && empty($data['needs'])) {
            Response::redirect('/select-ai?error=' . urlencode("Veuillez décrire vos besoins."));
        }

        // Construire les paramètres pour la redirection
        $params = [];
        if ($data['has_specific_ai'] === 'yes') {
            $params['ai'] = urlencode($data['ai_name']);
        } else {
            $params['needs'] = urlencode($data['needs']);
        }

        // Transmettre tous les paramètres
        foreach (['type', 'context', 'tone', 'length', 'objectives', 'constraints', 'audience', 'format'] as $key) {
            if (!empty($data[$key])) {
                $params[$key] = urlencode($data[$key]);
            }
        }

        Response::redirect('/generator?' . http_build_query($params));
    }
}

