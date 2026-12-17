<?php
/**
 * C3 Confirmation. US06a : récapitulatif des barquettes, total à payer en espèces (RG07),
 * heure de retrait (RG09) et nom à donner au comptoir, sans numéro de commande (RG12).
 */
?>
<main id="contenu" class="page page-etroite page-centree page-confirmation">
    <section class="carte-blanche carte-confirmation" aria-labelledby="titre-conf">
        <h1 id="titre-conf" class="confirmation-titre" role="status">Votre commande est enregistrée.</h1>
        <p class="sous-titre">Au comptoir, donnez votre nom</p>
        <p class="nom-comptoir"><?= e($commande['prenom_client'] . ' ' . $commande['nom_client']) ?></p>
        <ul class="liste-lignes" role="list">
            <?php foreach ($commande['lignes'] as $l): ?>
                <li><span><?= (int) $l['quantite'] ?> × <?= e($l['nom_plat']) ?></span></li>
            <?php endforeach; ?>
        </ul>
        <p class="ligne-total"><span>À payer en espèces</span><strong><?= e(prix((float) $commande['total'])) ?></strong></p>
        <p class="ligne-info"><span>Retrait</span><strong>dès <?= e($retrait) ?>, au comptoir</strong></p>
    </section>
    <a class="bouton bouton-secondaire" href="<?= e(url('')) ?>">Retour au menu</a>
</main>
