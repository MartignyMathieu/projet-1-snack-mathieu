<?php
/**
 * G1 Connexion à l'Espace Ti-Payet. US07 et RG08 : identifiant et mot de passe obligatoires.
 * RGPD : « Rester connecté » décoché par défaut.
 */
use App\Core\Csrf;
?>
<main id="contenu" class="page page-etroite page-centree">
    <section class="carte-blanche" aria-labelledby="titre-connexion">
        <h1 id="titre-connexion" class="titre-page">Espace Ti-Payet</h1>
        <?php if (!empty($erreurs['general'])): ?>
            <p class="alerte alerte-erreur" role="alert"><?= e($erreurs['general']) ?></p>
        <?php endif; ?>
        <form method="post" action="<?= e(url('gerant/connexion')) ?>">
            <?= Csrf::champ() ?>
            <div class="champ">
                <label for="identifiant">Identifiant</label>
                <input id="identifiant" name="identifiant" autocomplete="username" required value="<?= e($identifiant) ?>">
            </div>
            <div class="champ">
                <label for="mot_de_passe">Mot de passe</label>
                <input id="mot_de_passe" name="mot_de_passe" type="password" autocomplete="current-password" required>
            </div>
            <label class="case"><input type="checkbox" name="rester_connecte" value="1"> Rester connecté sur cet appareil</label>
            <button class="bouton bouton-principal">Se connecter</button>
        </form>
    </section>
    <p class="lien-sous-carte"><a class="lien" href="<?= e(url('')) ?>">Retour au menu</a></p>
</main>
