<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;
use PDOException;
use Throwable;

final class Reservations
{

    public static function reserver(PDO $db, array $d, string $jour): array
    {
        $eval = Devisateur::evaluer($db, $d, $jour, false);
        if ($eval['erreurs']) {
            return ['erreurs' => $eval['erreurs'], 'id' => null, 'devis' => null];
        }
        if ($d['nom_client'] === '' || $d['email'] === '') {
            return ['erreurs' => ["Le nom et l'adresse e-mail du client sont obligatoires."], 'id' => null, 'devis' => null];
        }
        $devis = $eval['devis'];

        try {
            $db->exec('BEGIN IMMEDIATE');
        } catch (PDOException $e) {
            return ['erreurs' => ['Base occupée par une autre réservation : réessayez dans un instant.'], 'id' => null, 'devis' => null];
        }

        try {
            if (!Disponibilite::estLibre($db, $d['id_bungalow'], $d['arrivee'], $d['depart'])) {
                $db->exec('ROLLBACK');
                return ['erreurs' => ['Bungalow occupé ou fermé sur cette période.'], 'id' => null, 'devis' => null];
            }
            $st = $db->prepare("INSERT INTO reservation
                (id_bungalow, nom_client, email, arrivee, depart, adultes, enfants, statut, net, taxe, verse, cree_le)
                VALUES (:b, :n, :e, :a, :d, :ad, :en, 'CONFIRMEE', :net, :taxe, :verse, :cree)");
            $st->execute([
                ':b' => $d['id_bungalow'], ':n' => $d['nom_client'], ':e' => $d['email'],
                ':a' => $d['arrivee'], ':d' => $d['depart'], ':ad' => $d['adultes'], ':en' => $d['enfants'],
                ':net' => $devis['net'], ':taxe' => $devis['taxe'], ':verse' => $devis['acompte'], ':cree' => $jour,
            ]);
            $id = (int) $db->lastInsertId();
            $db->exec('COMMIT');
            return ['erreurs' => [], 'id' => $id, 'devis' => $devis];
        } catch (Throwable $e) {
            if ($db->inTransaction()) {
                $db->exec('ROLLBACK');
            }
            throw $e;
        }
    }
}
