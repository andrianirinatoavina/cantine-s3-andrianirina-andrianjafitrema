# Journal IA : ETU[ton numéro]

- **Nom et prénom** : [ton nom et prénom]
- **Numéro d'étudiant** : ETU[ton numéro]

## Usages de l'IA

| N° | Date | Outil | Demande (résumé) | Réponse : gardée, modifiée ou rejetée (pourquoi) | Vérification faite | Hash du commit |
|---|---|---|---|---|---|---|
| 1 | 2026-12-18 hh:mm | Claude | Lecture de l'énoncé, du kit et des journaux d'exemple, puis création de la base de mes deux journaux | **Modifiée.** [Ce que j'ai changé : nom, numéro, tâches...] | J'ai comparé les tâches et les numéros de cas avec l'énoncé | aucun (pas de code) |
| 2 | 2026-12-18 hh:mm | Claude | Code de T3 : fichier `src/Disponibilite.php` (R3 délai de 2 jours, R4 disponibilité jour par jour) | **Gardée.** [Ajouter si tu as modifié quelque chose.] | Cas N1-15 à N1-24 dans le navigateur : [résultat] | [hash T3] |
| 3 | 2026-12-18 hh:mm | Claude | Brancher R3 et R4 dans `public/index.php` de Toavina et relire son code (T1 et T2) | **Gardée.** Deux ajouts dans `index.php` : la ligne `use` et le bloc R3/R4 avant l'enregistrement. J'ai gardé la vérification de la date du jour, car R3 plante avec une date invalide. | N1-01 à N1-24 : [résultat]. Date du jour « abc » : [résultat] | [hash T3] |
| 4 | 2026-12-18 hh:mm | Claude | Comment voir le hash d'un commit (`git log --oneline`, `git log -1`) | **Gardée.** J'ai utilisé `git log -1 --oneline`. | J'ai fait la commande dans mon terminal et recopié les 7 premiers caractères | aucun (pas de code) |
| 5 | 2026-12-18 hh:mm | Claude | T4 : tableau des cas N1-01 à N1-14 et réponses aux 3 questions du niveau 1 dans `NOTES.md` | **[Gardée / modifiée]** : [dire si j'ai reformulé les réponses avec mes mots] | N1-01 à N1-14 passés sur le code de Toavina : [résultat] | [hash T4] |
| 6 | 2026-12-18 hh:mm | Claude | Erreur 500 quand une réservation est acceptée : causes possibles et vérifications | **[Gardée / modifiée / rejetée]** : [cause trouvée, ou « non résolue »] | `php -l` sur les deux fichiers, message du terminal : [résultat] | [hash de la correction, ou aucun] |
| 7 | 2026-12-18 hh:mm | Claude | Contenu à mettre dans ce journal IA | **Modifiée.** [Ce que j'ai corrigé avec mes propres résultats] | J'ai remplacé tous les `[crochets]` par ce que j'ai vraiment fait | aucun (pas de code) |

## Bilan personnel

- Une réponse de l'IA que j'ai trouvée fausse ou incomplète, et comment je l'ai vu : [décrire un cas réel. Piste à tester : date du jour « abc » dans le formulaire, sans puis avec la vérification ajoutée avant R3. Si rien n'était faux, l'écrire honnêtement.]
- Une partie de mon code que je sais expliquer sans l'aide de l'IA : Pour R4, je regarde chaque jour de la période, un par un. Pour ce jour, j'additionne les couverts des réservations confirmées dont la période contient ce jour. Si ce total plus les couverts demandés dépasse 120, je refuse toute la demande.