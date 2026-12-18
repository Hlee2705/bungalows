<?php

declare(strict_types=1);

namespace Bungalows\Config;

final class RemiseConfiguration
{
    private const REMISES = [
        7  => 10,
        14 => 15,
    ];

    private const REMISES_FIDELITE = [
        2 => 5,
        5 => 8,
    ];

    public static function getRemises(): array
    {
        return self::REMISES;
    }

    public static function getPourcentage(int $nombreNuits): int
    {
        $pourcentage = 0;

        foreach (self::REMISES as $seuil => $remise) {
            if ($nombreNuits >= $seuil) {
                $pourcentage = $remise;
            }
        }

        return $pourcentage;
    }

    public static function getPourcentageFidelite(int $nombreSejours): int
    {
        $pourcentage = 0;

        foreach (self::REMISES_FIDELITE as $seuil => $taux) {
            if ($nombreSejours >= $seuil) {
                $pourcentage = $taux;
            }
        }

        return $pourcentage;
    }
}
