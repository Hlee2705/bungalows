<?php

declare(strict_types=1);

namespace Bungalows\Services;

use Bungalows\Dates;
use Bungalows\Models\Model;
use Bungalows\Models\ValidationDemande;
use Bungalows\Models\Reservation;
use Bungalows\Models\Tarification;

class ReservationService extends Model
{
    private ValidationDemande $validation;
    private Tarification $tarification;

    public function __construct()
    {
        $this->validation = new ValidationDemande();
        $this->tarification = new Tarification();
    }

    /**
     * Vérifie les règles R1 à R4 et R7 d'une demande.
     */
    public function validerDemande(
        array $demande,
        string $dateDuJour,
        ?int $idReservationIgnorer = null
    ): array {
        $erreurs = [];

        // 1. Vérifier les dates (R1).
        $erreursDates = $this->validation->validerDates(
            $demande['arrivee'],
            $demande['depart'],
            $dateDuJour
        );

        if (!empty($erreursDates)) {
            return [
                'erreurs' => $erreursDates,
                'lignes' => [],
                'detail' => [],
                'reservable' => false
            ];
        }

        // 2. Vérifier que le bungalow existe et récupérer sa capacité.
        $requete = self::db()->prepare(
            'SELECT capacite FROM bungalow WHERE id = :id'
        );

        $requete->execute([
            ':id' => $demande['id_bungalow']
        ]);

        $capacite = $requete->fetchColumn();

        if ($capacite === false) {
            $erreurs[] = "Le bungalow sélectionné n'existe pas.";
        }

        // 3. Vérifier la présence d'au moins un adulte (R4).
        $erreurs = array_merge(
            $erreurs,
            $this->validation->validerAdultes(
                $demande['adultes']
            )
        );

        // 4. Vérifier la capacité du bungalow (R3).
        if ($capacite !== false) {
            $erreurs = array_merge(
                $erreurs,
                $this->validation->validerCapacite(
                    $demande['adultes'],
                    $demande['enfants'],
                    (int) $capacite
                )
            );
        }

        // 5. Vérifier la durée maximale de 30 nuits (R4).
        $erreurs = array_merge(
            $erreurs,
            $this->validation->validerDuree(
                $demande['arrivee'],
                $demande['depart']
            )
        );

        // Arrêter si une validation précédente échoue.
        if (!empty($erreurs)) {
            return [
                'erreurs' => $erreurs,
                'lignes' => [],
                'detail' => [],
                'reservable' => false
            ];
        }

        // 6. Vérifier la durée minimale du séjour (R7).
        $nombreNuits = Dates::ecartJours(
            $demande['arrivee'],
            $demande['depart']
        );

        $dureeMinimale = $this->tarification->dureeMinimale(
            $demande['arrivee'],
            $demande['depart']
        );

        if ($nombreNuits < $dureeMinimale) {
            $erreurs[] = "La durée minimale pour ce séjour est de {$dureeMinimale} nuits.";
        }

        // Arrêter si la durée minimale n'est pas respectée.
        if (!empty($erreurs)) {
            return [
                'erreurs' => $erreurs,
                'lignes' => [],
                'detail' => [],
                'reservable' => false
            ];
        }

        // 7. Vérifier la disponibilité (R2).
        $disponible = self::dateDisponible(
            $demande['id_bungalow'],
            $demande['arrivee'],
            $demande['depart'],
            $idReservationIgnorer
        );

        if (!$disponible) {
            $erreurs[] = "Le bungalow n'est pas disponible pendant cette période.";
        }

        return [
            'erreurs' => $erreurs,
            'lignes' => [],
            'detail' => [],
            'reservable' => empty($erreurs)
        ];
    }

    /**
     * Vérifie la disponibilité d'un bungalow.
     */
    public static function dateDisponible(
        int $idBungalow,
        string $arrivee,
        string $depart,
        ?int $idReservationIgnorer = null
    ): bool {
        $nombreConflits = Reservation::compterConflits(
            $idBungalow,
            $arrivee,
            $depart,
            $idReservationIgnorer
        );

        return $nombreConflits === 0;
    }
}