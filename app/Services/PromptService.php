<?php
namespace App\Services;

/**
 * Service de génération de prompts
 */
class PromptService {
    public function generate($data) {
        $prompt = "Type: " . $data['type'] . "\n";
        $prompt .= "Contexte: " . $data['context'] . "\n";

        if (!empty($data['tone'])) {
            $prompt .= "Ton: " . $data['tone'] . "\n";
        }

        if (!empty($data['length'])) {
            $prompt .= "Longueur: " . $data['length'] . "\n";
        }

        if (!empty($data['objectives'])) {
            $prompt .= "Objectifs: " . $data['objectives'] . "\n";
        }

        if (!empty($data['constraints'])) {
            $prompt .= "Contraintes: " . $data['constraints'] . "\n";
        }

        if (!empty($data['audience'])) {
            $prompt .= "Audience: " . $data['audience'] . "\n";
        }

        if (!empty($data['format'])) {
            $prompt .= "Format de sortie: " . $data['format'] . "\n";
        }

        if (!empty($data['ai'])) {
            $prompt .= "IA cible: " . $data['ai'] . "\n";
            $prompt .= $this->getAIInstructions($data['ai']);
        }

        return $prompt;
    }

    private function getAIInstructions($ai) {
        $aiKey = strtolower($ai);
        $aiKey = preg_replace('/\s*\(.*?\)\s*/', '', $aiKey);
        $aiKey = trim($aiKey);

        $instructions = "\nInstructions spécifiques:\n";

        if (strpos($aiKey, 'chatgpt') !== false || strpos($aiKey, 'gpt') !== false) {
            $instructions .= "- Soyez concis et direct dans vos réponses\n";
            $instructions .= "- Structurez votre réponse de manière claire\n";
        } elseif (strpos($aiKey, 'claude') !== false) {
            $instructions .= "- Fournissez des réponses détaillées et bien structurées\n";
            $instructions .= "- Justifiez vos choix et raisonnements\n";
        } elseif (strpos($aiKey, 'dall') !== false || strpos($aiKey, 'midjourney') !== false || strpos($aiKey, 'stable') !== false) {
            $instructions .= "- Créez une image en respectant des spécifications précises (style, cadrage, palette, résolution)\n";
            $instructions .= "- Décrivez visuellement tous les éléments importants\n";
        } elseif (strpos($aiKey, 'copilot') !== false) {
            $instructions .= "- Générez du code propre, typé et documenté\n";
            $instructions .= "- Incluez des exemples d'usage et des tests si nécessaire\n";
        }

        return $instructions;
    }

    public function formatPrompt($prompt) {
        return nl2br(htmlspecialchars($prompt, ENT_QUOTES, 'UTF-8'));
    }

    public function exportMarkdown($prompt) {
        return "```\n" . $prompt . "\n```";
    }

    public function exportJson($data) {
        return json_encode([
            'prompt' => $data['prompt'] ?? '',
            'type' => $data['type'] ?? '',
            'context' => $data['context'] ?? '',
            'ai' => $data['ai'] ?? '',
            'created_at' => date('Y-m-d H:i:s')
        ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    }
}

