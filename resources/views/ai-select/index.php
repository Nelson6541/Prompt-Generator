<?php ob_start(); ?>
<div class="generator-container">
    <h1>Choisissez votre IA</h1>
    
    <?php if (!empty($error)): ?>
        <div class="error-message"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <div class="progress-indicator">
        <div class="progress-step active" id="step1-indicator">1</div>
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
            <button type="button" class="next-button" onclick="wizard.showStep(3)">Suivant</button>
        </div>

        <div class="form-group is-hidden" id="step3">
            <label for="needs">Décrivez vos besoins</label>
            <textarea name="needs" id="needs" rows="4" 
                placeholder="Ex: Je veux créer des images réalistes, Je veux générer du code, Je veux écrire des articles..."></textarea>
            <button type="button" class="next-button" onclick="wizard.showStep(4)">Suivant</button>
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
            <button type="button" class="next-button" onclick="wizard.showStep(5)">Suivant</button>
        </div>

        <div class="form-group is-hidden" id="step5">
            <label for="context">Contexte</label>
            <textarea name="context" id="context" rows="4" 
                placeholder="Décrivez le contexte de votre prompt..."></textarea>
            <button type="button" class="next-button" onclick="wizard.showStep(6)">Suivant</button>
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
            <button type="button" class="next-button" onclick="wizard.showStep(7)">Suivant</button>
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
</div>

<script nonce="<?php echo $nonce; ?>" src="<?php echo rtrim(APP_URL, '/'); ?>/js/wizard.js"></script>
<?php $content = ob_get_clean(); ?>

