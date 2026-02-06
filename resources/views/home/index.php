<?php ob_start(); ?>
<section class="hero">
    <h1>Générateur de Prompts IA</h1>
    <p>Créez des prompts efficaces pour vos modèles d'IA</p>
    <a href="<?php echo rtrim(APP_URL, '/'); ?>/select-ai" class="cta-button">Commencer</a>
</section>

<section class="features">
    <h2>Fonctionnalités</h2>
    <div class="feature-grid">
        <div class="feature-card">
            <h3>Génération Simple</h3>
            <p>Créez des prompts en quelques clics</p>
        </div>
        <div class="feature-card">
            <h3>Personnalisation</h3>
            <p>Adaptez vos prompts à vos besoins</p>
        </div>
        <div class="feature-card">
            <h3>Export</h3>
            <p>Exportez vos prompts dans différents formats</p>
        </div>
    </div>
</section>
<?php $content = ob_get_clean(); ?>

