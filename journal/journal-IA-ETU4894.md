# Journal IA : ETU4894

- **Nom et prénom** : ANDRIANJAFITREMA MAZAVA Dylan Isaia
- **Numéro d'étudiant** : ETU4894

## Usages de l'IA

| N°  | Date             | Outil  | Demande (résumé)                                                                                                                                                                                             | Vérification faite                                                                 | Hash du commit      |
| --- | ---------------- | ------ | ------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------ | ---------------------------------------------------------------------------------- | ------------------- |
| 1   | 2026-12-18 14:28 | Claude | Lecture de l'énoncé, du kit et des journaux d'exemple, puis création de la base de mes deux journaux                                                                                                         | J'ai comparé les tâches et les numéros de cas avec l'énoncé                        | aucun (pas de code) |
| 2   | 2026-12-18 14:30 | Claude | Code de T3 : fichier `src/Disponibilite.php` (R3 délai de 2 jours, R4 disponibilité jour par jour)                                                                                                           | Cas N1-15 à N1-24 dans le navigateur                                               | 8281698             |
| 3   | 2026-12-18 14:30 | Claude | Brancher R3 et R4 dans `public/index.php` de Toavina et relire son code (T1 et T2)                                                                                                                           | N1-01 à N1-24 : Date du jour « abc »                                               | 8281698             |
| 4   | 2026-12-18 14:29 | Claude | Comment voir le hash d'un commit (`git log --oneline`, `git log -1`)                                                                                                                                         | J'ai fait la commande dans mon terminal et recopié les 7 premiers caractères       | aucun (pas de code) |
| 5   | 2026-12-18 15:30 | Claude | T4 : tableau des cas N1-01 à N1-14 et réponses aux 3 questions du niveau 1 dans `NOTES.md`                                                                                                                   | N1-01 à N1-14 passés sur le code de Toavina                                        | 316b768             |
| 6   | 2026-12-18 15:20 | Claude | Erreur 500 quand une réservation est acceptée : causes possibles et vérifications                                                                                                                            | `php -l` sur les deux fichiers, message du terminal                                | [aucun]             |
| 7   | 2026-12-18 16:08 | Claude | T5 : fichier `src/Tarif.php` (R5 prix de base et majoration express, R6 remise grand groupe, R7 arrondi) et branchement dans `public/index.php` (calcul du montant, enregistrement, message avec le montant) | N2-01 à N2-09 dans le navigateur.Cas N1 rejoués pour vérifier que rien n'est cassé | 374dd3e             |

## Bilan personnel

- Une réponse de l'IA que j'ai trouvée fausse ou incomplète, et comment je l'ai vu : [décrire un cas réel. Piste à tester : date du jour « abc » dans le formulaire, sans puis avec la vérification ajoutée avant R3. Si rien n'était faux, l'écrire honnêtement.]
- Une partie de mon code que je sais expliquer sans l'aide de l'IA : Pour R4, je regarde chaque jour de la période, un par un. Pour ce jour, j'additionne les couverts des réservations confirmées dont la période contient ce jour. Si ce total plus les couverts demandés dépasse 120, je refuse toute la demande.