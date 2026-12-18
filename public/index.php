<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use App\Database;
use App\Disponibilite;
use App\Tarif;

Flight::set('flight.views.path', __DIR__ . '/../views');

// Page d'accueil : formulaire de réservation et liste des réservations.
Flight::route('GET /', function () {
    $pdo = Database::connexion();

    Flight::render('accueil', [
        'reservations' => $pdo->query('SELECT * FROM reservations ORDER BY date_debut, id')->fetchAll(),
        'menus' => $pdo->query('SELECT code, libelle, prix FROM menus ORDER BY prix')->fetchAll(),
        'message' => null,        // texte affiché en haut de page
        'type' => 'succes',       // 'succes' ou 'erreur'
        'saisie' => [],           // valeurs à remettre dans le formulaire
        'dateJour' => '2026-03-02',
    ]);
});

// Vos routes sont à ajouter ici, avant Flight::start() (voir ENONCE.md).
Flight::route('POST /reserver', function () {

    $pdo = Database::connexion();

    // T1 : récupérer les données du formulaire
    $donnees = Flight::request()->data->getData();

    $client = trim((string) ($donnees['client'] ?? ''));
    $menu = (string) ($donnees['menu'] ?? '');
    $texteCouverts = trim((string) ($donnees['couverts'] ?? ''));
    $dateDebut = (string) ($donnees['date_debut'] ?? '');
    $dateFin = (string) ($donnees['date_fin'] ?? '');
    $dateJour = (string) ($donnees['date_jour'] ?? '2026-03-02');

    $message = null;
    $type = 'succes';

    // =====================================
    // T2 - R1 : VALIDATION DES SAISIES
    // =====================================

    // Vérifier le nom : entre 1 et 40 caractères
    if (mb_strlen($client) < 1 || mb_strlen($client) > 40) {

        $message = 'R1 : le nom doit contenir entre 1 et 40 caractères.';

    }

    // Vérifier que les couverts sont un entier
    elseif (!preg_match('/^[0-9]+$/', $texteCouverts)) {

        $message = 'R1 : le nombre de couverts doit être un entier.';

    }

    // Vérifier que les couverts sont entre 1 et 50
    elseif ((int) $texteCouverts < 1 || (int) $texteCouverts > 50) {

        $message = 'R1 : le nombre de couverts doit être entre 1 et 50.';

    }

    // Vérifier que le menu existe
    else {

        $stmt = $pdo->prepare(
            'SELECT COUNT(*) FROM menus WHERE code = :code'
        );

        $stmt->execute([':code' => $menu]);

        if ((int) $stmt->fetchColumn() === 0) {
            $message = 'R1 : le menu choisi n’existe pas.';
        }
    }

    // =====================================
    // T2 - R2 : VALIDATION DES DATES
    // =====================================

    if ($message === null) {

        // Vérifier le format et l'existence des dates
        $debut = DateTime::createFromFormat('!Y-m-d', $dateDebut);
        $erreursDebut = DateTime::getLastErrors();

        $fin = DateTime::createFromFormat('!Y-m-d', $dateFin);
        $erreursFin = DateTime::getLastErrors();

        $debutValide = $debut !== false
            && $debut->format('Y-m-d') === $dateDebut
            && ($erreursDebut === false ||
                ($erreursDebut['warning_count'] === 0 && $erreursDebut['error_count'] === 0));

        $finValide = $fin !== false
            && $fin->format('Y-m-d') === $dateFin
            && ($erreursFin === false ||
                ($erreursFin['warning_count'] === 0 && $erreursFin['error_count'] === 0));

        if (!$debutValide || !$finValide) {

            $message = 'R2 : les dates doivent être valides et au format AAAA-MM-JJ.';

        }

        // Vérifier que la fin n'est pas avant le début
        elseif ($fin < $debut) {

            $message = 'R2 : la date de fin ne peut pas être avant la date de début.';

        }

        // Vérifier que la durée ne dépasse pas 5 jours
        else {

            $duree = (int) $debut->diff($fin)->format('%a') + 1;

            if ($duree > 5) {
                $message = 'R2 : la réservation ne peut pas dépasser 5 jours.';
            }
        }
    }

        // =====================================
    // T3 - R3 et R4 : DÉLAI ET DISPONIBILITÉ
    // =====================================

    if ($message === null) {

        // La date du jour vient du formulaire : on vérifie qu'elle est valide
        $jour = DateTime::createFromFormat('!Y-m-d', $dateJour);

        if ($jour === false || $jour->format('Y-m-d') !== $dateJour) {

            $message = 'R2 : la date du jour doit être valide et au format AAAA-MM-JJ.';

        } else {

            // R3 d'abord, puis R4 : le premier refus s'affiche seul
            $message = Disponibilite::verifierDelai($dateDebut, $dateJour)
                ?? Disponibilite::verifierDisponibilite($pdo, $dateDebut, $dateFin, (int) $texteCouverts);
        }
    }
    // =====================================
    // T1 : ENREGISTREMENT
    // =====================================

        if ($message === null) {

        // T5 : calcul du montant (R5, R6, R7)
        $stmt = $pdo->prepare('SELECT prix FROM menus WHERE code = :code');
        $stmt->execute([':code' => $menu]);
        $prixCouvert = (int) $stmt->fetchColumn();

        $nbJours = (int) (new DateTime($dateDebut))->diff(new DateTime($dateFin))->format('%a') + 1;
        $ecart = (int) (new DateTime($dateJour))->diff(new DateTime($dateDebut))->format('%r%a');

        $montant = Tarif::calculerMontant($prixCouvert, (int) $texteCouverts, $nbJours, $ecart);

        $stmt = $pdo->prepare("
            INSERT INTO reservations
            (client, menu, couverts, date_debut, date_fin,
             montant, statut, date_reservation)
            VALUES
            (:client, :menu, :couverts, :debut, :fin,
             :montant, 'confirmee', :dateJour)
        ");

        $stmt->execute([
            ':client' => $client,
            ':menu' => $menu,
            ':couverts' => (int) $texteCouverts,
            ':debut' => $dateDebut,
            ':fin' => $dateFin,
            ':montant' => $montant,
            ':dateJour' => $dateJour
        ]);

        $message = 'Réservation enregistrée avec succès ! Montant : '
            . number_format($montant, 0, '', ' ') . ' Ar';

    } else {

        $type = 'erreur';

    }

    // =====================================
    // T1 : RÉAFFICHER LA PAGE
    // =====================================

    Flight::render('accueil', [
        'reservations' => $pdo->query(
            'SELECT * FROM reservations ORDER BY date_debut, id'
        )->fetchAll(),

        'menus' => $pdo->query(
            'SELECT code, libelle, prix FROM menus ORDER BY prix'
        )->fetchAll(),

        'message' => $message,
        'type' => $type,

        'saisie' => [
            'client' => $client,
            'menu' => $menu,
            'couverts' => $texteCouverts,
            'date_debut' => $dateDebut,
            'date_fin' => $dateFin
        ],

        'dateJour' => $dateJour
    ]);

});
// =====================================
// T6 - R8 : ANNULATION AVEC REMBOURSEMENT
// =====================================

Flight::route('POST /annuler/@id', function (string $id) {

    $pdo = Database::connexion();

    $donnees = Flight::request()->data->getData();
    $dateJour = trim((string) ($donnees['date_jour'] ?? ''));

    $message = null;
    $type = 'erreur';

    // R8 : vérifier la date du jour
    $jour = DateTime::createFromFormat('!Y-m-d', $dateJour);
    $erreursDate = DateTime::getLastErrors();

    $dateValide = $jour !== false
        && $jour->format('Y-m-d') === $dateJour
        && ($erreursDate === false
            || ($erreursDate['warning_count'] === 0
                && $erreursDate['error_count'] === 0));

    if (!$dateValide) {

        $message = 'R8 : date du jour invalide.';

    } else {

        // Chercher la réservation
        $stmt = $pdo->prepare(
            'SELECT * FROM reservations WHERE id = :id'
        );

        $stmt->execute([':id' => $id]);
        $reservation = $stmt->fetch();

        // Vérifier que la réservation existe
        if (!$reservation) {

            $message = 'R8 : réservation introuvable.';

        }

        // Vérifier qu'elle n'est pas déjà annulée
        elseif ($reservation['statut'] === 'annulee') {

            $message = 'R8 : cette réservation est déjà annulée.';

        } else {

            // Calculer l'écart entre la date du jour
            // et le premier jour de la réservation
            $debut = DateTime::createFromFormat(
                '!Y-m-d',
                $reservation['date_debut']
            );

            $ecart = (int) $jour->diff($debut)->format('%r%a');

            // Une réservation déjà commencée ne peut pas être annulée
            if ($ecart < 0) {

                $message = 'R8 : la réservation a déjà commencé.';

            } else {

                // Déterminer le pourcentage de remboursement
                if ($ecart >= 7) {

                    $pourcentage = 100;

                } elseif ($ecart >= 3) {

                    $pourcentage = 50;

                } else {

                    $pourcentage = 0;

                }

                // Calculer le remboursement en division entière
                $remboursement = intdiv(
                    (int) $reservation['montant'] * $pourcentage,
                    100
                );

                // Mettre à jour la réservation sans supprimer la ligne
                $stmt = $pdo->prepare("
                    UPDATE reservations
                    SET statut = 'annulee',
                        date_annulation = :dateJour,
                        remboursement = :remboursement
                    WHERE id = :id
                      AND statut = 'confirmee'
                ");

                $stmt->execute([
                    ':dateJour' => $dateJour,
                    ':remboursement' => $remboursement,
                    ':id' => $id
                ]);

                if ($stmt->rowCount() === 1) {

                    $type = 'succes';

                    $message = 'Réservation annulée avec succès. '
                        . 'Remboursement : '
                        . number_format($remboursement, 0, '', ' ')
                        . ' Ar (' . $pourcentage . ' %).';

                } else {

                    $message = 'R8 : impossible d’annuler cette réservation.';

                }
            }
        }
    }

    // Réafficher la page avec les réservations actualisées
    Flight::render('accueil', [

        'reservations' => $pdo->query(
            'SELECT * FROM reservations ORDER BY date_debut, id'
        )->fetchAll(),

        'menus' => $pdo->query(
            'SELECT code, libelle, prix FROM menus ORDER BY prix'
        )->fetchAll(),

        'message' => $message,
        'type' => $type,
        'saisie' => [],
        'dateJour' => $dateJour

    ]);

});
Flight::start();
