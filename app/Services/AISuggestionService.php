<?php
namespace App\Services;

/**
 * Service de suggestion d'IA avec scoring
 */
class AISuggestionService {
    private $aiCatalog = [
        'ChatGPT' => [
            'keywords' => ['texte', 'rédaction', 'écrire', 'résumé', 'explication', 'créatif', 'business', 'éducation', 'prompt', 'question', 'analyse'],
            'weight' => 1,
            'reason' => "Polyvalente pour le texte, Q/R et rédaction structurée"
        ],
        'GPT-4' => [
            'keywords' => ['raisonnement', 'analyse', 'logique', 'plan', 'structuré', 'détaillé', 'justifier'],
            'weight' => 1.2,
            'reason' => "Raisonnement avancé et réponses détaillées"
        ],
        'Claude' => [
            'keywords' => ['détaillé', 'long', 'analyse', 'documentation', 'business', 'professionnel', 'structuré'],
            'weight' => 1.1,
            'reason' => "Réponses détaillées et bien structurées, idéal pour documents longs"
        ],
        'DALL-E' => [
            'keywords' => ['image', 'photo', 'illustration', 'visuel', 'créatif', 'art', 'design'],
            'weight' => 2,
            'reason' => "Génération d'images réalistes et créatives"
        ],
        'Midjourney' => [
            'keywords' => ['image', 'art', 'créatif', 'visuel', 'illustration', 'design', 'artistique'],
            'weight' => 2,
            'reason' => "Création d'images artistiques et stylisées"
        ],
        'Stable Diffusion' => [
            'keywords' => ['image', 'visuel', 'créatif', 'art', 'open source'],
            'weight' => 1.8,
            'reason' => "Génération d'images open source et personnalisables"
        ],
        'GitHub Copilot' => [
            'keywords' => ['code', 'programmation', 'développement', 'script', 'fonction', 'bug', 'debug'],
            'weight' => 2.5,
            'reason' => "Assistant de code intégré à l'IDE"
        ],
        'Whisper' => [
            'keywords' => ['audio', 'transcription', 'voix', 'parole', 'podcast'],
            'weight' => 2,
            'reason' => "Transcription audio de haute qualité"
        ]
    ];

    public function suggestScored($needs) {
        $text = strtolower($needs);
        $scores = [];

        foreach ($this->aiCatalog as $aiName => $config) {
            $score = 0;
            foreach ($config['keywords'] as $keyword) {
                if (strpos($text, $keyword) !== false) {
                    $score += $config['weight'];
                }
            }
            if ($score > 0) {
                $scores[] = [
                    'name' => $aiName,
                    'score' => $score,
                    'reason' => $config['reason']
                ];
            }
        }

        // Trier par score décroissant
        usort($scores, function($a, $b) {
            return $b['score'] <=> $a['score'];
        });

        // Retourner le top 3
        return array_slice($scores, 0, 3);
    }

    public function suggest($needs) {
        $suggestions = $this->suggestScored($needs);
        return $suggestions[0]['name'] ?? 'ChatGPT';
    }
}

