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

        <h2>Vos données</h2>
        <p>Votre nom, votre prénom et votre numéro de téléphone servent uniquement à préparer et à remettre votre commande. Ils ne sont jamais revendus ni utilisés pour de la publicité. Ils sont effacés <?= (int) config('conservation_jours', 30) ?> jours après la commande. </p>

        <h2>Cookies</h2>
        <p>Le site n’utilise aucun cookie publicitaire ni de mesure d’audience. Un cookie technique garde votre sélection de plats pendant la visite. Si vous cochez « Mémoriser mes coordonnées », votre nom, votre prénom et votre téléphone sont gardés sur votre appareil pendant 6 mois, et nulle part ailleurs. Vous pouvez les effacer à tout moment avec « Oublier mes coordonnées sur cet appareil ».</p>

        <h2>Vos droits</h2>
        <p>Vous pouvez consulter, corriger ou supprimer vos données : demandez au comptoir ou appelez le snack.</p>
    </section>
</main>
