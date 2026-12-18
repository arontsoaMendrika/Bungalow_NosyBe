# Journal de bord individuel

**Nom et prénom :** RKOTONDRATSIMA Mendrika Arontsoa
**Numéro étudiant :** ETU004081
**Binôme avec :**  Pas de binôme déclaré

## Mode d'emploi

1. Copiez ce modèle sous le nom `journal-ETU` suivi de **votre** numéro, par exemple `journal/journal-ETU1234.md`. Chaque personne du binôme tient **son propre** journal : deux fichiers, aucun conflit à la fusion.
2. Remplissez-le **au fil du travail**, une ligne par commit important (au moins un par tâche, et un par relecture croisée).
3. Le hash s'obtient avec `git log --oneline` : recopiez les 7 premiers caractères du commit qui contient le travail décrit. Il n'est connu qu'après le commit : ajoutez-le au journal, puis validez le journal dans le commit suivant.
4. Validez et poussez le fichier avec le reste (`git push`) : il fait partie du dépôt public.

Messages de commit : une phrase courte en français, à l'infinitif ou au nom. Exemple : `Ajout du contrôle de capacité`.

## Journal

| N° | Date et heure | Niveau | Tâche réalisée | Hash du commit | Jeu d'essai vérifié | Remarque |
|---|---|---|---|---|---|---|
| 1 | 18/12 11:11 | Préparation | Préparation des zones de routes et de `POST /devis` | `ab8e7bb` | À confirmer | Zones `/reserver` et `/annuler` réservées aux tâches du niveau 3 |
| 2 | 18/12 11:28 | Préparation | Création des journaux personnel et d'usage de l'IA | `2a904da` | Sans objet | Création initiale des deux journaux |
| 3 | 18/12 11:34 | 1 | Ajout du contrôle de validation R1, R3 et R4 dans `Validation.php` | `db5daa8` | 15 essais du niveau 1 réussis sur 15; date invalide : un seul refus | Vérifie bungalow, dates, durée, adultes, enfants et capacité |
| 4 | 18/12 11:54 | Préparation | Mise à jour des journaux personnels sur leur branche dédiée | `238d607` | Sans objet | Commit de `feature/journal-ETU004081` |
| 5 | 18/12 11:57 | 1 | Ajout de `Affichage::refus` | `7a7cfbe` | Inclus dans les 15 essais du niveau 1 : 15/15 réussis | Branche `feature/affichage-refus`, fusionnée dans `dev` |
| 6 | 18/12 12:01 | 1 | Ajout du contrôle de disponibilité R2 par requête SQL | `2915f8b` | Inclus dans les 15 essais du niveau 1 : 15/15 réussis | Branche `feature/disponibilite`, fusionnée dans `dev` |
| 7 | 18/12 12:03 | 1 | Assemblage des contrôles de validité et de disponibilité dans `Devisateur` | `4b6dc8b` | Inclus dans les 15 essais du niveau 1 : 15/15 réussis | Branche `feature/devisateur-n1`, fusionnée dans `dev` |
| 8 | 18/12 12:36 | 1 | Consignation des résultats des essais du niveau 1 dans `NOTES.md` | `609864a` | 15 essais réussis sur 15; borne de 30 nuits vérifiée en plus | Résultats HTTP consignés dans les notes |
| 9 | 18/12 12:44 | 2 | Ajout des saisons, du coefficient week-end et du prix par nuit (R5, R6) | `64da6c8` | Cas 3.7 A–H et séjour minimal : 12/12 réussis | Branche `feature/saisons-prix`, fusionnée dans `dev` |
| 10 | 18/12 12:48 | 2 | Ajout du calcul du séjour minimal (R7) | `23bfc48` | Cas 3.7 A–H et séjour minimal : 12/12 réussis | Branche `feature/sejour-minimal`, fusionnée dans `dev` |
| 11 | 18/12 12:51 | 2 | Ajout des remises de durée et de fidélité (R8 à R10) | `5590112` | Cas 3.7 A–H et séjour minimal : 12/12 réussis | Branche `feature/remises`, fusionnée dans `dev` |
| 12 | 18/12 12:57 | 2 | Ajout de la taxe de séjour et du calcul de l'acompte (R11, R12) | `33d1dad` | Cas 3.7 A–H et séjour minimal : 12/12 réussis | Branche `feature/taxe-acompte`, fusionnée dans `dev` |
| 13 | 18/12 13:02 | 2 | Assemblage du calcul complet du devis dans `Devisateur` | `92476b8` | Cas 3.7 A–H et séjour minimal : 12/12 réussis | Branche `feature/devis-complet`, fusionnée dans `dev` |
| 14 | 18/12 13:13 | 2 | Affichage du devis complet dans la route `/devis` | `1cb623f` | Cas 3.7 : 12/12 réussis après correction du double rendu | Branche `feature/affichage-devis`, fusionnée dans `dev` |
| 15 | 18/12 13:16 | 2 | Suppression du second rendu de la page de devis | `bb652fa` | Cas 3.7 : 12/12 réussis; une seule page HTML par réponse | Branche `feature/correction-affichage-devis`, fusionnée dans `dev` |
| 16 | 18/12 13:39 | 2 | Réponse aux questions 3 et 4 dans `NOTES.md` | À renseigner après le commit | Relecture des règles R9 à R11 et des exemples C et E | Explication des remises non cumulables/non applicables et du calcul de la taxe |

## Relectures croisées

À la fin de chaque niveau, relisez le code de votre binôme et notez ici une remarque.

| Niveau | Hash relu | Remarque faite à l'autre | Suite donnée (hash) |
|---|---|---|---|
| 1 | | | |
| 2 | | | |
| 3 | | | |

## Étiquettes de fin de niveau posées par moi

| Niveau | Étiquette Git | Hash |
|---|---|---|
| 1 | `niveau-1` | `c521853` |
| 2 | `niveau-2` | |
| 3 | `niveau-3` | |
