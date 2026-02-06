<?php
require_once __DIR__ . '/../config.php';

/**
 * Exécute un prompt contre l'IA la plus adaptée
 * Pour l'instant: support OpenAI (ChatGPT/GPT-4*) via endpoint chat.completions
 */
function executePromptWithAI(string $aiName, string $prompt): array
{
	$aiKey = strtolower($aiName);
	if (strpos($aiKey, 'chatgpt') !== false || strpos($aiKey, 'gpt') !== false) {
		return openaiChatComplete($prompt);
	}
	// Par défaut, tenter OpenAI si dispo
	if (OPENAI_API_KEY) {
		return openaiChatComplete($prompt);
	}
	return ['ok' => false, 'error' => "Aucune intégration disponible pour: $aiName"];
}

/**
 * Appelle l'API OpenAI chat completions
 * Modèle par défaut: gpt-4o-mini (rapide/économique); ajustable
 */
function openaiChatComplete(string $prompt, string $model = 'gpt-4o-mini'): array
{
	if (!OPENAI_API_KEY) {
		return ['ok' => false, 'error' => 'Clé OPENAI_API_KEY manquante'];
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
		$err = curl_error($ch);
		curl_close($ch);
		return ['ok' => false, 'error' => "Erreur réseau OpenAI: $err"];
	}
	$code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
	curl_close($ch);
	$data = json_decode($response, true);
	if ($code >= 200 && $code < 300 && isset($data['choices'][0]['message']['content'])) {
		return ['ok' => true, 'content' => $data['choices'][0]['message']['content'], 'model' => $data['model'] ?? $model];
	}
	$msg = isset($data['error']['message']) ? $data['error']['message'] : 'Réponse invalide de l’API';
	return ['ok' => false, 'error' => "OpenAI: HTTP $code - $msg"];
}

