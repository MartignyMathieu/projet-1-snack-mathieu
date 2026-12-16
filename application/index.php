<?php
declare(strict_types=1);

// Point d'entrée unique de l'application Snack Ti-Payet.
require __DIR__ . '/app/bootstrap.php';

use App\Controllers\ClientController as Client;
use App\Controllers\GerantController as Gerant;
use App\Core\Router;
use App\Core\View;

$r = new Router();

// Parcours client
$r->get('/', [Client::class, 'menu']);
$r->post('/panier', [Client::class, 'panier']);
$r->get('/commande', fn () => Client::commande());
$r->post('/commande', [Client::class, 'valider']);
$r->post('/oublier-coordonnees', [Client::class, 'oublier']);
$r->get('/confirmation', [Client::class, 'confirmation']);
$r->get('/mentions-legales', [Client::class, 'mentions']);

// Espace Ti-Payet (gérant)
$r->get('/gerant', fn () => rediriger('gerant/commandes'));
$r->get('/gerant/connexion', fn () => Gerant::connexion());
$r->post('/gerant/connexion', [Gerant::class, 'connexionPost']);
$r->get('/gerant/mot-de-passe-oublie', fn () => Gerant::oubli());
$r->post('/gerant/mot-de-passe-oublie', [Gerant::class, 'oubliPost']);
$r->post('/gerant/code-secours', [Gerant::class, 'codeSecours']);
$r->post('/gerant/deconnexion', [Gerant::class, 'deconnexion']);
$r->get('/gerant/commandes', [Gerant::class, 'commandes']);
$r->post('/gerant/commandes/{id}/statut', [Gerant::class, 'statut']);
$r->get('/gerant/carte', [Gerant::class, 'carte']);
$r->post('/gerant/demonstration', [Gerant::class, 'demonstration']);
$r->post('/gerant/plats/{id}/disponibilite', [Gerant::class, 'disponibilite']);
$r->get('/gerant/plats/nouveau', [Gerant::class, 'nouveau']);
$r->post('/gerant/plats/nouveau', fn () => Gerant::enregistrer());
$r->get('/gerant/plats/{id}', [Gerant::class, 'modifier']);
$r->post('/gerant/plats/{id}', [Gerant::class, 'enregistrer']);
$r->post('/gerant/plats/{id}/retirer', [Gerant::class, 'retirer']);

try {
    $r->traiter($_SERVER['REQUEST_METHOD'] ?? 'GET', $_SERVER['REQUEST_URI'] ?? '/');
} catch (PDOException $ex) {
    error_log($ex->getMessage());
    http_response_code(500);
    View::afficher('erreur', [
        'titre'   => 'Service momentanément indisponible',
        'message' => 'La base de données ne répond pas. Réessayez dans quelques minutes.',
    ]);
}
