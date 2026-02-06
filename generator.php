<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';
require_once 'includes/services/ai_executor.php';

$generatedPrompt = '';
$error = '';
$selectedAI = '';
$suggestedAI = '';
// Pré-remplissage éventuel depuis la sélection
$prefill = [
    'type' => '',
    'context' => '',
    'tone' => '',
    'length' => '',
    'objectives' => '',
    'constraints' => '',
    'audience' => '',
    'output_format' => ''
];

// Récupérer l'IA sélectionnée ou les besoins
if (isset($_GET['ai'])) {
    $selectedAI = urldecode($_GET['ai']);
} elseif (isset($_GET['needs'])) {
    $needs = urldecode($_GET['needs']);
    // Suggestions scorées (top 3)
    $suggestedAIList = suggestAIScored($needs);
    $suggestedAI = $suggestedAIList[0]['name'] ?? suggestAI($needs);
}

// Récupérer d'éventuels paramètres de formulaire passés en GET pour préremplir
$prefill['type'] = isset($_GET['type']) ? cleanInput(urldecode($_GET['type'])) : '';
$prefill['context'] = isset($_GET['context']) ? cleanInput(urldecode($_GET['context'])) : '';
$prefill['tone'] = isset($_GET['tone']) ? cleanInput(urldecode($_GET['tone'])) : '';
$prefill['length'] = isset($_GET['length']) ? cleanInput(urldecode($_GET['length'])) : '';
$prefill['objectives'] = isset($_GET['objectives']) ? cleanInput(urldecode($_GET['objectives'])) : '';
$prefill['constraints'] = isset($_GET['constraints']) ? cleanInput(urldecode($_GET['constraints'])) : '';
$prefill['audience'] = isset($_GET['audience']) ? cleanInput(urldecode($_GET['audience'])) : '';
$prefill['output_format'] = isset($_GET['output_format']) ? cleanInput(urldecode($_GET['output_format'])) : '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $formData = getFormData();
    $errors = validateFormData($formData);

    if (!empty($errors)) {
        $error = implode(' ', $errors);
        // conservez la saisie utilisateur
        $prefill = array_merge($prefill, $formData);
    } else {
        $generatedPrompt = generatePrompt(
            $formData['type'],
            $formData['context'],
            $formData['tone'],
            $formData['length'],
            $selectedAI ?: $suggestedAI,
            $formData['objectives'] ?? '',
            $formData['constraints'] ?? '',
            $formData['audience'] ?? '',
            $formData['output_format'] ?? ''
        );
        // Exécution optionnelle avec l'IA
        if (!empty($_POST['run_ai'])) {
            $aiUsed = $selectedAI ?: $suggestedAI;
            if (!$aiUsed) {
                $error = "Aucune IA sélectionnée pour l'exécution.";
            } else {
                $exec = executePromptWithAI($aiUsed, $generatedPrompt);
                if (!$exec['ok']) {
                    $error = ($error ? $error . ' ' : '') . htmlspecialchars($exec['error']);
                } else {
                    $aiResult = $exec['content'];
                }
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Générateur de Prompts - Créer un Prompt</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <main class="generator-container">
        <h1><?php include_once 'includes/i18n.php'; echo htmlspecialchars(t('title.generator')); ?></h1>
        
        <?php if ($selectedAI): ?>
            <div class="ai-info">
                <h2>IA sélectionnée : <?php echo htmlspecialchars($selectedAI); ?></h2>
            </div>
        <?php elseif (!empty($suggestedAI)): ?>
            <div class="ai-suggestion">
                <h2>Suggestions d'IA</h2>
                <?php if (!empty($suggestedAIList)): ?>
                    <p>Top 3 en fonction de vos besoins:</p>
                    <ul>
                        <?php foreach ($suggestedAIList as $idx => $s): ?>
                            <li>
                                <strong><?php echo htmlspecialchars($s['name']); ?></strong>
                                (score: <?php echo (int)$s['score']; ?>) — <?php echo htmlspecialchars($s['reason']); ?>
                                <?php if ($idx === 0): ?> <em>(sélectionnée par défaut)</em><?php endif; ?>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php else: ?>
                    <p>IA suggérée : <?php echo htmlspecialchars($suggestedAI); ?></p>
                <?php endif; ?>
            </div>
        <?php endif; ?>
        
        <?php if ($error): ?>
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
                <label for="mode"><?php echo htmlspecialchars(t('label.mode')); ?></label>
                <select id="mode" name="mode">
                    <option value="beginner"><?php echo htmlspecialchars(t('mode.beginner')); ?></option>
                    <option value="pro"><?php echo htmlspecialchars(t('mode.pro')); ?></option>
                </select>
            </div>
            <div class="form-group">
                <label for="type">Type de Prompt *</label>
                <select name="type" id="type" required>
                    <option value="">Sélectionnez un type</option>
                    <option value="creative" <?php echo $prefill['type']==='creative'?'selected':''; ?>>Créatif</option>
                    <option value="technical" <?php echo $prefill['type']==='technical'?'selected':''; ?>>Technique</option>
                    <option value="business" <?php echo $prefill['type']==='business'?'selected':''; ?>>Business</option>
                    <option value="educational" <?php echo $prefill['type']==='educational'?'selected':''; ?>>Éducatif</option>
                </select>
            </div>

            <div class="form-group">
                <label for="context">Contexte *</label>
                <textarea name="context" id="context" rows="4" required 
                    placeholder="Décrivez le contexte de votre prompt..."><?php echo htmlspecialchars($prefill['context'], ENT_QUOTES, 'UTF-8'); ?></textarea>
            </div>

            <div class="form-group">
                <label for="tone">Ton</label>
                <select name="tone" id="tone">
                    <option value="">Sélectionnez un ton</option>
                    <option value="professional" <?php echo $prefill['tone']==='professional'?'selected':''; ?>>Professionnel</option>
                    <option value="casual" <?php echo $prefill['tone']==='casual'?'selected':''; ?>>Décontracté</option>
                    <option value="friendly" <?php echo $prefill['tone']==='friendly'?'selected':''; ?>>Amical</option>
                    <option value="formal" <?php echo $prefill['tone']==='formal'?'selected':''; ?>>Formel</option>
                </select>
            </div>

            <div class="form-group">
                <label for="length">Longueur</label>
                <select name="length" id="length">
                    <option value="">Sélectionnez une longueur</option>
                    <option value="short" <?php echo $prefill['length']==='short'?'selected':''; ?>>Court</option>
                    <option value="medium" <?php echo $prefill['length']==='medium'?'selected':''; ?>>Moyen</option>
                    <option value="long" <?php echo $prefill['length']==='long'?'selected':''; ?>>Long</option>
                </select>
            </div>

            <div id="advanced-fields" class="is-hidden">
                <div class="form-group">
                    <label for="objectives">Objectifs</label>
                    <textarea name="objectives" id="objectives" rows="3" placeholder="Ex: Informer, persuader, explorer des solutions..."><?php echo htmlspecialchars($prefill['objectives'], ENT_QUOTES, 'UTF-8'); ?></textarea>
                </div>
                <div class="form-group">
                    <label for="constraints">Contraintes</label>
                    <textarea name="constraints" id="constraints" rows="3" placeholder="Ex: Limites de temps, interdits, sources à citer..."><?php echo htmlspecialchars($prefill['constraints'], ENT_QUOTES, 'UTF-8'); ?></textarea>
                </div>
                <div class="form-group">
                    <label for="audience">Audience</label>
                    <input type="text" name="audience" id="audience" value="<?php echo htmlspecialchars($prefill['audience'], ENT_QUOTES, 'UTF-8'); ?>" placeholder="Ex: Débutants, cadre dirigeant, étudiants...">
                </div>
                <div class="form-group">
                    <label for="output_format">Format de sortie attendu</label>
                    <input type="text" name="output_format" id="output_format" value="<?php echo htmlspecialchars($prefill['output_format'], ENT_QUOTES, 'UTF-8'); ?>" placeholder="Ex: étapes numérotées, JSON, Markdown, tableau...">
                </div>
            </div>

            <div style="display:flex; gap:.5rem; flex-wrap:wrap;">
                <button type="submit" class="submit-button">Générer le Prompt</button>
                <button type="submit" name="run_ai" value="1" class="submit-button" style="background-color:#0ea5e9;">Exécuter avec l'IA</button>
            </div>
        </form>

        <?php if ($generatedPrompt): ?>
            <div class="result-container">
                <h2>Votre Prompt</h2>
                <div class="prompt-output">
                    <?php echo formatPrompt($generatedPrompt); ?>
                </div>
                <?php if (!empty($aiResult)): ?>
                    <h2>Résultat de l'IA</h2>
                    <div class="prompt-output">
                        <?php echo formatPrompt($aiResult); ?>
                    </div>
                <?php elseif (empty(OPENAI_API_KEY)): ?>
                    <div class="error-message" style="background:#fff7ed;color:#b45309;border:1px solid #fde68a;">
                        Clé API manquante. Ajoutez OPENAI_API_KEY dans le fichier .env à la racine.
                    </div>
                <?php endif; ?>
                <div style="display:flex; gap: 0.5rem; flex-wrap: wrap;">
                    <button class="copy-button" onclick="copyToClipboard()"><?php echo htmlspecialchars(t('btn.copy')); ?></button>
                    <button class="copy-button" style="background-color:#2563eb" onclick="exportPrompt('txt')"><?php echo htmlspecialchars(t('btn.export.txt')); ?></button>
                    <button class="copy-button" style="background-color:#1e40af" onclick="exportPrompt('md')"><?php echo htmlspecialchars(t('btn.export.md')); ?></button>
                    <button class="copy-button" style="background-color:#0f766e" onclick="exportPrompt('json')"><?php echo htmlspecialchars(t('btn.export.json')); ?></button>
                    <button class="copy-button" style="background-color:#6b7280" onclick="copyShareLink()"><?php echo htmlspecialchars(t('btn.share')); ?></button>
                </div>
                <div class="history" id="history" style="margin-top:1rem;"></div>
            </div>
        <?php endif; ?>
    </main>

    <?php include 'includes/footer.php'; ?>
    <script>
        // Presets
        const presets = {
            blog: {
                type: 'creative',
                tone: 'professional',
                length: 'long',
                objectives: 'Informer clairement un public non technique; fournir un plan et une conclusion',
                constraints: 'Sources à citer si possible; éviter jargon; titres H2/H3',
                audience: 'Professionnels non techniques',
                output_format: 'Markdown avec titres, listes et exemples'
            },
            refactor: {
                type: 'technical',
                tone: 'formal',
                length: 'medium',
                objectives: 'Refactorer le code pour lisibilité, performance et sécurité',
                constraints: 'Respecter les conventions; ajouter commentaires concis; ajouter tests unitaires',
                audience: 'Développeurs',
                output_format: 'Diff proposé et snippets commentés'
            },
            'midjourney-portrait': {
                type: 'creative',
                tone: '',
                length: 'short',
                objectives: 'Obtenir un portrait photo-réaliste',
                constraints: 'Lumière douce, bokeh, 85mm, 4k, ratio 3:2',
                audience: 'Artistes/graphistes',
                output_format: 'Prompt concis orienté Midjourney'
            },
            summary: {
                type: 'business',
                tone: 'formal',
                length: 'short',
                objectives: 'Résumer un contenu en points clés actionnables',
                constraints: 'Max 6 puces; KPI si possibles; éviter détails superflus',
                audience: 'Cadres dirigeants',
                output_format: 'Puces numérotées'
            }
        };
        document.getElementById('preset').addEventListener('change', function() {
            const p = presets[this.value];
            if (!p) return;
            const setVal = (id, val) => { const el = document.getElementById(id); if (el) el.value = val; };
            setVal('type', p.type);
            setVal('tone', p.tone);
            setVal('length', p.length);
            setVal('objectives', p.objectives);
            setVal('constraints', p.constraints);
            setVal('audience', p.audience);
            setVal('output_format', p.output_format);
            // Bascule en mode Pro si on remplit des champs avancés
            const modeSel = document.getElementById('mode');
            if (modeSel && modeSel.value !== 'pro') {
                modeSel.value = 'pro';
                document.getElementById('advanced-fields').classList.remove('is-hidden');
            }
        });
        // Toggle affichage Mode Débutant/Pro
        document.getElementById('mode').addEventListener('change', function() {
            const adv = document.getElementById('advanced-fields');
            if (this.value === 'pro') {
                adv.classList.remove('is-hidden');
            } else {
                adv.classList.add('is-hidden');
            }
        });
        function copyToClipboard() {
            const promptText = document.querySelector('.prompt-output').textContent;
            navigator.clipboard.writeText(promptText).then(() => {
                // Toast non bloquant
                let toast = document.getElementById('copy-toast');
                if (!toast) {
                    toast = document.createElement('div');
                    toast.id = 'copy-toast';
                    toast.textContent = 'Copié dans le presse-papiers';
                    toast.style.position = 'fixed';
                    toast.style.right = '1rem';
                    toast.style.bottom = '1rem';
                    toast.style.background = 'rgba(37,99,235,0.95)';
                    toast.style.color = '#fff';
                    toast.style.padding = '0.75rem 1rem';
                    toast.style.borderRadius = '0.375rem';
                    toast.style.boxShadow = '0 2px 6px rgba(0,0,0,0.2)';
                    toast.style.zIndex = '2000';
                    document.body.appendChild(toast);
                }
                toast.style.opacity = '1';
                setTimeout(() => {
                    toast.style.opacity = '0';
                }, 1400);
            });
        }
        // Export TXT / MD / JSON
        function downloadBlob(content, filename, type) {
            const blob = new Blob([content], { type });
            const url = URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url;
            a.download = filename;
            document.body.appendChild(a);
            a.click();
            a.remove();
            URL.revokeObjectURL(url);
        }
        function exportPrompt(format) {
            const text = document.querySelector('.prompt-output')?.textContent || '';
            if (!text) return;
            if (format === 'txt') {
                downloadBlob(text, 'prompt.txt', 'text/plain;charset=utf-8');
            } else if (format === 'md') {
                const md = '## Prompt\n\n```\n' + text + '\n```';
                downloadBlob(md, 'prompt.md', 'text/markdown;charset=utf-8');
            } else if (format === 'json') {
                const json = JSON.stringify({ prompt: text }, null, 2);
                downloadBlob(json, 'prompt.json', 'application/json;charset=utf-8');
            }
        }
        // Partage par lien (copie URL avec paramètres)
        function copyShareLink() {
            const params = new URLSearchParams();
            ['type','context','tone','length','objectives','constraints','audience','output_format'].forEach(id => {
                const el = document.getElementById(id);
                if (el && el.value) params.set(id, el.value);
            });
            const selectedAI = <?php echo json_encode($selectedAI ?: ''); ?> || <?php echo json_encode($suggestedAI ?: ''); ?>;
            if (selectedAI) params.set('ai', selectedAI);
            const url = `${location.origin}${location.pathname}?${params.toString()}`;
            navigator.clipboard.writeText(url).then(() => {
                let toast = document.getElementById('copy-toast');
                if (!toast) {
                    toast = document.createElement('div');
                    toast.id = 'copy-toast';
                    toast.style.position = 'fixed';
                    toast.style.right = '1rem';
                    toast.style.bottom = '1rem';
                    toast.style.background = 'rgba(37,99,235,0.95)';
                    toast.style.color = '#fff';
                    toast.style.padding = '0.75rem 1rem';
                    toast.style.borderRadius = '0.375rem';
                    toast.style.boxShadow = '0 2px 6px rgba(0,0,0,0.2)';
                    toast.style.zIndex = '2000';
                    document.body.appendChild(toast);
                }
                toast.textContent = 'Lien copié';
                toast.style.opacity = '1';
                setTimeout(() => { toast.style.opacity = '0'; }, 1400);
            });
        }
        // Historique localStorage
        function saveHistory(promptText) {
            try {
                const key = 'prompt_history';
                const now = new Date().toISOString();
                const entry = {
                    ts: now,
                    type: (document.getElementById('type')||{}).value || '',
                    tone: (document.getElementById('tone')||{}).value || '',
                    length: (document.getElementById('length')||{}).value || '',
                    objectives: (document.getElementById('objectives')||{}).value || '',
                    constraints: (document.getElementById('constraints')||{}).value || '',
                    audience: (document.getElementById('audience')||{}).value || '',
                    output_format: (document.getElementById('output_format')||{}).value || '',
                    prompt: promptText
                };
                const arr = JSON.parse(localStorage.getItem(key) || '[]');
                arr.unshift(entry);
                localStorage.setItem(key, JSON.stringify(arr.slice(0, 20)));
            } catch(e) {}
        }
        function renderHistory() {
            const container = document.getElementById('history');
            if (!container) return;
            const arr = JSON.parse(localStorage.getItem('prompt_history') || '[]');
            if (!arr.length) { container.innerHTML = ''; return; }
            const items = arr.slice(0, 10).map((e, i) => {
                return `<div style="background:#f3f4f6;border-radius:.375rem;padding:.75rem;margin:.25rem 0;">
                    <div style="font-size:.85rem;color:#374151;">${new Date(e.ts).toLocaleString()}</div>
                    <div style="white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">${(e.prompt||'').replace(/</g,'&lt;')}</div>
                    <div style="margin-top:.25rem;">
                        <button class="copy-button" style="padding:.25rem .5rem;" onclick="loadHistory(${i})">Charger</button>
                    </div>
                </div>`;
            }).join('');
            container.innerHTML = `<h3 style="margin:0 0 .5rem 0;">Historique récent</h3>${items}`;
        }
        function loadHistory(index) {
            const arr = JSON.parse(localStorage.getItem('prompt_history') || '[]');
            const e = arr[index];
            if (!e) return;
            const set = (id, v) => { const el = document.getElementById(id); if (el) el.value = v || ''; };
            set('type', e.type); set('tone', e.tone); set('length', e.length);
            set('objectives', e.objectives); set('constraints', e.constraints);
            set('audience', e.audience); set('output_format', e.output_format);
            // Bascule en Pro si des champs avancés existent
            if (e.objectives || e.constraints || e.audience || e.output_format) {
                const modeSel = document.getElementById('mode');
                if (modeSel) { modeSel.value = 'pro'; document.getElementById('advanced-fields').classList.remove('is-hidden'); }
            }
            window.scrollTo({ top: document.getElementById('generator-form').offsetTop - 100, behavior: 'smooth' });
        }
        // Sauvegarder l’historique après génération
        (function maybeSaveHistory(){
            const out = document.querySelector('.prompt-output');
            if (out && out.textContent.trim()) {
                saveHistory(out.textContent);
                renderHistory();
            }
        })();
    </script>
</body>
</html> 