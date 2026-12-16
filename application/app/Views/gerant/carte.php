<?php
use App\Core\Csrf;

$actif = 'carte';
?>
<main id="contenu" class="page page-gerant">
    <?php require __DIR__ . '/_entete.php'; ?>
    <p class="sous-titre">Touchez l’interrupteur pour signaler un plat épuisé.</p>

    <?php if ($message): ?>
        <p class="alerte alerte-succes" role="status"><?= e($message) ?></p>
    <?php endif; ?>

    <ul class="grille-carte" role="list">
        <?php foreach ($plats as $p): $dispo = (bool) $p['disponible']; ?>
            <li id="plat-<?= (int) $p['id'] ?>" class="ligne-plat<?= $dispo ? '' : ' est-epuise' ?>">
                <img class="vignette" src="<?= e($p['photo'] ? url('uploads/' . $p['photo']) : url('assets/img/plat.svg')) ?>" alt="">
                <div class="ligne-plat-infos">
                    <h2 class="ligne-plat-nom"><?= e($p['nom']) ?></h2>
                    <form method="post" action="<?= e(url('gerant/plats/' . (int) $p['id'] . '/disponibilite')) ?>">
                        <?= Csrf::champ() ?>
                        <input type="hidden" name="disponible" value="<?= $dispo ? '0' : '1' ?>">
                        <button class="interrupteur" role="switch" aria-checked="<?= $dispo ? 'true' : 'false' ?>"
                                aria-label="<?= e($p['nom']) ?> disponible">
                            <span class="interrupteur-piste" aria-hidden="true"></span>
                            <span class="interrupteur-texte"><?= $dispo ? 'Disponible' : 'Épuisé' ?></span>
                        </button>
                    </form>
                </div>
                <div class="ligne-plat-droite">
                    <strong><?= e(prix((float) $p['prix'])) ?></strong>
                    <a class="lien" href="<?= e(url('gerant/plats/' . (int) $p['id'])) ?>">Modifier<span class="visuellement-cache"> <?= e($p['nom']) ?></span></a>
                </div>
            </li>
        <?php endforeach; ?>
    </ul>
    <a class="bouton bouton-principal bouton-ajout" href="<?= e(url('gerant/plats/nouveau')) ?>">+ Ajouter un plat</a>
</main>
