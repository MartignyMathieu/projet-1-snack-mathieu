<?php
/**
 * G2 Commandes du service.
 * US10 : commandes à préparer, les plus anciennes d'abord, avec nom, prénom, téléphone et barquettes.
 * US11 : « Valider : commande prête ». US12 : « Remise et payée ». US13 : « Non retirée ».
 * RG13 : un total par commande, pas de total général.
 */
use App\Core\Csrf;
use App\Models\Commande;

$actif = 'commandes';
$carte = function (array $c, bool $prete): void { ?>
    <li class="carte-commande<?= $prete ? ' est-prete' : '' ?>">
        <div class="commande-haut">
            <span class="etiquette-heure"><?= e(substr($c['date_commande'], 11, 5)) ?></span>
            <strong class="commande-nom"><?= e($c['prenom_client'] . ' ' . $c['nom_client']) ?></strong>
            <strong class="commande-total"><?= e(prix((float) $c['total'])) ?></strong>
        </div>
        <p class="commande-plats"><?= e(Commande::texteLignes($c)) ?></p>
        <?php if ($c['telephone']): ?>
            <p><a class="lien lien-discret" href="tel:<?= e($c['telephone']) ?>">Tél. <?= e(\App\Core\Telephone::afficher($c['telephone'])) ?></a></p>
        <?php endif; ?>
        <form method="post" action="<?= e(url('gerant/commandes/' . (int) $c['id'] . '/statut')) ?>" class="commande-actions">
            <?= Csrf::champ() ?>
            <?php if (!$prete): ?>
                <button class="bouton bouton-principal" name="statut" value="prete">Valider : commande prête</button>
            <?php else: ?>
                <button class="bouton bouton-principal" name="statut" value="retiree">Remise et payée</button>
                <button class="bouton bouton-danger" name="statut" value="non_retiree">Non retirée</button>
            <?php endif; ?>
        </form>
    </li>
<?php };
?>
<main id="contenu" class="page page-gerant">
    <?php require __DIR__ . '/_entete.php'; ?>

    <?php /* RGAA 13.1 : la mise à jour automatique peut être mise en pause, et n'a lieu que si l'onglet est affiché */ ?>
    <div class="barre-actualiser" data-actualiser="30">
        <a class="lien" href="<?= e(url('gerant/commandes')) ?>">Actualiser</a>
        <button type="button" class="bouton bouton-secondaire bouton-pause" hidden aria-pressed="false" aria-label="Mettre en pause la mise à jour automatique">Mettre en pause</button>
    </div>

    <?php if ($nouvelle): ?>
        <p class="bandeau-nouvelle" role="status">Nouvelle commande à <?= e($nouvelle) ?></p>
    <?php endif; ?>
    <?php if ($message): ?>
        <p class="alerte alerte-succes" role="status"><?= e($message) ?></p>
    <?php endif; ?>

    <section aria-labelledby="titre-preparer">
        <h2 id="titre-preparer" class="titre-section-gerant">À préparer (<?= count($aPreparer) ?>)</h2>
        <?php if (!$aPreparer): ?>
            <p class="vide">Aucune commande à préparer. La liste se met à jour toute seule toutes les 30 secondes.</p>
        <?php else: ?>
            <ul class="grille-commandes" role="list"><?php foreach ($aPreparer as $c) { $carte($c, false); } ?></ul>
        <?php endif; ?>
    </section>

    <section aria-labelledby="titre-pretes">
        <h2 id="titre-pretes" class="titre-section-gerant">Prêtes à remettre (<?= count($pretes) ?>)</h2>
        <?php if (!$pretes): ?>
            <p class="vide">Aucune commande prête pour le moment.</p>
        <?php else: ?>
            <ul class="grille-commandes" role="list"><?php foreach ($pretes as $c) { $carte($c, true); } ?></ul>
        <?php endif; ?>
    </section>
</main>
