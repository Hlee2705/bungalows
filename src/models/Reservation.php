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
}
