<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Csrf;
use App\Core\Horaires;
use App\Core\Panier;
use App\Core\Souvenir;
use App\Core\Telephone;
use App\Core\View;
use App\Models\Commande;
use App\Models\Plat;

/** Parcours client : C1 Menu, C2 Ma commande, C3 Confirmation, C4 Mentions légales. */
final class ClientController
{
    /** C1 Menu du jour */
    public static function menu(): void
    {
        $plats = Plat::carte();
        [$lignes, $total] = self::selection($plats);
        View::afficher('client/menu', [
            'titrePage'  => 'Menu du jour',
            'plats'      => $plats,
            'lignes'     => $lignes,
            'total'      => $total,
            'service'    => Horaires::serviceOuvert(),
            'prochaine'  => Horaires::prochaineOuverture(),
            'creneaux'   => Horaires::phraseCreneaux(),
            'message'    => flash(),
        ]);
    }

    /** Boutons « + » et « − » (fonctionnent sans JavaScript). */
    public static function panier(): void
    {
        Csrf::verifier();
        $id = (int) ($_POST['plat'] ?? 0);
        $action = $_POST['action'] ?? '';
        $plat = Plat::trouver($id);
        $retour = ($_POST['retour'] ?? '') === 'commande' ? 'commande' : '';

        if ($plat && $action === 'ajouter') {
            if (!$plat['disponible']) {
                flash($plat['nom'] . ' est épuisé aujourd’hui.');
            } elseif (Horaires::serviceOuvert() === null) {
                flash('Les commandes sont fermées pour le moment.');
            } else {
                Panier::ajouter($id);
            }
        } elseif ($action === 'retirer') {
            Panier::retirer($id);
        } elseif ($action === 'enlever') {
            Panier::enlever($id);
        }

        header('Location: ' . url($retour) . ($retour === '' && $id ? '#plat-' . $id : ''));
        exit;
    }

    /** C2 Ma commande et coordonnées */
    public static function commande(array $erreurs = [], array $saisie = []): void
    {
        if (Panier::estVide()) {
            rediriger('');
        }
        $plats = Plat::parIds(array_keys(Panier::lignes()));
        [$lignes, $total, $epuises] = self::selection($plats, true);
        View::afficher('client/commande', [
            'titrePage' => 'Ma commande',
            'lignes'    => $lignes,
            'total'     => $total,
            'epuises'   => $epuises,
            'erreurs'   => $erreurs,
            'saisie'    => $saisie + ($_SESSION['coordonnees'] ?? []) + Souvenir::coordonnees(),
            'memorise'  => $saisie ? !empty($saisie['memoriser']) : Souvenir::coordonnees() !== [],
            'service'   => Horaires::serviceOuvert(),
            'prochaine' => Horaires::prochaineOuverture(),
        ]);
    }

    public static function valider(): void
    {
        Csrf::verifier();
        if (Panier::estVide()) {
            rediriger('');
        }
        $saisie = [
            'nom'       => trim((string) ($_POST['nom'] ?? '')),
            'prenom'    => trim((string) ($_POST['prenom'] ?? '')),
            'telephone' => trim((string) ($_POST['telephone'] ?? '')),
            'memoriser' => !empty($_POST['memoriser']),
        ];
        $erreurs = [];
        if ($saisie['nom'] === '' || mb_strlen($saisie['nom']) > 60) {
            $erreurs['nom'] = 'Indiquez votre nom (60 caractères au plus).';
        }
        if ($saisie['prenom'] === '' || mb_strlen($saisie['prenom']) > 60) {
            $erreurs['prenom'] = 'Indiquez votre prénom (60 caractères au plus).';
        }
        $telephone = Telephone::normaliser($saisie['telephone']);
        if ($telephone === null) {
            $erreurs['telephone'] = Telephone::erreur($saisie['telephone']);
        }

        $service = Horaires::serviceOuvert();
        if ($service === null) {
            $erreurs['general'] = 'Les commandes sont fermées. Prochaine ouverture : ' . Horaires::prochaineOuverture() . '.';
        }

        $plats = Plat::parIds(array_keys(Panier::lignes()));
        [$lignes, , $epuises] = self::selection($plats, true);
        if ($epuises !== []) {
            $erreurs['general'] = 'Un plat de votre commande vient d’être épuisé. Retirez-le pour continuer.';
        }

        if ($erreurs !== []) {
            self::commande($erreurs, $saisie);
            return;
        }

        $id = Commande::creer($service, $saisie['nom'], $saisie['prenom'], $telephone, $lignes);
        $coordonnees = ['nom' => $saisie['nom'], 'prenom' => $saisie['prenom'], 'telephone' => Telephone::afficher($telephone)];
        $_SESSION['coordonnees'] = $coordonnees;
        // Cookie seulement si le client a coché la case (RGPD)
        if ($saisie['memoriser']) {
            Souvenir::memoriserCoordonnees(...array_values($coordonnees));
        } else {
            Souvenir::oublierCoordonnees();
        }
        $_SESSION['derniere_commande'] = $id;
        Panier::vider();
        rediriger('confirmation');
    }

    /** Lien « Oublier mes coordonnées » */
    public static function oublier(): void
    {
        Csrf::verifier();
        Souvenir::oublierCoordonnees();
        unset($_SESSION['coordonnees']);
        rediriger('commande');
    }

    /** C3 Confirmation */
    public static function confirmation(): void
    {
        $id = (int) ($_SESSION['derniere_commande'] ?? 0);
        $commande = $id ? Commande::trouver($id) : null;
        if (!$commande) {
            rediriger('');
        }
        View::afficher('client/confirmation', [
            'titrePage' => 'Commande enregistrée',
            'commande'  => $commande,
            'retrait'   => Horaires::retrait($commande['service']),
        ]);
    }

    /** C4 Mentions légales */
    public static function mentions(): void
    {
        View::afficher('client/mentions', ['titrePage' => 'Mentions légales et vos données']);
    }

    /**
     * Croise la sélection en session avec les plats.
     * Renvoie [lignes, total, plats épuisés].
     */
    private static function selection(array $plats, bool $indexe = false): array
    {
        $parId = $indexe ? $plats : array_column($plats, null, 'id');
        $lignes = [];
        $epuises = [];
        $total = 0.0;
        foreach (Panier::lignes() as $id => $quantite) {
            $plat = $parId[$id] ?? null;
            if (!$plat) {
                Panier::enlever((int) $id);
                continue;
            }
            if (!$plat['disponible']) {
                $epuises[] = $plat;
            }
            $lignes[] = ['plat' => $plat, 'quantite' => $quantite];
            $total += (float) $plat['prix'] * $quantite;
        }
        return [$lignes, $total, $epuises];
    }
}
