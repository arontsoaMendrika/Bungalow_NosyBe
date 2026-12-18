<?php
declare(strict_types=1);

namespace Bungalows;

final class Saison
{
    public const HAUTE = 150;
    public const MOYENNE = 120;
    public const BASSE = 100;

    public static function coefficient(string $nuit): int
    {
        $md = substr($nuit, 5);                       
        if (($md >= '07-15' && $md <= '09-15') || $md >= '12-15' || $md <= '01-05') {
            return self::HAUTE;
        }
        if (($md >= '05-01' && $md <= '07-14') || ($md >= '09-16' && $md <= '11-30')) {
            return self::MOYENNE;
        }
        return self::BASSE;
    }

    public static function estHaute(string $nuit): bool
    {
        return self::coefficient($nuit) === self::HAUTE;
    }

    public static function coefficientWeekEnd(string $nuit): int
    {
        $jour = (int) Dates::lire($nuit)->format('N');   // 1 = lundi ... 7 = dimanche
        return ($jour === 5 || $jour === 6) ? 120 : 100;
    }

    public static function prixNuit(int $prixBase, string $nuit): int
    {
        return intdiv($prixBase * self::coefficient($nuit) * self::coefficientWeekEnd($nuit) + 5000, 10000);
    }

    public static function contientHaute(array $nuits): bool
    {
        foreach ($nuits as $n) {
            if (self::estHaute($n)) {
                return true;
            }
        }
        return false;
    }

    public static function sejourMinimal(array $nuits): int
    {
        foreach ($nuits as $n) {
            $md = substr($n, 5);
            if ($md >= '12-24' || $md <= '01-01') {
                return 5;
            }
        }
        return self::contientHaute($nuits) ? 3 : 1;
    }

}
