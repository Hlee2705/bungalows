<?php

declare(strict_types=1);

namespace Bungalows;

final class ReservationDto
{
    public function __construct(
        public readonly int $id,
        public readonly int $idBungalow,
        public readonly string $nomClient,
        public readonly string $email,
        public readonly string $arrivee,
        public readonly string $depart,
        public readonly int $adultes,
        public readonly int $enfants,
        public readonly string $statut,
        public readonly int $net,
        public readonly int $taxe,
        public readonly int $verse,
        public readonly ?int $penalite,
        public readonly ?int $remboursement,
        public readonly string $creeLe,
        public readonly ?string $annuleeLe
    ) {
    }
}