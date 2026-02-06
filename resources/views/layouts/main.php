<!DOCTYPE html>
<html lang="<?php echo $lang ?? 'fr'; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $title ?? 'Prompt Generator'; ?></title>
    <link rel="stylesheet" href="<?php echo rtrim(APP_URL, '/'); ?>/css/style.css">
</head>
<body>
    <?php \App\Support\View::partial('header', ['nonce' => $nonce ?? '', 'APP_URL' => $APP_URL ?? APP_URL ?? '']); ?>
    
    <main>
        <?php echo $content; ?>
    </main>
    
    <?php \App\Support\View::partial('footer'); ?>
    
    <script nonce="<?php echo $nonce ?? ''; ?>" src="<?php echo rtrim(APP_URL, '/'); ?>/js/main.js"></script>
    <?php if (isset($extraScripts)): ?>
        <?php foreach ($extraScripts as $script): ?>
            <script nonce="<?php echo $nonce ?? ''; ?>" src="<?php echo $script; ?>"></script>
        <?php endforeach; ?>
    <?php endif; ?>
</body>
</html>

