<?php
/**
 * Tests complémentaires : règles de gestion, RGPD, sécurité, accessibilité (RGAA) et éco-conception.
 * Ils protègent l'application contre les régressions sur ce que les critères d'acceptation ne couvrent pas.
 */
declare(strict_types=1);

require_once RACINE . '/application/app/Core/Telephone.php';

use App\Core\Telephone;

echo "\nRègles de gestion\n";

test('T-01', 'RG01', 'Créneaux de commande : 9h à 11h30 et 16h à 18h30', function () {
    $attendus = ['08:59' => false, '09:00' => true, '11:30' => true, '11:31' => false, '15:59' => false,
                 '16:00' => true, '18:30' => true, '18:31' => false, '21:00' => false];
    foreach ($attendus as $heure => $ouvert) {
        Banc::heure($heure);
        $ferme = str_contains((new Navigateur())->get('/')->corps, 'Les commandes sont fermées');
        verifier($ferme !== $ouvert, "À $heure, les commandes devraient être " . ($ouvert ? 'ouvertes' : 'fermées') . '.');
    }
    Banc::heure('21:00');
    contient(texte((new Navigateur())->get('/')->corps), 'Prochaine ouverture : demain à 9h');
    return '9 horaires vérifiés, réouverture « demain à 9h » le soir';
});

test('T-02', 'RG03', 'Téléphone : formats acceptés, ramenés à 10 chiffres', function () {
    $valides = ['0693 27 54 81' => '0693275481', '0693.27.54.81' => '0693275481', '0693-27-54-81' => '0693275481',
                '+262 693 27 54 81' => '0693275481', '00262693275481' => '0693275481', '+33 6 12 34 56 78' => '0612345678',
                '0262 41 22 33' => '0262412233'];
    foreach ($valides as $saisie => $attendu) {
        verifier(Telephone::normaliser($saisie) === $attendu, "« $saisie » devrait donner $attendu.");
    }
    return count($valides) . ' formats acceptés';
});

test('T-03', 'RG03', 'Téléphone : saisies refusées avec un message précis', function () {
    $refuses = ['069327548' => 'Il manque 1 chiffre', '06932754811' => '1 chiffre en trop', '0693 2A 54 81' => 'que des chiffres',
                '+44 20 7946 0958' => 'Seuls les numéros', '1693275481' => 'commencer par 0', '' => 'Indiquez votre numéro'];
    foreach ($refuses as $saisie => $message) {
        verifier(Telephone::normaliser((string) $saisie) === null, "« $saisie » devrait être refusé.");
        contient(Telephone::erreur((string) $saisie), $message, "le message pour « $saisie »");
    }
    $client = new Navigateur();
    $client->commander([1 => 1], 'Técher', 'Lucas', '+262 693 27 54 81');
    $tel = Banc::pdo()->query('SELECT telephone FROM commande')->fetchColumn();
    verifier($tel === '0693275481', 'Le numéro devrait être enregistré sur 10 chiffres.');
    return count($refuses) . ' saisies refusées, numéro enregistré sous la forme 0693275481';
});

test('T-04', 'RG04', 'Sans barquette, impossible d\'ouvrir « Ma commande »', function () {
    $r = (new Navigateur())->get('/commande', false);
    verifier($r->code === 302, 'Une sélection vide devrait renvoyer au menu.');
    return 'Renvoi vers le menu';
});

test('T-05', 'RG13', 'Le gérant voit le total de chaque commande, sans total général', function () {
    (new Navigateur())->commander([1 => 2, 4 => 1], 'Técher', 'Lucas');
    (new Navigateur())->commander([3 => 1], 'Payet', 'Jean-Luc');
    $gerant = new Navigateur();
    $gerant->connecterGerant();
    $page = texte($gerant->get('/gerant/commandes')->corps);
    contient($page, '25,00 €');
    contient($page, '8,50 €');
    absent($page, '33,50 €', 'la liste des commandes');
    return 'Totaux 25,00 € et 8,50 €, aucun total général';
});

