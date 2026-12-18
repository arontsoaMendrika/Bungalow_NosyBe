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

    public static function annuler(PDO $db, int $id, string $jour): array
    {
        if (Dates::lire($jour) === null) {
            return ['erreurs' => ["La date d'annulation est invalide."], 'resultat' => null];
        }
        $st = $db->prepare('SELECT * FROM reservation WHERE id = :id');
        $st->execute([':id' => $id]);
        $r = $st->fetch();
        if (!$r) {
            return ['erreurs' => ['Réservation inconnue.'], 'resultat' => null];
        }
        if ($r['statut'] === 'ANNULEE') {
            return ['erreurs' => ['Cette réservation est déjà annulée.'], 'resultat' => null];
        }
        if ($jour >= $r['depart']) {
            return ['erreurs' => ['Séjour terminé : annulation impossible.'], 'resultat' => null];
        }

        $res = self::calculer(
            (int) $r['net'],
            (int) $r['verse'],
            Dates::ecartJours($jour, $r['arrivee']),
            $r['arrivee']
        );
        $up = $db->prepare("UPDATE reservation
                            SET statut = 'ANNULEE', penalite = :p, remboursement = :r, annulee_le = :j
                            WHERE id = :id AND statut = 'CONFIRMEE'");
        $up->execute([':p' => $res['penalite'], ':r' => $res['remboursement'], ':j' => $jour, ':id' => $id]);
        return ['erreurs' => [], 'resultat' => $res];
    }

}
