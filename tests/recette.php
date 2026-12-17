<?php
/**
 * Tests de recette : un test par critère d'acceptation (docs/04-specs-fonctionnelles.md).
 * Les identifiants R-01 à R-16 sont ceux du cahier de recette (docs/07-cahier-de-recette.md).
 * Plats de la base de départ : 1 Carri poulet 8 €, 2 Rougail saucisse 8 €, 3 Carri porc 8,50 €, 4 Carri poisson 9 €.
 */
declare(strict_types=1);

echo "\nRecette : critères d'acceptation des user stories\n";

test('R-01', 'US01', 'Le client voit les barquettes avec photo, nom, prix et description', function () {
    $html = (new Navigateur())->get('/')->corps;
    $plats = [1 => ['Carri poulet', '8,00 €'], 3 => ['Carri porc', '8,50 €'], 4 => ['Carri poisson', '9,00 €']];
    foreach ($plats as $id => [$nom, $prix]) {
        $carte = cartePlat($html, $id);
        contient($carte, '<img', "la carte « $nom »");
        contient($carte, $nom, "la carte « $nom »");
        contient($carte, $prix, "la carte « $nom »");
        contient($carte, 'riz, grains et rougail', "la carte « $nom »");
    }
    return '3 barquettes affichées avec photo, nom, prix et description';
});

test('R-02', 'US02', 'L\'allergène « Poisson » est affiché sous le carri poisson', function () {
    $carte = texte(cartePlat((new Navigateur())->get('/')->corps, 4));
    contient($carte, 'Allergènes : Poisson', 'la carte du carri poisson');
    return 'Mention « Allergènes : Poisson » visible';
});

test('R-03', 'US03', 'Une barquette épuisée est signalée et ne peut pas être ajoutée', function () {
    Banc::pdo()->exec('UPDATE barquette SET disponible = 0 WHERE id = 2');
    $client = new Navigateur();
    $carte = cartePlat($client->get('/')->corps, 2);
    contient($carte, 'Épuisé', 'la carte du rougail saucisse');
    absent($carte, 'bouton-plus', 'la carte du rougail saucisse');
    // Même en forçant l'envoi du formulaire, le serveur refuse (RG02)
    $client->post('/panier', ['plat' => 2, 'action' => 'ajouter']);
    contient(texte($client->page->corps), 'Rougail saucisse est épuisé aujourd’hui');
    $r = $client->get('/commande', false);
    verifier($r->redirection !== null, 'La sélection ne devrait contenir aucun plat.');
    return 'Badge « Épuisé », pas de bouton +, ajout refusé par le serveur';
});

test('R-04', 'US04', '2 carris poulet et 1 carri poisson : 3 barquettes et le total', function () {
    $client = new Navigateur();
    $client->choisir([1 => 2, 4 => 1]);
    $page = texte($client->get('/commande')->corps);
    contient($page, '2 × Carri poulet');
    contient($page, '1 × Carri poisson');
    contient($page, 'À payer en espèces 25,00 €');
    return 'Commande : 2 × Carri poulet, 1 × Carri poisson, total 25,00 €';
});

test('R-05', 'US05', 'Commande sans téléphone refusée, champ signalé', function () {
    $client = new Navigateur();
    $client->choisir([1 => 1]);
    $client->get('/commande');
    $r = $client->post('/commande', ['nom' => 'Técher', 'prenom' => 'Lucas', 'telephone' => '']);
    contient($r->corps, 'aria-invalid="true"', 'le champ téléphone');
    contient(texte($r->corps), 'Indiquez votre numéro de téléphone');
    $n = (int) Banc::pdo()->query('SELECT COUNT(*) FROM commande')->fetchColumn();
    verifier($n === 0, 'Aucune commande ne devrait être enregistrée.');
    return 'Message « Indiquez votre numéro de téléphone », aucune commande enregistrée';
});

test('R-06', 'US06a', 'Commande passée à 10h : récapitulatif, total en espèces, heure de retrait', function () {
    $page = texte((new Navigateur())->commander([1 => 2, 4 => 1], 'Técher', 'Lucas')->corps);
    contient($page, 'Votre commande est enregistrée');
    contient($page, 'Lucas Técher');
    contient($page, '2 × Carri poulet');
    contient($page, '25,00 €');
    contient($page, 'espèces');
    contient($page, '12h');
    return 'Récapitulatif, 25,00 € en espèces, retrait à 12h, nom à donner au comptoir';
});

