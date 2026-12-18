<?php

declare(strict_types=1);

namespace App;

/**
 * T5 : calcul du montant d'une réservation (R5, R6, R7).
 * Tout est en entiers (Ariary), aucune virgule.
 */
final class Tarif
{
    /**
     * Ordre du calcul : base, majoration express, remise grand groupe, arrondi.
     *
     * @param int $prixCouvert prix d'un couvert (table menus)
     * @param int $couverts    couverts par jour
     * @param int $nbJours     nombre de jours de la réservation
     * @param int $ecart       jours entre la date du jour et le premier jour
     */
    public static function calculerMontant(int $prixCouvert, int $couverts, int $nbJours, int $ecart): int
    {
        $repas = $couverts * $nbJours;

        // R5 : prix de base
        $montant = $repas * $prixCouvert;

        // R5 : majoration express de 10 % si l'écart est de 2 à 4 jours
        if ($ecart >= 2 && $ecart <= 4) {
            $montant += intdiv($montant * 10, 100);
        }

        // R6 : remise de 10 % si 100 repas ou plus (sur le montant après majoration)
        if ($repas >= 100) {
            $montant -= intdiv($montant * 10, 100);
        }

        // R7 : arrondi à la centaine supérieure (4 950 -> 5 000, 5 000 -> 5 000, 5 001 -> 5 100)
        return intdiv($montant + 99, 100) * 100;
    }
}