<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Csrf;
use App\Core\View;
use App\Models\Allergene;
use App\Models\Commande;
use App\Models\Gerant;
use App\Models\Plat;

/** Espace Ti-Payet (gérant) : G1 Connexion, G2 Commandes, G3 Ma carte, G4 et G5 fiche d'un plat. */
final class GerantController
{
    private const STATUTS = ['prete' => 'prete', 'retiree' => 'retiree', 'non_retiree' => 'non_retiree'];

    /** G1 Connexion, ou création du compte au tout premier passage. */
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
            $nouveau = Gerant::creer($identifiant, $motDePasse);
            Auth::connecter($nouveau);
            if (!empty($_POST['rester_connecte'])) {
                \App\Core\Souvenir::memoriserConnexion($nouveau, (string) Gerant::hache($nouveau));
            }
            self::afficherCode(Gerant::nouveauCodeSecours(), 'Compte créé. Notez votre code de secours');
            return;
        }

        if (Auth::tropDEssais()) {
            self::connexion(['general' => 'Trop d’essais. Patientez 5 minutes avant de réessayer.'], $identifiant);
            return;
        }
        $id = Gerant::verifier($identifiant, $motDePasse);
        if ($id === null) {
            Auth::noterEchec();
            self::connexion(['general' => 'Identifiant ou mot de passe incorrect.'], $identifiant);
            return;
        }
        Auth::connecter($id);
        if (!empty($_POST['rester_connecte'])) {
            \App\Core\Souvenir::memoriserConnexion($id, (string) Gerant::hache($id));
        }
        rediriger('gerant/commandes');
    }

    /** Page qui montre une seule fois le code de secours. */
    private static function afficherCode(string $code, string $titre): void
    {
        View::afficher('gerant/code', [
            'titrePage' => $titre,
            'code'      => $code,
            'espace'    => 'gerant',
        ]);
    }

    /** Génère un nouveau code de secours (l'ancien ne marche plus). */
    public static function codeSecours(): void
    {
        Auth::exiger();
        Csrf::verifier();
        self::afficherCode(Gerant::nouveauCodeSecours(), 'Nouveau code de secours');
    }

    /** Mot de passe oublié : identifiant + code de secours, puis nouveau mot de passe. */
    public static function oubli(array $erreurs = [], string $identifiant = ''): void
    {
        View::afficher('gerant/oubli', [
            'titrePage'   => 'Mot de passe oublié',
            'erreurs'     => $erreurs,
            'identifiant' => $identifiant,
            'espace'      => 'gerant',
        ]);
    }

    public static function oubliPost(): void
    {
        Csrf::verifier();
        $identifiant = trim((string) ($_POST['identifiant'] ?? ''));
        $code = (string) ($_POST['code'] ?? '');
        $motDePasse = (string) ($_POST['mot_de_passe'] ?? '');
        $confirmation = (string) ($_POST['confirmation'] ?? '');

        if (Auth::tropDEssais()) {
            self::oubli(['general' => 'Trop d’essais. Patientez 5 minutes avant de réessayer.'], $identifiant);
            return;
        }
        $erreurs = [];
        if (mb_strlen($motDePasse) < 10) {
            $erreurs['mot_de_passe'] = 'Au moins 10 caractères.';
        } elseif ($motDePasse !== $confirmation) {
            $erreurs['confirmation'] = 'Les deux mots de passe ne sont pas identiques.';
        }
        $id = Gerant::idParIdentifiant($identifiant);
        if (!$erreurs && ($id === null || !Gerant::verifierCodeSecours($code))) {
            Auth::noterEchec();
            $erreurs['general'] = 'Identifiant ou code de secours incorrect.';
        }
        if ($erreurs) {
            self::oubli($erreurs, $identifiant);
            return;
        }
        Gerant::changerMotDePasse($id, $motDePasse);
        Auth::connecter($id);
        // Le code utilisé ne sert plus : on en donne un nouveau
        self::afficherCode(Gerant::nouveauCodeSecours(), 'Mot de passe changé. Notez votre nouveau code de secours');
    }

    public static function deconnexion(): void
    {
        Csrf::verifier();
        Auth::deconnecter();
        rediriger('gerant/connexion');
    }

    /** G2 Commandes du service */
    public static function commandes(): void
    {
        Auth::exiger();
        Commande::anonymiserAnciennes((int) config('conservation_jours', 30));
        $aPreparer = Commande::duJour('en_attente');
        $pretes = Commande::duJour('prete');

        // Bandeau silencieux « Nouvelle commande » (pas de sonnerie, pas d'appel)
        $dernierId = 0;
        foreach ($aPreparer as $c) {
            $dernierId = max($dernierId, (int) $c['id']);
        }
        $nouvelle = null;
        if (isset($_SESSION['dernier_vu']) && $dernierId > $_SESSION['dernier_vu']) {
            foreach ($aPreparer as $c) {
                if ((int) $c['id'] === $dernierId) {
                    $nouvelle = substr($c['date_commande'], 11, 5);
                }
            }
        }
        $_SESSION['dernier_vu'] = max($dernierId, (int) ($_SESSION['dernier_vu'] ?? 0));

        View::afficher('gerant/commandes', [
            'titrePage' => 'Commandes',
            'aPreparer' => $aPreparer,
            'pretes'    => $pretes,
            'nouvelle'  => $nouvelle,
            'message'   => flash(),
            'espace'    => 'gerant',
            'rafraichir' => 30,
        ]);
    }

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
                'prete'       => 'Prête : à remettre à ' . $c['prenom_client'] . ' ' . $c['nom_client'] . '.',
                'retiree'     => 'Commande remise et payée.',
                'non_retiree' => 'Commande marquée non retirée.',
            });
        }
        rediriger('gerant/commandes');
    }

    /** G3 Ma carte */
    public static function carte(): void
    {
        Auth::exiger();
        View::afficher('gerant/carte', [
            'titrePage' => 'Ma carte',
            'plats'     => Plat::carte(),
            'demo'      => \App\Core\Horaires::modeDemonstration(),
            'message'   => flash(),
            'espace'    => 'gerant',
        ]);
    }

    /** Active ou coupe le mode démonstration (commandes ouvertes à toute heure). */
    public static function demonstration(): void
    {
        Auth::exiger();
        Csrf::verifier();
        $actif = ($_POST['actif'] ?? '') === '1';
        \App\Core\Parametres::ecrire('demonstration', $actif);
        flash($actif
            ? 'Mode démonstration activé : les clients peuvent commander à toute heure.'
            : 'Mode démonstration coupé : les commandes suivent de nouveau les horaires.');
        rediriger('gerant/carte');
    }

    public static function disponibilite(int $id): void
    {
        Auth::exiger();
        Csrf::verifier();
        Plat::changerDisponibilite($id, ($_POST['disponible'] ?? '') === '1');
        header('Location: ' . url('gerant/carte') . '#plat-' . $id);
        exit;
    }

    /** G5 Ajouter un plat / G4 Modifier un plat */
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
            'allergenes' => Allergene::tous(),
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
        $erreurs = [];
        if ($saisie['nom'] === '' || mb_strlen($saisie['nom']) > 80) {
            $erreurs['nom'] = 'Indiquez le nom du plat (80 caractères au plus).';
        }
        if (mb_strlen($saisie['description']) > 255) {
            $erreurs['description'] = 'La description est trop longue (255 caractères au plus).';
        }
        $prix = (float) str_replace(',', '.', $saisie['prix']);
        if (!preg_match('/^\d{1,3}([.,]\d{1,2})?$/', $saisie['prix']) || $prix <= 0) {
            $erreurs['prix'] = 'Indiquez un prix, par exemple 8,50.';
        }
        // RG05 et RG15 : au moins un allergène coché, ou « Aucun allergène »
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

    public static function retirer(int $id): void
    {
        Auth::exiger();
        Csrf::verifier();
        Plat::retirer($id);
        flash('Plat supprimé de la carte.');
        rediriger('gerant/carte');
    }

    /** Vérifie l'image (type et taille), la réduit et l'enregistre dans uploads/. */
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
        $nom = bin2hex(random_bytes(12)) . '.jpg';
        $cible = ROOT_DIR . '/uploads/' . $nom;

        if (function_exists('imagecreatefromstring')) {
            $image = @imagecreatefromstring((string) file_get_contents($fichier['tmp_name']));
            if ($image === false) {
                $erreur = 'Cette image est illisible.';
                return null;
            }
            $l = imagesx($image);
            $h = imagesy($image);
            $max = 900;
            if ($l > $max) {
                $reduite = imagescale($image, $max, (int) round($h * $max / $l));
                imagedestroy($image);
                $image = $reduite;
            }
            imagejpeg($image, $cible, 82);
            imagedestroy($image);
            return $nom;
        }

        $nom = bin2hex(random_bytes(12)) . '.' . $types[$type];
        if (!move_uploaded_file($fichier['tmp_name'], ROOT_DIR . '/uploads/' . $nom)) {
            $erreur = 'La photo n’a pas pu être enregistrée.';
            return null;
        }
        return $nom;
    }
}
