<?php
/**
 * Fonctions utilitaires pour le générateur de prompts
 */

/**
 * Nettoie et valide les entrées utilisateur
 */
function cleanInput($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    return $data;
}

/**
 * Suggère une IA en fonction des besoins de l'utilisateur
 */
function suggestAI($needs) {
    $needs = strtolower($needs);
    
    // Définition des mots-clés et des IAs associées
    $aiSuggestions = [
        'image' => ['DALL-E', 'Midjourney', 'Stable Diffusion'],
        'texte' => ['ChatGPT', 'Claude', 'GPT-4'],
        'code' => ['GitHub Copilot', 'ChatGPT', 'Claude'],
        'audio' => ['Whisper', 'ElevenLabs'],
        'vidéo' => ['Runway', 'D-ID'],
        'créatif' => ['ChatGPT', 'Midjourney', 'DALL-E'],
        'business' => ['ChatGPT', 'Claude'],
        'éducation' => ['ChatGPT', 'Claude', 'GPT-4']
    ];
    
    // Recherche des mots-clés dans les besoins
    $suggestedAIs = [];
    foreach ($aiSuggestions as $keyword => $ais) {
        if (strpos($needs, $keyword) !== false) {
            $suggestedAIs = array_merge($suggestedAIs, $ais);
        }
    }
    
    // Si aucune IA n'est trouvée, retourner une IA par défaut
    if (empty($suggestedAIs)) {
        return 'ChatGPT (IA polyvalente recommandée)';
    }
    
    // Retourner la première IA suggérée
    return $suggestedAIs[0];
}

/**
 * Suggère plusieurs IA avec un score et une raison
 * Retourne un tableau de tableaux: ['name' => string, 'score' => int, 'reason' => string]
 */
function suggestAIScored($needs) {
    $text = strtolower($needs);
    $catalog = [
        'ChatGPT' => [
            'keywords' => ['texte','rédaction','écrire','résumé','explication','créatif','business','éducation','prompt','question','analyse'],
            'reason' => "Polyvalente pour le texte, Q/R et rédaction structurée"
        ],
        'GPT-4' => [
            'keywords' => ['raisonnement','analyse','logique','plan','structuré','détaillé','justifier'],
            'reason' => "Raisonnement avancé et réponses détaillées"
        ],
        'Claude' => [
            'keywords' => ['texte','long','document','analyse','résumé','éthique','structure'],
            'reason' => "Longs contextes et réponses soignées"
        ],
        'GitHub Copilot' => [
            'keywords' => ['code','programmation','fonction','refactor','test','type','api'],
            'reason' => "Aide au code, complétion et exemples"
        ],
        'Midjourney' => [
            'keywords' => ['image','visuel','style','photographie','illustration','artistique'],
            'reason' => "Génération d’images au style artistique"
        ],
        'DALL-E' => [
            'keywords' => ['image','illustration','graphique','affiche','concept'],
            'reason' => "Images variées et conceptuelles"
        ],
        'Stable Diffusion' => [
            'keywords' => ['image','open source','diffusion','modèle','checkpoint','prompt image'],
            'reason' => "Images open-source et personnalisables"
        ],
        'Whisper' => [
            'keywords' => ['audio','transcription','voix','speech','sous-titres'],
            'reason' => "Transcription audio fiable"
        ],
    ];
    $scores = [];
    foreach ($catalog as $name => $meta) {
        $score = 0;
        foreach ($meta['keywords'] as $kw) {
            if (strpos($text, $kw) !== false) {
                $score += 10;
            }
        }
        // Bonus par catégorie large
        if (preg_match('/\b(code|programmation|dev)\b/', $text)) $score += 5;
        if (preg_match('/\b(image|visuel|photo|art)\b/', $text)) $score += 5;
        if (preg_match('/\b(texte|rédaction|écrire|story)\b/', $text)) $score += 5;
        if (preg_match('/\b(audio|voix|parole)\b/', $text)) $score += 5;
        if ($score > 0) {
            $scores[] = ['name' => $name, 'score' => $score, 'reason' => $meta['reason']];
        }
    }
    usort($scores, function($a, $b) {
        return $b['score'] <=> $a['score'];
    });
    // Valeur par défaut si rien ne matche
    if (empty($scores)) {
        return [
            ['name' => 'ChatGPT', 'score' => 10, 'reason' => 'Polyvalent par défaut'],
            ['name' => 'Claude', 'score' => 8, 'reason' => 'Texte structuré et long contexte'],
            ['name' => 'GPT-4', 'score' => 8, 'reason' => 'Raisonnement et structure']
        ];
    }
    // Top 3
    return array_slice($scores, 0, 3);
}

