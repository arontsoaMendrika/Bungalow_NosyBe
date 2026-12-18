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

Les décisions ci-dessous correspondent au code actuellement présent. Les essais d'exécution du niveau 1 restent à faire ou à consigner.

| N° | Exigence | Cas limite | Décision prise | Comment vérifié |
|---|---|---|---|---|
| 1 | R1 | Date impossible, par exemple `2027-02-30` | Refuser la date invalide et ne pas afficher d'autres erreurs de séjour. | Lecture de `Dates::lire` et `Validation::controler`; essai HTTP à exécuter. |
| 2 | R2 | Un séjour se termine le jour où le suivant commence (`2027-01-14`) | Les périodes sont adjacentes, sans nuit commune; la nouvelle arrivée est permise. | Comparaisons strictes dans `Disponibilite`; essai sur les réservations de démonstration à exécuter. |
| 3 | R2 | La fermeture de Vanille se termine le `2027-03-08` | La fin de fermeture est exclue : une arrivée le 8 mars est permise, mais pas une nuit du 7 mars. | Bornes `debut < depart` et `fin > arrivee` dans `Disponibilite`; essais à exécuter. |
| 4 | R3 | 1 adulte et 3 enfants | Les enfants comptent pour `arrondi supérieur(3 / 2)`, donc 3 places au total; la capacité doit être respectée. | Lecture de `placesOccupees`; essai de capacité à exécuter. |
| 5 | R4 | Séjour de 30 nuits puis de 31 nuits | 30 nuits est accepté sur ce critère; 31 nuits est refusé. | Limite `NUITS_MAX` et comparaison dans `Validation`; essais à exécuter. |
| 6 | R4 | Départ égal ou antérieur à l'arrivée | Refuser : un séjour doit contenir au moins une nuit et le départ doit être après l'arrivée. | Condition `depart <= arrivee` dans `Validation`; essai à exécuter. |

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

## Bogue le plus instructif

Le journal de bord initial signale un oubli de l'arrondi supérieur pour les enfants.
Avec une division entière arrondie vers le bas, un nombre impair d'enfants aurait occupé trop peu de places dans le calcul.
La correction compte une place par adulte et arrondit le nombre d'enfants par paires vers le haut.
La formule actuelle est `adultes + intdiv(max(0, enfants) + 1, 2)`.
Cas de contrôle à exécuter : 1 adulte et 3 enfants nécessitent 3 places.
