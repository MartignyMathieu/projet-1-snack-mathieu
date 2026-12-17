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

/**
 * Parcours client, sans compte : le client scanne le QR code et commande en 3 écrans.
 *
 * Écrans de la maquette : C1 Menu du jour, C2 Ma commande et coordonnées, C3 Confirmation,
 * C4 Mentions légales.
 * User stories : US01 à US06. Règles de gestion : RG01 à RG04, RG06, RG07, RG09, RG10, RG12.
 */
final class ClientController
{
    // ------------------------------------------------------------------
    // US01, US02, US03 : voir la carte, les allergènes et les plats épuisés
    // ------------------------------------------------------------------

    /** C1 Menu du jour. RG01 : la carte reste visible même quand les commandes sont fermées. */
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

    // ------------------------------------------------------------------
    // US04 : composer sa commande
    // ------------------------------------------------------------------

    /**
     * Boutons « + » et « − » du menu.
     * Ils fonctionnent sans JavaScript (formulaire classique) ; avec JavaScript, la page n'est pas rechargée.
     * RG01 : ajout refusé hors des créneaux. RG02 : ajout refusé pour un plat épuisé.
     */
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

    // ------------------------------------------------------------------
    // US05 : laisser ses coordonnées
    // ------------------------------------------------------------------

    /** C2 Ma commande et coordonnées. RG04 : sans barquette, retour au menu. */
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
            // Formulaire prérempli si le client a demandé à mémoriser ses coordonnées (cookie)
            'saisie'    => $saisie + ($_SESSION['coordonnees'] ?? []) + Souvenir::coordonnees(),
            'memorise'  => $saisie ? !empty($saisie['memoriser']) : Souvenir::coordonnees() !== [],
            'service'   => Horaires::serviceOuvert(),
            'prochaine' => Horaires::prochaineOuverture(),
        ]);
    }

    /**
     * Validation de la commande.
     * RG03 : nom, prénom et téléphone obligatoires (numéro normalisé à 10 chiffres).
     * RG01 : refus hors créneau. RG02 : refus si un plat vient d'être épuisé. RG04 : au moins une barquette.
     */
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

        // RGPD : cookie de confort posé seulement si le client a coché la case (consentement)
        if ($saisie['memoriser']) {
            Souvenir::memoriserCoordonnees(...array_values($coordonnees));
        } else {
            Souvenir::oublierCoordonnees();
        }
        $_SESSION['derniere_commande'] = $id;
        Panier::vider();
        rediriger('confirmation');
    }

    /** RGPD : lien « Oublier mes coordonnées sur cet appareil » (droit à l'effacement). */
    public static function oublier(): void
    {
        Csrf::verifier();
        Souvenir::oublierCoordonnees();
        unset($_SESSION['coordonnees']);
        rediriger('commande');
    }

    // ------------------------------------------------------------------
    // US06 : recevoir une confirmation
    // ------------------------------------------------------------------

    /**
     * C3 Confirmation : barquettes, total à payer en espèces (RG07), heure de retrait (RG09),
     * nom et prénom à donner au comptoir (RG12).
     */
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

    /** C4 Mentions légales et informations RGPD. */
    public static function mentions(): void
    {
        View::afficher('client/mentions', ['titrePage' => 'Mentions légales et vos données']);
    }

    /**
     * Croise la sélection gardée en session avec les plats de la carte.
     * RG06 : le total est la somme des barquettes. Renvoie [lignes, total, plats épuisés].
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
                // Plat supprimé de la carte entre-temps : on le retire de la sélection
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
