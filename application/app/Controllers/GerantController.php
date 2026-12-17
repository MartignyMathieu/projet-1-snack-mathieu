<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Csrf;
use App\Core\Horaires;
use App\Core\Parametres;
use App\Core\Souvenir;
use App\Core\View;
use App\Models\Allergene;
use App\Models\Commande;
use App\Models\Gerant;
use App\Models\Plat;

/**
 * Espace Ti-Payet, réservé au gérant.
 *
 * Écrans de la maquette : G1 Connexion, G2 Commandes du service, G3 Ma carte,
 * G4 Modifier un plat, G5 Ajouter un plat.
 * User stories : US07 à US13. Règles de gestion : RG05, RG08, RG10, RG11, RG13, RG14, RG15.
 */
final class GerantController
{
    /** Statuts qu'un bouton peut demander (RG14). */
    private const STATUTS = ['prete' => 'prete', 'retiree' => 'retiree', 'non_retiree' => 'non_retiree'];

    /** Largeur maximale des photos enregistrées (éco-conception : images légères). */
    private const LARGEUR_PHOTO = 640;

    // ------------------------------------------------------------------
    // US07 : accéder à un espace protégé (RG08)
    // ------------------------------------------------------------------

    /** G1 Connexion. Au tout premier passage, la même adresse sert à créer le compte gérant. */
    public static function connexion(array $erreurs = [], string $identifiant = ''): void
    {
        if (Auth::estConnecte()) {
            rediriger('gerant/commandes');
        }
        $installation = !Gerant::existe();
        View::afficher($installation ? 'gerant/installation' : 'gerant/connexion', [
            'titrePage'   => $installation ? 'Créer le compte gérant' : 'Espace Ti-Payet',
            'erreurs'     => $erreurs,
            'identifiant' => $identifiant,
            'espace'      => 'gerant',
        ]);
    }

    /** Traite la création du compte (premier passage) ou la connexion. */
    public static function connexionPost(): void
    {
        Csrf::verifier();
        $identifiant = trim((string) ($_POST['identifiant'] ?? ''));
        $motDePasse = (string) ($_POST['mot_de_passe'] ?? '');

        if (!Gerant::existe()) {
            $confirmation = (string) ($_POST['confirmation'] ?? '');
            $erreurs = [];
            if (!preg_match('/^[\w.-]{3,40}$/u', $identifiant)) {
                $erreurs['identifiant'] = 'De 3 à 40 caractères, sans espace.';
            }
            if (mb_strlen($motDePasse) < 10) {
                $erreurs['mot_de_passe'] = 'Au moins 10 caractères.';
            } elseif ($motDePasse !== $confirmation) {
                $erreurs['confirmation'] = 'Les deux mots de passe ne sont pas identiques.';
            }
            if ($erreurs) {
                self::connexion($erreurs, $identifiant);
                return;
            }
            $id = Gerant::creer($identifiant, $motDePasse);
            self::ouvrirSession($id);
            flash('Compte gérant créé. Gardez bien votre mot de passe.');
            rediriger('gerant/commandes');
        }

        // Sécurité : 5 essais, puis 5 minutes d'attente
        if (Auth::tropDEssais()) {
            self::connexion(['general' => 'Trop d’essais. Patientez 5 minutes avant de réessayer.'], $identifiant);
            return;
        }
        $id = Gerant::verifier($identifiant, $motDePasse);
        if ($id === null) {
            Auth::noterEchec();
            // Message volontairement vague : on ne dit pas lequel des deux est faux
            self::connexion(['general' => 'Identifiant ou mot de passe incorrect.'], $identifiant);
            return;
        }
        self::ouvrirSession($id);
        rediriger('gerant/commandes');
    }

    /** Connecte le gérant et, s'il l'a demandé, garde la connexion 30 jours sur cet appareil. */
    private static function ouvrirSession(int $id): void
    {
        Auth::connecter($id);
        if (!empty($_POST['rester_connecte'])) {
            Souvenir::memoriserConnexion($id, (string) Gerant::hache($id));
        }
    }

    public static function deconnexion(): void
    {
        Csrf::verifier();
        Auth::deconnecter();
        rediriger('gerant/connexion');
    }

    // ------------------------------------------------------------------
    // US10 : voir la liste des commandes du service (RG13 : total par commande, pas de total général)
    // ------------------------------------------------------------------

