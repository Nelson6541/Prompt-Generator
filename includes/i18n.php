<?php
// Détermination de la langue (session, paramètre GET, défaut FR)
if (!isset($_SESSION)) { session_start(); }
$supported = ['fr','en'];
if (isset($_GET['lang']) && in_array($_GET['lang'], $supported, true)) {
	$_SESSION['lang'] = $_GET['lang'];
}
$LANG = $_SESSION['lang'] ?? 'fr';

$DICT = [
	'fr' => [
		'nav.home' => 'Accueil',
		'nav.generator' => 'Générateur',
		'nav.about' => 'À propos',
		'title.generator' => 'Générateur de Prompts',
		'label.mode' => 'Mode',
		'mode.beginner' => 'Débutant',
		'mode.pro' => 'Pro',
		'btn.copy' => 'Copier',
		'btn.export.txt' => 'Export TXT',
		'btn.export.md' => 'Export MD',
		'btn.export.json' => 'Export JSON',
		'btn.share' => 'Copier le lien',
	],
	'en' => [
		'nav.home' => 'Home',
		'nav.generator' => 'Generator',
		'nav.about' => 'About',
		'title.generator' => 'Prompt Generator',
		'label.mode' => 'Mode',
		'mode.beginner' => 'Beginner',
		'mode.pro' => 'Pro',
		'btn.copy' => 'Copy',
		'btn.export.txt' => 'Export TXT',
		'btn.export.md' => 'Export MD',
		'btn.export.json' => 'Export JSON',
		'btn.share' => 'Copy link',
	],
];

function t($key) {
	global $DICT, $LANG;
	return $DICT[$LANG][$key] ?? $key;
}

