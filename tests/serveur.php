<?php
// Routeur du serveur PHP intégré, utilisé seulement par les tests (il remplace le .htaccess d'Apache).
$chemin = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
if ($chemin !== '/' && is_file(__DIR__ . '/../application' . $chemin)) {
    return false; // CSS, images, JavaScript : servis tels quels
}
$_SERVER['SCRIPT_NAME'] = '/index.php';
require __DIR__ . '/../application/index.php';
