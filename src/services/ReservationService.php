<?php

declare(strict_types=1);

namespace Bungalows\services;

use Bungalows\dto\ReservationDto;
use Bungalows\Dates;
use Bungalows\Models\Reservation;

final class ReservationService
{
    public static function chevauche(
        ReservationDto $reservation,
        string $arrivee,
        string $depart
    ): bool {
        return !empty(Dates::intersection_nuits(
            $reservation->arrivee,
            $reservation->depart,
            $arrivee,
            $depart
        ));
    }

    // public static function dateDisponible(string $arrivee, string $depart): bool
    // {
    //     $reservations = Reservation::findAllApresArrivee($arrivee);

    //     foreach ($reservations as $reservation) {
    //         if (self::chevauche($reservation, $arrivee, $depart)) {
    //             return false;
    //         }
    //     }

    //     return true;
    // }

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