test('R-07', 'US06b', 'À 11h45, commandes fermées avec l\'heure de réouverture', function () {
    $client = new Navigateur();
    $client->choisir([1 => 1]);             // sélection faite à 10h
    Banc::heure('11:45');
    $menu = texte($client->get('/')->corps);
    contient($menu, 'Les commandes sont fermées');
    contient($menu, 'Prochaine ouverture : aujourd’hui à 16h');
    $r = $client->post('/commande', ['nom' => 'Técher', 'prenom' => 'Lucas', 'telephone' => '0693275481']);
    contient(texte($r->corps), 'Les commandes sont fermées');
    $n = (int) Banc::pdo()->query('SELECT COUNT(*) FROM commande')->fetchColumn();
    verifier($n === 0, 'Aucune commande ne devrait être enregistrée après 11h30.');
    return 'Message « fermées, prochaine ouverture aujourd’hui à 16h », validation refusée';
});

test('R-08', 'US07', 'Un visiteur doit se connecter et ne voit aucune commande', function () {
    (new Navigateur())->commander([1 => 1], 'Técher', 'Lucas');
    $visiteur = new Navigateur();
    foreach (['/gerant/commandes', '/gerant/carte', '/gerant/plats/nouveau'] as $page) {
        $r = $visiteur->get($page, false);
        verifier($r->code === 302 && str_ends_with((string) $r->redirection, '/gerant/connexion'), "$page devrait renvoyer vers la connexion.");
        absent($r->corps, 'Técher', $page);
    }
    $visiteur->get('/gerant/connexion');
    $r = $visiteur->post('/gerant/connexion', ['identifiant' => GERANT, 'mot_de_passe' => 'mauvais-mot-de-passe']);
    contient(texte($r->corps), 'Identifiant ou mot de passe incorrect');
    $visiteur->connecterGerant();
    return 'Redirection vers la connexion, mauvais mot de passe refusé, bon mot de passe accepté';
});

test('R-09', 'US08a', 'Prix passé de 8 € à 8,50 € : affiché pour les nouvelles commandes', function () {
    (new Navigateur())->commander([1 => 1], 'Técher', 'Lucas');   // commande à 8 € avant le changement
    $gerant = new Navigateur();
    $gerant->connecterGerant();
    $gerant->get('/gerant/plats/1');
    $r = $gerant->post('/gerant/plats/1', [
        'nom' => 'Carri poulet', 'description' => 'Poulet au curcuma, riz, grains et rougail',
        'prix' => '8,50', 'allergenes[0]' => 9,
    ]);
    contient(texte($r->corps), 'Plat enregistré');
    contient(cartePlat((new Navigateur())->get('/')->corps, 1), '8,50 €', 'la carte du carri poulet');
    $ancien = (float) Banc::pdo()->query('SELECT total FROM commande')->fetchColumn();
    verifier(abs($ancien - 8.0) < 0.001, 'La commande déjà passée devrait rester à 8 € (RG11).');
    return 'Menu à 8,50 €, commande déjà passée toujours à 8,00 € (RG11)';
});

test('R-10', 'US08b', 'Fiche sans allergène renseigné : publication refusée', function () {
    $gerant = new Navigateur();
    $gerant->connecterGerant();
    $gerant->get('/gerant/plats/nouveau');
    $r = $gerant->post('/gerant/plats/nouveau', ['nom' => 'Civet zourites', 'description' => '', 'prix' => '10']);
    contient(texte($r->corps), 'Cochez au moins un allergène');
    $n = (int) Banc::pdo()->query("SELECT COUNT(*) FROM barquette WHERE nom = 'Civet zourites'")->fetchColumn();
    verifier($n === 0, 'Le plat ne devrait pas être enregistré.');
    return 'Message « Cochez au moins un allergène », plat non enregistré';
});

test('R-11', 'US08c', 'Les 14 allergènes et « Aucun allergène » sont proposés en cases à cocher', function () {
    $gerant = new Navigateur();
    $gerant->connecterGerant();
    $html = $gerant->get('/gerant/plats/nouveau')->corps;
    $n = preg_match_all('/type="checkbox" name="allergenes\[\]"/', $html);
    verifier($n === 14, "14 cases d'allergènes attendues, $n trouvées.");
    contient($html, 'name="aucun_allergene"');
    foreach (['Gluten', 'Crustacés', 'Œufs', 'Poisson', 'Arachides', 'Soja', 'Lait', 'Fruits à coque',
              'Céleri', 'Moutarde', 'Sésame', 'Sulfites', 'Lupin', 'Mollusques'] as $a) {
        contient($html, $a, 'le formulaire');
    }
    return '14 cases réglementaires et une case « Aucun allergène »';
});

test('R-12', 'US09', 'Carri poisson marqué épuisé : « Épuisé » côté client au rechargement', function () {
    $gerant = new Navigateur();
    $gerant->connecterGerant();
    $gerant->get('/gerant/carte');
    $gerant->post('/gerant/plats/4/disponibilite', ['disponible' => '0']);
    contient(texte(cartePlat((new Navigateur())->get('/')->corps, 4)), 'Épuisé', 'la carte du carri poisson');
    return 'Interrupteur sur « Épuisé », badge visible sur le menu client';
});

