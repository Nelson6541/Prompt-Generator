<?php
$appUrl = $APP_URL ?? (defined('APP_URL') ? APP_URL : '');
$appUrl = rtrim($appUrl, '/');
?>
<header>
    <nav>
        <div class="logo">Prompt Generator</div>
        <ul>
            <li><a href="<?php echo $appUrl; ?>/">Accueil</a></li>
            <li><a href="<?php echo $appUrl; ?>/select-ai">Générateur</a></li>
            <li><a href="<?php echo $appUrl; ?>/about">À propos</a></li>
        </ul>
        <div class="lang-switcher">
            <a href="?lang=fr">FR</a> | <a href="?lang=en">EN</a>
        </div>
    </nav>
</header>

