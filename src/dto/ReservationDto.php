<?php

declare(strict_types=1);

namespace Bungalows\dto;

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
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            id: (int) $data['id'],
            idBungalow: (int) $data['id_bungalow'],
            nomClient: $data['nom_client'],
            email: $data['email'],
            arrivee: $data['arrivee'],
            depart: $data['depart'],
            adultes: (int) $data['adultes'],
            enfants: (int) $data['enfants'],
            statut: $data['statut'],
            net: (int) $data['net'],
            taxe: (int) $data['taxe'],
            verse: (int) $data['verse'],
            penalite: $data['penalite'] !== null
                ? (int) $data['penalite']
                : null,
            remboursement: $data['remboursement'] !== null
                ? (int) $data['remboursement']
                : null,
            creeLe: $data['cree_le'],
            annuleeLe: $data['annulee_le']
        );
    }

    public static function fromArrayList(array $dataList): array
    {
        return array_map(
            fn(array $data) => self::fromArray($data),
            $dataList
        );
    }
}
