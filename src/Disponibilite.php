<?php

declare(strict_types=1);

namespace App;

use DateTime;
use PDO;

/**
 * T3 : règles R3 (délai de préparation) et R4 (disponibilité).
 * Ces fonctions supposent que les dates ont déjà été validées par R2.
 * Elles renvoient un message d'erreur (texte), ou null si la règle est respectée.
 */
final class Disponibilite
{
    public const CAPACITE_PAR_JOUR = 120;
    public const DELAI_MINIMUM = 2;

    /**
     * R3 : le premier jour doit tomber au moins 2 jours après la date du jour.
     */
    public static function verifierDelai(string $dateDebut, string $dateJour): ?string
    {
        $jour = new DateTime($dateJour);
        $debut = new DateTime($dateDebut);

        // Écart en jours (négatif si le début est avant la date du jour)
        $ecart = (int) $jour->diff($debut)->format('%r%a');

        if ($ecart < self::DELAI_MINIMUM) {
            return 'R3 : le premier jour doit tomber au moins ' . self::DELAI_MINIMUM
                . ' jours après la date du jour.';
        }

        return null;
    }

    /**
     * Nombre de couverts déjà réservés un jour donné (réservations confirmées seulement).
     */
    public static function couvertsDejaReserves(PDO $pdo, string $jour): int
    {
        $stmt = $pdo->prepare(
            "SELECT COALESCE(SUM(couverts), 0)
             FROM reservations
             WHERE statut = 'confirmee'
               AND date_debut <= :jour
               AND date_fin >= :jour"
        );
        $stmt->execute([':jour' => $jour]);

        return (int) $stmt->fetchColumn();
    }

    /**
     * R4 : pour chaque jour de la période, déjà réservés + demandés <= 120.
     */
    public static function verifierDisponibilite(PDO $pdo, string $dateDebut, string $dateFin, int $couverts): ?string
    {
        $jour = new DateTime($dateDebut);
        $fin = new DateTime($dateFin);

        while ($jour <= $fin) {
            $texteJour = $jour->format('Y-m-d');
            $deja = self::couvertsDejaReserves($pdo, $texteJour);

            if ($deja + $couverts > self::CAPACITE_PAR_JOUR) {
                return "R4 : plus assez de places le $texteJour ($deja déjà réservés, "
                    . "$couverts demandés, maximum " . self::CAPACITE_PAR_JOUR . ' par jour).';
            }

            $jour->modify('+1 day');
        }

        return null;
    }
}