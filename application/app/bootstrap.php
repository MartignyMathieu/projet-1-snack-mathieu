<?php
/**
 * Démarrage commun à toutes les pages : fuseau horaire, chargement des classes,
 * configuration, session, en-têtes de sécurité et petites fonctions utiles aux vues.
 */
declare(strict_types=1);

// RG01 et RG09 : les créneaux de commande et de retrait sont à l'heure de La Réunion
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

// Les tests automatiques (dossier tests/) pointent vers une configuration de test, jamais vers la vraie base
$fichierConfig = (function_exists('getenv') ? getenv('SNACK_CONFIG') : false) ?: ROOT_DIR . '/config/config.php';
if (!is_file($fichierConfig)) {
    http_response_code(500);
    exit('Configuration absente : copiez config/config.example.php en config/config.php.');
}
$GLOBALS['config'] = require $fichierConfig;

// Cookie de session : inaccessible au JavaScript, envoyé seulement en HTTPS en ligne
session_set_cookie_params([
    'httponly' => true,
    'samesite' => 'Lax',
    'secure'   => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
]);
session_name('snack_ti_payet');
session_start();

// Sécurité : pas de mise en cadre par un autre site, pas d'adresse transmise aux autres sites (RGPD)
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

/** Échapper un texte pour l'afficher dans le HTML (protection contre l'injection de code, XSS). */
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

/** US01 : adresse de la photo d'un plat. Photo envoyée par le gérant, sinon photo d'exemple, sinon dessin. */
function photo_plat(array $plat): string
{
    if (!empty($plat['photo'])) {
        return url('uploads/' . $plat['photo']);
    }
    $slug = strtolower(trim((string) preg_replace('/[^a-z0-9]+/i', '-',
        iconv('UTF-8', 'ASCII//TRANSLIT', (string) $plat['nom'])), '-'));
    $fichier = ROOT_DIR . '/assets/img/barquettes/' . $slug . '.jpg';
    // Une image vide (envoi interrompu chez l'hébergeur) est remplacée par le dessin
    if ($slug !== '' && is_file($fichier) && filesize($fichier) > 0) {
        return url('assets/img/barquettes/' . $slug . '.jpg');
    }
    return url('assets/img/plat.svg');
}

/** RG06 : prix en euros, avec une virgule : « 8,50 € ». */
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
