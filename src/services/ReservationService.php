<?php

declare(strict_types=1);

namespace Bungalows\Services;

use Bungalows\Models\Model;
use Bungalows\Models\ValidationDemande;
use Bungalows\Models\Reservation;
use Bungalows\Models\Bungalow;
use Bungalows\Config\RemiseConfiguration;
use Bungalows\Dates;

class ReservationService extends Model
{
    private ValidationDemande $validation;

    public function __construct()
    {
        $this->validation = new ValidationDemande();
    }

    /**
     * Vérifie les règles R1, R2, R3 et R4 d'une demande.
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

        // Si les dates sont invalides, on arrête les vérifications.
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

        // Si une règle R1, R3 ou R4 échoue,
        // inutile de vérifier la disponibilité.
        if (!empty($erreurs)) {
            return [
                'erreurs' => $erreurs,
                'lignes' => [],
                'detail' => [],
                'reservable' => false
            ];
        }

        // 6. Vérifier la disponibilité (R2).
        $disponible = self::dateDisponible(
            $demande['id_bungalow'],
            $demande['arrivee'],
            $demande['depart'],
            $idReservationIgnorer
        );

        if (!$disponible) {
            $erreurs[] = "Le bungalow n'est pas disponible pendant cette période.";
        }

        if (!$disponible) {
            return [
                'erreurs' => $erreurs,
                'lignes' => [],
                'detail' => [],
                'reservable' => false
            ];
        }

        $nombreNuits = Dates::ecartJours($demande['depart'], $demande['arrivee']);
        $prixBase = Bungalow::getPrixBase((int) $demande['id_bungalow']);

        if ($prixBase === null) {
            $erreurs[] = "Le bungalow sélectionné n'existe pas.";

            return [
                'erreurs' => $erreurs,
                'lignes' => [],
                'detail' => [],
                'reservable' => false
            ];
        }

        $totalBrut = $nombreNuits * $prixBase;

        $pourcentage = RemiseConfiguration::getPourcentage($nombreNuits);

        $montantRemise = (int) round($totalBrut * $pourcentage / 100);

        $totalNet = $totalBrut - $montantRemise;

        return [
            'erreurs' => $erreurs,
            'lignes' => [
                ['Nombre de nuits', $nombreNuits . ' nuits'],
                ['Prix par nuit', $prixBase],
                ['Total avant remise', $totalBrut],
                ['Remise (' . $pourcentage . ' %)', -$montantRemise],
                ['Total après remise', $totalNet]
            ],
            'detail' => [],
            'reservable' => true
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