test('T-06', 'RG14', 'Statuts dans l\'ordre : impossible de passer directement à « retirée »', function () {
    $id = commandeDe('Técher', 'Lucas');
    $gerant = new Navigateur();
    $gerant->connecterGerant();
    $page = texte($gerant->post("/gerant/commandes/$id/statut", ['statut' => 'retiree'])->corps);
    contient($page, 'Cette commande a déjà été traitée');
    verifier(statutDe($id) === 'en_attente', 'Le statut ne devrait pas changer.');
    $gerant->post("/gerant/commandes/$id/statut", ['statut' => 'prete']);
    $gerant->post("/gerant/commandes/$id/statut", ['statut' => 'retiree']);
    $gerant->post("/gerant/commandes/$id/statut", ['statut' => 'non_retiree']);
    verifier(statutDe($id) === 'retiree', 'Une commande retirée ne devrait plus changer.');
    return 'Saut de statut refusé, statut final non modifiable';
});

test('T-07', 'US08', 'Plat supprimé : absent du menu, commandes passées gardées', function () {
    (new Navigateur())->commander([3 => 1], 'Técher', 'Lucas');
    $gerant = new Navigateur();
    $gerant->connecterGerant();
    $gerant->get('/gerant/carte');
    contient(texte($gerant->post('/gerant/plats/3/retirer')->corps), 'Plat supprimé de la carte');
    absent((new Navigateur())->get('/')->corps, 'Carri porc', 'le menu');
    contient(texte($gerant->get('/gerant/commandes')->corps), '1 × Carri porc');
    return 'Plat retiré du menu, commande existante intacte';
});

test('T-08', 'Démo', 'Mode démonstration : commandes ouvertes à toute heure, puis coupées', function () {
    Banc::heure('21:00');
    $gerant = new Navigateur();
    $gerant->connecterGerant();
    $gerant->get('/gerant/carte');
    $gerant->post('/gerant/demonstration', ['actif' => '1']);
    $page = texte((new Navigateur())->commander([1 => 1], 'Técher', 'Lucas')->corps);
    contient($page, 'Votre commande est enregistrée');
    $gerant->post('/gerant/demonstration', ['actif' => '0']);
    contient((new Navigateur())->get('/')->corps, 'Les commandes sont fermées');
    return 'Commande possible à 21h en mode démonstration, fermée une fois coupé';
});

echo "\nRGPD\n";

