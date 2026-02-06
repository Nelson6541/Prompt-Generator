<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/i18n.php';
?>
<header>
	<nav>
		<div class="logo">Prompt Generator</div>
		<ul>
			<li><a href="index.php"><?php echo htmlspecialchars(t('nav.home')); ?></a></li>
			<li><a href="select-ai.php"><?php echo htmlspecialchars(t('nav.generator')); ?></a></li>
			<li><a href="about.php"><?php echo htmlspecialchars(t('nav.about')); ?></a></li>
		</ul>
		<div>
			<a href="?lang=fr" style="margin-right:.5rem;">FR</a>
			<a href="?lang=en">EN</a>
		</div>
	</nav>
</header>

