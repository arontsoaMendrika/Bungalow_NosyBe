<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;

final class Devisateur
{
    public static function bungalow(PDO $db, int $id): ?array
    {
        $st = $db->prepare('SELECT * FROM bungalow WHERE id = :id');
        $st->execute([':id' => $id]);
        return $st->fetch() ?: null;
    }

    public static function evaluer(PDO $db, array $d, string $jour, bool $avecDispo = true): array
    {
        if (Dates::lire($jour) === null) {
            return ['erreurs' => ['La date du jour (simulation) est invalide.'], 'devis' => null];
        }
        $erreurs = Validation::controler($d, self::bungalow($db, $d['id_bungalow']), $jour);
        if ($erreurs) {
            return ['erreurs' => $erreurs, 'devis' => null];
        }
        if ($avecDispo && !Disponibilite::estLibre($db, $d['id_bungalow'], $d['arrivee'], $d['depart'])) {
            $erreurs[] = 'Bungalow occupé ou fermé sur cette période.';
        }
        return ['erreurs' => $erreurs, 'devis' => null];
    }
}
