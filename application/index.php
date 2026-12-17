<?php
declare(strict_types=1);

// DIAGNOSTIC TEMPORAIRE erreur 500 : à retirer
ini_set('display_errors', '1');
error_reporting(E_ALL);

// Point d'entrée unique de l'application Snack Ti-Payet : chaque adresse mène à une action de contrôleur.
require __DIR__ . '/app/bootstrap.php';

use App\Controllers\ClientController as Client;
use App\Controllers\GerantController as Gerant;
use App\Core\Router;
use App\Core\View;

$r = new Router();

// Parcours client, sans compte (US01 à US06)
$r->get('/', [Client::class, 'menu']);                                   // C1 Menu du jour : US01, US02, US03
$r->post('/panier', [Client::class, 'panier']);                          // Boutons + et − : US04
$r->get('/commande', fn () => Client::commande());                        // C2 Ma commande : US04, US05
$r->post('/commande', [Client::class, 'valider']);                       // Validation : US05, US06
$r->post('/oublier-coordonnees', [Client::class, 'oublier']);            // RGPD : effacer le cookie
$r->get('/confirmation', [Client::class, 'confirmation']);               // C3 Confirmation : US06
$r->get('/mentions-legales', [Client::class, 'mentions']);               // C4 Mentions légales et RGPD

// Espace Ti-Payet, réservé au gérant (US07 à US13)
$r->get('/gerant', fn () => rediriger('gerant/commandes'));
$r->get('/gerant/connexion', fn () => Gerant::connexion());               // G1 Connexion : US07
$r->post('/gerant/connexion', [Gerant::class, 'connexionPost']);
$r->post('/gerant/deconnexion', [Gerant::class, 'deconnexion']);
$r->get('/gerant/commandes', [Gerant::class, 'commandes']);              // G2 Commandes : US10
$r->post('/gerant/commandes/{id}/statut', [Gerant::class, 'statut']);    // US11, US12, US13
$r->get('/gerant/carte', [Gerant::class, 'carte']);                      // G3 Ma carte : US08, US09
$r->post('/gerant/demonstration', [Gerant::class, 'demonstration']);
$r->post('/gerant/plats/{id}/disponibilite', [Gerant::class, 'disponibilite']); // US09
$r->get('/gerant/plats/nouveau', [Gerant::class, 'nouveau']);            // G5 Ajouter un plat : US08
$r->post('/gerant/plats/nouveau', fn () => Gerant::enregistrer());
$r->get('/gerant/plats/{id}', [Gerant::class, 'modifier']);              // G4 Modifier un plat : US08
$r->post('/gerant/plats/{id}', [Gerant::class, 'enregistrer']);
$r->post('/gerant/plats/{id}/retirer', [Gerant::class, 'retirer']);      // US08 : supprimer de la carte

try {
    $r->traiter($_SERVER['REQUEST_METHOD'] ?? 'GET', $_SERVER['REQUEST_URI'] ?? '/');
} catch (PDOException $ex) {
    // Base indisponible : message clair pour l'utilisateur, détail technique seulement dans le journal du serveur
    error_log($ex->getMessage());
    http_response_code(500);
    View::afficher('erreur', [
        'titre'   => 'Service momentanément indisponible',
        'message' => 'La base de données ne répond pas. Réessayez dans quelques minutes.',
    ]);
}