test('R-13', 'US10', '5 commandes du midi, de la plus ancienne à la plus récente', function () {
    $clients = [['Técher', 'Lucas'], ['Payet', 'Jean-Luc'], ['Hoarau', 'Marie'], ['Grondin', 'Kévin'], ['Fontaine', 'Léa']];
    foreach ($clients as [$nom, $prenom]) {
        (new Navigateur())->commander([1 => 1, 4 => 1], $nom, $prenom, '0692 12 34 56');
    }
    // Heures de commande dans le désordre par rapport à la saisie : Léa la plus ancienne, Lucas la plus récente
    $heures = ['Técher' => '10:05', 'Payet' => '10:04', 'Hoarau' => '10:03', 'Grondin' => '10:02', 'Fontaine' => '10:01'];
    $maj = Banc::pdo()->prepare('UPDATE commande SET date_commande = ? WHERE nom_client = ?');
    foreach ($heures as $nom => $h) {
        $maj->execute([date('Y-m-d') . " $h:00", $nom]);
    }
    $gerant = new Navigateur();
    $gerant->connecterGerant();
    $page = texte($gerant->get('/gerant/commandes')->corps);
    contient($page, 'À préparer (5)');
    $positions = [];
    foreach (['Léa Fontaine', 'Kévin Grondin', 'Marie Hoarau', 'Jean-Luc Payet', 'Lucas Técher'] as $nom) {
        $p = mb_strpos($page, $nom);
        verifier($p !== false, "La commande de $nom n'est pas affichée.");
        $positions[] = $p;
    }
    $tri = $positions;
    sort($tri);
    verifier($tri === $positions, 'Les commandes ne sont pas de la plus ancienne à la plus récente.');
    contient($page, 'Tél. 0692 12 34 56');
    contient($page, '1 × Carri poulet, 1 × Carri poisson');
    return '5 commandes dans l\'ordre d\'arrivée avec nom, prénom, téléphone et barquettes';
});

/** Crée une commande et renvoie son id (outil des tests R-14 à R-16). */
function commandeDe(string $nom, string $prenom): int
{
    (new Navigateur())->commander([1 => 1], $nom, $prenom);
    return (int) Banc::pdo()->query('SELECT MAX(id) FROM commande')->fetchColumn();
}

function statutDe(int $id): string
{
    return (string) Banc::pdo()->query("SELECT statut FROM commande WHERE id = $id")->fetchColumn();
}

test('R-14', 'US11', 'Valider la commande de Lucas Técher : « Prête : à remettre à Lucas Técher »', function () {
    $id = commandeDe('Técher', 'Lucas');
    $gerant = new Navigateur();
    $gerant->connecterGerant();
    $r = $gerant->post("/gerant/commandes/$id/statut", ['statut' => 'prete']);
    $page = texte($r->corps);
    contient($page, 'Prête : à remettre à Lucas Técher');
    contient($page, 'Prêtes à remettre (1)');
    verifier(statutDe($id) === 'prete', 'Le statut devrait être « prete ».');
    return 'Message affiché, commande dans « Prêtes à remettre »';
});

test('R-15', 'US12', 'Commande de Jean-Luc Payet remise et payée : statut « retirée »', function () {
    $id = commandeDe('Payet', 'Jean-Luc');
    $gerant = new Navigateur();
    $gerant->connecterGerant();
    $gerant->post("/gerant/commandes/$id/statut", ['statut' => 'prete']);
    $page = texte($gerant->post("/gerant/commandes/$id/statut", ['statut' => 'retiree'])->corps);
    contient($page, 'Commande remise et payée');
    absent($page, 'Jean-Luc Payet', 'la liste des commandes');
    verifier(statutDe($id) === 'retiree', 'Le statut devrait être « retiree ».');
    return 'La commande quitte la liste, statut « retirée »';
});

test('R-16', 'US13', 'Commande prête non retirée : statut « non retirée »', function () {
    $id = commandeDe('Hoarau', 'Marie');
    $gerant = new Navigateur();
    $gerant->connecterGerant();
    $gerant->post("/gerant/commandes/$id/statut", ['statut' => 'prete']);
    $page = texte($gerant->post("/gerant/commandes/$id/statut", ['statut' => 'non_retiree'])->corps);
    contient($page, 'Commande marquée non retirée');
    absent($page, 'Marie Hoarau', 'la liste des commandes');
    verifier(statutDe($id) === 'non_retiree', 'Le statut devrait être « non_retiree ».');
    return 'La commande quitte la liste, statut « non retirée »';
});
