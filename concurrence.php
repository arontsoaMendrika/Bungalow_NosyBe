<?php
declare(strict_types=1);
require __DIR__ . '/vendor/autoload.php';

use Bungalows\{Disponibilite, Reservations};

function nouvelleBase(string $fichier): void
{
    @unlink($fichier);
    $db = new PDO('sqlite:' . $fichier);
    $db->exec(file_get_contents(__DIR__ . '/schema.sql'));
    $db->exec(file_get_contents(__DIR__ . '/seed.sql'));
}
function connexion(string $fichier, int $attenteMs): PDO
{
    $db = new PDO('sqlite:' . $fichier);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    $db->exec('PRAGMA busy_timeout = ' . $attenteMs);   // 0 = échoue tout de suite si la base est verrouillée
    return $db;
}
function demande(string $nom): array
{
    return ['id_bungalow' => 2, 'nom_client' => $nom, 'email' => strtolower($nom) . '@exemple.mg',
            'arrivee' => '2027-04-10', 'depart' => '2027-04-13', 'adultes' => 2, 'enfants' => 0];
}
function insertion(PDO $db, string $nom): void
{
    $db->prepare("INSERT INTO reservation (id_bungalow, nom_client, email, arrivee, depart, adultes, enfants, statut, net, taxe, verse, cree_le)
                  VALUES (2, ?, ?, '2027-04-10', '2027-04-13', 2, 0, 'CONFIRMEE', 540000, 12000, 162000, '2026-12-18')")
       ->execute([$nom, strtolower($nom) . '@exemple.mg']);
}
function compter(string $fichier): int
{
    return (int) connexion($fichier, 0)->query("SELECT COUNT(*) FROM reservation WHERE id_bungalow = 2 AND arrivee = '2027-04-10'")->fetchColumn();
}

$f = sys_get_temp_dir() . '/concurrence-bungalows.sqlite';

// (a) SANS verrou : vérification puis insertion, entrelacées entre deux connexions
nouvelleBase($f);
$A = connexion($f, 0);
$B = connexion($f, 0);
$libreA = Disponibilite::estLibre($A, 2, '2027-04-10', '2027-04-13');   // A vérifie : libre
$libreB = Disponibilite::estLibre($B, 2, '2027-04-10', '2027-04-13');   // B vérifie : libre aussi
if ($libreA) insertion($A, 'ClientA');                                  // A insère
if ($libreB) insertion($B, 'ClientB');                                  // B insère (trop tard, mais il ne le sait pas)
echo "(a) sans verrou : réservations pour la même nuit = " . compter($f) . "  -> DOUBLE RÉSERVATION\n";

// (b) AVEC BEGIN IMMEDIATE
nouvelleBase($f);
$A = connexion($f, 0);
$B = connexion($f, 0);
$A->exec('BEGIN IMMEDIATE');                                            // A prend le verrou d'écriture
$libreA = Disponibilite::estLibre($A, 2, '2027-04-10', '2027-04-13');
echo "(b) A est dans sa transaction, bungalow libre pour A : " . var_export($libreA, true) . "\n";
$rB = Reservations::reserver($B, demande('ClientB'), '2026-12-18');     // B essaie pendant que A travaille
echo "(b) B pendant la transaction de A : " . ($rB['id'] === null ? 'REFUSÉ (' . $rB['erreurs'][0] . ')' : 'accepté ?!') . "\n";
insertion($A, 'ClientA');
$A->exec('COMMIT');                                                     // A termine
$rB = Reservations::reserver($B, demande('ClientB'), '2026-12-18');     // B recommence
echo "(b) B après le COMMIT de A : " . ($rB['id'] === null ? 'REFUSÉ (' . $rB['erreurs'][0] . ')' : 'accepté ?!') . "\n";
echo "(b) avec verrou : réservations pour la même nuit = " . compter($f) . "  -> une seule\n";
@unlink($f);