    /** G2 Commandes du service. */
    public static function commandes(): void
    {
        Auth::exiger();

        // RG10 et RGPD : les coordonnées de plus de 30 jours sont effacées à l'ouverture de l'espace
        // (l'hébergeur gratuit ne propose pas de tâche planifiée).
        Commande::anonymiserAnciennes((int) config('conservation_jours', 30));

        $aPreparer = Commande::duJour('en_attente');
        $pretes = Commande::duJour('prete');

        // Bandeau silencieux « Nouvelle commande » : le gérant ne veut plus être dérangé par des appels.
        $dernierId = 0;
        $heureDerniere = null;
        foreach ($aPreparer as $c) {
            if ((int) $c['id'] > $dernierId) {
                $dernierId = (int) $c['id'];
                $heureDerniere = substr($c['date_commande'], 11, 5);
            }
        }
        $nouvelle = isset($_SESSION['dernier_vu']) && $dernierId > $_SESSION['dernier_vu'] ? $heureDerniere : null;
        $_SESSION['dernier_vu'] = max($dernierId, (int) ($_SESSION['dernier_vu'] ?? 0));

        View::afficher('gerant/commandes', [
            'titrePage' => 'Commandes',
            'aPreparer' => $aPreparer,
            'pretes'    => $pretes,
            'nouvelle'  => $nouvelle,
            'message'   => flash(),
            'espace'    => 'gerant',
        ]);
    }

    /**
     * Boutons de la carte d'une commande :
     * US11 « Valider : commande prête », US12 « Remise et payée », US13 « Non retirée ».
     * RG14 : le serveur refuse un changement de statut qui ne suit pas l'ordre prévu.
     */
    public static function statut(int $id): void
    {
        Auth::exiger();
        Csrf::verifier();
        $nouveau = self::STATUTS[$_POST['statut'] ?? ''] ?? null;
        if ($nouveau === null || !Commande::changerStatut($id, $nouveau)) {
            flash('Cette commande a déjà été traitée.');
        } else {
            $c = Commande::trouver($id);
            flash(match ($nouveau) {
                // RG12 : on remet la commande au nom et prénom du client, sans numéro de commande
                'prete'       => 'Prête : à remettre à ' . $c['prenom_client'] . ' ' . $c['nom_client'] . '.',
                'retiree'     => 'Commande remise et payée.',
                'non_retiree' => 'Commande marquée non retirée.',
            });
        }
        rediriger('gerant/commandes');
    }

    // ------------------------------------------------------------------
    // US08 : gérer les fiches repas, US09 : marquer une barquette épuisée
    // ------------------------------------------------------------------

    /** G3 Ma carte. */
    public static function carte(): void
    {
        Auth::exiger();
        View::afficher('gerant/carte', [
            'titrePage' => 'Ma carte',
            'plats'     => Plat::carte(),
            'demo'      => Horaires::modeDemonstration(),
            'message'   => flash(),
            'espace'    => 'gerant',
        ]);
    }

    /** US09 : l'interrupteur Disponible / Épuisé (RG02 côté client). */
    public static function disponibilite(int $id): void
    {
        Auth::exiger();
        Csrf::verifier();
        Plat::changerDisponibilite($id, ($_POST['disponible'] ?? '') === '1');
        header('Location: ' . url('gerant/carte') . '#plat-' . $id);
        exit;
    }

    /** Mode démonstration : commandes ouvertes à toute heure pour présenter l'application (RG01 suspendue). */
    public static function demonstration(): void
    {
        Auth::exiger();
        Csrf::verifier();
        $actif = ($_POST['actif'] ?? '') === '1';
        Parametres::ecrire('demonstration', $actif);
        flash($actif
            ? 'Mode démonstration activé : les clients peuvent commander à toute heure.'
            : 'Mode démonstration coupé : les commandes suivent de nouveau les horaires.');
        rediriger('gerant/carte');
    }

    /** G4 Modifier un plat et G5 Ajouter un plat : même formulaire. */
    public static function formulaire(?int $id = null, array $erreurs = [], ?array $saisie = null): void
    {
        Auth::exiger();
        $plat = null;
        if ($id !== null) {
            $plat = Plat::trouver($id);
            if (!$plat) {
                rediriger('gerant/carte');
            }
        }
        $saisie ??= $plat ? [
            'nom'             => $plat['nom'],
            'description'     => $plat['description'],
            'prix'            => number_format((float) $plat['prix'], 2, ',', ''),
            'allergenes'      => array_keys($plat['allergenes']),
            'aucun_allergene' => (int) $plat['aucun_allergene'],
        ] : ['nom' => '', 'description' => '', 'prix' => '', 'allergenes' => [], 'aucun_allergene' => 0];

        View::afficher('gerant/plat', [
            'titrePage'  => $plat ? 'Modifier le plat' : 'Ajouter un plat',
            'plat'       => $plat,
            'saisie'     => $saisie,
            'erreurs'    => $erreurs,
            'allergenes' => Allergene::tous(), // RG15 : les 14 allergènes réglementaires
            'espace'     => 'gerant',
        ]);
    }

    public static function nouveau(): void
    {
        self::formulaire();
    }

    public static function modifier(int $id): void
    {
        self::formulaire($id);
    }

