# Journal d'usage de l'IA individuel

**Nom et prénom :** RKOTONDRATSIMA Mendrika Arontsoa
**Numéro étudiant :** ETU004081
**Binôme avec :** Pas de binôme

## Règle

L'usage d'un assistant IA est **autorisé, à condition de le déclarer** dans ce journal. Vous restez responsable du code livré : vous devez pouvoir l'expliquer et le modifier en séance.

À déclarer : chaque échange qui a influencé le code, les jeux d'essai, la table de décision, les notes ou les réponses aux questions. Une ligne par échange important (pas par message). Si vous n'avez pas utilisé d'IA, écrivez-le en une phrase dans la section « Journal ».

## Mode d'emploi

Copiez ce modèle sous le nom `journal-ia-ETU` suivi de **votre** numéro, par exemple `journal/journal-ia-ETU1234.md`. Chaque personne du binôme tient son propre fichier. Validez-le et poussez-le avec le reste (`git push`) : il fait partie du dépôt public.

## Journal

| N° | Heure | Outil et modèle | Demande (résumé en une phrase) | Réponse : gardée, modifiée ou rejetée | Vos modifications | Vérification faite (jeu d'essai, relecture) | Hash du commit |
|---|---|---|---|---|---|---|---|
| 1 | 18/12 11:50 | Copilot SDK dans VS Code | Comparer `distribution_taches (1).md` au dépôt et compléter le journal selon les réalisations vérifiables | Gardée | Journal personnel nettoyé et complété avec les commits alors présents | Historique Git, fichiers du dépôt et branches vérifiés | `e475a52` |
| 2 | 18/12 11:59 | Copilot SDK dans VS Code | Déterminer pourquoi le commit d'affichage des refus n'apparaissait pas dans `dev` | Gardée | Fusion de `feature/affichage-refus` dans `dev` | Historique Git : commit `1f976e4` sur la branche, puis fusion `781bd2e` dans `dev` | `781bd2e` |
| 3 | 18/12 12:08 | Copilot SDK dans VS Code | Comparer l'avancement du dépôt à la distribution des tâches et mettre à jour le journal avant la question 2 | Gardée | Ajout des commits de niveau 1; essais et étapes non confirmés laissés à vérifier | Historique, branches, auteurs des commits et contenu de `NOTES.md` vérifiés | `2b8f0f1` |
| 4 | 18/12 12:33 | Copilot SDK dans VS Code | Exécuter les 15 essais HTTP du niveau 1 et vérifier la borne de 30 nuits | Gardée | Aucun code modifié; résultats des essais ajoutés à `NOTES.md` et au journal | 15/15 essais conformes; date invalide : un seul refus; 30 nuits acceptées | `fabcc6b` |
| 5 | 18/12 12:52 | Copilot SDK dans VS Code | Comparer les journaux à l'état actuel du projet et consigner le tag du niveau 1 ainsi que les tâches de niveau 2 réalisées | Gardée | Ajout des commits R5 à R10 et du hash `niveau-1`; tâches non réalisées laissées en attente | Historique Git, branches et fichiers `Saison.php` et `Tarif.php` vérifiés | `a6a7c18` |
| 6 | 18/12 13:05 | Copilot SDK dans VS Code | Mettre à jour les journaux à partir des ajouts R11-R12 et du calcul complet dans `Devisateur` | Gardée | Ajout des commits `1372e7a` et `fe00771`; essais non attestés et affichage 3.6 laissés en attente | Historique Git, `Tarif.php`, `Devisateur.php` et route `/devis` vérifiés | `5217424` |
| 7 | 18/12 13:16 | Copilot SDK dans VS Code | Aider à exécuter les cas 3.7 du niveau 2 et vérifier les journaux selon les résultats | Gardée | Exécution des cas A–H et des 3 tests de séjour minimal; suppression d'un appel `page()` en double | 12/12 cas réussis, valeurs de devis conformes et une seule page HTML par réponse | `0d04efb` |
| 8 | 18/12 13:39 | Copilot SDK dans VS Code | Rédiger dans `NOTES.md` les réponses aux questions 3 et 4 de la section 3.7bis | Gardée | Ajout d'explications sur les remises et la taxe de séjour | Réponse comparée aux règles R9 à R11 et aux exemples du sujet | `41a151e` |
| 9 | 18/12 13:48 | Copilot SDK dans VS Code | Retirer les trailers Copilot de l'historique Git publié | Gardée | Réécriture des branches et tags; actualisation des hashes du journal | Aucun trailer restant dans l'historique; contributeur vérifié avec `git shortlog`; refs distantes vérifiées | `44c62d1` |
| 10 | 18/12 14:15 | Copilot SDK dans VS Code | Compléter les journaux selon l'état du niveau 3 sans créer de commit ni faire de merge | Gardée | Ajout des commits 4.1–4.4; essais non confirmés à ce moment-là | Historique Git vérifié | `9ba205e` |
| 11 | 18/12 14:31 | Copilot SDK dans VS Code | Expliquer comment rédiger les réponses aux questions 5, 6 et 7 du niveau 3 | Gardée | Réponses ajoutées dans `NOTES.md` : saison et pénalité, conservation de la trace d'annulation, course critique et `BEGIN IMMEDIATE` | Réponses comparées aux règles du sujet; commit `110cf5d` | `110cf5d` |
| 12 | 18/12 15:19 | Copilot SDK dans VS Code | Obtenir les étapes de vérification navigateur du niveau 3 puis confirmer les résultats exécutés | Gardée | Exécution rapportée de `php concurrence.php`; confirmation que les essais navigateur fonctionnent | Sortie de concurrence conforme; cas navigateur précis non détaillés | `50b5c88` |
| 13 | 18/12 15:36 | Copilot SDK dans VS Code | Compléter les journaux et les notes selon l'état actuel du niveau 3 et du bonus | Gardée | État du projet actualisé; preuves rapportées distinguées des essais vérifiés sur base temporaire | Diff vérifié; validation SQLite du déclencheur effectuée | À compléter après commit |
| 14 | 18/12, heure non précisée | Claude (modèle non précisé) | Aider aux tâches de niveau 2 attribuées à B : remises et fidélité (R8–R10), taxe et acompte (R11–R12), calcul complet du devis | Utilisée | Aide pour les explications et la proposition de code; détails des adaptations personnelles non consignés | Les essais du niveau 2 sont consignés à 12/12 réussis; commits associés vérifiés | `fdff2a6` / `1372e7a` / `fe00771` |

## Bilan personnel (trois à cinq lignes)

1. Un cas où l'IA s'est trompée, et comment vous l'avez repéré : Aucun cas constaté dans cet échange.
2. Une chose comprise grâce à elle : Faire la différence entre un commit de tâche et un commit de fusion lors du remplissage du journal.
3. Une règle (R1 à R15) que vous savez maintenant expliquer sans elle : R3 calcule les places nécessaires avec 1 place par adulte et 1 place supplémentaire pour chaque paire d'enfants.

## Déclaration

- [x] Ce journal est complet : tous les usages de l'IA qui ont influencé mon travail y figurent.
- [ ] Je peux expliquer l'ensemble du code livré.
