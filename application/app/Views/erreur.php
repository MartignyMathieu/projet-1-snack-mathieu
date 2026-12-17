<?php /* Page d'erreur simple : page introuvable, formulaire expiré, base indisponible. */ ?>
<main id="contenu" class="page page-etroite page-centree">
    <h1><?= e($titre) ?></h1>
    <p><?= e($message) ?></p>
    <p><a class="lien" href="<?= e(url('')) ?>">Retour au menu</a></p>
</main>
