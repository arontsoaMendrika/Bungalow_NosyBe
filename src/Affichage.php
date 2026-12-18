<?php
declare(strict_types=1);

namespace Bungalows;

final class Affichage
{
    public static function resultatDevis(array $devis): array
    {
        $remise = $devis['remise_type'] === 'aucune'
            ? 'aucune'
            : $devis['remise_type'] . ' ' . $devis['remise_pct'] . ' %';
        return [
            'erreurs' => [],
            'lignes' => [
                ['Nombre de nuits', (string) $devis['nuits']],
                ['Sous-total', $devis['sous_total']],
                ['Remise (' . $remise . ')', $devis['remise']],
                ['Net', $devis['net']],
                ['Taxe de séjour (à payer sur place)', $devis['taxe']],
                ['Total', $devis['total']],
                ['Acompte à verser en ligne', $devis['acompte']],
            ],
            'detail' => $devis['detail'],
            'reservable' => true,
        ];
    }

    public static function refus(array $erreurs): array
    {
        return ['erreurs' => $erreurs, 'lignes' => [], 'detail' => [], 'reservable' => false];
    }

    public static function ar(int $n): string
    {
        return number_format($n, 0, ',', ' ') . ' Ar';
    }

}
