// Gestionnaire de wizard pour la sélection d'IA
const wizard = {
    currentStep: 1,
    totalSteps: 7,

    init() {
        this.updateForm();
        this.showStep(1);
    },

    showStep(stepNumber) {
        // Cacher toutes les étapes
        for (let i = 1; i <= this.totalSteps; i++) {
            const step = document.getElementById(`step${i}`);
            if (step) {
                step.classList.add('is-hidden');
            }
        }
        
        // Afficher l'étape demandée
        const targetStep = document.getElementById(`step${stepNumber}`);
        if (targetStep) {
            targetStep.classList.remove('is-hidden');
        }
        
        this.currentStep = stepNumber;
        this.updateProgress(stepNumber);
    },

    updateProgress(step) {
        for (let i = 1; i <= this.totalSteps; i++) {
            const indicator = document.getElementById(`step${i}-indicator`);
            if (indicator) {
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
    },

    updateForm() {
        const hasAIYes = document.getElementById('has_ai_yes');
        const hasAINo = document.getElementById('has_ai_no');
        const step2 = document.getElementById('step2');
        const step3 = document.getElementById('step3');

        if (!hasAIYes || !hasAINo) return;

        const update = () => {
            if (hasAIYes.checked) {
                if (step2) step2.classList.remove('is-hidden');
                if (step3) step3.classList.add('is-hidden');
                this.updateProgress(2);
            } else if (hasAINo.checked) {
                if (step2) step2.classList.add('is-hidden');
                if (step3) step3.classList.remove('is-hidden');
                this.updateProgress(3);
            } else {
                if (step2) step2.classList.add('is-hidden');
                if (step3) step3.classList.add('is-hidden');
                this.updateProgress(1);
            }
        };

        hasAIYes.addEventListener('change', update);
        hasAINo.addEventListener('change', update);
    }
};

document.addEventListener('DOMContentLoaded', () => {
    wizard.init();
});

