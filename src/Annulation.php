<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;

final class Annulation
{
    private const SEUILS_NORMAL = [14, 7, 2];
    private const SEUILS_HAUTE = [28, 14, 4];

    public static function pourcentage(int $joursAvant, string $arrivee): int
    {
        $seuils = Saison::estHaute($arrivee) ? self::SEUILS_HAUTE : self::SEUILS_NORMAL;
        if ($joursAvant >= $seuils[0]) {
            return 0;
        }
        if ($joursAvant >= $seuils[1]) {
            return 30;
        }
        if ($joursAvant >= $seuils[2]) {
            return 70;
        }
        return 100;   
    }

    public static function calculer(int $net, int $verse, int $joursAvant, string $arrivee): array
    {
        $pct = self::pourcentage($joursAvant, $arrivee);
        $penalite = Tarif::pourcent($net, $pct);
        return [
            'jours_avant' => $joursAvant,
            'pct' => $pct,
            'penalite' => $penalite,
            'remboursement' => max(0, $verse - $penalite),
            'reste_du' => max(0, $penalite - $verse),
        ];
    }
}
