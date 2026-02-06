<?php
namespace App\Services;

/**
 * Service d'exécution de prompts via API IA
 */
class AIExecutorService {
    public function execute($prompt, $aiName = 'ChatGPT') {
        $aiKey = strtolower($aiName);
        
        if (strpos($aiKey, 'chatgpt') !== false || strpos($aiKey, 'gpt') !== false) {
            return $this->executeOpenAI($prompt);
        }
        
        // Par défaut, tenter OpenAI si disponible
        if (defined('OPENAI_API_KEY') && OPENAI_API_KEY) {
            return $this->executeOpenAI($prompt);
        }
        
        throw new \Exception("Aucune intégration disponible pour: {$aiName}");
    }

    private function executeOpenAI($prompt, $model = 'gpt-4o-mini') {
        if (!defined('OPENAI_API_KEY') || empty(OPENAI_API_KEY)) {
            throw new \Exception('Clé OPENAI_API_KEY manquante. Veuillez configurer votre fichier .env');
        }

        $payload = [
            'model' => $model,
            'messages' => [
                ['role' => 'system', 'content' => 'Tu es un assistant utile et concis.'],
                ['role' => 'user', 'content' => $prompt],
            ],
            'temperature' => 0.7,
        ];

        $ch = curl_init('https://api.openai.com/v1/chat/completions');
        curl_setopt_array($ch, [
            CURLOPT_POST => true,
            CURLOPT_HTTPHEADER => [
                'Content-Type: application/json',
                'Authorization: Bearer ' . OPENAI_API_KEY,
            ],
            CURLOPT_POSTFIELDS => json_encode($payload),
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 30,
        ]);

        $response = curl_exec($ch);
        
        if ($response === false) {
            $error = curl_error($ch);
            curl_close($ch);
            throw new \Exception("Erreur réseau OpenAI: {$error}");
        }

        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        
        $data = json_decode($response, true);
        
        if ($httpCode >= 200 && $httpCode < 300 && isset($data['choices'][0]['message']['content'])) {
            return [
                'success' => true,
                'content' => $data['choices'][0]['message']['content'],
                'model' => $data['model'] ?? $model
            ];
        }

        $errorMsg = $data['error']['message'] ?? 'Réponse invalide de l\'API';
        throw new \Exception("OpenAI: HTTP {$httpCode} - {$errorMsg}");
    }
}

