<?php
declare(strict_types=1);

date_default_timezone_set('Indian/Reunion');

define('APP_DIR', __DIR__);
define('ROOT_DIR', dirname(__DIR__));

spl_autoload_register(function (string $classe): void {
    $prefixe = 'App\\';
    if (strncmp($classe, $prefixe, strlen($prefixe)) !== 0) {
        return;
    }
    $fichier = APP_DIR . '/' . str_replace('\\', '/', substr($classe, strlen($prefixe))) . '.php';
    if (is_file($fichier)) {
        require $fichier;
    }
});

$fichierConfig = ROOT_DIR . '/config/config.php';
if (!is_file($fichierConfig)) {
    http_response_code(500);
    exit('Configuration absente : copiez config/config.example.php en config/config.php.');
}
$GLOBALS['config'] = require $fichierConfig;

session_set_cookie_params([
    'httponly' => true,
    'samesite' => 'Lax',
    'secure'   => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
]);
session_name('snack_ti_payet');
session_start();

header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');
header('Referrer-Policy: same-origin');

/** Lire une valeur de configuration avec la notation « a.b ». */
function config(string $cle, mixed $defaut = null): mixed
{
    $valeur = $GLOBALS['config'];
    foreach (explode('.', $cle) as $partie) {
        if (!is_array($valeur) || !array_key_exists($partie, $valeur)) {
            return $defaut;
        }
        $valeur = $valeur[$partie];
    }
    return $valeur;
}

/** Échapper un texte pour l'afficher dans le HTML. */
function e(?string $texte): string
{
    return htmlspecialchars((string) $texte, ENT_QUOTES, 'UTF-8');
}

/** Adresse d'une page de l'application, quel que soit le dossier d'installation. */
function url(string $chemin = ''): string
{
    $base = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/')), '/');
    return $base . '/' . ltrim($chemin, '/');
}

/** Adresse de la photo d'un plat : photo envoyée par le gérant, sinon photo d'exemple, sinon dessin. */
function photo_plat(array $plat): string
{
    if (!empty($plat['photo'])) {
        return url('uploads/' . $plat['photo']);
    }
    $slug = strtolower(trim((string) preg_replace('/[^a-z0-9]+/i', '-',
        iconv('UTF-8', 'ASCII//TRANSLIT', (string) $plat['nom'])), '-'));
    if ($slug !== '' && is_file(ROOT_DIR . '/assets/img/plats/' . $slug . '.jpg')) {
        return url('assets/img/plats/' . $slug . '.jpg');
    }
    return url('assets/img/plat.svg');
}

function prix(float $montant): string
{
    return number_format($montant, 2, ',', ' ') . ' €';
}

function rediriger(string $chemin): never
{
    header('Location: ' . url($chemin));
    exit;
}

/** Message affiché une seule fois sur la page suivante. */
function flash(?string $message = null): ?string
{
    if ($message !== null) {
        $_SESSION['flash'] = $message;
        return null;
    }
    $m = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $m;
}
