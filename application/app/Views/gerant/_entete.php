<?php
/** En-tête de l'Espace Ti-Payet : titre, onglets Commandes et Ma carte, déconnexion (US07). */
use App\Core\Csrf;

/** @var string $actif 'commandes' ou 'carte' */
?>
<header class="entete-gerant">
    <div class="entete-gerant-haut">
        <h1 class="titre-page"><?= $actif === 'commandes' ? 'Commandes' : 'Ma carte' ?></h1>
        <form method="post" action="<?= e(url('gerant/deconnexion')) ?>">
            <?= Csrf::champ() ?>
            <button class="lien lien-bouton">Se déconnecter</button>
        </form>
    </div>
    <nav class="onglets" aria-label="Espace Ti-Payet">
        <a href="<?= e(url('gerant/commandes')) ?>" <?= $actif === 'commandes' ? 'aria-current="page"' : '' ?>>Commandes</a>
        <a href="<?= e(url('gerant/carte')) ?>" <?= $actif === 'carte' ? 'aria-current="page"' : '' ?>>Carte</a>
    </nav>
</header>
