<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;

/** Niveau 1 : disponibilité d'un bungalow (R2). Une seule requête SQL, paramètres liés. */
final class Disponibilite
{
    /**
     * Deux périodes se chevauchent si  debut1 < fin2  ET  debut2 < fin1.
     * Seules les réservations CONFIRMEE comptent ; les fermetures bloquent pareil.
     * $ignorerId : réservation à ne pas compter (utile pour modifier un séjour existant).
     */
    public static function estLibre(PDO $db, int $idBungalow, string $arrivee, string $depart, ?int $ignorerId = null): bool
    {
        return self::conflits($db, $idBungalow, $arrivee, $depart, $ignorerId) === 0;
    }

    /** Nombre de lignes (réservations + fermetures) en conflit. */
    public static function conflits(PDO $db, int $idBungalow, string $arrivee, string $depart, ?int $ignorerId = null): int
    {
        $sql = "SELECT
                  (SELECT COUNT(*) FROM reservation
                    WHERE id_bungalow = :b1 AND statut = 'CONFIRMEE'
                      AND arrivee < :d1 AND depart > :a1
                      AND (:i1 IS NULL OR id <> :i2))
                + (SELECT COUNT(*) FROM fermeture
                    WHERE id_bungalow = :b2
                      AND debut < :d2 AND fin > :a2)";
        $st = $db->prepare($sql);
        $st->execute([
            ':b1' => $idBungalow, ':d1' => $depart, ':a1' => $arrivee, ':i1' => $ignorerId, ':i2' => $ignorerId,
            ':b2' => $idBungalow, ':d2' => $depart, ':a2' => $arrivee,
        ]);
        return (int) $st->fetchColumn();
    }
}
