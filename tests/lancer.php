<?php
/**
 * Lance tous les tests automatiques de l'application Snack Ti-Payet.
 *
 *   php tests/lancer.php                       affiche le résultat
 *   php tests/lancer.php --rapport=rapport.md  écrit aussi un rapport Markdown (utilisé par GitHub Actions)
 *   php tests/lancer.php --navigateur          ouvre le navigateur pour suivre les tests en direct
 *
 * Les tests utilisent une base SQLite temporaire et le serveur intégré de PHP :
 * la vraie base et le site en ligne ne sont jamais touchés.
 */
declare(strict_types=1);

date_default_timezone_set('Indian/Reunion');
require __DIR__ . '/outils.php';

$rapport = null;
foreach ($argv as $arg) {
    if ($arg === '--navigateur') {
        Banc::$direct = true;
    }
    if (str_starts_with($arg, '--rapport=')) {
        $rapport = substr($arg, 10);
    }
}

echo "Tests automatiques, Snack Ti-Payet\n";
Banc::preparer();
if (Banc::$direct) {
    Banc::ouvrirNavigateur();
}
try {
    require __DIR__ . '/recette.php';
    require __DIR__ . '/complementaires.php';
    if (Banc::$direct) {
        Banc::publier(['termine' => true, 'en_cours' => null]);
        echo "\nTests terminés. Appuyez sur Entrée pour fermer la page en direct.\n";
        fgets(STDIN);
    }
} finally {
    Banc::arreter();
}

$total = count(Banc::$resultats);
$reussis = count(array_filter(Banc::$resultats, fn ($r) => $r['ok']));
echo "\n$reussis tests réussis sur $total.\n";

if ($rapport !== null) {
    $md = "## Tests automatiques : $reussis réussis sur $total\n\n";
    $md .= 'Exécutés le ' . date('d/m/Y à H:i') . " (heure de La Réunion), PHP " . PHP_VERSION . ".\n\n";
    $md .= "| Id | Exigence | Test | Résultat obtenu | Statut |\n| --- | --- | --- | --- | --- |\n";
    foreach (Banc::$resultats as $r) {
        $cellule = fn (string $t) => str_replace(['|', "\n"], ['\\|', ' '], $t);
        $md .= "| {$r['id']} | {$r['us']} | {$cellule($r['titre'])} | {$cellule($r['detail'])} | " . ($r['ok'] ? 'Réussi' : 'Échec') . " |\n";
    }
    file_put_contents($rapport, $md);
}

exit($reussis === $total ? 0 : 1);
