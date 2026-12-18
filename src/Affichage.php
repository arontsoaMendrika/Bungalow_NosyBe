<?php
declare(strict_types=1);

namespace Bungalows;

final class Affichage
{
    public static function refus(array $erreurs): array
    {
        return ['erreurs' => $erreurs, 'lignes' => [], 'detail' => [], 'reservable' => false];
    }
}
