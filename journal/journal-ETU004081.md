# Journal de bord individuel

**Nom et prénom :** RKOTONDRATSIMA Mendrika Arontsoa
**Numéro étudiant :** ETU004081
**Binôme avec :** Pas de binôme

## Mode d'emploi

1. Copiez ce modèle sous le nom `journal-ETU` suivi de **votre** numéro, par exemple `journal/journal-ETU1234.md`. Chaque personne du binôme tient **son propre** journal : deux fichiers, aucun conflit à la fusion.
2. Remplissez-le **au fil du travail**, une ligne par commit important (au moins un par tâche, et un par relecture croisée).
3. Le hash s'obtient avec `git log --oneline` : recopiez les 7 premiers caractères du commit qui contient le travail décrit. Il n'est connu qu'après le commit : ajoutez-le au journal, puis validez le journal dans le commit suivant.
4. Validez et poussez le fichier avec le reste (`git push`) : il fait partie du dépôt public.

Messages de commit : une phrase courte en français, à l'infinitif ou au nom. Exemple : `Ajout du contrôle de capacité`.

## Journal

| N° | Date et heure | Niveau | Tâche réalisée | Hash du commit | Jeu d'essai vérifié | Remarque |
|---|---|---|---|---|---|---|
| 1 | 18/12 11:11 | Préparation | Préparation des zones de routes et de `POST /devis` | `c5a62b7` | À confirmer | Zones `/reserver` et `/annuler` réservées aux tâches du niveau 3 |
| 2 | 18/12 11:28 | Préparation | Création des journaux personnel et d'usage de l'IA | `6be4b0e` | Sans objet | Création initiale des deux journaux |
| 3 | 18/12 11:34 | 1 | Ajout du contrôle de validation R1, R3 et R4 dans `Validation.php` | `30db673` | 15 essais du niveau 1 réussis sur 15; date invalide : un seul refus | Vérifie bungalow, dates, durée, adultes, enfants et capacité |
| 4 | 18/12 11:54 | Préparation | Mise à jour des journaux personnels sur leur branche dédiée | `e475a52` | Sans objet | Commit de `feature/journal-ETU004081` |
| 5 | 18/12 11:57 | 1 | Ajout de `Affichage::refus` | `1f976e4` | Inclus dans les 15 essais du niveau 1 : 15/15 réussis | Branche `feature/affichage-refus`, fusionnée dans `dev` |
| 6 | 18/12 12:01 | 1 | Ajout du contrôle de disponibilité R2 par requête SQL | `223b111` | Inclus dans les 15 essais du niveau 1 : 15/15 réussis | Branche `feature/disponibilite`, fusionnée dans `dev` |
| 7 | 18/12 12:03 | 1 | Assemblage des contrôles de validité et de disponibilité dans `Devisateur` | `c85cd03` | Inclus dans les 15 essais du niveau 1 : 15/15 réussis | Branche `feature/devisateur-n1`, fusionnée dans `dev` |
| 8 | 18/12 12:08 | 3 | Préparation de la table de décision pour les pénalités d'annulation (R13, R14) | `2b8f0f1` | Table ajoutée à `NOTES.md`; jeux d'essai 4.7 à exécuter ou à consigner | Seuils normaux et haute saison; décision fondée sur la nuit d'arrivée |
| 9 | 18/12 12:36 | 1 | Consignation des résultats des essais du niveau 1 dans `NOTES.md` | `fabcc6b` | 15 essais réussis sur 15; borne de 30 nuits vérifiée en plus | Résultats HTTP consignés dans les notes |
| 10 | 18/12 12:44 | 2 | Ajout des saisons, du coefficient week-end et du prix par nuit (R5, R6) | `8c2a15b` | Cas 3.7 A–H et séjour minimal : 12/12 réussis | Branche `feature/saisons-prix`, fusionnée dans `dev` |
| 11 | 18/12 12:48 | 2 | Ajout du calcul du séjour minimal (R7) | `602d836` | Cas 3.7 A–H et séjour minimal : 12/12 réussis | Branche `feature/sejour-minimal`, fusionnée dans `dev` |
| 12 | 18/12 12:51 | 2 | Ajout des remises de durée et de fidélité (R8 à R10) | `fdff2a6` | Cas 3.7 A–H et séjour minimal : 12/12 réussis | Branche `feature/remises`, fusionnée dans `dev` |
| 13 | 18/12 12:57 | 2 | Ajout de la taxe de séjour et du calcul de l'acompte (R11, R12) | `1372e7a` | Cas 3.7 A–H et séjour minimal : 12/12 réussis | Branche `feature/taxe-acompte`, fusionnée dans `dev` |
| 14 | 18/12 13:02 | 2 | Assemblage du calcul complet du devis dans `Devisateur` | `fe00771` | Cas 3.7 A–H et séjour minimal : 12/12 réussis | Branche `feature/devis-complet`, fusionnée dans `dev` |
| 15 | 18/12 13:13 | 2 | Affichage du devis complet dans la route `/devis` | `2522908` | Cas 3.7 : 12/12 réussis après correction du double rendu | Branche `feature/affichage-devis`, fusionnée dans `dev` |
| 16 | 18/12 13:16 | 2 | Suppression du second rendu de la page de devis | `1229d1b` | Cas 3.7 : 12/12 réussis; une seule page HTML par réponse | Branche `feature/correction-affichage-devis`, fusionnée dans `dev` |
| 17 | 18/12 13:39 | 2 | Réponse aux questions 3 et 4 dans `NOTES.md` | `41a151e` | Relecture des règles R9 à R11 et des exemples C et E | Explication des remises non cumulables/non applicables et du calcul de la taxe |
| 18 | 18/12 13:48 | Maintenance Git | Retrait des trailers Copilot de l'historique publié | `44c62d1` | Aucun jeu métier exécuté | Historique des branches et tags réécrit; hashes des journaux actualisés |
| 19 | 18/12 13:58 | 3 | Calcul de la pénalité d'annulation (R13, R14) | `8d35c01` | Seuils de 14/7/2 et 28/14/4 jours : essais 4.7 non consignés | Branche `feature/penalite-annulation`, fusionnée dans `dev` par `639d01d` |
| 20 | 18/12 14:02 | 3 | Annulation logique et route `POST /annuler/@id` | `12399bc` | Refus et calculs de remboursement : essais 4.7 non consignés | Branche `feature/annulation-route`, fusionnée dans `dev` par `61ee473` |
| 21 | 18/12 14:13 | 3 | Réservation sûre avec `BEGIN IMMEDIATE` et route `POST /reserver` | `faaa99c` | Essais navigateur confirmés globalement par l'utilisateur; détails du cas de doublon non précisés | Branche `feature/reservation-sure`, fusionnée dans `dev` par `5c04841` |
| 22 | 18/12 14:25 | 3 | Ajout du script de preuve de concurrence | `50b5c88` | `php concurrence.php` : sans verrou 2 réservations; avec verrou, B est refusé pendant et après la transaction A; une seule réservation reste | Sortie du script rapportée et vérifiée |
| 23 | 18/12 14:30 | 3 | Réponses aux questions 5, 6 et 7 dans `NOTES.md` | `110cf5d` | Relecture des seuils R13–R14, de la suppression logique et du verrouillage R15 | Réponses ajoutées et fusionnées dans `dev` |
| 24 | 18/12 15:19 | 3 | Vérification des essais d'annulation et de réservation dans le navigateur | — (essais manuels) | L'utilisateur confirme que les essais navigateur fonctionnent; scénarios et résultats individuels non détaillés | Confirmation utilisateur; ne constitue pas un relevé chiffré de chaque cas 4.7 |
| 25 | 18/12 15:34 | Bonus B | Ajout du déclencheur SQL anti-chevauchement | `d63c4d2` | Test SQLite temporaire : premier INSERT accepté, second refusé avec `CHEVAUCHEMENT`; une ligne de test conservée | Branche `feature/bonus-declencheur`, fusionnée dans `dev` par `9eec86e` |
| 26 | 18/12 15:36 | Documentation | Mise à jour des journaux selon l'état du niveau 3 et du bonus | `6841cca` | État et validations consignés sans inventer les détails manquants | `git diff --check`; hashes contrôlés |
| 27 | 18/12 16:18 | Captures | Ajout des captures du devis, des refus, de l'annulation, de la réservation, de la concurrence et du déclencheur | `ceadd75` | Captures enregistrées dans `captures/` | Branche `feature/captures`, fusionnée dans `dev` par `75f18c0` |

## Relectures croisées

À la fin de chaque niveau, relisez le code de votre binôme et notez ici une remarque.

| Niveau | Hash relu | Remarque faite à l'autre | Suite donnée (hash) |
|---|---|---|---|
| 1 | Sans binôme | Non effectuée : travail individuel | — |
| 2 | Sans binôme | Non effectuée : travail individuel | — |
| 3 | Sans binôme | Non effectuée : travail individuel | — |

## Étiquettes de fin de niveau posées par moi

| Niveau | Étiquette Git | Hash |
|---|---|---|
| 1 | `niveau-1` | `442557f` |
| 2 | `niveau-2` | `9098727` |
| 3 | `niveau-3` | `473f5a0` |
