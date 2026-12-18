<?php

declare(strict_types=1);

namespace Bungalows\Models;

use Bungalows\dto\ReservationDto;

class Reservation extends Model
{
    public static function findAll(): array
    {
        $sql = "SELECT * FROM reservation ORDER BY id DESC";

        $requete = self::db()->query($sql);

        $dataList = $requete->fetchAll();

        return ReservationDto::fromArrayList($dataList);
    }

    public static function findById(int $id): ?ReservationDto
    {
        $sql = "SELECT * FROM reservation WHERE id = ?";

        $requete = self::db()->prepare($sql);
        $requete->execute([$id]);

        $data = $requete->fetch();

        return $data
            ? ReservationDto::fromArray($data)
            : null;
    }

    public static function findAllApresArrivee(string $arrivee): array
    {
        $sql = "
        SELECT *
        FROM reservation
        WHERE depart > ?
        AND statut = 'CONFIRMEE'
    ";

        $requete = self::db()->prepare($sql);
        $requete->execute([$arrivee]);

        return ReservationDto::fromArrayList($requete->fetchAll());
    }

    public static function compterConflits(
        int $idBungalow,
        string $arrivee,
        string $depart,
        ?int $idReservationIgnorer = null
    ): int {
        $sql = "
            SELECT COUNT(*)
            FROM reservation
            WHERE id_bungalow = ?
              AND statut = 'CONFIRMEE'
              AND arrivee < ?
              AND depart > ?
        ";

        $parametres = [
            $idBungalow,
            $depart,
            $arrivee
        ];

        if ($idReservationIgnorer !== null) {
            $sql .= " AND id <> ?";
            $parametres[] = $idReservationIgnorer;
        }

        $requete = self::db()->prepare($sql);
        $requete->execute($parametres);

        return (int) $requete->fetchColumn();
    }
}
