<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;

final class Tarif
{
    public const TAXE_PAR_ADULTE_NUIT = 2000;
    public const TAXE_NUITS_MAX = 7;

    public static function pourcent(int $valeur, int $pourcentage): int
    {
        return intdiv($valeur * $pourcentage + 50, 100);
    }

    public static function pctLongueDuree(int $nbNuits): int
    {
        return $nbNuits >= 14 ? 15 : ($nbNuits >= 7 ? 10 : 0);
    }

    public static function sejoursTermines(PDO $db, string $email, string $jour): int
    {
        $st = $db->prepare("SELECT COUNT(*) FROM reservation
                            WHERE LOWER(TRIM(email)) = :e AND statut = 'CONFIRMEE' AND depart <= :j");
        $st->execute([':e' => mb_strtolower(trim($email)), ':j' => $jour]);
        return (int) $st->fetchColumn();
    }

    public static function pctFidelite(int $termines, bool $haute): int
    {
        if ($haute) {
            return 0;
        }
        return $termines >= 5 ? 8 : ($termines >= 2 ? 5 : 0);
    }

    public static function choisirRemise(int $pctLongue, int $pctFidelite): array
    {
        if ($pctLongue === 0 && $pctFidelite === 0) {
            return ['type' => 'aucune', 'pct' => 0];
        }
        return $pctFidelite > $pctLongue
            ? ['type' => 'fidélité', 'pct' => $pctFidelite]
            : ['type' => 'longue durée', 'pct' => $pctLongue];
    }

    public static function taxe(int $adultes, int $nbNuits): int
    {
        return self::TAXE_PAR_ADULTE_NUIT * $adultes * min($nbNuits, self::TAXE_NUITS_MAX);
    }

    public static function acompte(int $net, string $arrivee, string $jour): int
    {
        if (Dates::ecartJours($jour, $arrivee) < 7) {
            return $net;
        }
        $trenteArrondi = intdiv($net * 30 + 99999, 100000) * 1000;
        return min($net, $trenteArrondi);
    }
}
