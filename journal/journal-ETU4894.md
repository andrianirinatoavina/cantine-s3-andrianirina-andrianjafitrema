# Journal de travail : ETU4894

- **Nom et prénom** : ANDRIANJAFITREMA MAZAVA Dylan saia
- **Numéro d'étudiant** : ETU4894
- **Rôle dans le binôme** : B
- **Dépôt** : https://github.com/andrianirinatoavina/cantine-s3-toavina-dylan
- **Binôme** : ANDRIANIRINA Toavina Philippe (ETU4783)

## Journal des tâches

> Règle : une ligne par tâche (ou par correction importante). La date est déjà remplie, il reste l'heure (`hh:mm`) et le hash (`git log --oneline`, 7 premiers caractères, à noter **après** le commit). Les numéros de jeux d'essai sont ceux **prévus** pour chaque tâche : ne gardez que ceux que vous avez vraiment passés avec succès, et écrivez dans la dernière colonne ce qui s'est réellement passé.

| Date             | Tâche                                                                                                                                | Hash du commit                           | Jeux d'essai vérifiés (numéros)                                      | Relecture croisée (qui a relu, remarque)                                                                                                                                                   |
| ---------------- | ------------------------------------------------------------------------------------------------------------------------------------ | ---------------------------------------- | -------------------------------------------------------------------- | ------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------ |
| 2026-12-18 14:10 | Clone du dépôt, `composer install`, `php bin/init-db.php`, page affichée                                                             | 8b69a0c                                  | Page d'accueil affichée                                              | [Lecture du premier commit en ligne avec Toavina. La page affiche-t-elle bien les 10 réservations ?]                                                                                       |
| 2026-12-18 hh:mm | Relecture de T1 de Toavina (route `POST /reserver`)                                                                                  | <hash>                                   | [ex. N1-09, N1-17]                                                   | [Ce que j'ai relu et la remarque transmise : date du jour lue dans le formulaire ? montant à 0 ? aucune lecture de l'horloge ?]                                                            |
| 2026-12-18 14:30 | T3 : R3 (délai de 2 jours) et R4 (disponibilité jour par jour), fichier `src/Disponibilite.php`                                      | 2577db37b3c777bf33096cd93b607a827691c309 | N1-15, N1-16, N1-17, N1-18, N1-19, N1-20, N1-21, N1-22, N1-23, N1-24 | [Relu par Toavina : quels cas a-t-il/elle testés, lesquels ont échoué ?]                                                                                                                   |
| 2026-12-18 hh:mm | T3 (correction) : [décrire la correction]                                                                                            | <hash>                                   | [cas rejoués]                                                        | [Qui a refait les cas, résultat]                                                                                                                                                           |
| 2026-12-18 hh:mm | Relecture de T2 de Toavina (R1 et R2)                                                                                                | <hash>                                   | [cas que j'ai testés, ex. N1-11]                                     | [Remarque transmise à Toavina, hash de la correction s'il y en a une]                                                                                                                      |
| 2026-12-18 hh:mm | T4 : jeux d'essai de R1 et R2 sur le code de Toavina                                                                                 | <hash>                                   | N1-01 à N1-14 [indiquer ceux qui ont échoué]                         | [Résultat des 14 cas, problèmes signalés à Toavina]                                                                                                                                        |
| 2026-12-18 hh:mm | Fin du niveau 1 : journal du niveau 1, vérification de l'étiquette `niveau-1`                                                        | <hash>                                   | N1-01 à N1-24 [les 24 cas réussis ?]                                 | [Étiquette posée par qui, sur quel commit, poussée en ligne ?]                                                                                                                             |
| 2026-12-18 hh:mm | T5 : fonction de calcul du montant (R5, R6, R7) dans un fichier à part, enregistrement du montant, message de succès avec le montant | <hash>                                   | N2-01, N2-02, N2-03, N2-04, N2-05, N2-06, N2-07, N2-08, N2-09        | [Relu par Toavina : quels cas, quelles erreurs trouvées ?]                                                                                                                                 |
| 2026-12-18 hh:mm | T5 (correction) : [décrire la correction, ex. ordre base, majoration, remise, arrondi]                                               | <hash>                                   | [cas rejoués]                                                        | [Qui a refait les cas, résultat]                                                                                                                                                           |
| 2026-12-18 hh:mm | Relecture de T6 de Toavina (route `POST /annuler/@id`, R8)                                                                           | <hash>                                   | [cas que j'ai testés, ex. N2-17]                                     | [Remarque transmise à Toavina, hash de la correction s'il y en a une]                                                                                                                      |
| 2026-12-18 hh:mm | T7 : jeux d'essai de R8 sur le code de Toavina (la base est recréée avec `php bin/init-db.php` pour rejouer un cas)                  | <hash>                                   | N2-10 à N2-19 [indiquer ceux qui ont échoué]                         | [Résultat des 10 cas, problèmes signalés à Toavina]                                                                                                                                        |
| 2026-12-18 hh:mm | T8 : réponses aux questions de réflexion dans `NOTES.md`, vérification du dépôt en ligne                                             | <hash>                                   | [Les 43 cas relus une dernière fois ?]                               | [Dépôt vérifié en navigation privée avec Toavina : dépôt public, premier commit, commits des deux étudiants, étiquettes `niveau-1` et `niveau-2`, dossier `journal/` avec quatre fichiers] |

> **Bonus facultatif** (à garder seulement si le niveau 2 est terminé et vérifié) :
>
> | Date | Tâche | Hash du commit | Jeux d'essai vérifiés (numéros) | Relecture croisée (qui a relu, remarque) |
> |---|---|---|---|---|
> | 2026-12-18 hh:mm | B1 : pas de chevauchement pour un même client (après R4) | <hash> | B1-01, B1-02, B1-03, B1-04 | [à compléter] |

## Difficultés rencontrées

> [Pour chaque difficulté : le problème, la cause trouvée, la solution. N'écrivez que ce qui s'est réellement passé. Pistes de sujets, à garder seulement si c'est arrivé : requête R4 qui compte aussi les réservations annulées, bornes de R3 (écart de 2 jours), jours d'une période à parcourir un par un, ordre base / majoration / remise / arrondi, arrondi vers le bas au lieu du haut, push refusé (`fetch first`), conflit dans `public/index.php`.]

- **[Titre de la difficulté 1].** [Problème. Cause. Solution.]
- **[Titre de la difficulté 2].** [Problème. Cause. Solution.]

## Apprentissages

[Deux ou trois phrases : une notion maintenant comprise (par exemple ce que j'ai compris de R4 ou de l'ordre de calcul du prix), une erreur à ne plus faire, ce que le test du code de Toavina m'a appris.]
