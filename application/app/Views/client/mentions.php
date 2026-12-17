<?php
/**
 * C4 Mentions légales et vos données.
 * RGPD : responsable du traitement, finalité, base légale, destinataires, durée de conservation,
 * hébergement, cookies et droits des personnes (articles 13 et 15 à 21 du RGPD).
 */
$jours = (int) config('conservation_jours', 30);
?>
<main id="contenu" class="page page-etroite">
    <div class="entete-page">
        <a class="lien lien-retour" href="<?= e(url('')) ?>">Retour au menu</a>
        <h1 class="titre-page">Mentions légales et vos données</h1>
    </div>
    <section class="carte-blanche texte-long">
        <h2>Éditeur</h2>
        <p><?= e(config('editeur.nom')) ?>, <?= e(config('editeur.adresse')) ?>. <?= e(config('editeur.siret')) ?>. Téléphone : <?= e(config('editeur.telephone')) ?>.</p>

        <h2>Hébergeur</h2>
        <p>InfinityFree (Pays-Bas). Le site est stocké sur les serveurs de son partenaire iFastNet Ltd, au Royaume-Uni, pays reconnu par l’Union européenne comme protégeant les données personnelles.</p>

        <h2>Vos données personnelles</h2>
        <p><strong>Responsable :</strong> <?= e(config('editeur.nom')) ?>, joignable au comptoir ou au <?= e(config('editeur.telephone')) ?>.</p>
        <p><strong>Données collectées :</strong> votre nom, votre prénom et votre numéro de téléphone, avec les barquettes commandées. Rien d’autre : pas de compte, pas d’adresse e-mail, pas de paiement en ligne.</p>
        <p><strong>Pourquoi :</strong> préparer votre commande, vous la remettre au comptoir et vous appeler en cas de souci (plat épuisé, retard). Ces données sont nécessaires à la commande que vous passez.</p>
        <p><strong>Qui les voit :</strong> seulement le gérant du snack. Elles ne sont jamais revendues, ni transmises, ni utilisées pour de la publicité.</p>
        <p><strong>Combien de temps :</strong> elles sont effacées automatiquement <?= $jours ?> jours après la commande.</p>

        <h2>Cookies</h2>
        <p>Le site n’utilise aucun cookie publicitaire ni de mesure d’audience, et ne charge aucun service extérieur. Un cookie technique garde votre sélection de plats pendant la visite. Si vous cochez « Mémoriser mes coordonnées », votre nom, votre prénom et votre téléphone sont gardés sur votre appareil pendant 6 mois, et nulle part ailleurs. Vous pouvez les effacer à tout moment avec « Oublier mes coordonnées sur cet appareil ».</p>

        <h2>Vos droits</h2>
        <p>Vous pouvez consulter, corriger ou faire supprimer vos données, et vous opposer à leur utilisation : demandez au comptoir ou appelez le snack. Une réponse vous est donnée sous un mois au plus. Si vous estimez que vos droits ne sont pas respectés, vous pouvez adresser une réclamation à la CNIL (cnil.fr).</p>
    </section>
</main>
