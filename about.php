<?php
require_once 'includes/config.php';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>À propos - Prompt Generator</title>
	<link rel="stylesheet" href="css/style.css">
	<meta name="robots" content="noindex">
</head>
<body>
	<header>
		<nav>
			<div class="logo">Prompt Generator</div>
			<ul>
				<li><a href="index.php">Accueil</a></li>
				<li><a href="select-ai.php">Générateur</a></li>
				<li><a href="about.php">À propos</a></li>
			</ul>
		</nav>
	</header>

	<main class="generator-container">
		<h1>À propos</h1>
		<div class="generator-form">
			<p>Cette application vous aide à créer des prompts efficaces pour différents modèles d'IA.
			Elle propose une sélection guidée de l'IA, la génération de prompt avec options de ton et de longueur, ainsi qu'un affichage mis en forme.</p>
			<p>Projet démo — aucun stockage de données ni intégration API externes pour l’instant.</p>
		</div>
	</main>

	<footer>
		<p>&copy; 2024 Prompt Generator. Tous droits réservés.</p>
	</footer>

	<script src="js/main.js"></script>
</body>
</html>

