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
                <img class="vignette" src="<?= e(photo_plat($p)) ?>" alt="">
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
                    <div class="actions-plat">
                        <a class="lien" href="<?= e(url('gerant/plats/' . (int) $p['id'])) ?>">Modifier<span class="visuellement-cache"> <?= e($p['nom']) ?></span></a>
                        <form method="post" action="<?= e(url('gerant/plats/' . (int) $p['id'] . '/retirer')) ?>" data-confirmer="Supprimer « <?= e($p['nom']) ?> » de la carte ? Les commandes déjà passées sont gardées.">
                            <?= Csrf::champ() ?>
                            <button class="lien lien-bouton texte-erreur">Supprimer<span class="visuellement-cache"> <?= e($p['nom']) ?></span></button>
                        </form>
                    </div>
                </div>
            </li>
        <?php endforeach; ?>
    </ul>
    <a class="bouton bouton-principal bouton-ajout" href="<?= e(url('gerant/plats/nouveau')) ?>">+ Ajouter un plat</a>

    <section class="carte-blanche bloc-demo" aria-labelledby="titre-demo">
        <h2 id="titre-demo" class="titre-carte">Mode démonstration</h2>
        <p class="aide">Ouvre les commandes à toute heure, pour montrer l’application. Pensez à le couper ensuite : les vraies commandes doivent suivre les horaires.</p>
        <form method="post" action="<?= e(url('gerant/demonstration')) ?>">
            <?= Csrf::champ() ?>
            <input type="hidden" name="actif" value="<?= $demo ? '0' : '1' ?>">
            <button class="interrupteur" role="switch" aria-checked="<?= $demo ? 'true' : 'false' ?>">
                <span class="interrupteur-piste" aria-hidden="true"></span>
                <span class="interrupteur-texte"><?= $demo ? 'Commandes ouvertes à toute heure' : 'Commandes selon les horaires' ?></span>
            </button>
        </form>
    </section>

    <section class="carte-blanche bloc-demo" aria-labelledby="titre-secours">
        <h2 id="titre-secours" class="titre-carte">Code de secours</h2>
        <p class="aide">Il sert à choisir un nouveau mot de passe en cas d’oubli. Générez-en un nouveau si vous avez perdu l’ancien : l’ancien ne marchera plus.</p>
        <form method="post" action="<?= e(url('gerant/code-secours')) ?>">
            <?= Csrf::champ() ?>
            <button class="bouton bouton-secondaire">Générer un nouveau code de secours</button>
        </form>
    </section>
</main>
