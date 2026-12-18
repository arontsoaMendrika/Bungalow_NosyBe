# Notes du projet

**Réalisation :** individuelle — RKOTONDRATSIMA Mendrika Arontsoa (ETU004081)
**Binôme :** aucun
**Groupe / classe :** P18/A

## Répartition du travail

| Niveau | Tâches prises en charge seul | État dans le dépôt |
|---|---|---|
| 1 | Validation R1, R3, R4; affichage des refus; disponibilité R2; assemblage niveau 1 dans `Devisateur` | Implémenté dans `dev`; essais du niveau à exécuter/confirmer |
| 2 | Saisons, tarifs, calcul et affichage du devis | À faire |
| 3 | Annulation, réservation sûre et concurrence | À faire |
| Bonus | Déclencheur SQL et prochaine arrivée libre | À faire |

## Architecture actuelle

| Classe / fichier | Rôle |
|---|---|
| `Base` | Ouvre la connexion SQLite (fourni). |
| `Dates` | Valide et manipule les dates et les nuits (fourni). |
| `Validation` | Contrôle les dates, la durée, le nombre d'adultes, les enfants et la capacité (R1, R3, R4). |
| `Disponibilite` | Compte par une requête SQL les réservations confirmées et les fermetures qui chevauchent la période (R2). |
| `Devisateur` | Cherche le bungalow, exécute les contrôles de validité et de disponibilité; le calcul du devis reste à faire. |
| `Affichage` | Prépare les données de refus pour la vue, sans appliquer de règle métier. |
| `public/index.php` | Routes Flight et lecture des données du formulaire. |

## Cas limites repérés

Les 15 essais du niveau 1 ont été rejoués le 18/12/2026 par requêtes HTTP `curl` sur `POST /devis` avec la date simulée `2026-12-18` : **15 réussis, 0 échec**. Le cas de date invalide affiche un seul refus. Un essai complémentaire confirme également qu'un séjour de 30 nuits est accepté.

| N° | Exigence | Cas limite | Décision prise | Comment vérifié |
|---|---|---|---|---|
| 1 | R1 | Date impossible, par exemple `2027-02-30` | Refuser la date invalide et ne pas afficher d'autres erreurs de séjour. | Essai n° 5 : réponse HTTP avec un seul élément `<li>` contenant « date d'arrivée invalide ». |
| 2 | R2 | Un séjour se termine le jour où le suivant commence (`2027-01-14`) | Les périodes sont adjacentes, sans nuit commune; la nouvelle arrivée est permise. | Essai n° 12 : « Demande acceptable. » |
| 3 | R2 | La fermeture de Vanille se termine le `2027-03-08` | La fin de fermeture est exclue : une arrivée le 8 mars est permise, mais pas une nuit du 7 mars. | Essais n° 13 et 15 : refus pendant la fermeture; arrivée le 8 mars acceptée. |
| 4 | R3 | 2 adultes et 5 enfants dans Vanille | Les enfants comptent pour `arrondi supérieur(5 / 2)`, donc 5 places au total; la demande dépasse la capacité de 4. | Essai n° 3 : refus pour capacité. |
| 5 | R4 | Séjour de 30 nuits puis de 31 nuits | 30 nuits est accepté; 31 nuits est refusé. | Essai complémentaire : 30 nuits accepté; essai n° 7 : 31 nuits refusé. |
| 6 | R4 | Départ égal à l'arrivée | Refuser : un séjour doit contenir au moins une nuit et le départ doit être après l'arrivée. | Essai n° 6 : refus « départ strictement après l'arrivée ». |

## Table de décision de l'annulation

Table prévue par les règles R13 et R14. La fonctionnalité d'annulation n'est pas encore implémentée dans le dépôt.

| Pénalité | Hors haute saison | Haute saison (nuit d'arrivée) |
|---|---|---|
| 0 % | 14 jours ou plus | 28 jours ou plus |
| 30 % | 7 à 13 jours | 14 à 27 jours |
| 70 % | 2 à 6 jours | 4 à 13 jours |
| 100 % | 0 à 1 jour ou arrivée dépassée | 0 à 3 jours ou arrivée dépassée |

La saison est déterminée par la nuit d'arrivée. Les bornes à tester sont 14, 7 et 2 jours hors haute saison, puis 28, 14 et 4 jours en haute saison.

## Réponses aux questions

1. Deux séjours se chevauchent si `arrivee1 < depart2 ET arrivee2 < depart1`. Les deux comparaisons doivent être vraies : chacune vérifie que le séjour commence avant la fin de l'autre. Ainsi, `10 → 14` et `14 → 16` ne se chevauchent pas, tandis que `10 → 14` et `13 → 15` se chevauchent. C'est aussi la condition utilisée par la requête de disponibilité.
2. Le départ du jour J n'occupe pas la nuit du jour J : le premier client quitte le bungalow le matin et le suivant peut y arriver l'après-midi. Refuser cette arrivée laisserait une nuit inutilisée. C'est comparable aux horaires de check-out et de check-in d'un hôtel.
3. « Non cumulable » (R10) signifie que les deux remises sont calculées, mais seule la plus élevée est appliquée. Dans l'exemple C, la fidélité donne 8 % et la longue durée 10 % : on retient 10 %. « Non applicable » (R9) signifie que la remise fidélité n'est pas admissible pour le séjour. Dans l'exemple E, une nuit est en haute saison; la fidélité est donc exclue avant la comparaison.
4. La taxe de séjour vaut `2 000 Ar × nombre d'adultes × min(nombre de nuits, 7)`. Elle ne s'applique pas aux enfants et n'est pas réduite par la remise. Par exemple, pour 2 adultes et 14 nuits, elle est de `2 000 × 2 × 7 = 28 000 Ar`.
5. Pour une annulation 13 jours avant l'arrivée, le 14 juillet est en saison moyenne : le palier de 7 à 13 jours donne une pénalité de 30 %. Le 15 juillet est en haute saison : le seuil de haute saison donne 70 % pour 13 jours. La saison est déterminée par la nuit d'arrivée; les seuils sont plus stricts en haute saison, car le bungalow est plus difficile à relouer à l'approche du séjour.
6. Il faut conserver la réservation et la passer au statut `ANNULEE` plutôt que faire un `DELETE`. La ligne garde la trace des dates, du montant versé, de la pénalité, du remboursement, du reste dû et de la date d'annulation. Cette traçabilité permet notamment de justifier un éventuel reste dû.
7. Sans transaction, deux demandes peuvent chacune vérifier que le bungalow est libre avant qu'aucune n'insère sa réservation; les deux insertions peuvent alors réussir et créer un doublon. Avec `BEGIN IMMEDIATE`, la première demande prend le verrou d'écriture avant de vérifier la disponibilité. La seconde ne peut pas faire sa réservation pendant ce temps; après le `COMMIT` de la première, une nouvelle vérification voit le séjour confirmé et refuse le doublon.

## Bogue le plus instructif

Le journal de bord initial signale un oubli de l'arrondi supérieur pour les enfants.
Avec une division entière arrondie vers le bas, un nombre impair d'enfants aurait occupé trop peu de places dans le calcul.
La correction compte une place par adulte et arrondit le nombre d'enfants par paires vers le haut.
La formule actuelle est `adultes + intdiv(max(0, enfants) + 1, 2)`.
Contrôle rejoué : 2 adultes et 5 enfants nécessitent 5 places; la demande pour Vanille est refusée.
