<?php
declare(strict_types=1);

namespace Bungalows;

final class Validation
{
    public const NUITS_MAX = 30;

    public static function controler(array $d, ?array $bungalow, string $jour): array
    {
        if ($bungalow === null) {
            return ['Bungalow inexistant.'];
        }
        $erreursDates = [];
        if (Dates::lire($d['arrivee']) === null) {
            $erreursDates[] = "La date d'arrivée est invalide (format AAAA-MM-JJ attendu).";
        }
        if (Dates::lire($d['depart']) === null) {
            $erreursDates[] = 'La date de départ est invalide (format AAAA-MM-JJ attendu).';
        }
        if ($erreursDates) {
            return $erreursDates;
        }

        $erreurs = [];
        if ($d['arrivee'] < $jour) {
            $erreurs[] = "L'arrivée est dans le passé.";
        }
        if ($d['depart'] <= $d['arrivee']) {
            $erreurs[] = "Le départ doit être strictement après l'arrivée.";
        } elseif (Dates::ecartJours($d['arrivee'], $d['depart']) > self::NUITS_MAX) {   // R4
            $erreurs[] = 'Un séjour dure ' . self::NUITS_MAX . ' nuits au plus.';
        }
        if ($d['adultes'] < 1) {                                                          // R4
            $erreurs[] = 'Il faut au moins un adulte.';
        }
        if ($d['enfants'] < 0) {
            $erreurs[] = "Le nombre d'enfants ne peut pas être négatif.";
        }
        $places = self::placesOccupees($d['adultes'], $d['enfants']);                     // R3
        if ($places > (int) $bungalow['capacite']) {
            $erreurs[] = "Capacité dépassée : $places places nécessaires pour {$bungalow['capacite']}.";
        }
        return $erreurs;
    }

    public static function placesOccupees(int $adultes, int $enfants): int
    {
        return $adultes + intdiv(max(0, $enfants) + 1, 2);
    }
}
