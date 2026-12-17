<?php
/** Premier passage : création du compte gérant (US07). Mot de passe de 10 caractères au moins. */
use App\Core\Csrf;

$err = fn (string $c) => $erreurs[$c] ?? null;
?>
<main id="contenu" class="page page-etroite page-centree">
    <section class="carte-blanche" aria-labelledby="titre-install">
        <h1 id="titre-install" class="titre-page">Créer le compte gérant</h1>
        <p class="sous-titre">Cette page ne s’affiche qu’une fois, tant qu’aucun compte n’existe.</p>
        <form method="post" action="<?= e(url('gerant/connexion')) ?>" novalidate>
            <?= Csrf::champ() ?>
            <?php foreach ([
                'identifiant'  => ['Identifiant', 'text', 'username', 'De 3 à 40 caractères, sans espace.'],
                'mot_de_passe' => ['Mot de passe', 'password', 'new-password', 'Au moins 10 caractères.'],
                'confirmation' => ['Confirmer le mot de passe', 'password', 'new-password', ''],
            ] as $champ => [$libelle, $type, $auto, $aide]): ?>
                <div class="champ<?= $err($champ) ? ' champ-erreur' : '' ?>">
                    <label for="<?= $champ ?>"><?= $libelle ?></label>
                    <input id="<?= $champ ?>" name="<?= $champ ?>" type="<?= $type ?>" autocomplete="<?= $auto ?>" required
                           <?= $aide ? 'aria-describedby="aide-' . $champ . '"' : '' ?> <?= $err($champ) ? 'aria-invalid="true"' : '' ?>
                           value="<?= $champ === 'identifiant' ? e($identifiant) : '' ?>">
                    <?php if ($aide): ?><p id="aide-<?= $champ ?>" class="aide"><?= $aide ?></p><?php endif; ?>
                    <?php if ($err($champ)): ?><p class="message-erreur"><?= e($err($champ)) ?></p><?php endif; ?>
                </div>
            <?php endforeach; ?>
            <label class="case"><input type="checkbox" name="rester_connecte" value="1"> Rester connecté sur cet appareil</label>
            <button class="bouton bouton-principal">Créer le compte</button>
        </form>
    </section>
</main>
