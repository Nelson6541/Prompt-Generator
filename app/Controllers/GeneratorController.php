<?php
namespace App\Controllers;

use App\Support\Response;
use App\Services\PromptService;
use App\Services\AISuggestionService;
use App\Services\AIExecutorService;

/**
 * Contrôleur pour le générateur de prompts
 */
class GeneratorController extends BaseController {
    private $promptService;
    private $aiSuggestionService;
    private $aiExecutorService;

    public function __construct() {
        parent::__construct();
        $this->promptService = new PromptService();
        $this->aiSuggestionService = new AISuggestionService();
        $this->aiExecutorService = new AIExecutorService();
    }

    public function index() {
        // Récupérer les paramètres de l'URL
        $selectedAI = $_GET['ai'] ?? '';
        $needs = $_GET['needs'] ?? '';
        $suggestedAI = '';
        $suggestions = [];

        if ($needs) {
            $suggestions = $this->aiSuggestionService->suggestScored($needs);
            $suggestedAI = $suggestions[0]['name'] ?? '';
        }

        // Pré-remplir le formulaire
        $prefill = [
            'type' => $_GET['type'] ?? '',
            'context' => $_GET['context'] ?? '',
            'tone' => $_GET['tone'] ?? '',
            'length' => $_GET['length'] ?? '',
            'objectives' => $_GET['objectives'] ?? '',
            'constraints' => $_GET['constraints'] ?? '',
            'audience' => $_GET['audience'] ?? '',
            'format' => $_GET['format'] ?? ''
        ];

        // Nettoyer les valeurs
        foreach ($prefill as $key => $value) {
            $prefill[$key] = $this->validator->clean(urldecode($value));
        }

        $this->view->render('generator/index', [
            'title' => 'Générateur de Prompts',
            'selectedAI' => $selectedAI ?: $suggestedAI,
            'suggestions' => $suggestions,
            'prefill' => $prefill,
            'error' => $_GET['error'] ?? '',
            'nonce' => $this->getNonce()
        ]);
    }

    public function generate() {
        $data = [
            'type' => $this->validator->clean($_POST['type'] ?? ''),
            'context' => $this->validator->clean($_POST['context'] ?? ''),
            'tone' => $this->validator->clean($_POST['tone'] ?? ''),
            'length' => $this->validator->clean($_POST['length'] ?? ''),
            'ai' => $this->validator->clean($_POST['ai'] ?? ''),
            'objectives' => $this->validator->clean($_POST['objectives'] ?? ''),
            'constraints' => $this->validator->clean($_POST['constraints'] ?? ''),
            'audience' => $this->validator->clean($_POST['audience'] ?? ''),
            'format' => $this->validator->clean($_POST['format'] ?? ''),
            'mode' => $this->validator->clean($_POST['mode'] ?? 'beginner')
        ];

        // Validation
        if (empty($data['type']) || empty($data['context'])) {
            Response::redirect('/generator?error=' . urlencode("Veuillez remplir tous les champs obligatoires."));
        }

        // Générer le prompt
        $prompt = $this->promptService->generate($data);

        // Rediriger avec le prompt généré
        $params = array_merge($data, ['prompt' => urlencode($prompt)]);
        Response::redirect('/generator?' . http_build_query($params));
    }

    public function execute() {
        $prompt = $this->validator->clean($_POST['prompt'] ?? '');
        $ai = $this->validator->clean($_POST['ai'] ?? 'ChatGPT');

        if (empty($prompt)) {
            Response::json(['error' => 'Prompt vide'], 400);
        }

        try {
            $result = $this->aiExecutorService->execute($prompt, $ai);
            Response::json(['success' => true, 'result' => $result]);
        } catch (\Exception $e) {
            Response::json(['error' => $e->getMessage()], 500);
        }
    }
}

