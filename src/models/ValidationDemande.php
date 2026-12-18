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
}