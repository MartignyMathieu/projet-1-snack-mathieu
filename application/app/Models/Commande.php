<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

/** Commandes des clients et leurs statuts (RG14). */
final class Commande
{
    /** Changements de statut autorisés, dans l'ordre prévu. */
    private const TRANSITIONS = [
        'en_attente' => ['prete'],
        'prete'      => ['retiree', 'non_retiree'],
    ];

    /**
     * Enregistre une commande. $lignes : [['plat' => array, 'quantite' => int], ...]
     * Le prix est figé au moment de la commande (RG11).
     */
    public static function creer(string $service, string $nom, string $prenom, string $telephone, array $lignes): int
    {
        $total = 0.0;
        foreach ($lignes as $l) {
            $total += (float) $l['plat']['prix'] * $l['quantite'];
        }
        $pdo = Database::pdo();
        $pdo->beginTransaction();
        try {
            Database::query(
                'INSERT INTO commande (date_commande, service, nom_client, prenom_client, telephone, total, statut)
                 VALUES (?, ?, ?, ?, ?, ?, ?)',
                [date('Y-m-d H:i:s'), $service, $nom, $prenom, $telephone, $total, 'en_attente']
            );
            $id = (int) $pdo->lastInsertId();
            foreach ($lignes as $l) {
                Database::query(
                    'INSERT INTO ligne_commande (commande_id, barquette_id, nom_plat, quantite, prix_unitaire)
                     VALUES (?, ?, ?, ?, ?)',
                    [$id, $l['plat']['id'], $l['plat']['nom'], $l['quantite'], $l['plat']['prix']]
                );
            }
            $pdo->commit();
        } catch (\Throwable $ex) {
            $pdo->rollBack();
            throw $ex;
        }
        return $id;
    }

    public static function trouver(int $id): ?array
    {
        $c = Database::query('SELECT * FROM commande WHERE id = ?', [$id])->fetch();
        if (!$c) {
            return null;
        }
        $c['lignes'] = Database::query(
            'SELECT * FROM ligne_commande WHERE commande_id = ? ORDER BY id',
            [$id]
        )->fetchAll();
        return $c;
    }

    /** Commandes du jour pour un statut donné, les plus anciennes d'abord. */
    public static function duJour(string $statut): array
    {
        $commandes = Database::query(
            'SELECT * FROM commande WHERE statut = ? AND date_commande >= ? AND date_commande < ?
             ORDER BY date_commande',
            [$statut, date('Y-m-d 00:00:00'), date('Y-m-d 00:00:00', strtotime('+1 day'))]
        )->fetchAll();
        foreach ($commandes as &$c) {
            $c['lignes'] = Database::query(
                'SELECT nom_plat, quantite FROM ligne_commande WHERE commande_id = ? ORDER BY id',
                [$c['id']]
            )->fetchAll();
        }
        return $commandes;
    }

    /** Change le statut si la transition est autorisée. Renvoie false sinon. */
    public static function changerStatut(int $id, string $nouveau): bool
    {
        $c = Database::query('SELECT statut FROM commande WHERE id = ?', [$id])->fetch();
        if (!$c || !in_array($nouveau, self::TRANSITIONS[$c['statut']] ?? [], true)) {
            return false;
        }
        Database::query('UPDATE commande SET statut = ? WHERE id = ?', [$nouveau, $id]);
        return true;
    }

    /** Efface les coordonnées des clients après le délai de conservation (RG10). */
    public static function anonymiserAnciennes(int $jours): void
    {
        Database::query(
            "UPDATE commande SET nom_client = 'Client', prenom_client = '', telephone = ''
             WHERE date_commande < ? AND telephone <> ''",
            [date('Y-m-d H:i:s', strtotime("-$jours days"))]
        );
    }

    public static function texteLignes(array $commande): string
    {
        return implode(', ', array_map(
            fn ($l) => $l['quantite'] . ' × ' . $l['nom_plat'],
            $commande['lignes']
        ));
    }
}
