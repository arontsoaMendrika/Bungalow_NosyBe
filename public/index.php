<?php
declare(strict_types=1);

// Lancer : php -S localhost:8000 -t public   (depuis le dossier du projet)
require __DIR__ . '/../vendor/autoload.php';

use Bungalows\Affichage;
use Bungalows\Annulation;
use Bungalows\Base;
use Bungalows\Devisateur;
use Bungalows\Reservations;

Flight::set('flight.views.path', __DIR__ . '/../app/views');

/**
 * Affiche la page. Variables transmises à la vue (toutes facultatives) :
 *   saisie    : tableau des champs du formulaire, pour les réafficher
 *   resultat  : ['erreurs' => [textes], 'lignes' => [[libellé, valeur], ...],
 *                'detail' => [[nuit, prix], ...], 'reservable' => true|false]
 *   message   : ['type' => 'ok' | 'erreur', 'texte' => '...']
 */
function page(array $extra = []): void
{
    $db = Base::ouvrir();
    Flight::render('accueil', $extra + [
        'bungalows' => $db->query('SELECT * FROM bungalow ORDER BY id')->fetchAll(),
        'reservations' => $db->query('SELECT r.*, b.nom AS bungalow FROM reservation r JOIN bungalow b ON b.id = r.id_bungalow ORDER BY r.arrivee, r.id')->fetchAll(),
        'jour' => jourDuFormulaire(),
        'saisie' => [],
        'resultat' => null,
        'message' => null,
    ]);
}

/** Lit les champs du formulaire de demande de séjour. */
function demande(): array
{
    $d = Flight::request()->data;
    return [
        'id_bungalow' => (int) $d->id_bungalow,
        'nom_client' => trim((string) $d->nom_client),
        'email' => trim((string) $d->email),
        'arrivee' => (string) $d->arrivee,
        'depart' => (string) $d->depart,
        'adultes' => (int) $d->adultes,
        'enfants' => (int) $d->enfants,
    ];
}

/** Date du jour du formulaire (simulation). Par défaut : la vraie date du jour. */
function jourDuFormulaire(): string
{
    $jour = (string) (Flight::request()->data->jour ?: Flight::request()->query->jour);
    return $jour !== '' ? $jour : date('Y-m-d');
}

Flight::route('GET /', fn () => page());

Flight::route('POST /devis', function () {
    $d = demande();
    $r = Devisateur::evaluer(Base::ouvrir(), $d, jourDuFormulaire());
    if ($r['erreurs']) {
        page(['saisie' => $d, 'resultat' => Affichage::refus($r['erreurs'])]);
        return;
    }
    page([
        'saisie' => $d,
        'resultat' => Affichage::resultatDevis($r['devis']),
        'message' => ['type' => 'ok', 'texte' => 'Demande acceptable.'],
    ]);
});

// ===== ROUTE /reserver : réservée à la personne B (niveau 3) =====


// ===== ROUTE /annuler : réservée à la personne A (niveau 3) =====
Flight::route('POST /annuler/@id', function ($id) {
    $r = Annulation::annuler(Base::ouvrir(), (int) $id, jourDuFormulaire());
    if ($r['erreurs']) {
        page(['message' => ['type' => 'erreur', 'texte' => implode(' ', $r['erreurs'])]]);
        return;
    }
    $x = $r['resultat'];
    page(['message' => ['type' => 'ok', 'texte' => sprintf(
        'Réservation annulée (%d jours avant). Pénalité : %s (%d %%). Remboursement : %s. Reste dû : %s.',
        $x['jours_avant'], Affichage::ar($x['penalite']), $x['pct'], Affichage::ar($x['remboursement']), Affichage::ar($x['reste_du'])
    )]]);
});



Flight::start();
