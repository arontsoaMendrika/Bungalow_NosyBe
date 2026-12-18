# Notes du projet

**Réalisation :** individuelle — RKOTONDRATSIMA Mendrika Arontsoa (ETU004081)
**Binôme :** aucun
**Groupe / classe :** P18/A

## Répartition du travail

| Niveau | Tâches prises en charge seul | État dans le dépôt |
|---|---|---|
| 1 | Validation R1, R3, R4; affichage des refus; disponibilité R2; assemblage dans `Devisateur` | Implémenté; 15/15 essais consignés |
| 2 | Saisons, tarifs, calcul et affichage du devis | Implémenté; 12/12 essais consignés; tag `niveau-2` |
| 3 | Annulation, réservation sûre, concurrence et réponses Q5–Q7 | Implémenté et fusionné dans `main`; tag `niveau-3`. L'utilisateur confirme que les essais navigateur fonctionnent; les cas et résultats détaillés ne sont pas tous consignés. |
| Bonus | Déclencheur SQL anti-chevauchement (bonus B); prochaine arrivée libre (bonus A) | Bonus B dans `dev` et vérifié sur une base SQLite temporaire; bonus A non réalisé |

## Architecture actuelle

| Classe / fichier | Rôle |
|---|---|
| `Base` | Ouvre la connexion SQLite (fourni). |
| `Dates` | Valide et manipule les dates et les nuits (fourni). |
| `Validation` | Contrôle les dates, la durée, le nombre d'adultes, les enfants et la capacité (R1, R3, R4). |
| `Disponibilite` | Compte par une requête SQL les réservations confirmées et les fermetures qui chevauchent la période (R2). |
| `Saison`, `Tarif` | Calculent les règles de saison, les prix, remises, taxe et acompte (R5–R12). |
| `Devisateur` | Assemble les validations, la disponibilité et le calcul du devis. |
| `Annulation` | Calcule les pénalités et annule logiquement une réservation (R13, R14). |
| `Reservations` | Vérifie puis enregistre une réservation dans une transaction `BEGIN IMMEDIATE` (R15). |
| `Affichage` | Prépare les données de refus et formate les montants pour la vue. |
| `public/index.php` | Routes Flight pour le devis, la réservation et l'annulation. |
| `concurrence.php` | Démontre le risque de double réservation sans verrou et son refus avec transaction. |
| `bonus-declencheur.sql` | Ajoute un déclencheur SQLite qui refuse un `INSERT` confirmé chevauchant une réservation existante. |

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

Table des règles R13 et R14; elle est implémentée dans `src/Annulation.php`.

| Pénalité | Hors haute saison | Haute saison (nuit d'arrivée) |
|---|---|---|
| 0 % | 14 jours ou plus | 28 jours ou plus |
| 30 % | 7 à 13 jours | 14 à 27 jours |
| 70 % | 2 à 6 jours | 4 à 13 jours |
| 100 % | 0 à 1 jour ou arrivée dépassée | 0 à 3 jours ou arrivée dépassée |

La saison est déterminée par la nuit d'arrivée. Les bornes à tester sont 14, 7 et 2 jours hors haute saison, puis 28, 14 et 4 jours en haute saison.

## Vérifications du niveau 3 et du bonus

- **Annulation et réservation dans le navigateur (4.7) :** l'utilisateur confirme que les essais navigateur fonctionnent. Les dates, cas exécutés et montants observés n'ayant pas été détaillés, ils ne sont pas présentés ici comme une vérification individuelle de chaque ligne du sujet.
- **Concurrence (4.5) :** l'utilisateur a exécuté `php concurrence.php`. Résultat observé : sans verrou, 2 réservations; avec `BEGIN IMMEDIATE`, la demande B est refusée pendant la transaction A, puis refusée comme occupée après son `COMMIT`; une seule réservation reste.
- **Déclencheur SQL (bonus B) :** vérifié sur une base temporaire neuve avec `schema.sql`, `seed.sql` et `bonus-declencheur.sql`. Le premier `INSERT` de test est conservé; le second, qui chevauche le premier, échoue avec `CHEVAUCHEMENT`; une requête de contrôle trouve une seule ligne de test. Le code de sortie non nul correspond au rejet attendu par le déclencheur.
- Le tag `niveau-3` (`473f5a0`) marque la livraison du niveau 3 dans `main`. Le commit du bonus B (`d63c4d2`) a été fusionné ensuite dans `dev`; il n'est pas inclus dans ce tag. Le bonus A, prochaine arrivée libre, reste à faire.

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
