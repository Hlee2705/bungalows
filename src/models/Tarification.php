<?php

declare(strict_types=1);

namespace Bungalows\Models;

use Bungalows\Dates;

class Tarification
{
    public function pourcentageSaison(string $date): int
    {
        $moisJour = substr($date, 5, 5);

        // Haute saison
        if (
            ($moisJour >= '07-15' && $moisJour <= '09-15') ||
            ($moisJour >= '12-15') ||
            ($moisJour <= '01-05')
        ) {
            return 150;
        }

        // Moyenne saison
        if (
            ($moisJour >= '05-01' && $moisJour <= '07-14') ||
            ($moisJour >= '09-16' && $moisJour <= '11-30')
        ) {
            return 120;
        }

        // Basse saison
        return 100;
    }

    public function prixNuit(int $prixBase, string $date): int
    {
        $pourcentageSaison = $this->pourcentageSaison($date);

        $jourSemaine = (int) date('N', strtotime($date));

        $pourcentageWeekEnd = 100;

        // 5 = vendredi, 6 = samedi
        if ($jourSemaine === 5 || $jourSemaine === 6) {
            $pourcentageWeekEnd = 120;
        }

        $prix = $prixBase * $pourcentageSaison * $pourcentageWeekEnd / 10000;

        return (int) round($prix, 0, PHP_ROUND_HALF_UP);
    }

    public function dureeMinimale(string $arrivee, string $depart): int
    {
        $nuits = Dates::nuits($arrivee, $depart);

        $dureeMinimale = 1;

        foreach ($nuits as $nuit) {
            $moisJour = substr($nuit, 5, 5);

            // Période de Noël et du Nouvel An
            if ($moisJour >= '12-24' || $moisJour <= '01-01') {
                return 5;
            }

            // Haute saison
            if ($this->pourcentageSaison($nuit) === 150) {
                $dureeMinimale = 3;
            }
        }

        return $dureeMinimale;
    }

    
    // Calcule le prix de chaque nuit et le sous-total du séjour.
    public function calculerPrixNuits(
        int $prixBase,
        string $arrivee,
        string $depart
    ): array {
        $nuits = Dates::nuits($arrivee, $depart);

        $detail = [];
        $sousTotal = 0;

        foreach ($nuits as $nuit) {
            $prix = $this->prixNuit($prixBase, $nuit);

            $detail[] = [
                'date' => $nuit,
                'prix' => $prix
            ];

            $sousTotal += $prix;
        }

        return [
            'nuits' => count($nuits),
            'detail' => $detail,
            'sous_total' => $sousTotal
        ];
    }
}
