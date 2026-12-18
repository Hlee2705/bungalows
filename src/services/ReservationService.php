<?php

declare(strict_types=1);

namespace Bungalows;

use Bungalows\Models\Model;
use Bungalows\Models\ValidationDemande;
use Bungalows\Models\Reservation;

class ReservationService extends Model
{
    private ValidationDemande $validation;

    public function __construct()
    {
        $this->validation = new ValidationDemande();
    }

    /**
     * Vérifie les règles R1, R3 et R4 d'une demande de séjour.
     */
    public function validerDemande(
        array $demande,
        string $dateDuJour
    ): array {
        $erreurs = [];

        // 1. Vérifier les dates (R1)
        $erreursDates = $this->validation->validerDates(
            $demande['arrivee'],
            $demande['depart'],
            $dateDuJour
        );

        // Si les dates ne sont pas valides, on arrête ici.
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

        return [
            'erreurs' => $erreurs,
            'lignes' => [],
            'detail' => [],

            // R2 n'est pas encore intégrée.
            // On ne peut donc pas confirmer la disponibilité.
            'reservable' => false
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