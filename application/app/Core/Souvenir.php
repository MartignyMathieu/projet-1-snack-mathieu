<?php
declare(strict_types=1);

namespace App\Core;

/**
 * RGPD : cookies de confort, posés seulement si la personne coche la case (consentement).
 * Ils sont exemptés de bandeau cookies (pas de publicité, pas de mesure d'audience).
 * - coordonnées du client gardées sur son téléphone pour la prochaine commande ;
 * - connexion du gérant gardée 30 jours sur son appareil.
 */
final class Souvenir
{
    private const COORDONNEES = 'snack_coordonnees';
    private const CONNEXION = 'snack_espace';
    private const DUREE_COORDONNEES = 180 * 86400;   // 6 mois
    private const DUREE_CONNEXION = 30 * 86400;      // 30 jours

    private static function poser(string $nom, string $valeur, int $duree): void
    {
        setcookie($nom, $valeur, [
            'expires'  => $duree > 0 ? time() + $duree : time() - 3600,
            'path'     => self::chemin(),
            'secure'   => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
    }

    private static function chemin(): string
    {
        return rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/')), '/') . '/';
    }

    // US05 : coordonnées du client (case « Mémoriser mes coordonnées sur cet appareil »)

    public static function memoriserCoordonnees(string $nom, string $prenom, string $telephone): void
    {
        $valeur = base64_encode((string) json_encode(compact('nom', 'prenom', 'telephone')));
        self::poser(self::COORDONNEES, $valeur, self::DUREE_COORDONNEES);
    }

    public static function coordonnees(): array
    {
        $brut = $_COOKIE[self::COORDONNEES] ?? '';
        $d = json_decode((string) base64_decode($brut, true), true);
        if (!is_array($d)) {
            return [];
        }
        return array_map(
            fn ($v) => mb_substr((string) $v, 0, 60),
            array_intersect_key($d, array_flip(['nom', 'prenom', 'telephone']))
        );
    }

    public static function oublierCoordonnees(): void
    {
        self::poser(self::COORDONNEES, '', 0);
    }

    // US07 : connexion du gérant (jeton signé, invalide dès que le mot de passe change)

    public static function memoriserConnexion(int $id, string $hacheMotDePasse): void
    {
        $expire = time() + self::DUREE_CONNEXION;
        self::poser(self::CONNEXION, $id . '.' . $expire . '.' . self::signature($id, $expire, $hacheMotDePasse), self::DUREE_CONNEXION);
    }

    /** Renvoie l'id du gérant si le cookie est valide. $hache : fonction id => hachage du mot de passe. */
    public static function connexion(callable $hache): ?int
    {
        $parts = explode('.', (string) ($_COOKIE[self::CONNEXION] ?? ''));
        if (count($parts) !== 3) {
            return null;
        }
        [$id, $expire, $sig] = $parts;
        $id = (int) $id;
        $expire = (int) $expire;
        if ($id <= 0 || $expire < time()) {
            return null;
        }
        $h = $hache($id);
        if ($h === null || !hash_equals(self::signature($id, $expire, $h), $sig)) {
            return null;
        }
        return $id;
    }

    public static function oublierConnexion(): void
    {
        self::poser(self::CONNEXION, '', 0);
    }

    private static function signature(int $id, int $expire, string $hache): string
    {
        $cle = hash('sha256', (string) config('db.password') . '|' . (string) config('db.dsn') . '|' . $hache);
        return hash_hmac('sha256', $id . '|' . $expire, $cle);
    }
}
