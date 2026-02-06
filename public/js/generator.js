// Utilitaires pour le générateur de prompts
const promptUtils = {
    copyToClipboard() {
        const promptText = document.querySelector('.prompt-output');
        if (!promptText) return;
        
        const text = promptText.textContent || promptText.innerText;
        navigator.clipboard.writeText(text).then(() => {
            this.showToast('Prompt copié dans le presse-papiers !');
        }).catch(() => {
            this.showToast('Erreur lors de la copie', 'error');
        });
    },

    exportTxt() {
        const promptText = document.querySelector('.prompt-output');
        if (!promptText) return;
        
        const text = promptText.textContent || promptText.innerText;
        const blob = new Blob([text], { type: 'text/plain' });
        const url = URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.href = url;
        a.download = 'prompt.txt';
        a.click();
        URL.revokeObjectURL(url);
        this.showToast('Export TXT téléchargé !');
    },

    exportMarkdown() {
        const promptText = document.querySelector('.prompt-output');
        if (!promptText) return;
        
        const text = promptText.textContent || promptText.innerText;
        const markdown = '```\n' + text + '\n```';
        const blob = new Blob([markdown], { type: 'text/markdown' });
        const url = URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.href = url;
        a.download = 'prompt.md';
        a.click();
        URL.revokeObjectURL(url);
        this.showToast('Export Markdown téléchargé !');
    },

    exportJson() {
        const form = document.getElementById('generator-form');
        if (!form) return;
        
        const data = {
            prompt: document.querySelector('.prompt-output')?.textContent || '',
            type: form.querySelector('[name="type"]')?.value || '',
            context: form.querySelector('[name="context"]')?.value || '',
            tone: form.querySelector('[name="tone"]')?.value || '',
            length: form.querySelector('[name="length"]')?.value || '',
            ai: form.querySelector('[name="ai"]')?.value || '',
            created_at: new Date().toISOString()
        };
        
        const json = JSON.stringify(data, null, 2);
        const blob = new Blob([json], { type: 'application/json' });
        const url = URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.href = url;
        a.download = 'prompt.json';
        a.click();
        URL.revokeObjectURL(url);
        this.showToast('Export JSON téléchargé !');
    },

    shareLink() {
        const form = document.getElementById('generator-form');
        if (!form) return;
        
        const params = new URLSearchParams();
        const type = form.querySelector('[name="type"]')?.value;
        const context = form.querySelector('[name="context"]')?.value;
        const tone = form.querySelector('[name="tone"]')?.value;
        const length = form.querySelector('[name="length"]')?.value;
        const ai = form.querySelector('[name="ai"]')?.value;
        
        if (type) params.set('type', type);
        if (context) params.set('context', context);
        if (tone) params.set('tone', tone);
        if (length) params.set('length', length);
        if (ai) params.set('ai', ai);
        
        const url = window.location.origin + window.location.pathname.replace(/\/[^\/]*$/, '') + '/generator?' + params.toString();
        navigator.clipboard.writeText(url).then(() => {
            this.showToast('Lien copié dans le presse-papiers !');
        });
    },

    async executeAI() {
        const promptText = document.querySelector('.prompt-output');
        const form = document.getElementById('generator-form');
        if (!promptText || !form) return;
        
        const prompt = promptText.textContent || promptText.innerText;
        const ai = form.querySelector('[name="ai"]')?.value || 'ChatGPT';
        
        const resultDiv = document.getElementById('ai-result');
        if (resultDiv) {
            resultDiv.classList.remove('is-hidden');
            resultDiv.innerHTML = '<p>Exécution en cours...</p>';
        }
        
        try {
            const formData = new FormData();
            formData.append('prompt', prompt);
            formData.append('ai', ai);
            
            const response = await fetch(window.location.origin + window.location.pathname.replace(/\/[^\/]*$/, '') + '/generator/execute', {
                method: 'POST',
                body: formData
            });
            
            const data = await response.json();
            
            if (data.success && data.result) {
                if (resultDiv) {
                    resultDiv.innerHTML = '<h3>Résultat de l\'IA:</h3><div>' + this.escapeHtml(data.result.content) + '</div>';
                }
                this.showToast('Prompt exécuté avec succès !');
            } else {
                throw new Error(data.error || 'Erreur inconnue');
            }
        } catch (error) {
            if (resultDiv) {
                resultDiv.innerHTML = '<p style="color: red;">Erreur: ' + this.escapeHtml(error.message) + '</p>';
            }
            this.showToast('Erreur lors de l\'exécution', 'error');
        }
    },

    showToast(message, type = 'success') {
        const toast = document.createElement('div');
        toast.className = 'toast';
        toast.textContent = message;
        if (type === 'error') {
            toast.style.backgroundColor = '#dc2626';
        }
        document.body.appendChild(toast);
        
        setTimeout(() => {
            toast.style.animation = 'slideIn 0.3s ease reverse';
            setTimeout(() => toast.remove(), 300);
        }, 3000);
    },

    escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    },

    loadHistory() {
        const history = JSON.parse(localStorage.getItem('promptHistory') || '[]');
        const historySection = document.getElementById('history-section');
        if (!historySection || history.length === 0) return;
        
        let html = '<h3>Historique récent</h3>';
        history.slice(0, 5).forEach((item, index) => {
            html += `<div class="history-item" onclick="promptUtils.loadFromHistory(${index})">
                <strong>${this.escapeHtml(item.type || 'Sans type')}</strong> - ${this.escapeHtml(item.context?.substring(0, 50) || '')}...
                <small>${new Date(item.created_at).toLocaleDateString()}</small>
            </div>`;
        });
        historySection.innerHTML = html;
    },

    loadFromHistory(index) {
        const history = JSON.parse(localStorage.getItem('promptHistory') || '[]');
        const item = history[index];
        if (!item) return;
        
        const form = document.getElementById('generator-form');
        if (!form) return;
        
        if (item.type) form.querySelector('[name="type"]').value = item.type;
        if (item.context) form.querySelector('[name="context"]').value = item.context;
        if (item.tone) form.querySelector('[name="tone"]').value = item.tone;
        if (item.length) form.querySelector('[name="length"]').value = item.length;
        if (item.ai) form.querySelector('[name="ai"]').value = item.ai;
        
        this.showToast('Données chargées depuis l\'historique');
    },

    saveToHistory() {
        const promptText = document.querySelector('.prompt-output');
        const form = document.getElementById('generator-form');
        if (!promptText || !form) return;
        
        const history = JSON.parse(localStorage.getItem('promptHistory') || '[]');
        const item = {
            prompt: promptText.textContent || promptText.innerText,
            type: form.querySelector('[name="type"]')?.value || '',
            context: form.querySelector('[name="context"]')?.value || '',
            tone: form.querySelector('[name="tone"]')?.value || '',
            length: form.querySelector('[name="length"]')?.value || '',
            ai: form.querySelector('[name="ai"]')?.value || '',
            created_at: new Date().toISOString()
        };
        
        history.unshift(item);
        if (history.length > 20) history.pop();
        localStorage.setItem('promptHistory', JSON.stringify(history));
    }
};

