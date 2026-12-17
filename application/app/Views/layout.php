<?php
/**
 * Mise en page commune à tous les écrans.
 * RGAA : langue déclarée, titre précis par page, lien d'évitement « Aller au contenu ».
 * Éco-conception : une feuille de style, un script léger chargé en différé, aucune ressource externe.
 * @var string $contenu
 */
$espace = $espace ?? 'client';
$titrePage = $titrePage ?? ($titre ?? 'Snack Ti-Payet');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($titrePage) ?>, Snack Ti-Payet</title>
    <meta name="description" content="Commandez vos barquettes chez Snack Ti-Payet sans appeler, paiement en espèces au comptoir.">
    <meta name="theme-color" content="#3B2A20">
    <link rel="stylesheet" href="<?= e(url('assets/css/style.css')) ?>?v=6">
    <link rel="icon" href="<?= e(url('favicon.ico')) ?>?v=2" sizes="any">
    <link rel="icon" type="image/png" href="<?= e(url('assets/img/icone-appli-192.png')) ?>?v=2">
    <link rel="apple-touch-icon" href="<?= e(url('assets/img/apple-touch-icon.png')) ?>?v=2">
    <?php if ($espace === 'gerant'): ?>
        <link rel="manifest" href="<?= e(url('manifest.webmanifest')) ?>">
    <?php endif; ?>
</head>
<body class="espace-<?= e($espace) ?>">
    <a class="lien-evitement" href="#contenu">Aller au contenu</a>
    <?= $contenu ?>
    <script src="<?= e(url('assets/js/app.js')) ?>?v=4" defer></script>
</body>
</html>
