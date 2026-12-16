<?php
declare(strict_types=1);

namespace App\Core;

use DateTimeImmutable;

/** Créneaux de commande (RG01) et heure de retrait (RG09), à l'heure de La Réunion. */
final class Horaires
{
    /** Renvoie « midi » ou « soir » si les commandes sont ouvertes, sinon null. */
    public static function serviceOuvert(?DateTimeImmutable $maintenant = null): ?string
    {
        $heure = ($maintenant ?? new DateTimeImmutable())->format('H:i');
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

    /** Mode démonstration : commandes ouvertes à toute heure, pour montrer l'application. */
    public static function modeDemonstration(): bool
    {
        return (bool) config('commandes_toujours_ouvertes') || (bool) Parametres::lire('demonstration', false);
    }

    /** Phrase indiquant la prochaine ouverture des commandes. */
    public static function prochaineOuverture(?DateTimeImmutable $maintenant = null): string
    {
        $heure = ($maintenant ?? new DateTimeImmutable())->format('H:i');
        foreach (config('services') as $creneau) {
            if ($heure < $creneau['debut']) {
                return 'aujourd’hui à ' . self::lisible($creneau['debut']);
            }
        }
        $premier = array_values(config('services'))[0];
        return 'demain à ' . self::lisible($premier['debut']);
    }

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

    public static function phraseCreneaux(): string
    {
        $parts = [];
        foreach (config('services') as $c) {
            $parts[] = 'de ' . self::lisible($c['debut']) . ' à ' . self::lisible($c['fin']);
        }
        return 'Commandes ' . implode(' et ', $parts);
    }
}
