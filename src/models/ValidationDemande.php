<?php

declare(strict_types=1);

namespace Bungalows\Models;

use Bungalows\Dates;

class ValidationDemande extends Model
{
    // verifie la validite des dates d'un sejour
    public function validerDates(
        string $arrivee,
        string $depart,
        string $dateDuJour
    ): array {
        $erreurs = [];

        // Vérifier que les dates sont de vraies dates
        $dateArrivee = Dates::lire($arrivee);
        $dateDepart = Dates::lire($depart);
        $dateJour = Dates::lire($dateDuJour);

        if ($dateArrivee === null) {
            $erreurs[] = "La date d'arrivée est invalide.";
        }

        if ($dateDepart === null) {
            $erreurs[] = "La date de départ est invalide.";
        }

        if ($dateJour === null) {
            $erreurs[] = "La date du jour est invalide.";
        }

        // On arrête les vérifications si une date est invalide
        if (!empty($erreurs)) {
            return $erreurs;
        }

        // Vérifier que l'arrivée n'est pas dans le passé
        if ($arrivee < $dateDuJour) {
            $erreurs[] = "La date d'arrivée ne peut pas être dans le passé.";
        }

        // Vérifier que le départ est après l'arrivée
        if ($depart <= $arrivee) {
            $erreurs[] = "La date de départ doit être après la date d'arrivée.";
        }

        return $erreurs;
    }

    // le nombre de place occupée ne doit pas depasser la capacite 
    public function validerCapacite(
        int $adultes,
        int $enfants,
        int $capacite
    ): array {
        $erreurs = [];

        // Calcul du nombre de places occupées
        $placesNecessaires = $adultes + intdiv($enfants + 1, 2);

        // Vérification de la capacité
        if ($placesNecessaires > $capacite) {
            $erreurs[] = "Le nombre de personnes dépasse la capacité du bungalow ({$capacite} places).";
        }

        return $erreurs;
    }

    // verifier qu'il y a un adulte pendant le sejour
     public function validerAdultes(int $adultes): array
    {
        $erreurs = [];

        if ($adultes < 1) {
            $erreurs[] = "La réservation doit comprendre au moins un adulte.";
        }

        return $erreurs;
    }

    // verifier que la durée du sejour ne depasse pas 30 nuits
    public function validerDuree(
        string $arrivee,
        string $depart
    ): array {
        $erreurs = [];

        $dateArrivee = Dates::lire($arrivee);
        $dateDepart = Dates::lire($depart);

        // Les dates invalides et leur ordre sont déjà contrôlés par R1.
        if ($dateArrivee === null || $dateDepart === null || $depart <= $arrivee) {
            return $erreurs;
        }

        $nombreNuits = Dates::ecartJours($arrivee, $depart);

        if ($nombreNuits > 30) {
            $erreurs[] = "La durée du séjour ne peut pas dépasser 30 nuits.";
        }

        return $erreurs;
    }
}