test('T-09', 'RG10, RGPD', 'Coordonnées effacées après 30 jours', function () {
    $pdo = Banc::pdo();
    $pdo->exec("INSERT INTO commande (date_commande, service, nom_client, prenom_client, telephone, total, statut)
                VALUES ('" . date('Y-m-d H:i:s', strtotime('-31 days')) . "', 'midi', 'Ancien', 'Client', '0693000000', 8, 'retiree'),
                       ('" . date('Y-m-d H:i:s', strtotime('-29 days')) . "', 'midi', 'Recent', 'Client', '0693111111', 8, 'retiree')");
    $gerant = new Navigateur();
    $gerant->connecterGerant();
    $lignes = $pdo->query('SELECT nom_client, telephone FROM commande ORDER BY id')->fetchAll();
    verifier($lignes[0]['telephone'] === '' && $lignes[0]['nom_client'] === 'Client', 'La commande de 31 jours devrait être anonymisée.');
    verifier($lignes[1]['telephone'] === '0693111111', 'La commande de 29 jours devrait être gardée.');
    return 'Commande de 31 jours anonymisée, commande de 29 jours intacte';
});

test('T-10', 'RGPD', 'Cookie de coordonnées seulement si la case est cochée, et effaçable', function () {
    $sans = new Navigateur();
    $sans->commander([1 => 1], 'Técher', 'Lucas');
    verifier($sans->cookie('snack_coordonnees') === null, 'Aucun cookie de coordonnées ne devrait être posé sans accord.');

    $avec = new Navigateur();
    $avec->choisir([1 => 1]);
    $avec->get('/commande');
    $avec->post('/commande', ['nom' => 'Técher', 'prenom' => 'Lucas', 'telephone' => '0693275481', 'memoriser' => '1']);
    verifier((string) $avec->cookie('snack_coordonnees') !== '', 'Le cookie devrait être posé quand la case est cochée.');
    $avec->choisir([1 => 1]);
    contient($avec->get('/commande')->corps, 'value="Técher"', 'le formulaire prérempli');
    $avec->post('/oublier-coordonnees');
    verifier((string) $avec->cookie('snack_coordonnees') === '', 'Le cookie devrait être effacé.');
    return 'Pas de cookie sans accord, formulaire prérempli avec accord, effacement possible';
});

test('T-11', 'RGPD', 'Mentions légales : responsable, finalité, durée, droits et CNIL', function () {
    $page = texte((new Navigateur())->get('/mentions-legales')->corps);
    foreach (['Responsable', 'Pourquoi', 'Qui les voit', '30 jours', 'Vos droits', 'CNIL', 'aucun cookie publicitaire'] as $mot) {
        contient($page, $mot, 'les mentions légales');
    }
    return 'Informations obligatoires présentes';
});

echo "\nSécurité\n";

test('T-12', 'Sécurité', 'Formulaire sans jeton anti-CSRF refusé', function () {
    $client = new Navigateur();
    $client->choisir([1 => 1]);
    $r = $client->post('/commande', ['nom' => 'Técher', 'prenom' => 'Lucas', 'telephone' => '0693275481'], true, false);
    verifier($r->code === 400, "Code 400 attendu, {$r->code} reçu.");
    return 'Réponse 400 « Formulaire expiré »';
});

test('T-13', 'Sécurité', 'Code HTML saisi par un client affiché comme du texte (XSS)', function () {
    (new Navigateur())->commander([1 => 1], '<script>alert(1)</script>', 'Lucas');
    $gerant = new Navigateur();
    $gerant->connecterGerant();
    $html = $gerant->get('/gerant/commandes')->corps;
    absent($html, '<script>alert(1)</script>', 'la liste des commandes');
    contient($html, '&lt;script&gt;alert(1)&lt;/script&gt;', 'la liste des commandes');
    return 'Balise échappée';
});

test('T-14', 'Sécurité', 'Un fichier PHP envoyé comme photo est refusé', function () {
    $fichier = Banc::$dossier . '/piege.jpg';
    file_put_contents($fichier, '<?php echo "pirate"; ?>');
    $gerant = new Navigateur();
    $gerant->connecterGerant();
    $gerant->get('/gerant/plats/1');
    $r = $gerant->post('/gerant/plats/1', [
        'nom' => 'Carri poulet', 'prix' => '8', 'allergenes[0]' => 9,
        'photo' => new CURLFile($fichier, 'image/jpeg', 'piege.jpg'),
    ]);
    contient(texte($r->corps), 'Format accepté : JPEG, PNG ou WebP');
    return 'Envoi refusé malgré l\'extension .jpg';
});

test('T-15', 'Sécurité', 'Mots de passe : 5 essais, puis attente de 5 minutes', function () {
    $pirate = new Navigateur();
    $pirate->get('/gerant/connexion');
    for ($i = 0; $i < 5; $i++) {
        $pirate->post('/gerant/connexion', ['identifiant' => GERANT, 'mot_de_passe' => "essai$i"]);
    }
    $r = $pirate->post('/gerant/connexion', ['identifiant' => GERANT, 'mot_de_passe' => MOT_DE_PASSE]);
    contient(texte($r->corps), 'Trop d’essais');
    $hache = (string) Banc::pdo()->query('SELECT mot_de_passe_hache FROM gerant')->fetchColumn();
    verifier(str_starts_with($hache, '$2y$') || str_starts_with($hache, '$argon'), 'Le mot de passe devrait être haché.');
    return 'Sixième essai bloqué, mot de passe stocké haché';
});

test('T-16', 'US07', '« Rester connecté » : connexion gardée, cookie falsifié refusé', function () {
    $gerant = new Navigateur();
    $gerant->get('/gerant/connexion');
    $gerant->post('/gerant/connexion', ['identifiant' => GERANT, 'mot_de_passe' => MOT_DE_PASSE, 'rester_connecte' => '1']);
    $jeton = (string) $gerant->cookie('snack_espace');
    verifier($jeton !== '', 'Le cookie « Rester connecté » devrait être posé.');

    $retour = new Navigateur();
    $retour->poserCookie('snack_espace', $jeton);
    verifier($retour->get('/gerant/commandes', false)->code === 200, 'Le gérant devrait rester connecté.');

    $faux = new Navigateur();
    $faux->poserCookie('snack_espace', substr($jeton, 0, -1) . (str_ends_with($jeton, '0') ? '1' : '0'));
    verifier($faux->get('/gerant/commandes', false)->code === 302, 'Un cookie modifié devrait être refusé.');
    return 'Connexion gardée sur l\'appareil, jeton modifié refusé';
});

echo "\nAccessibilité (RGAA)\n";

/** Pages à contrôler, avec le navigateur qui y a accès. */
function pagesAControler(): array
{
    $client = new Navigateur();
    $client->choisir([1 => 1]);
    $pages = ['Menu' => $client->get('/')->corps, 'Ma commande' => $client->get('/commande')->corps];
    $client->post('/commande', ['nom' => 'Técher', 'prenom' => 'Lucas', 'telephone' => '0693275481']);
    $pages['Confirmation'] = $client->page->corps;
    $pages['Mentions légales'] = $client->get('/mentions-legales')->corps;
    $gerant = new Navigateur();
    $pages['Connexion'] = $gerant->get('/gerant/connexion')->corps;
    $gerant->connecterGerant();
    $pages['Commandes'] = $gerant->get('/gerant/commandes')->corps;
    $pages['Ma carte'] = $gerant->get('/gerant/carte')->corps;
    $pages['Modifier un plat'] = $gerant->get('/gerant/plats/1')->corps;
    $pages['Ajouter un plat'] = $gerant->get('/gerant/plats/nouveau')->corps;
    return $pages;
}

test('T-17', 'RGAA', 'Langue, titre, lien d\'évitement et un seul titre principal sur chaque page', function () {
    $titres = [];
    foreach (pagesAControler() as $nom => $html) {
        contient($html, '<html lang="fr">', "la page $nom");
        verifier((bool) preg_match('#<title>([^<]+)</title>#', $html, $m) && trim($m[1]) !== '', "Titre absent sur $nom.");
        $titres[] = $m[1];
        contient($html, 'href="#contenu"', "la page $nom");
        contient($html, 'id="contenu"', "la page $nom");
        verifier(preg_match_all('/<h1\b/', $html) === 1, "Un seul titre h1 attendu sur $nom.");
    }
    verifier(count(array_unique($titres)) === count($titres), 'Chaque page devrait avoir un titre différent.');
    return count($titres) . ' pages conformes (RGAA 8.3, 8.5, 9.1, 12.7)';
});

test('T-18', 'RGAA', 'Images avec alternative, champs avec étiquette, boutons nommés', function () {
    foreach (pagesAControler() as $nom => $html) {
        preg_match_all('/<img\b[^>]*>/', $html, $imgs);
        foreach ($imgs[0] as $img) {
            verifier(str_contains($img, 'alt='), "Image sans attribut alt sur $nom.");
        }
        preg_match_all('/<input\b[^>]*>|<textarea\b[^>]*>/', $html, $champs);
        foreach ($champs[0] as $champ) {
            if (str_contains($champ, 'type="hidden"')) {
                continue;
            }
            $id = preg_match('/id="([^"]+)"/', $champ, $m) ? $m[1] : null;
            $etiquete = ($id && str_contains($html, 'for="' . $id . '"')) || str_contains($champ, 'aria-label');
            if (!$etiquete) {
                // Case à cocher placée dans son étiquette : <label><input …> Texte</label>
                $etiquete = (bool) preg_match('#<label[^>]*>\s*' . preg_quote($champ, '#') . '#', $html);
            }
            verifier($etiquete, "Champ sans étiquette sur $nom : $champ");
        }
        preg_match_all('#<button\b([^>]*)>(.*?)</button>#s', $html, $boutons, PREG_SET_ORDER);
        foreach ($boutons as $b) {
            verifier(trim(strip_tags($b[2])) !== '' || str_contains($b[1], 'aria-label'), "Bouton sans nom sur $nom.");
        }
    }
    return 'Toutes les images, tous les champs et tous les boutons sont nommés (RGAA 1.1, 11.1, 11.9)';
});

test('T-19', 'RGAA', 'Mise à jour automatique des commandes : pas de rechargement imposé, bouton pause', function () {
    foreach (pagesAControler() as $nom => $html) {
        absent($html, 'http-equiv="refresh"', "la page $nom");
    }
    $gerant = new Navigateur();
    $gerant->connecterGerant();
    $html = $gerant->get('/gerant/commandes')->corps;
    contient($html, 'Mettre en pause la mise à jour');
    contient($html, '>Actualiser</a>');
    return 'Aucun meta refresh, bouton pause et lien « Actualiser » (RGAA 13.1)';
});

test('T-20', 'RGAA', 'Erreurs de saisie reliées à leur champ', function () {
    $client = new Navigateur();
    $client->choisir([1 => 1]);
    $client->get('/commande');
    $html = $client->post('/commande', ['nom' => '', 'prenom' => '', 'telephone' => '12'])->corps;
    foreach (['nom', 'prenom', 'telephone'] as $champ) {
        verifier((bool) preg_match('/id="' . $champ . '"[^>]*aria-describedby="[^"]*erreur-' . $champ . '/s', $html), "Le champ $champ n'est pas relié à son message d'erreur.");
        contient($html, 'id="erreur-' . $champ . '"', "le message du champ $champ");
    }
    return 'Chaque message d\'erreur est annoncé avec son champ (RGAA 11.10)';
});

echo "\nÉco-conception\n";

test('T-21', 'Éco', 'Menu : moins de 500 Ko, moins de 15 requêtes, aucune ressource externe', function () {
    $html = (new Navigateur())->get('/')->corps;
    preg_match_all('/(?:src|href)="([^"#]+)"/', $html, $liens);
    $ressources = [];
    foreach ($liens[1] as $lien) {
        verifier(!preg_match('#^(https?:)?//#', $lien), "Ressource externe chargée : $lien");
        $chemin = (string) parse_url($lien, PHP_URL_PATH);
        if (preg_match('/\.(css|js|jpg|png|svg|ico)$/', $chemin)) {
            $ressources[$chemin] = true;
        }
    }
    $css = (string) file_get_contents(RACINE . '/application/assets/css/style.css');
    preg_match_all('/url\(\.\.\/img\/([^)]+)\)/', $css, $fonds);
    foreach ($fonds[1] as $f) {
        $ressources['/assets/img/' . $f] = true;
    }
    unset($ressources['/manifest.webmanifest'], $ressources['/assets/img/icone-192.png'], $ressources['/apple-touch-icon.png']);
    $poids = strlen($html);
    foreach (array_keys($ressources) as $chemin) {
        $fichier = RACINE . '/application' . $chemin;
        verifier(is_file($fichier), "Fichier introuvable : $chemin");
        $poids += filesize($fichier);
    }
    $requetes = count($ressources) + 1;
    $ko = (int) round($poids / 1024);
    verifier($ko < 500, "Le menu pèse $ko Ko (limite 500 Ko).");
    verifier($requetes < 15, "Le menu fait $requetes requêtes (limite 15).");
    return "Menu : $ko Ko en $requetes requêtes, sans ressource externe";
});

test('T-22', 'Éco', 'Images légères et police du système', function () {
    foreach (glob(RACINE . '/application/assets/img/plats/*.jpg') ?: [] as $photo) {
        [$largeur] = getimagesize($photo);
        verifier($largeur <= 640, basename($photo) . " fait $largeur px de large (640 au plus).");
        verifier(filesize($photo) < 80 * 1024, basename($photo) . ' dépasse 80 Ko.');
    }
    $css = (string) file_get_contents(RACINE . '/application/assets/css/style.css');
    absent($css, '@font-face', 'la feuille de style');
    $htaccess = (string) file_get_contents(RACINE . '/application/.htaccess');
    contient($htaccess, 'mod_deflate', 'le .htaccess');
    contient($htaccess, 'mod_expires', 'le .htaccess');
    return 'Photos de 640 px et moins de 80 Ko, aucune police téléchargée, compression et cache activés';
});
