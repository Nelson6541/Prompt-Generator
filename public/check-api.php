<?php
/**
 * Script de vérification de la configuration API
 * À supprimer après vérification pour des raisons de sécurité
 */

// Définir le chemin de base
define('BASE_PATH', dirname(__DIR__));

// Charger la configuration
require_once BASE_PATH . '/app/Config/bootstrap.php';

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vérification API Key</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 800px;
            margin: 50px auto;
            padding: 20px;
            background: #f5f5f5;
        }
        .container {
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        h1 {
            color: #2563eb;
            margin-bottom: 20px;
        }
        .status {
            padding: 15px;
            margin: 10px 0;
            border-radius: 5px;
            border-left: 4px solid;
        }
        .success {
            background: #d1fae5;
            border-color: #059669;
            color: #065f46;
        }
        .error {
            background: #fee2e2;
            border-color: #dc2626;
            color: #991b1b;
        }
        .warning {
            background: #fef3c7;
            border-color: #f59e0b;
            color: #92400e;
        }
        .info {
            background: #dbeafe;
            border-color: #3b82f6;
            color: #1e40af;
        }
        code {
            background: #f3f4f6;
            padding: 2px 6px;
            border-radius: 3px;
            font-family: 'Courier New', monospace;
        }
        .key-preview {
            font-family: monospace;
            background: #f3f4f6;
            padding: 10px;
            border-radius: 5px;
            margin: 10px 0;
            word-break: break-all;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🔍 Vérification de la Configuration API</h1>

        <?php
        // Vérifier si le fichier .env existe
        $envPath = BASE_PATH . '/.env';
        $envExists = file_exists($envPath);
        ?>

        <div class="status <?php echo $envExists ? 'success' : 'error'; ?>">
            <strong>Fichier .env :</strong> 
            <?php if ($envExists): ?>
                ✅ Trouvé à : <code><?php echo htmlspecialchars($envPath); ?></code>
            <?php else: ?>
                ❌ Non trouvé à : <code><?php echo htmlspecialchars($envPath); ?></code>
                <br><small>Créez le fichier .env à la racine du projet en copiant .env.example</small>
            <?php endif; ?>
        </div>

        <?php if ($envExists): ?>
            <?php
            // Lire le contenu du .env
            $envContent = file_get_contents($envPath);
            $hasOpenAIKey = strpos($envContent, 'OPENAI_API_KEY') !== false;
            $lines = explode("\n", $envContent);
            $openAIKeyValue = '';
            
            foreach ($lines as $line) {
                $line = trim($line);
                if (strpos($line, 'OPENAI_API_KEY=') === 0) {
                    $openAIKeyValue = substr($line, strlen('OPENAI_API_KEY='));
                    break;
                }
            }
            ?>

            <div class="status <?php echo $hasOpenAIKey ? 'success' : 'error'; ?>">
                <strong>Variable OPENAI_API_KEY dans .env :</strong>
                <?php if ($hasOpenAIKey): ?>
                    ✅ Présente
                <?php else: ?>
                    ❌ Absente
                    <br><small>Ajoutez la ligne : <code>OPENAI_API_KEY=sk-votre_cle_ici</code></small>
                <?php endif; ?>
            </div>

            <?php if ($hasOpenAIKey): ?>
                <div class="status <?php echo !empty($openAIKeyValue) && $openAIKeyValue !== 'sk-votre_cle_ici' ? 'success' : 'warning'; ?>">
                    <strong>Valeur de la clé :</strong>
                    <?php if (empty($openAIKeyValue) || $openAIKeyValue === 'sk-votre_cle_ici'): ?>
                        ⚠️ Clé non configurée ou valeur par défaut
                        <br><small>Remplacez <code>sk-votre_cle_ici</code> par votre vraie clé API OpenAI</small>
                    <?php else: ?>
                        ✅ Clé configurée
                        <div class="key-preview">
                            <?php 
                            // Afficher seulement les 7 premiers et 4 derniers caractères
                            $keyLength = strlen($openAIKeyValue);
                            if ($keyLength > 11) {
                                echo htmlspecialchars(substr($openAIKeyValue, 0, 7) . '...' . substr($openAIKeyValue, -4));
                            } else {
                                echo '***' . str_repeat('*', $keyLength - 3);
                            }
                            ?>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

            <div class="status <?php echo defined('OPENAI_API_KEY') ? 'info' : 'error'; ?>">
                <strong>Constante PHP OPENAI_API_KEY :</strong>
                <?php if (defined('OPENAI_API_KEY')): ?>
                    ✅ Définie
                    <?php if (!empty(OPENAI_API_KEY)): ?>
                        <br><small>Longueur : <?php echo strlen(OPENAI_API_KEY); ?> caractères</small>
                    <?php else: ?>
                        <br><small>⚠️ Mais vide - vérifiez le format du .env</small>
                    <?php endif; ?>
                <?php else: ?>
                    ❌ Non définie
                <?php endif; ?>
            </div>

            <?php
            // Test de connexion (optionnel, ne pas faire de vraie requête)
            if (defined('OPENAI_API_KEY') && !empty(OPENAI_API_KEY) && OPENAI_API_KEY !== 'sk-votre_cle_ici') {
                // Vérifier le format de la clé
                $isValidFormat = preg_match('/^sk-[a-zA-Z0-9]{32,}$/', OPENAI_API_KEY);
                ?>
                <div class="status <?php echo $isValidFormat ? 'success' : 'warning'; ?>">
                    <strong>Format de la clé :</strong>
                    <?php if ($isValidFormat): ?>
                        ✅ Format valide (commence par "sk-" et contient au moins 32 caractères)
                    <?php else: ?>
                        ⚠️ Format suspect - une clé OpenAI valide commence par "sk-" et fait au moins 32 caractères
                    <?php endif; ?>
                </div>
            <?php } ?>

        <?php else: ?>
            <div class="status warning">
                <strong>Instructions :</strong>
                <ol>
                    <li>Créez un fichier <code>.env</code> à la racine du projet (même niveau que <code>app/</code>, <code>public/</code>, etc.)</li>
                    <li>Copiez le contenu de <code>.env.example</code></li>
                    <li>Ajoutez votre clé API : <code>OPENAI_API_KEY=sk-votre_vraie_cle_ici</code></li>
                    <li>Rechargez cette page pour vérifier</li>
                </ol>
            </div>
        <?php endif; ?>

        <div class="status info" style="margin-top: 30px;">
            <strong>📍 Emplacement du fichier .env attendu :</strong>
            <br><code><?php echo htmlspecialchars($envPath); ?></code>
        </div>

        <div class="status warning" style="margin-top: 20px;">
            <strong>⚠️ Sécurité :</strong>
            <br>Supprimez ce fichier <code>check-api.php</code> après vérification pour des raisons de sécurité.
        </div>

        <div style="margin-top: 30px; text-align: center;">
            <a href="<?php echo APP_URL; ?>/" style="color: #2563eb; text-decoration: none;">← Retour à l'application</a>
        </div>
    </div>
</body>
</html>