// Presets
const presets = {
    blog: {
        type: 'creative',
        context: 'Article de blog sur un sujet d\'actualité',
        tone: 'friendly',
        length: 'medium',
        objectives: 'Informer et engager le lecteur',
        audience: 'Grand public'
    },
    refactor: {
        type: 'technical',
        context: 'Refactorisation de code existant',
        tone: 'professional',
        length: 'medium',
        objectives: 'Améliorer la lisibilité et la maintenabilité',
        constraints: 'Conserver la fonctionnalité existante',
        format: 'Code commenté et typé'
    },
    'midjourney-portrait': {
        type: 'creative',
        context: 'Portrait photographique réaliste',
        tone: 'professional',
        length: 'long',
        objectives: 'Créer un portrait de qualité professionnelle',
        format: 'Image haute résolution'
    },
    summary: {
        type: 'business',
        context: 'Résumé exécutif d\'un rapport',
        tone: 'formal',
        length: 'short',
        objectives: 'Synthétiser les points clés',
        audience: 'Direction et décideurs'
    }
};

document.addEventListener('DOMContentLoaded', () => {
    // Gestion du mode débutant/pro
    const modeSelect = document.getElementById('mode');
    const advancedParams = document.getElementById('advanced-params');
    
    if (modeSelect && advancedParams) {
        modeSelect.addEventListener('change', (e) => {
            if (e.target.value === 'pro') {
                advancedParams.classList.remove('is-hidden');
            } else {
                advancedParams.classList.add('is-hidden');
            }
        });
    }
    
    // Gestion des presets
    const presetSelect = document.getElementById('preset');
    if (presetSelect) {
        presetSelect.addEventListener('change', (e) => {
            const preset = presets[e.target.value];
            if (!preset) return;
            
            const form = document.getElementById('generator-form');
            if (!form) return;
            
            if (preset.type) form.querySelector('[name="type"]').value = preset.type;
            if (preset.context) form.querySelector('[name="context"]').value = preset.context;
            if (preset.tone) form.querySelector('[name="tone"]').value = preset.tone;
            if (preset.length) form.querySelector('[name="length"]').value = preset.length;
            if (preset.objectives) form.querySelector('[name="objectives"]').value = preset.objectives;
            if (preset.constraints) form.querySelector('[name="constraints"]').value = preset.constraints;
            if (preset.audience) form.querySelector('[name="audience"]').value = preset.audience;
            if (preset.format) form.querySelector('[name="format"]').value = preset.format;
            
            if (preset.objectives || preset.constraints || preset.audience || preset.format) {
                if (modeSelect) modeSelect.value = 'pro';
                if (advancedParams) advancedParams.classList.remove('is-hidden');
            }
            
            promptUtils.showToast('Preset chargé !');
        });
    }
    
    // Charger l'historique si un prompt est affiché
    if (document.querySelector('.prompt-output')) {
        promptUtils.saveToHistory();
        promptUtils.loadHistory();
    }
});

