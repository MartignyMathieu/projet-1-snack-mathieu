<?php
declare(strict_types=1);

namespace App\Core;

use DateTimeImmutable;

/** Créneaux de commande (RG01) et heure de retrait (RG09), à l'heure de La Réunion. */
final class Horaires
{
    /** US06b et RG01 : renvoie « midi » ou « soir » si les commandes sont ouvertes, sinon null. */
    public static function serviceOuvert(?DateTimeImmutable $maintenant = null): ?string
    {
        $heure = ($maintenant ?? self::maintenant())->format('H:i');
        if (self::modeDemonstration()) {
            return $heure < '14:00' ? 'midi' : 'soir';
        }
        foreach (config('services') as $nom => $creneau) {
            if ($heure >= $creneau['debut'] && $heure <= $creneau['fin']) {
                return $nom;
            }
        }
        return null;
    }

    /**
     * Heure actuelle. Les tests automatiques peuvent la fixer (par exemple 11h45 pour US06b)
     * grâce à un fichier désigné dans leur configuration ; la configuration en ligne n'a pas ce réglage.
     */
    public static function maintenant(): DateTimeImmutable
    {
        $fichier = config('horloge_test');
        if (is_string($fichier) && is_file($fichier)) {
            return new DateTimeImmutable(trim((string) file_get_contents($fichier)));
        }
        return new DateTimeImmutable();
    }

    /** Mode démonstration : commandes ouvertes à toute heure, pour montrer l'application. */
    public static function modeDemonstration(): bool
    {
        return (bool) config('commandes_toujours_ouvertes') || (bool) Parametres::lire('demonstration', false);
    }

    /** US06b : phrase indiquant la prochaine ouverture des commandes, affichée quand c'est fermé. */
    public static function prochaineOuverture(?DateTimeImmutable $maintenant = null): string
    {
        $heure = ($maintenant ?? self::maintenant())->format('H:i');
        foreach (config('services') as $creneau) {
            if ($heure < $creneau['debut']) {
                return 'aujourd’hui à ' . self::lisible($creneau['debut']);
            }
        }
        $premier = array_values(config('services'))[0];
        return 'demain à ' . self::lisible($premier['debut']);
    }

    /** US06a et RG09 : heure de retrait de la commande (12h ou 16h). */
    public static function retrait(string $service): string
    {
        return config("services.$service.retrait", '');
    }

    /** « 09:00 » devient « 9h », « 11:30 » devient « 11h30 ». */
    public static function lisible(string $hhmm): string
    {
        [$h, $m] = explode(':', $hhmm);
        return (int) $h . 'h' . ($m === '00' ? '' : $m);
    }

    /** Phrase des créneaux affichée en haut du menu (C1). */
    public static function phraseCreneaux(): string
    {
        $parts = [];
        foreach (config('services') as $c) {
            $parts[] = 'de ' . self::lisible($c['debut']) . ' à ' . self::lisible($c['fin']);
        }
        return 'Commandes ' . implode(' et ', $parts);
    }
}