    /** US08 : enregistre un plat après contrôle des règles RG05 et RG15. */
    public static function enregistrer(?int $id = null): void
    {
        Auth::exiger();
        Csrf::verifier();
        $tous = Allergene::tous();
        $choisis = array_values(array_intersect(
            array_map('intval', (array) ($_POST['allergenes'] ?? [])),
            array_keys($tous)
        ));
        $saisie = [
            'nom'             => trim((string) ($_POST['nom'] ?? '')),
            'description'     => trim((string) ($_POST['description'] ?? '')),
            'prix'            => trim((string) ($_POST['prix'] ?? '')),
            'allergenes'      => $choisis,
            'aucun_allergene' => isset($_POST['aucun_allergene']) ? 1 : 0,
        ];

        // RG05 : nom, prix et allergènes obligatoires, photo facultative
        $erreurs = [];
        if ($saisie['nom'] === '' || mb_strlen($saisie['nom']) > 80) {
            $erreurs['nom'] = 'Indiquez le nom du plat (80 caractères au plus).';
        }
        if (mb_strlen($saisie['description']) > 255) {
            $erreurs['description'] = 'La description est trop longue (255 caractères au plus).';
        }
        // RG06 : prix en euros TTC, deux décimales au plus
        $prix = (float) str_replace(',', '.', $saisie['prix']);
        if (!preg_match('/^\d{1,3}([.,]\d{1,2})?$/', $saisie['prix']) || $prix <= 0) {
            $erreurs['prix'] = 'Indiquez un prix, par exemple 8,50.';
        }
        // RG05 et RG15 : au moins un allergène coché, ou « Aucun allergène », mais pas les deux
        if ($choisis === [] && !$saisie['aucun_allergene']) {
            $erreurs['allergenes'] = 'Cochez au moins un allergène, ou « Aucun allergène ». Le plat ne peut pas être enregistré sans.';
        }
        if ($choisis !== [] && $saisie['aucun_allergene']) {
            $erreurs['allergenes'] = '« Aucun allergène » ne peut pas être coché avec d’autres allergènes.';
        }

        $photo = null;
        if (!$erreurs && !empty($_FILES['photo']['name'])) {
            $photo = self::enregistrerPhoto($_FILES['photo'], $erreurPhoto);
            if ($photo === null) {
                $erreurs['photo'] = $erreurPhoto;
            }
        }

        if ($erreurs) {
            self::formulaire($id, $erreurs, $saisie);
            return;
        }

        // RG11 : le nouveau prix ne touche pas les commandes déjà passées (prix figé dans ligne_commande)
        Plat::enregistrer($id, [
            'nom'             => $saisie['nom'],
            'description'     => $saisie['description'],
            'prix'            => round($prix, 2),
            'photo'           => $photo,
            'aucun_allergene' => $saisie['aucun_allergene'],
            'allergenes'      => $choisis,
        ]);
        flash($id ? 'Plat enregistré.' : 'Plat ajouté à la carte.');
        rediriger('gerant/carte');
    }

    /** US08 : supprimer un plat de la carte (l'historique des commandes est gardé). */
    public static function retirer(int $id): void
    {
        Auth::exiger();
        Csrf::verifier();
        Plat::retirer($id);
        flash('Plat supprimé de la carte.');
        rediriger('gerant/carte');
    }

    /**
     * Photo facultative d'un plat (RG05).
     * Sécurité : type réel vérifié, 5 Mo au plus, image réenregistrée (ce qui supprime tout contenu caché).
     * Éco-conception : réduite à 640 px de large et compressée en JPEG.
     */
    private static function enregistrerPhoto(array $fichier, ?string &$erreur): ?string
    {
        if ($fichier['error'] !== UPLOAD_ERR_OK) {
            $erreur = 'La photo n’a pas pu être envoyée. Essayez une image plus légère.';
            return null;
        }
        if ($fichier['size'] > 5 * 1024 * 1024) {
            $erreur = 'La photo dépasse 5 Mo.';
            return null;
        }
        $types = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
        $type = (new \finfo(FILEINFO_MIME_TYPE))->file($fichier['tmp_name']);
        if (!isset($types[$type])) {
            $erreur = 'Format accepté : JPEG, PNG ou WebP.';
            return null;
        }

        if (function_exists('imagecreatefromstring')) {
            $image = @imagecreatefromstring((string) file_get_contents($fichier['tmp_name']));
            if ($image === false) {
                $erreur = 'Cette image est illisible.';
                return null;
            }
            $l = imagesx($image);
            $h = imagesy($image);
            if ($l > self::LARGEUR_PHOTO) {
                $reduite = imagescale($image, self::LARGEUR_PHOTO, (int) round($h * self::LARGEUR_PHOTO / $l));
                imagedestroy($image);
                $image = $reduite;
            }
            $nom = bin2hex(random_bytes(12)) . '.jpg';
            imagejpeg($image, ROOT_DIR . '/uploads/' . $nom, 80);
            imagedestroy($image);
            return $nom;
        }

        // Sans l'extension GD : on garde le fichier tel quel, avec un nom aléatoire
        $nom = bin2hex(random_bytes(12)) . '.' . $types[$type];
        if (!move_uploaded_file($fichier['tmp_name'], ROOT_DIR . '/uploads/' . $nom)) {
            $erreur = 'La photo n’a pas pu être enregistrée.';
            return null;
        }
        return $nom;
    }
}
