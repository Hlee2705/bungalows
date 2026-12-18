<?php

declare(strict_types=1);

namespace Bungalows\Services;

use Bungalows\Dates;
use Bungalows\Models\Model;
use Bungalows\Models\ValidationDemande;
use Bungalows\Models\Reservation;
use Bungalows\Models\Tarification;
use Bungalows\Config\RemiseConfiguration;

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
     * Vérifie les règles R1 à R4, R7 et R2,
     * puis calcule le prix du séjour.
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

        // 2. Récupérer la capacité et le prix de base du bungalow.
        $requete = self::db()->prepare(
            'SELECT capacite, prix_base FROM bungalow WHERE id = ?'
        );

        $requete->execute([
            $demande['id_bungalow']
        ]);

        $bungalow = $requete->fetch();

        if ($bungalow === false) {
            $erreurs[] = "Le bungalow sélectionné n'existe pas.";

            return [
                'erreurs' => $erreurs,
                'lignes' => [],
                'detail' => [],
                'reservable' => false
            ];
        }

        // 3. Vérifier la présence d'au moins un adulte (R4).
        $erreurs = array_merge(
            $erreurs,
            $this->validation->validerAdultes(
                $demande['adultes']
            )
        );

        // 4. Vérifier la capacité du bungalow (R3).
        $erreurs = array_merge(
            $erreurs,
            $this->validation->validerCapacite(
                $demande['adultes'],
                $demande['enfants'],
                (int) $bungalow['capacite']
            )
        );

        // 5. Vérifier la durée maximale de 30 nuits (R4).
        $erreurs = array_merge(
            $erreurs,
            $this->validation->validerDuree(
                $demande['arrivee'],
                $demande['depart']
            )
        );

        if (!empty($erreurs)) {
            return [
                'erreurs' => $erreurs,
                'lignes' => [],
                'detail' => [],
                'reservable' => false
            ];
        }

        // 6. Calculer le nombre de nuits.
        $nombreNuits = Dates::ecartJours(
            $demande['arrivee'],
            $demande['depart']
        );

        // 7. Vérifier la durée minimale du séjour (R7).
        $dureeMinimale = $this->tarification->dureeMinimale(
            $demande['arrivee'],
            $demande['depart']
        );

        if ($nombreNuits < $dureeMinimale) {
            $erreurs[] = "La durée minimale pour ce séjour est de {$dureeMinimale} nuits.";

            return [
                'erreurs' => $erreurs,
                'lignes' => [],
                'detail' => [],
                'reservable' => false
            ];
        }

        // 8. Vérifier la disponibilité (R2).
        $disponible = self::dateDisponible(
            (int) $demande['id_bungalow'],
            $demande['arrivee'],
            $demande['depart'],
            $idReservationIgnorer
        );

        if (!$disponible) {
            $erreurs[] = "Le bungalow n'est pas disponible pendant cette période.";

            return [
                'erreurs' => $erreurs,
                'lignes' => [],
                'detail' => [],
                'reservable' => false
            ];
        }

        // 9. Calculer le prix de chaque nuit (R5 et R6).
        $devis = $this->tarification->calculerPrixNuits(
            (int) $bungalow['prix_base'],
            $demande['arrivee'],
            $demande['depart']
        );

        // 10. Calculer la remise de longue durée.
        $totalBrut = $devis['sous_total'];

        $pourcentage = RemiseConfiguration::getPourcentage(
            $nombreNuits
        );

        $montantRemise = (int) round(
            $totalBrut * $pourcentage / 100
        );

        $totalNet = $totalBrut - $montantRemise;

        return [
            'erreurs' => [],
            'lignes' => [
                ['Nombre de nuits', $nombreNuits . ' nuits'],
                ['Total avant remise', $totalBrut],
                ['Remise (' . $pourcentage . ' %)', -$montantRemise],
                ['Total après remise', $totalNet]
            ],
            'detail' => array_map(
                fn($ligne) => [$ligne['date'], $ligne['prix']],
                $devis['detail']
            ),
            'nuits' => $devis['nuits'],
            'sous_total' => $devis['sous_total'],
            'total_net' => $totalNet,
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