/**
 * Génère un prompt basé sur les paramètres fournis
 */
function generatePrompt($type, $context, $tone = '', $length = '', $ai = '', $objectives = '', $constraints = '', $audience = '', $outputFormat = '') {
    $prompt = "Type: " . $type . "\n";
    $prompt .= "Contexte: " . $context . "\n";

    if ($tone) {
        $prompt .= "Ton: " . $tone . "\n";
    }

    if ($length) {
        $prompt .= "Longueur: " . $length . "\n";
    }

    if ($objectives) {
        $prompt .= "Objectifs: " . $objectives . "\n";
    }

    if ($constraints) {
        $prompt .= "Contraintes: " . $constraints . "\n";
    }

    if ($audience) {
        $prompt .= "Audience: " . $audience . "\n";
    }

    if ($outputFormat) {
        $prompt .= "Format de sortie attendu: " . $outputFormat . "\n";
    }

    if ($ai) {
        $prompt .= "IA cible: " . $ai . "\n";

        // Normalisation souple du nom d'IA (gère variantes et libellés longue forme)
        $aiKey = strtolower($ai);
        // enlever contenu entre parenthèses et espaces superflus
        $aiKey = preg_replace('/\s*\(.*?\)\s*/', '', $aiKey);
        $aiKey = trim($aiKey);

        // Ajouter des instructions spécifiques selon l'IA (matching par sous-chaînes)
        if (strpos($aiKey, 'chatgpt') !== false) {
            $prompt .= "Instructions: Soyez concis et direct dans vos réponses.\n";
        } elseif (strpos($aiKey, 'claude') !== false) {
            $prompt .= "Instructions: Fournissez des réponses détaillées et bien structurées.\n";
        } elseif (strpos($aiKey, 'dall') !== false || strpos($aiKey, 'midjourney') !== false || strpos($aiKey, 'stable') !== false) {
            $prompt .= "Instructions: Créez une image en respectant des spécifications précises (style, cadrage, palette, résolution).\n";
        } elseif (strpos($aiKey, 'copilot') !== false) {
            $prompt .= "Instructions: Générez du code propre, typé et documenté avec exemples d'usage.\n";
        } elseif (strpos($aiKey, 'gpt-4') !== false || strpos($aiKey, 'gpt4') !== false) {
            $prompt .= "Instructions: Justifiez les choix, fournissez une réponse structurée et vérifiable.\n";
        }
    }

    return $prompt;
}

/**
 * Vérifie si une requête est valide
 */
function isValidRequest() {
    return $_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST);
}

/**
 * Récupère et nettoie les données du formulaire
 */
function getFormData() {
    return [
        'type' => cleanInput($_POST['type'] ?? ''),
        'context' => cleanInput($_POST['context'] ?? ''),
        'tone' => cleanInput($_POST['tone'] ?? ''),
        'length' => cleanInput($_POST['length'] ?? ''),
        'ai' => cleanInput($_POST['ai'] ?? ''),
        'objectives' => cleanInput($_POST['objectives'] ?? ''),
        'constraints' => cleanInput($_POST['constraints'] ?? ''),
        'audience' => cleanInput($_POST['audience'] ?? ''),
        'output_format' => cleanInput($_POST['output_format'] ?? '')
    ];
}

/**
 * Vérifie si les données du formulaire sont valides
 */
function validateFormData($data) {
    $errors = [];
    
    if (empty($data['type'])) {
        $errors[] = "Le type de prompt est requis.";
    }
    
    if (empty($data['context'])) {
        $errors[] = "Le contexte est requis.";
    }
    
    return $errors;
}

/**
 * Formate le prompt pour l'affichage
 */
function formatPrompt($prompt) {
    return nl2br(htmlspecialchars($prompt));
} 