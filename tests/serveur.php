<?php
// Routeur du serveur PHP intégré, utilisé seulement par les tests (il remplace le .htaccess d'Apache).
$chemin = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

// Page « en direct » des tests (php tests/lancer.php --navigateur)
if (str_starts_with($chemin, '/__recette')) {
    $dossier = dirname((string) getenv('SNACK_CONFIG'));
    header('Cache-Control: no-store');
    if ($chemin === '/__recette/etat') {
        header('Content-Type: application/json; charset=utf-8');
        echo is_file("$dossier/etat.json") ? file_get_contents("$dossier/etat.json") : '{}';
    } elseif ($chemin === '/__recette/page') {
        header('Content-Type: text/html; charset=utf-8');
        if (is_file("$dossier/page.html")) {
            readfile("$dossier/page.html");
        }
    } else {
        header('Content-Type: text/html; charset=utf-8');
        readfile(__DIR__ . '/en-direct.html');
    }
    return true;
}

if ($chemin !== '/' && is_file(__DIR__ . '/../application' . $chemin)) {
    return false; // CSS, images, JavaScript : servis tels quels
}
$_SERVER['SCRIPT_NAME'] = '/index.php';
require __DIR__ . '/../application/index.php';
