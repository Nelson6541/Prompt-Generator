<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';

$selectedAI = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $hasSpecificAI = cleanInput($_POST['has_specific_ai'] ?? '');
    $aiName = cleanInput($_POST['ai_name'] ?? '');
    $needs = cleanInput($_POST['needs'] ?? '');
    $type = cleanInput($_POST['type'] ?? '');
    $context = cleanInput($_POST['context'] ?? '');
    $tone = cleanInput($_POST['tone'] ?? '');
    $length = cleanInput($_POST['length'] ?? '');
    
    if ($hasSpecificAI === 'yes' && empty($aiName)) {
        $error = "Veuillez spécifier le nom de l'IA.";
    } elseif ($hasSpecificAI === 'no' && empty($needs)) {
        $error = "Veuillez décrire vos besoins.";
    } else {
        // Rediriger vers le générateur avec les paramètres
        $params = [];
        if ($hasSpecificAI === 'yes') {
            $params['ai'] = urlencode($aiName);
        } else {
            $params['needs'] = urlencode($needs);
        }
        // Transmettre les informations de formulaire si disponibles
        if (!empty($type)) { $params['type'] = urlencode($type); }
        if (!empty($context)) { $params['context'] = urlencode($context); }
        if (!empty($tone)) { $params['tone'] = urlencode($tone); }
        if (!empty($length)) { $params['length'] = urlencode($length); }
        header('Location: generator.php?' . http_build_query($params));
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sélection de l'IA - Prompt Generator</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <main class="generator-container">
        <h1>Choisissez votre IA</h1>
        
        <?php if ($error): ?>
            <div class="error-message"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <div class="progress-indicator">
            <div class="progress-step" id="step1-indicator">1</div>
            <div class="progress-step" id="step2-indicator">2</div>
            <div class="progress-step" id="step3-indicator">3</div>
            <div class="progress-step" id="step4-indicator">4</div>
            <div class="progress-step" id="step5-indicator">5</div>
            <div class="progress-step" id="step6-indicator">6</div>
            <div class="progress-step" id="step7-indicator">7</div>
        </div>

        <form method="POST" class="generator-form" id="aiForm">
            <div class="form-group" id="step1">
                <label>Avez-vous une IA spécifique en tête ?</label>
                <div class="radio-group">
                    <label class="radio-label">
                        <input type="radio" name="has_specific_ai" value="yes" id="has_ai_yes">
                        Oui
                    </label>
                    <label class="radio-label">
                        <input type="radio" name="has_specific_ai" value="no" id="has_ai_no">
                        Non
                    </label>
                </div>
            </div>

            <div class="form-group is-hidden" id="step2">
                <label for="ai_name">Nom de l'IA</label>
                <input type="text" name="ai_name" id="ai_name" placeholder="Ex: ChatGPT, Claude, Midjourney...">
                <button type="button" class="next-button" onclick="showStep(3)">Suivant</button>
            </div>

            <div class="form-group is-hidden" id="step3">
                <label for="needs">Décrivez vos besoins</label>
                <textarea name="needs" id="needs" rows="4" 
                    placeholder="Ex: Je veux créer des images réalistes, Je veux générer du code, Je veux écrire des articles..."></textarea>
                <button type="button" class="next-button" onclick="showStep(4)">Suivant</button>
            </div>

            <div class="form-group is-hidden" id="step4">
                <label for="type">Type de Prompt</label>
                <select name="type" id="type">
                    <option value="">Sélectionnez un type</option>
                    <option value="creative">Créatif</option>
                    <option value="technical">Technique</option>
                    <option value="business">Business</option>
                    <option value="educational">Éducatif</option>
                </select>
                <button type="button" class="next-button" onclick="showStep(5)">Suivant</button>
            </div>

            <div class="form-group is-hidden" id="step5">
                <label for="context">Contexte</label>
                <textarea name="context" id="context" rows="4" 
                    placeholder="Décrivez le contexte de votre prompt..."></textarea>
                <button type="button" class="next-button" onclick="showStep(6)">Suivant</button>
            </div>

            <div class="form-group is-hidden" id="step6">
                <label for="tone">Ton</label>
                <select name="tone" id="tone">
                    <option value="">Sélectionnez un ton</option>
                    <option value="professional">Professionnel</option>
                    <option value="casual">Décontracté</option>
                    <option value="friendly">Amical</option>
                    <option value="formal">Formel</option>
                </select>
                <button type="button" class="next-button" onclick="showStep(7)">Suivant</button>
            </div>

            <div class="form-group is-hidden" id="step7">
                <label for="length">Longueur</label>
                <select name="length" id="length">
                    <option value="">Sélectionnez une longueur</option>
                    <option value="short">Court</option>
                    <option value="medium">Moyen</option>
                    <option value="long">Long</option>
                </select>
                <button type="submit" class="submit-button">Générer le Prompt</button>
            </div>
        </form>
    </main>
    <?php include 'includes/footer.php'; ?>

    <script>
        let currentStep = 1;
        const totalSteps = 7;

        document.addEventListener('DOMContentLoaded', function() {
            const hasAIYes = document.getElementById('has_ai_yes');
            const hasAINo = document.getElementById('has_ai_no');
            const step2 = document.getElementById('step2');
            const step3 = document.getElementById('step3');

            function updateForm() {
                if (hasAIYes.checked) {
                    step2.classList.remove('is-hidden');
                    step3.classList.add('is-hidden');
                    updateProgress(2);
                } else if (hasAINo.checked) {
                    step2.classList.add('is-hidden');
                    step3.classList.remove('is-hidden');
                    updateProgress(3);
                } else {
                    step2.classList.add('is-hidden');
                    step3.classList.add('is-hidden');
                    updateProgress(1);
                }
            }

            hasAIYes.addEventListener('change', updateForm);
            hasAINo.addEventListener('change', updateForm);
        });

        function showStep(stepNumber) {
            // Cacher toutes les étapes
            for (let i = 1; i <= totalSteps; i++) {
                document.getElementById(`step${i}`).classList.add('is-hidden');
            }
            // Afficher l'étape demandée
            document.getElementById(`step${stepNumber}`).classList.remove('is-hidden');
            currentStep = stepNumber;
            updateProgress(stepNumber);
        }

        function updateProgress(step) {
            // Mettre à jour les indicateurs de progression
            for (let i = 1; i <= totalSteps; i++) {
                const indicator = document.getElementById(`step${i}-indicator`);
                if (i < step) {
                    indicator.classList.add('completed');
                    indicator.classList.remove('active');
                } else if (i === step) {
                    indicator.classList.add('active');
                    indicator.classList.remove('completed');
                } else {
                    indicator.classList.remove('active', 'completed');
                }
            }
        }

        // Initialiser la première étape
        showStep(1);
    </script>
</body>
</html> 