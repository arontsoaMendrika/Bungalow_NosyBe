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
        $bungalow = self::bungalow($db, $d['id_bungalow']);
        $erreurs = Validation::controler($d, $bungalow, $jour);
        if ($erreurs) {
            return ['erreurs' => $erreurs, 'devis' => null];
        }

        $nuits = Dates::nuits($d['arrivee'], $d['depart']);
        $nb = count($nuits);
        $haute = Saison::contientHaute($nuits);

        $min = Saison::sejourMinimal($nuits);
        if ($nb < $min) {
            $erreurs[] = "Séjour trop court : $min nuits minimum pour cette période.";
        }
        if ($avecDispo && !Disponibilite::estLibre($db, $d['id_bungalow'], $d['arrivee'], $d['depart'])) {
            $erreurs[] = 'Bungalow occupé ou fermé sur cette période.';
        }
        if ($erreurs) {
            return ['erreurs' => $erreurs, 'devis' => null];
        }

        $detail = [];
        $sousTotal = 0;
        foreach ($nuits as $n) {
            $p = Saison::prixNuit((int) $bungalow['prix_base'], $n);
            $detail[] = [$n, $p];
            $sousTotal += $p;
        }

        $termines = Tarif::sejoursTermines($db, $d['email'], $jour);
        $remise = Tarif::choisirRemise(
            Tarif::pctLongueDuree($nb),
            Tarif::pctFidelite($termines, $haute)
        );
        $montantRemise = Tarif::pourcent($sousTotal, $remise['pct']);
        $net = $sousTotal - $montantRemise;
        $taxe = Tarif::taxe($d['adultes'], $nb);

        return ['erreurs' => [], 'devis' => [
            'nuits' => $nb,
            'detail' => $detail,
            'sous_total' => $sousTotal,
            'remise_type' => $remise['type'],
            'remise_pct' => $remise['pct'],
            'remise' => $montantRemise,
            'net' => $net,
            'taxe' => $taxe,
            'total' => $net + $taxe,
            'acompte' => Tarif::acompte($net, $d['arrivee'], $jour),
        ]];
    }
}
