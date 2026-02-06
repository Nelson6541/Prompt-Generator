<?php ob_start(); ?>
<div class="generator-container">
    <h1>Générateur de Prompts</h1>
    
    <?php if (!empty($selectedAI)): ?>
        <div class="ai-info">
            <h2>IA sélectionnée : <?php echo htmlspecialchars($selectedAI); ?></h2>
        </div>
    <?php elseif (!empty($suggestions)): ?>
        <div class="ai-suggestion">
            <h2>Suggestions d'IA</h2>
            <p>Top 3 en fonction de vos besoins:</p>
            <ul>
                <?php foreach ($suggestions as $idx => $s): ?>
                    <li>
                        <strong><?php echo htmlspecialchars($s['name']); ?></strong>
                        (score: <?php echo (int)$s['score']; ?>) — <?php echo htmlspecialchars($s['reason']); ?>
                        <?php if ($idx === 0): ?> <em>(sélectionnée par défaut)</em><?php endif; ?>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>
    
    <?php if (!empty($error)): ?>
        <div class="error-message"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <form method="POST" class="generator-form" id="generator-form">
        <div class="form-group">
            <label for="preset">Preset</label>
            <select id="preset">
                <option value="">Aucun</option>
                <option value="blog">Article de blog (structure claire)</option>
                <option value="refactor">Refactor de code (commenté et typé)</option>
                <option value="midjourney-portrait">Midjourney - Portrait réaliste</option>
                <option value="summary">Résumé exécutif (business)</option>
            </select>
        </div>

        <div class="form-group">
            <label for="mode">Mode</label>
            <select id="mode" name="mode">
                <option value="beginner">Débutant</option>
                <option value="pro">Professionnel</option>
            </select>
        </div>

        <div class="form-group">
            <label for="type">Type de Prompt *</label>
            <select name="type" id="type" required>
                <option value="">Sélectionnez un type</option>
                <option value="creative" <?php echo ($prefill['type']==='creative')?'selected':''; ?>>Créatif</option>
                <option value="technical" <?php echo ($prefill['type']==='technical')?'selected':''; ?>>Technique</option>
                <option value="business" <?php echo ($prefill['type']==='business')?'selected':''; ?>>Business</option>
                <option value="educational" <?php echo ($prefill['type']==='educational')?'selected':''; ?>>Éducatif</option>
            </select>
        </div>

        <div class="form-group">
            <label for="context">Contexte *</label>
            <textarea name="context" id="context" rows="4" required 
                placeholder="Décrivez le contexte de votre prompt..."><?php echo htmlspecialchars($prefill['context']); ?></textarea>
        </div>

        <div class="form-group">
            <label for="tone">Ton</label>
            <select name="tone" id="tone">
                <option value="">Sélectionnez un ton</option>
                <option value="professional" <?php echo ($prefill['tone']==='professional')?'selected':''; ?>>Professionnel</option>
                <option value="casual" <?php echo ($prefill['tone']==='casual')?'selected':''; ?>>Décontracté</option>
                <option value="friendly" <?php echo ($prefill['tone']==='friendly')?'selected':''; ?>>Amical</option>
                <option value="formal" <?php echo ($prefill['tone']==='formal')?'selected':''; ?>>Formel</option>
            </select>
        </div>

        <div class="form-group">
            <label for="length">Longueur</label>
            <select name="length" id="length">
                <option value="">Sélectionnez une longueur</option>
                <option value="short" <?php echo ($prefill['length']==='short')?'selected':''; ?>>Court</option>
                <option value="medium" <?php echo ($prefill['length']==='medium')?'selected':''; ?>>Moyen</option>
                <option value="long" <?php echo ($prefill['length']==='long')?'selected':''; ?>>Long</option>
            </select>
        </div>

        <div class="form-group advanced-params is-hidden" id="advanced-params">
            <h3>Paramètres avancés</h3>
            
            <div class="form-group">
                <label for="objectives">Objectifs</label>
                <textarea name="objectives" id="objectives" rows="3" 
                    placeholder="Quels sont les objectifs principaux de ce prompt ?"><?php echo htmlspecialchars($prefill['objectives'] ?? ''); ?></textarea>
            </div>

            <div class="form-group">
                <label for="constraints">Contraintes</label>
                <textarea name="constraints" id="constraints" rows="3" 
                    placeholder="Y a-t-il des contraintes à respecter ?"><?php echo htmlspecialchars($prefill['constraints'] ?? ''); ?></textarea>
            </div>

            <div class="form-group">
                <label for="audience">Audience</label>
                <input type="text" name="audience" id="audience" 
                    placeholder="Ex: Développeurs débutants, Professionnels du marketing..." 
                    value="<?php echo htmlspecialchars($prefill['audience'] ?? ''); ?>">
            </div>

            <div class="form-group">
                <label for="format">Format de sortie</label>
                <input type="text" name="format" id="format" 
                    placeholder="Ex: Markdown, JSON, Liste à puces..." 
                    value="<?php echo htmlspecialchars($prefill['format'] ?? ''); ?>">
            </div>
        </div>

        <input type="hidden" name="ai" value="<?php echo htmlspecialchars($selectedAI); ?>">

        <button type="submit" class="submit-button">Générer le Prompt</button>
    </form>

    <?php if (isset($_GET['prompt']) && !empty($_GET['prompt'])): ?>
        <?php 
        $generatedPrompt = urldecode($_GET['prompt']);
        $promptService = new \App\Services\PromptService();
        ?>
        <div class="result-container">
            <h2>Votre Prompt</h2>
            <div class="prompt-output" id="prompt-output">
                <?php echo $promptService->formatPrompt($generatedPrompt); ?>
            </div>
            <div class="action-buttons">
                <button class="copy-button" onclick="promptUtils.copyToClipboard()">Copier</button>
                <button class="export-button" onclick="promptUtils.exportTxt()">Export TXT</button>
                <button class="export-button" onclick="promptUtils.exportMarkdown()">Export MD</button>
                <button class="export-button" onclick="promptUtils.exportJson()">Export JSON</button>
                <button class="share-button" onclick="promptUtils.shareLink()">Copier le lien</button>
                <?php if (defined('OPENAI_API_KEY') && OPENAI_API_KEY): ?>
                    <button class="execute-button" onclick="promptUtils.executeAI()">Exécuter avec l'IA</button>
                <?php else: ?>
                    <p class="info-message">Pour exécuter des prompts, configurez OPENAI_API_KEY dans votre fichier .env</p>
                <?php endif; ?>
            </div>
            <div id="ai-result" class="ai-result is-hidden"></div>
            <div id="history-section" class="history-section"></div>
        </div>
    <?php endif; ?>
</div>

<script nonce="<?php echo $nonce; ?>" src="<?php echo rtrim(APP_URL, '/'); ?>/js/generator.js"></script>
<?php $content = ob_get_clean(); ?>

