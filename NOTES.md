# NOTES du binôme

## Le binôme

|            | Nom et prénom                       | Numéro d'étudiant | Identifiant GitHub ou GitLab                                      |
| ---------- | ----------------------------------- | ----------------- | ----------------------------------------------------------------- |
| Étudiant A | Andrianirina Toavina Philippe       | ETU4783           | [**andrianirinatoavina**](https://github.com/andrianirinatoavina) |
| Étudiant B | ANDRIANJAFITREMA MAZAVA Dylan Isaia | ETU4894           | mazavadylan-glitch                                                |

Adresse du dépôt public : https://github.com/andrianirinatoavina/cantine-s3-toavina-dylan

---

## Aide-mémoire

### Flight : lire un formulaire et réafficher la page

```
Flight::route('POST /reserver', function () {
    $donnees = Flight::request()->data->getData();   // tableau : nom du champ => valeur
    $client = $donnees['client'] ?? '';              // '' si le champ est absent

    // ... contrôles, enregistrement ...

    Flight::render('accueil', [
        // mêmes clés que dans la route GET / : reservations, menus, message, type, saisie, dateJour
    ]);
});

Flight::route('POST /annuler/@id', function (string $id) {
    // $id vient de l'adresse : /annuler/6 donne '6'
});
```

### PDO : requête préparée

```
$pdo = Database::connexion();

$stmt = $pdo->prepare('SELECT prix FROM menus WHERE code = :code');
$stmt->execute([':code' => $menu]);
$prix = $stmt->fetchColumn();        // false si aucune ligne

$stmt = $pdo->prepare('SELECT * FROM reservations WHERE id = :id');
$stmt->execute([':id' => $id]);
$ligne = $stmt->fetch();             // tableau, ou false si aucune ligne
```

- `INSERT` et `UPDATE` : même principe, avec `execute([...])`. `$pdo->lastInsertId()` donne le numéro créé.
- `SUM(colonne)` additionne, `COALESCE(SUM(colonne), 0)` donne 0 quand il n'y a aucune ligne.
- Les dates `AAAA-MM-JJ` se comparent comme du texte : `'2026-03-10' <= '2026-03-12'` est vrai, en PHP comme en SQL.

### Dates en PHP

```
// Écart en jours entre deux dates (négatif si la seconde est avant la première)
$a = new DateTime('2026-03-02');
$b = new DateTime('2026-03-10');
$ecart = (int) $a->diff($b)->format('%r%a');      // 8

// Vérifier qu'une date existe vraiment
$d = DateTime::createFromFormat('!Y-m-d', $texte);
$valide = $d !== false && $d->format('Y-m-d') === $texte;   // 2026-02-30 : faux

// Passer au jour suivant
$jour = new DateTime('2026-03-10');
$jour->modify('+1 day');                           // 2026-03-11
```

### Argent : entiers seulement

```
$dixPourCent = intdiv($montant * 10, 100);   // division entière : pas de virgule
```

Pour l'arrondi à la centaine supérieure, les résultats à obtenir sont : 4 950 → 5 000, 5 000 → 5 000, 5 001 → 5 100. Cherchez une méthode avec `intdiv` ou avec `%` (le reste de la division), puis vérifiez-la sur ces trois valeurs.

---

## Nos décisions

(Écrivez ici les choix du binôme : où se trouve chaque règle, pourquoi, les difficultés.)

---

## Réponses aux questions de réflexion

### Niveau 1

1. Parce que le Formulaire HTML est cote client donc il n y a aucune verification fait par le serveur et impossible de valider les donne recues mais quelqu un peux le contourner et envoeyr une requete directement
2. La methode CouvertDejaSevie dans src disponibilite.phpa un statu confime donc on compte que les reservations confirme. Donc si on laisse tomber cette condition alors les 50 couvert de madame Hanta serait encore conpter. Alors on refuse
3. Cela permet d'afficher un seul message d'erreur, toujours selon la même priorité, et de rendre le comportement du programme prévisible. Par exemple, si un client saisit 0 couvert et choisit une date de début égale à la date du jour, il viole R1 et R3. Le programme affiche uniquement l'erreur R1, car elle est vérifiée avant R3.

### Niveau 2

1. En PHP, `0.1 + 0.2 == 0.3` donne `false`. En réalité, `0.1 + 0.2` vaut `0.30000000000000004` : l'ordinateur stocke les nombres à virgule en binaire, et beaucoup de décimaux (comme 0.1) ne peuvent pas être représentés exactement. Il reste donc de petites erreurs, et elles s'accumulent dans les calculs. Pour de l'argent, une erreur d'un centième d'Ariary est inacceptable : on garde donc des entiers (Ariary), qui sont exacts, et on utilise `intdiv` pour les divisions.
2. Si on supprimait la ligne, on perdrait par exemple le montant d'origine de la réservation et la date d'annulation (ou le montant remboursé). On perdrait aussi la preuve que la réservation a existé, utile pour la comptabilité ou si le client conteste. En gardant la ligne avec `statut = 'annulee'`, on peut toujours consulter tout l'historique, et la réservation annulée ne compte plus dans la disponibilité (R4).
3. Avec la date du jour en paramètre, un jeu d'essai donne le même résultat n'importe quel jour : tous nos cas utilisent le 2026-03-02, quelle que soit la date réelle de l'ordinateur. Cela permet aussi de tester des cas limites (écart de 2 jours, de 7 jours, réservation déjà commencée) sans attendre et sans changer l'horloge de l'ordinateur. Avec `date()`, les résultats changeraient chaque jour, et le binôme comme l'enseignant n'obtiendraient pas les mêmes résultats.
