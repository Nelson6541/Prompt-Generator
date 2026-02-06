<?php
// Chargement minimaliste d'un fichier .env (clé=valeur) dans $_ENV/putenv
function loadEnvFile($path)
{
	if (!is_readable($path)) {
		return;
	}
	$lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
	foreach ($lines as $line) {
		$line = trim($line);
		if ($line === '' || str_starts_with($line, '#')) {
			continue;
		}
		$parts = explode('=', $line, 2);
		if (count($parts) !== 2) {
			continue;
		}
		$key = trim($parts[0]);
		$val = trim($parts[1]);
		if ($val !== '' && ($val[0] === '"' || $val[0] === "'")) {
			$val = trim($val, "\"'");
		}
		$_ENV[$key] = $val;
		putenv("$key=$val");
	}
}

